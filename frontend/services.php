<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Home - ASK WebSolutions</title>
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
    <br>
    <br>
    <section class="features py-5">
        <div class="container">
            <div class="row text-center">
                <div class="col-md-4">
                    <div>
                        <i class="icon bi bi-lightbulb-fill"></i>
                    </div>
                    <h5>Innovative Solutions</h5>
                    <p>We deliver creative and forward-thinking solutions tailored to your needs.</p>
                </div>
                <div class="col-md-4">
                    <div>
                        <i class="icon bi bi-gear-fill"></i>
                    </div>
                    <h5>Expert Support</h5>
                    <p>Our team is here to provide unmatched support every step of the way.</p>
                </div>
                <div class="col-md-4">
                    <div>
                        <i class="icon bi bi-globe"></i>
                    </div>
                    <h5>Global Reach</h5>
                    <p>We operate worldwide to bring you services that transcend borders.</p>
                </div>
            </div>
        </div>
    </section>
    <section id="services" class="py-5">
        <div class="container">
            <div class="row text-center mb-5">
                <div class="col">
                    <h2 class="fw-bold">Our Services</h2>
                    <p class="text-muted">We provide top-notch services tailored for your needs.</p>
                </div>
            </div>
            <div class="row g-4">
                <div class="col-md-4">
                    <div class="service-card text-center">
                        <i class="bi bi-globe"></i>
                        <h5 class="mt-3">Development</h5>
                        <p>Crafting scalable, secure, and feature-rich websites and apps that drive business growth..</p>
                        <a href="development.php" class="btn">Learn More</a>
                    </div>
                </div>
                <div class="col-md-4">
                    <div class="service-card text-center">
                        <i class="bi bi-brush"></i>
                        <h5 class="mt-3">Designing</h5>
                        <p>We craft creative and innovative designs that elevate your brand identity and leave a lasting impression.</p>
                        <a href="designing.php" class="btn">Learn More</a>
                    </div>
                </div>
                <div class="col-md-4">
                    <div class="service-card text-center">
                        <i class="bi bi-bar-chart"></i>
                        <h5 class="mt-3">Marketing</h5>
                        <p>Proven strategies to grow your online presence and connect effectively with your target audience.</p>
                        <a href="marketing.php" class="btn">Learn More</a>
                    </div>
                </div>
            </div>

            <!-- Row for last 2 cards centered -->
            <div class="row g-4 justify-content-center mt-4">
                <div class="col-md-4">
                    <div class="service-card text-center">
                        <i class="bi bi-cart"></i>
                        <h5 class="mt-3">Ecommerce</h5>
                        <p>Building powerful e-commerce solutions that drive sales and grow your online business.</p>
                        <a href="ecommerce.php" class="btn">Learn More</a>
                    </div>
                </div>
                <div class="col-md-4">
                    <div class="service-card text-center">
                        <i class="bi bi-tools"></i>
                        <h5 class="mt-3">Others</h5>
                        <p>Tailored solutions and essential services to meet your unique business needs.</p>
                        <a href="others.php" class="btn">Learn More</a>
                    </div>
                </div>
            </div>
        </div>
    </section>

    <section class="cta">
        <div class="container">
            <h2>Ready to Elevate Your Business?</h2>
            <p>Join hundreds of satisfied clients and let us help you achieve your goals.</p>
            <a href="servicesform.php" class="btn">Get Started Now</a>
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