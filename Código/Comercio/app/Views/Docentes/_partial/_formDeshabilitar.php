<section class="modal fade" id="modalDeshabilitar" data-bs-backdrop="static" tabindex="-1" aria-labelledby="labelModalDeshabilitar"  >
    <div class="modal-dialog modal-lg">
        <div class="modal-content">
            <form id="formDeshabilitarDocente" action="deshabilitar.php" method="post" enctype="multipart/form-data">
                <header class="modal-header border-bottom border-3 border-danger">
                    <img style="width: 40px; margin-right: 10px;" src="<?php echo URL_IMAGES; ?>logo_comercio.ico" alt="Logo comercio">
                    <h1 class="modal-title fs-5" id="labelModalDeshabilitar">Deshabilitar Docente</h1>
                    <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
                    <input type="hidden" name="tipoFormulario" value="3">
                </header>
                <main class="modal-body">
                    <p>¿Estás seguro de deshabilitar al siguiente docente?: </p>
                    <p id="mensajeDeshabilitarDocente" style="font-weight: bold;"></p>
                    <input type="hidden" id="eId" name="id">
                </main>
                <footer class="modal-footer">
                    <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">Cancelar</button>
                    <button type="submit" class="btn btn-primary">Deshabilitar</button>
                </footer>
            </form>
        </div>
    </div>
</section>