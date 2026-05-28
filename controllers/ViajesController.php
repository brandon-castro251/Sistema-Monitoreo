<?php

require_once __DIR__ . "/../models/ViajesModel.php";
require_once __DIR__ . "/AuditoriaController.php";

class ViajesController
{
    private $model;
    private $auditoria;

    public function __construct()
    {
        $this->model = new ViajesModel();

        $this->auditoria = new AuditoriaController();
    }

    public function listar()
    {
        return $this->model->listar();
    }

    public function listarPorOperador($id_usuario)
    {
        return $this->model->listarPorOperador($id_usuario);
    }

    public function crear(
        $id_chofer,
        $id_monitor,
        $id_operador,
        $id_ruta,
        $id_vehiculo,
        $carga,
        $peso_carga,
        $fecha_salida,
        $fecha_llegada,
        $estado,
        $observaciones,
        $id_usuario
    )
    {
        $idNuevo = $this->model->crear(
            $id_chofer,
            $id_monitor,
            $id_operador,
            $id_ruta,
            $id_vehiculo,
            $carga,
            $peso_carga,
            $fecha_salida,
            $fecha_llegada,
            $estado,
            $observaciones
        );

        if($idNuevo)
        {
            $this->auditoria->registrar(
                $id_usuario,
                "Crear viaje",
                "viajes",
                $idNuevo,
                "Se creó un nuevo viaje con carga: " . $carga
            );

            return true;
        }

        return false;
    }

    public function obtener($id)
    {
        return $this->model->obtener($id);
    }

    public function actualizar(
        $id,
        $id_chofer,
        $id_monitor,
        $id_ruta,
        $id_vehiculo,
        $carga,
        $peso_carga,
        $fecha_salida,
        $fecha_llegada,
        $estado,
        $observaciones,
        $id_usuario
    )
    {
        $resultado = $this->model->actualizar(
            $id,
            $id_chofer,
            $id_monitor,
            $id_ruta,
            $id_vehiculo,
            $carga,
            $peso_carga,
            $fecha_salida,
            $fecha_llegada,
            $estado,
            $observaciones
        );

        if($resultado)
        {
            $this->auditoria->registrar(
                $id_usuario,
                "Editar viaje",
                "viajes",
                $id,
                "Se modificó el viaje ID " . $id . " con carga: " . $carga
            );
        }

        return $resultado;
    }

    public function desactivar($id, $id_usuario)
    {
        $resultado = $this->model->desactivar($id);

        if($resultado)
        {
            $this->auditoria->registrar(
                $id_usuario,
                "Cancelar viaje",
                "viajes",
                $id,
                "Se canceló el viaje ID " . $id
            );
        }

        return $resultado;
    }

    public function activar($id, $id_usuario)
    {
        $resultado = $this->model->activar($id);

        if($resultado)
        {
            $this->auditoria->registrar(
                $id_usuario,
                "Reactivar viaje",
                "viajes",
                $id,
                "Se reactivó el viaje ID " . $id
            );
        }

        return $resultado;
    }

    public function listarChoferes()
    {
        return $this->model->listarChoferes();
    }

    public function listarMonitores()
    {
        return $this->model->listarMonitores();
    }

    public function listarRutas()
    {
        return $this->model->listarRutas();
    }

    public function listarVehiculos()
    {
        return $this->model->listarVehiculos();
    }

    public function obtenerOperadorPorUsuario($id_usuario)
    {
        return $this->model->obtenerOperadorPorUsuario($id_usuario);
    }
    public function listarPorMonitor($id_usuario)
    {
        return $this->model->listarPorMonitor($id_usuario);
    }

    public function obtenerDetalle($id)
    {
        return $this->model->obtenerDetalle($id);
    }
    
    public function finalizar($id, $id_usuario)
    {
        $resultado = $this->model->finalizar($id);

        if($resultado)
        {
            $this->auditoria->registrar(
                $id_usuario,
                "Finalizar viaje",
                "viajes",
                $id,
                "Se marcó como finalizado el viaje ID " . $id
            );
        }

        return $resultado;
    }

    public function marcarRetrasados()
    {
        return $this->model->marcarRetrasados();
    }
}
?>