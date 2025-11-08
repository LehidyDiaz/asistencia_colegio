<?php
require_once '../../../../Core/Database.php';
require_once '../../../../validations/session/admin.php';
require_once '../../../../Models/AsistenciasTalleres.php';
require '../../reporteEXCEL/vendor/autoload.php';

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
$spreadsheet->getActiveSheet()->getColumnDimension('C')->setWidth(26);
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

$spreadsheet->getActiveSheet()->getStyle('B3')->applyFromArray($tableHead);
$spreadsheet->getActiveSheet()->getStyle('B6:O6')->applyFromArray($tableNav);

$spreadsheet->getActiveSheet()->getRowDimension(3)->setRowHeight(30);

try {
    $conn = Database::getInstance();
    $conn->query("SET lc_time_names = 'es_ES'");

    $query = "
    SELECT 
        (SELECT COUNT(*) FROM asistencias_alumnos WHERE id_asistencia_taller = at.id AND (id_estado = 2 OR id_estado = 3)) AS numero_alumnos,
        CONCAT(t.nombres, ' ', t.apellido_paterno, ' ', t.apellido_materno) AS nombre_completo,
        DATE_FORMAT(at.fecha, '%d/%m/%Y') AS fecha,
        DAYNAME(at.fecha) AS dia,
        h.hora_entrada,
        h.hora_salida,
        ta.nombre AS taller,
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

    if ($result->num_rows > 0) {
        $row = 7;
        $counter = 1;

        while ($record = $result->fetch_assoc()) {
            $spreadsheet->getActiveSheet()
                ->setCellValue('B' . $row, $counter)
                ->setCellValue('C' . $row, $record['nombre_completo'])
                ->setCellValue('D' . $row, $record['fecha'])
                ->setCellValue('E' . $row, $record['dia'])
                ->setCellValue('F' . $row, $record['taller'])
                ->setCellValue('G' . $row, $record['grado'])
                ->setCellValue('H' . $row, $record['seccion'])
                ->setCellValue('I' . $row, $record['numero_alumnos']) 
                ->setCellValue('J' . $row, $record['produccion_tema'])
                ->setCellValue('K' . $row, $record['hora_entrada'])
                ->setCellValue('L' . $row, $record['hora_salida'])
                ->setCellValue('M' . $row, $record['horas_efectivas'])
                ->setCellValue('N' . $row, $record['horas_no_efectivas'])
                ->setCellValue('O' . $row, $record['observaciones']);

            $style = ($row % 2 == 0) ? $evenRow : $oddRow;
            $spreadsheet->getActiveSheet()->getStyle('B' . $row . ':O' . $row)->applyFromArray($style);

            $row++;
            $counter++;
        }
    } else {
        $sheet->setCellValue('B7', 'No se encontraron datos.');
    }

    ob_clean();
    header('Content-Type: application/vnd.openxmlformats-officedocument.spreadsheetml.sheet');
    header('Content-Disposition: attachment;filename="reporte_talleres.xlsx"');
    header('Cache-Control: max-age=0');

    $writer = IOFactory::createWriter($spreadsheet, 'Xlsx');
    $writer->save('php://output');
    exit;

} catch (Exception $e) {
    echo "Error: " . $e->getMessage();
    exit;
} finally {

    if (isset($conn)) {
        $conn->close();
    }
}
?>