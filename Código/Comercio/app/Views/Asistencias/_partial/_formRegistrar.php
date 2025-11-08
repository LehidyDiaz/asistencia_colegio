<section class="modal fade" id="modalRegistrar" data-bs-backdrop="static" tabindex="-1" aria-labelledby="labelModalRegistrar"  >
    <div class="modal-dialog modal-xl">
        <div class="modal-content">
            <form id="formRegistroAsistencia" action="registrar.php" method="post" enctype="multipart/form-data">
                <header class="modal-header border-bottom border-3 border-danger">
                    <img style="width: 40px; margin-right: 10px;" src="<?php echo URL_IMAGES; ?>logo_comercio.ico" alt="Logo comercio">
                    <h1 class="modal-title fs-5" id="labelModalRegistrar">Registro de Asistencia de Taller</h1>
                    <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
                    <input type="hidden" name="tipoFormulario" value="1">
                    <input type="hidden" id="horario" name="horario">
                </header>
                <main class="modal-body">
                    <section class="d-flex gap-3">
                        <div class="mb-3">
                            <label class="form-label" for="fecha">Fecha:</label>
                            <input class="form-control" type="date" readonly required id="fecha" name="fecha">
                        </div>
                        <div class="mb-3">
                            <label class="form-label" for="dia">Día:</label>
                            <input class="form-control" type="text" readonly required id="dia" name="dia">
                        </div>
                        <div class="mb-3">
                            <label class="form-label" for="horaEntrada">Hora de Entrada:</label>
                            <input class="form-control" type="time" required id="horaEntrada" name="horaEntrada">
                        </div>
                        <div class="mb-3">
                            <label class="form-label" for="horaSalida">Hora de Salida:</label>
                            <input class="form-control" type="time" required id="horaSalida" name="horaSalida">
                        </div>
                        <div class="mb-3">
                            <label class="form-label" for="periodo">Periodo:</label>
                            <input class="form-control" type="text" readonly required id="periodo" name="periodo">
                        </div>
                    </section>
                    <section class="d-flex gap-3 mb-3">
                        <div class="w-100">
                            <label class="form-label" for="docente">Docente de Taller:</label>
                            <input class="form-control" type="text" id="docente" readonly required name="docente" value="<?php echo $nombres . " " . $apellidoPaterno . " " . $apellidoMaterno; ?>"> 
                        </div>
                        <div class="w-50">
                            <label class="form-label" for="taller">Taller:</label>
                            <input class="form-control" type="text" id="taller" readonly required name="taller">
                        </div>
                        <div class="w-50">
                            <label class="form-label" for="grado">Grado:</label>
                            <select class="form-select" id="grado" required name="grado">
                                <option value="0">-</option>
                            <?php
                            foreach ($grados as $grado) {
                                echo "<option value=".$grado['id'].">".$grado['nombre']."</option>";
                            }
                            ?>
                            </select>
                        </div>
                        <div class="w-50">
                            <label class="form-label" for="seccion">Sección:</label>
                            <select class="form-select" id="seccion" required name="seccion">
                                <option value="0">-</option>
                            <?php
                            foreach ($secciones as $seccion) {
                                echo "<option value=".$seccion['id'].">".$seccion['nombre']."</option>";
                            }
                            ?>
                            </select>
                        </div>
                    </section>
                    <section class="d-flex gap-3 mb-3">
                        <div class="w-75">
                            <label class="form-label" for="produccionTema">Producción de Tema:</label>
                            <input class="form-control" type="text" required id="produccionTema" name="produccionTema">
                        </div>
                        <div class="w-25">
                            <label class="form-label" for="numeroAlumnos">Número de Alumnos:</label>
                            <input class="form-control" type="number" readonly min="0" id="numeroAlumnos" name="numeroAlumnos">
                        </div>
                        <div class="w-25">
                            <label class="form-label" for="horasEfectivas">Horas Efectivas:</label>
                            <input class="form-control" type="number" required min="0" id="horasEfectivas" name="horasEfectivas">
                        </div>
                        <div class="w-25">
                            <label class="form-label" for="horasNoEfectivas">Horas No Efectivas:</label>
                            <input class="form-control" type="number" required min="0" id="horasNoEfectivas" name="horasNoEfectivas">
                        </div>
                    </section>
                    <div class="mb-3">
                        <label class="form-label" for="observaciones">Observaciones:</label>
                        <textarea class="form-control" id="observaciones" name="observaciones" rows="3" style="resize: none;"></textarea>
                    </div>
                    <div class="mb-3">
                        <table class="table table-bordered table-hover my-3">
                            <thead>
                                <tr>
                                    <th>#</th>
                                    <th>Nombre Completo</th>
                                    <th style="width: 403px;">Presente</th>
                                </tr>
                            </thead>
                            <tbody id="tableBodyAlumnos">
                                <tr><td colspan="12" class="text-center">Seleccione grado y sección para ver la lista de alumnos</td></tr>
                            </tbody>
                            <input type="hidden" name="breakpoint" value="punto de quiebre">
                        </table>
                    </div>
                </main>
                <footer class="modal-footer">
                    <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">Cancelar</button>
                    <button type="submit" class="btn btn-primary">Registrar</button>
                </footer>
            </form>
        </div>
    </div>
</section>