<?php

require_once "../templates/session.php";

if($_SESSION['rol'] != 'monitor')
{
    die("Acceso denegado");
}

require_once "../templates/header.php";
require_once "../templates/navbar.php";
?>

<div class="container mt-4">

    <div class="card shadow mb-4">

        <div class="card-header bg-success text-white">
            Dashboard Monitor
        </div>

        <div class="card-body">

            <h3>
                Bienvenido <?= $_SESSION['nombre'] ?>
            </h3>

            <p>
                Desde este panel puedes monitorear choferes, revisar alertas y comunicarte con ellos.
            </p>

        </div>

    </div>

    <div class="row">

        <div class="col-md-6 mb-4">

            <div class="card shadow h-100">

                <div class="card-body text-center">

                    <h5>Viajes asignados</h5>

                    <p>
                        Revisa los viajes que tienes asignados para monitorear.
                    </p>

                    <a href="monitoreo.php" class="btn btn-success">
                        Ir a monitoreo
                    </a>

                </div>

            </div>

        </div>

        <div class="col-md-6 mb-4">

            <div class="card shadow h-100">

                <div class="card-body text-center">

                    <h5>Alertas</h5>

                    <p>
                        Revisa alertas de somnolencia, fatiga o emergencia.
                    </p>

                    <a href="alertas.php" class="btn btn-danger">
                        Ver alertas
                    </a>

                </div>

            </div>

        </div>

    </div>

</div>

<?php require_once "../templates/footer.php"; ?>