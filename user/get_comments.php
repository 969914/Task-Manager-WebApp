<?php
session_start();
require_once '../includes/db.php';

$task_id = $_GET['task_id'] ?? 0;

$query = "SELECT c.comment, u.username AS user_name FROM comments c JOIN users u ON c.user_id = u.id WHERE c.task_id = ?";

$stmt = $conn->prepare($query);
$stmt->bind_param("i", $task_id);
$stmt->execute();
$result = $stmt->get_result();
$comments = $result->fetch_all(MYSQLI_ASSOC);

echo json_encode($comments);
?>
