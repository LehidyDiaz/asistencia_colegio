<?php

class AsistenciasTalleres
{
    public static function getAll()
    {
        $asistencias = array();

        $db = Database::getInstance();

        $consulta = "SELECT (SELECT COUNT(*) FROM asistencias_alumnos WHERE id_asistencia_taller = a.id AND (id_estado = 2 OR id_estado = 3)) AS numero_alumnos,
                            a.id, a.fecha, a.dia, t.nombre AS taller, CONCAT(tr.nombres,' ',tr.apellido_paterno,' ',tr.apellido_materno) AS docente,
                            g.nombre AS grado, s.nombre AS seccion, a.produccion_tema, h.hora_entrada, h.hora_salida,
                            a.horas_efectivas, a.horas_no_efectivas, a.observaciones, pe.nombre AS periodo,
                            t.id AS id_taller, tr.id AS id_docente, g.id AS id_grado, s.id AS id_seccion, pe.id AS id_periodo
                     FROM asistencias_talleres a
                     JOIN trabajadores tr ON tr.id = a.id_trabajador
                     JOIN grados g ON g.id = a.id_grado
                     JOIN secciones s ON s.id = a.id_seccion
                     JOIN horarios h ON h.id = a.id_horario
                     JOIN talleres t ON t.id = h.id_taller
                     JOIN periodos pe ON pe.id = a.id_periodo
                     ORDER BY a.fecha, h.hora_entrada;";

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

    public static function getAllByDocente($data)
    {
        $asistencias = array();

        $db = Database::getInstance();

        $consulta = "SELECT (SELECT COUNT(*) FROM asistencias_alumnos WHERE id_asistencia_taller = a.id AND (id_estado = 2 OR id_estado = 3)) AS numero_alumnos,
                            a.id, a.fecha, a.dia, t.nombre AS taller, CONCAT(tr.nombres,' ',tr.apellido_paterno,' ',tr.apellido_materno) AS docente,
                            g.nombre AS grado, s.nombre AS seccion, a.produccion_tema, a.hora_entrada, a.hora_salida, h.hora_entrada as horario_entrada, h.hora_salida as horario_salida,
                            a.horas_efectivas, a.horas_no_efectivas, a.observaciones, pe.nombre AS periodo,
                            t.id AS id_taller, tr.id AS id_docente, g.id AS id_grado, s.id AS id_seccion, pe.id AS id_periodo
                     FROM asistencias_talleres a
                     JOIN trabajadores tr ON tr.id = a.id_trabajador
                     JOIN grados g ON g.id = a.id_grado
                     JOIN secciones s ON s.id = a.id_seccion
                     JOIN horarios h ON h.id = a.id_horario
                     JOIN talleres t ON t.id = h.id_taller
                     JOIN periodos pe ON pe.id = a.id_periodo
                     WHERE a.id_trabajador = ? AND pe.nombre LIKE ?
                     ORDER BY a.fecha, a.hora_entrada;";

        $stmt = $db->prepare($consulta);

        $stmt->bind_param("is", $data['id_trabajador'], $data['periodo']);

        $stmt->execute();
        
        $resultado = $stmt->get_result();

        if ($resultado) {
            while ($filas = $resultado->fetch_assoc()) {
                $asistencias[] = $filas;
            }
        }

        return $asistencias;
    }

    public static function getAllByPeriod($periodo)
    {
        $asistencias = array();

        $db = Database::getInstance();

        $consulta = "SELECT (SELECT COUNT(*) FROM asistencias_alumnos WHERE id_asistencia_taller = a.id AND (id_estado = 2 OR id_estado = 3)) AS numero_alumnos,
                            a.id, a.fecha, a.dia, t.nombre AS taller, CONCAT(tr.nombres,' ',tr.apellido_paterno,' ',tr.apellido_materno) AS docente,
                            g.nombre AS grado, s.nombre AS seccion, a.produccion_tema, h.hora_entrada, h.hora_salida,
                            a.horas_efectivas, a.horas_no_efectivas, a.observaciones, pe.nombre AS periodo,
                            t.id AS id_taller, tr.id AS id_docente, g.id AS id_grado, s.id AS id_seccion, pe.id AS id_periodo
                     FROM asistencias_talleres a
                     JOIN talleres t ON t.id = a.id_taller
                     JOIN trabajadores tr ON tr.id = a.id_trabajador
                     JOIN grados g ON g.id = a.id_grado
                     JOIN secciones s ON s.id = a.id_seccion
                     JOIN horarios h ON h.id = a.id_horario
                     JOIN periodos pe ON pe.id = a.id_periodo
                     WHERE pe.nombre LIKE ?
                     ORDER BY a.fecha, h.hora_entrada;";

        $stmt = $db->prepare($consulta);

        $stmt->bind_param("s", $periodo);

        $stmt->execute();
        
        $resultado = $stmt->get_result();

        if ($resultado) {
            while ($filas = $resultado->fetch_assoc()) {
                $asistencias[] = $filas;
            }
        }

        return $asistencias;
    }

    public static function getAllByDocenteAndFecha($data)
    {
        $asistencias = array();

        $db = Database::getInstance();

        $consulta = "SELECT (SELECT COUNT(*) FROM asistencias_alumnos WHERE id_asistencia_taller = a.id AND (id_estado = 2 OR id_estado = 3)) AS numero_alumnos,
                            a.id, a.fecha, a.dia, t.nombre AS taller, CONCAT(tr.nombres,' ',tr.apellido_paterno,' ',tr.apellido_materno) AS docente,
                            g.nombre AS grado, s.nombre AS seccion, a.produccion_tema, h.hora_entrada, h.hora_salida,
                            a.horas_efectivas, a.horas_no_efectivas, a.observaciones, pe.nombre AS periodo,
                            t.id AS id_taller, tr.id AS id_docente, g.id AS id_grado, s.id AS id_seccion, pe.id AS id_periodo
                    FROM asistencias_talleres a
                    JOIN trabajadores tr ON tr.id = a.id_trabajador
                    JOIN grados g ON g.id = a.id_grado
                    JOIN secciones s ON s.id = a.id_seccion
                    JOIN horarios h ON h.id = a.id_horario
                    JOIN talleres t ON t.id = h.id_taller
                    JOIN periodos pe ON pe.id = a.id_periodo
                    WHERE a.id_trabajador = ? AND pe.nombre LIKE ? AND a.fecha = ?
                    ORDER BY a.fecha, h.hora_entrada;";

        $stmt = $db->prepare($consulta);

        $stmt->bind_param("iss", $data['id_trabajador'], $data['periodo'], $data['fecha']);

        $stmt->execute();
        
        $resultado = $stmt->get_result();

        if ($resultado) {
            while ($filas = $resultado->fetch_assoc()) {
                $asistencias[] = $filas;
            }
        }

        return $asistencias;
    }

    public static function insertAsistencia($data)
    {
        $db = Database::getInstance();

        $consulta = "INSERT INTO asistencias_talleres (fecha, dia, id_trabajador, id_grado, id_seccion, produccion_tema, id_horario, hora_entrada, hora_salida, horas_efectivas, horas_no_efectivas, observaciones, id_periodo) VALUES (?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?);";

        $sentencia = $db->prepare($consulta);

        if ($sentencia === false) {
            die("Error en la preparación: " . $db->error);
        }

        $sentencia->bind_param("ssiiisissiisi", $data['fecha'], $data['dia'], $data['docente'], $data['grado'], $data['seccion'], $data['produccionTema'], $data['horario'], $data['horaEntrada'], $data['horaSalida'], $data['horasEfectivas'], $data['horasNoEfectivas'], $data['observaciones'], $data['periodo']);

        if ($sentencia->execute()) {
            // echo "<h1>Registro realizado con éxito.</h1>";
            // echo "<a href='index.php'>Regresar</a>";
            // header("Location: ../Controllers/asistencias_controller.php");

            return $db->insert_id;
        } else {
            echo "Error: " . $sentencia->error;
            return false;
        }
    }

    public static function modifyAsistencia($data)
    {
        $db = Database::getInstance();

        $consulta = "UPDATE asistencias_talleres SET produccion_tema = ?, horas_efectivas = ?, horas_no_efectivas = ?, observaciones = ? WHERE id = ?;";

        $sentencia = $db->prepare($consulta);

        if ($sentencia === false) {
            die("Error en la preparación: " . $db->error);
        }

        $sentencia->bind_param("siisi", $data['produccionTema'], $data['horasEfectivas'], $data['horasNoEfectivas'], $data['observaciones'], $data['id']);

        if ($sentencia->execute()) {
            // header("Location: ../Controllers/asistencias_controller.php");
            echo $sentencia->error;
            return true;
        } else {
            echo "Error: " . $sentencia->error;
            return false;
        }
    }

    public static function deleteAsistencia($data)
    {
        $db = Database::getInstance();

        $consulta = "DELETE FROM asistencias_talleres WHERE id = ?;";

        $sentencia = $db->prepare($consulta);

        if ($sentencia === false) {
            die("Error en la preparación: " . $db->error);
        }

        $sentencia->bind_param("i", $data['id']);

        if ($sentencia->execute()) {
            // echo "<h1>Eliminación realizada con éxito.</h1>";
            // echo "<a href='index.php'>Regresar</a>";
            // header("Location: ../Controllers/asistencias_controller.php");
            return true;
        } else {
            echo "Error: " . $sentencia->error;
            return false;
        }
    }
    
    public static function getAllByDocenteWithFilters($filtros)
    {
        $asistencias = array();
        $db = Database::getInstance();

        $consulta = "SELECT (SELECT COUNT(*) FROM asistencias_alumnos WHERE id_asistencia_taller = a.id AND (id_estado = 2 OR id_estado = 3)) AS numero_alumnos,
                            a.id, a.fecha, a.dia, t.nombre AS taller, CONCAT(tr.nombres,' ',tr.apellido_paterno,' ',tr.apellido_materno) AS docente,
                            g.nombre AS grado, s.nombre AS seccion, a.produccion_tema, h.hora_entrada AS horario_entrada, h.hora_salida AS horario_salida,
                            a.horas_efectivas, a.horas_no_efectivas, a.observaciones, pe.nombre AS periodo,
                            t.id AS id_taller, tr.id AS id_docente, g.id AS id_grado, s.id AS id_seccion, pe.id AS id_periodo
                    FROM asistencias_talleres a
                    JOIN trabajadores tr ON tr.id = a.id_trabajador
                    JOIN grados g ON g.id = a.id_grado
                    JOIN secciones s ON s.id = a.id_seccion
                    JOIN horarios h ON h.id = a.id_horario
                    JOIN talleres t ON t.id = h.id_taller
                    JOIN periodos pe ON pe.id = a.id_periodo
                    WHERE a.id_trabajador = ? AND pe.nombre LIKE ?";

        if (!empty($filtros['fechaDesde']) && !empty($filtros['fechaHasta'])) {
            $consulta .= " AND a.fecha BETWEEN ? AND ?";
        }

        $consulta .= " ORDER BY a.fecha, h.hora_entrada;";

        $stmt = $db->prepare($consulta);

        if (!empty($filtros['fechaDesde']) && !empty($filtros['fechaHasta'])) {
            $stmt->bind_param("isss", 
                $filtros['id_trabajador'],
                $filtros['periodo'],
                $filtros['fechaDesde'],
                $filtros['fechaHasta']
            );
        } else {
            $stmt->bind_param("is",
                $filtros['id_trabajador'],
                $filtros['periodo']
            );
        }

        $stmt->execute();
        $resultado = $stmt->get_result();

        if ($resultado) {
            while ($filas = $resultado->fetch_assoc()) {
                $asistencias[] = $filas;
            }
        }

        return $asistencias;
    }

    public static function getAllByDocenteAndGradoSeccion($data)
    {
        $asistencias = array();

        $db = Database::getInstance();

        $consulta = "SELECT (SELECT COUNT(*) FROM asistencias_alumnos WHERE id_asistencia_taller = a.id AND (id_estado = 2 OR id_estado = 3)) AS numero_alumnos,
                            a.id, a.fecha, a.dia, t.nombre AS taller, CONCAT(tr.nombres,' ',tr.apellido_paterno,' ',tr.apellido_materno) AS docente,
                            g.nombre AS grado, s.nombre AS seccion, a.produccion_tema, h.hora_entrada AS horario_entrada, h.hora_salida AS horario_salida,
                            a.hora_entrada, a.hora_salida,
                            a.horas_efectivas, a.horas_no_efectivas, a.observaciones, pe.nombre AS periodo,
                            t.id AS id_taller, tr.id AS id_docente, g.id AS id_grado, s.id AS id_seccion, pe.id AS id_periodo
                    FROM asistencias_talleres a
                    JOIN trabajadores tr ON tr.id = a.id_trabajador
                    JOIN grados g ON g.id = a.id_grado
                    JOIN secciones s ON s.id = a.id_seccion
                    JOIN horarios h ON h.id = a.id_horario
                    JOIN talleres t ON t.id = h.id_taller
                    JOIN periodos pe ON pe.id = a.id_periodo
                    WHERE a.id_trabajador = ? AND a.id_grado = ? AND a.id_seccion = ?
                    ORDER BY a.fecha, h.hora_entrada;";

        $stmt = $db->prepare($consulta);

        $stmt->bind_param("iii", 
            $data['id_trabajador'], 
            $data['id_grado'], 
            $data['id_seccion']
        );

        $stmt->execute();
        
        $resultado = $stmt->get_result();

        if ($resultado) {
            while ($filas = $resultado->fetch_assoc()) {
                $asistencias[] = $filas;
            }
        }

        return $asistencias;
    }
}
