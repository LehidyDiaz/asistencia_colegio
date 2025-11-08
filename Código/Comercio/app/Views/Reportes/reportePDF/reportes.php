<?php
require '../../../Core/Database.php';
require 'vendor/autoload.php';

use Dompdf\Dompdf;
use Dompdf\Options;

$options = new Options();
$options->set('isHtml5ParserEnabled', true);
$options->set('isPhpEnabled', true);
$options->set('defaultPaperSize', 'A4'); 

$conn = Database::getInstance();
$conn->query("SET lc_time_names = 'es_ES'");

// Validate POST parameters
if($_SERVER['REQUEST_METHOD'] == 'POST'){
    $id_grado = isset($_POST['id_grado']) ? (int)$_POST['id_grado'] : null;
    $id_seccion = isset($_POST['id_seccion']) ? (int)$_POST['id_seccion'] : null;
    $id_trabajador = isset($_POST['id_trabajador']) ? (int)$_POST['id_trabajador'] : null;
    
    // Validate that all required parameters are provided
    if($id_grado === null || $id_seccion === null || $id_trabajador === null){
        die("Todos los parámetros son requeridos: id_grado, id_seccion, id_trabajador");
    }

    // Consulta actualizada para filtrar por todos los parámetros
    $stmt = $conn->prepare("
        SELECT 
            CONCAT(nombres, ' ', apellido_paterno, ' ', apellido_materno) AS nombre_completo, 
            asistencias_talleres.fecha, 
            asistencias_talleres.hora_entrada, 
            asistencias_talleres.hora_salida, 
            talleres.nombre,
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
        WHERE 
            asistencias_talleres.id_trabajador = ? AND 
            asistencias_talleres.id_grado = ? AND 
            asistencias_talleres.id_seccion = ?
        
    ");

    $stmt->bind_param("iii", $id_trabajador, $id_grado, $id_seccion);
    $stmt->execute();
    $result = $stmt->get_result();
    $logo_base64 = base64_encode(file_get_contents('img/logo-comercio.jpg'));

    $html = '<!DOCTYPE html>
    <html>
    <head>  
        <style>
        *{
         font-family: sans-serif;
         padding: 0;
         box-sizing: border-box;
        }
        @page {
            size: A4; 
            margin: 20mm; 
        }

        body{
            width: 100vw;
            height: 100vh;
            position:relative;
            margin-top: -50px; 
        }

        header{
            display: flex;
            align-items: center;
        }
        
        .conten-logo{
            width: 100%;
        }
        
        
        .text-logo{
            font-size: 10px;
            color: #424242;
            float: left;
            margin-left: -90px;
            margin-top: 30px;
        }
        
        .sub-report-tittle{
           padding-bottom: 2px;
        }
        
        .report-tittle{
            background-color: #900909;
            color: white;
            text-align: center;
            padding: 15px 0px;
            font-size: 15px;
            font-weight: bolder;
            margin: 0 auto;
            width: 100%;
            margin-top:-30px;

            
        }

        .fechaa{
            margin-left: 451px;
            margin-top: 20px;
        }

        #fecha{
        width: 120px !important; 
        }

        label{
            display: inline-block;
            font-size: 14px;
        }

        #docente{
        width: 548px;
        }

        #horaEntrada, #horaSalida{
        width:120px;
        }

        .container-hour{
        display: inline-block;
        margin-top:5px;
        }

        .hora-entrada-container{
        margin-top:-10px;
        }

        .hora-salida-container{
        margin-left:95px;
        }
        
        main{
        font-size:14px;
        }

        .taller-container{
        margin-top:15px;
        }

        #taller{
        width:240px; 
        }

        #grado, #seccion{
        width:120px; 
        }

        .seccion-container{
            margin-left: 230px;
        }

        .produccion-container{
            margin-top:12px;
        }

        #produccionTema{
            width: 450px;
        }

        #numeroAlumnos{
        width:120px; 
        }

        #horaEfectiva, #horaNoEfectiva{
            width:120px;
        }

        .hora-no-efectiva{
            margin-left:100px;
        }

        .mensaje-container{
            margin-top:20px;
        }

        #mensaje{
        width: 100vw;
        }

        .firma-container{
            margin-top:150px;
            position:absolute;
            rigth: 0; 
            margin-left: 450px;
            width: 170px;
            text-align:center;  
        }

        .firma-hr::before {
        content: "";
        width: 170px;
        height: 2px; 
        background: black;
        display: block;
        margin-top: 5px;
        margin-bottom: 10px;
        text-align:center;
        }

        input, textarea{
        padding: 3px 0 3px  10px;
        border-color: #c1bab8;
        }

        label{
        display:inline-block;
        align-items:center;
        }

        hr{
        height: 5px;
        background:  #900909;
        border: none;
        }

        .tamañoo{
        height: 200px !important; 
        }

        .formulario{    
        margin-top:-15px;
        
        }

        input{
        box-shadow: 0 4px 6px rgba(0, 0, 0, 0.1);
        
        }

        
        
        </style>
    </head>
    
    <body>';

    if ($result->num_rows > 0) {
        while ($row = $result->fetch_assoc()) {
       
        $html .= '
        <header>
            <div class="conten-logo">
                <div class="logo">
                    <img src="data:image/png;base64,' . $logo_base64 . '" alt="Logo" class="logo" width="350" height="150">
                </div>
            </div>
        </header>
        <br>
        <main>
            <div class="sub-report-tittle">
                <div class="report-tittle">
                    <h2>INFORME DE REPORTES DE LABORATORIO</h2>
                </div>
            </div>
            <br>
            <div class="formulario">
                <div class="fechaa">
                    <label for="fecha">FECHA:</label>
                    <input type="text" id="fecha" name="fecha" value="' . htmlspecialchars($row['fecha']) . '">
                </div>
                <br>
                <div class="text-container">
                    <label for="docente">DOCENTE:</label>
                    <input type="text" id="docente" name="docente" value="' . htmlspecialchars($row['nombre_completo']) . '">
                </div>
                <br>
                <div class="container-hour">
                    <div style="display: inline-block;" class="hora-entrada-container">
                        <label for="horaEntrada">HORA DE ENTRADA:</label>
                        <input type="text" id="horaEntrada" name="horaEntrada" value="' . htmlspecialchars($row['hora_entrada']) . '">
                    </div>
                    <div style="display: inline-block;" class="hora-salida-container">
                        <label for="horaSalida">HORA DE SALIDA:</label>
                        <input type="text" id="horaSalida" name="horaSalida" value="' . htmlspecialchars($row['hora_salida']) . '">
                    </div>
                </div>
                <hr>
                <div class="taller-container">
                    <label for="taller">TALLER:</label>
                    <input type="text" id="taller" name="taller" value="' . htmlspecialchars($row['nombre']) . '">
                </div>
                <br>
                <div class="container-hour">
                    <div style="display: inline-block;" class="grado-container">
                        <label for="grado">GRADO:</label>
                        <input type="text" id="grado" name="grado" value="' . htmlspecialchars($row['grado']) . '">
                    </div>
                    <div style="display: inline-block;" class="seccion-container">
                        <label for="seccion">SECCION:</label>
                        <input type="text" id="seccion" name="seccion" value="' . htmlspecialchars($row['seccion']) . '">
                    </div>
                </div>
                <div class="produccion-container">
                    <label for="produccionTema">PRODUCCIÓN DE TEMA:</label>
                    <input type="text" id="produccionTema" name="produccionTema" value="' . htmlspecialchars($row['produccion_tema']) . '">
                </div>
                
                <br>
                <div class="container-hour horasTrabajadas">
                    <div style="display: inline-block;" class="hora-efectiva-container">
                        <label for="horaEfectiva">HORA EFECTIVA:</label>
                        <input type="text" id="horaEfectiva" name="horaEfectiva" value="' . htmlspecialchars($row['horas_efectivas']) . '">
                    </div>
                    <div style="display: inline-block;" class="hora-no-efectiva">
                        <label for="horaNoEfectiva">HORA NO EFECTIVA:</label>
                        <input type="text" id="horaNoEfectiva" name="horaNoEfectiva" value="' . htmlspecialchars($row['horas_no_efectivas']) . '">
                    </div>
                </div>
                <div class="mensaje-container">
                    <label for="mensaje">OBSERVACIONES:</label><br>
                    <textarea class="tamañoo" name="mensaje" id="mensaje">' . htmlspecialchars($row['observaciones']) . '</textarea>
                </div>
            </div>
            
            
        </main>
        <div style="page-break-after: always;"></div>'
        
        ;
        }
    } else {
        $html .= '<p>No se encontraron registros para los parámetros proporcionados.</p>';
    }

    $html .= '</body></html>';

    $conn->close();

    $dompdf = new Dompdf();
    $dompdf->loadHtml($html);
    $dompdf->setPaper('A4', 'portrait');
    $dompdf->render();
    $dompdf->stream("reporte_asistencias.pdf", array("Attachment" => false));
} else {
    echo "Método de solicitud no válido. Use POST.";
}



