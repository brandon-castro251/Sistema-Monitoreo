<?php

require_once __DIR__ . "/../models/UsuariosModel.php";
require_once __DIR__ . "/AuditoriaController.php";

class UsuariosController
{
    private $model;
    private $auditoria;

    public function __construct()
    {
        $this->model = new UsuariosModel();

        $this->auditoria = new AuditoriaController();
    }

    public function login($usuario, $password)
    {
        $user = $this->model->login($usuario);

        if($user)
        {
            if(password_verify($password, $user['password']))
            {
                $_SESSION['id'] = $user['id'];

                $_SESSION['nombre'] = $user['nombre'];

                $_SESSION['rol'] = $user['rol'];

                $this->auditoria->registrar(
                    $user['id'],
                    "Inicio de sesión",
                    "usuarios",
                    $user['id'],
                    "El usuario " . $user['nombre'] . " inició sesión con rol " . $user['rol']
                );

                return true;
            }
        }

        return false;
    }

    public function listar()
    {
        return $this->model->listar();
    }

    public function crear($nombre, $usuario, $password, $rol, $telefono, $correo, $id_admin)
    {
        if($this->model->usuarioExiste($usuario))
        {
            return "existe";
        }

        $passwordSeguro = password_hash($password, PASSWORD_DEFAULT);

        $idNuevo = $this->model->crear(
            $nombre,
            $usuario,
            $passwordSeguro,
            $rol,
            $telefono,
            $correo
        );

        if($idNuevo)
        {
            $this->model->crearPerfilRol($idNuevo, $rol);

            $this->auditoria->registrar(
                $id_admin,
                "Crear usuario",
                "usuarios",
                $idNuevo,
                "Se creó el usuario " . $nombre . " con rol " . $rol
            );

            return true;
        }

        return false;
    }

    public function obtener($id)
    {
        return $this->model->obtener($id);
    }

    public function actualizar($id, $nombre, $usuario, $rol, $telefono, $correo, $password, $id_admin)
    {
        if($this->model->usuarioExiste($usuario, $id))
        {
            return "existe";
        }

        $actualizar = $this->model->actualizar(
            $id,
            $nombre,
            $usuario,
            $rol,
            $telefono,
            $correo
        );

        if($password != "")
        {
            $passwordSeguro = password_hash($password, PASSWORD_DEFAULT);

            $this->model->actualizarPassword($id, $passwordSeguro);
        }

        if($actualizar)
        {
            $this->model->crearPerfilRol($id, $rol);

            $this->auditoria->registrar(
                $id_admin,
                "Editar usuario",
                "usuarios",
                $id,
                "Se modificó el usuario " . $nombre . " con rol " . $rol
            );

            return true;
        }

        return false;
    }

    public function desactivar($id, $id_admin)
    {
        $usuario = $this->model->obtener($id);

        $resultado = $this->model->desactivar($id);

        if($resultado)
        {
            $this->auditoria->registrar(
                $id_admin,
                "Desactivar usuario",
                "usuarios",
                $id,
                "Se desactivó el usuario " . $usuario['nombre']
            );
        }

        return $resultado;
    }

    public function activar($id, $id_admin)
    {
        $usuario = $this->model->obtener($id);

        $resultado = $this->model->activar($id);

        if($resultado)
        {
            $this->auditoria->registrar(
                $id_admin,
                "Activar usuario",
                "usuarios",
                $id,
                "Se activó el usuario " . $usuario['nombre']
            );
        }

        return $resultado;
    }
}
?>