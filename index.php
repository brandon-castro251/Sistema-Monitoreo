<?php

session_start();

if(isset($_SESSION['rol']))
{
    if($_SESSION['rol'] == 'admin')
    {
        header("Location: views/admin/dashboard.php");
    }

    elseif($_SESSION['rol'] == 'monitor')
    {
        header("Location: views/monitor/dashboard.php");
    }

    elseif($_SESSION['rol'] == 'operador')
    {
        header("Location: views/operador/dashboard.php");
    }
}

header("Location: login.php");
?>