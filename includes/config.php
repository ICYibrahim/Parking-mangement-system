<?php
// includes/config.php

define('DB_HOST', 'localhost');
define('DB_USER', 'root'); // default XAMPP username
define('DB_PASS', '');     // default XAMPP password
define('DB_NAME', 'parking_db');

// Create connection
$conn = new mysqli(DB_HOST, DB_USER, DB_PASS, DB_NAME);

// Check connection
if ($conn->connect_error) {
    die("Connection failed: " . $conn->connect_error);
}
?>
