<?php

class TelegramConfig
{
    public static string $botToken = "8980602575:AAF9Pp5SfGlhIuKbvetmVpLfea0AOFrLiGE";

    public static string $baseUrl = "http://192.168.11.90/SistemaMonitoreoTrailers";

    public static function urlApi()
    {
        return "https://api.telegram.org/bot" . self::$botToken . "/sendMessage";
    }
}
?>