<?php

session_start();
// Configuración de errores para debugging
error_reporting(E_ALL);
ini_set('display_errors', 1);
require '../../../../Core/Database.php';
require '../../reportePDF/dompdf/vendor/autoload.php';

use Dompdf\Dompdf;
use Dompdf\Options;

$options = new Options();
$options->set('isHtml5ParserEnabled', true);
$options->set('isPhpEnabled', true);
$options->set('defaultPaperSize', 'letter');
$options->set('defaultPaperOrientation', 'landscape');
$options->set('defaultMediaType', 'print');

$conn = Database::getInstance();
$conn->query("SET lc_time_names = 'es_ES'");

$fechaDesde = isset($_POST['fechaDesde']) ? $_POST['fechaDesde'] : '';
$fechaHasta = isset($_POST['fechaHasta']) ? $_POST['fechaHasta'] : '';
$periodo = isset($_POST['periodo']) ? $_POST['periodo'] : '';

// Validación de los filtros
if ($_SERVER['REQUEST_METHOD'] !== 'POST') {
    echo "<script>alert('Método de acceso inválido.'); window.history.back();</script>";
    exit;
}

// Validación de fechas y periodo
$tieneRangoFechas = (!empty($fechaDesde) && !empty($fechaHasta));
$tienePeriodo = !empty($periodo);

if (!$tieneRangoFechas && !$tienePeriodo) {
    echo "<script>alert('Por favor, selecciona un rango de fechas completo o un periodo para generar el reporte.'); window.history.back();</script>";
    exit;
}

if (($fechaDesde xor $fechaHasta) && !$tienePeriodo) {
    echo "<script>alert('Si seleccionas una fecha, debes seleccionar ambas fechas (desde y hasta).'); window.history.back();</script>";
    exit;
}

// Construcción de la consulta base
$query = "SELECT 
    CONCAT(trabajadores.nombres, ' ', trabajadores.apellido_paterno, ' ', trabajadores.apellido_materno) AS nombre_completo,
    DATE_FORMAT(asistencias_talleres.fecha, '%d/%m/%Y') AS fecha,
    asistencias_talleres.dia,
    DATE_FORMAT(horarios.hora_entrada, '%H:%i') AS hora_entrada,
    DATE_FORMAT(horarios.hora_salida, '%H:%i') AS hora_salida,
    CONCAT(grados.nombre, ' ', secciones.nombre) AS aula,
    talleres.nombre AS taller,
    grados.nombre AS grado,
    secciones.nombre AS seccion,
    asistencias_talleres.produccion_tema,
    asistencias_talleres.observaciones
FROM asistencias_talleres
JOIN trabajadores ON asistencias_talleres.id_trabajador = trabajadores.id
JOIN horarios ON asistencias_talleres.id_horario = horarios.id
JOIN talleres ON horarios.id_taller = talleres.id
JOIN grados ON asistencias_talleres.id_grado = grados.id
JOIN secciones ON asistencias_talleres.id_seccion = secciones.id
WHERE 1=1";

// Agregar filtros según corresponda
if ($tieneRangoFechas) {
    $fechaDesde = date('Y-m-d', strtotime($fechaDesde));
    $fechaHasta = date('Y-m-d', strtotime($fechaHasta));
    $query .= " AND asistencias_talleres.fecha BETWEEN '$fechaDesde' AND '$fechaHasta'";
}

if ($tienePeriodo) {
    $query .= " AND EXISTS (
        SELECT 1
        FROM periodos 
        WHERE periodos.nombre = '" . $conn->real_escape_string($periodo) . "' 
        AND asistencias_talleres.id_periodo = periodos.id
    )";
}

$query .= " ORDER BY asistencias_talleres.fecha ASC";

$result = $conn->query($query);

if (!$result) {
    echo "<script>alert('Error al generar el reporte: " . $conn->error . "'); window.history.back();</script>";
    exit;
}

// Ruta del logo
$logo_path = '../logo-comercio.jpg';
if (!file_exists($logo_path)) {
    echo "<script>alert('No se encontró el logo del reporte.'); window.history.back();</script>";
    exit;
}

$logo_base64 = base64_encode(file_get_contents($logo_path));

// Generación del HTML
$html = '<!DOCTYPE html>
<html>
<head>
    <meta charset="UTF-8">
    <style>
        @page {
            size: letter landscape;
            margin: 20mm 10mm;
        }
        body {
            font-family: Arial, sans-serif;
            margin-top: -50px;
        }
        .header {
            width: 100%;
            text-align: center;
            margin-bottom: 20px;
        }
        .logo {
            width: 340px;
            
        }
        .title {
            background-color: #900909;
            color: white;
            text-align: center;
            padding: 10px;
            margin: -10px 0 10px 0;
            font-size: 16px;
            font-weight: bold;
            
        }
        table {
            width: 100%;
            border-collapse: collapse;
            font-size: 14.3px;
        }
        th {
            background-color: #d4b684;
            color: black;
            padding: 6px;
            text-align: left;
            border: 1px solid #997a4d;
        }
        td {
            padding: 4px;
            border: 1px solid #ddd;
        }
        tr:nth-child(even) {
            background-color: #f9f3e9;
        }
    </style>
</head>
<body>
    <div class="logo">
        <img src="data:image/jpeg;base64,'.$logo_base64.'" class="logo">
    </div>
    <div class="title">INFORME DE DOCENTES</div>';

// Tabla de datos
$html .= '<table>
    <thead>
        <tr>
            <th>Docente</th>
            <th>Fecha</th>
            <th>Día</th>
            <th>Hora Entrada</th>
            <th>Hora Salida</th>
            <th>Taller</th>
            <th>Aula</th>
            <th>Tema</th>
            
        </tr>
    </thead>
    <tbody>';

while ($row = $result->fetch_assoc()) {
    $html .= '<tr>
        <td>'.htmlspecialchars($row['nombre_completo']).'</td>
        <td>'.htmlspecialchars($row['fecha']).'</td>
        <td>'.htmlspecialchars($row['dia']).'</td>
        <td>'.htmlspecialchars($row['hora_entrada']).'</td>
        <td>'.htmlspecialchars($row['hora_salida']).'</td>
        <td>'.htmlspecialchars($row['taller']).'</td>
        <td>'.htmlspecialchars($row['aula']).'</td>
        <td>'.htmlspecialchars($row['produccion_tema']).'</td>
        
    </tr>';
}

$html .= '</tbody></table></body></html>';

// Generación del PDF
$dompdf = new Dompdf($options);
$dompdf->loadHtml($html);
$dompdf->setPaper('letter', 'landscape');
$dompdf->render();

$dompdf->stream("reporte_laboratorio.pdf", array("Attachment" => false));