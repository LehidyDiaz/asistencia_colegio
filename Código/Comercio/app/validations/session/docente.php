<?php
// Check if the session is already active before starting it
if (session_status() !== PHP_SESSION_ACTIVE) {
    session_start();
}

// Ensure the user is logged in
if ($_SESSION['id_rol'] != 2) { 
    header("Location: ../Home");
    exit();
}
?>