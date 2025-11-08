<?php

foreach($_POST as $key => $value) {
    if (is_numeric($key) && (strlen($key) == 8 || strlen($key) == 14)) {
        // echo 'Key: ' . $key . '<br>';
        // echo 'Value: ' . $value . '<br>';
        $id_alumno_key = $key;

        $id_alumno = $_POST[$id_alumno_key];

        // $_POST['estado_presente_'.$key]

        if (isset($_POST['presente_'.$key])) {
            $estado = $_POST['estado_presente_'.$key];
        } else {
            $estado = 1;
        }

        $modelAsisA = array(
            'id_asistencia_taller' => $id_asistencia_taller,
            'id_alumno' => $id_alumno,
            'estado' => $estado
        );

        if (AsistenciasAlumnos::insertAsistencias($modelAsisA)) {
            // echo "Registro exitoso";
        } else {
            $errores[] = "Error al registrar al alumno con id: " . $id_alumno;
        }
    }
}

if (count($errores) > 0) {
    $operacion = false;
} else {
    $operacion = true;
}