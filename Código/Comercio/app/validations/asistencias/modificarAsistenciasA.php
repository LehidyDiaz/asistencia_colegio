<?php

foreach($_POST as $key => $value) {
    if (is_numeric($key) && (strlen($key) == 8 || strlen($key) == 14)) {
        $id_alumno_key = $key;

        $id_alumno = $_POST[$id_alumno_key];

        if (isset($_POST['presente_'.$key])) {
            $estado = $_POST['estado_presente_'.$key];
        } else {
            $estado = 1;
        }

        $modelAsisA = array(
            'estado' => $estado,
            'id' => $value
        );

        AsistenciasAlumnos::modifyAsistencias($modelAsisA);
    }
}