<?php
ob_start();
session_start();
// Redirect to login if not authenticated
if (!isset($_SESSION['admin_id'])) {
    header("Location: admin_login.php");
    exit;
}
// Handle logout
if (isset($_GET['logout'])) {
    session_destroy();
    header("Location: admin_login.php");
    exit;
}
// Database connection
$host = 'localhost';
$db = 'AskDb';
$user = 'root';
$pass = '';
$conn = new mysqli($host, $user, $pass, $db);
if ($conn->connect_error) {
    die("Connection failed: " . $conn->connect_error);
}
// Utility functions
function getCount($conn, $table, $dateField = 'created_at', $interval = null) {
    $sql = "SELECT COUNT(*) AS total FROM $table";
    if ($interval) {
        $sql .= " WHERE $dateField >= DATE_SUB(CURDATE(), INTERVAL $interval)";
    }
    $result = $conn->query($sql);
    return $result->fetch_assoc()['total'] ?? 0;
}
function getChartData($conn, $table, $dateField, $intervals) {
    $data = [];
    foreach ($intervals as $interval) {
        $sql = "SELECT COUNT(*) AS total FROM $table WHERE $dateField >= DATE_SUB(CURDATE(), INTERVAL $interval)";
        $result = $conn->query($sql);
        $data[] = $result->fetch_assoc()['total'] ?? 0;
    }
    return $data;
}
// Handle CRUD operations
$action_message = '';
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $action = $_POST['action'] ?? '';
    $table = $_POST['table'] ?? '';
    // Handle existing CRUD operations
    $allowed_fields = [
        'admins' => ['username', 'email', 'password'],
        'service_requests' => ['name', 'email', 'phone', 'service', 'budget', 'timeline', 'description'],
        'reviews' => ['name', 'rating', 'project_link', 'delivery', 'service', 'message'],
        'contact_messages' => ['name', 'email', 'message'],
        'newsletter_subscribers' => ['email'],
        'blogs' => ['title', 'content', 'image'],
        'service_cards' => ['service', 'background', 'title', 'description', 'link', 'tags']
    ];
    if ($action === 'update' && isset($allowed_fields[$table])) {
        $id = intval($_POST['id']);
        $updates = [];
        $types = '';
        $values = [];
        foreach ($allowed_fields[$table] as $field) {
            if (isset($_POST[$field])) {
                if ($field === 'password') {
                    $value = password_hash($_POST[$field], PASSWORD_DEFAULT);
                    $types .= 's';
                } elseif ($field === 'background' || $field === 'image') {
                    $value = $_POST['old_' . $field] ?? '';
                    if (isset($_FILES[$field]) && $_FILES[$field]['error'] === UPLOAD_ERR_OK) {
                        $upload_dir = 'Uploads/';
                        if (!is_dir($upload_dir)) {
                            mkdir($upload_dir, 0755, true);
                        }
                        $value = $upload_dir . uniqid() . '_' . basename($_FILES[$field]['name']);
                        if (!move_uploaded_file($_FILES[$field]['tmp_name'], $value)) {
                            $action_message = '<div class="alert alert-danger alert-dismissible fade show" role="alert">Error uploading ' . $field . '.<button type="button" class="btn-close" data-bs-dismiss="alert"></button></div>';
                            $value = $_POST['old_' . $field] ?? '';
                        }
                    }
                    $types .= 's';
                } else {
                    $value = $_POST[$field];
                    $types .= ($field === 'budget' || $field === 'rating') ? 'd' : 's';
                }
                $updates[] = "$field = ?";
                $values[] = $value;
            }
        }
        if (!empty($updates)) {
            $values[] = $id;
            $types .= 'i';
            $sql = "UPDATE $table SET " . implode(', ', $updates) . " WHERE id = ?";
            $stmt = $conn->prepare($sql);
            $stmt->bind_param($types, ...$values);
            if ($stmt->execute()) {
                $action_message = '<div class="alert alert-success alert-dismissible fade show" role="alert">Record updated successfully.<button type="button" class="btn-close" data-bs-dismiss="alert"></button></div>';
            } else {
                $action_message = '<div class="alert alert-danger alert-dismissible fade show" role="alert">Error updating record: ' . $stmt->error . '<button type="button" class="btn-close" data-bs-dismiss="alert"></button></div>';
            }
            $stmt->close();
        } else {
            $action_message = '<div class="alert alert-warning alert-dismissible fade show" role="alert">No fields provided for update.<button type="button" class="btn-close" data-bs-dismiss="alert"></button></div>';
        }
    }
    if ($action === 'add_admin') {
        $username = $_POST['username'];
        $email = $_POST['email'];
        $password = password_hash($_POST['password'], PASSWORD_DEFAULT);
        $sql = "INSERT INTO admins (username, email, password) VALUES (?, ?, ?)";
        $stmt = $conn->prepare($sql);
        $stmt->bind_param("sss", $username, $email, $password);
        if ($stmt->execute()) {
            $action_message = '<div class="alert alert-success alert-dismissible fade show" role="alert">Admin added successfully.<button type="button" class="btn-close" data-bs-dismiss="alert"></button></div>';
        } else {
            $action_message = '<div class="alert alert-danger alert-dismissible fade show" role="alert">Error adding admin: ' . $stmt->error . '<button type="button" class="btn-close" data-bs-dismiss="alert"></button></div>';
        }
        $stmt->close();
    }
    if ($action === 'add_blog') {
        $title = $_POST['title'] ?? null;
        $content = $_POST['content'] ?? null;
        $image = null;
        if (isset($_FILES['image']) && $_FILES['image']['error'] === UPLOAD_ERR_OK) {
            $upload_dir = 'Uploads/';
            if (!is_dir($upload_dir)) {
                mkdir($upload_dir, 0755, true);
            }
            $image = $upload_dir . uniqid() . '_' . basename($_FILES['image']['name']);
            if (!move_uploaded_file($_FILES['image']['tmp_name'], $image)) {
                $action_message = '<div class="alert alert-danger alert-dismissible fade show" role="alert">Error uploading image.<button type="button" class="btn-close" data-bs-dismiss="alert"></button></div>';
                $image = null;
            }
        }
        $sql = "INSERT INTO blogs (title, content, image) VALUES (?, ?, ?)";
        $stmt = $conn->prepare($sql);
        $stmt->bind_param("sss", $title, $content, $image);
        if ($stmt->execute()) {
            $action_message = '<div class="alert alert-success alert-dismissible fade show" role="alert">Blog added successfully.<button type="button" class="btn-close" data-bs-dismiss="alert"></button></div>';
        } else {
            $action_message = '<div class="alert alert-danger alert-dismissible fade show" role="alert">Error adding blog: ' . $stmt->error . '<button type="button" class="btn-close" data-bs-dismiss="alert"></button></div>';
        }
        $stmt->close();
    }
    if ($action === 'add_service_card') {
        $service = $_POST['service'] ?? '';
        $title = $_POST['title'] ?? '';
        $description = $_POST['description'] ?? '';
        $link = $_POST['link'] ?? '';
        $tags = $_POST['tags'] ?? '';
        $background = null;
        if (isset($_FILES['background']) && $_FILES['background']['error'] === UPLOAD_ERR_OK) {
            $upload_dir = 'Uploads/';
            if (!is_dir($upload_dir)) {
                mkdir($upload_dir, 0755, true);
            }
            $background = $upload_dir . uniqid() . '_' . basename($_FILES['background']['name']);
            if (!move_uploaded_file($_FILES['background']['tmp_name'], $background)) {
                $action_message = '<div class="alert alert-danger alert-dismissible fade show" role="alert">Error uploading background.<button type="button" class="btn-close" data-bs-dismiss="alert"></button></div>';
                $background = null;
            }
        }
        $sql = "INSERT INTO service_cards (service, background, title, description, link, tags) VALUES (?, ?, ?, ?, ?, ?)";
        $stmt = $conn->prepare($sql);
        $stmt->bind_param("ssssss", $service, $background, $title, $description, $link, $tags);
        if ($stmt->execute()) {
            $action_message = '<div class="alert alert-success alert-dismissible fade show" role="alert">Service card added successfully.<button type="button" class="btn-close" data-bs-dismiss="alert"></button></div>';
        } else {
            $action_message = '<div class="alert alert-danger alert-dismissible fade show" role="alert">Error adding service card: ' . $stmt->error . '<button type="button" class="btn-close" data-bs-dismiss="alert"></button></div>';
        }
        $stmt->close();
    }
    if ($action === 'delete' && isset($_POST['id'])) {
        $id = intval($_POST['id']);
        $sql = "DELETE FROM $table WHERE id = ?";
        $stmt = $conn->prepare($sql);
        $stmt->bind_param("i", $id);
        if ($stmt->execute()) {
            $action_message = '<div class="alert alert-success alert-dismissible fade show" role="alert">Record deleted successfully.<button type="button" class="btn-close" data-bs-dismiss="alert"></button></div>';
        } else {
            $action_message = '<div class="alert alert-danger alert-dismissible fade show" role="alert">Error deleting record: ' . $stmt->error . '<button type="button" class="btn-close" data-bs-dismiss="alert"></button></div>';
        }
        $stmt->close();
    }
}
if (isset($_GET['action']) && $_GET['action'] === 'delete' && isset($_GET['id'])) {
    $id = intval($_GET['id']);
    $table = $_GET['tab'] ?? '';
    $sql = "DELETE FROM $table WHERE id = ?";
    $stmt = $conn->prepare($sql);
    $stmt->bind_param("i", $id);
    $stmt->execute();
    $stmt->close();
    header("Location: ?tab=$table");
    exit;
}
$filters = ['7 DAY' => 'This Week', '1 MONTH' => 'This Month', '1 YEAR' => 'This Year'];
$active_tab = $_GET['tab'] ?? 'overview';
$chart_intervals = ['7 DAY', '30 DAY', '90 DAY', '180 DAY', '1 YEAR'];
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Admin Dashboard - AskWebSolutions</title>
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css">
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.10.5/font/bootstrap-icons.css">
    <link href="https://fonts.googleapis.com/css2?family=Inter:wght@300;400;600;700&display=swap" rel="stylesheet">
    <link rel="icon" type="image/x-icon" href="../images/favicon.png">
    <script src="https://cdn.jsdelivr.net/npm/chart.js@4.4.0/dist/chart.umd.min.js"></script>
    <link rel="stylesheet" href="../styles/admin.css">
</head>
<body>
    <button class="btn toggle-btn" id="toggleSidebar">
        <i class="bi bi-list"></i>
    </button>
    <div class="theme-toggle">
        <button id="themeToggle" class="btn btn-outline-light">Toggle Theme</button>
    </div>
    <div class="sidebar" id="sidebarMenu">
        <h4 class="text-center mb-4">Admin Panel</h4>
        <a href="?tab=overview" class="<?= $active_tab === 'overview' ? 'active' : '' ?>"><i class="bi bi-house me-2"></i>Overview</a>
        <a href="?tab=admins" class="<?= $active_tab === 'admins' ? 'active' : '' ?>"><i class="bi bi-shield-lock me-2"></i>Admins</a>
        <a href="?tab=service_requests" class="<?= $active_tab === 'service_requests' ? 'active' : '' ?>"><i class="bi bi-gear me-2"></i>Service Requests</a>
        <a href="?tab=reviews" class="<?= $active_tab === 'reviews' ? 'active' : '' ?>"><i class="bi bi-star me-2"></i>Reviews</a>
        <a href="?tab=contact_messages" class="<?= $active_tab === 'contact_messages' ? 'active' : '' ?>"><i class="bi bi-envelope me-2"></i>Contact Messages</a>
        <a href="?tab=newsletter_subscribers" class="<?= $active_tab === 'newsletter_subscribers' ? 'active' : '' ?>"><i class="bi bi-newspaper me-2"></i>Newsletter Subscribers</a>
        <a href="?tab=blogs" class="<?= $active_tab === 'blogs' ? 'active' : '' ?>"><i class="bi bi-file-text me-2"></i>Blogs</a>
        <a href="?tab=service_cards" class="<?= $active_tab === 'service_cards' ? 'active' : '' ?>"><i class="bi bi-card-checklist me-2"></i>Service Cards</a>
        <a href="?logout=1" class="text-danger"><i class="bi bi-box-arrow-right me-2"></i>Logout</a>
    </div>
    <div class="main-content">
        <?php if ($action_message): ?>
            <?= $action_message ?>
        <?php endif; ?>
        <?php if ($active_tab === 'overview'): ?>
            <h2 class="mb-4">Dashboard Overview</h2>
            <div class="row g-3">
                <?php
                $stats = [
                    ['title' => 'Service Requests', 'table' => 'service_requests', 'icon' => 'gear', 'color' => 'warning'],
                    ['title' => 'Reviews', 'table' => 'reviews', 'icon' => 'star', 'color' => 'danger'],
                    ['title' => 'Blogs', 'table' => 'blogs', 'icon' => 'file-text', 'color' => 'info']
                ];
                foreach ($stats as $stat): ?>
                    <div class="col-6 col-md-4 col-lg-2">
                        <div class="card card-stats text-white bg-<?= $stat['color'] ?>">
                            <div class="card-body text-center">
                                <i class="bi bi-<?= $stat['icon'] ?> display-6 mb-2"></i>
                                <h5 class="card-title"><?= $stat['title'] ?></h5>
                                <p class="card-text fs-4"><?= getCount($conn, $stat['table']) ?></p>
                            </div>
                        </div>
                    </div>
                <?php endforeach; ?>
            </div>
            <div class="mt-4">
                <h4>Data Trends</h4>
                <div class="row g-3">
                    <div class="col-12 col-md-6">
                        <div class="chart-container">
                            <canvas id="serviceRequestsChart"></canvas>
                        </div>
                    </div>
                </div>
            </div>
            <div class="mt-4">
                <h4>Reports</h4>
                <form method="get" class="mb-3">
                    <input type="hidden" name="tab" value="overview">
                    <select name="range" onchange="this.form.submit()" class="form-select w-auto">
                        <option disabled selected>Select Range</option>
                        <?php foreach ($filters as $key => $label): ?>
                            <option value="<?= $key ?>" <?= ($_GET['range'] ?? '') === $key ? 'selected' : '' ?>><?= $label ?></option>
                        <?php endforeach; ?>
                    </select>
                </form>
                <?php if (isset($_GET['range'])): $range = $_GET['range']; ?>
                    <div class="row g-3">
                        <?php
                        $report_stats = [
                            ['title' => 'Service Requests', 'table' => 'service_requests', 'field' => 'created_at'],
                            ['title' => 'New Reviews', 'table' => 'reviews', 'field' => 'created_at'],
                            ['title' => 'New Blogs', 'table' => 'blogs', 'field' => 'created_at']
                        ];
                        foreach ($report_stats as $stat): ?>
                            <div class="col-6 col-md-4 col-lg-2">
                                <div class="card card-stats">
                                    <div class="card-body text-center">
                                        <h6 class="card-title"><?= $stat['title'] ?></h6>
                                        <p class="card-text fs-4"><?= getCount($conn, $stat['table'], $stat['field'], $range) ?></p>
                                    </div>
                                </div>
                            </div>
                        <?php endforeach; ?>
                    </div>
                <?php endif; ?>
            </div>
            <script>
                const chartLabels = ['Last 7 Days', 'Last 30 Days', 'Last 90 Days', 'Last 180 Days', 'Last Year'];
                const serviceRequestsData = <?= json_encode(getChartData($conn, 'service_requests', 'created_at', $chart_intervals)) ?>;
                new Chart(document.getElementById('serviceRequestsChart'), {
                    type: 'bar',
                    data: {
                        labels: chartLabels,
                        datasets: [{
                            label: 'Service Requests',
                            data: serviceRequestsData,
                            backgroundColor: 'rgba(255, 193, 7, 0.6)',
                            borderColor: 'rgba(255, 193, 7, 1)',
                            borderWidth: 1
                        }]
                    },
                    options: {
                        responsive: true,
                        maintainAspectRatio: false,
                        scales: { y: { beginAtZero: true } }
                    }
                });
            </script>
        <?php elseif ($active_tab === 'admins'): ?>
            <h2>Admins</h2>
            <div class="mb-4">
                <h5>Add New Admin</h5>
                <form method="post">
                    <input type="hidden" name="action" value="add_admin">
                    <div class="row g-2">
                        <div class="col-12 col-md-3">
                            <input type="text" name="username" class="form-control" placeholder="Username" required>
                        </div>
                        <div class="col-12 col-md-3">
                            <input type="email" name="email" class="form-control" placeholder="Email" required>
                        </div>
                        <div class="col-12 col-md-3">
                            <input type="password" name="password" class="form-control" placeholder="Password" required>
                        </div>
                        <div class="col-12 col-md-3">
                            <button type="submit" class="btn btn-primary">Add Admin</button>
                        </div>
                    </div>
                </form>
            </div>
            <div class="table-responsive shadow-sm">
                <table class="table table-hover table-bordered">
                    <thead>
                        <tr>
                            <th>ID</th>
                            <th>Username</th>
                            <th>Email</th>
                            <th>Created At</th>
                            <th>Actions</th>
                        </tr>
                    </thead>
                    <tbody>
                        <?php
                        $res = $conn->query("SELECT * FROM admins ORDER BY created_at DESC");
                        while ($row = $res->fetch_assoc()): ?>
                            <tr class="view-row" id="view-admin-<?= $row['id'] ?>">
                                <td><?= $row['id'] ?></td>
                                <td><?= htmlspecialchars($row['username']) ?></td>
                                <td><?= htmlspecialchars($row['email']) ?></td>
                                <td><?= $row['created_at'] ?></td>
                                <td>
                                    <button class="btn btn-sm btn-primary me-1 edit-btn" data-row-id="admin-<?= $row['id'] ?>"><i class="bi bi-pencil"></i> Edit</button>
                                    <a href="?tab=admins&action=delete&id=<?= $row['id'] ?>" class="btn btn-sm btn-danger" onclick="return confirm('Are you sure?')"><i class="bi bi-trash"></i> Delete</a>
                                </td>
                            </tr>
                            <tr class="edit-form" id="edit-admin-<?= $row['id'] ?>">
                                <td><?= $row['id'] ?></td>
                                <td colspan="3">
                                    <form method="post">
                                        <input type="hidden" name="action" value="update">
                                        <input type="hidden" name="table" value="admins">
                                        <input type="hidden" name="id" value="<?= $row['id'] ?>">
                                        <div class="row g-2">
                                            <div class="col-12 col-md-4">
                                                <input type="text" name="username" class="form-control" value="<?= htmlspecialchars($row['username']) ?>" required>
                                            </div>
                                            <div class="col-12 col-md-4">
                                                <input type="email" name="email" class="form-control" value="<?= htmlspecialchars($row['email']) ?>" required>
                                            </div>
                                            <div class="col-12 col-md-4">
                                                <input type="password" name="password" class="form-control" placeholder="New password (optional)">
                                            </div>
                                        </div>
                                        <div class="mt-2">
                                            <button type="submit" class="btn btn-sm btn-primary me-1">Save</button>
                                            <button type="button" class="btn btn-sm btn-secondary cancel-btn" data-row-id="admin-<?= $row['id'] ?>">Cancel</button>
                                        </div>
                                    </form>
                                </td>
                                <td></td>
                            </tr>
                        <?php endwhile; ?>
                    </tbody>
                </table>
            </div>
        <?php elseif ($active_tab === 'service_requests'): ?>
            <h2>Service Requests</h2>
            <div class="table-responsive shadow-sm">
                <table class="table table-hover table-bordered">
                    <thead>
                        <tr>
                            <th>ID</th>
                            <th>Name</th>
                            <th>Email</th>
                            <th>Phone</th>
                            <th>Service</th>
                            <th>Budget</th>
                            <th>Timeline</th>
                            <th>Description</th>
                            <th>Created At</th>
                            <th>Actions</th>
                        </tr>
                    </thead>
                    <tbody>
                        <?php
                        $res = $conn->query("SELECT * FROM service_requests ORDER BY created_at DESC");
                        while ($row = $res->fetch_assoc()): ?>
                            <tr class="view-row" id="view-service-<?= $row['id'] ?>">
                                <td><?= $row['id'] ?></td>
                                <td><?= htmlspecialchars($row['name']) ?></td>
                                <td><?= htmlspecialchars($row['email']) ?></td>
                                <td><?= htmlspecialchars($row['phone']) ?></td>
                                <td><?= htmlspecialchars($row['service']) ?></td>
                                <td>$<?= number_format($row['budget'], 2) ?></td>
                                <td><?= htmlspecialchars($row['timeline'] ?? '-') ?></td>
                                <td><?= htmlspecialchars(substr($row['description'] ?? '', 0, 50)) . (strlen($row['description'] ?? '') > 50 ? '...' : '') ?></td>
                                <td><?= $row['created_at'] ?></td>
                                <td>
                                    <button class="btn btn-sm btn-primary me-1 edit-btn" data-row-id="service-<?= $row['id'] ?>"><i class="bi bi-pencil"></i> Edit</button>
                                    <a href="?tab=service_requests&action=delete&id=<?= $row['id'] ?>" class="btn btn-sm btn-danger" onclick="return confirm('Are you sure?')"><i class="bi bi-trash"></i> Delete</a>
                                </td>
                            </tr>
                            <tr class="edit-form" id="edit-service-<?= $row['id'] ?>">
                                <td><?= $row['id'] ?></td>
                                <td colspan="8">
                                    <form method="post">
                                        <input type="hidden" name="action" value="update">
                                        <input type="hidden" name="table" value="service_requests">
                                        <input type="hidden" name="id" value="<?= $row['id'] ?>">
                                        <div class="row g-2">
                                            <div class="col-12 col-md-3">
                                                <input type="text" name="name" class="form-control" value="<?= htmlspecialchars($row['name']) ?>" required>
                                            </div>
                                            <div class="col-12 col-md-3">
                                                <input type="email" name="email" class="form-control" value="<?= htmlspecialchars($row['email']) ?>" required>
                                            </div>
                                            <div class="col-12 col-md-3">
                                                <input type="text" name="phone" class="form-control" value="<?= htmlspecialchars($row['phone']) ?>" required>
                                            </div>
                                            <div class="col-12 col-md-3">
                                                <input type="text" name="service" class="form-control" value="<?= htmlspecialchars($row['service']) ?>" required>
                                            </div>
                                            <div class="col-12 col-md-3">
                                                <input type="number" step="0.01" name="budget" class="form-control" value="<?= $row['budget'] ?>">
                                            </div>
                                            <div class="col-12 col-md-3">
                                                <input type="text" name="timeline" class="form-control" value="<?= htmlspecialchars($row['timeline'] ?? '') ?>">
                                            </div>
                                            <div class="col-12 col-md-6">
                                                <textarea name="description" class="form-control"><?= htmlspecialchars($row['description'] ?? '') ?></textarea>
                                            </div>
                                        </div>
                                        <div class="mt-2">
                                            <button type="submit" class="btn btn-sm btn-primary me-1">Save</button>
                                            <button type="button" class="btn btn-sm btn-secondary cancel-btn" data-row-id="service-<?= $row['id'] ?>">Cancel</button>
                                        </div>
                                    </form>
                                </td>
                                <td></td>
                            </tr>
                        <?php endwhile; ?>
                    </tbody>
                </table>
            </div>
        <?php elseif ($active_tab === 'reviews'): ?>
            <h2>Reviews</h2>
            <div class="table-responsive shadow-sm">
                <table class="table table-hover table-bordered">
                    <thead>
                        <tr>
                            <th>ID</th>
                            <th>Name</th>
                            <th>Rating</th>
                            <th>Project Link</th>
                            <th>Delivery</th>
                            <th>Service</th>
                            <th>Message</th>
                            <th>Created At</th>
                            <th>Actions</th>
                        </tr>
                    </thead>
                    <tbody>
                        <?php
                        $res = $conn->query("SELECT * FROM reviews ORDER BY created_at DESC");
                        while ($row = $res->fetch_assoc()): ?>
                            <tr class="view-row" id="view-review-<?= $row['id'] ?>">
                                <td><?= $row['id'] ?></td>
                                <td><?= htmlspecialchars($row['name']) ?></td>
                                <td>
                                    <?php for ($i = 1; $i <= 5; $i++): ?>
                                        <i class="bi <?= $i <= $row['rating'] ? 'bi-star-fill text-warning' : 'bi-star' ?>"></i>
                                    <?php endfor; ?>
                                </td>
                                <td><?= htmlspecialchars($row['project_link'] ?? '-') ?></td>
                                <td><?= ucfirst(str_replace('-', ' ', $row['delivery'])) ?></td>
                                <td><?= htmlspecialchars($row['service']) ?></td>
                                <td><?= htmlspecialchars(substr($row['message'], 0, 50)) . (strlen($row['message']) > 50 ? '...' : '') ?></td>
                                <td><?= $row['created_at'] ?></td>
                                <td>
                                    <button class="btn btn-sm btn-primary me-1 edit-btn" data-row-id="review-<?= $row['id'] ?>"><i class="bi bi-pencil"></i> Edit</button>
                                    <a href="?tab=reviews&action=delete&id=<?= $row['id'] ?>" class="btn btn-sm btn-danger" onclick="return confirm('Are you sure?')"><i class="bi bi-trash"></i> Delete</a>
                                </td>
                            </tr>
                            <tr class="edit-form" id="edit-review-<?= $row['id'] ?>">
                                <td><?= $row['id'] ?></td>
                                <td colspan="7">
                                    <form method="post">
                                        <input type="hidden" name="action" value="update">
                                        <input type="hidden" name="table" value="reviews">
                                        <input type="hidden" name="id" value="<?= $row['id'] ?>">
                                        <div class="row g-2">
                                            <div class="col-12 col-md-3">
                                                <input type="text" name="name" class="form-control" value="<?= htmlspecialchars($row['name']) ?>" required>
                                            </div>
                                            <div class="col-12 col-md-2">
                                                <input type="number" name="rating" class="form-control" min="1" max="5" value="<?= $row['rating'] ?>" required>
                                            </div>
                                            <div class="col-12 col-md-3">
                                                <input type="url" name="project_link" class="form-control" value="<?= htmlspecialchars($row['project_link'] ?? '') ?>">
                                            </div>
                                            <div class="col-12 col-md-2">
                                                <select name="delivery" class="form-select" required>
                                                    <option value="before" <?= $row['delivery'] === 'before' ? 'selected' : '' ?>>Before</option>
                                                    <option value="on-time" <?= $row['delivery'] === 'on-time' ? 'selected' : '' ?>>On Time</option>
                                                    <option value="little-late" <?= $row['delivery'] === 'little-late' ? 'selected' : '' ?>>Little Late</option>
                                                    <option value="late" <?= $row['delivery'] === 'late' ? 'selected' : '' ?>>Late</option>
                                                </select>
                                            </div>
                                            <div class="col-12 col-md-2">
                                                <input type="text" name="service" class="form-control" value="<?= htmlspecialchars($row['service']) ?>" required>
                                            </div>
                                            <div class="col-12 col-md-6">
                                                <textarea name="message" class="form-control" required><?= htmlspecialchars($row['message']) ?></textarea>
                                            </div>
                                        </div>
                                        <div class="mt-2">
                                            <button type="submit" class="btn btn-sm btn-primary me-1">Save</button>
                                            <button type="button" class="btn btn-sm btn-secondary cancel-btn" data-row-id="review-<?= $row['id'] ?>">Cancel</button>
                                        </div>
                                    </form>
                                </td>
                                <td></td>
                            </tr>
                        <?php endwhile; ?>
                    </tbody>
                </table>
            </div>
        <?php elseif ($active_tab === 'contact_messages'): ?>
            <h2>Contact Messages</h2>
            <div class="table-responsive shadow-sm">
                <table class="table table-hover table-bordered">
                    <thead>
                        <tr>
                            <th>ID</th>
                            <th>Name</th>
                            <th>Email</th>
                            <th>Message</th>
                            <th>Created At</th>
                            <th>Actions</th>
                        </tr>
                    </thead>
                    <tbody>
                        <?php
                        $res = $conn->query("SELECT * FROM contact_messages ORDER BY created_at DESC");
                        while ($row = $res->fetch_assoc()): ?>
                            <tr class="view-row" id="view-contact-<?= $row['id'] ?>">
                                <td><?= $row['id'] ?></td>
                                <td><?= htmlspecialchars($row['name']) ?></td>
                                <td><?= htmlspecialchars($row['email']) ?></td>
                                <td><?= htmlspecialchars(substr($row['message'], 0, 50)) . (strlen($row['message']) > 50 ? '...' : '') ?></td>
                                <td><?= $row['created_at'] ?></td>
                                <td>
                                    <button class="btn btn-sm btn-primary me-1 edit-btn" data-row-id="contact-<?= $row['id'] ?>"><i class="bi bi-pencil"></i> Edit</button>
                                    <a href="?tab=contact_messages&action=delete&id=<?= $row['id'] ?>" class="btn btn-sm btn-danger" onclick="return confirm('Are you sure?')"><i class="bi bi-trash"></i> Delete</a>
                                </td>
                            </tr>
                            <tr class="edit-form" id="edit-contact-<?= $row['id'] ?>">
                                <td><?= $row['id'] ?></td>
                                <td colspan="4">
                                    <form method="post">
                                        <input type="hidden" name="action" value="update">
                                        <input type="hidden" name="table" value="contact_messages">
                                        <input type="hidden" name="id" value="<?= $row['id'] ?>">
                                        <div class="row g-2">
                                            <div class="col-12 col-md-4">
                                                <input type="text" name="name" class="form-control" value="<?= htmlspecialchars($row['name']) ?>" required>
                                            </div>
                                            <div class="col-12 col-md-4">
                                                <input type="email" name="email" class="form-control" value="<?= htmlspecialchars($row['email']) ?>" required>
                                            </div>
                                            <div class="col-12 col-md-4">
                                                <textarea name="message" class="form-control" required><?= htmlspecialchars($row['message']) ?></textarea>
                                            </div>
                                        </div>
                                        <div class="mt-2">
                                            <button type="submit" class="btn btn-sm btn-primary me-1">Save</button>
                                            <button type="button" class="btn btn-sm btn-secondary cancel-btn" data-row-id="contact-<?= $row['id'] ?>">Cancel</button>
                                        </div>
                                    </form>
                                </td>
                                <td></td>
                            </tr>
                        <?php endwhile; ?>
                    </tbody>
                </table>
            </div>
        <?php elseif ($active_tab === 'newsletter_subscribers'): ?>
            <h2>Newsletter Subscribers</h2>
            <div class="table-responsive shadow-sm">
                <table class="table table-hover table-bordered">
                    <thead>
                        <tr>
                            <th>ID</th>
                            <th>Email</th>
                            <th>Subscribed At</th>
                            <th>Actions</th>
                        </tr>
                    </thead>
                    <tbody>
                        <?php
                        $res = $conn->query("SELECT * FROM newsletter_subscribers ORDER BY subscribed_at DESC");
                        while ($row = $res->fetch_assoc()): ?>
                            <tr class="view-row" id="view-newsletter-<?= $row['id'] ?>">
                                <td><?= $row['id'] ?></td>
                                <td><?= htmlspecialchars($row['email']) ?></td>
                                <td><?= $row['subscribed_at'] ?></td>
                                <td>
                                    <button class="btn btn-sm btn-primary me-1 edit-btn" data-row-id="newsletter-<?= $row['id'] ?>"><i class="bi bi-pencil"></i> Edit</button>
                                    <a href="?tab=newsletter_subscribers&action=delete&id=<?= $row['id'] ?>" class="btn btn-sm btn-danger" onclick="return confirm('Are you sure?')"><i class="bi bi-trash"></i> Delete</a>
                                </td>
                            </tr>
                            <tr class="edit-form" id="edit-newsletter-<?= $row['id'] ?>">
                                <td><?= $row['id'] ?></td>
                                <td colspan="2">
                                    <form method="post">
                                        <input type="hidden" name="action" value="update">
                                        <input type="hidden" name="table" value="newsletter_subscribers">
                                        <input type="hidden" name="id" value="<?= $row['id'] ?>">
                                        <div class="row g-2">
                                            <div class="col-12 col-md-6">
                                                <input type="email" name="email" class="form-control" value="<?= htmlspecialchars($row['email']) ?>" required>
                                            </div>
                                        </div>
                                        <div class="mt-2">
                                            <button type="submit" class="btn btn-sm btn-primary me-1">Save</button>
                                            <button type="button" class="btn btn-sm btn-secondary cancel-btn" data-row-id="newsletter-<?= $row['id'] ?>">Cancel</button>
                                        </div>
                                    </form>
                                </td>
                                <td></td>
                            </tr>
                        <?php endwhile; ?>
                    </tbody>
                </table>
            </div>
        <?php elseif ($active_tab === 'blogs'): ?>
            <h2>Blogs</h2>
            <div class="mb-4">
                <h5>Add New Blog</h5>
                <form method="post" enctype="multipart/form-data">
                    <input type="hidden" name="action" value="add_blog">
                    <div class="row g-2">
                        <div class="col-12 col-md-6">
                            <input type="text" name="title" class="form-control" placeholder="Blog Title">
                        </div>
                        <div class="col-12 col-md-6">
                            <input type="file" name="image" class="form-control" accept="image/*">
                        </div>
                        <div class="col-12">
                            <textarea name="content" class="form-control" rows="10" placeholder="Blog Content (5000-10000 words)"></textarea>
                        </div>
                        <div class="col-12 col-md-3">
                            <button type="submit" class="btn btn-primary">Add Blog</button>
                        </div>
                    </div>
                </form>
            </div>
            <div class="table-responsive shadow-sm">
                <table class="table table-hover table-bordered">
                    <thead>
                        <tr>
                            <th>ID</th>
                            <th>Title</th>
                            <th>Image</th>
                            <th>Content Preview</th>
                            <th>Created At</th>
                            <th>Actions</th>
                        </tr>
                    </thead>
                    <tbody>
                        <?php
                        $res = $conn->query("SELECT * FROM blogs ORDER BY created_at DESC");
                        while ($row = $res->fetch_assoc()): ?>
                            <tr class="view-row" id="view-blog-<?= $row['id'] ?>">
                                <td><?= $row['id'] ?></td>
                                <td><?= htmlspecialchars($row['title'] ?? '') ?></td>
                                <td>
                                    <?php if ($row['image']): ?>
                                        <img src="<?= htmlspecialchars($row['image']) ?>" class="blog-image-preview" alt="Blog Image">
                                    <?php else: ?>
                                        No Image
                                    <?php endif; ?>
                                </td>
                                <td><?= htmlspecialchars(substr($row['content'] ?? '', 0, 50)) . (strlen($row['content'] ?? '') > 50 ? '...' : '') ?></td>
                                <td><?= $row['created_at'] ?></td>
                                <td>
                                    <button class="btn btn-sm btn-primary me-1 edit-btn" data-row-id="blog-<?= $row['id'] ?>"><i class="bi bi-pencil"></i> Edit</button>
                                    <a href="?tab=blogs&action=delete&id=<?= $row['id'] ?>" class="btn btn-sm btn-danger" onclick="return confirm('Are you sure?')"><i class="bi bi-trash"></i> Delete</a>
                                </td>
                            </tr>
                            <tr class="edit-form" id="edit-blog-<?= $row['id'] ?>">
                                <td><?= $row['id'] ?></td>
                                <td colspan="4">
                                    <form method="post" enctype="multipart/form-data">
                                        <input type="hidden" name="action" value="update">
                                        <input type="hidden" name="table" value="blogs">
                                        <input type="hidden" name="id" value="<?= $row['id'] ?>">
                                        <div class="row g-2">
                                            <div class="col-12 col-md-6">
                                                <input type="text" name="title" class="form-control" value="<?= htmlspecialchars($row['title'] ?? '') ?>">
                                            </div>
                                            <div class="col-12 col-md-6">
                                                <input type="file" name="image" class="form-control" accept="image/*">
                                                <?php if ($row['image']): ?>
                                                    <img src="<?= htmlspecialchars($row['image']) ?>" class="blog-image-preview mt-2" alt="Current Image">
                                                <?php endif; ?>
                                            </div>
                                            <div class="col-12">
                                                <textarea name="content" class="form-control" rows="10"><?= htmlspecialchars($row['content'] ?? '') ?></textarea>
                                            </div>
                                        </div>
                                        <div class="mt-2">
                                            <button type="submit" class="btn btn-sm btn-primary me-1">Save</button>
                                            <button type="button" class="btn btn-sm btn-secondary cancel-btn" data-row-id="blog-<?= $row['id'] ?>">Cancel</button>
                                        </div>
                                    </form>
                                </td>
                                <td></td>
                            </tr>
                        <?php endwhile; ?>
                    </tbody>
                </table>
            </div>
        <?php elseif ($active_tab === 'service_cards'): ?>
            <h2>Service Cards</h2>
            <div class="mb-4">
                <h5>Add New Service Card</h5>
                <form method="post" enctype="multipart/form-data">
                    <input type="hidden" name="action" value="add_service_card">
                    <div class="row g-2">
                        <div class="col-12 col-md-3">
                            <select name="service" class="form-control">
                                <option value="development">Development</option>
                                <option value="designing">Designing</option>
                                <option value="marketing">Marketing</option>
                                <option value="ecommerce">E-commerce</option>
                                <option value="others">Others</option>
                            </select>
                        </div>
                        <div class="col-12 col-md-3">
                            <input type="text" name="title" class="form-control" placeholder="Card Title">
                        </div>
                        <div class="col-12 col-md-3">
                            <input type="file" name="background" class="form-control" accept="image/*,video/*">
                        </div>
                        <div class="col-12 col-md-3">
                            <input type="text" name="link" class="form-control" placeholder="Link (e.g., #)">
                        </div>
                        <div class="col-12">
                            <textarea name="description" class="form-control" rows="3" placeholder="Description"></textarea>
                        </div>
                        <div class="col-12">
                            <input type="text" name="tags" class="form-control" placeholder="Tags (e.g., web, design, development)">
                        </div>
                        <div class="col-12 col-md-3">
                            <button type="submit" class="btn btn-primary">Add Card</button>
                        </div>
                    </div>
                </form>
            </div>
            <div class="table-responsive shadow-sm">
                <table class="table table-hover table-bordered">
                    <thead>
                        <tr>
                            <th>ID</th>
                            <th>Service</th>
                            <th>Background</th>
                            <th>Title</th>
                            <th>Tags</th>
                            <th>Description</th>
                            <th>Link</th>
                            <th>Created At</th>
                            <th>Actions</th>
                        </tr>
                    </thead>
                    <tbody>
                        <?php
                        $res = $conn->query("SELECT * FROM service_cards ORDER BY created_at DESC");
                        while ($row = $res->fetch_assoc()): ?>
                            <tr class="view-row" id="view-card-<?= $row['id'] ?>">
                                <td><?= $row['id'] ?></td>
                                <td><?= htmlspecialchars($row['service'] ?? '') ?></td>
                                <td>
                                    <?php if ($row['background']): ?>
                                        <?php if (preg_match('/\.(jpg|jpeg|png|gif)$/i', $row['background'])): ?>
                                            <img src="<?= htmlspecialchars($row['background']) ?>" class="blog-image-preview" alt="Background Image">
                                        <?php else: ?>
                                            <video width="200" controls>
                                                <source src="<?= htmlspecialchars($row['background']) ?>" type="video/mp4">
                                                Your browser does not support the video tag.
                                            </video>
                                        <?php endif; ?>
                                    <?php else: ?>
                                        No Background
                                    <?php endif; ?>
                                </td>
                                <td><?= htmlspecialchars($row['title'] ?? '') ?></td>
                                <td>
                                    <?php if ($row['tags']): ?>
                                        <?php $tags = explode(',', $row['tags']); ?>
                                        <div class="d-flex flex-wrap gap-2">
                                            <?php foreach ($tags as $tag): ?>
                                                <span class="badge bg-primary text-white"><?= trim($tag) ?></span>
                                            <?php endforeach; ?>
                                        </div>
                                    <?php else: ?>
                                        No Tags
                                    <?php endif; ?>
                                </td>
                                <td><?= htmlspecialchars(substr($row['description'] ?? '', 0, 50)) . (strlen($row['description'] ?? '') > 50 ? '...' : '') ?></td>
                                <td><?= htmlspecialchars($row['link'] ?? '') ?></td>
                                <td><?= $row['created_at'] ?></td>
                                <td>
                                    <button class="btn btn-sm btn-primary me-1 edit-btn" data-row-id="card-<?= $row['id'] ?>"><i class="bi bi-pencil"></i> Edit</button>
                                    <a href="?tab=service_cards&action=delete&id=<?= $row['id'] ?>" class="btn btn-sm btn-danger" onclick="return confirm('Are you sure?')"><i class="bi bi-trash"></i> Delete</a>
                                </td>
                            </tr>
                            <tr class="edit-form" id="edit-card-<?= $row['id'] ?>">
                                <td><?= $row['id'] ?></td>
                                <td colspan="7">
                                    <form method="post" enctype="multipart/form-data">
                                        <input type="hidden" name="action" value="update">
                                        <input type="hidden" name="table" value="service_cards">
                                        <input type="hidden" name="id" value="<?= $row['id'] ?>">
                                        <input type="hidden" name="old_background" value="<?= htmlspecialchars($row['background'] ?? '') ?>">
                                        <div class="row g-2">
                                            <div class="col-12 col-md-3">
                                                <select name="service" class="form-control">
                                                    <option value="development" <?= $row['service'] === 'development' ? 'selected' : '' ?>>Development</option>
                                                    <option value="designing" <?= $row['service'] === 'designing' ? 'selected' : '' ?>>Designing</option>
                                                    <option value="marketing" <?= $row['service'] === 'marketing' ? 'selected' : '' ?>>Marketing</option>
                                                    <option value="ecommerce" <?= $row['service'] === 'ecommerce' ? 'selected' : '' ?>>E-commerce</option>
                                                    <option value="others" <?= $row['service'] === 'others' ? 'selected' : '' ?>>Others</option>
                                                </select>
                                            </div>
                                            <div class="col-12 col-md-3">
                                                <input type="text" name="title" class="form-control" value="<?= htmlspecialchars($row['title'] ?? '') ?>">
                                            </div>
                                            <div class="col-12 col-md-3">
                                                <input type="file" name="background" class="form-control" accept="image/*,video/*">
                                                <?php if ($row['background']): ?>
                                                    <?php if (preg_match('/\.(jpg|jpeg|png|gif)$/i', $row['background'])): ?>
                                                        <img src="<?= htmlspecialchars($row['background']) ?>" class="blog-image-preview mt-2" alt="Current Background">
                                                    <?php else: ?>
                                                        <video width="200" controls class="mt-2">
                                                            <source src="<?= htmlspecialchars($row['background']) ?>" type="video/mp4">
                                                            Your browser does not support the video tag.
                                                        </video>
                                                    <?php endif; ?>
                                                <?php endif; ?>
                                            </div>
                                            <div class="col-12 col-md-3">
                                                <input type="text" name="link" class="form-control" value="<?= htmlspecialchars($row['link'] ?? '') ?>">
                                            </div>
                                            <div class="col-12">
                                                <textarea name="description" class="form-control" rows="3"><?= htmlspecialchars($row['description'] ?? '') ?></textarea>
                                            </div>
                                            <div class="col-12">
                                                <input type="text" name="tags" class="form-control" value="<?= htmlspecialchars($row['tags'] ?? '') ?>">
                                            </div>
                                        </div>
                                        <div class="mt-2">
                                            <button type="submit" class="btn btn-sm btn-primary me-1">Save</button>
                                            <button type="button" class="btn btn-sm btn-secondary cancel-btn" data-row-id="card-<?= $row['id'] ?>">Cancel</button>
                                        </div>
                                    </form>
                                </td>
                                <td></td>
                            </tr>
                        <?php endwhile; ?>
                    </tbody>
                </table>
            </div>
        <?php endif; ?>
    </div>
    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/js/bootstrap.bundle.min.js"></script>
    <script>
        document.addEventListener('DOMContentLoaded', function () {
            const sidebar = document.getElementById('sidebarMenu');
            const toggleBtn = document.getElementById('toggleSidebar');
            toggleBtn.addEventListener('click', () => sidebar.classList.toggle('active'));
            document.addEventListener('click', function (event) {
                if (window.innerWidth < 768 && sidebar.classList.contains('active') &&
                    !sidebar.contains(event.target) && !toggleBtn.contains(event.target)) {
                    sidebar.classList.remove('active');
                }
            });
            document.querySelectorAll('.edit-btn').forEach(button => {
                button.addEventListener('click', function () {
                    const rowId = this.getAttribute('data-row-id');
                    document.getElementById(`view-${rowId}`).style.display = 'none';
                    document.getElementById(`edit-${rowId}`).classList.add('active');
                });
            });
            document.querySelectorAll('.cancel-btn').forEach(button => {
                button.addEventListener('click', function () {
                    const rowId = this.getAttribute('data-row-id');
                    document.getElementById(`edit-${rowId}`).classList.remove('active');
                    document.getElementById(`view-${rowId}`).style.display = 'table-row';
                });
            });
            document.getElementById('themeToggle').addEventListener('click', function () {
                document.body.classList.toggle('dark-theme');
                localStorage.setItem('theme', document.body.classList.contains('dark-theme') ? 'dark' : 'light');
            });
            window.onload = function () {
                const savedTheme = localStorage.getItem('theme');
                if (savedTheme === 'dark') {
                    document.body.classList.add('dark-theme');
                }
            };
        });
    </script>
</body>
</html>
<?php
$conn->close();
ob_end_flush();
?>