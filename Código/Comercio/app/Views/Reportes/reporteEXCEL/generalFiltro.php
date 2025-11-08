<?php
session_start();

if (!isset($_SESSION['id_trabajador'])) {
    die("No se ha iniciado sesión");
}

$id_trabajador = $_SESSION['id_trabajador']; 

require_once '../../../Core/Database.php';
require_once '../../../validations/session/docente.php';
require_once '../../../Models/AsistenciasTalleres.php';
require 'vendor/autoload.php';

use PhpOffice\PhpSpreadsheet\Spreadsheet;
use PhpOffice\PhpSpreadsheet\IOFactory;
use PhpOffice\PhpSpreadsheet\Style\Alignment;
use PhpOffice\PhpSpreadsheet\Style\Fill;
use PhpOffice\PhpSpreadsheet\Style\Border;
use PhpOffice\PhpSpreadsheet\Worksheet\Drawing;

$fechaDesde = isset($_POST['fechaDesde']) ? $_POST['fechaDesde'] : '';
$fechaHasta = isset($_POST['fechaHasta']) ? $_POST['fechaHasta'] : '';
$periodo = isset($_POST['periodo']) ? $_POST['periodo'] : '';

$filtros = [
    'id_trabajador' => $id_trabajador,
    'periodo' => $periodo ? $periodo : '%',
    'fechaDesde' => $fechaDesde,
    'fechaHasta' => $fechaHasta
];

$estilos = [
    'encabezado' => [
        'font' => [
            'color' => ['rgb' => 'FFFFFF']
        ],
        'fill' => [
            'fillType' => Fill::FILL_SOLID,
            'startColor' => ['rgb' => 'C00000']
        ]
    ],
    'tabla_nav' => [
        'font' => [
            'color' => ['rgb' => 'FFFFFF'],
            'bold' => true,
            'size' => 12
        ],
        'fill' => [
            'fillType' => Fill::FILL_SOLID,
            'startColor' => ['rgb' => 'C0504D']
        ]
    ],
    'fila_par' => [
        'fill' => [
            'fillType' => Fill::FILL_SOLID,
            'startColor' => ['rgb' => 'F2DCDB']
        ]
    ],
    'fila_impar' => [
        'fill' => [
            'fillType' => Fill::FILL_SOLID,
            'startColor' => ['rgb' => 'FFFFFF']
        ]
    ],
    'bordes' => [
        'borders' => [
            'allBorders' => [
                'borderStyle' => Border::BORDER_MEDIUM,
                'color' => ['rgb' => 'C0504D']
            ]
        ]
    ]
];

$spreadsheet = new Spreadsheet();
$hoja = $spreadsheet->getActiveSheet();

$spreadsheet->getDefaultStyle()
    ->getFont()
    ->setName('Arial')
    ->setSize(12);

$logo = new Drawing();
$logo->setPath('logo.png')
    ->setHeight(120)
    ->setCoordinates('B1')
    ->setOffsetX(0)
    ->setOffsetY(0)
    ->setWorksheet($hoja);

$hoja->getRowDimension(1)->setRowHeight(80);

$anchos = [
    'A' => 11.5, 'B' => 5, 'C' => 20, 'D' => 10,
    'E' => 11, 'F' => 11, 'G' => 12, 'H' => 14,
    'I' => 30, 'J' => 20, 'K' => 24, 'L' => 24,
    'M' => 24, 'N' => 38
];

foreach ($anchos as $columna => $ancho) {
    $hoja->getColumnDimension($columna)->setWidth($ancho);
}

$hoja->setCellValue('B3', "INFORME DE REPORTES DEL LABORATORIO");
$hoja->mergeCells('B1:N1');
$hoja->mergeCells('B3:N3');

$hoja->getStyle('B1')->getFont()->setSize(34);
$hoja->getStyle('B3')->getFont()->setSize(18);
$hoja->getStyle('C5')->getFont()->setSize(16);

$hoja->getStyle('A1')->getAlignment()->setHorizontal(Alignment::HORIZONTAL_LEFT);
$hoja->getStyle('B3')->getAlignment()->setHorizontal(Alignment::HORIZONTAL_CENTER);

$encabezados = [
    'B6' => '#', 'C6' => 'FECHA', 'D6' => 'DÍA',
    'E6' => 'TALLER', 'F6' => 'GRADO', 'G6' => 'SECCIÓN',
    'H6' => 'Nº ALUMNO', 'I6' => 'PRODUCCIÓN DE TEMA',
    'J6' => 'HORA ENTRADA', 'K6' => 'HORA SALIDA',
    'L6' => 'HORA EFECTIVAS', 'M6' => 'HORA NO EFECTIVA',
    'N6' => 'OBSERVACIONES'
];

foreach ($encabezados as $celda => $valor) {
    $hoja->setCellValue($celda, $valor);
}

$hoja->getStyle('B3')->applyFromArray($estilos['encabezado']);
$hoja->getStyle('B6:N6')->applyFromArray($estilos['tabla_nav']);
$hoja->getRowDimension(3)->setRowHeight(30);

$asistencias = AsistenciasTalleres::getAllByDocenteWithFilters($filtros);

if (!empty($asistencias)) {
    $fila = 8;
    $contador = 1;
    
    foreach ($asistencias as $asistencia) {
        $hoja->setCellValue('B' . $fila, $contador)
            ->setCellValue('C' . $fila, $asistencia['fecha'])
            ->setCellValue('D' . $fila, $asistencia['dia'])
            ->setCellValue('E' . $fila, $asistencia['taller'])
            ->setCellValue('F' . $fila, $asistencia['grado'])
            ->setCellValue('G' . $fila, $asistencia['seccion'])
            ->setCellValue('H' . $fila, $asistencia['numero_alumnos'])
            ->setCellValue('I' . $fila, $asistencia['produccion_tema'])
            ->setCellValue('J' . $fila, $asistencia['hora_entrada'])
            ->setCellValue('K' . $fila, $asistencia['hora_salida'])
            ->setCellValue('L' . $fila, $asistencia['horas_efectivas'])
            ->setCellValue('M' . $fila, $asistencia['horas_no_efectivas'])
            ->setCellValue('N' . $fila, $asistencia['observaciones']);

        $estilo = ($fila % 2 == 0) ? $estilos['fila_par'] : $estilos['fila_impar'];
        $hoja->getStyle('B' . $fila . ':N' . $fila)->applyFromArray($estilo);
        
        $fila++;
        $contador++;
    }
} else {
    $hoja->setCellValue('B8', 'No se encontraron datos.');
}

ob_clean();
header('Content-Type: application/vnd.openxmlformats-officedocument.spreadsheetml.sheet');
header('Content-Disposition: attachment;filename="reporte.xlsx"');
header('Cache-Control: max-age=0');

$writer = IOFactory::createWriter($spreadsheet, 'Xlsx');
$writer->save('php://output');
exit;