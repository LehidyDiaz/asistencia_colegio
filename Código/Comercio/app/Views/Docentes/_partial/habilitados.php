<body>
    <div class="d-flex">
        <!-- Sidebar -->
        <?php include "../_shared/sidebar-admin.php"; ?>

        <main class="container-fluid p-4">
            <div class="acomodado d-flex justify-content-between align-items-center mb-4 w-100">
                <h2 class="text-center ">ÁREA DE ADMINISTRACIÓN</h2>
                <div id="usuario-info" class="centradoacomo text-end p-3 rounded bg-light">
                    <h4 class="mb-1 welcome">Usuario:</h4>
                    <span class="text-center" id="usuario-nombre"><?php echo "$nombres $apellidoPaterno $apellidoMaterno"; ?></span>
                </div>
            </div>
            <div class="barra-color"></div>

            <div class="card p-4">
                <h4>DOCENTES HABILITADOS:</h4>
                <div class="col-md-6 mb-3">
                    <form action="" method="post">
                        <input type="hidden" name="deshabilitados" value="1">
                        <button type="submit" class="btn btn-primary docente_active w-100">Ver Docentes Deshabilitados</button>
                    </form>
                </div>

                <div class="row mb-3 d-flex justify-content-between align-items-center">
                    <div class="col-md-6 ">
                        <input type="text" class="form-control w-100" id="buscador" placeholder="Buscar...">
                    </div>

                </div>
                <div class="col-md-6">
                    <button type="button" class="btn btn-success btn-register" data-bs-toggle="modal" data-bs-target="#modalRegistrar" data-tooltip="Registrar Docente">
                        <i class="bi bi-plus-circle"></i>
                    </button>
                </div>
                <div id="no-results-message" class="alert alert-warning d-none">No se encontraron resultados.</div>
                <div class="table-responsive">
                    <table class="table table-hover table-bordered table-striped mt-3">
                        <thead>
                            <tr>
                                <th>#</th>
                                <th>NOMBRES</th>
                                <th>APELLIDO PATERNO</th>
                                <th>APELLIDO MATERNO</th>
                                <th>DNI</th>
                                <th>TELÉFONO</th>
                                <th>DIRECCIÓN</th>
                                <th>ACCIONES</th>
                            </tr>
                        </thead>
                        <tbody id="docentes-list">
                            <?php
                            foreach ($docentes as $docente) {
                                echo "<tr>
                                <td></td>
                                <td>" . $docente['nombres'] . "</td>
                                <td>" . $docente['apellido_paterno'] . "</td>
                                <td>" . $docente['apellido_materno'] . "</td>
                                <td>" . $docente['dni'] . "</td>
                                <td>" . $docente['telefono'] . "</td>
                                <td>" . $docente['direccion'] . "</td>
                                <td>
                                    <button
                                    class='btn btn-info btnTitle'
                                    data-bs-toggle='modal' 
                                    data-bs-target='#modalInformacion'
                                    data-tooltip='Informacion' 
                                    onclick='informacionDocente(
                                        \"" . $docente['nombres'] . "\",
                                        \"" . $docente['apellido_paterno'] . "\",
                                        \"" . $docente['apellido_materno'] . "\",
                                        \"" . $docente['dni'] . "\",
                                        \"" . $docente['email'] . "\",
                                        \"" . $docente['telefono'] . "\",
                                        \"" . $docente['genero'] . "\",
                                        \"" . $docente['direccion'] . "\",
                                        \"" . $docente['estado'] . "\"
                                    )'
                                    >
                                        <i class='bi bi-info-circle'></i>
                                    </button>

                                    <button
                                    class='btn btn-warning btnTitle btn-edit'
                                    data-bs-toggle='modal' 
                                    data-bs-target='#modalModificar'
                                    data-tooltip='Modificar' 
                                    onclick='modificarDocente(
                                        \"" . $docente['id'] . "\",
                                        \"" . $docente['nombres'] . "\",
                                        \"" . $docente['apellido_paterno'] . "\",
                                        \"" . $docente['apellido_materno'] . "\",
                                        \"" . $docente['dni'] . "\",
                                        \"" . $docente['email'] . "\",
                                        \"" . $docente['telefono'] . "\",
                                        \"" . $docente['genero'] . "\",
                                        \"" . $docente['direccion'] . "\",
                                        \"" . $docente['estado'] . "\"
                                    )'
                                    >
                                        <i class='bi bi-pencil'></i>
                                    </button>

                                    <button 
                                    class='btn btn-primary btnTitle btn-ina'
                                    data-bs-toggle='modal' 
                                    data-bs-target='#modalDeshabilitar'
                                    data-tooltip='Deshabilitar'
                                    onclick='deshabilitarDocente(
                                        \"" . $docente['id'] . "\",
                                        \"" . $docente['nombres'] . "\",
                                        \"" . $docente['apellido_paterno'] . "\",
                                        \"" . $docente['apellido_materno'] . "\"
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

            </div>

            <!-- FORMULARIO DE REGISTRO DE DOCENTE -->
            <?php include '_partial/_formRegistrar.php'; ?>

            <!-- FORMULARIO DE MODIFICAR DOCENTE -->
            <?php include '_partial/_formModificar.php'; ?>

            <!-- FORMULARIO DE DESHABILITAR DOCENTE -->
            <?php include '_partial/_formDeshabilitar.php'; ?>

            <!-- FORMULARIO DE INFORMACIÓN DE DOCENTE -->
            <?php include '_partial/_formInfo.php'; ?>
        </main>
    </div>
    <script src="<?php echo URL_JS; ?>/sidebar.js"></script>
    <script src="<?php echo URL_JS; ?>/docentes/habilitados.js"></script>
    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/js/bootstrap.bundle.min.js" integrity="sha384-YvpcrYf0tY3lHB60NNkmXc5s9fDVZLESaAA55NDzOxhy9GkcIdslK1eN7N6jIeHz" crossorigin="anonymous"></script>

    
</body>