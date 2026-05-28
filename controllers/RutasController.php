<?php

require_once __DIR__ . "/../models/RutasModel.php";
require_once __DIR__ . "/AuditoriaController.php";

class RutasController
{
    private $model;
    private $auditoria;

    public function __construct()
    {
        $this->model = new RutasModel();

        $this->auditoria = new AuditoriaController();
    }

    public function listar()
    {
        return $this->model->listar();
    }

    public function crear($origen, $destino, $distancia_km, $tiempo_estimado, $descripcion, $id_admin)
    {
        $idNueva = $this->model->crear(
            $origen,
            $destino,
            $distancia_km,
            $tiempo_estimado,
            $descripcion
        );

        if($idNueva)
        {
            $this->auditoria->registrar(
                $id_admin,
                "Crear ruta",
                "rutas",
                $idNueva,
                "Se creó la ruta de " . $origen . " a " . $destino
            );

            return true;
        }

        return false;
    }

    public function obtener($id)
    {
        return $this->model->obtener($id);
    }

    public function actualizar($id, $origen, $destino, $distancia_km, $tiempo_estimado, $descripcion, $id_admin)
    {
        $resultado = $this->model->actualizar(
            $id,
            $origen,
            $destino,
            $distancia_km,
            $tiempo_estimado,
            $descripcion
        );

        if($resultado)
        {
            $this->auditoria->registrar(
                $id_admin,
                "Editar ruta",
                "rutas",
                $id,
                "Se modificó la ruta de " . $origen . " a " . $destino
            );
        }

        return $resultado;
    }

    public function desactivar($id, $id_admin)
    {
        $ruta = $this->model->obtener($id);

        $resultado = $this->model->desactivar($id);

        if($resultado)
        {
            $this->auditoria->registrar(
                $id_admin,
                "Desactivar ruta",
                "rutas",
                $id,
                "Se desactivó la ruta de " . $ruta['origen'] . " a " . $ruta['destino']
            );
        }

        return $resultado;
    }

    public function activar($id, $id_admin)
    {
        $ruta = $this->model->obtener($id);

        $resultado = $this->model->activar($id);

        if($resultado)
        {
            $this->auditoria->registrar(
                $id_admin,
                "Activar ruta",
                "rutas",
                $id,
                "Se activó la ruta de " . $ruta['origen'] . " a " . $ruta['destino']
            );
        }

        return $resultado;
    }
}
?>