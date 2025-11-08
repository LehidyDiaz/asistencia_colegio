<?php
require_once '../../validations/session/admin.php';
require_once '../../Core/Database.php';
require_once '../../Models/Alumnos.php';
require_once '../../Models/Periodos.php';
require_once '../../validations/alumnos/registrarAlumno.php';

$operacion = Alumnos::insertAlumno($modelAlumno);

if ($operacion) {
    echo json_encode(['status' => 'success', 'message' => '¡Alumno registrado exitosamente!', 'redirect' => '../Alumnos']);
} else {
    echo json_encode(['status' => 'error', 'message' => 'No se pudo registrar al alumno. Por favor, intente nuevamente.']);
}

// header("Location: ../Alumnos");