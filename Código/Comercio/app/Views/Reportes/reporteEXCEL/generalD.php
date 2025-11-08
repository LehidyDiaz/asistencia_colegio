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
use PhpOffice\PhpSpreadsheet\style\Alignment;
use PhpOffice\PhpSpreadsheet\style\Fill;
use PhpOffice\PhpSpreadsheet\Style\Border;
use PhpOffice\PhpSpreadsheet\Writer\Xlsx;
use PhpOffice\PhpSpreadsheet\Worksheet\Drawing;

//base de datos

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

//incluir la base de datos

// Ajuste del estilo por defecto de la fuente
$spreadsheet->getDefaultStyle()
            ->getFont()
            ->setName('Arial')
            ->setSize(12);

//iamgen
$imagePath = 'logo.png'; 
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

$spreadsheet->getActiveSheet()->mergeCells('B1:N1'); //hasta donde va
$spreadsheet->getActiveSheet()->mergeCells('B3:N3');

$spreadsheet->getActiveSheet()->getStyle('B1')->getFont()->setSize(34);//tamaño de letra
$spreadsheet->getActiveSheet()->getStyle('B3')->getFont()->setSize(18);
$spreadsheet->getActiveSheet()->getStyle('C5')->getFont()->setSize(16);

$spreadsheet->getActiveSheet()->getStyle('A1')->getAlignment()->setHorizontal(Alignment::HORIZONTAL_LEFT); //posicion ie
$spreadsheet->getActiveSheet()->getStyle('B3')->getAlignment()->setHorizontal(Alignment::HORIZONTAL_CENTER);

$spreadsheet->getActiveSheet()->getColumnDimension('B')->setWidth(5);
$spreadsheet->getActiveSheet()->getColumnDimension('C')->setWidth(20);
$spreadsheet->getActiveSheet()->getColumnDimension('D')->setWidth(10);
$spreadsheet->getActiveSheet()->getColumnDimension('E')->setWidth(11);
$spreadsheet->getActiveSheet()->getColumnDimension('F')->setWidth(11);
$spreadsheet->getActiveSheet()->getColumnDimension('G')->setWidth(12);
$spreadsheet->getActiveSheet()->getColumnDimension('H')->setWidth(14);
$spreadsheet->getActiveSheet()->getColumnDimension('I')->setWidth(30);
$spreadsheet->getActiveSheet()->getColumnDimension('J')->setWidth(20);
$spreadsheet->getActiveSheet()->getColumnDimension('K')->setWidth(24);
$spreadsheet->getActiveSheet()->getColumnDimension('L')->setWidth(24);
$spreadsheet->getActiveSheet()->getColumnDimension('M')->setWidth(24);
$spreadsheet->getActiveSheet()->getColumnDimension('N')->setWidth(38);

$spreadsheet->getActiveSheet()
            ->setCellValue('B6', '#')
            ->setCellValue('C6', 'FECHA')
            ->setCellValue('D6', 'DÍA')
            ->setCellValue('E6', 'TALLER')
            ->setCellValue('F6', 'GRADO')
            ->setCellValue('G6', 'SECCIÓN')
            ->setCellValue('H6', 'Nº ALUMNO')
            ->setCellValue('I6', 'PRODUCCIÓN DE TEMA')
            ->setCellValue('J6', 'HORA ENTRADA')
            ->setCellValue('K6', 'HORA SALIDA')
            ->setCellValue('L6', 'HORA EFECTIVAS')
            ->setCellValue('M6', 'HORA NO EFECTIVA')
            ->setCellValue('N6', 'OBSERVACIONES');
            
//aplicar colores
$spreadsheet->getActiveSheet()->getStyle('B3')->applyFromArray($tableHead);
$spreadsheet->getActiveSheet()->getStyle('B6:N6')->applyFromArray($tableNav);
//ALTURA DE CELDA
$spreadsheet->getActiveSheet()->getRowDimension(3)->setRowHeight(30);
//inentto

$asistencias = AsistenciasTalleres::getAllByDocente(['id_trabajador' => $id_trabajador, 'periodo' => '%']);

if (!empty($asistencias)) {
    $row = 8;
    $contador = 1; 

    foreach ($asistencias as $asistencia) {
        $spreadsheet->getActiveSheet()
            ->setCellValue('B' . $row, $contador)
            ->setCellValue('C' . $row, $asistencia['fecha'])
            ->setCellValue('D' . $row, $asistencia['dia'])
            ->setCellValue('E' . $row, $asistencia['taller'])
            ->setCellValue('F' . $row, $asistencia['grado'])
            ->setCellValue('G' . $row, $asistencia['seccion'])
            ->setCellValue('H' . $row, $asistencia['numero_alumnos'])
            ->setCellValue('I' . $row, $asistencia['produccion_tema'])
            ->setCellValue('J' . $row, $asistencia['hora_entrada'] ?? $asistencia['horario_entrada'])
            ->setCellValue('K' . $row, $asistencia['hora_salida'] ?? $asistencia['horario_salida'])
            ->setCellValue('L' . $row, $asistencia['horas_efectivas'])
            ->setCellValue('M' . $row, $asistencia['horas_no_efectivas'])
            ->setCellValue('N' . $row, $asistencia['observaciones']?? $asistencia['observaciones']);

        // Alternate row colors
        $style = ($row % 2 == 0) ? $evenRow : $oddRow;
        $spreadsheet->getActiveSheet()->getStyle('B' . $row . ':N' . $row)->applyFromArray($style);

        $row++;
        $contador++;
    }
} else {
    
    $sheet->setCellValue('B8', 'No se encontraron datos.');
}

ob_clean();
header('Content-Type: application/vnd.openxmlformats-officedocument.spreadsheetml.sheet');
header('Content-Disposition: attachment;filename="reporte.xlsx"');
header('Cache-Control: max-age=0');

$writer = IOFactory::createWriter($spreadsheet, 'Xlsx');
$writer->save('php://output');
exit;
?>