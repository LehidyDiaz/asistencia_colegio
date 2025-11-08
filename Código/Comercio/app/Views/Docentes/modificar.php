<?php
require_once '../../validations/session/admin.php';
require_once '../../Core/Database.php';
require_once '../../Models/Docentes.php';

require_once '../../validations/docentes/modificarDocente.php';

$operacion = Docentes::modifyDocente($modelDocente);

if ($operacion) {
    echo json_encode(['status' => 'success', 'message' => '¡Docente modificado exitosamente!', 'redirect' => '../Docentes']);
} else {
    echo json_encode(['status' => 'error', 'message' => 'No se pudo modificar el docente. Por favor, intente nuevamente.']);
}

// header("Location: ../Docentes");