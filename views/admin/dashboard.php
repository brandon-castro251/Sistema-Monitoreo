<?php

require_once "../templates/session.php";

if($_SESSION['rol'] != 'admin')
{
    die("Acceso denegado");
}

require_once "../templates/header.php";
require_once "../templates/navbar.php";
?>

<div class="container mt-4">

    <div class="card shadow mb-4">

        <div class="card-header bg-primary text-white">
            Dashboard Administrador
        </div>

        <div class="card-body">

            <h3>
                Bienvenido <?= $_SESSION['nombre'] ?>
            </h3>

            <p>
                Desde este panel puedes administrar el sistema.
            </p>

        </div>

    </div>

    <div class="row">

        <div class="col-md-4 mb-3">

            <div class="card shadow h-100">

                <div class="card-body text-center">

                    <h5>Usuarios</h5>

                    <p>
                        Registrar, editar y desactivar usuarios del sistema.
                    </p>

                    <a href="usuarios.php" class="btn btn-primary">
                        Administrar usuarios
                    </a>

                </div>

            </div>

        </div>

        <div class="col-md-4 mb-3">

            <div class="card shadow h-100">

                <div class="card-body text-center">

                    <h5>Viajes</h5>

                    <p>
                        Ver y modificar información de los viajes.
                    </p>

                    <a href="viajes.php" class="btn btn-success">
                        Administrar viajes
                    </a>

                </div>

            </div>

        </div>

        <div class="col-md-4 mb-3">

            <div class="card shadow h-100">

                <div class="card-body text-center">

                    <h5>Auditoría</h5>

                    <p>
                        Consultar el historial de cambios del sistema.
                    </p>

                    <a href="auditoria.php" class="btn btn-dark">
                        Ver auditoría
                    </a>

                </div>

            </div>

        </div>

        <div class="col-md-4 mb-3">

            <div class="card shadow h-100">

                <div class="card-body text-center">

                    <h5>Rutas</h5>

                    <p>
                        Registrar y consultar rutas de transporte.
                    </p>

                    <a href="rutas.php" class="btn btn-warning">
                        Administrar rutas
                    </a>

                </div>

            </div>

        </div>

        <div class="col-md-4 mb-3">

            <div class="card shadow h-100">

                <div class="card-body text-center">

                    <h5>Vehículos</h5>

                    <p>
                        Registrar y consultar unidades de tráiler.
                    </p>

                    <a href="vehiculos.php" class="btn btn-secondary">
                        Administrar vehículos
                    </a>

                </div>

            </div>

        </div>

        <div class="col-md-4 mb-3">

            <div class="card shadow h-100">

                <div class="card-body text-center">

                    <h5>Monitoreo</h5>

                    <p>
                        Ver el monitoreo general de los choferes.
                    </p>

                    <a href="../monitor/monitoreo.php" class="btn btn-danger">
                        Ver monitoreo
                    </a>

                </div>

            </div>

        </div>

    </div>

</div>

<?php require_once "../templates/footer.php"; ?>