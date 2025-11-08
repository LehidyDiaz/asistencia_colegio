<?php

foreach($_POST as $key => $value) {
    if (is_numeric($key) && (strlen($key) == 8 || strlen($key) == 14)) {
        $id_alumno_key = $key;

        $id_alumno = $_POST[$id_alumno_key];

        $modelAsisA = array(
            'id' => $value
        );

        AsistenciasAlumnos::deleteAsistencias($modelAsisA);
    }
}