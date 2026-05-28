<?php

header("Content-Type: application/json");

require_once "../controllers/MonitoreoController.php";
require_once "../controllers/AlertasController.php";

$id_viaje = $_GET['id_viaje'] ?? null;

if($id_viaje == null)
{
    echo json_encode([
        "success" => false,
        "message" => "Falta id_viaje"
    ]);

    exit;
}

$monitoreoController = new MonitoreoController();

$alertasController = new AlertasController();

$monitoreo = $monitoreoController->obtenerUltimo($id_viaje);

$alerta = $alertasController->obtenerUltimaActiva($id_viaje);

echo json_encode([
    "success" => true,
    "monitoreo" => $monitoreo,
    "alerta" => $alerta
]);
?>