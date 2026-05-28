<?php

require_once "../templates/session.php";

if($_SESSION['rol'] != 'operador')
{
    die("Acceso denegado");
}

require_once "../../controllers/ViajesController.php";

$controller = new ViajesController();

$error = "";

$operador = $controller->obtenerOperadorPorUsuario($_SESSION['id']);

if(!$operador)
{
    die("Este usuario operador no tiene perfil de operador registrado.");
}

$choferes = $controller->listarChoferes();
$monitores = $controller->listarMonitores();
$rutas = $controller->listarRutas();
$vehiculos = $controller->listarVehiculos();

if($_SERVER['REQUEST_METHOD'] == 'POST')
{
    $id_chofer = $_POST['id_chofer'];
    $id_monitor = $_POST['id_monitor'];
    $id_operador = $operador['id'];
    $id_ruta = $_POST['id_ruta'];
    $id_vehiculo = $_POST['id_vehiculo'];
    $carga = $_POST['carga'];
    $peso_carga = $_POST['peso_carga'];
    $fecha_salida = $_POST['fecha_salida'];
    $fecha_llegada = $_POST['fecha_llegada'];
    $estado = "en_ruta";
    $observaciones = $_POST['observaciones'];

    $resultado = $controller->crear(
        $id_chofer,
        $id_monitor,
        $id_operador,
        $id_ruta,
        $id_vehiculo,
        $carga,
        $peso_carga,
        $fecha_salida,
        $fecha_llegada,
        $estado,
        $observaciones,
        $_SESSION['id']
    );

    if($resultado)
    {
        header("Location: viajes.php");
    }
    else
    {
        $error = "Error al crear viaje";
    }
}

require_once "../templates/header.php";
require_once "../templates/navbar.php";
?>

<div class="container mt-4">

    <div class="card shadow">

        <div class="card-header bg-success text-white">
            Crear viaje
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
                        <label>Chofer</label>

                        <select name="id_chofer" class="form-control" required>
                            <option value="">Selecciona un chofer</option>

                            <?php foreach($choferes as $c): ?>

                                <option value="<?= $c['id'] ?>">
                                    <?= $c['nombre'] ?>
                                </option>

                            <?php endforeach; ?>
                        </select>
                    </div>

                    <div class="col-md-6 mb-3">
                        <label>Monitor asignado</label>

                        <select name="id_monitor" class="form-control" required>
                            <option value="">Selecciona un monitor</option>

                            <?php foreach($monitores as $m): ?>

                                <option value="<?= $m['id'] ?>">
                                    <?= $m['nombre'] ?>
                                </option>

                            <?php endforeach; ?>
                        </select>
                    </div>

                    <div class="col-md-6 mb-3">
                        <label>Ruta</label>

                        <select name="id_ruta" class="form-control" required>
                            <option value="">Selecciona una ruta</option>

                            <?php foreach($rutas as $r): ?>

                                <option value="<?= $r['id'] ?>">
                                    <?= $r['origen'] ?> → <?= $r['destino'] ?>
                                </option>

                            <?php endforeach; ?>
                        </select>
                    </div>

                    <div class="col-md-6 mb-3">
                        <label>Vehículo</label>

                        <select name="id_vehiculo" class="form-control" required>
                            <option value="">Selecciona un vehículo</option>

                            <?php foreach($vehiculos as $v): ?>

                                <option value="<?= $v['id'] ?>">
                                    <?= $v['placa'] ?> - <?= $v['marca'] ?> <?= $v['modelo'] ?>
                                </option>

                            <?php endforeach; ?>
                        </select>
                    </div>

                    <div class="col-md-6 mb-3">
                        <label>Carga</label>
                        <input type="text" name="carga" class="form-control" required>
                    </div>

                    <div class="col-md-6 mb-3">
                        <label>Peso de carga</label>
                        <input type="number" step="0.01" name="peso_carga" class="form-control" required>
                    </div>

                    <div class="col-md-6 mb-3">
                        <label>Fecha de salida</label>
                        <input type="datetime-local" name="fecha_salida" class="form-control" required>
                    </div>

                    <div class="col-md-6 mb-3">
                        <label>Fecha estimada de llegada</label>
                        <input type="datetime-local" name="fecha_llegada" class="form-control" required>
                    </div>

                    <div class="col-md-12 mb-3">
                        <label>Observaciones</label>
                        <textarea name="observaciones" class="form-control"></textarea>
                    </div>

                </div>

                <button class="btn btn-success">
                    Guardar
                </button>

                <a href="dashboard.php" class="btn btn-secondary">
                    Cancelar
                </a>

            </form>

        </div>

    </div>

</div>

<?php require_once "../templates/footer.php"; ?>