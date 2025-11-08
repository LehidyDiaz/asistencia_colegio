<section class="modal fade" id="modalModificar" data-bs-backdrop="static" tabindex="-1" aria-labelledby="labelModalModificar">
    <div class="modal-dialog modal-xl">
        <div class="modal-content">
            <form id="formModificarAlumno" action="modificar.php" method="post" enctype="multipart/form-data">
                <header class="modal-header border-bottom border-3 border-danger">
                    <img style="width: 40px; margin-right: 10px;" src="<?php echo URL_IMAGES; ?>logo_comercio.ico" alt="Logo comercio">
                    <h1 class="modal-title fs-5" id="labelModalModificar">Modificación de Alumno</h1>
                    <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
                    <input type="hidden" name="tipoFormulario" value="2">
                </header>
                <main class="modal-body">
                    <input type="hidden" id="moid" name="id">
                    <section class="d-flex gap-3">
                        <div class="w-25 mb-3">
                            <label class="form-label" for="dni">DNI:</label>
                            <input class="form-control" type="text" required minlength="8" maxlength="14" id="modni" name="dni">
                        </div>
                        <div class="w-25 mb-3">
                            <label class="form-label" for="fechaNacimiento">Fecha de Nacimiento:</label>
                            <input class="form-control" type="date" required id="mfechaNacimiento" name="fechaNacimiento">
                        </div>
                        <div class="w-25 mb-3">
                            <label class="form-label" for="tipoSeguro">Tipo de Seguro:</label>
                            <select class="form-select" id="mtipoSeguro" name="tipoSeguro" required>
                            <?php foreach ($seguros as $seguro) { ?>
                                <option value="<?php echo $seguro['id']; ?>"><?php echo $seguro['nombre']; ?></option>
                            <?php } ?>
                            </select>
                        </div>
                    </section>
                    <section class="d-flex gap-3 mb-3">
                        <div class="w-50">
                            <label class="form-label" for="nombres">Nombres:</label>
                            <input class="form-control" id="mnombres" required name="nombres">
                        </div>
                        <div class="w-50">
                            <label class="form-label" for="apellidoPaterno">Apellido Paterno:</label>
                            <input class="form-control" id="mapellidoPaterno" required name="apellidoPaterno">
                        </div>
                        <div class="w-50">
                            <label class="form-label" for="apellidoMaterno">Apellido Materno:</label>
                            <input class="form-control" id="mapellidoMaterno" required name="apellidoMaterno">
                        </div>
                        
                    </section>
                    <section class="d-flex gap-3 mb-3">
                        <div class="w-25">
                            <label class="form-label" for="sexo">Sexo:</label>
                            <select class="form-select" id="msexo" name="sexo" required>
                                <option value="HOMBRE">HOMBRE</option>
                                <option value="MUJER">MUJER</option>
                            </select>
                        </div>
                        <div class="w-25">
                            <label class="form-label" for="numeroAlumnos">Tiene Discapacidad:</label>
                            <select class="form-select" id="mtieneDiscapacidad" name="tieneDiscapacidad" required>
                                <option value="NO">NO</option>
                                <option value="SÍ">SÍ</option>
                                <option value="NO ESPECIFICADO">NO ESPECIFICADO</option>
                            </select>
                        </div>
                        <div class="w-25">
                            <label class="form-label" for="grado">Grado:</label>
                            <select class="form-select" id="mgrado" name="grado" required>
                            <?php foreach ($grados as $grado) { ?>
                                <option value="<?php echo $grado['id']; ?>"><?php echo $grado['nombre']; ?></option>
                            <?php } ?>
                            </select>
                        </div>
                        <div class="w-25">
                            <label class="form-label" for="seccion">Sección:</label>
                            <select class="form-select" id="mseccion" name="seccion" required>
                            <?php foreach ($secciones as $seccion) { ?>
                                <option value="<?php echo $seccion['id']; ?>"><?php echo $seccion['nombre']; ?></option>
                            <?php } ?>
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