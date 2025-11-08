<?php
require_once '../../validations/session/admin.php';
require_once '../../Core/Database.php';
require_once '../../Models/Trabajadores.php';
require_once '../../Models/Horarios.php';
require_once '../../Models/Grados.php';
require_once '../../Models/Secciones.php';
require_once '../../Models/Talleres.php';

$horarios = Horarios::getByPeriod(date('Y'));
$grados = Grados::getAll();
$secciones = Secciones::getAll();
$talleres = Talleres::getAll();

$ViewData = [
    'title' => 'Comercio - Horarios',
    'links' => [
        '<link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.10.5/font/bootstrap-icons.css">',
        '<link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet" integrity="sha384-QWTKZyjpPEjISv5WaRU9OFeRpok6YctnYmDr5pNlyT2bRjXh0JMhjY6hW+ALEwIH" crossorigin="anonymous">',
        '<link rel="stylesheet" href="../../../public/css/general.css">',
        '<link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.0.0-beta3/css/all.min.css">',
        '<link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/remixicon/4.2.0/remixicon.min.css">',
        '<script src="https://cdn.jsdelivr.net/npm/sweetalert2@11"></script>',
        '<script src="https://code.jquery.com/jquery-3.6.0.min.js"></script>',
        '<script src="https://cdn.jsdelivr.net/npm/chart.js"></script>'
    ],
];

$usuario = $_SESSION['usuario'];

$dataUser = Trabajadores::getByUser($usuario);

$nombres = $dataUser['nombres'];
$apellidoPaterno = $dataUser['apellidoPaterno'];
$apellidoMaterno = $dataUser['apellidoMaterno'];

include '../../Views/_shared/head.php';

if ($_SERVER['REQUEST_METHOD'] == 'GET') {
    $grado = $_GET['grado'] ?? 'all';
    $seccion = $_GET['seccion'] ?? 'all';

    if ($grado != 'all' && $seccion != 'all') {
        $horarios = Horarios::getByGradoSeccion([
            'periodo' => date('Y'),
            'grado' => $grado,
            'seccion' => $seccion
        ]);
    }
}
?>

<body>
    <div class="d-flex">
        <!-- Sidebar -->
        <?php include "../_shared/sidebar-admin.php"; ?>

        <main class="container-fluid p-4">
            <div class="d-flex justify-content-between align-items-center mb-4 acomodado">
                <h2 class="text-center">ÁREA DE ADMINISTRACIÓN</h2>
                <div id="usuario-info" class="text-end p-3 rounded bg-light acomodado">
                    <h4 class="mb-1 welcome">Usuario:</h4>
                    <span class="text-center" id="usuario-nombre"><?php echo "$nombres $apellidoPaterno $apellidoMaterno"; ?></span>
                </div>
            </div>
            <div class="barra-color"></div>

            <div class="card p-4">
                <h4>HORARIOS - PERIODO <?php echo date('Y') ?>:</h4>

                <div class="row mb-3 d-flex justify-content-between align-items-center">
                    <div class="col-md-6">
                        <input type="text" class="form-control" id="buscador" placeholder="Buscar...">
                    </div>
                    <div class="col-md-6">
                        <form method="get" class="d-flex gap-3">
                            <div class="input-group mb-0">
                                <label class="input-group-text" for="grado">Grado</label>
                                <select class="form-select" name="grado" id="grado">
                                    <option value="all">TODOS</option>
                                    <?php foreach ($grados as $grado) { ?>
                                        <?php if ($_SERVER['REQUEST_METHOD'] == 'GET') { ?>
                                            <?php if (!empty($_GET['grado'])) { ?>
                                                <?php if ($_GET['grado'] == $grado['id']) { ?>
                                                    <option value="<?php echo $grado['id']; ?>" selected><?php echo $grado['nombre']; ?></option>
                                                <?php } else { ?>
                                                    <option value="<?php echo $grado['id']; ?>"><?php echo $grado['nombre']; ?></option>
                                                <?php } ?>
                                            <?php } else { ?>
                                                <option value="<?php echo $grado['id']; ?>"><?php echo $grado['nombre']; ?></option>
                                            <?php } ?>
                                        <?php } else { ?>
                                            <option value="<?php echo $grado['id']; ?>"><?php echo $grado['nombre']; ?></option>
                                        <?php } ?>
                                    <?php } ?>
                                </select>
                            </div>
                            <div class="input-group mb-0">
                                <label class="input-group-text" for="seccion">Sección</label>
                                <select class="form-select" name="seccion" id="seccion">
                                    <option value="all">TODOS</option>
                                    <?php foreach ($secciones as $seccion) { ?>
                                        <?php if ($_SERVER['REQUEST_METHOD'] == 'GET') { ?>
                                            <?php if (!empty($_GET['seccion'])) { ?>
                                                <?php if ($_GET['seccion'] == $seccion['id']) { ?>
                                                    <option value="<?php echo $seccion['id']; ?>" selected><?php echo $seccion['nombre']; ?></option>
                                                <?php } else { ?>
                                                    <option value="<?php echo $seccion['id']; ?>"><?php echo $seccion['nombre']; ?></option>
                                                <?php } ?>
                                            <?php } else { ?>
                                                <option value="<?php echo $seccion['id']; ?>"><?php echo $seccion['nombre']; ?></option>
                                            <?php } ?>
                                        <?php } else { ?>
                                            <option value="<?php echo $seccion['id']; ?>"><?php echo $seccion['nombre']; ?></option>
                                        <?php } ?>
                                    <?php } ?>
                                </select>
                            </div>
                            <button class="btn btn-secondary">Buscar</button>
                        </form>
                    </div>
                </div>
                <div class="col-md-6">
                    <button type="button" class="btn btn-success btn-register" data-bs-toggle="modal" data-bs-target="#modalRegistrar" data-tooltip="Registrar Horario">
                        <i class="bi bi-plus-circle"></i>
                    </button>
                </div>
                <div id="no-results-message" class="alert alert-warning d-none">No se encontraron resultados.</div>

                <div class="table-responsive">
                    <table class="table table-hover table-bordered table-striped mt-3">
                        <thead>
                        <tr>
                            <th>Grado</th>
                            <th>Sección</th>
                            <th>Hora de Entrada</th>
                            <th>Hora de Salida</th>
                            <th>Taller</th>
                            <th>Acciones</th>
                        </tr>
                    </thead>
                    <tbody id="horarios-list">
                        <?php
                        foreach ($horarios as $horario) {
                            echo "<tr data-hora-salida=" . $horario['hora_salida'] . ">
                                <td>" . $horario['grado'] . "</td>
                                <td>" . $horario['seccion'] . "</td>
                                <td>" . $horario['hora_entrada'] . "</td>
                                <td>" . $horario['hora_salida'] . "</td>
                                <td>" . $horario['taller'] . "</td>
                                <td>
                                    <button
                                    class='btn btn-info btnTitle'
                                    data-bs-toggle='modal' 
                                    data-bs-target='#modalInformacion'
                                    data-tooltip='Informacion'
                                    onclick='informacionHorario(
                                        \"" . $horario['grado'] . "\",
                                        \"" . $horario['seccion'] . "\",
                                        \"" . $horario['hora_entrada'] . "\",
                                        \"" . $horario['hora_salida'] . "\",
                                        \"" . $horario['grado'] . "\",
                                        \"" . $horario['seccion'] . "\",
                                        \"" . $horario['taller'] . "\"
                                    )'
                                    >
                                        <i class='bi bi-info-circle'></i>
                                    </button>

                                    <button
                                    class='btn btn-warning btnTitle btn-edit'
                                    data-bs-toggle='modal' 
                                    data-bs-target='#modalModificar' 
                                    data-tooltip='Modificar'
                                    onclick='modificarHorario(
                                        \"" . $horario['id'] . "\",
                                        \"" . $horario['grado'] . "\",
                                        \"" . $horario['seccion'] . "\",
                                        \"" . $horario['hora_entrada'] . "\",
                                        \"" . $horario['hora_salida'] . "\",
                                        \"" . $horario['grado'] . "\",
                                        \"" . $horario['seccion'] . "\",
                                        \"" . $horario['id_taller'] . "\"
                                    )'
                                    >
                                        <i class='bi bi-pencil'></i>
                                    </button>
                                    <button 
                                    class='btn btn-primary btnTitle btn-ina'
                                    data-bs-toggle='modal' 
                                    data-bs-target='#modalEliminar'
                                    data-tooltip='Eliminar'
                                    onclick='eliminarHorario(
                                        \"" . $horario['id'] . "\",
                                        \"" . $horario['grado'] . "\",
                                        \"" . $horario['seccion'] . "\",
                                        \"" . $horario['hora_entrada'] . "\",
                                        \"" . $horario['hora_salida'] . "\",
                                        \"" . $horario['taller'] . "\"
                                    )'
                                    >
                                        <i class='bi bi-trash'></i>
                                    </button>
                                </td>
                            </tr>";
                        }
                        ?>
                    </tbody>
                    </table>
                </div>      

            </div>

            <!-- FORMULARIO DE REGISTRO DE HORARIO -->
            <?php include '_partial/_formRegistrar.php'; ?>

            <!-- FORMULARIO DE MODIFICAR REGISTRO DE HORARIO -->
            <?php include '_partial/_formModificar.php'; ?>

            <!-- FORMULARIO DE ELIMINAR REGISTRO DE HORARIO -->
            <?php include '_partial/_formEliminar.php'; ?>

            <!-- FORMULARIO DE INFORMACIÓN DE HORARIO -->
            <?php include '_partial/_formInformacion.php'; ?>
        </main>
    </div>

    <script src="<?php echo URL_JS; ?>/horarios/index.js"></script>
    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/js/bootstrap.bundle.min.js" integrity="sha384-YvpcrYf0tY3lHB60NNkmXc5s9fDVZLESaAA55NDzOxhy9GkcIdslK1eN7N6jIeHz" crossorigin="anonymous"></script>
    <script src="<?php echo URL_JS; ?>/sidebar.js"></script>
</body>

</html>