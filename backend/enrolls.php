<?php
// === CONFIGURATION ===
function getConnection() {
    $conn = new mysqli("localhost", "root", "", "askdb");
    if ($conn->connect_error) {
        die("Connection failed: " . $conn->connect_error);
    }
    return $conn;
}

function sanitize($data) {
    return htmlspecialchars(trim($data));
}

$successMsg = "";
$errorMsg = "";

// === HANDLE FORM SUBMISSION ===
if ($_SERVER["REQUEST_METHOD"] === "POST") {
    $full_name  = sanitize($_POST['full_name'] ?? '');
    $email      = sanitize($_POST['email'] ?? '');
    $phone      = preg_replace('/\D/', '', $_POST['phone'] ?? '');
    $course     = sanitize($_POST['course'] ?? '');
    $start_date = sanitize($_POST['start_date'] ?? '');
    $referral   = sanitize($_POST['referral'] ?? '');
    $message    = sanitize($_POST['message'] ?? '');

    $valid_courses = ['frontend', 'fullstack', 'graphic', 'marketing', 'basic', 'dotnet', 'python', 'php', 'database', 'wordpress', 'ecommerce'];

    if (!$full_name || !$email || !$phone || !$course || !$start_date) {
        $errorMsg = "❌ Please fill in all required fields.";
    } elseif (!filter_var($email, FILTER_VALIDATE_EMAIL)) {
        $errorMsg = "❌ Invalid email format.";
    } elseif (!preg_match('/^03\d{9}$/', $phone)) {
        $errorMsg = "❌ Invalid phone number. Use format 03xxxxxxxxx.";
    } elseif (!in_array(strtolower($course), $valid_courses)) {
        $errorMsg = "❌ Invalid course selected.";
    } else {
        $conn = getConnection();
        $stmt = $conn->prepare("INSERT INTO enrollments (full_name, email, phone, course, start_date, referral, message) VALUES (?, ?, ?, ?, ?, ?, ?)");
        if ($stmt) {
            $stmt->bind_param("sssssss", $full_name, $email, $phone, $course, $start_date, $referral, $message);
            if ($stmt->execute()) {
                $successMsg = "✅ Your enrollment has been submitted successfully!";
                header("Location: ../frontend/thanku.php");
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
