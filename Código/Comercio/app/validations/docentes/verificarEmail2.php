<?php
include('../../Core/Database.php');
$conexion = Database::getInstance();
$email = $_POST['email'];
$id = $_POST['id'];

$jsonData = array();
$sql = "SELECT email FROM trabajadores WHERE email='$email' AND id != '$id'";
$result = mysqli_query($conexion, $sql);
$totalEmails = mysqli_num_rows($result);

if ($totalEmails > 0) {
    $jsonData['success'] = 1;
    $jsonData['message'] = 'El email ya existe.';
} else {
    $jsonData['success'] = 0;
    $jsonData['message'] = 'Email disponible.';
}

header('Content-type: application/json; charset=utf-8');
echo json_encode($jsonData);
?>