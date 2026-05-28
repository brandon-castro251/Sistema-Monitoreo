<?php

require_once "../templates/session.php";

if($_SESSION['rol'] != 'admin')
{
    die("Acceso denegado");
}

require_once "../../controllers/VehiculosController.php";

$controller = new VehiculosController();

$error = "";

if($_SERVER['REQUEST_METHOD'] == 'POST')
{
    $placa = $_POST['placa'];
    $modelo = $_POST['modelo'];
    $marca = $_POST['marca'];
    $anio = $_POST['año'];
    $capacidad_carga = $_POST['capacidad_carga'];
    $estado = $_POST['estado'];

    $resultado = $controller->crear(
        $placa,
        $modelo,
        $marca,
        $anio,
        $capacidad_carga,
        $estado,
        $_SESSION['id']
    );

    if($resultado === true)
    {
        header("Location: vehiculos.php");
    }
    elseif($resultado == "existe")
    {
        $error = "La placa ya está registrada";
    }
    else
    {
        $error = "Error al crear vehículo";
    }
}

require_once "../templates/header.php";
require_once "../templates/navbar.php";
?>

<div class="container mt-4">

    <div class="card shadow">

        <div class="card-header bg-secondary text-white">
            Crear vehículo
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
                        <label>Placa</label>
                        <input type="text" name="placa" class="form-control" required>
                    </div>

                    <div class="col-md-6 mb-3">
                        <label>Marca</label>
                        <input type="text" name="marca" class="form-control" required>
                    </div>

                    <div class="col-md-6 mb-3">
                        <label>Modelo</label>
                        <input type="text" name="modelo" class="form-control" required>
                    </div>

                    <div class="col-md-6 mb-3">
                        <label>Año</label>
                        <input type="number" name="año" class="form-control" required>
                    </div>

                    <div class="col-md-6 mb-3">
                        <label>Capacidad de carga</label>
                        <input type="text" name="capacidad_carga" class="form-control" placeholder="Ej. 30 toneladas">
                    </div>

                    <div class="col-md-6 mb-3">
                        <label>Estado</label>

                        <select name="estado" class="form-control" required>
                            <option value="activo">Activo</option>
                            <option value="mantenimiento">Mantenimiento</option>
                            <option value="fuera_servicio">Fuera de servicio</option>
                        </select>
                    </div>

                </div>

                <button class="btn btn-success">
                    Guardar
                </button>

                <a href="vehiculos.php" class="btn btn-secondary">
                    Cancelar
                </a>

            </form>

        </div>

    </div>

</div>

<?php require_once "../templates/footer.php"; ?>