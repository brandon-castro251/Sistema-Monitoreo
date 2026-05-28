<?php

require_once "../templates/session.php";

if($_SESSION['rol'] != 'admin')
{
    die("Acceso denegado");
}

require_once "../../controllers/RutasController.php";

$controller = new RutasController();

$error = "";

if($_SERVER['REQUEST_METHOD'] == 'POST')
{
    $origen = $_POST['origen'];
    $destino = $_POST['destino'];
    $distancia_km = $_POST['distancia_km'];
    $tiempo_estimado = $_POST['tiempo_estimado'];
    $descripcion = $_POST['descripcion'];

    $resultado = $controller->crear(
        $origen,
        $destino,
        $distancia_km,
        $tiempo_estimado,
        $descripcion,
        $_SESSION['id']
    );

    if($resultado)
    {
        header("Location: rutas.php");
    }
    else
    {
        $error = "Error al crear ruta";
    }
}

require_once "../templates/header.php";
require_once "../templates/navbar.php";
?>

<div class="container mt-4">

    <div class="card shadow">

        <div class="card-header bg-warning text-dark">
            Crear ruta
        </div>

        <div class="card-body">

            <?php if($error != ""): ?>

                <div class="alert alert-danger">
                    <?= $error ?>
                </div>

            <?php endif; ?>

            <form method="POST">

                <div class="row">

                    <div class="col-md-6 mb-3">
                        <label>Origen</label>
                        <input type="text" name="origen" class="form-control" required>
                    </div>

                    <div class="col-md-6 mb-3">
                        <label>Destino</label>
                        <input type="text" name="destino" class="form-control" required>
                    </div>

                    <div class="col-md-6 mb-3">
                        <label>Distancia KM</label>
                        <input type="number" name="distancia_km" class="form-control" required>
                    </div>

                    <div class="col-md-6 mb-3">
                        <label>Tiempo estimado</label>
                        <input type="text" name="tiempo_estimado" class="form-control" placeholder="Ej. 6 horas" required>
                    </div>

                    <div class="col-md-12 mb-3">
                        <label>Descripción</label>
                        <textarea name="descripcion" class="form-control"></textarea>
                    </div>

                </div>

                <button class="btn btn-success">
                    Guardar
                </button>

                <a href="rutas.php" class="btn btn-secondary">
                    Cancelar
                </a>

            </form>

        </div>

    </div>

</div>

<?php require_once "../templates/footer.php"; ?>