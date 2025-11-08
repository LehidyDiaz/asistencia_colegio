<?php
require_once '../../validations/session/docente.php';
require_once '../../Core/Database.php';
require_once '../../Models/AsistenciasTalleres.php';
require_once '../../Models/AsistenciasAlumnos.php';

require_once '../../validations/asistencias/eliminarAsistenciasA.php';
require_once '../../validations/asistencias/eliminarAsistenciaT.php';

$operacion = AsistenciasTalleres::deleteAsistencia($modelAsisT);

if ($operacion) {
    echo json_encode(['status' => 'success', 'message' => '¡Asistencia eliminada exitosamente!', 'redirect' => '../Asistencias']);
} else {
    echo json_encode(['status' => 'error', 'message' => 'No se pudo eliminar la asistencia. Por favor, intente nuevamente.']);
}

// header("Location: ../Asistencias");