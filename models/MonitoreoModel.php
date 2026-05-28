<?php

require_once __DIR__ . "/../config/Database.php";

class MonitoreoModel
{
    private $conn;

    public function __construct()
    {
        $database = new Database();

        $this->conn = $database->connect();
    }

    public function guardar(
        $id_viaje,
        $fatiga,
        $ojos_cerrados,
        $cabeceo,
        $estado,
        $latitud,
        $longitud,
        $velocidad
    )
    {
        $query = "INSERT INTO monitoreo
        (
            id_viaje,
            fatiga,
            ojos_cerrados,
            cabeceo,
            estado,
            latitud,
            longitud,
            velocidad
        )
        VALUES
        (
            :id_viaje,
            :fatiga,
            :ojos_cerrados,
            :cabeceo,
            :estado,
            :latitud,
            :longitud,
            :velocidad
        )";

        $stmt = $this->conn->prepare($query);

        $stmt->bindParam(":id_viaje", $id_viaje);
        $stmt->bindParam(":fatiga", $fatiga);
        $stmt->bindParam(":ojos_cerrados", $ojos_cerrados);
        $stmt->bindParam(":cabeceo", $cabeceo);
        $stmt->bindParam(":estado", $estado);
        $stmt->bindParam(":latitud", $latitud);
        $stmt->bindParam(":longitud", $longitud);
        $stmt->bindParam(":velocidad", $velocidad);

        return $stmt->execute();
    }

    public function obtenerUltimo($id_viaje)
    {
        $query = "SELECT * FROM monitoreo
        WHERE id_viaje = :id_viaje
        ORDER BY fecha DESC
        LIMIT 1";

        $stmt = $this->conn->prepare($query);

        $stmt->bindParam(":id_viaje", $id_viaje);

        $stmt->execute();

        return $stmt->fetch(PDO::FETCH_ASSOC);
    }

    public function listarPorViaje($id_viaje)
    {
        $query = "SELECT * FROM monitoreo
        WHERE id_viaje = :id_viaje
        ORDER BY fecha DESC";

        $stmt = $this->conn->prepare($query);

        $stmt->bindParam(":id_viaje", $id_viaje);

        $stmt->execute();

        return $stmt->fetchAll(PDO::FETCH_ASSOC);
    }
}
?>