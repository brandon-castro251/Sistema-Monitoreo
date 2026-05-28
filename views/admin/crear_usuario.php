<?php

require_once "../templates/session.php";

if($_SESSION['rol'] != 'admin')
{
    die("Acceso denegado");
}

require_once "../../controllers/UsuariosController.php";

$controller = new UsuariosController();

$error = "";
$success = "";

if($_SERVER['REQUEST_METHOD'] == 'POST')
{
    $nombre = $_POST['nombre'];
    $usuario = $_POST['usuario'];
    $password = $_POST['password'];
    $rol = $_POST['rol'];
    $telefono = $_POST['telefono'];
    $correo = $_POST['correo'];

    $resultado = $controller->crear(
        $nombre,
        $usuario,
        $password,
        $rol,
        $telefono,
        $correo,
        $_SESSION['id']
    );

    if($resultado === true)
    {
        header("Location: usuarios.php");
    }
    elseif($resultado == "existe")
    {
        $error = "El nombre de usuario ya existe";
    }
    else
    {
        $error = "Error al crear usuario";
    }
}

require_once "../templates/header.php";

require_once "../templates/navbar.php";
?>

<div class="container mt-4">

    <div class="card shadow">

        <div class="card-header bg-primary text-white">
            Crear usuario
        </div>

        <div class="card-body">

            <?php if($error != ""): ?>

                <div class="alert alert-danger">
                    <?= $error ?>
                </div>

            <?php endif; ?>

            <form method="POST">

                <div class="row">

                    <div class="col-md-6 mb-3">
                        <label>Nombre completo</label>
                        <input type="text" name="nombre" class="form-control" required>
                    </div>

                    <div class="col-md-6 mb-3">
                        <label>Usuario</label>
                        <input type="text" name="usuario" class="form-control" required>
                    </div>

                    <div class="col-md-6 mb-3">
                        <label>Contraseña</label>
                        <input type="password" name="password" class="form-control" required>
                    </div>

                    <div class="col-md-6 mb-3">
                        <label>Rol</label>
                        <select name="rol" class="form-control" required>
                            <option value="">Selecciona un rol</option>
                            <option value="admin">Administrador</option>
                            <option value="operador">Operador</option>
                            <option value="monitor">Monitor</option>
                            <option value="chofer">Chofer</option>
                        </select>
                    </div>

                    <div class="col-md-6 mb-3">
                        <label>Teléfono</label>
                        <input type="text" name="telefono" class="form-control">
                    </div>

                    <div class="col-md-6 mb-3">
                        <label>Correo</label>
                        <input type="email" name="correo" class="form-control">
                    </div>

                </div>

                <button class="btn btn-success">
                    Guardar
                </button>

                <a href="usuarios.php" class="btn btn-secondary">
                    Cancelar
                </a>

            </form>

        </div>

    </div>

</div>

<?php require_once "../templates/footer.php"; ?>