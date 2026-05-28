<?php

require_once __DIR__ . "/../config/Database.php";

class AlertasModel
{
    private $conn;

    public function __construct()
    {
        $database = new Database();

        $this->conn = $database->connect();
    }

    public function crear($id_viaje, $tipo, $nivel_fatiga, $descripcion)
    {
        $query = "INSERT INTO alertas
        (
            id_viaje,
            tipo,
            nivel_fatiga,
            descripcion,
            atendida
        )
        VALUES
        (
            :id_viaje,
            :tipo,
            :nivel_fatiga,
            :descripcion,
            0
        )";

        $stmt = $this->conn->prepare($query);

        $stmt->bindParam(":id_viaje", $id_viaje);
        $stmt->bindParam(":tipo", $tipo);
        $stmt->bindParam(":nivel_fatiga", $nivel_fatiga);
        $stmt->bindParam(":descripcion", $descripcion);

        if($stmt->execute())
        {
            return $this->conn->lastInsertId();
        }

        return false;
    }

    public function listar()
    {
        $query = "SELECT 
        alertas.*,
        viajes.carga,
        usuarios.nombre AS nombre_chofer,
        rutas.origen,
        rutas.destino
        FROM alertas
        INNER JOIN viajes ON alertas.id_viaje = viajes.id
        INNER JOIN choferes ON viajes.id_chofer = choferes.id
        INNER JOIN usuarios ON choferes.id_usuario = usuarios.id
        INNER JOIN rutas ON viajes.id_ruta = rutas.id
        ORDER BY alertas.fecha DESC";

        $stmt = $this->conn->prepare($query);

        $stmt->execute();

        return $stmt->fetchAll(PDO::FETCH_ASSOC);
    }

    public function listarPorViaje($id_viaje)
    {
        $query = "SELECT * FROM alertas
        WHERE id_viaje = :id_viaje
        ORDER BY fecha DESC";

        $stmt = $this->conn->prepare($query);

        $stmt->bindParam(":id_viaje", $id_viaje);

        $stmt->execute();

        return $stmt->fetchAll(PDO::FETCH_ASSOC);
    }

    public function obtenerUltimaActiva($id_viaje)
    {
        $query = "SELECT * FROM alertas
        WHERE id_viaje = :id_viaje
        AND atendida = 0
        ORDER BY fecha DESC
        LIMIT 1";

        $stmt = $this->conn->prepare($query);

        $stmt->bindParam(":id_viaje", $id_viaje);

        $stmt->execute();

        return $stmt->fetch(PDO::FETCH_ASSOC);
    }

    public function atender($id)
    {
        $query = "UPDATE alertas SET
        atendida = 1
        WHERE id = :id";

        $stmt = $this->conn->prepare($query);

        $stmt->bindParam(":id", $id);

        return $stmt->execute();
    }

    public function listarActivasPorMonitor($id_usuario)
    {
        $query = "SELECT 
        alertas.*,
        viajes.id AS id_viaje,
        viajes.carga,
        usuarios.nombre AS nombre_chofer,
        rutas.origen,
        rutas.destino
        FROM alertas
        INNER JOIN viajes ON alertas.id_viaje = viajes.id
        INNER JOIN monitores ON viajes.id_monitor = monitores.id
        INNER JOIN choferes ON viajes.id_chofer = choferes.id
        INNER JOIN usuarios ON choferes.id_usuario = usuarios.id
        INNER JOIN rutas ON viajes.id_ruta = rutas.id
        WHERE monitores.id_usuario = :id_usuario
        AND alertas.atendida = 0
        AND viajes.activo = 1
        ORDER BY alertas.fecha DESC
        LIMIT 1";

        $stmt = $this->conn->prepare($query);

        $stmt->bindParam(":id_usuario", $id_usuario);

        $stmt->execute();

        return $stmt->fetch(PDO::FETCH_ASSOC);
    }

    public function obtenerActivaPorViaje($id_viaje)
    {
        $query = "SELECT * FROM alertas
        WHERE id_viaje = :id_viaje
        AND atendida = 0
        ORDER BY fecha DESC
        LIMIT 1";

        $stmt = $this->conn->prepare($query);

        $stmt->bindParam(":id_viaje", $id_viaje);

        $stmt->execute();

        return $stmt->fetch(PDO::FETCH_ASSOC);
    }

    public function atenderPorViaje($id_viaje)
    {
        $query = "UPDATE alertas SET
        atendida = 1
        WHERE id_viaje = :id_viaje
        AND atendida = 0";

        $stmt = $this->conn->prepare($query);

        $stmt->bindParam(":id_viaje", $id_viaje);

        return $stmt->execute();
    }

    public function listarPorMonitor($id_usuario)
    {
        $query = "SELECT 
        alertas.*,

        viajes.id AS id_viaje,
        viajes.carga,
        viajes.estado AS estado_viaje,
        viajes.fecha_salida,
        viajes.fecha_llegada,

        chofer_usuario.nombre AS nombre_chofer,

        rutas.origen,
        rutas.destino,

        vehiculos.placa,
        vehiculos.marca,
        vehiculos.modelo

        FROM alertas

        INNER JOIN viajes 
        ON alertas.id_viaje = viajes.id

        INNER JOIN monitores 
        ON viajes.id_monitor = monitores.id

        INNER JOIN choferes 
        ON viajes.id_chofer = choferes.id

        INNER JOIN usuarios AS chofer_usuario 
        ON choferes.id_usuario = chofer_usuario.id

        INNER JOIN rutas 
        ON viajes.id_ruta = rutas.id

        INNER JOIN vehiculos 
        ON viajes.id_vehiculo = vehiculos.id

        WHERE monitores.id_usuario = :id_usuario

        ORDER BY alertas.fecha DESC";

        $stmt = $this->conn->prepare($query);

        $stmt->bindParam(":id_usuario", $id_usuario);

        $stmt->execute();

        return $stmt->fetchAll(PDO::FETCH_ASSOC);
    }
}
?>