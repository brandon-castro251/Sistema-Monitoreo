<?php

session_start();

require_once "controllers/AuditoriaController.php";

if(isset($_SESSION['id']))
{
    $auditoria = new AuditoriaController();

    $auditoria->registrar(
        $_SESSION['id'],
        "Cierre de sesión",
        "usuarios",
        $_SESSION['id'],
        "El usuario " . $_SESSION['nombre'] . " cerró sesión"
    );
}

session_destroy();

header("Location: login.php");
?>