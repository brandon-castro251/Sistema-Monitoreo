<?php

require_once "../templates/session.php";

if($_SESSION['rol'] != 'monitor' && $_SESSION['rol'] != 'admin')
{
    die("Acceso denegado");
}

require_once "../../controllers/ViajesController.php";

$controller = new ViajesController();
$controller->marcarRetrasados();

if($_SESSION['rol'] == 'monitor')
{
    $viajes = $controller->listarPorMonitor($_SESSION['id']);
}
else
{
    $viajes = $controller->listar();
}

require_once "../templates/header.php";
require_once "../templates/navbar.php";
?>

<div class="container mt-4">

    <div class="card shadow mb-4">

        <div class="card-header bg-success text-white">
            Monitoreo de viajes
        </div>

        <div class="card-body">

            <h4>Viajes asignados</h4>

            <p>
                En esta sección se muestran los viajes que deben ser monitoreados.
            </p>

            <table class="table table-bordered table-striped">

                <thead class="table-dark">

                    <tr>
                        <th>ID</th>
                        <th>Chofer</th>
                        <th>Ruta</th>
                        <th>Vehículo</th>
                        <th>Carga</th>
                        <th>Salida</th>
                        <th>Estado</th>
                        <th>Acción</th>
                    </tr>

                </thead>

                <tbody>

                    <?php if(count($viajes) > 0): ?>

                        <?php foreach($viajes as $v): ?>

                            <tr>
                                <td><?= $v['id'] ?></td>

                                <td>
                                    <?= $v['nombre_chofer'] ?>
                                </td>

                                <td>
                                    <?= $v['origen'] ?> → <?= $v['destino'] ?>
                                </td>

                                <td>
                                    <?= $v['placa'] ?> - <?= $v['marca'] ?> <?= $v['modelo'] ?>
                                </td>

                                <td>
                                    <?= $v['carga'] ?>
                                </td>

                                <td>
                                    <?= $v['fecha_salida'] ?>
                                </td>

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
                                    <a href="detalle_viaje.php?id=<?= $v['id'] ?>" class="btn btn-info btn-sm">
                                        Ver detalle
                                    </a>
                                </td>
                            </tr>

                        <?php endforeach; ?>

                    <?php else: ?>

                        <tr>
                            <td colspan="8" class="text-center">
                                No hay viajes asignados actualmente.
                            </td>
                        </tr>

                    <?php endif; ?>

                </tbody>

            </table>

            <?php if($_SESSION['rol'] == 'admin'): ?>

                <a href="../admin/dashboard.php" class="btn btn-secondary">
                    Regresar
                </a>

            <?php else: ?>

                <a href="dashboard.php" class="btn btn-secondary">
                    Regresar
                </a>

            <?php endif; ?>

        </div>

    </div>

</div>

<?php require_once "../templates/footer.php"; ?>