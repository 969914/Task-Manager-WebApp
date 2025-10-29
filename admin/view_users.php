<?php
session_start();
require_once '../includes/db.php';
if (!isset($_SESSION['user_id']) || $_SESSION['role'] !== 'admin') {
    header("Location: ../auth/login.php");
    exit;
}

$result = $conn->query("SELECT id, name, email FROM users WHERE role = 'user'");
?>

<!DOCTYPE html>
<html>
<head>
    <title>All Users</title>
    <link href="../assets/css/dashboard.css" rel="stylesheet">
</head>
<body>
    <div class="dashboard-container">
        <h2>User List</h2>
        <a href="admin_dashboard.php" class="btn">← Back to Dashboard</a>
        <table>
            <tr><th>Name</th><th>Email</th><th>Actions</th></tr>
            <?php while($row = $result->fetch_assoc()): ?>
                <tr>
                    <td><?= htmlspecialchars($row['name']) ?></td>
                    <td><?= htmlspecialchars($row['email']) ?></td>
                    <td>
                        <a href="view_tasks.php?user_id=<?= $row['id'] ?>" class="btn">View Tasks</a>
                    </td>
                </tr>
            <?php endwhile; ?>
        </table>
    </div>
</body>
</html>
