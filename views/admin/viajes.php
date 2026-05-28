<?php

require_once "../templates/session.php";

if($_SESSION['rol'] != 'admin')
{
    die("Acceso denegado");
}

require_once "../../controllers/ViajesController.php";

$controller = new ViajesController();

$controller->marcarRetrasados();

if(isset($_GET['desactivar']))
{
    $controller->desactivar($_GET['desactivar'], $_SESSION['id']);

    header("Location: viajes.php");
}

if(isset($_GET['activar']))
{
    $controller->activar($_GET['activar'], $_SESSION['id']);

    header("Location: viajes.php");
}

$viajes = $controller->listar();

require_once "../templates/header.php";
require_once "../templates/navbar.php";
?>

<div class="container mt-4">

    <div class="card shadow">

        <div class="card-header bg-success text-white">
            Administración de viajes
        </div>

        <div class="card-body">

            <table class="table table-bordered table-striped">

                <thead class="table-dark">

                    <tr>
                        <th>ID</th>
                        <th>Chofer</th>
                        <th>Monitor</th>
                        <th>Operador</th>
                        <th>Ruta</th>
                        <th>Vehículo</th>
                        <th>Carga</th>
                        <th>Estado</th>
                        <th>Activo</th>
                        <th>Acciones</th>
                    </tr>

                </thead>

                <tbody>

                    <?php foreach($viajes as $v): ?>

                        <tr>
                            <td><?= $v['id'] ?></td>
                            <td><?= $v['nombre_chofer'] ?></td>
                            <td><?= $v['nombre_monitor'] ?></td>
                            <td><?= $v['nombre_operador'] ?></td>
                            <td><?= $v['origen'] ?> → <?= $v['destino'] ?></td>
                            <td><?= $v['placa'] ?> - <?= $v['marca'] ?> <?= $v['modelo'] ?></td>
                            <td><?= $v['carga'] ?></td>

                            <td>
                                <?php if($v['estado'] == 'en_ruta'): ?>

                                    <span class="badge bg-primary">
                                        En ruta
                                    </span>

                                <?php elseif($v['estado'] == 'retraso'): ?>

                                    <span class="badge bg-warning text-dark">
                                        Retraso
                                    </span>

                                <?php elseif($v['estado'] == 'finalizado'): ?>

                                    <span class="badge bg-success">
                                        Finalizado
                                    </span>

                                <?php elseif($v['estado'] == 'emergencia'): ?>

                                    <span class="badge bg-danger">
                                        Emergencia
                                    </span>

                                <?php else: ?>

                                    <span class="badge bg-dark">
                                        Cancelado
                                    </span>

                                <?php endif; ?>
                            </td>

                            <td>
                                <?php if($v['activo'] == 1): ?>

                                    <span class="badge bg-success">Sí</span>

                                <?php else: ?>

                                    <span class="badge bg-danger">No</span>

                                <?php endif; ?>
                            </td>

                            <td>
                                <a href="editar_viaje.php?id=<?= $v['id'] ?>" class="btn btn-warning btn-sm">
                                    Editar
                                </a>

                                <?php if($v['activo'] == 1): ?>

                                    <a href="viajes.php?desactivar=<?= $v['id'] ?>"
                                       class="btn btn-danger btn-sm"
                                       onclick="return confirm('¿Deseas cancelar este viaje?')">
                                        Cancelar
                                    </a>

                                <?php else: ?>

                                    <a href="viajes.php?activar=<?= $v['id'] ?>"
                                       class="btn btn-success btn-sm"
                                       onclick="return confirm('¿Deseas reactivar este viaje?')">
                                        Reactivar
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