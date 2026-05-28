<?php

require_once __DIR__ . "/../config/Database.php";
require_once __DIR__ . "/../config/Telegram.php";

class TelegramController
{
    private $conn;

    public function __construct()
    {
        $database = new Database();

        $this->conn = $database->connect();
    }

    public function obtenerMonitorPorViaje($id_viaje)
    {
        $query = "SELECT 
        usuarios.id,
        usuarios.nombre,
        usuarios.telegram_chat_id

        FROM viajes

        INNER JOIN monitores 
        ON viajes.id_monitor = monitores.id

        INNER JOIN usuarios 
        ON monitores.id_usuario = usuarios.id

        WHERE viajes.id = :id_viaje
        LIMIT 1";

        $stmt = $this->conn->prepare($query);

        $stmt->bindParam(":id_viaje", $id_viaje);

        $stmt->execute();

        return $stmt->fetch(PDO::FETCH_ASSOC);
    }

    public function enviarMensaje($chat_id, $mensaje)
    {
        if($chat_id == null || $chat_id == "")
        {
            return false;
        }

        $datos = [
            "chat_id" => $chat_id,
            "text" => $mensaje
        ];

        $ch = curl_init();

        curl_setopt($ch, CURLOPT_URL, TelegramConfig::urlApi());
        curl_setopt($ch, CURLOPT_POST, true);
        curl_setopt($ch, CURLOPT_POSTFIELDS, $datos);
        curl_setopt($ch, CURLOPT_RETURNTRANSFER, true);

        $respuesta = curl_exec($ch);

        curl_close($ch);

        return $respuesta;
    }

    public function enviarAlerta($id_alerta, $id_viaje, $descripcion)
    {
        $monitor = $this->obtenerMonitorPorViaje($id_viaje);

        if(!$monitor)
        {
            return false;
        }

        $link = TelegramConfig::$baseUrl . "/views/monitor/detalle_viaje.php?id=" . $id_viaje;

        $mensaje = "🚨 ALERTA URGENTE DE MONITOREO 🚨\n\n";
        $mensaje .= "Viaje: #" . $id_viaje . "\n";
        $mensaje .= "Alerta: #" . $id_alerta . "\n";
        $mensaje .= "Monitor: " . $monitor['nombre'] . "\n\n";
        $mensaje .= "Descripción:\n" . $descripcion . "\n\n";
        $mensaje .= "Ver detalle del viaje:\n" . $link;

        return $this->enviarMensaje(
            $monitor['telegram_chat_id'],
            $mensaje
        );
    }
}
?>