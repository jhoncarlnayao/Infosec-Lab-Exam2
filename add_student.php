<?php
session_start();
include("db.php");

// SECURITY FIX: Access control - must be logged in
if (!isset($_SESSION['user']) || !isset($_SESSION['user_id'])) {
    header("Location: login.php");
    exit();
}

// Generate CSRF token if not exists
if (empty($_SESSION['csrf_token'])) {
    $_SESSION['csrf_token'] = bin2hex(random_bytes(32));
}

$error = "";
$success = "";

if (isset($_POST['add'])) {

    // SECURITY FIX: CSRF token validation
    if (!isset($_POST['csrf_token']) || !hash_equals($_SESSION['csrf_token'], $_POST['csrf_token'])) {
        die("Invalid CSRF token. Request blocked.");
    }

    // SECURITY FIX: Input validation
    $student_id  = trim($_POST['student_id']  ?? '');
    $fullname    = trim($_POST['fullname']    ?? '');
    $email       = trim($_POST['email']       ?? '');
    $course_id   = intval($_POST['course_id'] ?? 0);

    if (empty($student_id) || empty($fullname) || empty($email) || $course_id <= 0) {
        $error = "All fields are required.";
    } elseif (!filter_var($email, FILTER_VALIDATE_EMAIL)) {
        $error = "Invalid email format.";
    } elseif (strlen($student_id) > 50 || strlen($fullname) > 100) {
        $error = "Input exceeds maximum length.";
    } else {
        // SECURITY FIX: Use prepared statement — no SQL Injection possible
        // SECURITY FIX: Normalized — course_id FK references courses table (no redundancy)
        $stmt = mysqli_prepare($conn, "INSERT INTO students (student_id, fullname, email, course_id) VALUES (?, ?, ?, ?)");
        mysqli_stmt_bind_param($stmt, "sssi", $student_id, $fullname, $email, $course_id);

        if (mysqli_stmt_execute($stmt)) {
            header("Location: dashboard.php");
            exit();
        } else {
            error_log("Insert error: " . mysqli_error($conn));
            $error = "An error occurred while adding the student.";
        }
        mysqli_stmt_close($stmt);
    }
}

// Fetch available courses for dropdown
$courses_result = mysqli_query($conn, "SELECT id, course_name FROM courses ORDER BY course_name");
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Add Student</title>
    <link rel="stylesheet" href="style.css">
</head>
<body>

<div class="container">
<h2>Add Student</h2>

<?php if (!empty($error)): ?>
    <p class="error"><?php echo htmlspecialchars($error, ENT_QUOTES, 'UTF-8'); ?></p>
<?php endif; ?>

<form method="POST">
    <!-- SECURITY FIX: CSRF hidden token -->
    <input type="hidden" name="csrf_token" value="<?php echo htmlspecialchars($_SESSION['csrf_token'], ENT_QUOTES, 'UTF-8'); ?>">

    Student ID: <input type="text"  name="student_id" maxlength="50"  required><br>
    Full Name:  <input type="text"  name="fullname"   maxlength="100" required><br>
    Email:      <input type="email" name="email"       maxlength="100" required><br>

    <!-- SECURITY FIX: Normalized — course selected from dropdown, not free-text -->
    Course:
    <select name="course_id" required>
        <option value="">-- Select Course --</option>
        <?php while ($c = mysqli_fetch_assoc($courses_result)): ?>
            <option value="<?php echo (int)$c['id']; ?>">
                <?php echo htmlspecialchars($c['course_name'], ENT_QUOTES, 'UTF-8'); ?>
            </option>
        <?php endwhile; ?>
    </select><br>

    <button name="add" type="submit">Add Student</button>
    <a href="dashboard.php">Cancel</a>
</form>
</div>

</body>
</html>
