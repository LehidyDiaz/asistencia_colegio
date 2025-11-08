<?php
$usuario = $_SESSION['usuario'];
require_once '../../Models/Trabajadores.php';
require_once '../../Models/Docentes.php';
$dataUser = Trabajadores::getAllByUser($usuario);

$nombres = $dataUser['nombres'];
$apellidoPaterno = $dataUser['apellido_paterno'];
$apellidoMaterno = $dataUser['apellido_materno'];

$docentes = Docentes::getAll();

$reportesT = AsistenciasTalleres::getAll();
?>

<body>
    <div class="d-flex">
        <!-- Sidebar -->
        <?php include "../_shared/sidebar-admin.php"; ?>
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
                    <!-- Coloquen los botones que necesiten aquí -->
                </div>

                <div class="table-responsive">

                    <table class="table table-hover table-bordered table-striped my-3">
                        <thead>
                            <tr>
                                <th>Docente</th>
                                <th>Reportes</th>
                            </tr>
                        </thead>
                        <tbody id="reportes-list">
                            <?php
                            $uniqueDocentes = [];
                            foreach ($reportesT as $reporte) {
                                if (!in_array($reporte['docente'], $uniqueDocentes)) {
                                    $uniqueDocentes[] = $reporte['docente'];
                                    echo "<tr data-hora-salida=\"" . htmlspecialchars($reporte['hora_salida']) . "\" class='rowAsistenciaT'>
                                        <td>" . htmlspecialchars($reporte['docente']) . "</td>
                                        <td>
                                            <form action='reporteAdmin/PDFadmin/ReporteAdmin.php' method='POST' style='display: inline;'>
                                                <input type='hidden' name='id_trabajador' value='" . htmlspecialchars($reporte['id_docente']) . "'>
                                                <button type='submit' class='btn btn-danger'><i class='bi bi-file-earmark-pdf'></i></button>
                                            </form>
                                            <form action='reporteAdmin/ExcelAdmin/docente.php' method='POST' style='display: inline;'>
                                                <input type='hidden' name='id_trabajador' value='" . htmlspecialchars($reporte['id_docente']) . "'>
                                                <button type='submit' class='btn btn-success'><i class='bi bi-file-earmark-excel'></i></button>
                                            </form>
                                        </td>
                                    </tr>";
                                }
                            }
                            ?>
                        </tbody>
                    </table>
                </div>

                <?php include '_partial/_formFiltroAdmi.php'; ?>
                <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/js/bootstrap.bundle.min.js" integrity="sha384-YvpcrYf0tY3lHB60NNkmXc5s9fDVZLESaAA55NDzOxhy9GkcIdslK1eN7N6jIeHz" crossorigin="anonymous"></script>
                <script src="../../../public/js/sidebar.js"></script>
                
            </div>
        </main>
    </div>
</body>

</html>