<?php

require_once "../controllers/TelegramController.php";

$telegram = new TelegramController();

$respuesta = $telegram->enviarAlerta(
    1,
    1,
    "Prueba de alerta desde Telegram."
);

echo "<pre>";
print_r($respuesta);
echo "</pre>";

?>