<?php

class Alumnos
{
    public static function getAll()
    {
        $alumnos = array();

        $db = Database::getInstance();

        $consulta = "SELECT a.id, a.dni, a.id_grado, a.id_seccion, g.nombre AS grado, s.nombre AS seccion,
                            UPPER(CONCAT(a.apellido_paterno,' ',a.apellido_materno,' ',a.nombres)) AS nombre_completo
                     FROM alumnos a
                     JOIN grados g ON g.id = a.id_grado
                     JOIN secciones s ON s.id = a.id_seccion
                     ORDER BY apellido_paterno, apellido_materno;";

        $stmt = $db->prepare($consulta);

        $stmt->execute();
        
        $resultado = $stmt->get_result();

        if ($resultado) {
            while ($filas = $resultado->fetch_assoc()) {
                $alumnos[] = $filas;
            }
        }

        return $alumnos;
    }

    public static function getByPeriod($period)
    {
        $alumnos = array();

        $db = Database::getInstance();

        $consulta = "SELECT a.id, a.dni, a.id_grado, a.id_seccion, g.nombre AS grado, s.nombre AS seccion,
                            UPPER(CONCAT(a.apellido_paterno,' ',a.apellido_materno,' ',a.nombres)) AS nombre_completo
                     FROM alumnos a
                     JOIN grados g ON g.id = a.id_grado
                     JOIN secciones s ON s.id = a.id_seccion
                     JOIN periodos pe ON pe.id = a.id_periodo
                     WHERE pe.nombre LIKE ?
                     ORDER BY apellido_paterno, apellido_materno;";

        $stmt = $db->prepare($consulta);

        if ($stmt === false) {
            die("Error en la preparación: " . $db->error);
        }

        $stmt->bind_param('i', $period);

        $stmt->execute();
        
        $resultado = $stmt->get_result();

        if ($resultado) {
            while ($filas = $resultado->fetch_assoc()) {
                $alumnos[] = $filas;
            }
        }

        return $alumnos;
    }

    public static function getAllEnabled()
    {
        $alumnos = array();

        $db = Database::getInstance();

        $consulta = "SELECT a.id, a.dni, a.nombres, a.apellido_paterno, a.apellido_materno, a.sexo, a.fecha_nacimiento,
		                    a.tiene_discapacidad, a.id_tipo_seguro, a.id_grado, a.id_seccion, g.nombre AS grado, s.nombre AS seccion,
                            UPPER(CONCAT(a.apellido_paterno,' ',a.apellido_materno,' ',a.nombres)) AS nombre_completo,
                            ts.nombre AS tipo_seguro
                     FROM alumnos a
                     JOIN grados g ON g.id = a.id_grado
                     JOIN secciones s ON s.id = a.id_seccion
                     JOIN tipos_seguro ts ON ts.id = a.id_tipo_seguro
                     WHERE a.deshabilitado = 0
                     ORDER BY id_grado, id_seccion, apellido_paterno, apellido_materno;";

        $stmt = $db->prepare($consulta);

        if ($stmt === false) {
            die("Error en la preparación: " . $db->error);
        }

        $stmt->execute();
        
        $resultado = $stmt->get_result();

        if ($resultado) {
            while ($filas = $resultado->fetch_assoc()) {
                $alumnos[] = $filas;
            }
        }

        return $alumnos;
    }

    public static function getAllDisabled()
    {
        $alumnos = array();

        $db = Database::getInstance();

        $consulta = "SELECT a.id, a.dni, a.nombres, a.apellido_paterno, a.apellido_materno, a.sexo, a.fecha_nacimiento,
		                    a.tiene_discapacidad, a.id_tipo_seguro, a.id_grado, a.id_seccion, g.nombre AS grado, s.nombre AS seccion,
                            UPPER(CONCAT(a.apellido_paterno,' ',a.apellido_materno,' ',a.nombres)) AS nombre_completo,
                            ts.nombre AS tipo_seguro
                     FROM alumnos a
                     JOIN grados g ON g.id = a.id_grado
                     JOIN secciones s ON s.id = a.id_seccion
                     JOIN tipos_seguro ts ON ts.id = a.id_tipo_seguro
                     WHERE a.deshabilitado = 1
                     ORDER BY id_grado, id_seccion, apellido_paterno, apellido_materno;";

        $stmt = $db->prepare($consulta);

        if ($stmt === false) {
            die("Error en la preparación: " . $db->error);
        }

        $stmt->execute();
        
        $resultado = $stmt->get_result();

        if ($resultado) {
            while ($filas = $resultado->fetch_assoc()) {
                $alumnos[] = $filas;
            }
        }

        return $alumnos;
    }

    public static function getByGradoSeccionEnabled($grado, $seccion)
    {
        $db = Database::getInstance();

        $consulta = "SELECT a.id, a.dni, a.nombres, a.apellido_paterno, a.apellido_materno, a.sexo, a.fecha_nacimiento,
		                    a.tiene_discapacidad, a.id_tipo_seguro, a.id_grado, a.id_seccion, g.nombre AS grado, s.nombre AS seccion,
                            UPPER(CONCAT(a.apellido_paterno,' ',a.apellido_materno,' ',a.nombres)) AS nombre_completo,
                            ts.nombre AS tipo_seguro
                     FROM alumnos a
                     JOIN grados g ON g.id = a.id_grado
                     JOIN secciones s ON s.id = a.id_seccion
                     JOIN tipos_seguro ts ON ts.id = a.id_tipo_seguro
                     WHERE a.deshabilitado = 0 
                       AND a.id_grado = ?
                       AND a.id_seccion = ?
                     ORDER BY id_grado, id_seccion, apellido_paterno, apellido_materno;";

        $sentencia = $db->prepare($consulta);

        if ($sentencia === false) {
            die("Error en la preparación: " . $db->error . "<br>" . $consulta);
        }

        $sentencia->bind_param("ii", $grado, $seccion);

        if ($sentencia->execute()) {
            return $sentencia->get_result();
        } else {
            echo "Error: " . $sentencia->error . "<br>" . $consulta;
            return false;
        }
    }

    public static function getByGradoSeccionDisabled($grado, $seccion)
    {
        $db = Database::getInstance();

        $consulta = "SELECT a.id, a.dni, a.nombres, a.apellido_paterno, a.apellido_materno, a.sexo, a.fecha_nacimiento,
		                    a.tiene_discapacidad, a.id_tipo_seguro, a.id_grado, a.id_seccion, g.nombre AS grado, s.nombre AS seccion,
                            UPPER(CONCAT(a.apellido_paterno,' ',a.apellido_materno,' ',a.nombres)) AS nombre_completo,
                            ts.nombre AS tipo_seguro
                     FROM alumnos a
                     JOIN grados g ON g.id = a.id_grado
                     JOIN secciones s ON s.id = a.id_seccion
                     JOIN tipos_seguro ts ON ts.id = a.id_tipo_seguro
                     WHERE a.deshabilitado = 1 
                       AND a.id_grado = ?
                       AND a.id_seccion = ?
                     ORDER BY id_grado, id_seccion, apellido_paterno, apellido_materno;";

        $sentencia = $db->prepare($consulta);

        if ($sentencia === false) {
            die("Error en la preparación: " . $db->error . "<br>" . $consulta);
        }

        $sentencia->bind_param("ii", $grado, $seccion);

        if ($sentencia->execute()) {
            return $sentencia->get_result();
        } else {
            echo "Error: " . $sentencia->error . "<br>" . $consulta;
            return false;
        }
    }

    public static function insertAlumno($data)
    {
        $db = Database::getInstance();

        $consulta = "INSERT INTO alumnos (dni, nombres, apellido_paterno, apellido_materno, sexo, fecha_nacimiento, tiene_discapacidad, id_tipo_seguro, id_grado, id_seccion) VALUES (?, ?, ?, ?, ?, ?, ?, ?, ?, ?);";

        $sentencia = $db->prepare($consulta);

        if ($sentencia === false) { 
            die("Error en la preparación: " . $db->error . "<br>" . $consulta); 
        }

        $sentencia->bind_param("sssssssiii", $data['dni'], $data['nombres'], $data['apellidoPaterno'], $data['apellidoMaterno'], $data['sexo'], $data['fechaNacimiento'], $data['tieneDiscapacidad'], $data['tipoSeguro'], $data['grado'], $data['seccion']);

        if ($sentencia->execute()) {
            // return $db->insert_id;
            echo json_encode(['status' => 'success', 'message' => '¡Registro realizado con éxito!', 'redirect' => '../Home']);
            return true;
        } else {
            echo "Error: " . $sentencia->error . "<br>" . $consulta;
            echo json_encode(['status' => 'error', 'message' => 'El registro no se ha podido realizar.']);
            return false;
        }
    }

    public static function modifyAlumno($data)
    {
        $db = Database::getInstance();

        $consulta = "UPDATE alumnos SET nombres = ?, apellido_paterno = ?, apellido_materno = ?, sexo = ?, fecha_nacimiento = ?, tiene_discapacidad = ?, id_tipo_seguro = ?, id_grado = ?, id_seccion = ? WHERE id = ?";  

        $sentencia = $db->prepare($consulta);

        if ($sentencia === false) {
            die("Error en la preparación: " . $db->error . "<br>" . $consulta);
        }

        $sentencia->bind_param("ssssssiiii", $data['nombres'], $data['apellidoPaterno'], $data['apellidoMaterno'], $data['sexo'], $data['fechaNacimiento'], $data['tieneDiscapacidad'], $data['tipoSeguro'], $data['grado'], $data['seccion'], $data['id']);

        if ($sentencia->execute()) {
            return true;
        } else {
            echo "Error: " . $sentencia->error . "<br>" . $consulta;
            return false;
        }
    }

    public static function deleteAlumno($data)
    {
        $db = Database::getInstance();

        $consulta = "DELETE FROM alumnos WHERE id = ?;";

        $sentencia = $db->prepare($consulta);

        if ($sentencia === false) {
            die("Error en la preparación: " . $db->error . "<br>" . $consulta);
        }

        $sentencia->bind_param("i", $data['id']);

        if ($sentencia->execute()) {
            return true;    
        } else {
            echo "Error: " . $sentencia->error . "<br>" . $consulta;
            return false;
        }
    }

    public static function disableAlumno($data)
    {
        $db = Database::getInstance();

        $consulta = "UPDATE alumnos SET deshabilitado = 1 WHERE id = ?;";

        $sentencia = $db->prepare($consulta);

        if ($sentencia === false) {
            die("Error en la preparación: " . $db->error . "<br>" . $consulta);
        }

        $sentencia->bind_param("i", $data['id']);

        if ($sentencia->execute()) {
            return true;    
        } else {
            echo "Error: " . $sentencia->error . "<br>" . $consulta;
            return false;
        }
    }

    public static function enableAlumno($data)
    {
        $db = Database::getInstance();

        $consulta = "UPDATE alumnos SET deshabilitado = 0 WHERE id = ?;";

        $sentencia = $db->prepare($consulta);

        if ($sentencia === false) {
            die("Error en la preparación: " . $db->error . "<br>" . $consulta);
        }

        $sentencia->bind_param("i", $data['id']);

        if ($sentencia->execute()) {
            return true;    
        } else {
            echo "Error: " . $sentencia->error . "<br>" . $consulta;
            return false;
        }
    }

}