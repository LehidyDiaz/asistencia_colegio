<?php
require_once '../../validations/session/admin.php';
require_once '../../Core/Database.php';
require_once '../../Models/Alumnos.php';
require_once '../../validations/alumnos/eliminarAlumno.php';

// Alumnos::deleteAlumno($modelAlumno);

header("Location: ../Alumnos");