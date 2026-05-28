<?php

session_start();

header("Content-Type: application/json");

require_once "../controllers/AlertasController.php";

if(!isset($_SESSION['id']))
{
    echo json_encode([
        "success" => false,
        "message" => "Sesión no iniciada"
    ]);

    exit;
}

if($_SESSION['rol'] != "monitor")
{
    echo json_encode([
        "success" => false,
        "message" => "No aplica para este rol"
    ]);

    exit;
}

$controller = new AlertasController();

$alerta = $controller->listarActivasPorMonitor($_SESSION['id']);

if($alerta)
{
    echo json_encode([
        "success" => true,
        "hay_alerta" => true,
        "alerta" => $alerta
    ]);
}
else
{
    echo json_encode([
        "success" => true,
        "hay_alerta" => false
    ]);
}
?>