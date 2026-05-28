<?php

header("Content-Type: application/json");

require_once "../controllers/MonitoreoController.php";
require_once "../controllers/AlertasController.php";

$monitoreo = new MonitoreoController();

$alertas = new AlertasController();

$id_viaje = $_POST['id_viaje'] ?? null;
$fatiga = $_POST['fatiga'] ?? 0;
$ojos_cerrados = $_POST['ojos_cerrados'] ?? 0;
$cabeceo = $_POST['cabeceo'] ?? 0;
$estado = $_POST['estado'] ?? "NORMAL";
$latitud = $_POST['latitud'] ?? null;
$longitud = $_POST['longitud'] ?? null;
$velocidad = $_POST['velocidad'] ?? null;
$alerta = $_POST['alerta'] ?? 0;

if($id_viaje == null)
{
    echo json_encode([
        "success" => false,
        "message" => "Falta id_viaje"
    ]);

    exit;
}

$guardar = $monitoreo->guardar(
    $id_viaje,
    $fatiga,
    $ojos_cerrados,
    $cabeceo,
    $estado,
    $latitud,
    $longitud,
    $velocidad
);

if($alerta == 1)
{
    $alertaActiva = $alertas->obtenerActivaPorViaje($id_viaje);

    if(!$alertaActiva)
    {
        $tipo = "somnolencia";

        $descripcion = "La IA detectó posible somnolencia en el chofer.";

        if($fatiga >= 70)
        {
            $tipo = "fatiga";
            $descripcion = "La IA detectó nivel alto de fatiga.";
        }

        $idAlerta = $alertas->crear(
            $id_viaje,
            $tipo,
            $fatiga,
            $descripcion
        );

        if($idAlerta)
        {
            require_once "../controllers/TelegramController.php";

            $telegram = new TelegramController();

            $telegram->enviarAlerta(
                $idAlerta,
                $id_viaje,
                $descripcion
            );
        }
    }
}
echo json_encode([
    "success" => $guardar,
    "message" => "Datos recibidos correctamente"
]);
?>