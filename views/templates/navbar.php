<?php

$dashboard = "#";

if($_SESSION['rol'] == 'admin')
{
    $dashboard = "../../views/admin/dashboard.php";
}
elseif($_SESSION['rol'] == 'monitor')
{
    $dashboard = "../../views/monitor/dashboard.php";
}
elseif($_SESSION['rol'] == 'operador')
{
    $dashboard = "../../views/operador/dashboard.php";
}

?>

<nav class="navbar navbar-expand-lg navbar-dark bg-dark">

    <div class="container-fluid">

        <a class="navbar-brand" href="<?= $dashboard ?>">
            Sistema Monitoreo
        </a>

        <button
            class="navbar-toggler"
            type="button"
            data-bs-toggle="collapse"
            data-bs-target="#menuSistema"
        >
            <span class="navbar-toggler-icon"></span>
        </button>

        <div class="collapse navbar-collapse" id="menuSistema">

            <ul class="navbar-nav me-auto mb-2 mb-lg-0">

                <li class="nav-item">
                    <a class="nav-link" href="<?= $dashboard ?>">
                        Inicio
                    </a>
                </li>

                <?php if($_SESSION['rol'] == 'admin'): ?>

                    <li class="nav-item">
                        <a class="nav-link" href="../../views/admin/usuarios.php">
                            Usuarios
                        </a>
                    </li>

                    <li class="nav-item">
                        <a class="nav-link" href="../../views/admin/viajes.php">
                            Viajes
                        </a>
                    </li>

                    <li class="nav-item">
                        <a class="nav-link" href="../../views/admin/rutas.php">
                            Rutas
                        </a>
                    </li>

                    <li class="nav-item">
                        <a class="nav-link" href="../../views/admin/vehiculos.php">
                            Vehículos
                        </a>
                    </li>

                    <li class="nav-item">
                        <a class="nav-link" href="../../views/admin/auditoria.php">
                            Auditoría
                        </a>
                    </li>

                    <li class="nav-item">
                        <a class="nav-link" href="../../views/monitor/monitoreo.php">
                            Monitoreo
                        </a>
                    </li>

                <?php endif; ?>

                <?php if($_SESSION['rol'] == 'monitor'): ?>

                    <li class="nav-item">
                        <a class="nav-link" href="../../views/monitor/monitoreo.php">
                            Monitoreo
                        </a>
                    </li>

                    <li class="nav-item">
                        <a class="nav-link" href="../../views/monitor/alertas.php">
                            Alertas
                        </a>
                    </li>

                <?php endif; ?>

                <?php if($_SESSION['rol'] == 'operador'): ?>

                    <li class="nav-item">
                        <a class="nav-link" href="../../views/operador/crear_viaje.php">
                            Crear viaje
                        </a>
                    </li>

                    <li class="nav-item">
                        <a class="nav-link" href="../../views/operador/viajes.php">
                            Viajes
                        </a>
                    </li>

                    <li class="nav-item">
                        <a class="nav-link" href="../../views/operador/rutas.php">
                            Rutas
                        </a>
                    </li>

                <?php endif; ?>

            </ul>

            <div class="d-flex align-items-center">

                <span class="text-white me-3">
                    <?= $_SESSION['nombre'] ?> | <?= $_SESSION['rol'] ?>
                </span>

                <a href="../../logout.php" class="btn btn-danger btn-sm">
                    Cerrar Sesión
                </a>

            </div>

        </div>

    </div>

</nav>