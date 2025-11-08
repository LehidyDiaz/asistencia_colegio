<?php
$errores = array();

if (empty($_POST["id"])) {
    $errores[] = "El id es requerido";
}
$id = $_POST["id"];

if (empty($_POST["produccionTema"])) {
    $errores[] = "La producción de tema es requerida";
}
$produccionTema = $_POST["produccionTema"];

if (!isset($_POST["horasEfectivas"]) || !is_numeric($_POST["horasEfectivas"]) || $_POST["horasEfectivas"] < 0) {
    $errores[] = "Horas efectivas inválidas";
}
$horasEfectivas = $_POST["horasEfectivas"];

if (!isset($_POST["horasNoEfectivas"]) || !is_numeric($_POST["horasNoEfectivas"]) || $_POST["horasNoEfectivas"] < 0) {
    $errores[] = "Horas no efectivas inválidas";
}
$horasNoEfectivas = $_POST["horasNoEfectivas"];

$observaciones = $_POST["observaciones"];

if (!empty($errores)) {
    echo "<div>";
    foreach ($errores as $error) {
        echo "<p>" . $error . "</p>";
    }
    echo "</div>";
    return;
}

$modelAsisT = [
    'id' => $id,
    'produccionTema' => $produccionTema,
    'horasEfectivas' => $horasEfectivas,
    'horasNoEfectivas' => $horasNoEfectivas,
    'observaciones' => $observaciones
];

// $paramsT['id'] = $id;
// // $paramsT['fecha'] = $fecha;
// // $paramsT['dia'] = $dia;
// // $paramsT['horaEntrada'] = $horaEntrada;
// // $paramsT['horaSalida'] = $horaSalida;
// // $paramsT['docente'] = $docente;
// // $paramsT['taller'] = $taller;
// // $paramsT['grado'] = $grado;
// // $paramsT['seccion'] = $seccion;
// // $paramsT['horario'] = $horario;
// $paramsT['produccionTema'] = $produccionTema;
// // $paramsT['numeroAlumnos'] = $numeroAlumnos;
// $paramsT['horasEfectivas'] = $horasEfectivas;
// $paramsT['horasNoEfectivas'] = $horasNoEfectivas;
// // $paramsT['firma'] = $newFileName;
// $paramsT['observaciones'] = $observaciones;
