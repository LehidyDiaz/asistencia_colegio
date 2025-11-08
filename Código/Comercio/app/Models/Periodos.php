<?php

class Periodos
{
    public static function getAll()
    {
        $periodos = array();

        $db = Database::getInstance();

        $consulta = "SELECT * FROM periodos;";

        $stmt = $db->prepare($consulta);

        $stmt->execute();
        
        $resultado = $stmt->get_result();

        if ($resultado) {
            while ($filas = $resultado->fetch_assoc()) {
                $periodos[] = $filas;
            }
        }

        return $periodos;
    }

    public static function getIdByYear($year)
    {
        $id = 0;

        $db = Database::getInstance();

        $consulta = "SELECT id FROM periodos WHERE nombre LIKE ?;";

        $stmt = $db->prepare($consulta);
        
        $stmt->bind_param('s', $year);

        $stmt->execute();
        
        $resultado = $stmt->get_result();

        if ($resultado->num_rows > 0) {
            while ($filas = $resultado->fetch_assoc()) {
                $id = $filas['id'];
            }
        } else {
            $id = Periodos::insertPeriodo(['periodo' => $year]);
        }

        return $id;
    }

    public static function isInDatabase($data)
    {
        $db = Database::getInstance();

        $consulta = 'SELECT * FROM periodos WHERE id = ?';

        $sentencia = $db->prepare($consulta);

        if ($sentencia === false) {
            die("Error en la preparación: " . $db->error);
        }

        $sentencia->bind_param("i", $data['id_periodo']);

        $sentencia->execute();

        $resultado = $sentencia->get_result();

        if ($resultado->num_rows > 0) {   
            // echo "El horario ya existe.";
            return true;
        } else {
            return false;
        }
    }

    public static function insertPeriodo($data)
    {
        $db = Database::getInstance();

        $consulta = "INSERT INTO periodos (nombre) VALUES (?)";

        $sentencia = $db->prepare($consulta);

        if ($sentencia === false) {
            die("Error en la preparación: " . $db->error);
        }

        $sentencia->bind_param("s", $data['periodo']);

        if ($sentencia->execute()) {
            // echo "<h1>Registro realizado con éxito.</h1>";
            // echo "<a href='../Views/horarios.php'>Regresar</a>";
            // header("Location: ../Controllers/horarios_controller.php");
            return $db->insert_id;
        } else {
            echo "Error: " . $sentencia->error;
        }
    }
}