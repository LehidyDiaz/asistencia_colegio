<section class="modal fade" id="modalInfo" data-bs-backdrop="static" tabindex="-1" aria-labelledby="labelModalInfo"  >
    <div class="modal-dialog modal-xl">
        <div class="modal-content">
            <header class="modal-header border-bottom border-3 border-danger">
                <img style="width: 40px; margin-right: 10px;" src="<?php echo URL_IMAGES; ?>logo_comercio.ico" alt="Logo comercio">
                <h1 class="modal-title fs-5" id="labelModalInfo">Información de Registro de Asistencia</h1>
                <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
            </header>
            <main class="modal-body">
                <input type="hidden" id="iid" name="id">
                <section class="d-flex gap-3">
                    <div class="mb-3">
                        <label class="form-label" for="fecha">Fecha:</label>
                        <input class="form-control" type="date" disabled required id="ifecha" name="fecha">
                    </div>
                    <div class="mb-3">
                        <label class="form-label" for="dia">Día:</label>
                        <input class="form-control" type="text" disabled required id="idia" name="dia">
                    </div>
                    <div class="mb-3">
                        <label class="form-label" for="horaEntrada">Hora de Entrada:</label>
                        <input class="form-control" type="time" disabled required id="ihoraEntrada" name="horaEntrada">
                    </div>
                    <div class="mb-3">
                        <label class="form-label" for="horaSalida">Hora de Salida:</label>
                        <input class="form-control" type="time" disabled required id="ihoraSalida" name="horaSalida">
                    </div>
                    <div class="mb-3">
                        <label class="form-label" for="periodo">Periodo:</label>
                        <input class="form-control" type="text" disabled required id="iperiodo" name="periodo">
                    </div>
                </section>
                <section class="d-flex gap-3 mb-3">
                    <div class="w-100">
                        <label class="form-label" for="docente">Docente de Taller:</label>
                        <input class="form-control" id="idocente" disabled required name="docente">
                    </div>
                    <div class="w-50">
                        <label class="form-label" for="taller">Taller:</label>
                        <input class="form-control" id="italler" disabled required name="taller">
                    </div>
                    <div class="w-50">
                        <label class="form-label" for="grado">Grado:</label>
                        <input class="form-control" id="igrado" disabled required name="grado">
                    </div>
                    <div class="w-50">
                        <label class="form-label" for="seccion">Sección:</label>
                        <input class="form-control" id="iseccion" disabled required name="seccion">
                    </div>
                </section>
                <section class="d-flex gap-3 mb-3">
                    <div class="w-75">
                        <label class="form-label" for="produccionTema">Producción de Tema:</label>
                        <input class="form-control" type="text" disabled required id="iproduccionTema" name="produccionTema">
                    </div>
                    <div class="w-25">
                        <label class="form-label" for="numeroAlumnos">Número de Alumnos:</label>
                        <input class="form-control" type="number" disabled min="0" id="inumeroAlumnos" name="numeroAlumnos">
                    </div>
                    <div class="w-25">
                        <label class="form-label" for="horasEfectivas">Horas Efectivas:</label>
                        <input class="form-control" type="number" disabled required min="0" id="ihorasEfectivas" name="horasEfectivas">
                    </div>
                    <div class="w-25">
                        <label class="form-label" for="horasNoEfectivas">Horas No Efectivas:</label>
                        <input class="form-control" type="number" disabled required min="0" id="ihorasNoEfectivas" name="horasNoEfectivas">
                    </div>
                </section>
                <div class="mb-3">
                    <label class="form-label" for="mobservaciones">Observaciones:</label>
                    <textarea class="form-control" id="iobservaciones" disabled name="observaciones" rows="3" style="resize: none;"></textarea>
                </div>
                <div class="mb-3">
                    <table class="table table-hover my-3">
                        <thead>
                            <tr>
                                <th>#</th>
                                <th>Nombre Completo</th>
                                <th style="width: 403px;">Presente</th>
                            </tr>
                        </thead>
                        <tbody id="itableBodyAlumnos">
                            <tr><td colspan="12" class="text-center">Seleccione grado y sección para ver la lista de alumnos</td></tr>
                        </tbody>
                        <input type="hidden" name="breakpoint" value="punto de quiebre">
                    </table>
                </div>
            </main>
            <footer class="modal-footer">
                <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">Cancelar</button>
            </footer>
        </div>
    </div>
</section>