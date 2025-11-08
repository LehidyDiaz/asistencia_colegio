<?php

class Docentes
{
    public static function getAll()
    {
        $docentes = array();

        $db = Database::getInstance();

        $consulta = "SELECT * FROM trabajadores WHERE id_rol = 3;";

        $stmt = $db->prepare($consulta);

        $stmt->execute();
        
        $resultado = $stmt->get_result();

        if ($resultado) {
            while ($filas = $resultado->fetch_assoc()) {
                $docentes[] = $filas;
            }
        }

        return $docentes;
    }

    public static function getAllEnabled()
    {
        $docentes = array();

        $db = Database::getInstance();

        $consulta = "SELECT * FROM trabajadores WHERE deshabilitado = 0 AND id_rol = 2;";

        $stmt = $db->prepare($consulta);

        $stmt->execute();
        
        $resultado = $stmt->get_result();

        if ($resultado) {
            while ($filas = $resultado->fetch_assoc()) {
                $docentes[] = $filas;
            }
        }

        return $docentes;
    }

    public static function getAllDisabled()
    {
        $docentes = array();

        $db = Database::getInstance();

        $consulta = "SELECT * FROM trabajadores WHERE deshabilitado = 1 AND id_rol = 2;";

        $stmt = $db->prepare($consulta);

        $stmt->execute();
        
        $resultado = $stmt->get_result();

        if ($resultado) {
            while ($filas = $resultado->fetch_assoc()) {
                $docentes[] = $filas;
            }
        }

        return $docentes;
    }

    public static function isDniInDatabase($dni)
    {
        $db = Database::getInstance();

        $consulta = "SELECT * FROM trabajadores WHERE dni = ? AND id_rol = 3;";

        $stmt = $db->prepare($consulta);

        $stmt->bind_param("s", $dni);
        $stmt->execute();
        $result = $stmt->get_result();

        if ($result->num_rows > 0) {   
            // echo "El docente ya existe.";
            return true;
        }
    }

    public static function getByFullName($fullName)
    {
        $db = Database::getInstance();

        $consulta = "SELECT * FROM trabajadores WHERE CONCAT(nombres, ' ', apellido_paterno, ' ', apellido_materno) LIKE ?";

        $stmt = $db->prepare($consulta);

        $stmt->bind_param("s", $fullName);

        $stmt->execute();
        
        $resultado = $stmt->get_result();

        if ($resultado) {
            while ($filas = $resultado->fetch_assoc()) {
                $id = $filas['id'];
            }
        }

        return $id;
    }

    public static function insertDocente($data)
    {
        $db = Database::getInstance();

        $consulta = "INSERT INTO trabajadores (id_rol, nombres, apellido_paterno, apellido_materno, dni, telefono, email, genero, direccion, estado) VALUES (?, ?, ?, ?, ?, ?, ?, ?, ?, ?);";
        
        $sentencia = $db->prepare($consulta);
        
        if ($sentencia === false) {
            die("Error en la preparación: " . $db->error);
        }

        $sentencia->bind_param("isssssssss", $data['id_rol'], $data['nombres'], $data['apellidoPaterno'], $data['apellidoMaterno'], $data['dni'], $data['telefono'], $data['email'], $data['genero'], $data['direccion'], $data['estado']);

        if ($sentencia->execute()) {
            // echo "<h1>Registro realizado con éxito.</h1>";
            // echo "<a href='../Docentes'>Regresar</a>";
            // header("Location: ../Docentes");
            // exit();
            return $db->insert_id;
        } else {
            echo "Error al registrar docente: " . $sentencia->error . "<br>";
            return false;
        }
    }

    public static function modifyDocente($data)
    {
        $db = Database::getInstance();

        $consulta = "UPDATE trabajadores SET nombres = ?, apellido_paterno = ?, apellido_materno = ?, telefono = ?, email = ?, genero = ?, direccion = ?, estado = ? WHERE id = ?";

        $sentencia = $db->prepare($consulta);

        if ($sentencia === false) {
            die("Error en la preparación: " . $db->error);
        }

        
        $sentencia->bind_param("ssssssssi", $data['nombres'], $data['apellidoPaterno'], $data['apellidoMaterno'], $data['telefono'], $data['email'], $data['genero'], $data['direccion'], $data['estado'], $data['id']);

        if ($sentencia->execute()) {
            // echo "<h1>Modificación realizada con éxito.</h1>";
            // echo "<a href='../Docentes'>Regresar</a>";
            // header("Location: ../Docentes");
            // exit();
            return true;
        } else {
            echo "Error: " . $sentencia->error;
            return false;
        }
    }

    public static function deleteDocente($data)
    {
        $db = Database::getInstance();

        $consulta = "DELETE FROM trabajadores WHERE id = ?";

        $sentencia = $db->prepare($consulta);

        if ($sentencia === false) {
            die("Error en la preparación: " . $db->error);
        }

        $sentencia->bind_param("i", $data['id']);

        if ($sentencia->execute()) {
            return true;
        } else {
            echo "Error: " . $sentencia->error;
            return false;
        }
    }

    public static function disableDocente($data)
    {
        $db = Database::getInstance();

        $consulta = "UPDATE trabajadores SET deshabilitado = 1 WHERE id = ?";

        $sentencia = $db->prepare($consulta);

        if ($sentencia === false) {
            die("Error en la preparación: " . $db->error);
        }

        $sentencia->bind_param("i", $data['id']);

        if ($sentencia->execute()) {
            return true;
        } else {
            echo "Error: " . $sentencia->error;
            return false;
        }
    }

    public static function enableDocente($data)
    {
        $db = Database::getInstance();

        $consulta = "UPDATE trabajadores SET deshabilitado = 0 WHERE id = ?";

        $sentencia = $db->prepare($consulta);

        if ($sentencia === false) {
            die("Error en la preparación: " . $db->error);
        }

        $sentencia->bind_param("i", $data['id']);

        if ($sentencia->execute()) {
            return true;
        } else {
            echo "Error: " . $sentencia->error;
            return false;
        }
    }
}