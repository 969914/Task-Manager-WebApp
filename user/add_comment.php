<?php
session_start();
require_once '../includes/db.php';

if ($_SERVER['REQUEST_METHOD'] == 'POST') {
    $task_id = $_POST['task_id'];
    $comment = $_POST['comment'];
    $user_id = $_SESSION['user_id'];

    $stmt = $conn->prepare("INSERT INTO comments (task_id, user_id, comment) VALUES (?, ?, ?)");
    $stmt->bind_param("iis", $task_id, $user_id, $comment);

    if ($stmt->execute()) {
        echo json_encode(['status' => 'success', 'message' => 'Comment added']);
    } else {
        echo json_encode(['status' => 'error', 'message' => 'Failed to add comment']);
    }
}
?>
