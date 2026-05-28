function obtenerIdViajeActual()
{
    let url = new URL(window.location.href);

    if(window.location.pathname.includes("detalle_viaje.php"))
    {
        return url.searchParams.get("id");
    }

    return null;
}

function revisarAlertaMonitor()
{
    fetch("../../api/alerta_monitor.php")
    .then(response => response.json())
    .then(data =>
    {
        console.log("Respuesta de alerta_monitor.php:", data);

        if(data.success && data.hay_alerta)
        {
            let alerta = data.alerta;

            let viajeActual = obtenerIdViajeActual();

            if(viajeActual == alerta.id_viaje)
            {
                console.log("El monitor ya está viendo este viaje, no se muestra popup.");
                return;
            }

            let alertaMostrada = sessionStorage.getItem("alertaMostrada_" + alerta.id);

            if(alertaMostrada == "1")
            {
                console.log("Esta alerta ya fue mostrada en esta sesión.");
                return;
            }

            sessionStorage.setItem("alertaMostrada_" + alerta.id, "1");

            let modalAlerta = document.getElementById("modalAlertaMonitor");

            if(!modalAlerta)
            {
                alert("ALERTA: " + alerta.descripcion);
                return;
            }

            document.getElementById("popupAlertaTitulo").innerText =
                "Alerta de " + alerta.tipo.toUpperCase();

            document.getElementById("popupAlertaTexto").innerText =
                alerta.descripcion;

            document.getElementById("popupAlertaChofer").innerText =
                alerta.nombre_chofer;

            document.getElementById("popupAlertaRuta").innerText =
                alerta.origen + " → " + alerta.destino;

            document.getElementById("popupAlertaFatiga").innerText =
                alerta.nivel_fatiga + "%";

            document.getElementById("popupAlertaFecha").innerText =
                alerta.fecha;

            document.getElementById("popupAlertaLink").href =
                "../../views/monitor/detalle_viaje.php?id=" + alerta.id_viaje;

            if(typeof bootstrap !== "undefined")
            {
                let modal = new bootstrap.Modal(modalAlerta);
                modal.show();
            }
            else
            {
                alert("ALERTA: " + alerta.descripcion);
            }

            reproducirSonidoAlerta();
        }
    })
    .catch(error =>
    {
        console.log("Error revisando alertas:", error);
    });
}

function reproducirSonidoAlerta()
{
    let audio = new Audio("../../assets/audio/alerta.mp3");

    audio.play().catch(() =>
    {
        console.log("Audio bloqueado o no encontrado.");
    });
}

document.addEventListener("DOMContentLoaded", function()
{
    console.log("popup_alertas.js cargado");

    revisarAlertaMonitor();

    setInterval(revisarAlertaMonitor, 3000);
});