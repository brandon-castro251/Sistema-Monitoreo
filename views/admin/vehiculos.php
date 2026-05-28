<?php

require_once "../templates/session.php";

if($_SESSION['rol'] != 'admin')
{
    die("Acceso denegado");
}

require_once "../../controllers/VehiculosController.php";

$controller = new VehiculosController();

if(isset($_GET['desactivar']))
{
    $controller->desactivar($_GET['desactivar'], $_SESSION['id']);

    header("Location: vehiculos.php");
}

if(isset($_GET['activar']))
{
    $controller->activar($_GET['activar'], $_SESSION['id']);

    header("Location: vehiculos.php");
}

$vehiculos = $controller->listar();

require_once "../templates/header.php";
require_once "../templates/navbar.php";
?>

<div class="container mt-4">

    <div class="card shadow">

        <div class="card-header bg-secondary text-white d-flex justify-content-between align-items-center">

            <span>Administración de vehículos</span>

            <a href="crear_vehiculo.php" class="btn btn-light btn-sm">
                Nuevo vehículo
            </a>

        </div>

        <div class="card-body">

            <table class="table table-bordered table-striped">

                <thead class="table-dark">

                    <tr>
                        <th>ID</th>
                        <th>Placa</th>
                        <th>Marca</th>
                        <th>Modelo</th>
                        <th>Año</th>
                        <th>Capacidad</th>
                        <th>Estado unidad</th>
                        <th>Activo</th>
                        <th>Acciones</th>
                    </tr>

                </thead>

                <tbody>

                    <?php foreach($vehiculos as $v): ?>

                        <tr>
                            <td><?= $v['id'] ?></td>
                            <td><?= $v['placa'] ?></td>
                            <td><?= $v['marca'] ?></td>
                            <td><?= $v['modelo'] ?></td>
                            <td><?= $v['anio'] ?></td>
                            <td><?= $v['capacidad_carga'] ?></td>

                            <td>
                                <?php if($v['estado'] == 'activo'): ?>

                                    <span class="badge bg-success">Activo</span>

                                <?php elseif($v['estado'] == 'mantenimiento'): ?>

                                    <span class="badge bg-warning text-dark">Mantenimiento</span>

                                <?php else: ?>

                                    <span class="badge bg-danger">Fuera de servicio</span>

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
                                <a href="editar_vehiculo.php?id=<?= $v['id'] ?>" class="btn btn-warning btn-sm">
                                    Editar
                                </a>

                                <?php if($v['activo'] == 1): ?>

                                    <a href="vehiculos.php?desactivar=<?= $v['id'] ?>"
                                       class="btn btn-danger btn-sm"
                                       onclick="return confirm('¿Deseas desactivar este vehículo?')">
                                        Desactivar
                                    </a>

                                <?php else: ?>

                                    <a href="vehiculos.php?activar=<?= $v['id'] ?>"
                                       class="btn btn-success btn-sm"
                                       onclick="return confirm('¿Deseas activar este vehículo?')">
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