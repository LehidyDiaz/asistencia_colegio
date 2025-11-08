<?php
require_once '../../validations/session/admin.php';
require_once '../../Core/Database.php';
require_once '../../Models/Docentes.php';
require_once '../../Models/Usuarios.php';
require_once '../../validations/docentes/habilitarDocente.php';
require_once '../../validations/usuarios/habilitarUsuario.php';

$operacion = Docentes::enableDocente($modelDocente);
Usuarios::enableUser($modelUsuario);

if ($operacion) {
    echo json_encode(['status' => 'success', 'message' => '¡Docente habilitado exitosamente!', 'redirect' => '../Docentes']);
} else {
    echo json_encode(['status' => 'error', 'message' => 'No se pudo habilitar el docente. Por favor, intente nuevamente.']);
}

// header("Location: ../Docentes");