<?php
require_once '../../validations/session/reporte.php';
require_once '../../Core/Database.php';
require_once '../../Models/Trabajadores.php';
require_once '../../Models/Grados.php';
require_once '../../Models/Secciones.php';
require_once '../../Models/AsistenciasTalleres.php';
require_once '../../Models/Horarios.php';
require_once '../../Models/Talleres.php';
require_once '../../Models/Talleres.php';
require_once '../../Models/AsistenciasAlumnos.php';

if ($_SESSION['id_rol'] == 1) {
    $ViewData = [
        'title' => 'Comercio',
        'links' => [
            '<link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.10.5/font/bootstrap-icons.css">',
            '<link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet" integrity="sha384-QWTKZyjpPEjISv5WaRU9OFeRpok6YctnYmDr5pNlyT2bRjXh0JMhjY6hW+ALEwIH" crossorigin="anonymous">',
            '<link rel="stylesheet" href="../../../public/css/general.css">',
            '<link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.0.0-beta3/css/all.min.css">',
            '<link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/remixicon/4.2.0/remixicon.min.css">',
            '<script src="https://code.jquery.com/jquery-3.6.0.min.js"></script>',
            '<script src="https://cdn.jsdelivr.net/npm/chart.js"></script>'
        ],
    ];
    include '../_shared/head.php';
    include '_partial/administrador.php';
}

if ($_SESSION['id_rol'] == 2) {
    $ViewData = [
        'title' => 'Comercio',
        'links' => [
            '<link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.10.5/font/bootstrap-icons.css">',
            '<link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet" integrity="sha384-QWTKZyjpPEjISv5WaRU9OFeRpok6YctnYmDr5pNlyT2bRjXh0JMhjY6hW+ALEwIH" crossorigin="anonymous">',
            '<link rel="stylesheet" href="../../../public/css/general.css">',
            '<link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.0.0-beta3/css/all.min.css">',
            '<link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/remixicon/4.2.0/remixicon.min.css">',
            '<script src="https://code.jquery.com/jquery-3.6.0.min.js"></script>',
            '<script src="https://cdn.jsdelivr.net/npm/chart.js"></script>'
        ],
    ];
    include '../_shared/head.php';
    include '_partial/docente.php';
}
?>
