import cv2
import mediapipe as mp
import requests
import threading
import time
from flask import Flask, Response
from playsound import playsound
import numpy as np
import sounddevice as sd
from flask_socketio import SocketIO

# =========================================
# CONFIGURACION API PHP
# =========================================

# Si Python corre en la misma PC que XAMPP, puedes usar localhost.
# Si Python corre en otra computadora, cambia localhost por la IP de la PC con XAMPP.
API_URL = "http://localhost/SistemaMonitoreoTrailers/api/recibir_datos.php"
API_VIAJE_ACTIVO = "http://localhost/SistemaMonitoreoTrailers/api/obtener_viaje_activo.php"
API_ESTADO_CHOFER = "http://localhost/SistemaMonitoreoTrailers/api/obtener_estado_chofer.php"

# =========================================
# SONIDOS
# =========================================

RUTA_SONIDO_ALERTA = "audio/alerta.mp3"
RUTA_SONIDO_MONITOR = "audio/monitor_conectado.mp3"
RUTA_SONIDO_MONITOR_DESCONECTADO = "audio/monitor_desconectado.mp3"

# =========================================
# VEHICULO
# =========================================

ID_VEHICULO = int(input("ID del vehículo/camión a monitorear: "))

# =========================================
# CONFIGURACION DE DETECCION
# =========================================

TIEMPO_OJOS_CERRADOS_ALERTA = 1.5
TIEMPO_CABECEO_ALERTA = 3.0
TIEMPO_SIN_ROSTRO_ALERTA = 3.0

TIEMPO_ENTRE_ALERTAS = 10
TIEMPO_ENVIO_DATOS = 3

UMBRAL_OJO_CERRADO = 0.015
UMBRAL_CABEZA_ABAJO = 0.63

# =========================================
# FLASK PARA TRANSMITIR VIDEO AL MONITOREO
# =========================================

app = Flask(__name__)

frame_actual = None

# =========================================
# SOCKET DE VOZ MONITOR ↔ PYTHON CAMION
# =========================================

voz_app = Flask("voz_camion")

socketio = SocketIO(
    voz_app,
    cors_allowed_origins="*",
    async_mode="threading"
)

SAMPLE_RATE = 16000
CHANNELS = 1

voz_monitor_conectado = False
input_stream_chofer = None
output_stream_chofer = None


def iniciar_audio_chofer():
    global input_stream_chofer
    global output_stream_chofer

    if output_stream_chofer is None:
        output_stream_chofer = sd.OutputStream(
            samplerate=SAMPLE_RATE,
            channels=CHANNELS,
            dtype="int16"
        )

        output_stream_chofer.start()

    if input_stream_chofer is None:
        input_stream_chofer = sd.InputStream(
            samplerate=SAMPLE_RATE,
            channels=CHANNELS,
            dtype="int16",
            callback=callback_microfono_chofer
        )

        input_stream_chofer.start()


def callback_microfono_chofer(indata, frames, tiempo, estado):
    if voz_monitor_conectado:
        datos = indata.copy().tobytes()

        socketio.emit(
            "audio_chofer",
            datos
        )


@socketio.on("connect")
def voz_connect():
    global voz_monitor_conectado

    voz_monitor_conectado = True

    iniciar_audio_chofer()

    reproducir_sonido_thread(RUTA_SONIDO_MONITOR)


@socketio.on("disconnect")
def voz_disconnect():
    global voz_monitor_conectado

    voz_monitor_conectado = False

    reproducir_sonido_thread(RUTA_SONIDO_MONITOR_DESCONECTADO)


@socketio.on("audio_monitor")
def recibir_audio_monitor(data):
    global output_stream_chofer

    try:
        if output_stream_chofer is None:
            iniciar_audio_chofer()

        audio = np.frombuffer(data, dtype=np.int16)

        if len(audio) > 0:
            output_stream_chofer.write(audio.reshape(-1, 1))

    except Exception:
        pass


def iniciar_servidor_voz():
    socketio.run(
        voz_app,
        host="0.0.0.0",
        port=5001,
        debug=False,
        allow_unsafe_werkzeug=True
    )


hilo_voz = threading.Thread(target=iniciar_servidor_voz)
hilo_voz.daemon = True
hilo_voz.start()


def generar_video():
    global frame_actual

    while True:
        if frame_actual is None:
            time.sleep(0.03)
            continue

        ret, buffer = cv2.imencode(".jpg", frame_actual)

        if not ret:
            continue

        frame_bytes = buffer.tobytes()

        yield (
            b"--frame\r\n"
            b"Content-Type: image/jpeg\r\n\r\n" + frame_bytes + b"\r\n"
        )


@app.route("/video_feed")
def video_feed():
    return Response(
        generar_video(),
        mimetype="multipart/x-mixed-replace; boundary=frame"
    )


def iniciar_servidor_video():
    app.run(
        host="0.0.0.0",
        port=5000,
        debug=False,
        threaded=True,
        use_reloader=False
    )


hilo_video = threading.Thread(target=iniciar_servidor_video)
hilo_video.daemon = True
hilo_video.start()

# =========================================
# MEDIAPIPE
# =========================================

mp_face_mesh = mp.solutions.face_mesh

face_mesh = mp_face_mesh.FaceMesh(
    max_num_faces=1,
    refine_landmarks=False,
    min_detection_confidence=0.5,
    min_tracking_confidence=0.5
)

# =========================================
# CAMARA
# =========================================

cap = cv2.VideoCapture(0, cv2.CAP_DSHOW)

cap.set(cv2.CAP_PROP_FRAME_WIDTH, 640)
cap.set(cv2.CAP_PROP_FRAME_HEIGHT, 480)

# =========================================
# VARIABLES DE TIEMPO
# =========================================

inicio_ojos_cerrados = None
inicio_cabeza_abajo = None
inicio_sin_rostro = None

ultimo_envio = time.time()
ultimo_envio_alerta = 0

alerta_pendiente = 0

# 0 = abiertos, 1 = cerrados, 2 = no visibles
ultimo_estado_ojos = 2

# Sonidos
ultimo_sonido_alerta = 0
monitor_conectado_anterior = False
ultimo_chequeo_estado_chofer = 0
TIEMPO_CHEQUEO_ESTADO_CHOFER = 1

# =========================================
# FUNCIONES DE IA
# =========================================

def calcular_fatiga(ojos_confirmados, cabeceo_confirmado, sin_rostro_confirmado):
    fatiga = 0

    if ojos_confirmados:
        fatiga += 60

    if cabeceo_confirmado:
        fatiga += 60

    if ojos_confirmados and cabeceo_confirmado:
        fatiga += 30

    if sin_rostro_confirmado:
        fatiga += 20

    fatiga = max(0, min(fatiga, 100))

    return fatiga


def determinar_estado(fatiga):
    if fatiga >= 70:
        return "PELIGRO"
    elif fatiga >= 40:
        return "PRECAUCION"
    else:
        return "NORMAL"


# =========================================
# FUNCIONES PHP
# =========================================

def obtener_viaje_activo():
    try:
        respuesta = requests.get(
            API_VIAJE_ACTIVO,
            params={"id_vehiculo": ID_VEHICULO},
            timeout=2
        )

        data = respuesta.json()

        if data.get("success"):
            return data.get("id_viaje")

        return None

    except Exception:
        return None


def enviar_datos_php(fatiga, estado, ojos_cerrados, cabeceo, alerta):
    id_viaje = obtener_viaje_activo()

    if id_viaje is None:
        return

    datos = {
        "id_viaje": id_viaje,
        "fatiga": fatiga,
        "ojos_cerrados": ojos_cerrados,
        "cabeceo": cabeceo,
        "estado": estado,
        "latitud": "",
        "longitud": "",
        "velocidad": "",
        "alerta": alerta
    }

    try:
        requests.post(API_URL, data=datos, timeout=2)
    except Exception:
        pass


def enviar_thread(fatiga, estado, ojos_cerrados, cabeceo, alerta):
    hilo = threading.Thread(
        target=enviar_datos_php,
        args=(fatiga, estado, ojos_cerrados, cabeceo, alerta)
    )

    hilo.daemon = True
    hilo.start()


# =========================================
# FUNCIONES DE SONIDO
# =========================================

def reproducir_sonido(ruta):
    try:
        playsound(ruta)
    except Exception:
        pass


def reproducir_sonido_thread(ruta):
    hilo = threading.Thread(
        target=reproducir_sonido,
        args=(ruta,)
    )

    hilo.daemon = True
    hilo.start()


def consultar_estado_chofer():
    global ultimo_sonido_alerta
    global monitor_conectado_anterior

    try:
        respuesta = requests.get(
            API_ESTADO_CHOFER,
            params={"id_vehiculo": ID_VEHICULO},
            timeout=2
        )

        data = respuesta.json()

        if not data.get("success"):
            return

        hay_alerta = data.get("alerta") == 1
        monitor_conectado = data.get("monitor_conectado") == 1

        # Primera lectura: solo guardamos el estado actual
        # para evitar que suene desconexión al iniciar Python.
        if monitor_conectado_anterior is None:
            monitor_conectado_anterior = monitor_conectado
            return

        # Monitor acaba de entrar al detalle del viaje
        if monitor_conectado and not monitor_conectado_anterior:
            reproducir_sonido_thread(RUTA_SONIDO_MONITOR)

        # Monitor acaba de salir del detalle del viaje
        if not monitor_conectado and monitor_conectado_anterior:
            reproducir_sonido_thread(RUTA_SONIDO_MONITOR_DESCONECTADO)

        monitor_conectado_anterior = monitor_conectado

        # Si hay alerta y el monitor NO está conectado, suena alarma
        if hay_alerta and not monitor_conectado and not voz_monitor_conectado:
            ahora = time.time()

            if ahora - ultimo_sonido_alerta > 5:
                reproducir_sonido_thread(RUTA_SONIDO_ALERTA)
                ultimo_sonido_alerta = ahora

    except Exception:
        pass
# =========================================
# BUCLE PRINCIPAL
# =========================================

try:
    while True:

        ret, frame = cap.read()

        if not ret:
            break

        frame = cv2.flip(frame, 1)

        # Cámara limpia para mostrar en PHP
        frame_actual = frame.copy()

        frame_small = cv2.resize(frame, (320, 240))
        rgb = cv2.cvtColor(frame_small, cv2.COLOR_BGR2RGB)

        resultados = face_mesh.process(rgb)

        ahora = time.time()

        ojos_cerrados_detectados = None
        cabeza_abajo_detectada = False

        # =====================================
        # DETECTAR ROSTRO
        # =====================================

        if resultados.multi_face_landmarks:

            inicio_sin_rostro = None

            rostro = resultados.multi_face_landmarks[0]

            # =====================================
            # DETECTAR CABEZA ABAJO
            # =====================================

            frente = rostro.landmark[10]
            menton = rostro.landmark[152]
            nariz = rostro.landmark[1]

            distancia_cabeza = menton.y - frente.y

            if distancia_cabeza != 0:
                proporcion_cabeza = (nariz.y - frente.y) / distancia_cabeza
            else:
                proporcion_cabeza = 0

            if proporcion_cabeza > UMBRAL_CABEZA_ABAJO:
                cabeza_abajo_detectada = True

            # =====================================
            # DETECTAR OJOS
            # =====================================

            ojo_sup = rostro.landmark[159]
            ojo_inf = rostro.landmark[145]

            distancia_ojo = abs(ojo_sup.y - ojo_inf.y)

            # Si la cabeza está abajo, los ojos no son confiables
            if cabeza_abajo_detectada:
                ojos_cerrados_detectados = None
                ultimo_estado_ojos = 2
            else:
                if distancia_ojo < UMBRAL_OJO_CERRADO:
                    ojos_cerrados_detectados = True
                    ultimo_estado_ojos = 1
                else:
                    ojos_cerrados_detectados = False
                    ultimo_estado_ojos = 0

        else:
            ojos_cerrados_detectados = None
            ultimo_estado_ojos = 2

            if inicio_sin_rostro is None:
                inicio_sin_rostro = ahora

        # =====================================
        # CONTROL DE PARPADEOS
        # =====================================

        if ojos_cerrados_detectados is True:
            if inicio_ojos_cerrados is None:
                inicio_ojos_cerrados = ahora

        elif ojos_cerrados_detectados is False:
            inicio_ojos_cerrados = None

        else:
            # Ojos no visibles:
            # no reiniciamos el contador porque puede estar cabeceando
            pass

        ojos_confirmados = False

        if inicio_ojos_cerrados is not None:
            duracion_ojos = ahora - inicio_ojos_cerrados

            if duracion_ojos >= TIEMPO_OJOS_CERRADOS_ALERTA:
                ojos_confirmados = True

        # =====================================
        # CONTROL DE CABECEO / MIRAR ABAJO
        # =====================================

        if cabeza_abajo_detectada:
            if inicio_cabeza_abajo is None:
                inicio_cabeza_abajo = ahora
        else:
            inicio_cabeza_abajo = None

        cabeceo_confirmado = False

        if inicio_cabeza_abajo is not None:
            duracion_cabeza = ahora - inicio_cabeza_abajo

            if duracion_cabeza >= TIEMPO_CABECEO_ALERTA:
                cabeceo_confirmado = True

        # =====================================
        # CONTROL SIN ROSTRO
        # =====================================

        sin_rostro_confirmado = False

        if inicio_sin_rostro is not None:
            duracion_sin_rostro = ahora - inicio_sin_rostro

            if duracion_sin_rostro >= TIEMPO_SIN_ROSTRO_ALERTA:
                sin_rostro_confirmado = True

        # =====================================
        # FATIGA Y ESTADO
        # =====================================

        fatiga = calcular_fatiga(
            ojos_confirmados,
            cabeceo_confirmado,
            sin_rostro_confirmado
        )

        estado = determinar_estado(fatiga)

        # =====================================
        # VALORES A PHP
        # =====================================
        # ojos_cerrados:
        # 0 = abiertos
        # 1 = cerrados
        # 2 = no visibles

        if ojos_confirmados:
            ojos_valor = 1
        elif ultimo_estado_ojos == 2:
            ojos_valor = 2
        else:
            ojos_valor = 0

        cabeceo_valor = 1 if cabeceo_confirmado else 0

        # =====================================
        # ALERTA PENDIENTE
        # =====================================

        if ojos_confirmados or cabeceo_confirmado or sin_rostro_confirmado:
            estado = "PELIGRO"

            if ahora - ultimo_envio_alerta > TIEMPO_ENTRE_ALERTAS:
                alerta_pendiente = 1
                ultimo_envio_alerta = ahora

        # =====================================
        # ENVIAR DATOS CADA 3 SEGUNDOS
        # =====================================

        if ahora - ultimo_envio > TIEMPO_ENVIO_DATOS:

            enviar_thread(
                fatiga,
                estado,
                ojos_valor,
                cabeceo_valor,
                alerta_pendiente
            )

            alerta_pendiente = 0

            ultimo_envio = ahora


        # Revisar conexión del monitor cada segundo
        if ahora - ultimo_chequeo_estado_chofer > TIEMPO_CHEQUEO_ESTADO_CHOFER:

            consultar_estado_chofer()

            ultimo_chequeo_estado_chofer = ahora

except KeyboardInterrupt:
    pass

cap.release()
cv2.destroyAllWindows()