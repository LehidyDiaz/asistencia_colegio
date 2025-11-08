<?php
session_start(); // Start the session

session_unset(); // Unset all of the session variables
session_destroy(); // Destroy the session

header("Location: /Comercio"); // Redirect to index.php
exit(); // Exit the script to ensure no further code is executed
?>