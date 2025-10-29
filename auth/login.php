<?php
session_start();
require_once '../includes/db.php';

$errors = [];

if ($_SERVER["REQUEST_METHOD"] == "POST") {
    $email = trim($_POST['email']);
    $password = $_POST['password'];

    // Validation
    if (empty($email) || empty($password)) {
        $errors[] = "Please fill in all fields.";
    } else {
        $stmt = $conn->prepare("SELECT id, name, email, password, role FROM users WHERE email = ?");
        $stmt->bind_param("s", $email);
        $stmt->execute();
        $stmt->store_result();

        if ($stmt->num_rows == 1) {
            $stmt->bind_result($id, $name, $email, $hashed, $role);
            $stmt->fetch();

            if (password_verify($password, $hashed)) {
                // Set session variables
                $_SESSION['user_id'] = $id;
                $_SESSION['name'] = $name;
                $_SESSION['email'] = $email;
                $_SESSION['role'] = $role;

                if ($role === 'admin') {
                    if ($email === 'admin@gmail.com' && $password === 'admin') {
                        header("Location: ../admin/admin_dashboard.php");
                        exit;
                    } else {
                        $errors[] = "Invalid admin credentials.";
                    }
                }else {
                    // Redirect to user dashboard
                    header("Location: ../user/dashboard.php");
                    exit;
                }
            } else {
                $errors[] = "Invalid password.";  // Incorrect password
            }
        } else {
            $errors[] = "No user found with this email.";  // Email not found
        }
        $stmt->close();
    }
}
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Login</title>
    <link href="../assets/css/style.css" rel="stylesheet">
</head>
<body>
    <div class="form-container">
        <h2>Login</h2>
        <?php
        if (!empty($errors)) {
            foreach ($errors as $e) {
                echo "<p class='error'>$e</p>";
            }
        }
        ?>
        <form method="POST" action="">
            <input type="email" name="email" placeholder="Email" required><br>
            <input type="password" name="password" placeholder="Password" required><br>
            <button type="submit">Login</button>
            <p>No account? <a href="register.php">Register here</a></p>
            <div class="forgot-password">
                <a href="forgot-password.php">Forgot Password?</a>
            </div>
        </form>
    </div>
</body>
</html>
