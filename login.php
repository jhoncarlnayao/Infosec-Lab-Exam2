<?php
session_start();

// SECURITY FIX: Regenerate session ID on login to prevent session fixation
session_regenerate_id(true);

include("db.php");

$error = "";

if (isset($_POST['login'])) {

    // SECURITY FIX: Validate and sanitize input
    $username = trim($_POST['username'] ?? '');
    $password = trim($_POST['password'] ?? '');

    if (empty($username) || empty($password)) {
        $error = "Username and password are required.";
    } elseif (strlen($username) > 100 || strlen($password) > 255) {
        $error = "Invalid input length.";
    } else {
        // SECURITY FIX: Use prepared statements to prevent SQL Injection
        $stmt = mysqli_prepare($conn, "SELECT id, username, password FROM users WHERE username = ?");
        mysqli_stmt_bind_param($stmt, "s", $username);
        mysqli_stmt_execute($stmt);
        $result = mysqli_stmt_get_result($stmt);

        if ($row = mysqli_fetch_assoc($result)) {
            // SECURITY FIX: Verify hashed password using password_verify()
            if (password_verify($password, $row['password'])) {
                $_SESSION['user'] = $row['username'];
                $_SESSION['user_id'] = $row['id'];
                // Regenerate session after successful authentication
                session_regenerate_id(true);
                header("Location: dashboard.php");
                exit();
            } else {
                // SECURITY FIX: Generic error message (no user enumeration)
                $error = "Invalid username or password.";
            }
        } else {
            $error = "Invalid username or password.";
        }
        mysqli_stmt_close($stmt);
    }
}
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Login</title>
    <link rel="stylesheet" href="style.css">
</head>
<body>

<div class="container">
    <h2>Admin Login</h2>

    <?php if (!empty($error)): ?>
        <!-- SECURITY FIX: Output escaped with htmlspecialchars to prevent XSS -->
        <p class="error"><?php echo htmlspecialchars($error, ENT_QUOTES, 'UTF-8'); ?></p>
    <?php endif; ?>

    <form method="POST" autocomplete="off">
        <!-- SECURITY FIX: Added maxlength constraints -->
        <input type="text"     name="username" placeholder="Username" maxlength="100" required><br>
        <input type="password" name="password" placeholder="Password" maxlength="255" required><br>
        <button name="login" type="submit">Login</button>
    </form>
</div>

</body>
</html>
