<?php
$host = 'localhost';
$db = 'AskDb';
$user = 'root';
$pass = '';
$conn = new mysqli($host, $user, $pass, $db);
if ($conn->connect_error) {
    die("Connection failed: " . $conn->connect_error);
}

// Fetch single blog if ID is provided
$blog = null;
if (isset($_GET['id'])) {
    $id = intval($_GET['id']);
    $res = $conn->query("SELECT * FROM blogs WHERE id = $id");
    $blog = $res->fetch_assoc();
}
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Blog</title>
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap@5.2.3/dist/css/bootstrap.min.css">
    <link href="https://cdnjs.cloudflare.com/ajax/libs/bootstrap-icons/1.10.5/font/bootstrap-icons.min.css" rel="stylesheet">
    <link href="https://fonts.googleapis.com/css2?family=Poppins:wght@300;400;600;700&display=swap" rel="stylesheet">
    <link rel="stylesheet" href="../styles/style.css">
    <link rel="icon" type="image/x-icon" href="../images/favicon.png">
    <style>
    .blog-header {
        background: #343a40;
        color: #ffffff;
        padding: 60px 20px;
        text-align: center;
        border-radius: 15px;
        margin-bottom: 40px;
    }
    .blog-header h1 {
        font-size: 3rem;
        font-weight: 700;
        margin-bottom: 10px;
    }
    .blog-header p {
        font-size: 1.2rem;
    }
    </style>
</head>
<body>
<nav class="navbar navbar-expand-lg navbar-dark">
    <div class="container-fluid">
        <a class="navbar-brand" href="../index.php">AskWebSolutions</a>
        <button class="navbar-toggler" type="button" data-bs-toggle="collapse" data-bs-target="#navbarNav" aria-controls="navbarNav" aria-expanded="false" aria-label="Toggle navigation">
            <span class="navbar-toggler-icon"></span>
        </button>
        <div class="collapse navbar-collapse" id="navbarNav">
            <ul class="navbar-nav">
                <li class="nav-item">
                    <a class="nav-link" href="../index.php"><i class="icon bi bi-house"></i> Home</a>
                </li>
                <li class="nav-item">
                    <a class="nav-link" href="aboutus.php"><i class="icon bi bi-info-circle"></i> About</a>
                </li>
                <li class="nav-item">
                    <a class="nav-link" href="contactus.php"><i class="icon bi bi-envelope"></i> Contact</a>
                </li>
                <li class="nav-item">
                    <a class="nav-link" href="services.php"><i class="icon bi bi-briefcase"></i> Services</a>
                </li>
                <li class="nav-item">
                    <a class="nav-link active" href="blog.php"><i class="icon bi bi-journal"></i> Blogs</a>
                </li>
                <li class="nav-item">
                    <a class="nav-link" href="faqs.php"><i class="icon bi bi-question-circle"></i> FAQs</a>
                </li>
            </ul>
            <ul class="navbar-nav ms-auto">
                <li class="nav-item dropdown">
                    <a class="nav-link dropdown-toggle" href="#" id="navbarDropdown" role="button" data-bs-toggle="dropdown" aria-expanded="false">
                        Theme
                    </a>
                    <ul class="dropdown-menu dropdown-menu-end" aria-labelledby="navbarDropdown">
                        <li><button class="dropdown-item" id="themeToggle">Toggle Theme</button></li>
                    </ul>
                </li>
            </ul>
        </div>
    </div>
</nav>

<header class="blog-header">
    <h1>Welcome to Our Blog</h1>
    <p>Discover insights, updates, and trends from AskWebSolutions.</p>
</header>

<section class="container py-5">
    <div class="row g-4">
        <?php if ($blog): ?>
            <div class="blog-content" style="max-width: 800px; margin: 0 auto; padding: 20px;">
                <h1 style="margin-bottom: 1.5rem; color: #333; font-size: 2.5rem; font-weight: 700;"><?= htmlspecialchars($blog['title']) ?></h1>
                <?php if ($blog['image']): ?>
                    <img src="../admin/uploads/<?= htmlspecialchars(basename($blog['image'])) ?>" style="margin-bottom: 1.5rem; max-width: 100%; height: auto; border-radius: 8px;" class="img-fluid" alt="Blog Image" onerror="this.src='https://via.placeholder.com/800x400';">
                <?php endif; ?>
                <p style="line-height: 1.6; color: #555; font-size: 1.1rem;"><?= nl2br(htmlspecialchars($blog['content'])) ?></p>
                <p style="margin-top: 1.5rem; color: #888; font-size: 0.9rem;">Published on: <?= htmlspecialchars($blog['created_at']) ?></p>
                <a href="blog.php" style="display: inline-block; margin-top: 1.5rem; padding: 10px 20px; background-color: #007bff; color: #fff; text-decoration: none; border-radius: 5px; transition: background-color 0.3s;" class="btn btn-primary">Back to Blogs</a>
            </div>
        <?php else: ?>
            <div class="row g-4">
                <?php
                $res = $conn->query("SELECT * FROM blogs ORDER BY created_at DESC");
                while ($row = $res->fetch_assoc()): ?>
                    <div class="col-md-4">
                        <div class="blog-card" style="position: relative; border-radius: 15px; overflow: hidden; transition: transform 0.4s, box-shadow 0.4s; box-shadow: 0 6px 12px rgba(0, 0, 0, 0.15); height: 400px;">
                            <?php if ($row['image']): ?>
                                <img src="../admin/uploads/<?= htmlspecialchars(basename($row['image'])) ?>" style="width: 100%; height: 250px; object-fit: cover;" class="card-img-top img-fluid" alt="Blog Image" onerror="this.src='https://via.placeholder.com/300x200';">
                            <?php else: ?>
                                <img src="https://via.placeholder.com/300x200" style="width: 100%; height: 250px; object-fit: cover;" class="card-img-top img-fluid" alt="Placeholder">
                            <?php endif; ?>
                            <div class="blog-overlay" style="position: absolute; top: 0; left: 0; width: 100%; height: 100%; background: rgba(0, 0, 0, 0.5); color: #ffffff; display: flex; justify-content: center; align-items: center; text-align: center; padding: 20px; transition: background 0.3s;"
                                 onmouseover="this.style.background='rgba(0, 0, 0, 0.7)'; this.parentElement.style.transform='translateY(-10px)'; this.parentElement.style.boxShadow='0 8px 16px rgba(0, 0, 0, 0.2)';"
                                 onmouseout="this.style.background='rgba(0, 0, 0, 0.5)'; this.parentElement.style.transform='translateY(0)'; this.parentElement.style.boxShadow='0 6px 12px rgba(0, 0, 0, 0.15)';">
                                <div class="card-content" style="display: flex; flex-direction: column; justify-content: space-between; height: 100%; padding: 20px;">
                                    <h5 class="card-title" style="font-weight: 700; margin-bottom: 10px; font-size: 1.5rem; text-shadow: 1px 1px 3px rgba(0, 0, 0, 0.7);"><?= htmlspecialchars($row['title']) ?></h5>
                                    <p class="card-text" style="font-size: 1rem; margin-bottom: 20px; text-shadow: 1px 1px 3px rgba(0, 0, 0, 0.7); overflow: hidden; text-overflow: ellipsis; display: -webkit-box; -webkit-line-clamp: 2; -webkit-box-orient: vertical;"><?= htmlspecialchars(substr($row['content'], 0, 100)) . (strlen($row['content']) > 100 ? '...' : '') ?></p>
                                    <a href="?id=<?= $row['id'] ?>" class="custom-view-btn" style="padding: 10px 20px; border: 2px solid #ffffff; background: rgba(255, 255, 255, 0.1); color: #ffffff; text-align: center; border-radius: 20px; cursor: pointer; transition: all 0.3s ease; text-decoration: none; font-weight: 600;"
                                       onmouseover="this.style.background='#007bff'; this.style.borderColor='#007bff'; this.style.transform='translateY(-3px)'; this.style.boxShadow='0 8px 20px rgba(0, 123, 255, 0.4)';"
                                       onmouseout="this.style.background='rgba(255, 255, 255, 0.1)'; this.style.borderColor='#ffffff'; this.style.transform='translateY(0)'; this.style.boxShadow='none';">View Blog</a>
                                </div>
                            </div>
                        </div>
                    </div>
                <?php endwhile; ?>
            </div>
        <?php endif; ?>
    </div>
</section>

<footer class="py-5 text-white" id="footer" style="background-color: #343a40;">
    <div class="container">
      <!-- Row 1: About and Contact -->
      <div class="row">
        <div class="col-lg-4 mb-4">
          <h5>About Us</h5>
          <p>AskWebSolutions provides innovative web solutions to elevate your business to new heights. We are dedicated to delivering exceptional service and support.</p>
        </div>
        <div class="col-lg-4 mb-4 contact-us" >
          <h5>Contact</h5>
          <p><i class="bi bi-envelope"></i> Email: askwebsolutionss@gmail.com</p>
          <p><i class="bi bi-telephone"></i> Phone: +92 336 9479196</p>
          <p><i class="bi bi-geo-alt"></i> Address: b 103 b block commercial market</p>
        </div>
        <div class="col-lg-4 mb-4 text-center">
          <h5>Follow Us</h5>
          <div class="d-flex justify-content-center">
            <a href="https://www.facebook.com/profile.php?id=61580704557193" class="text-white mx-2"><i class="bi bi-facebook"></i></a>
            <a href="https://wa.me/923369479196" class="text-white mx-2"><i class="bi bi-whatsapp"></i></a>
            <a href="https://www.instagram.com/askwebsolutions/" class="text-white mx-2"><i class="bi bi-instagram"></i></a>
            <a href="#" class="text-white mx-2"><i class="bi bi-linkedin"></i></a>
          </div>
        </div>
      </div>
      <!-- Row 2: Newsletter Subscription -->
      <div class="row mt-4">
        <div class="col-12 text-center">
          <h5>Stay Updated</h5>
          <p>Subscribe to our newsletter to get the latest updates and offers.</p>
          <form id="subscribeForm" class="d-flex justify-content-center">
            <input type="email" id="email" name="email" class="form-control w-50 me-2" placeholder="Enter your email" required>
            <button type="submit" class="btn btn-success">Subscribe</button>
          </form>
        </div>
      </div>
      <!-- Row 3: Quick Links -->
      <div class="row mt-4">
        <div class="col-md-6 text-center text-md-start">
          <h5>Quick Links</h5>
          <ul class="list-unstyled">
            <li><a href="../index.php" class=" text-decoration-none">Home</a></li>
            <li><a href="aboutus.php" class=" text-decoration-none">About</a></li>
            <li><a href="services.php" class=" text-decoration-none">Services</a></li>
            <li><a href="contactus.php" class=" text-decoration-none">Contact</a></li>
            <li><a href="faqs.php" class=" text-decoration-none">FAQs</a></li>
          </ul>
        </div>
        <div class="col-md-6 text-center text-md-end">
          <h5>Legal</h5>
          <ul class="list-unstyled">
            <li><a href="privacypolicy.php" class=" text-decoration-none">Privacy Policy</a></li>
            <li><a href="termsofcondition.php" class=" text-decoration-none">Terms of Service</a></li>
          </ul>
        </div>
      </div>
      <!-- Footer Bottom -->
      <hr class="my-4 text-white">
      <div class="row">
        <div class="col-12 text-center">
          <p class="mb-0">© 2025 AskWebSolutions. All rights reserved.</p>
        </div>
      </div>
    </div>
</footer>

<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.2.3/dist/js/bootstrap.bundle.min.js"></script>
<script src="../scripts/scripts.js"></script>
<script src="../scripts/subscribe.js"></script>
</body>
</html>
<?php
$conn->close();
?>