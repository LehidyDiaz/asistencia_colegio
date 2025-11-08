<?php
$errores = array();

if (empty($_POST["id"])) {
    $errores[] = "El id es requerido";
}
$id = $_POST["id"];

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
    'id' => $id,
    'horaEntrada' => $horaEntrada,
    'horaSalida' => $horaSalida,
    'taller' => $taller
];

// $params['id'] = $id;
// $params['horaEntrada'] = $horaEntrada;
// $params['horaSalida'] = $horaSalida;
