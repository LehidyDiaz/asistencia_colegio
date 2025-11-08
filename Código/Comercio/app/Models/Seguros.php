<?php

class Seguros
{
    public static function getAll()
    {
        $seguros = array();

        $db = Database::getInstance();

        $consulta = "SELECT *
                     FROM tipos_seguro
                     ORDER BY id;";

        $stmt = $db->prepare($consulta);

        $stmt->execute();
        
        $resultado = $stmt->get_result();

        if ($resultado) {
            while ($filas = $resultado->fetch_assoc()) {
                $seguros[] = $filas;
            }
        }

        return $seguros;
    }
}