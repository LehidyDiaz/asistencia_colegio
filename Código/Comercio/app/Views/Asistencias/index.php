<?php
require_once '../../validations/session/docente.php';
require_once '../../Core/Database.php';
require_once '../../Models/AsistenciasTalleres.php';
require_once '../../Models/Horarios.php';
require_once '../../Models/Alumnos.php';
require_once '../../Models/Trabajadores.php';
require_once '../../Models/Talleres.php';
require_once '../../Models/Grados.php';
require_once '../../Models/Secciones.php';
require_once '../../Models/AsistenciasAlumnos.php';

$grados = Grados::getAll();
$secciones = Secciones::getAll();
$talleres = Talleres::getAll();
$horarios = Horarios::getByPeriod(date('Y'));
$alumnos = Alumnos::getAllEnabled();
$asistenciasT = AsistenciasTalleres::getAllByDocente([
    'id_trabajador' => $_SESSION['id_trabajador'],
    'periodo' => date('Y')
]);
$asistenciasA = AsistenciasAlumnos::getAll();

$ViewData = [
    'title' => 'Comercio - Asistencias',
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

include '../_shared/head.php';
?>

<body>
    <div class="d-flex">
        <!-- Sidebar -->
        <?php include "../_shared/sidebar-docente.php"; ?>

        <main class="container-fluid p-4">
            <div class="d-flex justify-content-between align-items-center mb-4 acomodado">
                <h2 class="responsive-text text-center">ÁREA DE DOCENTES</h2>
                <div id="usuario-info" class="text-end p-3 rounded bg-light acomodado">
                    <h4 class="mb-1 welcome">Usuario:</h4>
                    <span id="usuario-nombre"><?php echo "$nombres $apellidoPaterno $apellidoMaterno"; ?></span>
                </div>
            </div>
            <div class="barra-color"></div>

            <div class="card p-4">
                <h4>ASISTENCIAS - PERIODO <?php echo date('Y') ?>:</h4>

                <div class="row mb-3 d-flex justify-content-between align-items-center">
                    <div class="col-md-6">
                        <input type="text" class="form-control" id="buscador" placeholder="Buscar...">
                    </div>
                </div>

                <div class="col-md-6">
                    <button type="button" class="btn btn-success btn-register" onclick="registrarAsistencia()" data-bs-toggle="modal" data-bs-target="#modalRegistrar" data-tooltip="Registrar Asistencia">
                        <i class="bi bi-plus-circle"></i>
                    </button>
                </div>
                <div id="no-results-message" class="alert alert-warning d-none">No se encontraron resultados.</div>

                <div class="table-responsive">
                    <table class="table table-hover table-bordered table-striped my-3">
                        <thead>
                            <tr>
                                <th>Fecha</th>
                                <th>Taller</th>
                                <th>Grado</th>
                                <th>Sección</th>
                                <th>Número de Alumnos</th>
                                <th>Producción de tema</th>
                                <th>Acciones</th>
                            </tr>
                        </thead>
                        <tbody id="horarios-list">
                            <?php
                            foreach ($asistenciasT as $asistenciaT) {
                                echo "<tr data-hora-salida=" . $asistenciaT['hora_salida'] . " class='rowAsistenciaT'>
                            <td>" . $asistenciaT['fecha'] . "</td>
                            <td>" . $asistenciaT['taller'] . "</td>
                            <td>" . $asistenciaT['grado'] . "</td>
                            <td>" . $asistenciaT['seccion'] . "</td>
                            <td>" . $asistenciaT['numero_alumnos'] . "</td>
                            <td>" . $asistenciaT['produccion_tema'] . "</td>
                            <td>
                                <button
                                    class='btn btn-info btnTitle'
                                    data-bs-toggle='modal'
                                    data-bs-target='#modalInfo'
                                    data-tooltip='Información'
                                    onclick='infoAsistencia(
                                    \"" . $asistenciaT['id'] . "\",
                                    \"" . $asistenciaT['fecha'] . "\",
                                    \"" . $asistenciaT['dia'] . "\",
                                    \"" . $asistenciaT['taller'] . "\",
                                    \"" . $asistenciaT['docente'] . "\",
                                    \"" . $asistenciaT['grado'] . "\",
                                    \"" . $asistenciaT['seccion'] . "\",
                                    \"" . $asistenciaT['numero_alumnos'] . "\",
                                    \"" . $asistenciaT['produccion_tema'] . "\",
                                    \"" . $asistenciaT['hora_entrada'] . "\",
                                    \"" . $asistenciaT['hora_salida'] . "\",
                                    \"" . $asistenciaT['periodo'] . "\",
                                    \"" . $asistenciaT['horas_efectivas'] . "\",
                                    \"" . $asistenciaT['horas_no_efectivas'] . "\",
                                    \"" . $asistenciaT['observaciones'] . "\",
                                    \"" . $asistenciaT['id_taller'] . "\",
                                    \"" . $asistenciaT['id_docente'] . "\",
                                    \"" . $asistenciaT['id_grado'] . "\",
                                    \"" . $asistenciaT['id_seccion'] . "\"
                                    )'
                                >
                                    <i class='bi bi-info-circle'></i>
                                </button>
                                <button
                                    class='btn btn-warning btn-edit'
                                    id='btnModificar'
                                    data-bs-toggle='modal' 
                                    data-bs-target='#modalModificar' 
                                    data-tooltip='Modificar'
                                    onclick='modificarAsistencia(
                                      \"" . $asistenciaT['id'] . "\",
                                      \"" . $asistenciaT['fecha'] . "\",
                                      \"" . $asistenciaT['dia'] . "\",
                                      \"" . $asistenciaT['taller'] . "\",
                                      \"" . $asistenciaT['docente'] . "\",
                                      \"" . $asistenciaT['grado'] . "\",
                                      \"" . $asistenciaT['seccion'] . "\",
                                      \"" . $asistenciaT['numero_alumnos'] . "\",
                                      \"" . $asistenciaT['produccion_tema'] . "\",
                                      \"" . $asistenciaT['hora_entrada'] . "\",
                                      \"" . $asistenciaT['hora_salida'] . "\",
                                      \"" . $asistenciaT['periodo'] . "\",
                                      \"" . $asistenciaT['horas_efectivas'] . "\",
                                      \"" . $asistenciaT['horas_no_efectivas'] . "\",
                                      \"" . $asistenciaT['observaciones'] . "\",
                                      \"" . $asistenciaT['id_taller'] . "\",
                                      \"" . $asistenciaT['id_docente'] . "\",
                                      \"" . $asistenciaT['id_grado'] . "\",
                                      \"" . $asistenciaT['id_seccion'] . "\"
                                    )'
                                  >
                                      <i class='bi bi-pencil'></i>
                                  </button>
                                  <button 
                                    class='btn btn-primary btn-ina'
                                    data-bs-toggle='modal' 
                                    data-bs-target='#modalEliminar'
                                    data-tooltip='Eliminar'
                                    onclick='eliminarAsistencia(
                                      \"" . $asistenciaT['id'] . "\",
                                      \"" . $asistenciaT['fecha'] . "\",
                                      \"" . $asistenciaT['docente'] . "\",
                                      \"" . $asistenciaT['grado'] . "\",
                                      \"" . $asistenciaT['seccion'] . "\",
                                      \"" . $asistenciaT['periodo'] . "\"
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

                <!-- INFO DE REGISTRO DE ASISTENCIA -->
                <?php include '_partial/_informacion.php'; ?>

                <!-- FORMULARIO DE CREAR REGISTRO DE ASISTENCIA -->
                <?php include '_partial/_formRegistrar.php'; ?>

                <!-- FORMULARIO DE MODIFICAR REGISTRO DE ASISTENCIA -->
                <?php include '_partial/_formModificar.php'; ?>

                <!-- FORMULARIO DE ELIMINAR REGISTRO DE ASISTENCIA -->
                <?php include '_partial/_formEliminar.php'; ?>
        </main>
    </div>

    <script>
        const inputFecha = document.getElementById('fecha')
        const inputHoraEntrada = document.getElementById('horaEntrada')
        const inputHoraSalida = document.getElementById('horaSalida')
        const inputDia = document.getElementById('dia')
        const selectGrado = document.getElementById('grado')
        const selectSeccion = document.getElementById('seccion')
        const inputHorario = document.getElementById('horario')
        const inputPeriodo = document.getElementById('periodo')
        const idPeriodo = document.getElementById('idPeriodo')
        const inputTaller = document.getElementById('taller')

        const asistenciasA = <?php echo json_encode($asistenciasA); ?>

        const horarios = <?php echo json_encode($horarios); ?>

        const alumnos = <?php echo json_encode($alumnos); ?>
    </script>
    <script src="<?php echo URL_JS; ?>/asistencias/index.js"></script>
    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/js/bootstrap.bundle.min.js" integrity="sha384-YvpcrYf0tY3lHB60NNkmXc5s9fDVZLESaAA55NDzOxhy9GkcIdslK1eN7N6jIeHz" crossorigin="anonymous"></script>
    <script src="<?php echo URL_JS; ?>/sidebar.js"></script>
</body>

</html>