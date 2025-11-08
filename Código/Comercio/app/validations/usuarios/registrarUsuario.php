<?php

$firstLetterAP = strtoupper(substr($apellidoPaterno, 0, 1));
$firstLetterAM = strtoupper(substr($apellidoMaterno, 0, 1));
$contrasena = password_hash($firstLetterAP .  $dni . $firstLetterAM, PASSWORD_BCRYPT);

$modelUsuario = [
    'usuario' => $dni,
    'contrasena' => $contrasena,
    'id_trabajador' => $id_trabajador
];
