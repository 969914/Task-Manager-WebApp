<?php
session_start();
require_once '../includes/db.php';

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $task_id = $_POST['task_id'];
    $status = $_POST['status'];

    // Prevent SQL Injection
    $stmt = $conn->prepare("UPDATE tasks SET status = ? WHERE id = ? AND user_id = ?");
    $stmt->bind_param("sii", $status, $task_id, $_SESSION['user_id']);

    if ($stmt->execute()) {
        echo json_encode(['status' => 'success', 'message' => 'Task marked as completed']);
    } else {
        echo json_encode(['status' => 'error', 'message' => 'Failed to update task status']);
    }
} else {
    echo json_encode(['status' => 'error', 'message' => 'Invalid request']);
}
?>
