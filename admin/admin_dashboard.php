<?php
session_start();
require_once '../includes/db.php';
if (!isset($_SESSION['user_id']) || $_SESSION['role'] !== 'admin') {
    header("Location: ../auth/login.php");
    exit;
}

// Fetch data for cards and chart
$totalTasks = $conn->query("SELECT COUNT(*) FROM tasks")->fetch_row()[0];
$completedTasks = $conn->query("SELECT COUNT(*) FROM tasks WHERE status = 'completed'")->fetch_row()[0];
$pendingTasks = $conn->query("SELECT COUNT(*) FROM tasks WHERE status = 'pending'")->fetch_row()[0];

$priorityData = $conn->query("
    SELECT 
        SUM(priority = 'High') as high, 
        SUM(priority = 'Medium') as medium, 
        SUM(priority = 'Low') as low 
    FROM tasks
")->fetch_assoc();

// Load all users
$users = $conn->query("SELECT id, name, email FROM users WHERE role = 'user'");

// Load all tasks (with user info)
$tasks = $conn->query("
    SELECT tasks.id, tasks.title, tasks.deadline, tasks.priority, tasks.status, users.name as username
    FROM tasks
    LEFT JOIN users ON tasks.user_id = users.id
");
?>

<!DOCTYPE html>
<html>
<head>
    <title>Admin Dashboard</title>
    <link href="../assets/css/admin_dashboard.css" rel="stylesheet">
    <script src="https://cdn.jsdelivr.net/npm/chart.js"></script>
</head>
<body>
<div class="sidebar">
    <h3>Welcome to Admin Dashboard</h3>
    <a href="#" onclick="showSection('users')" class="active">View Users</a>
    <a href="#" onclick="showSection('tasks')">View Tasks</a>
    <a href="../auth/logout.php" class="logout-btn">Logout</a>
</div>

<div class="main">
    <h2>Hello, <?= htmlspecialchars($_SESSION['name']) ?> 👋</h2>

    <!-- Summary Cards -->
    <div class="card-box">
        <div class="card">Total Tasks: <strong><?= $totalTasks ?></strong></div>
        <div class="card">Completed: <strong><?= $completedTasks ?></strong></div>
        <div class="card">Pending: <strong><?= $pendingTasks ?></strong></div>
    </div>

    <!-- Chart -->
    <div id="chart-container">
        <canvas id="priorityChart"></canvas>
    </div>

    <!-- Users Section -->
    <div class="dynamic-section" id="section-users">
        <h4>All Users</h4>
        <table>
            <thead><tr><th>Name</th><th>Email</th><th>Actions</th></tr></thead>
            <tbody>
                <?php while($user = $users->fetch_assoc()): ?>
                    <tr>
                        <td><?= htmlspecialchars($user['name']) ?></td>
                        <td><?= htmlspecialchars($user['email']) ?></td>
                        <td>
                            <form action="remove_user.php" method="POST" style="display:inline;">
                                <input type="hidden" name="user_id" value="<?= $user['id'] ?>">
                                <button type="submit" class="btn btn-danger btn-sm">Remove</button>
                            </form>
                        </td>
                    </tr>
                <?php endwhile; ?>
            </tbody>
        </table>
    </div>

    <!-- Tasks Section -->
    <div class="dynamic-section" id="section-tasks" style="display:none;">
        <h4>All Tasks</h4>
        <table>
            <thead><tr><th>Title</th><th>User</th><th>Deadline</th><th>Priority</th><th>Status</th><th>Action</th></tr></thead>
            <tbody>
                <?php while($task = $tasks->fetch_assoc()): ?>
                    <tr>
                        <td><?= htmlspecialchars($task['title']) ?></td>
                        <td><?= htmlspecialchars($task['username']) ?? 'Unknown' ?></td>
                        <td><?= htmlspecialchars($task['deadline']) ?></td>
                        <td><?= htmlspecialchars($task['priority']) ?></td>
                        <td><?= htmlspecialchars($task['status']) ?></td>
                        <td>
                            <form action="delete_task.php" method="POST" style="display:inline;">
                                <input type="hidden" name="task_id" value="<?= $task['id'] ?>">
                                <button type="submit" class="btn btn-danger btn-sm">Delete</button>
                            </form>
                        </td>
                    </tr>
                <?php endwhile; ?>
            </tbody>
        </table>
    </div>
</div>

<script>
function showSection(section) {
    document.getElementById('section-users').style.display = section === 'users' ? 'block' : 'none';
    document.getElementById('section-tasks').style.display = section === 'tasks' ? 'block' : 'none';

    document.querySelectorAll('.sidebar a').forEach(el => el.classList.remove('active'));
    const index = section === 'users' ? 0 : 1;
    document.querySelectorAll('.sidebar a')[index].classList.add('active');
}

const ctx = document.getElementById('priorityChart').getContext('2d');
new Chart(ctx, {
    type: 'bar',
    data: {
        labels: ['High', 'Medium', 'Low'],
        datasets: [{
            label: 'Tasks by Priority',
            data: [<?= $priorityData['high'] ?>, <?= $priorityData['medium'] ?>, <?= $priorityData['low'] ?>],
            backgroundColor: ['#dc3545', '#ffc107', '#198754']
        }]
    }
});
</script>
</body>
</html>
