<?php

require_once "../templates/session.php";

if($_SESSION['rol'] != 'admin')
{
    die("Acceso denegado");
}

require_once "../../controllers/UsuariosController.php";

$controller = new UsuariosController();

$error = "";

if(!isset($_GET['id']))
{
    header("Location: usuarios.php");
}

$id = $_GET['id'];

$usuarioEditar = $controller->obtener($id);

if(!$usuarioEditar)
{
    header("Location: usuarios.php");
}

if($_SERVER['REQUEST_METHOD'] == 'POST')
{
    $nombre = $_POST['nombre'];
    $usuario = $_POST['usuario'];
    $rol = $_POST['rol'];
    $telefono = $_POST['telefono'];
    $correo = $_POST['correo'];
    $password = $_POST['password'];

    $resultado = $controller->actualizar(
        $id,
        $nombre,
        $usuario,
        $rol,
        $telefono,
        $correo,
        $password,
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
        $error = "Error al actualizar usuario";
    }
}

require_once "../templates/header.php";

require_once "../templates/navbar.php";
?>

<div class="container mt-4">

    <div class="card shadow">

        <div class="card-header bg-warning text-dark">
            Editar usuario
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
                        <input type="text" name="nombre" class="form-control" value="<?= $usuarioEditar['nombre'] ?>" required>
                    </div>

                    <div class="col-md-6 mb-3">
                        <label>Usuario</label>
                        <input type="text" name="usuario" class="form-control" value="<?= $usuarioEditar['usuario'] ?>" required>
                    </div>

                    <div class="col-md-6 mb-3">
                        <label>Nueva contraseña</label>
                        <input type="password" name="password" class="form-control">
                        <small class="text-muted">
                            Déjalo vacío si no deseas cambiar la contraseña.
                        </small>
                    </div>

                    <div class="col-md-6 mb-3">
                        <label>Rol</label>
                        <select name="rol" class="form-control" required>

                            <option value="admin" <?= $usuarioEditar['rol'] == 'admin' ? 'selected' : '' ?>>
                                Administrador
                            </option>

                            <option value="operador" <?= $usuarioEditar['rol'] == 'operador' ? 'selected' : '' ?>>
                                Operador
                            </option>

                            <option value="monitor" <?= $usuarioEditar['rol'] == 'monitor' ? 'selected' : '' ?>>
                                Monitor
                            </option>

                            <option value="chofer" <?= $usuarioEditar['rol'] == 'chofer' ? 'selected' : '' ?>>
                                Chofer
                            </option>

                        </select>
                    </div>

                    <div class="col-md-6 mb-3">
                        <label>Teléfono</label>
                        <input type="text" name="telefono" class="form-control" value="<?= $usuarioEditar['telefono'] ?>">
                    </div>

                    <div class="col-md-6 mb-3">
                        <label>Correo</label>
                        <input type="email" name="correo" class="form-control" value="<?= $usuarioEditar['correo'] ?>">
                    </div>

                </div>

                <button class="btn btn-warning">
                    Actualizar
                </button>

                <a href="usuarios.php" class="btn btn-secondary">
                    Cancelar
                </a>

            </form>

        </div>

    </div>

</div>

<?php require_once "../templates/footer.php"; ?>