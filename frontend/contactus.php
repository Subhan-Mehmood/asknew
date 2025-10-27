<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Contact Us</title>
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
                    <a class="nav-link active" href="contactus.php"><i class="icon bi bi-envelope"></i>Contact</a>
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

    <section class="contact-us py-5">
        <div class="container">
            <div class="row mb-5">
                <div class="col text-center">
                    <h1 class="display-5 fw-bold">Get in Touch</h1>
                    <p class="text-muted">We'd love to hear from you. Whether you have a question, need support, or just want to say hi, feel free to reach out!</p>
                </div>
            </div>

            <div class="row align-items-center">
                <!-- Contact Form -->
                <div class="col-md-6">
                    <form id="contactForm" class="p-4 rounded shadow" style="background-color: #f8f9fa;">
                        <div class="mb-3">
                            <label for="name" class="form-label">Your Name</label>
                            <input type="text" class="form-control" id="name" name="name" required placeholder="Enter your name">
                        </div>
                        <div class="mb-3">
                            <label for="contactEmail" class="form-label">Email Address</label>
                            <input type="email" class="form-control" id="contactEmail" name="email" required placeholder="Enter your email">
                        </div>
                        <div class="mb-3">
                            <label for="message" class="form-label">Message</label>
                            <textarea class="form-control" id="message" name="message" rows="4" required placeholder="Write your message here"></textarea>
                        </div>
                        <button type="submit" class="btn btn-primary w-100">Send Message</button>
                    </form>
                </div>

                <!-- Contact Details -->
                <div class="col-md-6">
                    <div class="contact-details-box p-4 rounded shadow" style="background-color: #e9ecef;">
                        <h5><i class="bi bi-envelope"></i> Email</h5>
                        <p>ask.websolutions03@gmail.com</p>
                        <h5><i class="bi bi-telephone"></i> Phone</h5>
                        <p>+92 336 9479196</p>
                        <h5><i class="bi bi-clock"></i> Business Hours</h5>
                        <p>Monday - Friday: 9:00 AM - 6:00 PM</p>
                    </div>
                </div>
            </div>

            <!-- Map Section -->
            <div class="row mt-5">
                <div class="col">
                    <div class="rounded shadow overflow-hidden">
                        <iframe src="https://www.google.com/maps/embed?pb=!1m18!1m12!1m3!1d3321.8790463846235!2d73.0679223744625!3d33.63437803968134!2m3!1f0!2f0!3f0!3m2!1i1024!2i768!4f13.1!3m3!1m2!1s0x38df94dbe2e05b9b%3A0x527f27255fba80c2!2sb%2C%20103%20Commercial%20Market%20Rd%2C%20B-Block%20Block%20B%20Satellite%20Town%2C%20Rawalpindi%2C%2046300%2C%20Pakistan!5e0!3m2!1sen!2s!4v1757877883639!5m2!1sen!2s" width="100%" height="350" style="border:0;" allowfullscreen="" loading="lazy" referrerpolicy="no-referrer-when-downgrade"></iframe>
                    </div>
                </div>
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
    <script src="../scripts/contactscript.js"></script>
</body>
</html>