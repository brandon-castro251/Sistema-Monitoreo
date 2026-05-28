<?php

require_once __DIR__ . "/../config/Database.php";

class RutasModel
{
    private $conn;

    public function __construct()
    {
        $database = new Database();

        $this->conn = $database->connect();
    }

    public function listar()
    {
        $query = "SELECT * FROM rutas
        ORDER BY id DESC";

        $stmt = $this->conn->prepare($query);

        $stmt->execute();

        return $stmt->fetchAll(PDO::FETCH_ASSOC);
    }

    public function crear($origen, $destino, $distancia_km, $tiempo_estimado, $descripcion)
    {
        $query = "INSERT INTO rutas
        (
            origen,
            destino,
            distancia_km,
            tiempo_estimado,
            descripcion,
            activo
        )
        VALUES
        (
            :origen,
            :destino,
            :distancia_km,
            :tiempo_estimado,
            :descripcion,
            1
        )";

        $stmt = $this->conn->prepare($query);

        $stmt->bindParam(":origen", $origen);
        $stmt->bindParam(":destino", $destino);
        $stmt->bindParam(":distancia_km", $distancia_km);
        $stmt->bindParam(":tiempo_estimado", $tiempo_estimado);
        $stmt->bindParam(":descripcion", $descripcion);

        if($stmt->execute())
        {
            return $this->conn->lastInsertId();
        }

        return false;
    }

    public function obtener($id)
    {
        $query = "SELECT * FROM rutas
        WHERE id = :id";

        $stmt = $this->conn->prepare($query);

        $stmt->bindParam(":id", $id);

        $stmt->execute();

        return $stmt->fetch(PDO::FETCH_ASSOC);
    }

    public function actualizar($id, $origen, $destino, $distancia_km, $tiempo_estimado, $descripcion)
    {
        $query = "UPDATE rutas SET
        origen = :origen,
        destino = :destino,
        distancia_km = :distancia_km,
        tiempo_estimado = :tiempo_estimado,
        descripcion = :descripcion
        WHERE id = :id";

        $stmt = $this->conn->prepare($query);

        $stmt->bindParam(":id", $id);
        $stmt->bindParam(":origen", $origen);
        $stmt->bindParam(":destino", $destino);
        $stmt->bindParam(":distancia_km", $distancia_km);
        $stmt->bindParam(":tiempo_estimado", $tiempo_estimado);
        $stmt->bindParam(":descripcion", $descripcion);

        return $stmt->execute();
    }

    public function desactivar($id)
    {
        $query = "UPDATE rutas SET
        activo = 0
        WHERE id = :id";

        $stmt = $this->conn->prepare($query);

        $stmt->bindParam(":id", $id);

        return $stmt->execute();
    }

    public function activar($id)
    {
        $query = "UPDATE rutas SET
        activo = 1
        WHERE id = :id";

        $stmt = $this->conn->prepare($query);

        $stmt->bindParam(":id", $id);

        return $stmt->execute();
    }
}
?>