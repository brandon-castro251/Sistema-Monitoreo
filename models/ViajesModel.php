<?php

require_once __DIR__ . "/../config/Database.php";

class ViajesModel
{
    private $conn;

    public function __construct()
    {
        $database = new Database();

        $this->conn = $database->connect();
    }

    public function listar()
    {
        $query = "SELECT 
        viajes.*,

        chofer_usuario.nombre AS nombre_chofer,
        monitor_usuario.nombre AS nombre_monitor,
        operador_usuario.nombre AS nombre_operador,

        rutas.origen,
        rutas.destino,

        vehiculos.placa,
        vehiculos.marca,
        vehiculos.modelo

        FROM viajes

        INNER JOIN choferes ON viajes.id_chofer = choferes.id
        INNER JOIN usuarios AS chofer_usuario ON choferes.id_usuario = chofer_usuario.id

        LEFT JOIN monitores ON viajes.id_monitor = monitores.id
        LEFT JOIN usuarios AS monitor_usuario ON monitores.id_usuario = monitor_usuario.id

        LEFT JOIN operadores ON viajes.id_operador = operadores.id
        LEFT JOIN usuarios AS operador_usuario ON operadores.id_usuario = operador_usuario.id

        INNER JOIN rutas ON viajes.id_ruta = rutas.id
        INNER JOIN vehiculos ON viajes.id_vehiculo = vehiculos.id

        ORDER BY viajes.id DESC";

        $stmt = $this->conn->prepare($query);

        $stmt->execute();

        return $stmt->fetchAll(PDO::FETCH_ASSOC);
    }

    public function listarPorOperador($id_usuario)
    {
        $query = "SELECT 
        viajes.*,

        chofer_usuario.nombre AS nombre_chofer,
        monitor_usuario.nombre AS nombre_monitor,

        rutas.origen,
        rutas.destino,

        vehiculos.placa,
        vehiculos.marca,
        vehiculos.modelo

        FROM viajes

        INNER JOIN operadores ON viajes.id_operador = operadores.id

        INNER JOIN choferes ON viajes.id_chofer = choferes.id
        INNER JOIN usuarios AS chofer_usuario ON choferes.id_usuario = chofer_usuario.id

        LEFT JOIN monitores ON viajes.id_monitor = monitores.id
        LEFT JOIN usuarios AS monitor_usuario ON monitores.id_usuario = monitor_usuario.id

        INNER JOIN rutas ON viajes.id_ruta = rutas.id
        INNER JOIN vehiculos ON viajes.id_vehiculo = vehiculos.id

        WHERE operadores.id_usuario = :id_usuario

        ORDER BY viajes.id DESC";

        $stmt = $this->conn->prepare($query);

        $stmt->bindParam(":id_usuario", $id_usuario);

        $stmt->execute();

        return $stmt->fetchAll(PDO::FETCH_ASSOC);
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
        $observaciones
    )
    {
        $query = "INSERT INTO viajes
        (
            id_chofer,
            id_monitor,
            id_operador,
            id_ruta,
            id_vehiculo,
            carga,
            peso_carga,
            fecha_salida,
            fecha_llegada,
            estado,
            observaciones,
            activo
        )
        VALUES
        (
            :id_chofer,
            :id_monitor,
            :id_operador,
            :id_ruta,
            :id_vehiculo,
            :carga,
            :peso_carga,
            :fecha_salida,
            :fecha_llegada,
            :estado,
            :observaciones,
            1
        )";

        $stmt = $this->conn->prepare($query);

        $stmt->bindParam(":id_chofer", $id_chofer);
        $stmt->bindParam(":id_monitor", $id_monitor);
        $stmt->bindParam(":id_operador", $id_operador);
        $stmt->bindParam(":id_ruta", $id_ruta);
        $stmt->bindParam(":id_vehiculo", $id_vehiculo);
        $stmt->bindParam(":carga", $carga);
        $stmt->bindParam(":peso_carga", $peso_carga);
        $stmt->bindParam(":fecha_salida", $fecha_salida);
        $stmt->bindParam(":fecha_llegada", $fecha_llegada);
        $stmt->bindParam(":estado", $estado);
        $stmt->bindParam(":observaciones", $observaciones);

        if($stmt->execute())
        {
            return $this->conn->lastInsertId();
        }

        return false;
    }

    public function obtener($id)
    {
        $query = "SELECT * FROM viajes
        WHERE id = :id";

        $stmt = $this->conn->prepare($query);

        $stmt->bindParam(":id", $id);

        $stmt->execute();

        return $stmt->fetch(PDO::FETCH_ASSOC);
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
        $observaciones
    )
    {
        $query = "UPDATE viajes SET
        id_chofer = :id_chofer,
        id_monitor = :id_monitor,
        id_ruta = :id_ruta,
        id_vehiculo = :id_vehiculo,
        carga = :carga,
        peso_carga = :peso_carga,
        fecha_salida = :fecha_salida,
        fecha_llegada = :fecha_llegada,
        estado = :estado,
        observaciones = :observaciones
        WHERE id = :id";

        $stmt = $this->conn->prepare($query);

        $stmt->bindParam(":id", $id);
        $stmt->bindParam(":id_chofer", $id_chofer);
        $stmt->bindParam(":id_monitor", $id_monitor);
        $stmt->bindParam(":id_ruta", $id_ruta);
        $stmt->bindParam(":id_vehiculo", $id_vehiculo);
        $stmt->bindParam(":carga", $carga);
        $stmt->bindParam(":peso_carga", $peso_carga);
        $stmt->bindParam(":fecha_salida", $fecha_salida);
        $stmt->bindParam(":fecha_llegada", $fecha_llegada);
        $stmt->bindParam(":estado", $estado);
        $stmt->bindParam(":observaciones", $observaciones);

        return $stmt->execute();
    }

    public function desactivar($id)
    {
        $query = "UPDATE viajes SET
        activo = 0,
        estado = 'cancelado'
        WHERE id = :id";

        $stmt = $this->conn->prepare($query);

        $stmt->bindParam(":id", $id);

        return $stmt->execute();
    }

    public function activar($id)
    {
        $query = "UPDATE viajes SET
        activo = 1
        WHERE id = :id";

        $stmt = $this->conn->prepare($query);

        $stmt->bindParam(":id", $id);

        return $stmt->execute();
    }

    public function listarChoferes()
    {
        $query = "SELECT choferes.id, usuarios.nombre
        FROM choferes
        INNER JOIN usuarios ON choferes.id_usuario = usuarios.id
        WHERE usuarios.activo = 1
        ORDER BY usuarios.nombre ASC";

        $stmt = $this->conn->prepare($query);

        $stmt->execute();

        return $stmt->fetchAll(PDO::FETCH_ASSOC);
    }

    public function listarMonitores()
    {
        $query = "SELECT monitores.id, usuarios.nombre
        FROM monitores
        INNER JOIN usuarios ON monitores.id_usuario = usuarios.id
        WHERE usuarios.activo = 1
        ORDER BY usuarios.nombre ASC";

        $stmt = $this->conn->prepare($query);

        $stmt->execute();

        return $stmt->fetchAll(PDO::FETCH_ASSOC);
    }

    public function listarRutas()
    {
        $query = "SELECT * FROM rutas
        WHERE activo = 1
        ORDER BY origen ASC";

        $stmt = $this->conn->prepare($query);

        $stmt->execute();

        return $stmt->fetchAll(PDO::FETCH_ASSOC);
    }

    public function listarVehiculos()
    {
        $query = "SELECT * FROM vehiculos
        WHERE activo = 1
        AND estado = 'activo'
        ORDER BY placa ASC";

        $stmt = $this->conn->prepare($query);

        $stmt->execute();

        return $stmt->fetchAll(PDO::FETCH_ASSOC);
    }

    public function obtenerOperadorPorUsuario($id_usuario)
    {
        $query = "SELECT * FROM operadores
        WHERE id_usuario = :id_usuario";

        $stmt = $this->conn->prepare($query);

        $stmt->bindParam(":id_usuario", $id_usuario);

        $stmt->execute();

        return $stmt->fetch(PDO::FETCH_ASSOC);
    }
    public function listarPorMonitor($id_usuario)
    {
        $query = "SELECT 
        viajes.*,

        chofer_usuario.nombre AS nombre_chofer,
        chofer_usuario.telefono AS telefono_chofer,
        chofer_usuario.correo AS correo_chofer,

        monitor_usuario.nombre AS nombre_monitor,

        operador_usuario.nombre AS nombre_operador,

        rutas.origen,
        rutas.destino,
        rutas.distancia_km,
        rutas.tiempo_estimado,

        vehiculos.placa,
        vehiculos.marca,
        vehiculos.modelo,
        vehiculos.anio,
        vehiculos.capacidad_carga

        FROM viajes

        INNER JOIN monitores 
        ON viajes.id_monitor = monitores.id

        INNER JOIN usuarios AS monitor_usuario 
        ON monitores.id_usuario = monitor_usuario.id

        INNER JOIN choferes 
        ON viajes.id_chofer = choferes.id

        INNER JOIN usuarios AS chofer_usuario 
        ON choferes.id_usuario = chofer_usuario.id

        LEFT JOIN operadores 
        ON viajes.id_operador = operadores.id

        LEFT JOIN usuarios AS operador_usuario 
        ON operadores.id_usuario = operador_usuario.id

        INNER JOIN rutas 
        ON viajes.id_ruta = rutas.id

        INNER JOIN vehiculos 
        ON viajes.id_vehiculo = vehiculos.id

        WHERE monitores.id_usuario = :id_usuario
        AND viajes.activo = 1
        AND viajes.estado != 'cancelado'
        AND viajes.estado != 'finalizado'

        ORDER BY viajes.id DESC";

        $stmt = $this->conn->prepare($query);

        $stmt->bindParam(":id_usuario", $id_usuario);

        $stmt->execute();

        return $stmt->fetchAll(PDO::FETCH_ASSOC);
    }

    public function obtenerDetalle($id)
    {
        $query = "SELECT 
        viajes.*,

        chofer_usuario.nombre AS nombre_chofer,
        chofer_usuario.telefono AS telefono_chofer,
        chofer_usuario.correo AS correo_chofer,

        monitor_usuario.nombre AS nombre_monitor,
        monitor_usuario.telefono AS telefono_monitor,
        monitor_usuario.correo AS correo_monitor,

        operador_usuario.nombre AS nombre_operador,
        operador_usuario.telefono AS telefono_operador,
        operador_usuario.correo AS correo_operador,

        rutas.origen,
        rutas.destino,
        rutas.distancia_km,
        rutas.tiempo_estimado,
        rutas.descripcion AS descripcion_ruta,

        vehiculos.placa,
        vehiculos.marca,
        vehiculos.modelo,
        vehiculos.anio,
        vehiculos.capacidad_carga,
        vehiculos.estado AS estado_vehiculo,

        camaras.url_stream,
        camaras.nombre AS nombre_camara,
        camaras.estado AS estado_camara

        FROM viajes

        INNER JOIN choferes 
        ON viajes.id_chofer = choferes.id

        INNER JOIN usuarios AS chofer_usuario 
        ON choferes.id_usuario = chofer_usuario.id

        LEFT JOIN monitores 
        ON viajes.id_monitor = monitores.id

        LEFT JOIN usuarios AS monitor_usuario 
        ON monitores.id_usuario = monitor_usuario.id

        LEFT JOIN operadores 
        ON viajes.id_operador = operadores.id

        LEFT JOIN usuarios AS operador_usuario 
        ON operadores.id_usuario = operador_usuario.id

        INNER JOIN rutas 
        ON viajes.id_ruta = rutas.id

        INNER JOIN vehiculos 
        ON viajes.id_vehiculo = vehiculos.id

        LEFT JOIN camaras 
        ON vehiculos.id = camaras.id_vehiculo
        AND camaras.estado = 'activa'

        WHERE viajes.id = :id";

        $stmt = $this->conn->prepare($query);

        $stmt->bindParam(":id", $id);

        $stmt->execute();

        return $stmt->fetch(PDO::FETCH_ASSOC);
    }

    public function finalizar($id)
    {
        $query = "UPDATE viajes SET
        estado = 'finalizado',
        activo = 0
        WHERE id = :id";

        $stmt = $this->conn->prepare($query);

        $stmt->bindParam(":id", $id);

        return $stmt->execute();
    }

    public function marcarRetrasados()
    {
        $query = "UPDATE viajes SET
        estado = 'retraso'
        WHERE fecha_llegada < NOW()
        AND estado = 'en_ruta'
        AND activo = 1";

        $stmt = $this->conn->prepare($query);

        return $stmt->execute();
    }
}
?>