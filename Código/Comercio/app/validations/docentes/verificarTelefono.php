<?php
include('../../Core/Database.php');
$conexion = Database::getInstance();
$telefono = $_POST['telefono'];

$jsonData = array();
$sql = "SELECT telefono FROM trabajadores WHERE telefono='$telefono'";
$result = mysqli_query($conexion, $sql);
$totalDocentes = mysqli_num_rows($result);

if ($totalDocentes > 0) {
    $jsonData['success'] = 1;
    $jsonData['message'] = 'El telefono ya existe.';
} else {
    $jsonData['success'] = 0;
    $jsonData['message'] = 'Telefono disponible.';
}

header('Content-type: application/json; charset=utf-8');
echo json_encode($jsonData);
?>