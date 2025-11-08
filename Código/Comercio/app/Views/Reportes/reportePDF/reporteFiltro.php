<?php
session_start();
// Configuración de errores para debugging
error_reporting(E_ALL);
ini_set('display_errors', 1);

require '../../../Core/Database.php';
require 'vendor/autoload.php';

use Dompdf\Dompdf;
use Dompdf\Options;

// Configuración de opciones de Dompdf
$options = new Options();
$options->set('isHtml5ParserEnabled', true);
$options->set('isPhpEnabled', true);
$options->set('defaultPaperSize', 'letter');
$options->set('defaultPaperOrientation', 'landscape');
$options->set('defaultMediaType', 'print');

// Configurar el locale para nombres de días en español
$conn = Database::getInstance();
$conn->query("SET lc_time_names = 'es_ES'");

if($_SERVER['REQUEST_METHOD'] == 'POST'){

$fechaDesde = isset($_POST['fechaDesde']) ? trim($_POST['fechaDesde']) : '';
$fechaHasta = isset($_POST['fechaHasta']) ? trim($_POST['fechaHasta']) : '';
$periodo = isset($_POST['periodo']) ? trim($_POST['periodo']) : '';
$id_trabajador = isset($_POST['id_trabajador']) ? intval($_POST['id_trabajador']) : 0;
 
// Validación más robusta de campos
if ($id_trabajador < 0) {
    die(json_encode([
        'status' => 'error', 
        'message' => 'Debe seleccionar un trabajador válido.'
    ]));
}

// Obtener nombre del trabajador
$nombre_trabajador = '';
try {
    $stmt_nombre = $conn->prepare("SELECT CONCAT(nombres, ' ', apellido_paterno, ' ', apellido_materno) AS nombre_completo FROM trabajadores WHERE id = ?");
    $stmt_nombre->bind_param('i', $id_trabajador);
    $stmt_nombre->execute();
    $result_nombre = $stmt_nombre->get_result();
    
    if ($row_nombre = $result_nombre->fetch_assoc()) {
        $nombre_trabajador = $row_nombre['nombre_completo'];
    } else {
        die(json_encode([
            'status' => 'error', 
            'message' => 'Trabajador no encontrado.'
        ]));
    }
} catch (Exception $e) {
    error_log("Error al obtener nombre del trabajador: " . $e->getMessage());
    die(json_encode([
        'status' => 'error', 
        'message' => 'Error al procesar la información del trabajador.'
    ]));
}

// Preparar la consulta con parámetros dinámicos
$query = "SELECT 
            DATE_FORMAT(asistencias_talleres.fecha, '%d/%m/%Y') AS fecha,
            asistencias_talleres.dia,
            DATE_FORMAT(asistencias_talleres.hora_entrada, '%H:%i') AS hora_entrada,
            DATE_FORMAT(asistencias_talleres.hora_salida, '%H:%i') AS hora_salida,
            talleres.nombre AS taller,
            grados.nombre AS grado,
            secciones.nombre AS seccion,
            asistencias_talleres.produccion_tema,
            (SELECT COUNT(*) FROM asistencias_alumnos WHERE id_asistencia_taller = asistencias_talleres.id AND (id_estado = 2 OR id_estado = 3)) AS numero_alumnos,
            asistencias_talleres.observaciones
          FROM asistencias_talleres
          JOIN trabajadores ON asistencias_talleres.id_trabajador = trabajadores.id 
          JOIN horarios ON asistencias_talleres.id_horario = horarios.id 
          JOIN talleres ON horarios.id_taller = talleres.id
          JOIN grados ON asistencias_talleres.id_grado = grados.id 
          JOIN secciones ON asistencias_talleres.id_seccion = secciones.id
          WHERE asistencias_talleres.id_trabajador = ?";

$params = [$id_trabajador];
$types = 'i';

// Añadir filtros de fechas de forma dinámica
if (!empty($fechaDesde) && !empty($fechaHasta)) {
    $query .= " AND asistencias_talleres.fecha BETWEEN ? AND ?";
    $params[] = date('Y-m-d', strtotime($fechaDesde));
    $params[] = date('Y-m-d', strtotime($fechaHasta));
    $types .= 'ss';
} elseif (!empty($fechaDesde)) {
    $query .= " AND asistencias_talleres.fecha >= ?";
    $params[] = date('Y-m-d', strtotime($fechaDesde));
    $types .= 's';
} elseif (!empty($fechaHasta)) {
    $query .= " AND asistencias_talleres.fecha <= ?";
    $params[] = date('Y-m-d', strtotime($fechaHasta));
    $types .= 's';
}

// Añadir filtro de periodo
if (!empty($periodo)) {
    $query .= " AND EXISTS (
                    SELECT 1
                    FROM periodos 
                    WHERE periodos.nombre = ? 
                    AND asistencias_talleres.id_periodo = periodos.id
                )";
    $params[] = $periodo;
    $types .= 's';
}

$query .= " ORDER BY asistencias_talleres.fecha ASC";

// Preparar y ejecutar la consulta
try {
    $stmt = $conn->prepare($query);
    $stmt->bind_param($types, ...$params);
    $stmt->execute();
    $result = $stmt->get_result();

    // Verificar si hay resultados
    if ($result->num_rows === 0) {
        die(json_encode([
            'status' => 'error', 
            'message' => 'No se encontraron registros con los filtros seleccionados.'
        ]));
    }

    // Generar PDF
    $logo_base64 = base64_encode(file_get_contents('img/logo-comercio.jpg'));

    $html = '
    <!DOCTYPE html>
    <html>
    <head>
        <meta charset="UTF-8">
        <style>
            body {
                font-family: Arial, sans-serif;
                margin-top: -40px;
                padding: 20px;
            }
            .header {
                display: flex;
                justify-content: space-between;
                align-items: center;
                margin-bottom: 20px;
            }
            .title {
                background-color: #900909;
                color: white;
                text-align: center;
                padding: 10px;
                margin-top: -20px;
                font-size: 18px;
                font-weight: bold;
            }
            table {
                width: 100%;
                border-collapse: collapse;
                margin-top: 0px;
            }
            th {
                background-color: #d4b684;
                color: black;
                padding: 10px;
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
            <div class="logo">
                <img src="data:image/png;base64,' . $logo_base64 . '" alt="Logo" class="logo" width="350" height="150">
            </div>
        </div>
        
        <div class="title">
            INFORME DE ASISTENCIA
        </div>

        <h2 style="  font-size: 15px; padding:5px; border-left: 1px solid black; text-transform: uppercase; color: #8B0000;">' .'DOCENTE: '. htmlspecialchars($nombre_trabajador) . '</h2>

        <table>
            <thead>
                <tr>
                    <th>Fecha</th>
                    <th>Día</th>
                    <th>Hora Entrada</th>
                    <th>Hora Salida</th>
                    <th>Taller</th>
                    <th>Grado</th>
                    <th>Sección</th>
                    <th>Tema</th>
                    <th>Alumnos Presentes</th>
                </tr>
            </thead>
            <tbody>';

    // Agregar filas de datos
    while ($row = $result->fetch_assoc()) {
        $html .= '
                <tr>
                    <td>' . htmlspecialchars($row['fecha']) . '</td>
                    <td>' . htmlspecialchars($row['dia']) . '</td>
                    <td>' . htmlspecialchars($row['hora_entrada']) . '</td>
                    <td>' . htmlspecialchars($row['hora_salida']) . '</td>
                    <td>' . htmlspecialchars($row['taller']) . '</td>
                    <td>' . htmlspecialchars($row['grado']) . '</td>
                    <td>' . htmlspecialchars($row['seccion']) . '</td>
                    <td>' . htmlspecialchars($row['produccion_tema']) . '</td>
                    <td>' . htmlspecialchars($row['numero_alumnos']) . '</td>
                </tr>';
    }

    $html .= '
            </tbody>
        </table>
    </body>
    </html>';

    $conn->close();

    $dompdf = new Dompdf($options);
    $dompdf->loadHtml($html);
    $dompdf->setPaper('A4', 'landscape');
    $dompdf->render();
    $dompdf->stream("reporte_asistencias.pdf", array("Attachment" => false));

} catch (Exception $e) {
    // Manejo de errores más robusto
    error_log("Error al generar reporte: " . $e->getMessage());
    die(json_encode([
        'status' => 'error', 
        'message' => 'Error al generar el informe: ' . $e->getMessage()
    ]));
}

};