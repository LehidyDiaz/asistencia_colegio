<div class="modal fade" id="modalModificar" data-bs-backdrop="static" data-bs-keyboard="false" tabindex="-1" aria-labelledby="staticBackdropLabel"  >
    <div class="modal-dialog modal-lg">
        <div class="modal-content">
            <div class="modal-header border-bottom border-3 border-danger">
                <img style="width: 40px; margin-right: 10px;" src="<?php echo URL_IMAGES; ?>logo_comercio.ico" alt="Logo comercio">
                <h1 class="modal-title fs-5" id="staticBackdropLabel">Modificación de Docente</h1>
                <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
            </div>
            <div class="modal-body">
                <form id="formModificarDocente" method="POST" action="modificar.php">
                    <input type="hidden" id="mid" name="id">
                    <div class="row mb-3">
                        <div class="col-md-6">
                            <label for="mdni" class="form-label">DNI</label>
                            <input type="text" class="form-control" id="mdni" disabled name="dni" maxlength="8" required>
                            <div id="dniError" style="color: red;"></div>
                        </div>
                        <div class="col-md-6">
                            <label for="mnombres" class="form-label">Nombres</label>
                            <input type="text" class="form-control" id="mnombres" name="nombres" required>
                        </div>
                        
                    </div>
                    <div class="row mb-3">
                        <div class="col-md-6">
                            <label for="mapellidoPaterno" class="form-label">Apellido Paterno</label>
                            <input type="text" class="form-control" id="mapellidoPaterno" name="apellidoPaterno" required>
                        </div>
                        <div class="col-md-6">
                            <label for="mapellidoMaterno" class="form-label">Apellido Materno</label>
                            <input type="text" class="form-control" id="mapellidoMaterno" name="apellidoMaterno" required>
                        </div>
                    </div>
                    <div class="row mb-3">
                        <div class="col-md-6">
                            <label for="memail" class="form-label">Email</label>
                            <input type="email" class="form-control" id="memail" name="email" required>
                            <div id="errorEmail" style="color: red;"></div>
                        </div>
                        <div class="col-md-6">
                            <label for="mtelefono" class="form-label">Teléfono</label>
                            <input type="text" class="form-control" id="mtelefono" name="telefono" required>
                            <div id="telefonoError" style="color: red;"></div>
                        </div>
                    </div>
                    <div class="row mb-3">
                        <div class="col-md-6">
                            <label for="mgenero" class="form-label">Género</label>
                            <select class="form-select" id="mgenero" name="genero" required>
                                <option value="MASCULINO">MASCULINO</option>
                                <option value="FEMENINO">FEMENINO</option>
                                <option value="OTRO">OTRO</option>
                            </select>
                        </div>
                        <div class="col-md-6">
                            <label for="mestado" class="form-label">Estado</label>
                            <select class="form-select" id="mestado" name="estado" required>
                                <option value="NOMBRADO">NOMBRADO</option>
                                <option value="CONTRATADO">CONTRATADO</option>
                            </select>
                        </div>
                    </div>
                    <div class="row mb-3">
                        <div class="col-md-12">
                            <label for="mdireccion" class="form-label">Dirección</label>
                            <input type="text" class="form-control" id="mdireccion" name="direccion" required>
                        </div>
                    </div>
                    <div class="modal-footer">
                        <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">Cancelar</button>
                        <button type="submit" class="btn btn-primary" id="guardarDocente">Guardar</button>
                    </div>
                </form>
            </div>
        </div>
    </div>
</div>