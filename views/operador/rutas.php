<?php

require_once "../templates/session.php";

if($_SESSION['rol'] != 'operador')
{
    die("Acceso denegado");
}

require_once "../../controllers/RutasController.php";

$controller = new RutasController();

$rutas = $controller->listar();

require_once "../templates/header.php";
require_once "../templates/navbar.php";
?>

<div class="container mt-4">

    <div class="card shadow">

        <div class="card-header bg-warning text-dark">
            Rutas disponibles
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
                    </tr>

                </thead>

                <tbody>

                    <?php foreach($rutas as $r): ?>

                        <?php if($r['activo'] == 1): ?>

                            <tr>
                                <td><?= $r['id'] ?></td>
                                <td><?= $r['origen'] ?></td>
                                <td><?= $r['destino'] ?></td>
                                <td><?= $r['distancia_km'] ?></td>
                                <td><?= $r['tiempo_estimado'] ?></td>
                                <td><?= $r['descripcion'] ?></td>
                            </tr>

                        <?php endif; ?>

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