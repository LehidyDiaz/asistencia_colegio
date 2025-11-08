<?php

class Secciones
{
    public static function getAll()
    {
        $secciones = array();

        $db = Database::getInstance();

        $consulta = "SELECT * FROM secciones ORDER BY id;";

        $stmt = $db->prepare($consulta);

        $stmt->execute();
        
        $resultado = $stmt->get_result();

        if ($resultado) {
            while ($filas = $resultado->fetch_assoc()) {
                $secciones[] = $filas;
            }
        }

        return $secciones;
    }

    public static function insertSeccion($array)
    {
        $db = Database::getInstance();

        $consulta = "INSERT INTO asistencias_alumnos (id_asistencia_taller, id_alumno, presente, justificacion) VALUES (?, ?, ?, ?);";

        $sentencia = $db->prepare($consulta);

        if ($sentencia === false) {
            die("Error en la preparación: " . $db->error);
        }

        $sentencia->bind_param("iiis", $array['id_asistencia_taller'], $array['id_alumno'], $array['presente'], $array['justificacion']);

        if ($sentencia->execute()) {
            // echo "<h1>Registro realizado con éxito.</h1>";
            // echo "<a href='index.php'>Regresar</a>";
            header("Location: ../Controllers/asistencias_controller.php");
        } else {
            echo "Error: " . $sentencia->error;
        }
    }

    public static function modifySeccion($array)
    {
        $db = Database::getInstance();

        $consulta = "UPDATE asistencias_alumnos SET presente = ? WHERE id = ?";

        $sentencia = $db->prepare($consulta);

        if ($sentencia === false) {
            die("Error en la preparación: " . $db->error);
        }

        $sentencia->bind_param("ii", $array['presente'], $array['id']);

        if ($sentencia->execute()) {
            // header("Location: ../Controllers/asistencias_controller.php");
            echo $sentencia->error;
        } else {
            echo "Error: " . $sentencia->error;
        }
    }

    public static function deleteSeccion($array)
    {
        $db = Database::getInstance();

        $consulta = "DELETE FROM asistencias_alumnos WHERE id = ?;";

        $sentencia = $db->prepare($consulta);

        if ($sentencia === false) {
            die("Error en la preparación: " . $db->error);
        }

        $sentencia->bind_param("i", $array['id']);

        if ($sentencia->execute()) {
            // echo "<h1>Eliminación realizada con éxito.</h1>";
            // echo "<a href='index.php'>Regresar</a>";
            // header("Location: ../Controllers/asistencias_controller.php");
        } else {
            echo "Error: " . $sentencia->error;
        }
    }
    
}