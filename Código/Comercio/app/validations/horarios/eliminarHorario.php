<?php
if (empty($_POST["id"])) {
    $errores[] = "El id es requerido";
}
$id = $_POST["id"];

if (!empty($errores)) {
    echo "<div>";
    foreach ($errores as $error) {
        echo "<p>" . $error . "</p>";
    }
    echo "</div>";
    return;
}
        
$modelHorario = [
    'id' => $id,
];

// $params['id'] = $id;
