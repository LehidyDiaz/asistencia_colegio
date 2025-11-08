<?php

require_once '../../../../Core/Database.php';
require_once '../../../../validations/session/admin.php';
require_once '../../../../Models/AsistenciasTalleres.php';
require '../../reporteEXCEL/vendor/autoload.php';

use PhpOffice\PhpSpreadsheet\Spreadsheet;
use PhpOffice\PhpSpreadsheet\IOFactory;
use PhpOffice\PhpSpreadsheet\Style\Alignment;
use PhpOffice\PhpSpreadsheet\Style\Fill;
use PhpOffice\PhpSpreadsheet\Style\Border;
use PhpOffice\PhpSpreadsheet\Worksheet\Drawing;

$tableHead = [
    'font' => [
        'color' => [
            'rgb' => 'FFFFFF'
        ],
    ],
    'fill' => [
        'fillType' => Fill::FILL_SOLID, 
        'startColor' => [
            'rgb' => 'C00000' //fondo rojo
        ]
    ],
];

$tableNav = [ //fondo de la tabla unu pero incio
    'font' => [
        'color' => [
            'rgb' => 'FFFFFF'
        ],
        'bold'=>true,
        'size'=>12
    ],
    'fill' => [
        'fillType' => Fill::FILL_SOLID, 
        'startColor' => [
            'rgb' => 'C0504D'
        ]
    ],
];
//relleno de celdas
$evenRow = [
    'fill'=>[
        'fillType' => Fill::FILL_SOLID,
        'startColor' =>[
            'rgb'=> 'F2DCDB'
        ]
    ]
];

$oddRow = [
    'fill'=>[
        'fillType' => Fill::FILL_SOLID,
        'startColor' =>[
            'rgb'=> 'FFFFFF'
        ]
    ]
];

//bordes
$borderArray = [
    'borders' => [
        'allBorders' => [ 
            'borderStyle' => Border::BORDER_MEDIUM,
            'color' => ['rgb' => 'C0504D'],
        ],
    ],
];

$spreadsheet = new Spreadsheet();
$sheet = $spreadsheet->getActiveSheet();

$spreadsheet->getDefaultStyle()
            ->getFont()
            ->setName('Arial')
            ->setSize(12);

$imagePath = '../logo-comercio.jpg';

$drawing = new Drawing();
$drawing->setPath($imagePath);
$drawing->setHeight(120);
$drawing->setCoordinates('B1'); 
$drawing->setOffsetX(0); 
$drawing->setOffsetY(0);
$drawing->setWorksheet($sheet);

$sheet->getRowDimension(1)
->setRowHeight(80);
$sheet->getColumnDimension('A')
    ->setWidth(11.5);

$spreadsheet->getActiveSheet()->setCellValue('B3', "INFORME DE REPORTES DEL LABORATORIO");

$spreadsheet->getActiveSheet()->mergeCells('B1:O1'); //hasta donde va
$spreadsheet->getActiveSheet()->mergeCells('B3:O3');

$spreadsheet->getActiveSheet()->getStyle('B1')->getFont()->setSize(34);//tamaño de letra
$spreadsheet->getActiveSheet()->getStyle('B3')->getFont()->setSize(18);
$spreadsheet->getActiveSheet()->getStyle('C5')->getFont()->setSize(16);

$spreadsheet->getActiveSheet()->getStyle('A1')->getAlignment()->setHorizontal(Alignment::HORIZONTAL_LEFT); //posicion ie
$spreadsheet->getActiveSheet()->getStyle('B3')->getAlignment()->setHorizontal(Alignment::HORIZONTAL_CENTER);

$spreadsheet->getActiveSheet()->getColumnDimension('B')->setWidth(5);
$spreadsheet->getActiveSheet()->getColumnDimension('C')->setWidth(36);
$spreadsheet->getActiveSheet()->getColumnDimension('D')->setWidth(20);
$spreadsheet->getActiveSheet()->getColumnDimension('E')->setWidth(10);
$spreadsheet->getActiveSheet()->getColumnDimension('F')->setWidth(11);
$spreadsheet->getActiveSheet()->getColumnDimension('G')->setWidth(11);
$spreadsheet->getActiveSheet()->getColumnDimension('H')->setWidth(12);
$spreadsheet->getActiveSheet()->getColumnDimension('I')->setWidth(14);
$spreadsheet->getActiveSheet()->getColumnDimension('J')->setWidth(30);
$spreadsheet->getActiveSheet()->getColumnDimension('K')->setWidth(20);
$spreadsheet->getActiveSheet()->getColumnDimension('L')->setWidth(24);
$spreadsheet->getActiveSheet()->getColumnDimension('M')->setWidth(24);
$spreadsheet->getActiveSheet()->getColumnDimension('N')->setWidth(24);
$spreadsheet->getActiveSheet()->getColumnDimension('O')->setWidth(38);

$spreadsheet->getActiveSheet()
            ->setCellValue('B6', '#')
            ->setCellValue('C6', 'DOCENTE')
            ->setCellValue('D6', 'FECHA')
            ->setCellValue('E6', 'DÍA')
            ->setCellValue('F6', 'TALLER')
            ->setCellValue('G6', 'GRADO')
            ->setCellValue('H6', 'SECCIÓN')
            ->setCellValue('I6', 'Nº ALUMNO')
            ->setCellValue('J6', 'PRODUCCIÓN DE TEMA')
            ->setCellValue('K6', 'HORA ENTRADA')
            ->setCellValue('L6', 'HORA SALIDA')
            ->setCellValue('M6', 'HORA EFECTIVAS')
            ->setCellValue('N6', 'HORA NO EFECTIVA')
            ->setCellValue('O6', 'OBSERVACIONES');
//aplicar colores
$spreadsheet->getActiveSheet()->getStyle('B3')->applyFromArray($tableHead);
$spreadsheet->getActiveSheet()->getStyle('B6:O6')->applyFromArray($tableNav);

$spreadsheet->getActiveSheet()->getRowDimension(3)->setRowHeight(30);
//inentto

$conn = Database::getInstance();
$conn->query("SET lc_time_names = 'es_ES'");

$fechaDesde = isset($_POST['fechaDesde']) ? $_POST['fechaDesde'] : '';
$fechaHasta = isset($_POST['fechaHasta']) ? $_POST['fechaHasta'] : '';
$periodo = isset($_POST['periodo']) ? $_POST['periodo'] : '';


if ($_SERVER['REQUEST_METHOD'] !== 'POST') {
    die("<script>alert('Método de acceso inválido.'); window.history.back();</script>");
}


$tieneRangoFechas = (!empty($fechaDesde) && !empty($fechaHasta));
$tienePeriodo = !empty($periodo);

if (!$tieneRangoFechas && !$tienePeriodo) {
    die("<script>alert('Por favor, selecciona un rango de fechas completo o un periodo para generar el reporte.'); window.history.back();</script>");
}

if (($fechaDesde xor $fechaHasta) && !$tienePeriodo) {
    die("<script>alert('Si seleccionas una fecha, debes seleccionar ambas fechas (desde y hasta).'); window.history.back();</script>");
}


$query = "SELECT 
    (SELECT COUNT(*) FROM asistencias_alumnos WHERE id_asistencia_taller = asistencias_talleres.id AND (id_estado = 2 OR id_estado = 3)) AS numero_alumnos,
    CONCAT(trabajadores.nombres, ' ', trabajadores.apellido_paterno, ' ', trabajadores.apellido_materno) AS nombre_completo,
    DATE_FORMAT(asistencias_talleres.fecha, '%d/%m/%Y') AS fecha,
    DAYNAME(asistencias_talleres.fecha) AS dia,
    horarios.hora_entrada,
    horarios.hora_salida,
    talleres.nombre AS taller,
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
WHERE 1=1";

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

$fila = 8;
$contador = 1;

if ($result->num_rows > 0) {
    while ($asistencia = $result->fetch_assoc()) {
        $spreadsheet->getActiveSheet()
            ->setCellValue('B' . $fila, $contador)
            ->setCellValue('C' . $fila, $asistencia['nombre_completo'])
            ->setCellValue('D' . $fila, $asistencia['fecha'])
            ->setCellValue('E' . $fila, $asistencia['dia'])
            ->setCellValue('F' . $fila, $asistencia['taller'])
            ->setCellValue('G' . $fila, $asistencia['grado'])
            ->setCellValue('H' . $fila, $asistencia['seccion'])
            ->setCellValue('I' . $fila, $asistencia['numero_alumnos'])
            ->setCellValue('J' . $fila, $asistencia['produccion_tema'])
            ->setCellValue('K' . $fila, $asistencia['hora_entrada'])
            ->setCellValue('L' . $fila, $asistencia['hora_salida'])
            ->setCellValue('M' . $fila, $asistencia['horas_efectivas'])
            ->setCellValue('N' . $fila, $asistencia['horas_no_efectivas'])
            ->setCellValue('O' . $fila, $asistencia['observaciones']);
        
        $style = ($fila % 2 == 0) ? $evenRow : $oddRow;
        $spreadsheet->getActiveSheet()->getStyle('B' . $fila . ':O' . $fila)->applyFromArray($style);
        
        $fila++;
        $contador++;
    }
} else {
    $spreadsheet->getActiveSheet()->setCellValue('B8', 'No se encontraron datos.');
}

ob_end_clean();

header('Content-Type: application/vnd.openxmlformats-officedocument.spreadsheetml.sheet');
header('Content-Disposition: attachment;filename="reporte.xlsx"');
header('Cache-Control: max-age=0');

$writer = IOFactory::createWriter($spreadsheet, 'Xlsx');
$writer->save('php://output');
exit;
?>


