<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>about us</title>
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap@5.2.3/dist/css/bootstrap.min.css">
    <link href="https://cdnjs.cloudflare.com/ajax/libs/bootstrap-icons/1.10.5/font/bootstrap-icons.min.css" rel="stylesheet">
    <link href="https://fonts.googleapis.com/css2?family=Poppins:wght@300;400;600;700&display=swap" rel="stylesheet">
    <link rel="stylesheet" href="../styles/style.css">
   <link rel="icon" type="image/x-icon" href="../images/favicon.png">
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
                    <a class="nav-link active" href="aboutus.php"><i class="icon bi bi-info-circle"></i>About</a>
                </li>
                <li class="nav-item">
                    <a class="nav-link" href="contactus.php"><i class="icon bi bi-envelope"></i>Contact</a>
                </li>
                <li class="nav-item">
                    <a class="nav-link" href="services.php"><i class="icon bi bi-briefcase"></i>Services</a>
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

<section class="about-us py-5">
    <div class="container">
        <div class="row mb-5">
            <div class="col text-center">
                <h1 class="display-5 fw-bold">About AskWebSolutions</h1>
                <p class="text-muted">Delivering innovative web solutions to elevate your business.</p>
            </div>
        </div>

        <!-- Mission and Vision -->
        <div class="row align-items-center mb-5">
            <div class="col-md-6">
                <h2 class="fw-bold">Our Mission</h2>
                <p>At AskWebSolutions, our mission is to empower businesses through innovative web solutions that drive growth and success. We are dedicated to delivering exceptional service, tailored strategies, and impactful results that help our clients thrive in the digital world.</p>
            </div>
            <div class="col-md-6">
                <img src="../images/mission.jpg" alt="Mission Image" class="img-fluid rounded shadow">
            </div>
        </div>

        <div class="row align-items-center mb-5">
            <div class="col-md-6 order-md-2">
                <h2 class="fw-bold">Our Vision</h2>
                <p>We envision a world where businesses flourish online through seamless, innovative, and efficient web solutions. Our goal is to redefine excellence in web development while delivering unmatched customer satisfaction.</p>
            </div>
            <div class="col-md-6 order-md-1">
                <img src="../images/Vision.png" alt="Vision Image" class="img-fluid rounded shadow">
            </div>
        </div>

        <div class="row align-items-center mb-5">
            <div class="col-md-6">
                <h2 class="fw-bold">Registered with GOV & SECP</h2>
                <p>At AskWebSolutions, our mission is to empower businesses through innovative web solutions that drive growth and success. 
                We are a company proudly registered with the <strong>SECP</strong> and the <strong>Government of Pakistan</strong>, ensuring trust and compliance at every step. 
                Our commitment is to deliver exceptional service, tailored strategies, and impactful results that help our clients thrive in the digital world.</p>
            </div>
            <div class="col-md-6">
                <img src="../images/gov.png" alt="Mission Image" class="img-fluid rounded shadow">
            </div>
        </div>

        <div>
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
        </div>

        <!-- Team Section -->
        <div class="row mb-5">
            <div class="col text-center">
                <h2 class="fw-bold">Co Founders</h2>
                <p class="text-muted">A group of passionate and dedicated professionals.</p>
            </div>
        </div>

        <div class="row">
            <div class="col-md-4 text-center">
                <img src="../images/avaar.webp" alt="Muhammad Aatif" class="img-fluid rounded-circle mb-3" style="width: 150px; height: 150px;">
                <h5>Muhammad Aatif Chaudhary</h5>
                <p>Co-Founders / Partners</p>
                <h1 class="fw-bold" style="font-size: 3rem; color: #212529;">A</h1>
            </div>
            <div class="col-md-4 text-center">
                <img src="../images/profile_pic.jpg" alt="Subhan Mehmood" class="img-fluid rounded-circle mb-3" style="width: 150px; height: 150px;">
                <h5>Subhan Mehmood</h5>
                <p>CEO & Founder</p>
                <h1 class="fw-bold" style="font-size: 3rem; color: #212529;">S</h1>
            </div>
            <div class="col-md-4 text-center">
                <img src="../images/avaar.webp" alt="Muhammad Kashif" class="img-fluid rounded-circle mb-3" style="width: 150px; height: 150px;">
                <h5>Muhammad Kashif Chaudhary</h5>
                <p>Co-Founders / Partners</p>
                <h1 class="fw-bold" style="font-size: 3rem; color: #212529;">K</h1>
            </div>
        </div>
        <div>
            <h2 class="fw-bold text-center" style="font-size: 3rem; color: #212529;">WebSolutions</h2>
        </div>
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