<?php
// ecommerce.php
$host = 'localhost';
$db = 'AskDb';
$user = 'root';
$pass = '';
$conn = new mysqli($host, $user, $pass, $db);
if ($conn->connect_error) {
    die("Connection failed: " . $conn->connect_error);
}

// Debug: Check if query returns results
$sql = "SELECT * FROM service_cards WHERE service = 'ecommerce' ORDER BY created_at DESC";
$result = $conn->query($sql);
$card_count = $result->num_rows; // Count of matching records
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>E-commerce</title>
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap@5.2.3/dist/css/bootstrap.min.css">
    <link href="https://cdnjs.cloudflare.com/ajax/libs/bootstrap-icons/1.10.5/font/bootstrap-icons.min.css" rel="stylesheet">
    <link href="https://fonts.googleapis.com/css2?family=Poppins:wght@300;400;600;700&display=swap" rel="stylesheet">
    <link rel="stylesheet" href="../styles/style.css">
    <link rel="icon" type="image/x-icon" href="../images/favicon.png">
    <style>
        .blog-card {
            position: relative;
            overflow: hidden;
            border-radius: 15px;
            box-shadow: 0 6px 20px rgba(0, 0, 0, 0.1);
            transition: transform 0.3s ease, box-shadow 0.3s ease;
            height: 350px; /* Increased height for better tag display */
            border: 1px solid rgba(255, 255, 255, 0.2);
        }
        .blog-card:hover {
            transform: translateY(-10px);
            box-shadow: 0 10px 30px rgba(0, 0, 0, 0.2);
        }
        .blog-card img, .blog-card video {
            width: 100%;
            height: 100%;
            object-fit: cover; /* Ensure image/video fills the card */
            position: absolute;
            top: 0;
            left: 0;
            z-index: 1;
        }
        .blog-overlay {
            position: absolute;
            bottom: 0;
            left: 0;
            right: 0;
            background: linear-gradient(to top, rgba(0, 123, 255, 0.8), transparent); /* Blue gradient for brand feel */
            color: white;
            padding: 25px;
            transition: opacity 0.3s ease;
            opacity: 0.95;
            z-index: 2; /* Ensure overlay is above image/video */
        }
        .blog-card:hover .blog-overlay {
            opacity: 1;
        }
        .blog-overlay h5 {
            margin: 0 0 10px;
            font-size: 1.5rem;
            font-weight: 700;
            text-shadow: 1px 1px 3px rgba(0, 0, 0, 0.5);
        }
        .blog-overlay p {
            margin: 0 0 15px;
            font-size: 1rem;
            color: #f0f0f0;
            text-shadow: 1px 1px 2px rgba(0, 0, 0, 0.3);
        }
        .blog-overlay .tags {
            margin-bottom: 15px;
        }
        .blog-overlay .tags span {
            display: inline-block;
            background: rgba(255, 255, 255, 0.2);
            padding: 5px 12px;
            border-radius: 12px;
            font-size: 0.85rem;
            margin-right: 8px;
            margin-bottom: 8px;
            color: #fff;
            text-shadow: 1px 1px 1px rgba(0, 0, 0, 0.3);
        }
        .blog-overlay a {
            color: #fff;
            text-decoration: none;
            font-weight: 600;
            padding: 10px 20px;
            border: 2px solid #fff;
            border-radius: 25px;
            background: rgba(255, 255, 255, 0.1);
            transition: background 0.3s ease, color 0.3s ease, transform 0.3s ease;
        }
        .blog-overlay a:hover {
            background: #fff;
            color: #007bff;
            transform: scale(1.05);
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
                        <a class="nav-link" href="../index.php"><i class="icon bi bi-house"></i>Home</a>
                    </li>
                    <li class="nav-item">
                        <a class="nav-link" href="aboutus.php"><i class="icon bi bi-info-circle"></i>About</a>
                    </li>
                    <li class="nav-item">
                        <a class="nav-link" href="contactus.php"><i class="icon bi bi-envelope"></i>Contact</a>
                    </li>
                    <li class="nav-item">
                        <a class="nav-link active" href="services.php"><i class="icon bi bi-briefcase"></i>Services</a>
                    </li>
                    <li class="nav-item">
                        <a class="nav-link" href="blog.php"><i class="icon bi bi-journal"></i>Blogs</a>
                    </li>
                    <li class="nav-item">
                        <a class="nav-link" href="faqs.php"><i class="icon bi bi-question-circle"></i>FAQs</a>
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

    <br><br>

    <section class="cta">
        <div class="container">
            <h2>Empowering E-Commerce with ASK WebSolutions</h2>
            <p>At ASK WebSolutions, we provide end-to-end e-commerce solutions to help businesses launch, grow, and scale successfully. From <strong>Shopify store creation, product hunting, dropshipping setups, and wholesale/retail listings</strong> to <strong>private label branding</strong> and <strong>reliable supplier sourcing in China & Pakistan</strong>, we ensure your store is built for long-term success.</p>
            
            <p>We also offer expert support for <strong>Amazon (PL setup, wholesale listing, arbitrage, and brand approval)</strong> and <strong>Etsy store creation</strong>, making it easier for you to expand across top marketplaces. Beyond store management, our team provides <strong>business setup guidance</strong> and assists with <strong>LLC formation in the USA (Wyoming, Florida, Texas, New York)</strong> and <strong>LTD formation in the UK</strong>.</p>
            
            <p>With ASK WebSolutions, your e-commerce vision transforms into a thriving, scalable online business.</p>
            
            <a href="#" class="btn" id="exploreProjectsBtn">Explore Our E-Commerce Projects</a>
            <a href="servicesform.php" class="btn">Get Service</a>
        </div>
    </section>

    <section class="container py-5" id="project" style="display: none;">
        <!-- Debug: Display message if no cards are found -->
        <?php if ($card_count === 0): ?>
            <div class="alert alert-warning text-center">
                No e-commerce service cards found. Please add a card in the admin dashboard with service type 'ecommerce'.
            </div>
        <?php else: ?>
            <div class="row g-4">
                <?php while ($row = $result->fetch_assoc()): ?>
                    <div class="col-md-6">
                        <div class="blog-card">
                            <?php
                            $background = $row['background'] ? '../admin/uploads/' . htmlspecialchars(basename($row['background'])) : 'https://via.placeholder.com/400x350';
                            $extension = strtolower(pathinfo($row['background'], PATHINFO_EXTENSION));
                            $isVideo = in_array($extension, ['mp4', 'webm', 'ogg']);
                            ?>
                            <?php if ($isVideo): ?>
                                <video autoplay muted loop playsinline>
                                    <source src="<?= htmlspecialchars($background) ?>" type="video/<?= $extension ?>">
                                    Your browser does not support the video tag.
                                </video>
                            <?php else: ?>
                                <img src="<?= htmlspecialchars($background) ?>" alt="Card Background">
                            <?php endif; ?>
                            <div class="blog-overlay">
                                <h5><?= htmlspecialchars($row['title'] ?? 'No Title') ?></h5>
                                <p><?= htmlspecialchars($row['description'] ?? 'No Description') ?></p>
                                <?php if (!empty($row['tags'])): ?>
                                    <div class="tags">
                                        <?php $tags = explode(',', $row['tags']); ?>
                                        <?php foreach ($tags as $tag): ?>
                                            <span><?= trim(htmlspecialchars($tag)) ?></span>
                                        <?php endforeach; ?>
                                    </div>
                                <?php endif; ?>
                                <a href="<?= htmlspecialchars($row['link'] ?? '#') ?>">Open</a>
                            </div>
                        </div>
                    </div>
                <?php endwhile; ?>
            </div>
        <?php endif; ?>
    </section>

    <br><br>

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
                <li><a href="../index.php" class="text-white text-decoration-none">Home</a></li>
                <li><a href="aboutus.php" class="text-white text-decoration-none">About</a></li>
                <li><a href="services.php" class="text-white text-decoration-none">Services</a></li>
                <li><a href="contactus.php" class="text-white text-decoration-none">Contact</a></li>
                <li><a href="faqs.php" class="text-white text-decoration-none">FAQs</a></li>
            </ul>
            </div>
            <div class="col-md-6 text-center text-md-end">
            <h5>Legal</h5>
            <ul class="list-unstyled">
                <li><a href="privacypolicy.php" class="text-white text-decoration-none">Privacy Policy</a></li>
                <li><a href="termsofcondition.php" class="text-white text-decoration-none">Terms of Service</a></li>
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
    <script src="../scripts/servicescript.js"></script>
</body>
</html>
<?php
$conn->close();
?>