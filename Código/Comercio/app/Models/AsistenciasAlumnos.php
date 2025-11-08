<?php

class AsistenciasAlumnos
{
    public static function getAll()
    {
        $asistencias = array();

        $db = Database::getInstance();

        $consulta = "SELECT asa.id, asa.id_asistencia_taller,
                            UPPER(CONCAT(a.apellido_paterno,' ',a.apellido_materno,' ',a.nombres)) AS nombre_completo,
                            a.dni, asa.id_alumno,
                            asa.id_estado, asa.justificacion
                     FROM asistencias_alumnos asa
                     JOIN alumnos a ON a.id = asa.id_alumno
                    --  WHERE asa.id_asistencia_taller = ? --> Este debería ser el periodo, mandar modelo desde controlador y usar bind_param
                     ORDER BY a.apellido_paterno, a.apellido_materno;";

        $stmt = $db->prepare($consulta);

        $stmt->execute();
        
        $resultado = $stmt->get_result();

        if ($resultado) {
            while ($filas = $resultado->fetch_assoc()) {
                $asistencias[] = $filas;
            }
        }

        return $asistencias;
    }

    public static function insertAsistencias($data)
    {
        $db = Database::getInstance();

        $consulta = "INSERT INTO asistencias_alumnos (id_asistencia_taller, id_alumno, id_estado, justificacion) VALUES (?, ?, ?, ?);";

        $sentencia = $db->prepare($consulta);

        if ($sentencia === false) {
            die("Error en la preparación: " . $db->error);
        }

        $sentencia->bind_param("iiis", $data['id_asistencia_taller'], $data['id_alumno'], $data['estado'], $data['justificacion']);

        if ($sentencia->execute()) {
            // echo "<h1>Registro realizado con éxito.</h1>";
            // echo "<a href='index.php'>Regresar</a>";
            // header("Location: ../Controllers/asistencias_controller.php");
            return true;
        } else {
            echo "Error: " . $sentencia->error;
            return false;
        }
    }

    public static function modifyAsistencias($data)
    {
        $db = Database::getInstance();

        $consulta = "UPDATE asistencias_alumnos SET id_estado = ? WHERE id = ?";

        $sentencia = $db->prepare($consulta);

        if ($sentencia === false) {
            die("Error en la preparación: " . $db->error);
        }

        $sentencia->bind_param("ii", $data['estado'], $data['id']);

        if ($sentencia->execute()) {
            // header("Location: ../Controllers/asistencias_controller.php");
            echo $sentencia->error;
        } else {
            echo "Error: " . $sentencia->error;
        }
    }

    public static function deleteAsistencias($data)
    {
        $db = Database::getInstance();

        $consulta = "DELETE FROM asistencias_alumnos WHERE id = ?;";

        $sentencia = $db->prepare($consulta);

        if ($sentencia === false) {
            die("Error en la preparación: " . $db->error);
        }

        $sentencia->bind_param("i", $data['id']);

        if ($sentencia->execute()) {
            // echo "<h1>Eliminación realizada con éxito.</h1>";
            // echo "<a href='index.php'>Regresar</a>";
            // header("Location: ../Controllers/asistencias_controller.php");
        } else {
            echo "Error: " . $sentencia->error;
        }
    }
}
