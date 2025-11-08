<?php
require_once '../../validations/session/admin.php';
require_once '../../Core/Database.php';
require_once '../../Models/Horarios.php';
require_once '../../Models/Periodos.php';
require_once '../../validations/horarios/registrarHorario.php';

$operacion = Horarios::insertHorario($modelHorario);

if ($operacion) {
    echo json_encode(['status' => 'success', 'message' => '¡Horario registrado exitosamente!', 'redirect' => '../Horarios']);
} else {
    echo json_encode(['status' => 'error', 'message' => 'No se pudo registrar el horario. Por favor, intente nuevamente.']);
}

// header("Location: ../Horarios");
