<?php

require_once __DIR__ . "/../config/Database.php";

class VehiculosModel
{
    private $conn;

    public function __construct()
    {
        $database = new Database();

        $this->conn = $database->connect();
    }

    public function listar()
    {
        $query = "SELECT * FROM vehiculos
        ORDER BY id DESC";

        $stmt = $this->conn->prepare($query);

        $stmt->execute();

        return $stmt->fetchAll(PDO::FETCH_ASSOC);
    }

    public function crear($placa, $modelo, $marca, $anio, $capacidad_carga, $estado)
    {
        $query = "INSERT INTO vehiculos
        (
            placa,
            modelo,
            marca,
            anio,
            capacidad_carga,
            estado,
            activo
        )
        VALUES
        (
            :placa,
            :modelo,
            :marca,
            :anio,
            :capacidad_carga,
            :estado,
            1
        )";

        $stmt = $this->conn->prepare($query);

        $stmt->bindParam(":placa", $placa);
        $stmt->bindParam(":modelo", $modelo);
        $stmt->bindParam(":marca", $marca);
        $stmt->bindParam(":anio", $anio);
        $stmt->bindParam(":capacidad_carga", $capacidad_carga);
        $stmt->bindParam(":estado", $estado);

        if($stmt->execute())
        {
            return $this->conn->lastInsertId();
        }

        return false;
    }

    public function obtener($id)
    {
        $query = "SELECT * FROM vehiculos
        WHERE id = :id";

        $stmt = $this->conn->prepare($query);

        $stmt->bindParam(":id", $id);

        $stmt->execute();

        return $stmt->fetch(PDO::FETCH_ASSOC);
    }

    public function actualizar($id, $placa, $modelo, $marca, $anio, $capacidad_carga, $estado)
    {
        $query = "UPDATE vehiculos SET
        placa = :placa,
        modelo = :modelo,
        marca = :marca,
        anio = :anio,
        capacidad_carga = :capacidad_carga,
        estado = :estado
        WHERE id = :id";

        $stmt = $this->conn->prepare($query);

        $stmt->bindParam(":id", $id);
        $stmt->bindParam(":placa", $placa);
        $stmt->bindParam(":modelo", $modelo);
        $stmt->bindParam(":marca", $marca);
        $stmt->bindParam(":anio", $anio);
        $stmt->bindParam(":capacidad_carga", $capacidad_carga);
        $stmt->bindParam(":estado", $estado);

        return $stmt->execute();
    }

    public function desactivar($id)
    {
        $query = "UPDATE vehiculos SET
        activo = 0
        WHERE id = :id";

        $stmt = $this->conn->prepare($query);

        $stmt->bindParam(":id", $id);

        return $stmt->execute();
    }

    public function activar($id)
    {
        $query = "UPDATE vehiculos SET
        activo = 1
        WHERE id = :id";

        $stmt = $this->conn->prepare($query);

        $stmt->bindParam(":id", $id);

        return $stmt->execute();
    }

    public function placaExiste($placa, $id = null)
    {
        if($id == null)
        {
            $query = "SELECT * FROM vehiculos
            WHERE placa = :placa";
        }
        else
        {
            $query = "SELECT * FROM vehiculos
            WHERE placa = :placa
            AND id != :id";
        }

        $stmt = $this->conn->prepare($query);

        $stmt->bindParam(":placa", $placa);

        if($id != null)
        {
            $stmt->bindParam(":id", $id);
        }

        $stmt->execute();

        return $stmt->fetch(PDO::FETCH_ASSOC);
    }
}
?>