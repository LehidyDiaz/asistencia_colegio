<section class="modal fade" id="modalInformacion" data-bs-backdrop="static" tabindex="-1" aria-labelledby="labelModalInformacion"  >
    <div class="modal-dialog modal-lg">
        <div class="modal-content">
            <form action="informacion.php" method="post" enctype="multipart/form-data">
                <header class="modal-header border-bottom border-3 border-danger">
                    <img style="width: 40px; margin-right: 10px;" src="<?php echo URL_IMAGES; ?>logo_comercio.ico" alt="Logo comercio">
                    <h1 class="modal-title fs-5" id="labelModalInformacion">Información de Horario</h1>
                    <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
                    <input type="hidden" name="tipoFormulario" value="2">
                </header>
                <main class="modal-body">
                    <section class="d-flex gap-3 mb-3">
                        <div class="w-100">
                            <label class="form-label" for="periodo">Periodo:</label>
                            <input class="form-control" type="text" id="periodo" name="periodo" disabled required value="<?php echo date('Y') ?>">
                        </div>
                        <div class="w-100">
                            <label class="form-label" for="grado">Grado:</label>
                            <input class="form-control" id="igrado" disabled required name="grado">
                        </div>
                        <div class="w-100">
                            <label class="form-label" for="seccion">Sección:</label>
                            <input class="form-control" id="iseccion" disabled required name="seccion">
                        </div>
                    </section>
                    <section class="d-flex gap-3 mb-3">
                        <div class="w-100">
                            <label class="form-label" for="horaEntrada">Hora de Entrada:</label>
                            <input class="form-control" type="time" disabled required id="ihoraEntrada" name="horaEntrada">
                        </div>
                        <div class="w-100">
                            <label class="form-label" for="horaSalida">Hora de Salida:</label>
                            <input class="form-control" type="time" disabled required id="ihoraSalida" name="horaSalida">
                        </div>
                        <div class="w-100">
                            <label class="form-label" for="taller">Taller:</label>
                            <input class="form-control" id="italler" disabled required name="taller">
                        </div>
                    </section>
                </main>
                <footer class="modal-footer">
                    <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">Cancelar Información</button>
                </footer>
            </form>
        </div>
    </div>
</section>