<section class="modal fade" id="modalEliminar" data-bs-backdrop="static" tabindex="-1" aria-labelledby="labelModalEliminar"  >
    <div class="modal-dialog modal-lg">
        <div class="modal-content">
            <form id="formEliminarHorario" action="eliminar.php" method="post" enctype="multipart/form-data">
                <header class="modal-header border-bottom border-3 border-danger">
                    <img style="width: 40px; margin-right: 10px;" src="<?php echo URL_IMAGES; ?>logo_comercio.ico" alt="Logo comercio">
                    <h1 class="modal-title fs-5" id="labelModalEliminar">Eliminación de Horario</h1>
                    <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
                    <input type="hidden" name="tipoFormulario" value="3">
                </header>
                <main class="modal-body">
                    <p>Estás seguro de eliminar el registro de horario: </p>
                    <p id="mensajeEliminarHorarioGS" style="font-weight: bold;"></p>
                    <p id="mensajeEliminarHorarioHE" style="font-weight: bold;"></p>
                    <p id="mensajeEliminarHorarioHS" style="font-weight: bold;"></p>
                    <input type="hidden" id="eId" name="id">
                </main>
                <footer class="modal-footer">
                    <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">Cancelar</button>
                    <button type="submit" class="btn btn-primary">Eliminar</button>
                </footer>
            </form>
        </div>
    </div>
</section>