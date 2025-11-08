<section class="modal fade" id="modalRegistrar" data-bs-backdrop="static" tabindex="-1" aria-labelledby="labelModalRegistrar"  >
    <div class="modal-dialog modal-lg">
        <div class="modal-content">
            <form id="formRegistroHorario" action="registrar.php" method="post" enctype="multipart/form-data">
                <header class="modal-header border-bottom border-3 border-danger">
                    <img style="width: 40px; margin-right: 10px;" src="<?php echo URL_IMAGES; ?>logo_comercio.ico" alt="Logo comercio">
                    <h1 class="modal-title fs-5" id="labelModalRegistrar">Registro de Horario</h1>
                    <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
                    <input type="hidden" name="tipoFormulario" value="1">
                    <!-- <input type="hidden" id="horario" name="horario"> -->
                </header>
                <main class="modal-body">
                    <section class="d-flex gap-3 mb-3">
                        <div class="w-100">
                            <label class="form-label" for="periodo">Periodo:</label>
                            <input class="form-control" type="text" id="periodo" name="periodo" readonly required value="<?php echo date('Y') ?>">
                        </div>
                        <div class="w-100">
                            <label class="form-label" for="grado">Grado:</label>
                            <select class="form-select" id="grado" required name="grado">
                            <?php
                            foreach ($grados as $grado) {
                                echo "<option value=".$grado['id'].">".$grado['nombre']."</option>";
                            }
                            ?>
                            </select>
                        </div>
                        <div class="w-100">
                            <label class="form-label" for="seccion">Sección:</label>
                            <select class="form-select" id="seccion" required name="seccion">
                            <?php
                            foreach ($secciones as $seccion) {
                                echo "<option value=".$seccion['id'].">".$seccion['nombre']."</option>";
                            }
                            ?>
                            </select>
                        </div>
                    </section>
                    <section class="d-flex gap-3 mb-3">
                        <div class="w-100">
                            <label class="form-label" for="horaEntrada">Hora de Entrada:</label>
                            <input class="form-control" type="time" required id="horaEntrada" name="horaEntrada">
                        </div>
                        <div class="w-100">
                            <label class="form-label" for="horaSalida">Hora de Salida:</label>
                            <input class="form-control" type="time" required id="horaSalida" name="horaSalida">
                        </div>
                        <div class="w-100">
                            <label class="form-label" for="taller">Taller:</label>
                            <select class="form-select" id="taller" required name="taller" required>
                            <?php
                            foreach ($talleres as $taller) {
                                echo "<option value=".$taller['id'].">".$taller['nombre']."</option>";
                            }
                            ?>
                            </select>
                        </div>
                    </section>
                </main>
                <footer class="modal-footer">
                    <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">Cancelar</button>
                    <button type="submit" class="btn btn-primary">Registrar Horario</button>
                </footer>
            </form>
        </div>
    </div>
</section>