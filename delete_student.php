<?php
session_start();
include("db.php");

// SECURITY FIX: Access control — must be authenticated
if (!isset($_SESSION['user']) || !isset($_SESSION['user_id'])) {
    header("Location: login.php");
    exit();
}

// SECURITY FIX: CSRF token validation
if (!isset($_GET['token']) || !hash_equals($_SESSION['csrf_token'], $_GET['token'])) {
    die("Invalid CSRF token. Request blocked.");
}

// SECURITY FIX: Cast to integer — prevents SQL Injection via GET parameter
$id = intval($_GET['id'] ?? 0);

if ($id > 0) {
    // SECURITY FIX: Use prepared statement
    $stmt = mysqli_prepare($conn, "DELETE FROM students WHERE id = ?");
    mysqli_stmt_bind_param($stmt, "i", $id);
    mysqli_stmt_execute($stmt);
    mysqli_stmt_close($stmt);
} else {
    // SECURITY FIX: Log invalid attempts
    error_log("Invalid delete attempt by user: " . $_SESSION['user'] . " with id: " . $_GET['id']);
}

header("Location: dashboard.php");
exit();
?>
