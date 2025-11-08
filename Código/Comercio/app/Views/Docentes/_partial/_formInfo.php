<div class="modal fade" id="modalInformacion" data-bs-backdrop="static" data-bs-keyboard="false" tabindex="-1" aria-labelledby="staticBackdropLabel"  >
    <div class="modal-dialog modal-lg">
        <div class="modal-content">
            <div class="modal-header border-bottom border-3 border-danger">
                <img style="width: 40px; margin-right: 10px;" src="<?php echo URL_IMAGES; ?>logo_comercio.ico" alt="Logo comercio">
                <h1 class="modal-title fs-5" id="staticBackdropLabel">Modificación de Docente</h1>
                <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
            </div>
            <div class="modal-body">
                <form id="formInformacionDocente" method="POST">
                    <input type="hidden" id="mid" name="id">
                    <div class="row mb-3">
                        <div class="col-md-6">
                            <label for="idni" class="form-label">DNI</label>
                            <input type="text" class="form-control" id="idni" disabled name="dni" maxlength="8" required>
                            <div id="dniError" style="color: red;"></div>
                        </div>
                        <div class="col-md-6">
                            <label for="inombres" class="form-label">Nombres</label>
                            <input type="text" class="form-control" id="inombres" disabled name="nombres" required>
                        </div>
                        
                    </div>
                    <div class="row mb-3">
                        <div class="col-md-6">
                            <label for="iapellidoPaterno" class="form-label">Apellido Paterno</label>
                            <input type="text" class="form-control" id="iapellidoPaterno" disabled name="apellidoPaterno" required>
                        </div>
                        <div class="col-md-6">
                            <label for="iapellidoMaterno" class="form-label">Apellido Materno</label>
                            <input type="text" class="form-control" id="iapellidoMaterno" disabled name="apellidoMaterno" required>
                        </div>
                    </div>
                    <div class="row mb-3">
                        <div class="col-md-6">
                            <label for="iemail" class="form-label">Email</label>
                            <input type="email" class="form-control" id="iemail" name="email" disabled required>
                            <div id="errorEmail" style="color: red;"></div>
                        </div>
                        <div class="col-md-6">
                            <label for="itelefono" class="form-label">Teléfono</label>
                            <input type="text" class="form-control" id="itelefono" name="telefono" disabled required>
                            <div id="telefonoError" style="color: red;"></div>
                        </div>
                    </div>
                    <div class="row mb-3">
                        <div class="col-md-6">
                            <label for="igenero" class="form-label">Género</label>
                            <select class="form-select" id="igenero" name="genero" disabled required>
                                <option value="MASCULINO">MASCULINO</option>
                                <option value="FEMENINO">FEMENINO</option>
                                <option value="OTRO">OTRO</option>
                            </select>
                        </div>
                        <div class="col-md-6">
                            <label for="iestado" class="form-label">Estado</label>
                            <select class="form-select" id="iestado" name="estado" disabled required>
                                <option value="NOMBRADO">NOMBRADO</option>
                                <option value="CONTRATADO">CONTRATADO</option>
                            </select>
                        </div>
                    </div>
                    <div class="row mb-3">
                        <div class="col-md-12">
                            <label for="idireccion" class="form-label">Dirección</label>
                            <input type="text" class="form-control" id="idireccion" name="direccion" disabled required>
                        </div>
                    </div>
                    <div class="modal-footer">
                        <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">Cancelar</button>
                    </div>
                </form>
            </div>
        </div>
    </div>
</div>