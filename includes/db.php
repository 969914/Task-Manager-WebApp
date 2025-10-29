<?php
// Include the config file for database connection details
require_once 'config.php';

// Create a new connection using constants defined in config.php
$conn = new mysqli(DB_HOST, DB_USER, DB_PASS, DB_NAME);

// Check if the connection was successful
if ($conn->connect_error) {
    die("Database Connection Failed: " . $conn->connect_error);
}
?>
