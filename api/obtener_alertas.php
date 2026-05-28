<?php

header("Content-Type: application/json");

require_once "../controllers/AlertasController.php";

$controller = new AlertasController();

if(isset($_GET['id_viaje']))
{
    $alertas = $controller->listarPorViaje($_GET['id_viaje']);
}
else
{
    $alertas = $controller->listar();
}

echo json_encode([
    "success" => true,
    "alertas" => $alertas
]);
?>