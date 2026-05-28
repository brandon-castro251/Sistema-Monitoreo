<?php

session_start();

require_once "controllers/UsuariosController.php";

$error = "";

if($_SERVER['REQUEST_METHOD'] == 'POST')
{
    $usuario = $_POST['usuario'];
    $password = $_POST['password'];

    $controller = new UsuariosController();

    $login = $controller->login($usuario, $password);

    if($login)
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
    else
    {
        $error = "No se encontró usuario o la contraseña no coincide";
    }
}
?>

<!DOCTYPE html>
<html lang="es">

<head>

    <meta charset="UTF-8">

    <title>Login</title>

    <link rel="stylesheet" href="assets/css/login.css">

    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">

</head>

<body>

<div class="container">

    <div class="row justify-content-center">

        <div class="col-md-4">

            <div class="card mt-5 shadow">

                <div class="card-header bg-primary text-white text-center">
                    <h4>Sistema de Monitoreo</h4>
                </div>

                <div class="card-body">

                    <div class="text-center mb-3">

                        <img src="assets/img/logo.png" width="100">

                    </div>

                    <?php if($error != ""): ?>

                        <div class="alert alert-danger">
                            <?= $error ?>
                        </div>

                    <?php endif; ?>

                    <form method="POST">

                        <div class="mb-3">

                            <label>Usuario</label>

                            <input
                                type="text"
                                name="usuario"
                                class="form-control"
                                required
                            >

                        </div>

                        <div class="mb-3">

                            <label>Contraseña</label>

                            <input
                                type="password"
                                name="password"
                                class="form-control"
                                required
                            >

                        </div>

                        <button class="btn btn-primary w-100">
                            Iniciar Sesión
                        </button>

                    </form>

                </div>

            </div>

        </div>

    </div>

</div>

</body>
</html>