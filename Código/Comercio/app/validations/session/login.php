<?php
// Check if the session is already active before starting it
if (session_status() !== PHP_SESSION_ACTIVE) {
    session_start();
}

// Ensure the user is logged in
if (isset($_SESSION["usuario"])) { 
    header("Location: /comercio/app/views/Home");
    exit();
}
?>