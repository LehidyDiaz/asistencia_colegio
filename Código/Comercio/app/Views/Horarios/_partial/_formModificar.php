<section class="modal fade" id="modalModificar" data-bs-backdrop="static" tabindex="-1" aria-labelledby="labelModalModificar"  >
    <div class="modal-dialog modal-lg">
        <div class="modal-content">
            <form id="formModificarHorario" action="modificar.php" method="post" enctype="multipart/form-data">
                <header class="modal-header border-bottom border-3 border-danger">
                    <img style="width: 40px; margin-right: 10px;" src="<?php echo URL_IMAGES; ?>logo_comercio.ico" alt="Logo comercio">
                    <h1 class="modal-title fs-5" id="labelModalModificar">Modificación de Horario</h1>
                    <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
                    <input type="hidden" name="tipoFormulario" value="2">
                    <!-- <input type="hidden" id="mhorario" name="horario"> -->
                </header>
                <main class="modal-body">
                    <input type="hidden" id="mid" name="id">
                    <section class="d-flex gap-3 mb-3">
                        <div class="w-100">
                            <label class="form-label" for="periodo">Periodo:</label>
                            <input class="form-control" type="text" id="periodo" name="periodo" disabled required value="<?php echo date('Y') ?>">
                        </div>
                        <div class="w-100">
                            <label class="form-label" for="grado">Grado:</label>
                            <input class="form-control" id="mgrado" disabled name="grado">
                        </div>
                        <div class="w-100">
                            <label class="form-label" for="seccion">Sección:</label>
                            <input class="form-control" id="mseccion" disabled name="seccion">
                        </div>
                    </section>
                    <section class="d-flex gap-3 mb-3">
                        <div class="w-100">
                            <label class="form-label" for="horaEntrada">Hora de Entrada:</label>
                            <input class="form-control" type="time" required id="mhoraEntrada" name="horaEntrada">
                        </div>
                        <div class="w-100">
                            <label class="form-label" for="horaSalida">Hora de Salida:</label>
                            <input class="form-control" type="time" required id="mhoraSalida" name="horaSalida">
                        </div>
                        <div class="w-100">
                            <label class="form-label" for="taller">Taller:</label>
                            <select class="form-select" id="mtaller" required name="taller" required>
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
                    <button type="submit" class="btn btn-primary">Modificar</button>
                </footer>
            </form>
        </div>
    </div>
</section>