<?php
include 'config.php';
class Database
{
    private static $instance = null;

    public static function getInstance()
    {
        $servername = HOST;
        $username = USER;
        $password = PASSWORD;
        $database = DATABASE;

            self::$instance = new mysqli($servername, $username, $password, $database);

        if (self::$instance->connect_error) {
            die("Conexión fallida: " . self::$instance->connect_error);
        } else {
            return self::$instance;
        }
    }
}
