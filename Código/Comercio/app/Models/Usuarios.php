<?php

class Usuarios
{
    public static function getCantidad()
    {
        $db = Database::getInstance();

        $consulta = "SELECT COUNT(*) FROM usuarios WHERE deshabilitado = 0";

        $stmt = $db->prepare($consulta);

        $stmt->execute();
        
        $resultado = $stmt->get_result();

        if ($resultado) {
            while ($filas = $resultado->fetch_assoc()) {
                $cantidad = $filas['COUNT(*)'];
            }
        }

        return $cantidad;
    }

    public static function insertUser($data)
    {
        $db = Database::getInstance();

        $consulta = "INSERT INTO usuarios (usuario, contrasena, id_trabajador) VALUES (?, ?, ?);";

        $sentencia = $db->prepare($consulta);

        if ($sentencia === false) {
            die("Error en la preparación: " . $db->error);
        }

        $sentencia->bind_param("ssi", $data['usuario'], $data['contrasena'], $data['id_trabajador']);

        if ($sentencia->execute()) {
            // echo "<h1>Registro realizado con éxito.</h1>";
            // echo "<a href='../Login/logout.php'>Regresar</a>";
            // header("Location: ../Login/logout.php");
            // exit();
        } else {
            echo "Error: " . $sentencia->error . "<br>";
        }
    }

    public static function modifyUserPassword($data)
    {
        $db = Database::getInstance();

        $consulta = "UPDATE usuarios SET contrasena = ? WHERE id = ?";

        $sentencia = $db->prepare($consulta);

        if ($sentencia === false) {
            die("Error en la preparación: " . $db->error);
        }

        
        $sentencia->bind_param("si", $data['contrasena'], $data['id']); 

        if ($sentencia->execute()) {
            // echo "<h1>Modificación realizada con éxito.</h1>";
            // echo "<a href='../Login/logout.php'>Regresar</a>";
            // header("Location: ../Login/logout.php");
            // exit();
        } else {
            echo "Error: " . $sentencia->error;
        }
    }

    public static function deleteUser($data)
    {
        $db = Database::getInstance();

        $consulta = "DELETE FROM usuarios WHERE id_trabajador = ?";

        $sentencia = $db->prepare($consulta);

        if ($sentencia === false) {
            die("Error en la preparación: " . $db->error);
        }

        $sentencia->bind_param("i", $data['id_trabajador']);

        if ($sentencia->execute()) {
            return true;
        } else {
            echo "Error: " . $sentencia->error;
            return false;
        }
    }

    public static function disableUser($data)
    {
        $db = Database::getInstance();

        $consulta = "UPDATE usuarios SET deshabilitado = 1 WHERE id_trabajador = ?";

        $sentencia = $db->prepare($consulta);

        if ($sentencia === false) {
            die("Error en la preparación: " . $db->error);
        }

        $sentencia->bind_param("i", $data['id_trabajador']);

        if ($sentencia->execute()) {
            return true;
        } else {
            echo "Error: " . $sentencia->error;
            return false;
        }
    }

    public static function enableUser($data)
    {
        $db = Database::getInstance();

        $consulta = "UPDATE usuarios SET deshabilitado = 0 WHERE id_trabajador = ?";

        $sentencia = $db->prepare($consulta);

        if ($sentencia === false) {
            die("Error en la preparación: " . $db->error);
        }

        $sentencia->bind_param("i", $data['id_trabajador']);

        if ($sentencia->execute()) {
            return true;
        } else {
            echo "Error: " . $sentencia->error;
            return false;
        }
    }

    public static function createUser($data)
    {
        $db = Database::getInstance();

        $consulta = "INSERT INTO usuarios (usuario, contrasena, id_trabajador) VALUES (?, ?, ?);";

        $sentencia = $db->prepare($consulta);

        if ($sentencia === false) {
            die("Error en la preparación: " . $db->error);
        }

        $sentencia->bind_param("ssi", $data['usuario'], $data['contrasena'], $data['id_trabajador']);

        if ($sentencia->execute()) {
            // echo "<h1>Registro realizado con éxito.</h1>";
            // echo "<a href='../Login/logout.php'>Regresar</a>";
            // header("Location: ../Login/logout.php");
            // exit();
        } else {
            echo "Error: " . $sentencia->error . "<br>";
        }
    }

    // public static function setCurrentUserId($current_user_id)
    // {
    //     $db = Database::getInstance();

    //     $set_user_id_sql = "SET @current_user_id = ?";
    //     $set_stmt = $db->prepare($set_user_id_sql);
    //     $set_stmt->bind_param("i", $current_user_id);
    //     if ($set_stmt->execute()) {

    //     } else {
    //         echo "Error current_user_id: " . $set_stmt->error;
    //     }
    //     $set_stmt->close();
    // }
}