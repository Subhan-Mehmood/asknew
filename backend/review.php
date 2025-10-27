<?php
$servername = "localhost";
$username = "root";
$password = "";
$dbname = "AskDb";

$conn = new mysqli($servername, $username, $password, $dbname);
if ($conn->connect_error) {
    die("Connection failed: " . $conn->connect_error);
}

$reviews = [];

// Only fetch if GET
if ($_SERVER['REQUEST_METHOD'] !== 'POST') {
    $result = $conn->query("SELECT name, rating, project_link, delivery, service, message FROM reviews ORDER BY created_at DESC");
    if ($result) {
        while ($row = $result->fetch_assoc()) {
            $reviews[] = $row;
        }
        $result->free();
    }
}

// Handle POST form submission
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    header('Content-Type: application/json');

    $name = filter_var(trim($_POST['name']), FILTER_SANITIZE_STRING);
    $rating = (int)$_POST['rating'];
    $project_link = !empty($_POST['project_link']) ? filter_var(trim($_POST['project_link']), FILTER_SANITIZE_URL) : null;
    $delivery = $_POST['delivery'];
    $service = filter_var(trim($_POST['service']), FILTER_SANITIZE_STRING);
    $message = filter_var(trim($_POST['message']), FILTER_SANITIZE_STRING);

    if (empty($name) || $rating < 1 || $rating > 5 || !in_array($delivery, ['before', 'on-time', 'little-late', 'late']) || empty($service) || empty($message)) {
        echo json_encode(['status' => 'error', 'message' => 'Invalid input']);
        exit;
    }

    $stmt = $conn->prepare("INSERT INTO reviews (name, rating, project_link, delivery, service, message) VALUES (?, ?, ?, ?, ?, ?)");
    $stmt->bind_param("sissss", $name, $rating, $project_link, $delivery, $service, $message);

    if ($stmt->execute()) {
        echo json_encode(['status' => 'success']);
    } else {
        echo json_encode(['status' => 'error', 'message' => 'Database error']);
    }

    $stmt->close();
    $conn->close();
    exit;
}

$conn->close();
?>
