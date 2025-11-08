<?php
$errores = array();

if (empty($_POST["nombres"])) {
    $errores[] = "El nombre es requerido";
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

if (empty($_POST["dni"])) {
    $errores[] = "El DNI es requerido";
}
$dni = $_POST["dni"];

if (empty($_POST["telefono"])) {
    $errores[] = "El teléfono es requerido";
}
$telefono = $_POST["telefono"];

if (empty($_POST["email"])) {
    $errores[] = "El email es requerido";
}
$email = $_POST["email"];

if (empty($_POST["genero"])) {
    $errores[] = "El género es requerido";
}
$genero = $_POST["genero"];

if (empty($_POST["direccion"])) {
    $errores[] = "La dirección es requerida";
}
$direccion = $_POST["direccion"];

if (empty($_POST["estado"])) {
    $errores[] = "El estado es requerido";
}
$estado = $_POST["estado"];

if (Docentes::isDniInDatabase($dni)) {
    $errores[] = "El DNI ya existe en la base de datos";
};

if (!empty($errores)) {
    echo "<div>";
    foreach ($errores as $error) {
        echo "<p>" . $error . "</p>";
    }
    echo "</div>";
    return;
}

$modelDocente = [
    'id_rol' => 2,
    'nombres' => $nombres,
    'apellidoPaterno' => $apellidoPaterno,
    'apellidoMaterno' => $apellidoMaterno,
    'dni' => $dni,
    'telefono' => $telefono,
    'email' => $email,
    'genero' => $genero,
    'direccion' => $direccion,
    'estado' => $estado
];

