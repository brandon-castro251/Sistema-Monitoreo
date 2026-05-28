<?php

require_once __DIR__ . "/../models/MonitoreoModel.php";

class MonitoreoController
{
    private $model;

    public function __construct()
    {
        $this->model = new MonitoreoModel();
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
        return $this->model->guardar(
            $id_viaje,
            $fatiga,
            $ojos_cerrados,
            $cabeceo,
            $estado,
            $latitud,
            $longitud,
            $velocidad
        );
    }

    public function obtenerUltimo($id_viaje)
    {
        return $this->model->obtenerUltimo($id_viaje);
    }

    public function listarPorViaje($id_viaje)
    {
        return $this->model->listarPorViaje($id_viaje);
    }
}
?>