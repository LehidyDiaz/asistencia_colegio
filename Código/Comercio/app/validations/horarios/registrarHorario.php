<?php
$errores = array();

if (empty($_POST["grado"])) {
    $errores[] = "El grado es requerido";
}
$grado = $_POST["grado"];

if (empty($_POST["seccion"])) {
    $errores[] = "La sección es requerida";
}
$seccion = $_POST["seccion"];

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

if (empty($_POST["taller"])) {
    $errores[] = "El taller es requerido";
}
$taller = $_POST["taller"];

if (empty($_POST["periodo"])) {
    $errores[] = "El periodo es requerido";
} elseif ($_POST["periodo"] != date('Y')) {
    $errores[] = "El periodo no coincide con el año actual";
}
$periodo = $_POST["periodo"];

$idPeriodo = Periodos::getIdByYear($periodo);
if (Horarios::isInDatabase(['grado' => $grado, 'seccion' => $seccion, 'periodo' => $idPeriodo])) {
    $errores[] = "El horario ya existe";
    echo json_encode(['status' => 'error', 'message' => 'El horario para el grado, sección y periodo indicado ya existe.']);
};

if (!empty($errores)) {
    echo json_encode(['status' => 'error', 'message' => 'El formulario enviado tiene errores, por favor, intente nuevamente.']);
    echo "<div>";
    foreach ($errores as $error) {
        echo "<p>" . $error . "</p>";
    }
    echo "</div>";
    return;
}

$modelHorario = [
    'grado' => $grado,
    'seccion' => $seccion,
    'horaEntrada' => $horaEntrada,
    'horaSalida' => $horaSalida,
    'periodo' => $idPeriodo,
    'taller' => $taller
];

// $params['grado'] = $grado;
// $params['seccion'] = $seccion;
// $params['horaEntrada'] = $horaEntrada;
// $params['horaSalida'] = $horaSalida;
