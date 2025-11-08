<?php
require_once '../../validations/session/docente.php';
require_once '../../Core/Database.php';
require_once '../../Models/AsistenciasTalleres.php';
require_once '../../Models/AsistenciasAlumnos.php';
require_once '../../Models/Periodos.php';
require_once '../../Models/Docentes.php';

require_once '../../validations/asistencias/registrarAsistenciaT.php';

// $id_asistencia_taller = AsistenciasTalleres::insertAsistencia($modelAsisT);

// require_once '../../validations/asistencias/registrarAsistenciasA.php';

// if ($operacion) {
//     echo json_encode(['status' => 'success', 'message' => '¡Asistencia registrada exitosamente!', 'redirect' => '../Asistencias']);
// } else {
//     echo json_encode(['status' => 'error', 'message' => 'No se pudo registrar la asistencia. Por favor, intente nuevamente.']);
// }

// header("Location: ../Asistencias");

try {
    // Validaciones
    if (empty($errores)) {
        $id_asistencia_taller = AsistenciasTalleres::insertAsistencia($modelAsisT);
        
        require_once '../../validations/asistencias/registrarAsistenciasA.php';
        
        if ($operacion) { 
            echo json_encode([
                'status' => 'success', 
                'message' => '¡Asistencia registrada exitosamente!', 
                'redirect' => '../Asistencias'
            ]); 
        } else { 
            throw new Exception('No se pudo registrar la asistencia');
        }
    } else {
        // Manejar errores de validación
        throw new Exception(implode(', ', $errores));
    }
} catch (Exception $e) {
    // Registro de errores
    error_log($e->getMessage());
    
    // Respuesta de error detallada
    http_response_code(400);
    echo json_encode([
        'status' => 'error', 
        'message' => $e->getMessage(),
        'errors' => $errores ?? []
    ]);
    exit;
}