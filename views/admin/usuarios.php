<?php

require_once "../templates/session.php";

if($_SESSION['rol'] != 'admin')
{
    die("Acceso denegado");
}

require_once "../../controllers/UsuariosController.php";

$controller = new UsuariosController();

if(isset($_GET['desactivar']))
{
    $controller->desactivar($_GET['desactivar'], $_SESSION['id']);

    header("Location: usuarios.php");
}

if(isset($_GET['activar']))
{
    $controller->activar($_GET['activar'], $_SESSION['id']);

    header("Location: usuarios.php");
}

$usuarios = $controller->listar();

require_once "../templates/header.php";

require_once "../templates/navbar.php";
?>

<div class="container mt-4">

    <div class="card shadow">

        <div class="card-header bg-primary text-white d-flex justify-content-between align-items-center">

            <span>Administración de usuarios</span>

            <a href="crear_usuario.php" class="btn btn-light btn-sm">
                Nuevo usuario
            </a>

        </div>

        <div class="card-body">

            <table class="table table-bordered table-striped">

                <thead class="table-dark">

                    <tr>
                        <th>ID</th>
                        <th>Nombre</th>
                        <th>Usuario</th>
                        <th>Rol</th>
                        <th>Teléfono</th>
                        <th>Correo</th>
                        <th>Estado</th>
                        <th>Acciones</th>
                    </tr>

                </thead>

                <tbody>

                    <?php foreach($usuarios as $u): ?>

                        <tr>
                            <td><?= $u['id'] ?></td>

                            <td><?= $u['nombre'] ?></td>

                            <td><?= $u['usuario'] ?></td>

                            <td><?= $u['rol'] ?></td>

                            <td><?= $u['telefono'] ?></td>

                            <td><?= $u['correo'] ?></td>

                            <td>
                                <?php if($u['activo'] == 1): ?>

                                    <span class="badge bg-success">
                                        Activo
                                    </span>

                                <?php else: ?>

                                    <span class="badge bg-danger">
                                        Inactivo
                                    </span>

                                <?php endif; ?>
                            </td>

                            <td>
                                <a href="editar_usuario.php?id=<?= $u['id'] ?>" class="btn btn-warning btn-sm">
                                    Editar
                                </a>

                                <?php if($u['activo'] == 1): ?>

                                    <a href="usuarios.php?desactivar=<?= $u['id'] ?>"
                                       class="btn btn-danger btn-sm"
                                       onclick="return confirm('¿Deseas desactivar este usuario?')">
                                        Desactivar
                                    </a>

                                <?php else: ?>

                                    <a href="usuarios.php?activar=<?= $u['id'] ?>"
                                       class="btn btn-success btn-sm"
                                       onclick="return confirm('¿Deseas activar este usuario?')">
                                        Activar
                                    </a>

                                <?php endif; ?>
                            </td>
                        </tr>

                    <?php endforeach; ?>

                </tbody>

            </table>

            <a href="dashboard.php" class="btn btn-secondary">
                Regresar
            </a>

        </div>

    </div>

</div>

<?php require_once "../templates/footer.php"; ?>