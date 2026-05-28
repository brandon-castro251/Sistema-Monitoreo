<?php

require_once "../templates/session.php";

if($_SESSION['rol'] != 'admin')
{
    die("Acceso denegado");
}

require_once "../../controllers/RutasController.php";

$controller = new RutasController();

if(isset($_GET['desactivar']))
{
    $controller->desactivar($_GET['desactivar'], $_SESSION['id']);

    header("Location: rutas.php");
}

if(isset($_GET['activar']))
{
    $controller->activar($_GET['activar'], $_SESSION['id']);

    header("Location: rutas.php");
}

$rutas = $controller->listar();

require_once "../templates/header.php";
require_once "../templates/navbar.php";
?>

<div class="container mt-4">

    <div class="card shadow">

        <div class="card-header bg-warning text-dark d-flex justify-content-between align-items-center">

            <span>Administración de rutas</span>

            <a href="crear_ruta.php" class="btn btn-dark btn-sm">
                Nueva ruta
            </a>

        </div>

        <div class="card-body">

            <table class="table table-bordered table-striped">

                <thead class="table-dark">

                    <tr>
                        <th>ID</th>
                        <th>Origen</th>
                        <th>Destino</th>
                        <th>Distancia KM</th>
                        <th>Tiempo estimado</th>
                        <th>Descripción</th>
                        <th>Estado</th>
                        <th>Acciones</th>
                    </tr>

                </thead>

                <tbody>

                    <?php foreach($rutas as $r): ?>

                        <tr>
                            <td><?= $r['id'] ?></td>
                            <td><?= $r['origen'] ?></td>
                            <td><?= $r['destino'] ?></td>
                            <td><?= $r['distancia_km'] ?></td>
                            <td><?= $r['tiempo_estimado'] ?></td>
                            <td><?= $r['descripcion'] ?></td>

                            <td>
                                <?php if($r['activo'] == 1): ?>

                                    <span class="badge bg-success">Activa</span>

                                <?php else: ?>

                                    <span class="badge bg-danger">Inactiva</span>

                                <?php endif; ?>
                            </td>

                            <td>
                                <a href="editar_ruta.php?id=<?= $r['id'] ?>" class="btn btn-warning btn-sm">
                                    Editar
                                </a>

                                <?php if($r['activo'] == 1): ?>

                                    <a href="rutas.php?desactivar=<?= $r['id'] ?>"
                                       class="btn btn-danger btn-sm"
                                       onclick="return confirm('¿Deseas desactivar esta ruta?')">
                                        Desactivar
                                    </a>

                                <?php else: ?>

                                    <a href="rutas.php?activar=<?= $r['id'] ?>"
                                       class="btn btn-success btn-sm"
                                       onclick="return confirm('¿Deseas activar esta ruta?')">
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