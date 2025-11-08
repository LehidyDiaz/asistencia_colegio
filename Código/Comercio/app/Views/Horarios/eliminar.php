<?php
require_once '../../validations/session/admin.php';
require_once '../../Core/Database.php';
require_once '../../Models/Horarios.php';
require_once '../../validations/horarios/eliminarHorario.php';

$operacion = Horarios::deleteHorario($modelHorario);

if ($operacion) {
    echo json_encode(['status' => 'success', 'message' => '¡Horario eliminado exitosamente!', 'redirect' => '../Horarios']);
} else {
    echo json_encode(['status' => 'error', 'message' => 'No se pudo eliminar el horario. Por favor, intente nuevamente.']);
}

// header("Location: ../Horarios");


