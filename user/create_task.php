<?php
session_start();
require_once '../includes/db.php';

header('Content-Type: application/json'); // Add this line

if ($_SERVER['REQUEST_METHOD'] == 'POST' && isset($_SESSION['user_id'])) {
    // Get all form data including description
    $title = $_POST['title'] ?? '';
    $description = $_POST['description'] ?? '';
    $deadline = $_POST['deadline'] ?? '';
    $priority = $_POST['priority'] ?? 'Medium';

    // Validate required fields
    if (empty($title) || empty($deadline)) {
        echo json_encode(['status' => 'error', 'message' => 'Title and deadline are required']);
        exit;
    }

    // Insert new task into database with description
    $stmt = $conn->prepare("INSERT INTO tasks (user_id, title, description, deadline, priority, status) 
                           VALUES (?, ?, ?, ?, ?, 'Pending')");
    $stmt->bind_param("sssss", $_SESSION['user_id'], $title, $description, $deadline, $priority);

    if ($stmt->execute()) {
        echo json_encode(['status' => 'success', 'message' => 'Task created successfully']);
    } else {
        echo json_encode(['status' => 'error', 'message' => 'Failed to create task: ' . $conn->error]);
    }

    $stmt->close();
    $conn->close();
} else {
    echo json_encode(['status' => 'error', 'message' => 'Invalid request']);
}
?>