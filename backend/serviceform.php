<?php
// === CONFIGURATION ===
function getConnection() {
    $conn = new mysqli("localhost", "root", "", "askdb");
    if ($conn->connect_error) {
        die("Connection failed: " . $conn->connect_error);
    }
    return $conn;
}

function sanitizeInput($data) {
    return htmlspecialchars(trim($data));
}

function validateEmail($email) {
    return filter_var($email, FILTER_VALIDATE_EMAIL);
}

$successMsg = "";
$errorMsg = "";

// === HANDLE FORM SUBMISSION ===
if ($_SERVER["REQUEST_METHOD"] === "POST") {
    $name     = sanitizeInput($_POST['name'] ?? '');
    $email    = sanitizeInput($_POST['email'] ?? '');
    $phone    = sanitizeInput($_POST['phone'] ?? '');
    $service  = sanitizeInput($_POST['service'] ?? '');
    $budget   = isset($_POST['budget']) ? floatval($_POST['budget']) : null;
    $deadline = sanitizeInput($_POST['deadline'] ?? '');
    $details  = sanitizeInput($_POST['details'] ?? '');

    if (empty($name) || empty($email) || empty($phone) || empty($service) || empty($deadline) || empty($details)) {
        $errorMsg = "Please fill in all required fields.";
    } elseif (!validateEmail($email)) {
        $errorMsg = "Invalid email format.";
    } else {
        $conn = getConnection();
        $stmt = $conn->prepare("INSERT INTO service_requests (name, email, phone, service, budget, timeline, description)
                                VALUES (?, ?, ?, ?, ?, ?, ?)");
        if ($stmt) {
            $stmt->bind_param("ssssdss", $name, $email, $phone, $service, $budget, $deadline, $details);
            if ($stmt->execute()) {
                $successMsg = "✅ Your request has been submitted successfully!";
                header("Location: ../frontend/thankutwo.php");
            } else {
                $errorMsg = "❌ Submission failed. Please try again.";
            }
            $stmt->close();
        } else {
            $errorMsg = "❌ Server error: " . $conn->error;
        }
        $conn->close();
    }
}
?>

