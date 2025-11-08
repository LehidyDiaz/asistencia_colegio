<?php
require_once '../../../../Core/Database.php';
require_once '../../../../validations/session/admin.php';
require_once '../../../../Models/AsistenciasTalleres.php';
require_once '../../../../Models/Grados.php';
require_once '../../../../Models/Secciones.php';
require '../../reporteEXCEL/vendor/autoload.php';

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


// Ajuste del estilo por defecto de la fuente
$spreadsheet->getDefaultStyle()
            ->getFont()
            ->setName('Arial')
            ->setSize(16);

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
$spreadsheet->getActiveSheet()->setCellValue('C5', "DOCENTES: ");

$spreadsheet->getActiveSheet()->mergeCells('B1:N1'); //hasta donde va
$spreadsheet->getActiveSheet()->mergeCells('B3:N3');
$spreadsheet->getActiveSheet()->mergeCells('D5:I5');

$spreadsheet->getActiveSheet()->getStyle('B1')->getFont()->setSize(34);//tamaño de letra
$spreadsheet->getActiveSheet()->getStyle('B3')->getFont()->setSize(18);
$spreadsheet->getActiveSheet()->getStyle('C5')->getFont()->setSize(16);

$spreadsheet->getActiveSheet()->getStyle('A1')->getAlignment()->setHorizontal(Alignment::HORIZONTAL_LEFT); //posicion ie
$spreadsheet->getActiveSheet()->getStyle('B3')->getAlignment()->setHorizontal(Alignment::HORIZONTAL_CENTER);

$spreadsheet->getActiveSheet()->getColumnDimension('B')->setWidth(5);
$spreadsheet->getActiveSheet()->getColumnDimension('C')->setWidth(13);
$spreadsheet->getActiveSheet()->getColumnDimension('D')->setWidth(10);
$spreadsheet->getActiveSheet()->getColumnDimension('E')->setWidth(11);
$spreadsheet->getActiveSheet()->getColumnDimension('F')->setWidth(10);
$spreadsheet->getActiveSheet()->getColumnDimension('G')->setWidth(7);
$spreadsheet->getActiveSheet()->getColumnDimension('H')->setWidth(12);
$spreadsheet->getActiveSheet()->getColumnDimension('I')->setWidth(30);
$spreadsheet->getActiveSheet()->getColumnDimension('J')->setWidth(12);
$spreadsheet->getActiveSheet()->getColumnDimension('K')->setWidth(12);
$spreadsheet->getActiveSheet()->getColumnDimension('L')->setWidth(13);
$spreadsheet->getActiveSheet()->getColumnDimension('M')->setWidth(13);
$spreadsheet->getActiveSheet()->getColumnDimension('N')->setWidth(38);

$spreadsheet->getActiveSheet()
            ->setCellValue('B7', '#')
            ->setCellValue('C7', 'FECHA')
            ->setCellValue('D7', 'DÍA')
            ->setCellValue('E7', 'TALLER')
            ->setCellValue('F7', 'GRADO')
            ->setCellValue('G7', 'SECCIÓN')
            ->setCellValue('H7', 'Nº ALUMNO')
            ->setCellValue('I7', 'PRODUCCIÓN DE TEMA')
            ->setCellValue('J7', 'HORA ENTRADA')
            ->setCellValue('K7', 'HORA SALIDA')
            ->setCellValue('L7', 'HORA EFECTIVAS')
            ->setCellValue('M7', 'HORA NO EFECTIVA')
            ->setCellValue('N7', 'OBSERVACIONES');
//aplicar colores
$spreadsheet->getActiveSheet()->getStyle('B3')->applyFromArray($tableHead);
$spreadsheet->getActiveSheet()->getStyle('B7:N7')->applyFromArray($tableNav);
//ALTURA DE CELDA
$spreadsheet->getActiveSheet()->getRowDimension(3)->setRowHeight(30);
//borde en celda
$spreadsheet->getActiveSheet()->getStyle('D5:I5')->applyFromArray($borderArray);

$id_trabajador = $_POST['id_trabajador'];

$conn = Database::getInstance();
$conn->query("SET lc_time_names = 'es_ES'");

$stmt = $conn->prepare("
    SELECT 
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
    WHERE asistencias_talleres.id_trabajador = ?
    ORDER BY asistencias_talleres.fecha DESC
");

$stmt->bind_param("i", $id_trabajador);
$stmt->execute();
$result = $stmt->get_result();

if ($result->num_rows > 0) {
    $row = 8;
    $contador = 1;
    
    while ($asistencia = $result->fetch_assoc()) {
        $spreadsheet->getActiveSheet()->setCellValue('D5', $asistencia['nombre_completo']);

        $spreadsheet->getActiveSheet()
            ->setCellValue('B' . $row, $contador)
            ->setCellValue('C' . $row, $asistencia['fecha'])
            ->setCellValue('D' . $row, $asistencia['dia'])
            ->setCellValue('E' . $row, $asistencia['taller'])
            ->setCellValue('F' . $row, $asistencia['grado'])
            ->setCellValue('G' . $row, $asistencia['seccion'])
            ->setCellValue('H' . $row, $asistencia['numero_alumnos'])
            ->setCellValue('I' . $row, $asistencia['produccion_tema'])
            ->setCellValue('J' . $row, $asistencia['hora_entrada'])
            ->setCellValue('K' . $row, $asistencia['hora_salida'])
            ->setCellValue('L' . $row, $asistencia['horas_efectivas'])
            ->setCellValue('M' . $row, $asistencia['horas_no_efectivas'])
            ->setCellValue('N' . $row, $asistencia['observaciones']);

        $style = ($row % 2 == 0) ? $evenRow : $oddRow;
        $spreadsheet->getActiveSheet()->getStyle('B' . $row . ':N' . $row)->applyFromArray($style);

        $row++;
        $contador++;
    }
}


ob_clean();
header('Content-Type: application/vnd.openxmlformats-officedocument.spreadsheetml.sheet');
header('Content-Disposition: attachment;filename="reporte.xlsx"');
header('Cache-Control: max-age=0');

$writer = IOFactory::createWriter($spreadsheet, 'Xlsx');
$writer->save('php://output');
exit;
?>