<head>
    <!-- Bootstrap CSS -->
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.1.3/dist/css/bootstrap.min.css" rel="stylesheet">
</head>

<?php
session_start();

// Check if the user is already logged in, redirect to appropriate dashboard
if (isset($_SESSION['user_id'])) {
    // Check if the user is admin
    if ($_SESSION['role'] == 'admin') {
        header("Location: admin/dashboard.php");
    } else {
        header("Location: user/dashboard.php");
    }
    exit();
}
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Task Collaboration App</title>
    <link rel="stylesheet" href="assets/css/style.css">
</head>
<body>
    <div class="container">
        <h1>Welcome to Task Collaboration App</h1>
        <p>Manage your tasks with ease</p>

        <div class="options">
            <a href="auth/register.php" class="btn">Register</a>
            <a href="auth/login.php" class="btn">Login</a>
        </div>
    </div>
</body>
</html>
