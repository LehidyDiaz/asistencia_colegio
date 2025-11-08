<section class="modal fade" id="modalInformacion" data-bs-backdrop="static" tabindex="-1" aria-labelledby="labelModalInformacion"  >
    <div class="modal-dialog modal-xl">
        <div class="modal-content">
            <form action="informacion.php" method="post" enctype="multipart/form-data">
                <header class="modal-header border-bottom border-3 border-danger">
                    <img style="width: 40px; margin-right: 10px;" src="<?php echo URL_IMAGES; ?>logo_comercio.ico" alt="Logo comercio">
                    <h1 class="modal-title fs-5" id="labelModalInformacion">Información de Alumno</h1>
                    <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
                    <input type="hidden" name="tipoFormulario" value="2">
                </header>
                <main class="modal-body">
                    <section class="d-flex gap-3">
                        <div class="w-25 mb-3">
                            <label class="form-label" for="dni">DNI:</label>
                            <input class="form-control" type="text" disabled disabled required minlength="8" maxlength="14" id="idni" name="dni">
                        </div>
                        <div class="w-25 mb-3">
                            <label class="form-label" for="fechaNacimiento">Fecha de Nacimiento:</label>
                            <input class="form-control" type="date" disabled required id="ifechaNacimiento" name="fechaNacimiento">
                        </div>
                        <div class="w-25 mb-3">
                            <label class="form-label" for="tipoSeguro">Tipo de Seguro:</label>
                            <input class="form-control" id="itipoSeguro" name="tipoSeguro" disabled required>
                        </div>
                    </section>
                    <section class="d-flex gap-3 mb-3">
                        <div class="w-50">
                            <label class="form-label" for="nombres">Nombres:</label>
                            <input class="form-control" id="inombres" disabled required name="nombres">
                        </div>
                        <div class="w-50">
                            <label class="form-label" for="apellidoPaterno">Apellido Paterno:</label>
                            <input class="form-control" id="iapellidoPaterno" disabled required name="apellidoPaterno">
                        </div>
                        <div class="w-50">
                            <label class="form-label" for="apellidoMaterno">Apellido Materno:</label>
                            <input class="form-control" id="iapellidoMaterno" disabled required name="apellidoMaterno">
                        </div>
                        
                    </section>
                    <section class="d-flex gap-3 mb-3">
                        <div class="w-25">
                            <label class="form-label" for="sexo">Sexo:</label>
                            <input class="form-control" id="isexo" name="sexo" disabled required>
                        </div>
                        <div class="w-25">
                            <label class="form-label" for="numeroAlumnos">Tiene Discapacidad:</label>
                            <input class="form-control" id="itieneDiscapacidad" name="tieneDiscapacidad" disabled required>
                        </div>
                        <div class="w-25">
                            <label class="form-label" for="grado">Grado:</label>
                            <input class="form-control" id="igrado" name="grado" disabled required>
                        </div>
                        <div class="w-25">
                            <label class="form-label" for="seccion">Sección:</label>
                            <input class="form-control" id="iseccion" name="seccion" disabled required>
                        </div>
                    </section>
                </main>
                <footer class="modal-footer">
                    <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">Cerrar Información</button>
                </footer>
            </form>
        </div>
    </div>
</section>