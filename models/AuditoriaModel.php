<?php

require_once __DIR__ . "/../config/Database.php";

class AuditoriaModel
{
    private $conn;

    public function __construct()
    {
        $database = new Database();

        $this->conn = $database->connect();
    }

    public function registrar(
        $id_usuario,
        $accion,
        $tabla,
        $registro_id,
        $descripcion
    )
    {
        $query = "INSERT INTO auditoria
        (
            id_usuario,
            accion,
            tabla_afectada,
            registro_id,
            descripcion
        )
        VALUES
        (
            :id_usuario,
            :accion,
            :tabla,
            :registro_id,
            :descripcion
        )";

        $stmt = $this->conn->prepare($query);

        $stmt->bindParam(":id_usuario", $id_usuario);
        $stmt->bindParam(":accion", $accion);
        $stmt->bindParam(":tabla", $tabla);
        $stmt->bindParam(":registro_id", $registro_id);
        $stmt->bindParam(":descripcion", $descripcion);

        return $stmt->execute();
    }

    public function listar()
    {
        $query = "SELECT auditoria.*, usuarios.nombre, usuarios.usuario, usuarios.rol
        FROM auditoria
        LEFT JOIN usuarios ON auditoria.id_usuario = usuarios.id
        ORDER BY auditoria.fecha DESC";

        $stmt = $this->conn->prepare($query);

        $stmt->execute();

        return $stmt->fetchAll(PDO::FETCH_ASSOC);
    }
}
?>