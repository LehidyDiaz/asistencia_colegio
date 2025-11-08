<?php
$errores = array();

if (empty($_POST["fecha"])) {
    $errores[] = "La fecha es requerida";
}
$fecha = $_POST["fecha"];

if (empty($_POST["dia"])) {
    $errores[] = "El día es requerido";
}
$dia = $_POST["dia"];

if (empty($_POST["horaEntrada"])) {
    $errores[] = "La hora de entrada es requerida";
}
$horaEntrada = $_POST["horaEntrada"];

if (empty($_POST["horaSalida"])) {
    $errores[] = "La hora de salida es requerida";
} elseif ($_POST["horaSalida"] <= $_POST["horaEntrada"]) {
    $errores[] = "La hora de salida debe ser posterior a la hora de entrada";
}
$horaSalida = $_POST["horaSalida"];

if (empty($_POST["horario"]) || !is_numeric($_POST["horario"])) {
    $errores[] = "Horario inválido";
}
$horario = $_POST["horario"];

if (empty($_POST["docente"])) {
    $errores[] = "Docente inválido";
}
$docente = $_POST["docente"];

$docente = Docentes::getByFullName($docente);

if (empty($_POST["grado"]) || !is_numeric($_POST["grado"])) {
    $errores[] = "Grado inválido";
}
$grado = $_POST["grado"];

if (empty($_POST["seccion"]) || !is_numeric($_POST["seccion"])) {
    $errores[] = "Sección inválida";
}
$seccion = $_POST["seccion"];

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

if (empty($_POST["periodo"])) {
    $errores[] = "El periodo es requerido";
} elseif ($_POST["periodo"] != date('Y')) {
    $errores[] = "El periodo no coincide con el año actual";
}
$periodo = $_POST["periodo"];

$idPeriodo = Periodos::getIdByYear($periodo);

if (!empty($errores)) {
    echo "<div>";
    foreach ($errores as $error) {
        echo "<p>" . $error . "</p>";
    }
    echo "</div>";
    return;
}

$modelAsisT = [
    'fecha' => $fecha,
    'dia' => $dia,
    'docente' => $docente,
    'grado' => $grado,
    'seccion' => $seccion,
    'horario' => $horario,
    'produccionTema' => $produccionTema,
    'horaEntrada' => $horaEntrada,
    'horaSalida' => $horaSalida,
    'horasEfectivas' => $horasEfectivas,
    'horasNoEfectivas' => $horasNoEfectivas,
    'observaciones' => $observaciones,
    'periodo' => $idPeriodo
];

// $paramsT['fecha'] = $fecha;
// $paramsT['dia'] = $dia;
// // $paramsT['horaEntrada'] = $horaEntrada;
// // $paramsT['horaSalida'] = $horaSalida;
// $paramsT['docente'] = $docente;
// $paramsT['taller'] = $taller;
// $paramsT['grado'] = $grado;
// $paramsT['seccion'] = $seccion;
// $paramsT['horario'] = $horario;
// $paramsT['produccionTema'] = $produccionTema;
// // $paramsT['numeroAlumnos'] = $numeroAlumnos;
// $paramsT['horasEfectivas'] = $horasEfectivas;
// $paramsT['horasNoEfectivas'] = $horasNoEfectivas;
// // $paramsT['firma'] = $newFileName;
// $paramsT['observaciones'] = $observaciones;

?>