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
        "alerta" => 0,
        "monitor_conectado" => 0,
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

if(!$viaje)
{
    echo json_encode([
        "success" => true,
        "alerta" => 0,
        "monitor_conectado" => 0,
        "message" => "No hay viaje activo"
    ]);

    exit;
}

$id_viaje = $viaje['id'];

$query = "SELECT * FROM alertas
WHERE id_viaje = :id_viaje
AND atendida = 0
ORDER BY fecha DESC
LIMIT 1";

$stmt = $conn->prepare($query);

$stmt->bindParam(":id_viaje", $id_viaje);

$stmt->execute();

$alerta = $stmt->fetch(PDO::FETCH_ASSOC);

$query = "SELECT * FROM monitor_viaje_activo
WHERE id_viaje = :id_viaje
AND ultima_conexion >= DATE_SUB(NOW(), INTERVAL 5 SECOND)
ORDER BY ultima_conexion DESC
LIMIT 1";

$stmt = $conn->prepare($query);

$stmt->bindParam(":id_viaje", $id_viaje);

$stmt->execute();

$monitor = $stmt->fetch(PDO::FETCH_ASSOC);

echo json_encode([
    "success" => true,
    "id_viaje" => $id_viaje,
    "alerta" => $alerta ? 1 : 0,
    "monitor_conectado" => $monitor ? 1 : 0,
    "id_alerta" => $alerta['id'] ?? null,
    "tipo" => $alerta['tipo'] ?? null,
    "descripcion" => $alerta['descripcion'] ?? null
]);
?>