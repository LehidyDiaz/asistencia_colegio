<?php
require_once '../../validations/session/admin.php';
require_once '../../Core/Database.php';
require_once '../../Models/Alumnos.php';
require_once '../../validations/alumnos/modificarAlumno.php';

$operacion = Alumnos::modifyAlumno($modelAlumno);

if ($operacion) {
    echo json_encode(['status' => 'success', 'message' => '¡Alumno modificado exitosamente!', 'redirect' => '../Alumnos']);
} else {
    echo json_encode(['status' => 'error', 'message' => 'No se pudo modificar al alumno. Por favor, intente nuevamente.']);
}

// header("Location: ../Alumnos");