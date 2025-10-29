<?php
session_start();
require_once '../includes/db.php';

if (!isset($_SESSION['user_id']) || $_SESSION['role'] !== 'user') {
    header("HTTP/1.1 401 Unauthorized");
    echo json_encode(['status' => 'error', 'message' => 'Unauthorized access']);
    exit;
}

// Get filter parameters
$status = isset($_GET['status']) ? $_GET['status'] : null;
$priority = isset($_GET['priority']) ? $_GET['priority'] : null;
$deadline = isset($_GET['deadline']) ? $_GET['deadline'] : null;

try {
    // Build the SQL query with filters
    $sql = "SELECT * FROM tasks WHERE user_id = ?";
    $types = "i";
    $params = [$_SESSION['user_id']];
    
    if ($status) {
        $sql .= " AND status = ?";
        $types .= "s";
        $params[] = $status;
    }
    
    if ($priority) {
        $sql .= " AND priority = ?";
        $types .= "s";
        $params[] = $priority;
    }
    
    if ($deadline) {
        $sql .= " AND deadline = ?";
        $types .= "s";
        $params[] = $deadline;
    }
    
    $sql .= " ORDER BY deadline ASC";
    
    $stmt = $conn->prepare($sql);
    $stmt->bind_param($types, ...$params);
    $stmt->execute();
    $result = $stmt->get_result();
    $tasks = $result->fetch_all(MYSQLI_ASSOC);
    
    header('Content-Type: application/json');
    echo json_encode($tasks);
    
} catch (Exception $e) {
    header("HTTP/1.1 500 Internal Server Error");
    echo json_encode(['status' => 'error', 'message' => 'Database error: ' . $e->getMessage()]);
}
?>