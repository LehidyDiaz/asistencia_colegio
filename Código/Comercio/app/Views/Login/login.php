<?php
session_start();
require_once '../../Core/Database.php';
require_once '../../Models/Usuarios.php';

$db = Database::getInstance();

// $modulo = $_POST['modulo'] ?? '';
$usuario = $_POST['usuario'] ?? '';
$contrasena = $_POST['contrasena'] ?? '';

if (empty($usuario) || empty($contrasena)) {
    echo "Todos los campos son obligatorios.";
    exit();
}

$stmt = $db->prepare("
    SELECT u.id, u.usuario, t.id AS id_trabajador, t.id_rol, u.contrasena 
    FROM usuarios u
    JOIN trabajadores t ON u.id_trabajador = t.id
    WHERE u.usuario = ? AND u.deshabilitado = 0
");
$stmt->bind_param("s", $usuario);
$stmt->execute();
$result = $stmt->get_result();

if ($result->num_rows > 0) {
    $user = $result->fetch_assoc();

    if (!password_verify($contrasena, $user['contrasena'])) {
        // echo "Contraseña incorrecta.";
        echo json_encode(['status' => 'error', 'message' => 'Contraseña incorrecta.']);
        exit();
    }

    $id_rol = $user['id_rol'];
    $_SESSION['usuario'] = $usuario;
    $_SESSION['id_rol'] = $id_rol;
    $_SESSION['id_trabajador'] = $user['id_trabajador'];
    $_SESSION['id_usuario'] = $user['id'];

    echo json_encode(['status' => 'success', 'message' => '¡Inicio de sesión exitoso!', 'redirect' => '../Home']);

    // header("Location: ../Home");
    // exit();
} else {
    // $error_message = "El usuario no existe.";
    echo json_encode(['status' => 'error', 'message' => 'El usuario no existe.']);
}

$stmt->close();
$db->close();


if (!empty($error_message)) {
    echo "<p style='color: red;'>$error_message</p>";
}

?>
