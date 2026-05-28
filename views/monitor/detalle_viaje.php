<?php

require_once "../templates/session.php";

if($_SESSION['rol'] != 'monitor' && $_SESSION['rol'] != 'admin')
{
    die("Acceso denegado");
}

require_once "../../controllers/ViajesController.php";

$controller = new ViajesController();

if(!isset($_GET['id']))
{
    header("Location: monitoreo.php");
    exit;
}

$id = $_GET['id'];

$viaje = $controller->obtenerDetalle($id);

$urlVozCamion = "";

if(!empty($viaje['url_stream']))
{
    $partesUrl = parse_url($viaje['url_stream']);

    if(isset($partesUrl['scheme']) && isset($partesUrl['host']))
    {
        $urlVozCamion = $partesUrl['scheme'] . "://" . $partesUrl['host'] . ":5001";
    }
}

if(!$viaje)
{
    header("Location: monitoreo.php");
    exit;
}

require_once "../templates/header.php";
require_once "../templates/navbar.php";
?>

<script>
    document.addEventListener("DOMContentLoaded", function()
    {
        document.body.classList.add("monitor-dark");
    });
</script>

<div class="monitor-container">

    <div class="d-flex justify-content-between align-items-center mb-4">

        <div>
            <h1 class="monitor-title">
                Centro de Monitoreo
            </h1>

            <p class="monitor-subtitle">
                Supervisión en tiempo real del viaje #<?= $viaje['id'] ?>
            </p>
        </div>

        <div>
            <?php if($viaje['estado'] == 'en_ruta'): ?>

                <span class="monitor-badge badge-normal">
                    En ruta
                </span>

            <?php elseif($viaje['estado'] == 'retraso'): ?>

                <span class="monitor-badge badge-precaucion">
                    Retraso
                </span>

            <?php elseif($viaje['estado'] == 'emergencia'): ?>

                <span class="monitor-badge badge-peligro">
                    Emergencia
                </span>

            <?php elseif($viaje['estado'] == 'finalizado'): ?>

                <span class="monitor-badge badge-normal">
                    Finalizado
                </span>

            <?php else: ?>

                <span class="monitor-badge badge-peligro">
                    Cancelado
                </span>

            <?php endif; ?>
        </div>

    </div>

    <div class="row g-3 mb-4">

        <div class="col-md-3">

            <div class="monitor-stat-card">

                <div class="monitor-stat-label">
                    Nivel de fatiga
                </div>

                <div class="monitor-stat-value" id="fatigaTexto">
                    0%
                </div>

            </div>

        </div>

        <div class="col-md-3">

            <div class="monitor-stat-card">

                <div class="monitor-stat-label">
                    Estado de ojos
                </div>

                <div class="monitor-stat-value" id="ojosTexto">
                    Sin datos
                </div>

            </div>

        </div>

        <div class="col-md-3">

            <div class="monitor-stat-card">

                <div class="monitor-stat-label">
                    Cabeceo
                </div>

                <div class="monitor-stat-value" id="cabeceoTexto">
                    Sin datos
                </div>

            </div>

        </div>

        <div class="col-md-3">

            <div class="monitor-stat-card">

                <div class="monitor-stat-label">
                    Estado Del Conductor
                </div>

                <div class="monitor-stat-value">
                    <span id="estadoBadge" class="monitor-badge badge-normal">
                        <span id="estadoTexto">NORMAL</span>
                    </span>
                </div>

            </div>

        </div>

    </div>

    <div class="row g-4">

        <div class="col-lg-8">

            <div class="monitor-card">

                <div class="monitor-card-header">
                    Cámara del chofer
                </div>

                <div class="monitor-card-body">

                    <?php if(isset($viaje['url_stream']) && $viaje['url_stream'] != ""): ?>

                        <div class="monitor-video-wrap">

                            <img
                                src="<?= $viaje['url_stream'] ?>"
                                alt="Cámara del chofer"
                            >

                        </div>

                    <?php else: ?>

                        <div class="alert alert-warning m-0">
                            Este vehículo no tiene cámara activa registrada.
                        </div>

                    <?php endif; ?>

                </div>

            </div>

        </div>

        <div class="col-lg-4">

            <div class="monitor-card">

                <div class="monitor-card-header">
                    Estado del monitoreo
                </div>

                <div class="monitor-card-body">

                    <div class="monitor-panel-dark mb-3">

                        <h6 class="mb-3">
                            Progreso de fatiga
                        </h6>

                        <div class="progress mb-3" style="height: 18px; background: #08111f;">

                            <div
                                id="fatigaBarra"
                                class="progress-bar"
                                role="progressbar"
                                style="width: 0%; background: linear-gradient(90deg, #0d6efd, #00b7ff);"
                            >
                            </div>

                        </div>

                        <p class="mb-1">
                            <strong>Última actualización:</strong>
                        </p>

                        <p id="fechaTexto" class="text-info mb-0">
                            Sin datos
                        </p>

                    </div>

                    <div id="alertaActiva" class="alert alert-danger d-none">

                        <strong>Alerta activa:</strong>

                        <p id="alertaDescripcion" class="mb-2">
                            Sin alerta
                        </p>

                    </div>

                    <input type="hidden" id="idAlerta">

                    <button
                        id="btnAtender"
                        class="btn monitor-btn-danger w-100 mb-3"
                        onclick="atenderAlerta()"
                        disabled
                    >
                        Marcar alerta como atendida
                    </button>

                    <div class="monitor-panel-dark">

                        <p class="mb-2">
                            <strong>Acciones rápidas</strong>
                        </p>

                        <button class="btn monitor-btn-primary w-100 mb-2" disabled>
                            Activar alerta sonora
                        </button>

                        <button class="btn monitor-btn-primary w-100 mb-2" disabled>
                            Solicitar detenerse
                        </button>

                        <small class="text-secondary">
                            Estas acciones se conectarán con el ESP32.
                        </small>

                    </div>

                </div>

            </div>

        </div>

    </div>

    <div class="row g-4 mt-1">

        <div class="col-lg-4">

            <div class="monitor-card">

                <div class="monitor-card-header">
                    Datos del chofer
                </div>

                <div class="monitor-card-body">

                    <ul class="monitor-info-list">

                        <li>
                            <strong>Nombre:</strong>
                            <?= $viaje['nombre_chofer'] ?>
                        </li>

                        <li>
                            <strong>Teléfono:</strong>
                            <?= $viaje['telefono_chofer'] ?>
                        </li>

                        <li>
                            <strong>Correo:</strong>
                            <?= $viaje['correo_chofer'] ?>
                        </li>

                    </ul>

                </div>

            </div>

        </div>

        <div class="col-lg-4">

            <div class="monitor-card">

                <div class="monitor-card-header">
                    Ruta asignada
                </div>

                <div class="monitor-card-body">

                    <ul class="monitor-info-list">

                        <li>
                            <strong>Origen:</strong>
                            <?= $viaje['origen'] ?>
                        </li>

                        <li>
                            <strong>Destino:</strong>
                            <?= $viaje['destino'] ?>
                        </li>

                        <li>
                            <strong>Distancia:</strong>
                            <?= $viaje['distancia_km'] ?> km
                        </li>

                        <li>
                            <strong>Tiempo estimado:</strong>
                            <?= $viaje['tiempo_estimado'] ?>
                        </li>

                    </ul>

                </div>

            </div>

        </div>

        <div class="col-lg-4">

            <div class="monitor-card">

                <div class="monitor-card-header">
                    Vehículo
                </div>

                <div class="monitor-card-body">

                    <ul class="monitor-info-list">

                        <li>
                            <strong>Placa:</strong>
                            <?= $viaje['placa'] ?>
                        </li>

                        <li>
                            <strong>Marca:</strong>
                            <?= $viaje['marca'] ?>
                        </li>

                        <li>
                            <strong>Modelo:</strong>
                            <?= $viaje['modelo'] ?>
                        </li>

                        <li>
                            <strong>Año:</strong>
                            <?= $viaje['anio'] ?>
                        </li>

                        <li>
                            <strong>Capacidad:</strong>
                            <?= $viaje['capacidad_carga'] ?>
                        </li>

                    </ul>

                </div>

            </div>

        </div>

    </div>

    <div class="row g-4 mt-1">

        <div class="col-lg-6">

            <div class="monitor-card">

                <div class="monitor-card-header">
                    Información del viaje
                </div>

                <div class="monitor-card-body">

                    <ul class="monitor-info-list">

                        <li>
                            <strong>Carga:</strong>
                            <?= $viaje['carga'] ?>
                        </li>

                        <li>
                            <strong>Peso de carga:</strong>
                            <?= $viaje['peso_carga'] ?>
                        </li>

                        <li>
                            <strong>Fecha de salida:</strong>
                            <?= $viaje['fecha_salida'] ?>
                        </li>

                        <li>
                            <strong>Llegada estimada:</strong>
                            <?= $viaje['fecha_llegada'] ?>
                        </li>

                        <li>
                            <strong>Operador:</strong>
                            <?= $viaje['nombre_operador'] ?>
                        </li>

                        <li>
                            <strong>Monitor:</strong>
                            <?= $viaje['nombre_monitor'] ?>
                        </li>

                    </ul>

                </div>

            </div>

        </div>

        <div class="col-lg-6">

            <div class="monitor-card">

                <div class="monitor-card-header">
                    Comunicación por voz monitor ↔ chofer
                </div>

                <div class="monitor-card-body">

                    <div class="monitor-panel-dark">

                        <p>
                            <strong>Estado:</strong>
                            <span id="estadoVoz" class="text-info">
                                Preparando conexión de voz...
                            </span>
                        </p>

                        <p class="text-secondary">
                            La voz se conecta directamente con la computadora del camión.
                        </p>

                        <button
                            class="btn monitor-btn-primary w-100 mb-2"
                            onclick="iniciarVozPython('<?= $urlVozCamion ?>')"
                        >
                            Reintentar voz
                        </button>

                        <button
                            class="btn monitor-btn-danger w-100"
                            onclick="finalizarVozPython()"
                        >
                            Finalizar voz
                        </button>

                        <small class="text-secondary d-block mt-2">
                            El navegador puede pedir permiso para usar el micrófono.
                        </small>

                    </div>

                </div>

            </div>

        </div>

    </div>

    <?php if(!empty($viaje['observaciones'])): ?>

        <div class="monitor-card mt-3">

            <div class="monitor-card-header">
                Observaciones
            </div>

            <div class="monitor-card-body">

                <p class="mb-0">
                    <?= $viaje['observaciones'] ?>
                </p>

            </div>

        </div>

    <?php endif; ?>

    <div class="mt-4 mb-4">

        <a href="monitoreo.php" class="btn monitor-btn-primary">
            Regresar al monitoreo
        </a>

    </div>

</div>

<script src="https://cdn.socket.io/4.7.5/socket.io.min.js"></script>
<script src="../../assets/js/monitoreo.js"></script>
<script src="../../assets/js/voz_python.js"></script>

<script>
    const idViaje = <?= $viaje['id'] ?>;
    const urlVozCamion = "<?= $urlVozCamion ?>";

    actualizarMonitoreo(idViaje);

    setInterval(() =>
    {
        actualizarMonitoreo(idViaje);
    }, 3000);

    function registrarMonitorEnViaje()
    {
        let datos = new FormData();

        datos.append("id_viaje", idViaje);

        fetch("../../api/registrar_monitor_viaje.php",
        {
            method: "POST",
            body: datos
        });
    }

    registrarMonitorEnViaje();

    setInterval(() =>
    {
        registrarMonitorEnViaje();
    }, 5000);

    document.addEventListener("DOMContentLoaded", function()
    {
        setTimeout(() =>
        {
            if(urlVozCamion !== "")
            {
                iniciarVozPython(urlVozCamion);
            }
            else
            {
                document.getElementById("estadoVoz").innerText =
                    "No hay URL de voz para este camión";
            }
        }, 1000);
    });

    window.addEventListener("beforeunload", function()
    {
        if(typeof finalizarVozPython === "function")
        {
            finalizarVozPython();
        }
    });
</script>

<?php require_once "../templates/footer.php"; ?>