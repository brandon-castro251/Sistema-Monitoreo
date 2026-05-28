<?php

require_once "../templates/session.php";

if($_SESSION['rol'] != 'admin')
{
    die("Acceso denegado");
}

require_once "../../controllers/AuditoriaController.php";

$controller = new AuditoriaController();

$registros = $controller->listar();

require_once "../templates/header.php";

require_once "../templates/navbar.php";
?>

<div class="container mt-4">

    <div class="card shadow">

        <div class="card-header bg-dark text-white">
            Auditoría del sistema
        </div>

        <div class="card-body">

            <h4>Historial de cambios e inicios de sesión</h4>

            <table class="table table-bordered table-striped mt-3">

                <thead class="table-dark">

                    <tr>
                        <th>ID</th>
                        <th>Usuario</th>
                        <th>Rol</th>
                        <th>Acción</th>
                        <th>Tabla</th>
                        <th>Descripción</th>
                        <th>Fecha y hora</th>
                    </tr>

                </thead>

                <tbody>

                    <?php foreach($registros as $r): ?>

                        <tr>
                            <td><?= $r['id'] ?></td>

                            <td>
                                <?= $r['nombre'] ?? 'Sin usuario' ?>
                            </td>

                            <td>
                                <?= $r['rol'] ?? 'N/A' ?>
                            </td>

                            <td><?= $r['accion'] ?></td>

                            <td><?= $r['tabla_afectada'] ?></td>

                            <td><?= $r['descripcion'] ?></td>

                            <td><?= $r['fecha'] ?></td>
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