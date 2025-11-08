
<?php

$id_trabajador = $_POST["id"];

if (!empty($errores)) {
    echo "<div>";
    foreach ($errores as $error) {
        echo "<p>" . $error . "</p>";
    }
    echo "</div>";
    return;
}

$modelUsuario = [
    'id_trabajador' => $id_trabajador
];