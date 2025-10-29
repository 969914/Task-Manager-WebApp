<?php
// Simple test script to verify DB connection using includes/db.php
require_once __DIR__ . '/db.php';

if ($conn && !$conn->connect_error) {
    echo "DB connection successful. MySQL server version: " . $conn->server_info . PHP_EOL;
    $conn->close();
    exit(0);
} else {
    echo "DB connection failed: ";
    if (isset($conn->connect_error)) {
        echo $conn->connect_error . PHP_EOL;
    }
    exit(1);
}

?>
