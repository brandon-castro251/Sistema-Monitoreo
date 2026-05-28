<?php

require_once "../templates/session.php";

if($_SESSION['rol'] != 'operador')
{
    die("Acceso denegado");
}

require_once "../templates/header.php";
require_once "../templates/navbar.php";
?>

<div class="container mt-4">

    <div class="card shadow mb-4">

        <div class="card-header bg-warning text-dark">
            Dashboard Operador
        </div>

        <div class="card-body">

            <h3>
                Bienvenido <?= $_SESSION['nombre'] ?>
            </h3>

            <p>
                Desde este panel puedes registrar viajes, rutas y cargas.
            </p>

        </div>

    </div>

    <div class="row">

        <div class="col-md-4 mb-3">

            <div class="card shadow h-100">

                <div class="card-body text-center">

                    <h5>Registrar viaje</h5>

                    <p>
                        Crear un nuevo viaje y asignar chofer, ruta y vehículo.
                    </p>

                    <a href="crear_viaje.php" class="btn btn-success">
                        Crear viaje
                    </a>

                </div>

            </div>

        </div>

        <div class="col-md-4 mb-3">

            <div class="card shadow h-100">

                <div class="card-body text-center">

                    <h5>Viajes</h5>

                    <p>
                        Consultar los viajes registrados.
                    </p>

                    <a href="viajes.php" class="btn btn-primary">
                        Ver viajes
                    </a>

                </div>

            </div>

        </div>

        <div class="col-md-4 mb-3">

            <div class="card shadow h-100">

                <div class="card-body text-center">

                    <h5>Rutas</h5>

                    <p>
                        Registrar o consultar rutas de transporte.
                    </p>

                    <a href="rutas.php" class="btn btn-warning">
                        Ver rutas
                    </a>

                </div>

            </div>

        </div>

    </div>

</div>

<?php require_once "../templates/footer.php"; ?>