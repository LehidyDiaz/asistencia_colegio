<?php
require_once '../../validations/session/admin.php';
require_once '../../Core/Database.php';
require_once '../../Models/Horarios.php';
require_once '../../Models/Periodos.php';
require_once '../../validations/horarios/modificarHorario.php';

$operacion = Horarios::modifyHorario($modelHorario);

if ($operacion) {
    echo json_encode(['status' => 'success', 'message' => '¡Horario modificado exitosamente!', 'redirect' => '../Horarios']);
} else {
    echo json_encode(['status' => 'error', 'message' => 'No se pudo modificar el horario. Por favor, intente nuevamente.']);
}

// header("Location: ../Horarios");
