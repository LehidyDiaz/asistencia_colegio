<?php
require_once '../../validations/session/admin.php';
require_once '../../Core/Database.php';
require_once '../../Models/Trabajadores.php';
require_once '../../Models/Docentes.php';

$ViewData = [
    'title' => 'Comercio - Docentes',
    'links' => [
        '<link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet" integrity="sha384-QWTKZyjpPEjISv5WaRU9OFeRpok6YctnYmDr5pNlyT2bRjXh0JMhjY6hW+ALEwIH" crossorigin="anonymous">',
        '<link rel="stylesheet" href="../../../public/css/general.css">',
        '<link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.10.5/font/bootstrap-icons.css">',
        '<link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.0.0-beta3/css/all.min.css">',
        '<link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/remixicon/4.2.0/remixicon.min.css">',
        '<script src="https://cdn.jsdelivr.net/npm/sweetalert2@11"></script>',
        '<script src="https://code.jquery.com/jquery-3.6.0.min.js"></script>',
        '<script src="https://cdn.jsdelivr.net/npm/chart.js"></script>'
    ],
];

$usuario = $_SESSION['usuario'];

$dataUser = Trabajadores::getByUser($usuario);

$nombres = $dataUser['nombres'];
$apellidoPaterno = $dataUser['apellidoPaterno'];
$apellidoMaterno = $dataUser['apellidoMaterno'];

include '../../Views/_shared/head.php';

// var_dump($_SESSION);

if (empty($_SESSION['docentesDeshabilitados'])) {
    $_SESSION['docentesDeshabilitados'] = 0;
}

if ($_SERVER['REQUEST_METHOD'] == 'POST') {
    $_SESSION['docentesDeshabilitados'] = intval($_POST['deshabilitados']);
}

if ($_SESSION['docentesDeshabilitados'] == 0) {
    $docentes = Docentes::getAllEnabled();
    include '_partial/habilitados.php';
} else {
    $docentes = Docentes::getAllDisabled();
    include '_partial/deshabilitados.php';
}
?>

</html>