<?php

require_once "../templates/session.php";

if($_SESSION['rol'] != 'admin')
{
    die("Acceso denegado");
}

require_once "../../controllers/ViajesController.php";

$controller = new ViajesController();

$error = "";

if(!isset($_GET['id']))
{
    header("Location: viajes.php");
}

$id = $_GET['id'];

$viajeEditar = $controller->obtener($id);

if(!$viajeEditar)
{
    header("Location: viajes.php");
}

$choferes = $controller->listarChoferes();
$monitores = $controller->listarMonitores();
$rutas = $controller->listarRutas();
$vehiculos = $controller->listarVehiculos();

if($_SERVER['REQUEST_METHOD'] == 'POST')
{
    $id_chofer = $_POST['id_chofer'];
    $id_monitor = $_POST['id_monitor'];
    $id_ruta = $_POST['id_ruta'];
    $id_vehiculo = $_POST['id_vehiculo'];
    $carga = $_POST['carga'];
    $peso_carga = $_POST['peso_carga'];
    $fecha_salida = $_POST['fecha_salida'];
    $fecha_llegada = $_POST['fecha_llegada'];
    $estado = $_POST['estado'];
    $observaciones = $_POST['observaciones'];

    $resultado = $controller->actualizar(
        $id,
        $id_chofer,
        $id_monitor,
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
        $error = "Error al actualizar viaje";
    }
}

require_once "../templates/header.php";
require_once "../templates/navbar.php";
?>

<div class="container mt-4">

    <div class="card shadow">

        <div class="card-header bg-warning text-dark">
            Editar viaje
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

                            <?php foreach($choferes as $c): ?>

                                <option value="<?= $c['id'] ?>" <?= $viajeEditar['id_chofer'] == $c['id'] ? 'selected' : '' ?>>
                                    <?= $c['nombre'] ?>
                                </option>

                            <?php endforeach; ?>

                        </select>
                    </div>

                    <div class="col-md-6 mb-3">
                        <label>Monitor</label>

                        <select name="id_monitor" class="form-control" required>

                            <?php foreach($monitores as $m): ?>

                                <option value="<?= $m['id'] ?>" <?= $viajeEditar['id_monitor'] == $m['id'] ? 'selected' : '' ?>>
                                    <?= $m['nombre'] ?>
                                </option>

                            <?php endforeach; ?>

                        </select>
                    </div>

                    <div class="col-md-6 mb-3">
                        <label>Ruta</label>

                        <select name="id_ruta" class="form-control" required>

                            <?php foreach($rutas as $r): ?>

                                <option value="<?= $r['id'] ?>" <?= $viajeEditar['id_ruta'] == $r['id'] ? 'selected' : '' ?>>
                                    <?= $r['origen'] ?> → <?= $r['destino'] ?>
                                </option>

                            <?php endforeach; ?>

                        </select>
                    </div>

                    <div class="col-md-6 mb-3">
                        <label>Vehículo</label>

                        <select name="id_vehiculo" class="form-control" required>

                            <?php foreach($vehiculos as $v): ?>

                                <option value="<?= $v['id'] ?>" <?= $viajeEditar['id_vehiculo'] == $v['id'] ? 'selected' : '' ?>>
                                    <?= $v['placa'] ?> - <?= $v['marca'] ?> <?= $v['modelo'] ?>
                                </option>

                            <?php endforeach; ?>

                        </select>
                    </div>

                    <div class="col-md-6 mb-3">
                        <label>Carga</label>
                        <input type="text" name="carga" class="form-control" value="<?= $viajeEditar['carga'] ?>" required>
                    </div>

                    <div class="col-md-6 mb-3">
                        <label>Peso de carga</label>
                        <input type="number" step="0.01" name="peso_carga" class="form-control" value="<?= $viajeEditar['peso_carga'] ?>" required>
                    </div>

                    <div class="col-md-6 mb-3">
                        <label>Fecha salida</label>
                        <input type="datetime-local" name="fecha_salida" class="form-control" value="<?= date('Y-m-d\TH:i', strtotime($viajeEditar['fecha_salida'])) ?>" required>
                    </div>

                    <div class="col-md-6 mb-3">
                        <label>Fecha llegada</label>
                        <input type="datetime-local" name="fecha_llegada" class="form-control" value="<?= date('Y-m-d\TH:i', strtotime($viajeEditar['fecha_llegada'])) ?>" required>
                    </div>

                    <div class="col-md-6 mb-3">
                        <label>Estado</label>

                        <select name="estado" class="form-control" required>

                            <option value="pendiente" <?= $viajeEditar['estado'] == 'pendiente' ? 'selected' : '' ?>>
                                Pendiente
                            </option>

                            <option value="en_ruta" <?= $viajeEditar['estado'] == 'en_ruta' ? 'selected' : '' ?>>
                                En ruta
                            </option>

                            <option value="finalizado" <?= $viajeEditar['estado'] == 'finalizado' ? 'selected' : '' ?>>
                                Finalizado
                            </option>

                            <option value="cancelado" <?= $viajeEditar['estado'] == 'cancelado' ? 'selected' : '' ?>>
                                Cancelado
                            </option>

                            <option value="emergencia" <?= $viajeEditar['estado'] == 'emergencia' ? 'selected' : '' ?>>
                                Emergencia
                            </option>

                        </select>
                    </div>

                    <div class="col-md-12 mb-3">
                        <label>Observaciones</label>
                        <textarea name="observaciones" class="form-control"><?= $viajeEditar['observaciones'] ?></textarea>
                    </div>

                </div>

                <button class="btn btn-warning">
                    Actualizar
                </button>

                <a href="viajes.php" class="btn btn-secondary">
                    Cancelar
                </a>

            </form>

        </div>

    </div>

</div>

<?php require_once "../templates/footer.php"; ?>