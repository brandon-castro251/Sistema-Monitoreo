<?php

session_start();

header("Content-Type: application/json");

require_once "../config/Database.php";

if(!isset($_SESSION['id']))
{
    echo json_encode([
        "success" => false,
        "message" => "Sesión no iniciada"
    ]);

    exit;
}

if($_SESSION['rol'] != "monitor" && $_SESSION['rol'] != "admin")
{
    echo json_encode([
        "success" => false,
        "message" => "Rol no permitido"
    ]);

    exit;
}

$id_viaje = $_POST['id_viaje'] ?? null;

if($id_viaje == null)
{
    echo json_encode([
        "success" => false,
        "message" => "Falta id_viaje"
    ]);

    exit;
}

$database = new Database();

$conn = $database->connect();

$query = "SELECT * FROM monitor_viaje_activo
WHERE id_viaje = :id_viaje
AND id_usuario_monitor = :id_usuario_monitor";

$stmt = $conn->prepare($query);

$stmt->bindParam(":id_viaje", $id_viaje);
$stmt->bindParam(":id_usuario_monitor", $_SESSION['id']);

$stmt->execute();

$existe = $stmt->fetch(PDO::FETCH_ASSOC);

if($existe)
{
    $query = "UPDATE monitor_viaje_activo SET
    ultima_conexion = NOW()
    WHERE id_viaje = :id_viaje
    AND id_usuario_monitor = :id_usuario_monitor";
}
else
{
    $query = "INSERT INTO monitor_viaje_activo
    (
        id_viaje,
        id_usuario_monitor,
        ultima_conexion
    )
    VALUES
    (
        :id_viaje,
        :id_usuario_monitor,
        NOW()
    )";
}

$stmt = $conn->prepare($query);

$stmt->bindParam(":id_viaje", $id_viaje);
$stmt->bindParam(":id_usuario_monitor", $_SESSION['id']);

$resultado = $stmt->execute();

echo json_encode([
    "success" => $resultado
]);
?>