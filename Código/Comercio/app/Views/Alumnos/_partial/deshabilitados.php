<body>
    <div class="d-flex">
        <!-- Sidebar -->
        <?php include "../_shared/sidebar-admin.php"; ?>

        <main class="container-fluid p-4">
            <div class="d-flex justify-content-between align-items-center mb-4 acomodado">
                <h2 class="text-center">ÁREA DE ADMINISTRACIÓN</h2>
                <div id="usuario-info" class="text-end p-3 rounded bg-light acomodado">
                    <h4 class="mb-1 welcome">Usuario:</h4>
                    <span class="text-center" id="usuario-nombre"><?php echo "$nombres $apellidoPaterno $apellidoMaterno"; ?></span>
                </div>
            </div>
            <div class="barra-color"></div>
            
            <div class="card p-4">
                <h4>ALUMNOS DESHABILITADOS:</h4>
                <div class="col-md-6 mb-3">
                    <form action="" method="post">
                        <input type="hidden" name="alumnosDeshabilitados" value="0">
                        <button type="submit" class="btn btn-primary docente_active">Ver Alumnos Habilitados</button>
                    </form>
                </div>
                
                <div class="row mb-3 d-flex justify-content-between align-items-center">
                    <div class="col-md-6">
                        <input type="text" class="form-control" id="buscador" placeholder="Buscar...">
                    </div>
                    <div class="col-md-6">
                        <form method="get" class="d-flex gap-3">
                            <div class="input-group mb-0">
                                <label class="input-group-text" for="grado">Grado</label>
                                <select class="form-select" name="grado" id="grado">
                                    <option value="all">TODOS</option>
                                <?php foreach ($grados as $grado) { ?>
                                    <?php if ($_SERVER['REQUEST_METHOD'] == 'GET') { ?>
                                        <?php if ($_GET['grado'] == $grado['id']) { ?>
                                            <option value="<?php echo $grado['id']; ?>" selected><?php echo $grado['nombre']; ?></option>
                                        <?php } else { ?>
                                            <option value="<?php echo $grado['id']; ?>"><?php echo $grado['nombre']; ?></option>
                                        <?php } ?>
                                    <?php } else { ?>
                                            <option value="<?php echo $grado['id']; ?>"><?php echo $grado['nombre']; ?></option>
                                    <?php } ?>
                                <?php } ?>
                                </select>
                            </div>
                            <div class="input-group mb-0">
                                <label class="input-group-text" for="seccion">Sección</label>
                                <select class="form-select" name="seccion" id="seccion">
                                    <option value="all">TODOS</option>
                                <?php foreach ($secciones as $seccion) { ?>
                                    <?php if ($_SERVER['REQUEST_METHOD'] == 'GET') { ?>
                                        <?php if ($_GET['seccion'] == $seccion['id']) { ?>
                                            <option value="<?php echo $seccion['id']; ?>" selected><?php echo $seccion['nombre']; ?></option>
                                        <?php } else { ?>
                                            <option value="<?php echo $seccion['id']; ?>"><?php echo $seccion['nombre']; ?></option>
                                        <?php } ?>
                                    <?php } else { ?>
                                            <option value="<?php echo $seccion['id']; ?>"><?php echo $seccion['nombre']; ?></option>
                                    <?php } ?>
                                <?php } ?>                        
                                </select>
                            </div>
                            <button class="btn btn-secondary" >Buscar</button>
                        </form>
                    </div>
                </div>
                <div id="no-results-message" class="alert alert-warning d-none">No se encontraron resultados.</div>
                <div class="table-responsive">
                    <table class="table table-hover table-bordered table-striped mt-3">
                        <thead>
                            <tr>    
                                <th>#</th>
                            <th>DNI</th>
                            <th>Nombre Completo</th>
                            <th>Grado</th>
                            <th>Sección</th>
                            <th>Acciones</th>
                        </tr>
                    </thead>
                    <tbody id="alumnos-list">
                    <?php
                        foreach ($alumnos as $alumno) {
                            echo "<tr>
                                <td></td>
                                <td>".$alumno['dni']."</td>
                                <td>".$alumno['nombre_completo']."</td>
                                <td>".$alumno['grado']."</td>
                                <td>".$alumno['seccion']."</td>
                                <td>
                                    <button
                                    class='btn btn-info btnTitle'
                                    data-bs-toggle='modal' 
                                    data-bs-target='#modalInformacion'
                                    data-tooltip='Informacion' 
                                    onclick='informacionAlumno(
                                        \"".$alumno['nombres']."\",
                                        \"".$alumno['apellido_paterno']."\",
                                        \"".$alumno['apellido_materno']."\",
                                        \"".$alumno['dni']."\",
                                        \"".$alumno['sexo']."\",
                                        \"".$alumno['fecha_nacimiento']."\",
                                        \"".$alumno['tiene_discapacidad']."\",
                                        \"".$alumno['tipo_seguro']."\",
                                        \"".$alumno['grado']."\",
                                        \"".$alumno['seccion']."\",
                                    )'
                                    >
                                        <i class='bi bi-info-circle'></i>
                                    </button>
                                    <button 
                                    class='btn btn-primary btnTitle btn-ina'
                                    data-bs-toggle='modal' 
                                    data-bs-target='#modalHabilitar'
                                    data-tooltip='Habilitar'
                                    onclick='habilitarAlumno(
                                        \"".$alumno['id']."\",
                                        \"".$alumno['nombres']."\",
                                        \"".$alumno['apellido_paterno']."\",
                                        \"".$alumno['apellido_materno']."\",
                                        \"".$alumno['dni']."\"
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
           
            <!-- FORMULARIO DE HABILITAR ALUMNO -->
            <?php include '_partial/_formHabilitar.php'; ?>
            <?php include '_partial/_formInfo.php'; ?>
        </main>
    </div>
    <script src="<?php echo URL_JS; ?>/alumnos/deshabilitados.js"></script>
    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/js/bootstrap.bundle.min.js" integrity="sha384-YvpcrYf0tY3lHB60NNkmXc5s9fDVZLESaAA55NDzOxhy9GkcIdslK1eN7N6jIeHz" crossorigin="anonymous"></script>
    <script src="<?php echo URL_JS; ?>/sidebar.js"></script>
</body>