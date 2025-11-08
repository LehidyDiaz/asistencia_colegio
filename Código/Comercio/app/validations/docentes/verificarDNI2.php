<?php
include('../../Core/Database.php');
$conexion = Database::getInstance();
$dni = $_POST['dni'];
$id = $_POST['id'];

$jsonData = array();
$sql = "SELECT dni FROM trabajadores WHERE dni='$dni' AND id != '$id'";
$result = mysqli_query($conexion, $sql);
$totalDocentes = mysqli_num_rows($result);

if ($totalDocentes > 0) {
    $jsonData['success'] = 1;
    $jsonData['message'] = 'El DNI ya existe.';
} else {
    $jsonData['success'] = 0;
    $jsonData['message'] = 'DNI disponible.';
}

header('Content-type: application/json; charset=utf-8');
echo json_encode($jsonData);
?>