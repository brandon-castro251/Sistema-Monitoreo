<?php

require_once "../templates/session.php";

if($_SESSION['rol'] != 'monitor' && $_SESSION['rol'] != 'admin')
{
    die("Acceso denegado");
}

require_once "../templates/header.php";
require_once "../templates/navbar.php";
?>

<div class="container mt-4">

    <div class="card shadow">

        <div class="card-header bg-primary text-white">
            Mensajes
        </div>

        <div class="card-body">

            <h4>Comunicación con chofer</h4>

            <p>
                Aquí se agregará el chat o comunicación entre monitor y chofer.
            </p>

            <a href="dashboard.php" class="btn btn-secondary">
                Regresar
            </a>

        </div>

    </div>

</div>

<?php require_once "../templates/footer.php"; ?>