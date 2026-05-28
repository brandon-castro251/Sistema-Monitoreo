<?php

require_once __DIR__ . "/../models/AlertasModel.php";
require_once __DIR__ . "/AuditoriaController.php";

class AlertasController
{
    private $model;
    private $auditoria;

    public function __construct()
    {
        $this->model = new AlertasModel();

        $this->auditoria = new AuditoriaController();
    }

    public function crear($id_viaje, $tipo, $nivel_fatiga, $descripcion)
    {
        return $this->model->crear(
            $id_viaje,
            $tipo,
            $nivel_fatiga,
            $descripcion
        );
    }

    public function listar()
    {
        return $this->model->listar();
    }

    public function listarPorViaje($id_viaje)
    {
        return $this->model->listarPorViaje($id_viaje);
    }

    public function listarPorMonitor($id_usuario)
    {
        return $this->model->listarPorMonitor($id_usuario);
    }

    public function obtenerUltimaActiva($id_viaje)
    {
        return $this->model->obtenerUltimaActiva($id_viaje);
    }

    public function obtenerActivaPorViaje($id_viaje)
    {
        return $this->model->obtenerActivaPorViaje($id_viaje);
    }

    public function atender($id_alerta, $id_usuario)
    {
        $resultado = $this->model->atender($id_alerta);

        if($resultado)
        {
            $this->auditoria->registrar(
                $id_usuario,
                "Atender alerta",
                "alertas",
                $id_alerta,
                "Se marcó como atendida la alerta ID " . $id_alerta
            );
        }

        return $resultado;
    }

    public function atenderPorViaje($id_viaje, $id_usuario)
    {
        $resultado = $this->model->atenderPorViaje($id_viaje);

        if($resultado)
        {
            $this->auditoria->registrar(
                $id_usuario,
                "Atender alertas del viaje",
                "alertas",
                $id_viaje,
                "Se marcaron como atendidas las alertas activas del viaje ID " . $id_viaje
            );
        }

        return $resultado;
    }

    public function listarActivasPorMonitor($id_usuario)
    {
        return $this->model->listarActivasPorMonitor($id_usuario);
    }
}
?>