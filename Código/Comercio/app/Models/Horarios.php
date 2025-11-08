<?php

class Horarios
{
    public static function getAll()
    {
        $horarios = array();

        $db = Database::getInstance();

        $consulta = "SELECT h.id, g.nombre AS grado, s.nombre AS seccion, h.hora_entrada, h.hora_salida,
		                    g.id AS id_grado, s.id AS id_seccion, pe.nombre AS periodo
                     FROM horarios h
                     JOIN grados g ON g.id = h.id_grado
                     JOIN secciones s ON s.id = h.id_seccion
                     JOIN periodos pe ON pe.id = h.id_periodo
                     ORDER BY g.id, g.nombre, s.nombre;";

        $stmt = $db->prepare($consulta);

        $stmt->execute();
        
        $resultado = $stmt->get_result();

        if ($resultado) {
            while ($filas = $resultado->fetch_assoc()) {
                $horarios[] = $filas;
            }
        }

        return $horarios;
    }

    public static function getByPeriod($period)
    {
        $horarios = array();

        // $period = Periodos::getIdByYear($period);

        $db = Database::getInstance();

        $consulta = "SELECT h.id, g.nombre AS grado, s.nombre AS seccion, h.hora_entrada, h.hora_salida,
		                    g.id AS id_grado, s.id AS id_seccion, pe.nombre AS periodo, 
                            h.id_taller, t.nombre as taller
                     FROM horarios h
                     JOIN grados g ON g.id = h.id_grado
                     JOIN secciones s ON s.id = h.id_seccion
                     JOIN periodos pe ON pe.id = h.id_periodo
                     JOIN talleres t ON t.id = h.id_taller
                     WHERE pe.nombre LIKE ?
                     ORDER BY g.id, g.nombre, s.nombre;";

        $stmt = $db->prepare($consulta);

        if ($stmt === false) {
            die("Error en la preparación: " . $db->error);
        }

        $stmt->bind_param('i', $period);

        $stmt->execute();
        
        $resultado = $stmt->get_result();

        if ($resultado) {
            while ($filas = $resultado->fetch_assoc()) {
                $horarios[] = $filas;
            }
        }

        return $horarios;
    }

    public static function getByGradoSeccion($data)
    {
        $db = Database::getInstance();

        $consulta = "SELECT h.id, g.nombre AS grado, s.nombre AS seccion, h.hora_entrada, h.hora_salida,
		                    g.id AS id_grado, s.id AS id_seccion, pe.nombre AS periodo, 
                            h.id_taller, t.nombre as taller
                     FROM horarios h
                     JOIN grados g ON g.id = h.id_grado
                     JOIN secciones s ON s.id = h.id_seccion
                     JOIN periodos pe ON pe.id = h.id_periodo
                     JOIN talleres t ON t.id = h.id_taller
                     WHERE pe.nombre LIKE ?
                        AND h.id_grado = ?
                        AND h.id_seccion = ?
                     ORDER BY g.id, g.nombre, s.nombre;";

        $sentencia = $db->prepare($consulta);

        if ($sentencia === false) {
            die("Error en la preparación: " . $db->error . "<br>" . $consulta);
        }

        $sentencia->bind_param("iii", $data['periodo'], $data['grado'], $data['seccion']);

        if ($sentencia->execute()) {
            return $sentencia->get_result();
        } else {
            echo "Error: " . $sentencia->error . "<br>" . $consulta;
            return false;
        }
    }

    public static function isInDatabase($data)
    {
        $db = Database::getInstance();

        $consulta = 'SELECT * FROM horarios WHERE (id_grado = ? AND id_seccion = ?) AND id_periodo = ?';

        $sentencia = $db->prepare($consulta);

        if ($sentencia === false) {
            die("Error en la preparación: " . $db->error);
        }

        $sentencia->bind_param("iii", $data['grado'], $data['seccion'], $data['periodo']);

        $sentencia->execute();

        $resultado = $sentencia->get_result();

        if ($resultado->num_rows > 0) {   
            // echo "El horario ya existe.";
            return true;
        } else {
            return false;
        }
    }

    public static function insertHorario($data)
    {
        $db = Database::getInstance();

        $consulta = "INSERT INTO horarios (id_grado, id_seccion, hora_entrada, hora_salida, id_periodo, id_taller) VALUES (?, ?, ?, ?, ?, ?)";  

        $sentencia = $db->prepare($consulta);

        if ($sentencia === false) {
            die("Error en la preparación: " . $db->error);
        }

        $sentencia->bind_param("iissii", $data['grado'], $data['seccion'], $data['horaEntrada'], $data['horaSalida'], $data['periodo'], $data['taller']);

        if ($sentencia->execute()) {
            // echo "<h1>Registro realizado con éxito.</h1>";
            // echo "<a href='../Views/horarios.php'>Regresar</a>";
            // header("Location: ../Controllers/horarios_controller.php");
            return true;
        } else {
            echo "Error: " . $sentencia->error;
            return false;
        }
    }

    public static function modifyHorario($data)
    {
        $db = Database::getInstance();

        $consulta = "UPDATE horarios SET hora_entrada = ?, hora_salida = ?, id_taller = ? WHERE id = ?";

        $sentencia = $db->prepare($consulta);

        if ($sentencia === false) {
            die("Error en la preparación: " . $db->error);
        }

        $sentencia->bind_param("ssii", $data['horaEntrada'], $data['horaSalida'], $data['taller'], $data['id']);

        if ($sentencia->execute()) {
            // echo "<h1>Modificación realizada con éxito.</h1>";
            // echo "<a href='../Views/horarios.php'>Regresar</a>";
            // header("Location: ../Controllers/horarios_controller.php");
            return true;
        } else {
            echo "Error: " . $sentencia->error;
            return false;
        }
    }

    public static function deleteHorario($data)
    {
        $db = Database::getInstance();

        $consulta = "DELETE FROM horarios WHERE id = ?";

        $sentencia = $db->prepare($consulta);

        if ($sentencia === false) {
            die("Error en la preparación: " . $db->error);
        }

        $sentencia->bind_param("i", $data['id']);

        if ($sentencia->execute()) {
            // echo "<h1>Registro realizado con éxito.</h1>";
            // echo "<a href='../Views/horarios.php'>Regresar</a>";
            // header("Location: ../Controllers/horarios_controller.php");
            return true;
        } else {
            echo "Error: " . $sentencia->error;
            return false;
        }
    }
}