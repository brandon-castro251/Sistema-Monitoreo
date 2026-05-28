<?php

require_once __DIR__ . "/../models/AuditoriaModel.php";

class AuditoriaController
{
    private $model;

    public function __construct()
    {
        $this->model = new AuditoriaModel();
    }

    public function registrar(
        $id_usuario,
        $accion,
        $tabla,
        $registro_id,
        $descripcion
    )
    {
        return $this->model->registrar(
            $id_usuario,
            $accion,
            $tabla,
            $registro_id,
            $descripcion
        );
    }

    public function listar()
    {
        return $this->model->listar();
    }
}
?>