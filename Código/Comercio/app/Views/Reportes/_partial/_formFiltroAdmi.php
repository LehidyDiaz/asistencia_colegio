<?php $dataUser = Trabajadores::getByUser($usuario);

// Verificar si se obtuvieron datos válidos
if ($dataUser) {
    // Almacenar solo el id_trabajador
    $id_trabajador = $dataUser['id_trabajador'];} 
    
    
    
    ?>



<section class="modal fade" id="modalRegistrar" data-bs-backdrop="static" tabindex="-1" aria-labelledby="labelModalRegistrar"  >
    <div class="modal-dialog modal-xl">
        <div class="modal-content">
            
        <form id="formRegistroAsistencia" method="post" enctype="multipart/form-data">
            <header class="modal-header border-bottom border-3 border-danger">
                <img style="width: 40px; margin-right: 10px;" src="<?php echo URL_IMAGES; ?>logo_comercio.ico" alt="Logo comercio">
                <h1 class="modal-title fs-5" id="labelModalRegistrar">REPORTES POR FILTRO</h1>
                <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
                <input type="hidden" name="tipoFormulario" value="1">
                <input type="hidden" id="horario" name="horario">
            </header>
            <main class="modal-body">
                <section class="d-flex gap-3 mb-3">
                    <div class="w-50">
                        <label class="form-label" for="fechaDesde">Fecha Desde:</label>
                        <!-- Corregido: Cambié name de "taller" a "fechaDesde" -->
                        <input class="form-control" type="date" id="fechaDesde" name="fechaDesde" 
                            value="<?php echo htmlspecialchars(isset($_POST['fechaDesde']) ? $_POST['fechaDesde'] : ''); ?>">
                    </div>
                    <div class="w-50">
                        <label class="form-label" for="fechaHasta">Fecha Hasta:</label>
                        <!-- Corregido: Cambié name de "grado" a "fechaHasta" -->
                        <input class="form-control" type="date" id="fechaHasta" name="fechaHasta" 
                            value="<?php echo htmlspecialchars(isset($_POST['fechaHasta']) ? $_POST['fechaHasta'] : ''); ?>">
                    </div>
                    <div class="w-50">
                        <label class="form-label" for="periodo">Periodo</label>
                        <input class="form-control" type="text" name="periodo" id="periodo" 
                            value="<?php echo htmlspecialchars(isset($_POST['periodo']) ? $_POST['periodo'] : ''); ?>">
                    </div>
                    <div>
                <input type="hidden" name="id_trabajador" value="<?php echo $id_trabajador; ?>">
                </div>
                </section>
                <section class="d-flex gap-3">
                    <button type="button" class="btn btn-info btn-danger" id="btnPDF">
                        <i class='bi bi-file-earmark-pdf'></i>
                    </button>
                    <button type="button" class="btn btn-success" id="btnExcel">
                        <i class='bi bi-file-earmark-excel'></i>
                    </button>
                </section>
            </main>
            <footer class="modal-footer">
            </footer>
        </form>

            <script>
                document.addEventListener('DOMContentLoaded', function() {
                    const form = document.getElementById('formRegistroAsistencia');
                    const btnPDF = document.getElementById('btnPDF');
                    const btnExcel = document.getElementById('btnExcel');
                    btnPDF.addEventListener('click', function() {
                        if (validarFormulario()) {
                            form.action = 'reporteAdmin/PDFadmin/ReporteFiltroAdminPDF.php'; // URL para generar PDF
                            form.submit();
                        }
                    });
                    btnExcel.addEventListener('click', function() {
                        if (validarFormulario()) {
                            form.action = 'reporteAdmin/ExcelAdmin/reportefiltro.php'; // URL para generar Excel
                            form.submit();
                        }
                    });
                    function validarFormulario() {
                        const fechaDesde = document.getElementById('fechaDesde').value;
                        const fechaHasta = document.getElementById('fechaHasta').value;
                        const periodo = document.getElementById('periodo').value;
                        if (!fechaDesde && !fechaHasta && !periodo) {
                            alert('Por favor, complete al menos un campo para realizar la búsqueda');
                            return false;
                        }
                        // Si hay fechas, validar que sean coherentes
                        if (fechaDesde && fechaHasta) {
                            if (new Date(fechaDesde) > new Date(fechaHasta)) {
                                alert('La fecha desde no puede ser mayor que la fecha hasta');
                                return false;
                            }
                        }

                        return true;
                    }
                });
            </script>
            
            <form id="reportFormGENERAL" method="POST" enctype="multipart/form-data">
                <main class="modal-body">
                    <section class="d-flex gap-3 mb-3">
                        <div class="w-75">
                            <input type="hidden" name="id_trabajador" value="<?php echo $id_trabajador; ?>">
                            <label class="form-label" for="produccionTema">Imprimir todos los reportes</label><br>
                            <!-- Botón para generar el reporte en PDF -->
                            <button type="button" class="btn btn-info btn-danger" onclick="submitForm('reporteAdmin/PDFadmin/ReporteGeneralAdmin.php')">
                                <i class='bi bi-file-earmark-pdf'></i> Generar PDF
                            </button>
                            <!-- Botón de Excel (sin cambios) -->
                            <button type="button" class="btn btn-success" onclick="submitForm('reporteAdmin/ExcelAdmin/generalA.php')">
                                <i class='bi bi-file-earmark-excel'></i> Generar Excel
                            </button>
                        </div>
                    </section>
                </main>
            </form>

<script>
    // Función para cambiar la acción del formulario y enviarlo
    function submitForm(actionUrl) {
        const form = document.getElementById('reportFormGENERAL');
        form.action = actionUrl;
        form.submit(); 
    }
</script>
        </div>
    </div>
</section>