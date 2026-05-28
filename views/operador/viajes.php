<?php

require_once "../templates/session.php";

if($_SESSION['rol'] != 'operador')
{
    die("Acceso denegado");
}

require_once "../../controllers/ViajesController.php";

$controller = new ViajesController();

$controller->marcarRetrasados();

if(isset($_GET['finalizar']))
{
    $controller->finalizar($_GET['finalizar'], $_SESSION['id']);

    header("Location: viajes.php");
}

$viajes = $controller->listarPorOperador($_SESSION['id']);

require_once "../templates/header.php";
require_once "../templates/navbar.php";
?>

<div class="container mt-4">

    <div class="card shadow">

        <div class="card-header bg-primary text-white d-flex justify-content-between align-items-center">

            <span>Mis viajes registrados</span>

            <a href="crear_viaje.php" class="btn btn-light btn-sm">
                Nuevo viaje
            </a>

        </div>

        <div class="card-body">

            <table class="table table-bordered table-striped">

                <thead class="table-dark">

                    <tr>
                        <th>ID</th>
                        <th>Chofer</th>
                        <th>Monitor</th>
                        <th>Ruta</th>
                        <th>Vehículo</th>
                        <th>Carga</th>
                        <th>Salida</th>
                        <th>Llegada estimada</th>
                        <th>Estado</th>
                        <th>Acciones</th>
                    </tr>

                </thead>

                <tbody>

                    <?php foreach($viajes as $v): ?>

                        <tr>
                            <td><?= $v['id'] ?></td>
                            <td><?= $v['nombre_chofer'] ?></td>
                            <td><?= $v['nombre_monitor'] ?></td>
                            <td><?= $v['origen'] ?> → <?= $v['destino'] ?></td>
                            <td><?= $v['placa'] ?> - <?= $v['marca'] ?> <?= $v['modelo'] ?></td>
                            <td><?= $v['carga'] ?></td>
                            <td><?= $v['fecha_salida'] ?></td>
                            <td><?= $v['fecha_llegada'] ?></td>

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
                                <?php if($v['estado'] == 'en_ruta' || $v['estado'] == 'retraso' || $v['estado'] == 'emergencia'): ?>

                                    <a href="viajes.php?finalizar=<?= $v['id'] ?>"
                                       class="btn btn-success btn-sm"
                                       onclick="return confirm('¿Deseas finalizar este viaje?')">
                                        Completar
                                    </a>

                                <?php else: ?>

                                    <span class="text-muted">
                                        Sin acciones
                                    </span>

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