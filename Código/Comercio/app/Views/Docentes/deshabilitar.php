<?php
require_once '../../validations/session/admin.php';
require_once '../../Core/Database.php';
require_once '../../Models/Docentes.php';
require_once '../../Models/Usuarios.php';
require_once '../../validations/docentes/deshabilitarDocente.php';
require_once '../../validations/usuarios/deshabilitarUsuario.php';

$operacion = Docentes::disableDocente($modelDocente);
Usuarios::disableUser($modelUsuario);

if ($operacion) {
    echo json_encode(['status' => 'success', 'message' => '¡Docente deshabilitado exitosamente!', 'redirect' => '../Docentes']);
} else {
    echo json_encode(['status' => 'error', 'message' => 'No se pudo deshabilitar el docente. Por favor, intente nuevamente.']);
}

// header("Location: ../Docentes");