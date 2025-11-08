<?php
require_once '../../validations/session/admin.php';
require_once '../../Core/Database.php';
require_once '../../Models/Alumnos.php';
require_once '../../validations/alumnos/deshabilitarAlumno.php';

$operacion = Alumnos::disableAlumno($modelAlumno);

if ($operacion) {
    echo json_encode(['status' => 'success', 'message' => '¡Alumno deshabilitado exitosamente!', 'redirect' => '../Alumnos']);
} else {
    echo json_encode(['status' => 'error', 'message' => 'No se pudo deshabilitar al alumno. Por favor, intente nuevamente.']);
}

// header("Location: ../Alumnos");