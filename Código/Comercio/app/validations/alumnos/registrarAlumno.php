<?php

$errores = array();

if (empty($_POST["dni"]) || !is_numeric($_POST["dni"])) {
    $errores[] = "El dni es inválido";
}
$dni = $_POST["dni"];

if (empty($_POST["nombres"])) {
    $errores[] = "El nombres es requerido";
}
$nombres = $_POST["nombres"];

if (empty($_POST["apellidoPaterno"])) {
    $errores[] = "El apellido paterno es requerido";
}
$apellidoPaterno = $_POST["apellidoPaterno"];

if (empty($_POST["apellidoMaterno"])) {
    $errores[] = "El apellido materno es requerido";
}
$apellidoMaterno = $_POST["apellidoMaterno"];

if (empty($_POST["sexo"])) {
    $errores[] = "El sexo es requerido";
}
$sexo = $_POST["sexo"];

if (empty($_POST["fechaNacimiento"])) {
    $errores[] = "La fecha de nacimiento es requerida";
}
$fechaNacimiento = $_POST["fechaNacimiento"];

if (empty($_POST["tieneDiscapacidad"])) {
    $errores[] = "Tiene discapacidad es requerido";
}
$tieneDiscapacidad = $_POST["tieneDiscapacidad"];

if (empty($_POST["tipoSeguro"]) || !is_numeric($_POST["tipoSeguro"])) {
    $errores[] = "El id de tipo seguro es inválido";
}
$tipoSeguro = $_POST["tipoSeguro"];

if (empty($_POST["grado"]) || !is_numeric($_POST["grado"])) {
    $errores[] = "El id del grado es inválido";
}
$grado = $_POST["grado"];

if (empty($_POST["seccion"]) || !is_numeric($_POST["seccion"])) {
    $errores[] = "El id de la seccion es inválido";
}
$seccion = $_POST["seccion"];

if (!empty($errores)) {
    echo json_encode(['status' => 'error', 'message' => 'El formulario enviado tiene errores, por favor, intente nuevamente.']);
    echo "<div>";
    foreach ($errores as $error) {
        echo "<p>" . $error . "</p>";
    }
    echo "</div>";
    return;
}

$modelAlumno = [
    'dni' => $dni,
    'nombres' => $nombres,
    'apellidoPaterno' => $apellidoPaterno,
    'apellidoMaterno' => $apellidoMaterno,
    'sexo' => $sexo,
    'fechaNacimiento' => $fechaNacimiento,
    'tieneDiscapacidad' => $tieneDiscapacidad,
    'tipoSeguro' => $tipoSeguro,
    'grado' => $grado,
    'seccion' => $seccion,
];