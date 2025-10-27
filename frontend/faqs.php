<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>FAQs - ASK WebSolutions</title>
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
                        <a class="nav-link" href="services.php"><i class="icon bi bi-briefcase"></i>Services</a>
                    </li>
                    <li class="nav-item">
                        <a class="nav-link" href="blog.php"><i class="icon bi bi-journal"></i>Blogs</a>
                    </li>
                    <li class="nav-item">
                        <a class="nav-link active" href="faqs.php"><i class="icon bi bi-question-circle"></i>FAQs</a>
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

    <header class="text-center">
        <h2 class="fw-bold">Frequently Asked Questions</h2>
        <p>Your questions answered. If you can't find what you're looking for, feel free to contact us.</p>
    </header>

    <section class="container py-5">
        <div class="accordion" id="faqAccordion">
            <div class="accordion-item">
                <h2 class="accordion-header" id="headingOne">
                    <button class="accordion-button" type="button" data-bs-toggle="collapse" data-bs-target="#collapseOne" aria-expanded="true" aria-controls="collapseOne">
                        What services does AskWebSolutions provide?
                    </button>
                </h2>
                <div id="collapseOne" class="accordion-collapse collapse show" aria-labelledby="headingOne" data-bs-parent="#faqAccordion">
                    <div class="accordion-body">
                        We provide a variety of services including web development, design, digital marketing, e-commerce solutions, and online teaching platforms.
                    </div>
                </div>
            </div>

            <div class="accordion-item">
                <h2 class="accordion-header" id="headingTwo">
                    <button class="accordion-button collapsed" type="button" data-bs-toggle="collapse" data-bs-target="#collapseTwo" aria-expanded="false" aria-controls="collapseTwo">
                        How can I contact customer support?
                    </button>
                </h2>
                <div id="collapseTwo" class="accordion-collapse collapse" aria-labelledby="headingTwo" data-bs-parent="#faqAccordion">
                    <div class="accordion-body">
                        You can reach out to us via email at support@askwebsolutions.com or call us at +123 456 789 during business hours.
                    </div>
                </div>
            </div>

            <div class="accordion-item">
                <h2 class="accordion-header" id="headingThree">
                    <button class="accordion-button collapsed" type="button" data-bs-toggle="collapse" data-bs-target="#collapseThree" aria-expanded="false" aria-controls="collapseThree">
                    Do you offer custom web solutions?
                </button>
            </h2>
            <div id="collapseThree" class="accordion-collapse collapse" aria-labelledby="headingThree" data-bs-parent="#faqAccordion">
                <div class="accordion-body">
                    Yes, we specialize in creating tailored web solutions to meet your unique business requirements.
                </div>
            </div>
        </div>

        <div class="accordion-item">
            <h2 class="accordion-header" id="headingFour">
                <button class="accordion-button collapsed" type="button" data-bs-toggle="collapse" data-bs-target="#collapseFour" aria-expanded="false" aria-controls="collapseFour">
                    What is your pricing structure?
                </button>
            </h2>
            <div id="collapseFour" class="accordion-collapse collapse" aria-labelledby="headingFour" data-bs-parent="#faqAccordion">
                <div class="accordion-body">
                    Our pricing depends on the scope and complexity of the project. Contact us for a customized quote based on your requirements.
                </div>
            </div>
        </div>

        <div class="accordion-item">
            <h2 class="accordion-header" id="headingFive">
                <button class="accordion-button collapsed" type="button" data-bs-toggle="collapse" data-bs-target="#collapseFive" aria-expanded="false" aria-controls="collapseFive">
                    How long does it take to complete a project?
                </button>
            </h2>
            <div id="collapseFive" class="accordion-collapse collapse" aria-labelledby="headingFive" data-bs-parent="#faqAccordion">
                <div class="accordion-body">
                    The project timeline depends on its complexity and requirements. Typically, it ranges from a few days to several weeks.
                </div>
            </div>
        </div>

        <div class="accordion-item">
            <h2 class="accordion-header" id="headingSix">
                <button class="accordion-button collapsed" type="button" data-bs-toggle="collapse" data-bs-target="#collapseSix" aria-expanded="false" aria-controls="collapseSix">
                    Do you provide ongoing support after project completion?
                </button>
            </h2>
            <div id="collapseSix" class="accordion-collapse collapse" aria-labelledby="headingSix" data-bs-parent="#faqAccordion">
                <div class="accordion-body">
                    Yes, we offer ongoing support and maintenance services to ensure your website or application runs smoothly.
                </div>
            </div>
        </div>

        <div class="accordion-item">
            <h2 class="accordion-header" id="headingSeven">
                <button class="accordion-button collapsed" type="button" data-bs-toggle="collapse" data-bs-target="#collapseSeven" aria-expanded="false" aria-controls="collapseSeven">
                    Can you assist with website SEO optimization?
                </button>
            </h2>
            <div id="collapseSeven" class="accordion-collapse collapse" aria-labelledby="headingSeven" data-bs-parent="#faqAccordion">
                <div class="accordion-body">
                    Absolutely! We provide SEO services to improve your website's visibility on search engines and drive more traffic.
                </div>
            </div>
        </div>

        <div class="accordion-item">
            <h2 class="accordion-header" id="headingEight">
                <button class="accordion-button collapsed" type="button" data-bs-toggle="collapse" data-bs-target="#collapseEight" aria-expanded="false" aria-controls="collapseEight">
                    Do you work with startups or small businesses?
                </button>
            </h2>
            <div id="collapseEight" class="accordion-collapse collapse" aria-labelledby="headingEight" data-bs-parent="#faqAccordion">
                <div class="accordion-body">
                    Yes, we love working with startups and small businesses to help them establish their online presence and grow.
                </div>
            </div>
        </div>

        <div class="accordion-item">
            <h2 class="accordion-header" id="headingNine">
                <button class="accordion-button collapsed" type="button" data-bs-toggle="collapse" data-bs-target="#collapseNine" aria-expanded="false" aria-controls="collapseNine">
                    What platforms do you use for e-commerce development?
                </button>
            </h2>
            <div id="collapseNine" class="accordion-collapse collapse" aria-labelledby="headingNine" data-bs-parent="#faqAccordion">
                <div class="accordion-body">
                    We work with various platforms such as Shopify, WooCommerce, and custom solutions based on your needs.
                </div>
            </div>
        </div>

        <div class="accordion-item">
            <h2 class="accordion-header" id="headingTen">
                <button class="accordion-button collapsed" type="button" data-bs-toggle="collapse" data-bs-target="#collapseTen" aria-expanded="false" aria-controls="collapseTen">
                    Do you provide training for website management?
                </button>
            </h2>
            <div id="collapseTen" class="accordion-collapse collapse" aria-labelledby="headingTen" data-bs-parent="#faqAccordion">
                <div class="accordion-body">
                    Yes, we offer training sessions to help you manage your website efficiently after deployment.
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
    
</body>
</html>