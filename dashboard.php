<?php
session_start();
include("db.php");

// SECURITY FIX: Proper access control - redirect if not authenticated
if (!isset($_SESSION['user']) || !isset($_SESSION['user_id'])) {
    header("Location: login.php");
    exit();
}
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Dashboard</title>
    <link rel="stylesheet" href="style.css">
</head>
<body>

<!-- SECURITY FIX: Escape session output to prevent XSS -->
<h2>Welcome, <?php echo htmlspecialchars($_SESSION['user'], ENT_QUOTES, 'UTF-8'); ?></h2>

<a href="add_student.php">Add Student</a> |
<a href="logout.php">Logout</a>

<h3>Student List</h3>

<table border="1">
<tr>
    <th>ID</th>
    <th>Student ID</th>
    <th>Full Name</th>
    <th>Email</th>
    <th>Course</th>
    <th>Action</th>
</tr>

<?php
// SECURITY FIX: Use prepared statement for SELECT
$stmt = mysqli_prepare($conn, "SELECT s.id, s.student_id, s.fullname, s.email, c.course_name 
                               FROM students s 
                               JOIN courses c ON s.course_id = c.id
                               ORDER BY s.id DESC");
mysqli_stmt_execute($stmt);
$result = mysqli_stmt_get_result($stmt);

while ($row = mysqli_fetch_assoc($result)) {
    // SECURITY FIX: Escape all output to prevent XSS
    echo "<tr>";
    echo "<td>" . htmlspecialchars($row['id'],         ENT_QUOTES, 'UTF-8') . "</td>";
    echo "<td>" . htmlspecialchars($row['student_id'], ENT_QUOTES, 'UTF-8') . "</td>";
    echo "<td>" . htmlspecialchars($row['fullname'],   ENT_QUOTES, 'UTF-8') . "</td>";
    echo "<td>" . htmlspecialchars($row['email'],      ENT_QUOTES, 'UTF-8') . "</td>";
    echo "<td>" . htmlspecialchars($row['course_name'],ENT_QUOTES, 'UTF-8') . "</td>";
    // SECURITY FIX: CSRF token on delete link
    echo "<td><a href=\"delete_student.php?id=" . (int)$row['id'] . "&token=" . $_SESSION['csrf_token'] . "\" 
              onclick=\"return confirm('Delete this student?')\">Delete</a></td>";
    echo "</tr>";
}
mysqli_stmt_close($stmt);
?>

</table>

</body>
</html>
<?php
// SECURITY FIX: Generate CSRF token once per session
if (empty($_SESSION['csrf_token'])) {
    $_SESSION['csrf_token'] = bin2hex(random_bytes(32));
}
?>
