let socketVoz = null;
let audioContextVoz = null;
let streamMonitor = null;
let procesadorMonitor = null;
let sourceMonitor = null;
let siguienteTiempoAudio = 0;
let vozPythonIniciada = false;

const SAMPLE_RATE_VOZ = 16000;

async function iniciarVozPython(urlServidorVoz)
{
    if(vozPythonIniciada)
    {
        return;
    }

    vozPythonIniciada = true;

    try
    {
        document.getElementById("estadoVoz").innerText = "Solicitando micrófono...";

        streamMonitor = await navigator.mediaDevices.getUserMedia({
            audio: true,
            video: false
        });

        audioContextVoz = new AudioContext({
            sampleRate: SAMPLE_RATE_VOZ
        });

        socketVoz = io(urlServidorVoz, {
            transports: ["websocket", "polling"]
        });

        socketVoz.on("connect", function()
        {
            document.getElementById("estadoVoz").innerText = "Voz conectada al camión";
        });

        socketVoz.on("disconnect", function()
        {
            document.getElementById("estadoVoz").innerText = "Voz desconectada";
        });

        socketVoz.on("audio_chofer", function(data)
        {
            reproducirAudioChofer(data);
        });

        sourceMonitor = audioContextVoz.createMediaStreamSource(streamMonitor);

        procesadorMonitor = audioContextVoz.createScriptProcessor(4096, 1, 1);

        procesadorMonitor.onaudioprocess = function(event)
        {
            let input = event.inputBuffer.getChannelData(0);

            let pcm16 = convertirFloat32AInt16(input);

            if(socketVoz && socketVoz.connected)
            {
                socketVoz.emit("audio_monitor", pcm16.buffer);
            }
        };

        sourceMonitor.connect(procesadorMonitor);
        procesadorMonitor.connect(audioContextVoz.destination);
    }
    catch(error)
    {
        vozPythonIniciada = false;

        document.getElementById("estadoVoz").innerText =
            "Micrófono bloqueado o permiso denegado";

        console.log(error);
    }
}


function convertirFloat32AInt16(buffer)
{
    let resultado = new Int16Array(buffer.length);

    for(let i = 0; i < buffer.length; i++)
    {
        let s = Math.max(-1, Math.min(1, buffer[i]));

        resultado[i] = s < 0 ? s * 0x8000 : s * 0x7FFF;
    }

    return resultado;
}


function reproducirAudioChofer(data)
{
    if(!audioContextVoz)
    {
        return;
    }

    let arrayBuffer = data;

    if(data instanceof Blob)
    {
        data.arrayBuffer().then(buffer =>
        {
            reproducirAudioChofer(buffer);
        });

        return;
    }

    let pcm16 = new Int16Array(arrayBuffer);

    let audioBuffer = audioContextVoz.createBuffer(
        1,
        pcm16.length,
        SAMPLE_RATE_VOZ
    );

    let canal = audioBuffer.getChannelData(0);

    for(let i = 0; i < pcm16.length; i++)
    {
        canal[i] = pcm16[i] / 32768;
    }

    let source = audioContextVoz.createBufferSource();

    source.buffer = audioBuffer;
    source.connect(audioContextVoz.destination);

    let ahora = audioContextVoz.currentTime;

    if(siguienteTiempoAudio < ahora)
    {
        siguienteTiempoAudio = ahora;
    }

    source.start(siguienteTiempoAudio);

    siguienteTiempoAudio += audioBuffer.duration;
}


function finalizarVozPython()
{
    if(streamMonitor)
    {
        streamMonitor.getTracks().forEach(track =>
        {
            track.stop();
        });
    }

    if(procesadorMonitor)
    {
        procesadorMonitor.disconnect();
    }

    if(sourceMonitor)
    {
        sourceMonitor.disconnect();
    }

    if(socketVoz)
    {
        socketVoz.disconnect();
    }

    vozPythonIniciada = false;

    document.getElementById("estadoVoz").innerText = "Voz finalizada";
}