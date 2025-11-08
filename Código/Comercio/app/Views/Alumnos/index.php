<?php
require_once '../../validations/session/admin.php';
require_once '../../Core/Database.php';
require_once '../../Models/Trabajadores.php';
require_once '../../Models/Docentes.php';
require_once '../../Models/Alumnos.php';
require_once '../../Models/Grados.php';
require_once '../../Models/Secciones.php';
require_once '../../Models/Seguros.php';

$ViewData = [
    'title' => 'Comercio - Alumnos',
    'links' => [
        '<link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet" integrity="sha384-QWTKZyjpPEjISv5WaRU9OFeRpok6YctnYmDr5pNlyT2bRjXh0JMhjY6hW+ALEwIH" crossorigin="anonymous">',
        '<link rel="stylesheet" href="../../../public/css/general.css">',
        '<link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.10.5/font/bootstrap-icons.css">',
        '<link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.0.0-beta3/css/all.min.css">',
        '<link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/remixicon/4.2.0/remixicon.min.css">',
        '<script src="https://cdn.jsdelivr.net/npm/sweetalert2@11"></script>',
        '<script src="https://code.jquery.com/jquery-3.6.0.min.js"></script>',
        '<script src="https://cdn.jsdelivr.net/npm/chart.js"></script>',
        '<link rel="stylesheet" href="https://cdn.datatables.net/2.1.8/css/dataTables.dataTables.css"/>',
        '<link rel="stylesheet" href="https://cdn.datatables.net/2.1.8/css/dataTables.bootstrap5.css"/>',
    ],
];

$usuario = $_SESSION['usuario'];

$dataUser = Trabajadores::getByUser($usuario);

$nombres = $dataUser['nombres'];
$apellidoPaterno = $dataUser['apellidoPaterno'];
$apellidoMaterno = $dataUser['apellidoMaterno'];

$grados = Grados::getAll();
$secciones = Secciones::getAll();
$seguros = Seguros::getAll();

include '../../Views/_shared/head.php';

if (empty($_SESSION['alumnosDeshabilitados'])) {
    $_SESSION['alumnosDeshabilitados'] = 0;
}

if ($_SERVER['REQUEST_METHOD'] == 'POST') {
    $_SESSION['alumnosDeshabilitados'] = intval($_POST['alumnosDeshabilitados']);
}

if ($_SESSION['alumnosDeshabilitados'] == 0) {
    $alumnos = Alumnos::getAllEnabled();
    if ($_SERVER['REQUEST_METHOD'] == 'GET') {
        $grado = $_GET['grado'] ?? 'all';
        $seccion = $_GET['seccion'] ?? 'all';
    
        if ($grado != 'all' && $seccion != 'all') {
            $alumnos = Alumnos::getByGradoSeccionEnabled($grado, $seccion);
        }
    }
    include '_partial/habilitados.php';
} else {
    $alumnos = Alumnos::getAllDisabled();
    if ($_SERVER['REQUEST_METHOD'] == 'GET') {
        $grado = $_GET['grado'] ?? 'all';
        $seccion = $_GET['seccion'] ?? 'all';
    
        if ($grado != 'all' && $seccion != 'all') {
            $alumnos = Alumnos::getByGradoSeccionDisabled($grado, $seccion);
        }
    }
    include '_partial/deshabilitados.php';
}



?>
</html>