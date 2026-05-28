<?php

require_once "../templates/session.php";

if($_SESSION['rol'] != 'monitor')
{
    die("Acceso denegado");
}

require_once "../../controllers/AlertasController.php";

$controller = new AlertasController();

$alertas = $controller->listarPorMonitor($_SESSION['id']);

require_once "../templates/header.php";
require_once "../templates/navbar.php";
?>

<script>
    document.addEventListener("DOMContentLoaded", function()
    {
        document.body.classList.add("monitor-dark");
    });
</script>

<div class="monitor-container">

    <div class="d-flex justify-content-between align-items-center mb-4">

        <div>
            <h1 class="monitor-title">
                Historial de Alertas
            </h1>

            <p class="monitor-subtitle">
                Alertas activas y atendidas de tus viajes asignados.
            </p>
        </div>

        <div>
            <a href="dashboard.php" class="btn monitor-btn-primary">
                Regresar
            </a>
        </div>

    </div>

    <div class="monitor-card">

        <div class="monitor-card-header">
            Alertas de monitoreo
        </div>

        <div class="monitor-card-body">

            <div class="table-responsive">

                <table class="table table-dark table-striped table-bordered align-middle">

                    <thead>

                        <tr>
                            <th>ID</th>
                            <th>Viaje</th>
                            <th>Chofer</th>
                            <th>Ruta</th>
                            <th>Vehículo</th>
                            <th>Tipo</th>
                            <th>Fatiga</th>
                            <th>Estado alerta</th>
                            <th>Fecha</th>
                            <th>Acción</th>
                        </tr>

                    </thead>

                    <tbody>

                        <?php if(count($alertas) > 0): ?>

                            <?php foreach($alertas as $a): ?>

                                <tr>
                                    <td>
                                        <?= $a['id'] ?>
                                    </td>

                                    <td>
                                        #<?= $a['id_viaje'] ?>
                                    </td>

                                    <td>
                                        <?= $a['nombre_chofer'] ?>
                                    </td>

                                    <td>
                                        <?= $a['origen'] ?> → <?= $a['destino'] ?>
                                    </td>

                                    <td>
                                        <?= $a['placa'] ?> - <?= $a['marca'] ?> <?= $a['modelo'] ?>
                                    </td>

                                    <td>
                                        <?php if($a['tipo'] == 'somnolencia'): ?>

                                            <span class="monitor-badge badge-peligro">
                                                Somnolencia
                                            </span>

                                        <?php elseif($a['tipo'] == 'fatiga'): ?>

                                            <span class="monitor-badge badge-precaucion">
                                                Fatiga
                                            </span>

                                        <?php elseif($a['tipo'] == 'emergencia'): ?>

                                            <span class="monitor-badge badge-peligro">
                                                Emergencia
                                            </span>

                                        <?php else: ?>

                                            <span class="monitor-badge badge-normal">
                                                <?= ucfirst($a['tipo']) ?>
                                            </span>

                                        <?php endif; ?>
                                    </td>

                                    <td>
                                        <?= $a['nivel_fatiga'] ?>%
                                    </td>

                                    <td>
                                        <?php if($a['atendida'] == 0): ?>

                                            <span class="monitor-badge badge-peligro">
                                                En proceso
                                            </span>

                                        <?php else: ?>

                                            <span class="monitor-badge badge-normal">
                                                Atendida
                                            </span>

                                        <?php endif; ?>
                                    </td>

                                    <td>
                                        <?= $a['fecha'] ?>
                                    </td>

                                    <td>
                                        <a href="detalle_viaje.php?id=<?= $a['id_viaje'] ?>" class="btn monitor-btn-primary btn-sm">
                                            Ver detalle
                                        </a>
                                    </td>
                                </tr>

                                <tr>
                                    <td colspan="10">
                                        <strong>Descripción:</strong>
                                        <?= $a['descripcion'] ?>
                                    </td>
                                </tr>

                            <?php endforeach; ?>

                        <?php else: ?>

                            <tr>
                                <td colspan="10" class="text-center">
                                    No hay alertas registradas para tus viajes asignados.
                                </td>
                            </tr>

                        <?php endif; ?>

                    </tbody>

                </table>

            </div>

        </div>

    </div>

</div>

<?php require_once "../templates/footer.php; " ?>