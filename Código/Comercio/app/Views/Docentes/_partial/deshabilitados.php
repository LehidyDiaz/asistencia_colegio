<?php

?>
<body>
    <div class="d-flex">
        <!-- Sidebar -->
        <?php include "../_shared/sidebar-admin.php"; ?>

        <main class="container-fluid p-4">
            <div class="d-flex justify-content-between align-items-center mb-4 acomodado">
                <h2 class="text-center">ÁREA DE ADMINISTRACIÓN</h2>
                <div id="usuario-info" class="text-end p-3 rounded bg-light acomodado">
                    <h4 class="mb-1 welcome text-center">Usuario:</h4>
                    <span class="text-center" id="usuario-nombre"><?php echo "$nombres $apellidoPaterno $apellidoMaterno"; ?></span>
                </div>
            </div>
            <div class="barra-color"></div>

            <div class="card p-4">
                <h4>DOCENTES DESHABILITADOS:</h4>
                <div class="col-md-6 mb-3">
                    <form action="" method="post">
                        <input type="hidden" name="deshabilitados" value="0">
                        <button type="submit" class="btn btn-primary docente_active" name="deshabilitados" value="0">Ver Docentes Habilitados</button>
                    </form>
                </div>

                <div class="row mb-3 d-flex justify-content-between align-items-center">
                    <div class="col-md-6">
                        <input type="text" class="form-control" id="buscador" placeholder="Buscar...">
                    </div>
                </div>
                <div class="col-md-6">
                </div>
                <div id="no-results-message" class="alert alert-warning d-none">No se encontraron resultados.</div>

                <div class="table-responsive">
                    <table class="table table-hover table-bordered table-striped mt-3">
                        <thead>
                            <tr>    
                            <th>#</th>
                            <th>Nombres</th>
                            <th>Apellido Paterno</th>
                            <th>Apellido Materno</th>
                            <th>DNI</th>
                            <th>Teléfono</th>
                            <th>Dirección</th>
                            <th>Acciones</th>
                        </tr>
                    </thead>
                    <tbody id="docentes-list">
                    <?php
                        foreach ($docentes as $docente) {
                            echo "<tr>
                                <td></td>
                                <td>".$docente['nombres']."</td>
                                <td>".$docente['apellido_paterno']."</td>
                                <td>".$docente['apellido_materno']."</td>
                                <td>".$docente['dni']."</td>
                                <td>".$docente['telefono']."</td>
                                <td>".$docente['direccion']."</td>
                                <td>
                                    <button 
                                    class='btn btn-primary btnTitle btn-ina'
                                    data-bs-toggle='modal' 
                                    data-bs-target='#modalHabilitar'
                                    data-tooltip='Habilitar'
                                    onclick='habilitarDocente(
                                        \"".$docente['id']."\",
                                        \"".$docente['nombres']."\",
                                        \"".$docente['apellido_paterno']."\",
                                        \"".$docente['apellido_materno']."\"
                                    )'
                                    >
                                        <i class='bi bi-circle'></i>
                                    </button>
                                </td>
                            </tr>";
                        }
                    ?>
                    </tbody>
                </table>
            </div>
            <!-- FORMULARIO DE DESHABILITAR DOCENTE -->
            <?php include '_partial/_formHabilitar.php'; ?>
        </main>
    </div>
    <script src="<?php echo URL_JS; ?>/docentes/deshabilitados.js"></script>
    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/js/bootstrap.bundle.min.js" integrity="sha384-YvpcrYf0tY3lHB60NNkmXc5s9fDVZLESaAA55NDzOxhy9GkcIdslK1eN7N6jIeHz" crossorigin="anonymous"></script>
    <script src="<?php echo URL_JS; ?>/sidebar.js"></script>
</body>
</html>