<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>home</title>
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap@5.2.3/dist/css/bootstrap.min.css">
    <link href="https://cdnjs.cloudflare.com/ajax/libs/bootstrap-icons/1.10.5/font/bootstrap-icons.min.css" rel="stylesheet">
    <link href="https://fonts.googleapis.com/css2?family=Poppins:wght@300;400;600;700&display=swap" rel="stylesheet">
    <link rel="stylesheet" href="./styles/style.css">
    <link rel="icon" type="image/x-icon" href="images\favicon.png">
</head>
<body>

<nav class="navbar navbar-expand-lg navbar-dark">
    <div class="container-fluid">
        <a class="navbar-brand" href="index.php">AskWebSolutions</a>
        <button class="navbar-toggler" type="button" data-bs-toggle="collapse" data-bs-target="#navbarNav" aria-controls="navbarNav" aria-expanded="false" aria-label="Toggle navigation">
            <span class="navbar-toggler-icon"></span>
        </button>
        <div class="collapse navbar-collapse" id="navbarNav">
            <ul class="navbar-nav">
                <li class="nav-item">
                    <a class="nav-link active" href="index.php"><i class="icon bi bi-house"></i>Home</a>
                </li>
                <li class="nav-item">
                    <a class="nav-link" href="frontend\aboutus.php"><i class="icon bi bi-info-circle"></i>About</a>
                </li>
                <li class="nav-item">
                    <a class="nav-link" href="frontend\contactus.php"><i class="icon bi bi-envelope"></i>Contact</a>
                </li>
                <li class="nav-item">
                    <a class="nav-link" href="frontend\services.php"><i class="icon bi bi-briefcase"></i>Services</a>
                </li>
                <li class="nav-item">
                    <a class="nav-link" href="frontend\blog.php"><i class="icon bi bi-journal"></i>Blogs</a>
                </li>
                <li class="nav-item">
                    <a class="nav-link" href="frontend\faqs.php"><i class="icon bi bi-question-circle"></i>FAQs</a>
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

<section class="highlight-section">
    <div class="text-content">
        <h2>ASK Web Solutions</h2>
        <p>Discover cutting-edge technologies and strategies to elevate your business to new heights. Our team delivers exceptional services tailored to your needs.</p>
        <button onclick="window.location.href='frontend/aboutus.php'">Learn More</button>
    </div>
    <div class="image-content">
        <img src="images/asklogo.jpeg" alt="Web Solutions Image">
    </div>
</section>

<!-- Section 4: Timeline -->
<section class="my-5">
    <h2 class="text-center mb-4 fw-bold">Our Journey</h2>
    <div class="timeline">
        <div class="timeline-item right">
            <div class="timeline-item-content">
                <h5>2015</h5>
                <p>Founded with a vision to innovate.</p>
                <span class="timeline-pointer"></span>
            </div>
        </div>
        <div class="timeline-item left">
            <div class="timeline-item-content">
                <h5>2018</h5>
                <p>Expanded our team and services globally.</p>
                <span class="timeline-pointer"></span>
            </div>
        </div>
        <div class="timeline-item right">
            <div class="timeline-item-content">
                <h5>2022</h5>
                <p>Delivered multiple successful projects across various industries.</p>
                <span class="timeline-pointer"></span>
            </div>
        </div>
        <div class="timeline-item left">
            <div class="timeline-item-content">
                <h5>2025</h5>
                <p>Continuing to innovate and lead through impactful projects and global collaboration.</p>
                <span class="timeline-pointer"></span>
            </div>
        </div>
    </div>
</section>

<section class="cta">
    <div class="container">
        <h2>Want to Share or See Feedback?</h2>
        <p>Read what others have to say or leave your own review about our services.</p>
        <a href="frontend\reviews.php" class="btn">Give & Watch Reviews</a>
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
<script src="./scripts/scripts.js"></script>
<script src="./scripts/subscribe.js"></script>

</body>
</html>