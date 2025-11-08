<?php

session_start();
// Configuración de errores para debugging
error_reporting(E_ALL);
ini_set('display_errors', 1);
require '../../../../Core/Database.php';
require '../../reportePDF/dompdf/vendor/autoload.php';

use Dompdf\Dompdf;
use Dompdf\Options;

if (!isset($_POST['id_trabajador'])) {
    die('ID del trabajador no proporcionado');
}

$id_trabajador = (int)$_POST['id_trabajador'];

$options = new Options();
$options->set('isHtml5ParserEnabled', true);
$options->set('isPhpEnabled', true);
$options->set('defaultPaperSize', 'A4'); 
$options->set('orientation', 'landscape');

$conn = Database::getInstance();
$conn->query("SET lc_time_names = 'es_ES'");

$stmt = $conn->prepare("
    SELECT 
        CONCAT(trabajadores.nombres, ' ', trabajadores.apellido_paterno, ' ', trabajadores.apellido_materno) AS nombre_completo,
        DATE_FORMAT(asistencias_talleres.fecha, '%d/%m/%Y') AS fecha,
        asistencias_talleres.dia,
        DATE_FORMAT(asistencias_talleres.hora_entrada, '%H:%i') AS hora_entrada,
        DATE_FORMAT(asistencias_talleres.hora_salida, '%H:%i') AS hora_salida,
        talleres.nombre AS taller,
        CONCAT(grados.nombre, ' ', secciones.nombre) AS aula,
        grados.nombre AS grado,
        secciones.nombre AS seccion,
        asistencias_talleres.produccion_tema,
        asistencias_talleres.horas_efectivas,
        asistencias_talleres.horas_no_efectivas,
        asistencias_talleres.observaciones
    FROM asistencias_talleres
    JOIN trabajadores ON asistencias_talleres.id_trabajador = trabajadores.id
    JOIN horarios ON asistencias_talleres.id_horario = horarios.id
    JOIN talleres ON horarios.id_taller = talleres.id
    JOIN grados ON asistencias_talleres.id_grado = grados.id
    JOIN secciones ON asistencias_talleres.id_seccion = secciones.id
    WHERE asistencias_talleres.id_trabajador = ?
    ORDER BY asistencias_talleres.fecha DESC
");

$stmt->bind_param("i", $id_trabajador);
$stmt->execute();
$result = $stmt->get_result();
$logo_base64 = base64_encode(file_get_contents('../logo-comercio.jpg'));

$html = '<!DOCTYPE html>
<html>
<head>
    <meta charset="UTF-8">
    <style>
        body {
            font-family: Arial, sans-serif;
            margin: 0;
            padding: 20px;
           
            width:100vw; 
        }
        .header {
            display: flex;
            align-items: center;
            margin-bottom: 20px;
        }
        .logo {
            width: 400px;
            height: auto;
            margin-top: -50px;
        }
        .title {
            background-color: #900909;
            color: white;
            text-align: center;
            padding: 10px;
            margin: 20px 0;
            font-size: 18px;
            font-weight: bold;
            margin-top: -20px;
            
        }
        .docente-label {
            font-weight: bold;
            margin-bottom: 10px;
            width: 100px !important; 
        }
        .docente-input {
            width: 50%;
            padding: 5px;
            border: none;
            margin-bottom: 20px;
            border-left:1px solid #d4b684; 
        }
        table {
            width: 100vw !important;
            border-collapse: collapse;
            margin-top: 20px;
        }
        th {
            background-color: #d4b684;
            color: black;
            padding: 5px;
            text-align: left;
            border: 1px solid #997a4d;
        }
        td {
            padding: 8px;
            border: 1px solid #ddd;
        }
        tr:nth-child(even) {
            background-color: #f9f3e9;
        }
    </style>
</head>
<body>
    <div class="header">
        <img src="data:image/jpeg;base64,'.$logo_base64.'" class="logo">
    </div>
    
    <div class="title">
        INFORME DE REPORTES DEL LABORATORIO
    </div>';

if ($result->num_rows > 0) {
    $row = $result->fetch_assoc();
    $docente = $row['nombre_completo'];
    $result->data_seek(0); 
}

$html .= '<div class="docente-input"> DOCENTE: '.$docente.'</div>
    <table>
        <thead>
            <tr>
                <th>Fecha</th>
                <th>Día</th>
                <th>Hora Entrada</th>
                <th>Hora Salida</th>
                <th>Taller</th>
                <th>Aula</th>
                <th>Tema</th>
                
                <th>Horas Efectivas</th>
                <th>Horas No Efectivas</th>
                <th>Observaciones</th>
            </tr>
        </thead>
        <tbody>';

while ($row = $result->fetch_assoc()) {
    $html .= '<tr>
        <td>'.$row['fecha'].'</td>
        <td>'.$row['dia'].'</td>
        <td>'.$row['hora_entrada'].'</td>
        <td>'.$row['hora_salida'].'</td>
        <td>'.$row['taller'].'</td>
        <td>'.$row['aula'].'</td>
        <td>'.$row['produccion_tema'].'</td>
        
        <td>'.$row['horas_efectivas'].'</td>
        <td>'.$row['horas_no_efectivas'].'</td>
        <td>'.$row['observaciones'].'</td>
    </tr>';
}

$html .= '</tbody>
    </table>
</body>
</html>';

$dompdf = new Dompdf();
$dompdf->loadHtml($html);
$dompdf->setPaper('A4', 'landscape');
$dompdf->render();
$dompdf->stream("reporte_laboratorio.pdf", array("Attachment" => false));

