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
$options->set('defaultPaperSize', 'A4'); 
$options->set('orientation', 'landscape');

$conn = Database::getInstance();
$conn->query("SET lc_time_names = 'es_ES'");


$query = "
    SELECT 
        CONCAT(t.nombres, ' ', t.apellido_paterno, ' ', t.apellido_materno) AS nombre_completo,
        DATE_FORMAT(at.fecha, '%d/%m/%Y') AS fecha,
        at.dia,
        DATE_FORMAT(at.hora_entrada, '%H:%i') AS hora_entrada,
        DATE_FORMAT(at.hora_salida, '%H:%i') AS hora_salida,
        ta.nombre AS taller,
        CONCAT(g.nombre, ' ', s.nombre) AS aula,
        g.nombre AS grado,
        s.nombre AS seccion,
        at.produccion_tema,
        
        at.horas_efectivas,
        at.horas_no_efectivas,
        at.observaciones
    FROM asistencias_talleres at
    JOIN trabajadores t ON at.id_trabajador = t.id
    JOIN horarios h ON at.id_horario = h.id
    JOIN talleres ta ON h.id_taller = ta.id
    JOIN grados g ON at.id_grado = g.id
    JOIN secciones s ON at.id_seccion = s.id
    ORDER BY at.fecha DESC
";

$result = $conn->query($query);
$logo_base64 = base64_encode(file_get_contents('../logo-comercio.jpg'));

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
    
    <div class="title">
        INFORME DE REPORTES DEL LABORATORIO
    </div>

    <table>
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
        <td>'.$row['nombre_completo'].'</td>
        <td>'.$row['fecha'].'</td>
        <td>'.$row['dia'].'</td>
        <td>'.$row['hora_entrada'].'</td>
        <td>'.$row['hora_salida'].'</td>
        <td>'.$row['taller'].'</td>
        <td>'.$row['aula'].'</td>
        <td>'.$row['produccion_tema'].'</td>
        
        
    </tr>';
}

$html .= '</tbody></table></body></html>';

// Generar PDF
$dompdf = new Dompdf($options);
$dompdf->loadHtml($html);
$dompdf->setPaper('A4', 'landscape');
$dompdf->render();
$dompdf->stream("reporte_laboratorio_todos.pdf", array("Attachment" => false));