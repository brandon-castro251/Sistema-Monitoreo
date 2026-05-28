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
        "message" => "Falta id_vehiculo"
    ]);

    exit;
}

$query = "SELECT 
alertas.id,
alertas.tipo,
alertas.descripcion,
alertas.nivel_fatiga,
viajes.id AS id_viaje,
viajes.id_vehiculo

FROM alertas

INNER JOIN viajes 
ON alertas.id_viaje = viajes.id

WHERE viajes.id_vehiculo = :id_vehiculo
AND viajes.activo = 1
AND viajes.estado IN ('en_ruta', 'retraso', 'emergencia')
AND alertas.atendida = 0

ORDER BY alertas.fecha DESC
LIMIT 1";

$stmt = $conn->prepare($query);

$stmt->bindParam(":id_vehiculo", $id_vehiculo);

$stmt->execute();

$alerta = $stmt->fetch(PDO::FETCH_ASSOC);

if($alerta)
{
    echo json_encode([
        "success" => true,
        "alerta" => 1,
        "id_alerta" => $alerta['id'],
        "id_viaje" => $alerta['id_viaje'],
        "tipo" => $alerta['tipo'],
        "fatiga" => $alerta['nivel_fatiga'],
        "descripcion" => $alerta['descripcion']
    ]);
}
else
{
    echo json_encode([
        "success" => true,
        "alerta" => 0,
        "message" => "Sin alerta activa"
    ]);
}
?>