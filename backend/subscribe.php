<?php
// subscribe.php

// === CONFIGURATION ===
$servername = "localhost";
$username = "root";
$password = "";
$dbname = "AskDb";

// Error Logging
ini_set('display_errors', 0);
ini_set('log_errors', 1);
ini_set('error_log', 'php_errors.log');

// === DATABASE CONNECTION ===
$conn = new mysqli($servername, $username, $password, $dbname);
if ($conn->connect_error) {
    error_log("Connection failed: " . $conn->connect_error);
    exit("db_error");
}

// === PROCESS FORM SUBMISSION ===
if ($_SERVER['REQUEST_METHOD'] !== 'POST' || empty($_POST['email'])) {
    exit("invalid_request");
}

$email = filter_var(trim($_POST['email']), FILTER_SANITIZE_EMAIL);

if (!filter_var($email, FILTER_VALIDATE_EMAIL)) {
    exit("invalid_email");
}

// === CHECK IF ALREADY SUBSCRIBED ===
$query = "SELECT id FROM newsletter_subscribers WHERE email = ?";
$stmt = $conn->prepare($query);
if (!$stmt) {
    error_log("Prepare failed (check): " . $conn->error);
    exit("stmt_error");
}

$stmt->bind_param("s", $email);
$stmt->execute();
$stmt->store_result();

if ($stmt->num_rows > 0) {
    $stmt->close();
    $conn->close();
    exit("already subscribed");
}
$stmt->close();

// === INSERT SUBSCRIBER ===
$insert = $conn->prepare("INSERT INTO newsletter_subscribers (email) VALUES (?)");
if (!$insert) {
    error_log("Prepare failed (insert): " . $conn->error);
    exit("stmt_error");
}

$insert->bind_param("s", $email);
if ($insert->execute()) {
    echo "success";
} else {
    error_log("Insert failed: " . $insert->error);
    echo "db_error";
}

$insert->close();
$conn->close();
