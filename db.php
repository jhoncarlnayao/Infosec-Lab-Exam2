<?php
// Secured db.php - No credentials exposed in error messages
define('DB_HOST', 'localhost');
define('DB_USER', 'root');
define('DB_PASS', '');
define('DB_NAME', 'infosec_lab_secured');

$conn = mysqli_connect(DB_HOST, DB_USER, DB_PASS, DB_NAME);

if (!$conn) {
    // SECURITY FIX: Never expose raw connection errors to user
    error_log("Database connection failed: " . mysqli_connect_error());
    die("A system error occurred. Please contact the administrator.");
}

// Set charset to prevent charset-based injection
mysqli_set_charset($conn, 'utf8mb4');
?>
