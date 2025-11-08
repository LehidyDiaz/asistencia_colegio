<?php
$usuario = $_SESSION['usuario'];
require_once '../../Models/Trabajadores.php';

$dataUser = Trabajadores::getAllByUser($usuario);

$nombres = $dataUser['nombres'];
$apellidoPaterno = $dataUser['apellido_paterno'];
$apellidoMaterno = $dataUser['apellido_materno'];

$reportesT = AsistenciasTalleres::getAllByDocente([
    'id_trabajador' => $_SESSION['id_trabajador'],
    'periodo' => date('Y')
]);

?>

<body>
    <div class="d-flex">
        <!-- Sidebar -->
        <?php include "../_shared/sidebar-docente.php"; ?>
        <main class="container-fluid p-4">
            <div class="d-flex justify-content-between align-items-center mb-4 acomodado">
                <h2 class="text-center">ÁREA DE REPORTES</h2>
                <div id="usuario-info" class="text-end p-3 rounded bg-light acomodado">
                    <h4 class="mb-1 welcome text-center">Usuario:</h4>
                    <span class="text-center" id="usuario-nombre"><?php echo "$nombres $apellidoPaterno $apellidoMaterno"; ?></span>
                </div>
            </div>
            <div class="barra-color"></div>

            <div class="card p-4">

                <div class="col-md-6">
                    <button type="button" class="btn btn-success btn-register" onclick="registrarAsistencia()" data-bs-toggle="modal" data-bs-target="#modalRegistrar" data-tooltip="Generar Reporte General">
                        <i class="bi bi-filter"></i>
                    </button>
                </div>

                <div class="table-responsive">

                    <table class="table table-hover table-bordered table-striped my-3">
                        <thead>
                            <tr>
                                <th>Grado</th>
                                <th>Sección</th>
                                <th>Reportes</th>
                            </tr>
                        </thead>
                        <tbody id="horarios-list">
                            <?php
                            $uniqueGrades = [];
                            $uniqueSections = [];
                            foreach ($reportesT as $reporte) {
                                if (!in_array($reporte['grado'], $uniqueGrades)) {
                                    $uniqueGrades[] = $reporte['grado'];
                                    echo "<tr data-hora-salida=\"" . htmlspecialchars($reporte['hora_salida']) . "\" class='rowAsistenciaT'>
                                            <td>" . htmlspecialchars($reporte['grado']) . "</td>
                                            <td>" . htmlspecialchars($reporte['seccion']) . "</td>
                                            <td>
                                                <form action='reportePDF/reportes.php' method='POST' style='display: inline;'>
                                                    <input type='hidden' name='id_grado' value='" . htmlspecialchars($reporte['id_grado']) . "'>
                                                    <input type='hidden' name='id_seccion' value='" . htmlspecialchars($reporte['id_seccion']) . "'>
                                                    <input type='hidden' name='id_trabajador' value='" . htmlspecialchars($_SESSION['id_trabajador']) . "'>
                                                    <button type='submit' class='btn btn-info btn-danger'><i class='bi bi-file-earmark-pdf'></i></button>
                                                </form>
                                                <form action='reporteEXCEL/gradoD.php' method='POST' style='display: inline;'>
                                                    <input type='hidden' name='id_grado' value='" . htmlspecialchars($reporte['id_grado']) . "'>
                                                    <input type='hidden' name='id_seccion' value='" . htmlspecialchars($reporte['id_seccion']) . "'>
                                                    <input type='hidden' name='id_trabajador' value='" . htmlspecialchars($_SESSION['id_trabajador']) . "'>
                                                    <button type='submit' class='btn btn-success'><i class='bi bi-file-earmark-excel'></i></button>
                                                </form>
                                            </td>
                                        </tr>";
                                }
                            }
                            ?>
                        </tbody>
                    </table>
                    <?php include '_partial/_formFiltro.php'; ?>
                    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/js/bootstrap.bundle.min.js" integrity="sha384-YvpcrYf0tY3lHB60NNkmXc5s9fDVZLESaAA55NDzOxhy9GkcIdslK1eN7N6jIeHz" crossorigin="anonymous"></script>
                    <script src="<?php echo URL_JS; ?>/sidebar.js"></script>
                </div>
        </main>
    </div>
</body>

</html>