<?php

require_once __DIR__ . "/../config/Database.php";

class UsuariosModel
{
    private $conn;

    public function __construct()
    {
        $database = new Database();

        $this->conn = $database->connect();
    }

    public function login($usuario)
    {
        $query = "SELECT * FROM usuarios
        WHERE usuario = :usuario
        AND activo = 1";

        $stmt = $this->conn->prepare($query);

        $stmt->bindParam(":usuario", $usuario);

        $stmt->execute();

        return $stmt->fetch(PDO::FETCH_ASSOC);
    }

    public function listar()
    {
        $query = "SELECT * FROM usuarios
        ORDER BY id DESC";

        $stmt = $this->conn->prepare($query);

        $stmt->execute();

        return $stmt->fetchAll(PDO::FETCH_ASSOC);
    }

    public function crear($nombre, $usuario, $password, $rol, $telefono, $correo)
    {
        $query = "INSERT INTO usuarios
        (
            nombre,
            usuario,
            password,
            rol,
            telefono,
            correo,
            activo
        )
        VALUES
        (
            :nombre,
            :usuario,
            :password,
            :rol,
            :telefono,
            :correo,
            1
        )";

        $stmt = $this->conn->prepare($query);

        $stmt->bindParam(":nombre", $nombre);
        $stmt->bindParam(":usuario", $usuario);
        $stmt->bindParam(":password", $password);
        $stmt->bindParam(":rol", $rol);
        $stmt->bindParam(":telefono", $telefono);
        $stmt->bindParam(":correo", $correo);

        if($stmt->execute())
        {
            return $this->conn->lastInsertId();
        }

        return false;
    }

    public function obtener($id)
    {
        $query = "SELECT * FROM usuarios
        WHERE id = :id";

        $stmt = $this->conn->prepare($query);

        $stmt->bindParam(":id", $id);

        $stmt->execute();

        return $stmt->fetch(PDO::FETCH_ASSOC);
    }

    public function actualizar($id, $nombre, $usuario, $rol, $telefono, $correo)
    {
        $query = "UPDATE usuarios SET
        nombre = :nombre,
        usuario = :usuario,
        rol = :rol,
        telefono = :telefono,
        correo = :correo
        WHERE id = :id";

        $stmt = $this->conn->prepare($query);

        $stmt->bindParam(":id", $id);
        $stmt->bindParam(":nombre", $nombre);
        $stmt->bindParam(":usuario", $usuario);
        $stmt->bindParam(":rol", $rol);
        $stmt->bindParam(":telefono", $telefono);
        $stmt->bindParam(":correo", $correo);

        return $stmt->execute();
    }

    public function actualizarPassword($id, $password)
    {
        $query = "UPDATE usuarios SET
        password = :password
        WHERE id = :id";

        $stmt = $this->conn->prepare($query);

        $stmt->bindParam(":id", $id);
        $stmt->bindParam(":password", $password);

        return $stmt->execute();
    }

    public function desactivar($id)
    {
        $query = "UPDATE usuarios SET
        activo = 0
        WHERE id = :id";

        $stmt = $this->conn->prepare($query);

        $stmt->bindParam(":id", $id);

        return $stmt->execute();
    }

    public function activar($id)
    {
        $query = "UPDATE usuarios SET
        activo = 1
        WHERE id = :id";

        $stmt = $this->conn->prepare($query);

        $stmt->bindParam(":id", $id);

        return $stmt->execute();
    }

    public function usuarioExiste($usuario, $id = null)
    {
        if($id == null)
        {
            $query = "SELECT * FROM usuarios
            WHERE usuario = :usuario";
        }
        else
        {
            $query = "SELECT * FROM usuarios
            WHERE usuario = :usuario
            AND id != :id";
        }

        $stmt = $this->conn->prepare($query);

        $stmt->bindParam(":usuario", $usuario);

        if($id != null)
        {
            $stmt->bindParam(":id", $id);
        }

        $stmt->execute();

        return $stmt->fetch(PDO::FETCH_ASSOC);
    }

    public function crearPerfilRol($id_usuario, $rol)
    {
        if($rol == "chofer")
        {
            $query = "INSERT INTO choferes (id_usuario)
            SELECT :id_usuario
            WHERE NOT EXISTS (
                SELECT 1 FROM choferes WHERE id_usuario = :id_usuario
            )";
        }
        elseif($rol == "monitor")
        {
            $query = "INSERT INTO monitores (id_usuario)
            SELECT :id_usuario
            WHERE NOT EXISTS (
                SELECT 1 FROM monitores WHERE id_usuario = :id_usuario
            )";
        }
        elseif($rol == "operador")
        {
            $query = "INSERT INTO operadores (id_usuario)
            SELECT :id_usuario
            WHERE NOT EXISTS (
                SELECT 1 FROM operadores WHERE id_usuario = :id_usuario
            )";
        }
        else
        {
            return true;
        }

        $stmt = $this->conn->prepare($query);

        $stmt->bindParam(":id_usuario", $id_usuario);

        return $stmt->execute();
    }
}
?>