<?php
// contact.php

// Database connection details
$host = "localhost";
$username = "root";
$password = "";
$database = "AskDb";

// Enable error reporting for debugging
ini_set('display_errors', 0);
ini_set('log_errors', 1);
ini_set('error_log', 'php_errors.log');

// Establish connection
$conn = new mysqli($host, $username, $password, $database);

// Check connection
if ($conn->connect_error) {
    error_log("Connection failed: " . $conn->connect_error);
    echo "db_error";
    exit;
}

// Check if POST data is set
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    // Sanitize and validate input
    $name = htmlspecialchars(trim($_POST['name']), ENT_QUOTES, 'UTF-8');
    $email = filter_var(trim($_POST['email']), FILTER_SANITIZE_EMAIL);
    $message = htmlspecialchars(trim($_POST['message']), ENT_QUOTES, 'UTF-8');

    // Validate email format
    if (!filter_var($email, FILTER_VALIDATE_EMAIL)) {
        echo "invalid_email";
        exit;
    }

    // Prepare SQL query
    $sql = "INSERT INTO contact_messages ( name, email, message) VALUES (?, ?, ?)";
    $stmt = $conn->prepare($sql);
    
    if ($stmt) {
        $stmt->bind_param("sss", $name, $email, $message);

        if ($stmt->execute()) {
            echo "success";
        } else {
            error_log("Database error: " . $stmt->error);
            echo "db_error";
        }

        $stmt->close();
    } else {
        error_log("Statement preparation failed: " . $conn->error);
        echo "stmt_error";
    }
} else {
    echo "invalid_request";
}

$conn->close();
?>