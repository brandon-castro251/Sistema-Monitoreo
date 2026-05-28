<?php

header("Content-Type: application/json");

require_once "../config/Database.php";

$database = new Database();

$conn = $database->connect();

$id_vehiculo = $_GET['id_vehiculo'] ?? null;

if($id_vehiculo == null)
{
    echo json_encode([
        "success" => false,
        "message" => "Falta id_vehiculo"
    ]);

    exit;
}

$query = "SELECT id 
FROM viajes
WHERE id_vehiculo = :id_vehiculo
AND activo = 1
AND estado IN ('en_ruta', 'retraso', 'emergencia')
ORDER BY id DESC
LIMIT 1";

$stmt = $conn->prepare($query);

$stmt->bindParam(":id_vehiculo", $id_vehiculo);

$stmt->execute();

$viaje = $stmt->fetch(PDO::FETCH_ASSOC);

if($viaje)
{
    echo json_encode([
        "success" => true,
        "id_viaje" => $viaje['id']
    ]);
}
else
{
    echo json_encode([
        "success" => false,
        "message" => "No hay viaje activo para este vehículo"
    ]);
}
?>