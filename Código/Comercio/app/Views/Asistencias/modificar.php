<?php
require_once '../../validations/session/docente.php';
require_once '../../Core/Database.php';
require_once '../../Models/AsistenciasTalleres.php';
require_once '../../Models/AsistenciasAlumnos.php';

require_once '../../validations/asistencias/modificarAsistenciasA.php';
require_once '../../validations/asistencias/modificarAsistenciaT.php';

$operacion = AsistenciasTalleres::modifyAsistencia($modelAsisT);

if ($operacion) {
    echo json_encode(['status' => 'success', 'message' => '¡Asistencia modificada exitosamente!', 'redirect' => '../Asistencias']);
} else {
    echo json_encode(['status' => 'error', 'message' => 'No se pudo modificar la asistencia. Por favor, intente nuevamente.']);
}

// header("Location: ../Asistencias");