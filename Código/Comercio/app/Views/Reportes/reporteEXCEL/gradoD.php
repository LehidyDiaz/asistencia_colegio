<?php
require_once '../../../Core/Database.php';
require_once '../../../validations/session/docente.php';
require_once '../../../Models/AsistenciasTalleres.php';
require_once '../../../Models/Grados.php';
require_once '../../../Models/Secciones.php';
require 'vendor/autoload.php';

use PhpOffice\PhpSpreadsheet\Spreadsheet;
use PhpOffice\PhpSpreadsheet\IOFactory;
use PhpOffice\PhpSpreadsheet\style\Alignment;
use PhpOffice\PhpSpreadsheet\style\Fill;
use PhpOffice\PhpSpreadsheet\Style\Border;
use PhpOffice\PhpSpreadsheet\Writer\Xlsx;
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
$spreadsheet->getActiveSheet()->setCellValue('C5', "GRADO Y SECCIÓN: ");

$spreadsheet->getActiveSheet()->mergeCells('B1:L1'); //hasta donde va
$spreadsheet->getActiveSheet()->mergeCells('B3:L3');

$spreadsheet->getActiveSheet()->getStyle('B1')->getFont()->setSize(34);//tamaño de letra
$spreadsheet->getActiveSheet()->getStyle('B3')->getFont()->setSize(18);
$spreadsheet->getActiveSheet()->getStyle('C5')->getFont()->setSize(12);

$spreadsheet->getActiveSheet()->getStyle('A1')->getAlignment()->setHorizontal(Alignment::HORIZONTAL_LEFT); //posicion ie
$spreadsheet->getActiveSheet()->getStyle('B3')->getAlignment()->setHorizontal(Alignment::HORIZONTAL_CENTER);

$spreadsheet->getActiveSheet()->getColumnDimension('B')->setWidth(5);
$spreadsheet->getActiveSheet()->getColumnDimension('C')->setWidth(20);
$spreadsheet->getActiveSheet()->getColumnDimension('D')->setWidth(20);
$spreadsheet->getActiveSheet()->getColumnDimension('E')->setWidth(16);
$spreadsheet->getActiveSheet()->getColumnDimension('F')->setWidth(11);
$spreadsheet->getActiveSheet()->getColumnDimension('G')->setWidth(29);
$spreadsheet->getActiveSheet()->getColumnDimension('H')->setWidth(14);
$spreadsheet->getActiveSheet()->getColumnDimension('I')->setWidth(30);
$spreadsheet->getActiveSheet()->getColumnDimension('J')->setWidth(20);
$spreadsheet->getActiveSheet()->getColumnDimension('K')->setWidth(24);
$spreadsheet->getActiveSheet()->getColumnDimension('L')->setWidth(24);
$spreadsheet->getActiveSheet()->getColumnDimension('M')->setWidth(24);
$spreadsheet->getActiveSheet()->getColumnDimension('N')->setWidth(38);

$spreadsheet->getActiveSheet()
            ->setCellValue('B7', '#')
            ->setCellValue('C7', 'FECHA')
            ->setCellValue('D7', 'DÌA')
            ->setCellValue('E7', 'TALLER')
            ->setCellValue('F7', 'Nº ALUMNO')
            ->setCellValue('G7', 'PRODUCCIÓN DE TEMA')
            ->setCellValue('H7', 'HORA ENTRADA')
            ->setCellValue('I7', 'HORA SALIDA')
            ->setCellValue('J7', 'HORA EFECTIVAS')
            ->setCellValue('K7', 'HORA NO EFECTIVA')
            ->setCellValue('L7', 'OBSERVACIONES');
//aplicar colores
$spreadsheet->getActiveSheet()->getStyle('B3')->applyFromArray($tableHead);
$spreadsheet->getActiveSheet()->getStyle('B7:L7')->applyFromArray($tableNav);
//ALTURA DE CELDA
$spreadsheet->getActiveSheet()->getRowDimension(3)->setRowHeight(30);
//borde en celda
$spreadsheet->getActiveSheet()->getStyle('D5:E5')->applyFromArray($borderArray);

$id_grado = $_POST['id_grado'];
$id_seccion = $_POST['id_seccion'];
$id_trabajador = $_POST['id_trabajador'];

// Modify the method call to filter by specific grade and section
$asistencias = AsistenciasTalleres::getAllByDocenteAndGradoSeccion([
    'id_trabajador' => $id_trabajador,
    'id_grado' => $id_grado,
    'id_seccion' => $id_seccion
]);

if (!empty($asistencias)) {
    $row = 8;
    $contador = 1;
    
    foreach ($asistencias as $asistencia) {
        $spreadsheet->getActiveSheet()->setCellValue('D5', $asistencia['grado']);
        $spreadsheet->getActiveSheet()->setCellValue('E5', $asistencia['seccion']);

        $spreadsheet->getActiveSheet()
            ->setCellValue('B' . $row, $contador)
            ->setCellValue('C' . $row, $asistencia['fecha'])
            ->setCellValue('D' . $row, $asistencia['dia'])
            ->setCellValue('E' . $row, $asistencia['taller'])
            ->setCellValue('F' . $row, $asistencia['numero_alumnos'])
            ->setCellValue('G' . $row, $asistencia['produccion_tema'])
            ->setCellValue('H' . $row, $asistencia['hora_entrada'])
            ->setCellValue('I' . $row, $asistencia['hora_salida'])
            ->setCellValue('J' . $row, $asistencia['horas_efectivas'])
            ->setCellValue('K' . $row, $asistencia['horas_no_efectivas'])
            ->setCellValue('L' . $row, $asistencia['observaciones']);

        $style = ($row % 2 == 0) ? $evenRow : $oddRow;
        $spreadsheet->getActiveSheet()->getStyle('B' . $row . ':L' . $row)->applyFromArray($style);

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