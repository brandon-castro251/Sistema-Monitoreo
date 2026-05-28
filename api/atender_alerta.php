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

$controller = new AlertasController();

if(isset($_POST['id_viaje']))
{
    $resultado = $controller->atenderPorViaje(
        $_POST['id_viaje'],
        $_SESSION['id']
    );

    echo json_encode([
        "success" => $resultado
    ]);

    exit;
}

$id_alerta = $_POST['id_alerta'] ?? null;

if($id_alerta == null)
{
    echo json_encode([
        "success" => false,
        "message" => "Falta id_alerta"
    ]);

    exit;
}

$resultado = $controller->atender($id_alerta, $_SESSION['id']);

echo json_encode([
    "success" => $resultado
]);
?>