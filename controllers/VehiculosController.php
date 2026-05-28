<?php

require_once __DIR__ . "/../models/VehiculosModel.php";
require_once __DIR__ . "/AuditoriaController.php";

class VehiculosController
{
    private $model;
    private $auditoria;

    public function __construct()
    {
        $this->model = new VehiculosModel();

        $this->auditoria = new AuditoriaController();
    }

    public function listar()
    {
        return $this->model->listar();
    }

    public function crear($placa, $modelo, $marca, $anio, $capacidad_carga, $estado, $id_admin)
    {
        if($this->model->placaExiste($placa))
        {
            return "existe";
        }

        $idNuevo = $this->model->crear(
            $placa,
            $modelo,
            $marca,
            $anio,
            $capacidad_carga,
            $estado
        );

        if($idNuevo)
        {
            $this->auditoria->registrar(
                $id_admin,
                "Crear vehículo",
                "vehiculos",
                $idNuevo,
                "Se creó el vehículo con placa " . $placa
            );

            return true;
        }

        return false;
    }

    public function obtener($id)
    {
        return $this->model->obtener($id);
    }

    public function actualizar($id, $placa, $modelo, $marca, $anio, $capacidad_carga, $estado, $id_admin)
    {
        if($this->model->placaExiste($placa, $id))
        {
            return "existe";
        }

        $resultado = $this->model->actualizar(
            $id,
            $placa,
            $modelo,
            $marca,
            $anio,
            $capacidad_carga,
            $estado
        );

        if($resultado)
        {
            $this->auditoria->registrar(
                $id_admin,
                "Editar vehículo",
                "vehiculos",
                $id,
                "Se modificó el vehículo con placa " . $placa
            );
        }

        return $resultado;
    }

    public function desactivar($id, $id_admin)
    {
        $vehiculo = $this->model->obtener($id);

        $resultado = $this->model->desactivar($id);

        if($resultado)
        {
            $this->auditoria->registrar(
                $id_admin,
                "Desactivar vehículo",
                "vehiculos",
                $id,
                "Se desactivó el vehículo con placa " . $vehiculo['placa']
            );
        }

        return $resultado;
    }

    public function activar($id, $id_admin)
    {
        $vehiculo = $this->model->obtener($id);

        $resultado = $this->model->activar($id);

        if($resultado)
        {
            $this->auditoria->registrar(
                $id_admin,
                "Activar vehículo",
                "vehiculos",
                $id,
                "Se activó el vehículo con placa " . $vehiculo['placa']
            );
        }

        return $resultado;
    }
}
?>