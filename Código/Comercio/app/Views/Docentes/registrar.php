<?php
require_once '../../validations/session/admin.php';
require_once '../../Core/Database.php';
require_once '../../Models/Docentes.php';
require_once '../../Models/Usuarios.php';

require_once '../../validations/docentes/registrarDocente.php';
// Usuarios::setCurrentUserId($_SESSION['id_usuario']);
$id_trabajador = Docentes::insertDocente($modelDocente);

require_once '../../validations/usuarios/registrarUsuario.php';

Usuarios::insertUser($modelUsuario);

if ($id_trabajador) {
    echo json_encode(['status' => 'success', 'message' => '¡Docente registrado exitosamente!', 'redirect' => '../Docentes']);
} else {
    echo json_encode(['status' => 'error', 'message' => 'No se pudo registrar el docente. Por favor, intente nuevamente.']);
}

// header("Location: ../Docentes");