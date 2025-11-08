    <?php

    class Trabajadores
    {
        public static function getByUser($usuario)
        {
            $db = Database::getInstance();

            $consulta = "SELECT t.id, t.nombres, t.apellido_paterno, t.apellido_materno 
                FROM usuarios u
                JOIN trabajadores t
                ON u.id_trabajador = t.id
                WHERE u.usuario = ?";

            $stmt = $db->prepare($consulta);

            $stmt->bind_param("s", $usuario);
            $stmt->execute();
            $result = $stmt->get_result();

            if ($result) {
                $row = $result->fetch_assoc();
                $id_trabajador = $row['id'];
                $nombres = $row['nombres'];
                $apellidoPaterno = $row['apellido_paterno'];
                $apellidoMaterno = $row['apellido_materno'];
            }

            return [
                'id_trabajador' => $id_trabajador,
                'nombres' => $nombres,
                'apellidoPaterno' => $apellidoPaterno,
                'apellidoMaterno' => $apellidoMaterno
            ];
        }

        public static function getAllByUser($usuario)
        {
            $db = Database::getInstance();

            $consulta = "SELECT u.*, t.*
                FROM usuarios u
                JOIN trabajadores t ON u.id_trabajador = t.id
                WHERE u.usuario = ?;";

            $stmt = $db->prepare($consulta);

            $stmt->bind_param("s", $usuario);
            $stmt->execute();
            $result = $stmt->get_result();

            if ($result) {
                while ($filas = $result->fetch_assoc()) {
                    $datos = $filas;
                }
            }

            return $datos;
        }

        public static function getCantidadDocentes()
        {
            $db = Database::getInstance();

            $consulta = "SELECT COUNT(*) FROM trabajadores WHERE id_rol = 2 AND deshabilitado = 0;";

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

        public static function getCantidadAdmins()
        {
            $db = Database::getInstance();

            $consulta = "SELECT COUNT(*) FROM trabajadores WHERE id_rol = 1 AND deshabilitado = 0;";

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
    }