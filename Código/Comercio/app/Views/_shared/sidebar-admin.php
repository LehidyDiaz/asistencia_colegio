<button class="btn btn-primary d-md-none" id="sidebarToggle" type="button">
    <i class="bi bi-list"></i>
</button>

<nav class="sidebar-custom text-white sidebar p-3" id="sidebar">
    <div class="text-center mb-4">
        <img src="<?php echo URL_IMAGES; ?>logo_comercio.ico" alt="Logo" class="img-fluid" style="width: 50px;">
    </div>
    <ul class="nav flex-column">
        <li class="nav-item mb-3">
            <a href="../Home" class="nav-link text-white" data-tooltip="Inicio">
                <img src="<?php echo URL_IMAGES; ?>sidebar-icons/inicio.png" alt="Inicio" class="sidebar-icon">
            </a>
        </li>
        <li class="nav-item mb-3">
            <a href="../Docentes" class="nav-link text-white" data-tooltip="Docentes">
                <img src="<?php echo URL_IMAGES; ?>sidebar-icons/informacion.png" alt="Perfil" class="sidebar-icon">
            </a>
        </li>
        <li class="nav-item mb-3">
            <a href="../Horarios" class="nav-link text-white" data-tooltip="Horarios">
                <img src="<?php echo URL_IMAGES; ?>sidebar-icons/calendario.png" alt="Tareas" class="sidebar-icon">
            </a>
        </li>
        <li class="nav-item mb-3">
            <a href="../Alumnos" class="nav-link text-white" data-tooltip="Alumnos">
                <img style="width: 28px;" src="<?php echo URL_IMAGES; ?>sidebar-icons/alumnos.svg" alt="Tareas" class="sidebar-icon">
            </a>
        </li>
        <li class="nav-item mb-3">
            <a href="../Reportes" class="nav-link text-white" data-tooltip="Reportes">
                <img style="width: 24px;" src="<?php echo URL_IMAGES; ?>sidebar-icons/reporte.svg" alt="Lista" class="sidebar-icon">
            </a>
        </li>
        <li class="nav-item mb-3">
            <a href="../Login/logout.php" class="nav-link text-white" data-tooltip="Cerrar Sesión">
                <img src="<?php echo URL_IMAGES; ?>sidebar-icons/logout.png" alt="Cerrar Sesión" class="sidebar-icon" style="width: 24px; height: 24px;">
            </a>
        </li>
    </ul>
</nav>