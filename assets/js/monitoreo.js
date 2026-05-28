function actualizarMonitoreo(idViaje)
{
    fetch("../../api/obtener_monitoreo.php?id_viaje=" + idViaje)
    .then(response => response.json())
    .then(data =>
    {
        if(data.success)
        {
            let monitoreo = data.monitoreo;
            let alerta = data.alerta;

            if(monitoreo)
            {
                let fatiga = monitoreo.fatiga ?? 0;

                document.getElementById("fatigaTexto").innerText = fatiga + "%";
                document.getElementById("fatigaBarra").style.width = fatiga + "%";

                if(monitoreo.ojos_cerrados == 1)
                {
                    document.getElementById("ojosTexto").innerText = "Cerrados";
                }
                else if(monitoreo.ojos_cerrados == 2)
                {
                    document.getElementById("ojosTexto").innerText = "No visibles";
                }
                else
                {
                    document.getElementById("ojosTexto").innerText = "Abiertos";
                }

                document.getElementById("cabeceoTexto").innerText =
                    monitoreo.cabeceo == 1 ? "Detectado" : "No detectado";

                document.getElementById("estadoTexto").innerText = monitoreo.estado;

                document.getElementById("fechaTexto").innerText = monitoreo.fecha;

                if(monitoreo.estado == "PELIGRO")
                {
                    document.getElementById("estadoBadge").className = "badge bg-danger";
                }
                else if(monitoreo.estado == "PRECAUCION")
                {
                    document.getElementById("estadoBadge").className = "badge bg-warning text-dark";
                }
                else
                {
                    document.getElementById("estadoBadge").className = "badge bg-success";
                }
            }

            if(alerta)
            {
                document.getElementById("alertaActiva").classList.remove("d-none");
                document.getElementById("alertaDescripcion").innerText = alerta.descripcion;
                document.getElementById("idAlerta").value = alerta.id;
                document.getElementById("btnAtender").disabled = false;
            }
            else
            {
                document.getElementById("alertaActiva").classList.add("d-none");
                document.getElementById("btnAtender").disabled = true;
            }
        }
    })
    .catch(error =>
    {
        console.log(error);
    });
}

function atenderAlerta()
{
    let idAlerta = document.getElementById("idAlerta").value;

    let datos = new FormData();

    datos.append("id_alerta", idAlerta);

    fetch("../../api/atender_alerta.php",
    {
        method: "POST",
        body: datos
    })
    .then(response => response.json())
    .then(data =>
    {
        if(data.success)
        {
            document.getElementById("alertaActiva").classList.add("d-none");
            document.getElementById("btnAtender").disabled = true;
            document.getElementById("idAlerta").value = "";

            actualizarMonitoreo(idViaje);
        }
    });
}