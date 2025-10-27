<?php
// index.php
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Online Learning</title>
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap@5.2.3/dist/css/bootstrap.min.css">
    <link href="https://cdnjs.cloudflare.com/ajax/libs/bootstrap-icons/1.10.5/font/bootstrap-icons.min.css" rel="stylesheet">
    <link href="https://fonts.googleapis.com/css2?family=Poppins:wght@300;400;600;700&display=swap" rel="stylesheet">
    <link rel="stylesheet" href="../styles/style.css">
    <link rel="icon" type="image/x-icon" href="../images/favicon.png">
    <link rel="stylesheet" href="../styles/teach.css">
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

<section class="cta">
    <div class="container">
        <h2>Empowering Education with Seamless Online Teaching Solutions at ASK WebSolutions</h2>
        <p>At ASK WebSolutions, we provide robust and intuitive online teaching platforms designed to create engaging virtual learning environments. Whether you’re a school, university, or independent educator, our solutions make it easy to deliver high-quality, interactive lessons that connect students with instructors from anywhere in the world.</p>
        <p>With customizable features like live streaming, interactive tools, and real-time feedback, ASK WebSolutions ensures a smooth and effective online learning experience. Let us help you bring your educational vision to life with innovative technology and user-friendly design.</p>
        <div class="col-md-12 mt-5">
            <h4 class="fw-semibold mb-3">Courses</h4>
            <div class="row">
                <!-- Column 1 -->
                <div class="col-md-4">
                    <ul class="list-group list-group-flush" style="list-style-type: none; padding-left: 0;">
                        <li style="font-weight: 500;">Front End Web Development</li>
                        <li style="font-weight: 500;">.NET Development</li>
                        <li style="font-weight: 500;">PHP/LARAVEL Development</li>
                    </ul>
                </div>

                <!-- Column 2 -->
                <div class="col-md-4">
                    <ul class="list-group list-group-flush" style="list-style-type: none; padding-left: 0;">
                        <li style="font-weight: 500;">Digital Marketing</li>
                        <li style="font-weight: 500;">Designing</li>
                        <li style="font-weight: 500;">WordPress</li>
                    </ul>
                </div>

                <!-- Column 3 -->
                <div class="col-md-4">
                    <ul class="list-group list-group-flush" style="list-style-type: none; padding-left: 0;">
                        <li style="font-weight: 500;">Full-Stack Development</li>
                        <li style="font-weight: 500;">Basic Computer Course</li>
                        <li style="font-weight: 500;">E-Commerce Course</li>
                    </ul>
                </div>
            </div>
        </div>
        <br>
        <br>
        <a href="#" class="btn" id="exploreProjectsBtn">Explore Our Online Teaching Solutions</a>
        <a href="enroll.php" class="btn">Enroll Now</a>
    </div>
</section>



<section class="container py-5" id="project" style="display: none;">
    <div class="container my-5">
        <div class="row align-items-start gy-4">
            <h2 class="fw-bold display-6">Master Front-End Web Development with <span class="text-primary">ASK WebSolutions</span></h2>
            <!-- Text Column -->
            <div class="col-md-6">
                <p class="text-muted mt-3">
                    Join our comprehensive Front-End Development Course and learn the skills needed to build beautiful, responsive, and dynamic websites. This course is designed for beginners and intermediate learners who want to become proficient in <strong>HTML, CSS, Bootstrap, JavaScript, jQuery, AJAX</strong>, and modern front-end frameworks.
                </p>
                <p class="text-muted">
                    Our hands-on, project-based approach ensures you gain both theoretical knowledge and practical skills. Get trained by industry professionals and start building your portfolio today!
                </p>
            </div>
    
            <!-- Image Column -->
            <div class="col-md-6 text-center">
                <div class="bg-dark p-3 rounded shadow-lg">
                    <img src="../images/front end.jpg" alt="Web Development Illustration" class="img-fluid rounded" style="max-height: 400px; object-fit: cover;">
                </div>
            </div>
    
            <!-- Full Width Course Content List -->
           <div class="container my-5">
                <h4 class="fw-semibold mb-4">Course Content</h4>
                    <div class="row g-4">
                        
                        <!-- HTML, CSS, Bootstrap -->
                        <div class="col-md-3">
                            <h5 class="fw-bold mb-3 text-primary">HTML, CSS & Bootstrap</h5>
                            <div class="scrollable-list-wrapper">
                                <ul class="list-group list-group-flush">
                                <li class="list-group-item">Introduction to Web Development</li>
                                <li class="list-group-item">HTML Basics & Tags</li>
                                <li class="list-group-item">HTML5 Semantic Elements</li>
                                <li class="list-group-item">Block vs Inline Elements</li>
                                <li class="list-group-item">Forms and Input Types</li>
                                <li class="list-group-item">Audio & Video Embedding</li>
                                <li class="list-group-item">CSS Basics & Selectors</li>
                                <li class="list-group-item">Box Model, Padding & Margin</li>
                                <li class="list-group-item">Position, Float, Z-index</li>
                                <li class="list-group-item">Media Queries & Responsiveness</li>
                                <li class="list-group-item">Bootstrap Grid System</li>
                                <li class="list-group-item">Bootstrap Forms & Components</li>
                                </ul>
                            </div>
                        </div>

                        <!-- JavaScript -->
                        <div class="col-md-3">
                            <h5 class="fw-bold mb-3 text-success">JavaScript</h5>
                            <div class="scrollable-list-wrapper">
                                <ul class="list-group list-group-flush">
                                <li class="list-group-item">JS Syntax & Variables</li>
                                <li class="list-group-item">Data Types and Operators</li>
                                <li class="list-group-item">Conditionals & Loops</li>
                                <li class="list-group-item">Functions & Scope</li>
                                <li class="list-group-item">Arrays and Objects</li>
                                <li class="list-group-item">DOM Manipulation</li>
                                <li class="list-group-item">Event Handling</li>
                                <li class="list-group-item">Form Validation</li>
                                <li class="list-group-item">ES6 Features</li>
                                <li class="list-group-item">AJAX & Fetch API</li>
                                </ul>
                            </div>
                        </div>

                        <!-- React -->
                        <div class="col-md-3">
                            <h5 class="fw-bold mb-3 text-danger">React Basics</h5>
                            <div class="scrollable-list-wrapper">
                                <ul class="list-group list-group-flush">
                                <li class="list-group-item">Introduction to React</li>
                                <li class="list-group-item">JSX & Components</li>
                                <li class="list-group-item">Props and State</li>
                                <li class="list-group-item">Conditional Rendering</li>
                                <li class="list-group-item">Lists and Keys</li>
                                <li class="list-group-item">Forms in React</li>
                                <li class="list-group-item">useState and useEffect</li>
                                <li class="list-group-item">Component Lifecycle</li>
                                <li class="list-group-item">React Router Basics</li>
                                </ul>
                            </div>
                        </div>

                        <!-- WordPress -->
                        <div class="col-md-3">
                            <h5 class="fw-bold mb-3 text-warning">WordPress</h5>
                            <div class="scrollable-list-wrapper">
                                <ul class="list-group list-group-flush">
                                <li class="list-group-item">Introduction to WordPress</li>
                                <li class="list-group-item">Installing WP Locally</li>
                                <li class="list-group-item">Themes & Plugins</li>
                                <li class="list-group-item">Creating Pages and Posts</li>
                                <li class="list-group-item">Menus and Widgets</li>
                                <li class="list-group-item">Forms using Plugins</li>
                                <li class="list-group-item">Media Management</li>
                                <li class="list-group-item">User Roles and Permissions</li>
                                <li class="list-group-item">Website Customization</li>
                                <li class="list-group-item">Backup & Security Plugins</li>
                                </ul>
                            </div>
                        </div>
                    </div>
            </div>
        </div>
    </div>
    
    <br>
    <hr style="border: 0; height: 5px; background-color: black;">
    <br>

    <div class="container my-5">
        <div class="row align-items-start gy-4">
            <h2 class="fw-bold display-6">Master Full Stack Development with <span class="text-primary">ASK WebSolutions</span></h2>

            <!-- Text Column -->
            <div class="col-md-6">
                <p class="text-muted mt-3">
                    Join our in-depth Full Stack Development Course and gain the skills to build modern, scalable web applications from scratch. This course covers both front-end and back-end technologies including <strong>HTML, CSS, Bootstrap, JavaScript</strong>, <strong>.NET (C#)</strong>, and <strong>MySQL</strong>.
                </p>
                <p class="text-muted">
                    Learn from industry experts through real-world projects and interactive sessions. Whether you’re just starting or want to enhance your development capabilities, this course will guide you to become a proficient Full Stack Web Developer.
                </p>
            </div>

            <!-- Image Column -->
            <div class="col-md-6 text-center">
                <div class="bg-dark p-3 rounded shadow-lg">
                    <img src="../images/full stack.jpg" alt="Full Stack Development" class="img-fluid rounded" style="max-height: 400px; object-fit: cover;">
                </div>
            </div>

            <!-- Course Content -->
            <div class="container my-5">
                <h4 class="fw-semibold mb-4">Course Content</h4>
                <div class="row g-4">

                    <!-- Frontend: HTML, CSS, Bootstrap -->
                    <div class="col-md-3">
                        <h5 class="fw-bold mb-3 text-primary">HTML, CSS & Bootstrap</h5>
                        <div class="scrollable-list-wrapper">
                            <ul class="list-group list-group-flush">
                                <li class="list-group-item">Intro to Web Development</li>
                                <li class="list-group-item">HTML Elements & Tags</li>
                                <li class="list-group-item">Semantic HTML5</li>
                                <li class="list-group-item">Forms and Input Fields</li>
                                <li class="list-group-item">Media Embedding</li>
                                <li class="list-group-item">CSS Selectors & Styling</li>
                                <li class="list-group-item">Box Model & Flexbox</li>
                                <li class="list-group-item">Positioning & Layout</li>
                                <li class="list-group-item">Responsive Design</li>
                                <li class="list-group-item">Bootstrap Grid System</li>
                                <li class="list-group-item">Bootstrap Components</li>
                            </ul>
                        </div>
                    </div>

                    <!-- Frontend: JavaScript -->
                    <div class="col-md-3">
                        <h5 class="fw-bold mb-3 text-success">JavaScript</h5>
                        <div class="scrollable-list-wrapper">
                            <ul class="list-group list-group-flush">
                                <li class="list-group-item">JavaScript Syntax & Basics</li>
                                <li class="list-group-item">Data Types & Variables</li>
                                <li class="list-group-item">Functions and Scope</li>
                                <li class="list-group-item">Arrays and Loops</li>
                                <li class="list-group-item">DOM Manipulation</li>
                                <li class="list-group-item">Event Listeners</li>
                                <li class="list-group-item">Form Validation</li>
                                <li class="list-group-item">ES6 Features</li>
                                <li class="list-group-item">AJAX & API Requests</li>
                            </ul>
                        </div>
                    </div>

                    <!-- Backend: .NET (C#) -->
                    <div class="col-md-3">
                        <h5 class="fw-bold mb-3 text-danger">Backend with .NET (C#)</h5>
                        <div class="scrollable-list-wrapper">
                            <ul class="list-group list-group-flush">
                                <li class="list-group-item">Intro to .NET Core</li>
                                <li class="list-group-item">C# Basics</li>
                                <li class="list-group-item">OOP in C#</li>
                                <li class="list-group-item">Razor Pages & MVC</li>
                                <li class="list-group-item">Routing and Controllers</li>
                                <li class="list-group-item">Data Binding & Forms</li>
                                <li class="list-group-item">Dependency Injection</li>
                                <li class="list-group-item">Error Handling</li>
                                <li class="list-group-item">Email Notifications</li>
                                <li class="list-group-item">Hosting & Deployment</li>
                            </ul>
                        </div>
                    </div>

                    <!-- Backend: MySQL Database -->
                    <div class="col-md-3">
                        <h5 class="fw-bold mb-3 text-warning">Database (MySQL)</h5>
                        <div class="scrollable-list-wrapper">
                            <ul class="list-group list-group-flush">
                                <li class="list-group-item">Database Fundamentals</li>
                                <li class="list-group-item">Installing MySQL</li>
                                <li class="list-group-item">Database Design</li>
                                <li class="list-group-item">CRUD Operations</li>
                                <li class="list-group-item">SQL Queries</li>
                                <li class="list-group-item">Connecting DB to .NET</li>
                                <li class="list-group-item">Using Entity Framework</li>
                                <li class="list-group-item">Migrations & Seeding</li>
                                <li class="list-group-item">Joins & Relationships</li>
                                <li class="list-group-item">Security & Data Protection</li>
                            </ul>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>

    <br>
    <hr style="border: 0; height: 5px; background-color: black;">
    <br>

    <div class="container my-5">
        <div class="row align-items-start gy-4">
            <h2 class="fw-bold display-6">Master Graphic Designing with <span class="text-primary">ASK WebSolutions</span></h2>

            <!-- Text Column -->
            <div class="col-md-6">
                <p class="text-muted mt-3">
                    Unlock your creativity with our professional Graphic Designing Course. Whether you're a beginner or looking to sharpen your skills, this course covers all the tools and techniques you need to become a confident designer using <strong>Canva, Adobe Illustrator, Photoshop</strong>, and <strong>animation tools</strong>.
                </p>
                <p class="text-muted">
                    Learn design theory, branding, and real-world techniques from expert instructors. Through hands-on projects, you'll build a strong portfolio and gain the skills to start freelancing or working professionally in the design industry.
                </p>
            </div>

            <!-- Image Column -->
            <div class="col-md-6 text-center">
                <div class="bg-dark p-3 rounded shadow-lg">
                    <img src="../images/graphic.jpg" alt="Graphic Designing Course" class="img-fluid rounded" style="max-height: 400px; object-fit: cover;">
                </div>
            </div>

            <!-- Course Content -->
            <div class="container my-5">
                <h4 class="fw-semibold mb-4">Course Content</h4>
                <div class="row g-4">

                    <!-- Canva -->
                    <div class="col-md-3">
                        <h5 class="fw-bold mb-3 text-primary">Canva</h5>
                        <div class="scrollable-list-wrapper">
                            <ul class="list-group list-group-flush">
                                <li class="list-group-item">Getting Started with Canva</li>
                                <li class="list-group-item">Design Interface Overview</li>
                                <li class="list-group-item">Social Media Post Design</li>
                                <li class="list-group-item">Posters & Flyers</li>
                                <li class="list-group-item">Business Cards & Logos</li>
                                <li class="list-group-item">Brand Kit & Templates</li>
                                <li class="list-group-item">Presentations & Infographics</li>
                                <li class="list-group-item">Animations in Canva</li>
                                <li class="list-group-item">Exporting & Downloading</li>
                            </ul>
                        </div>
                    </div>

                    <!-- Adobe Illustrator -->
                    <div class="col-md-3">
                        <h5 class="fw-bold mb-3 text-success">Adobe Illustrator</h5>
                        <div class="scrollable-list-wrapper">
                            <ul class="list-group list-group-flush">
                                <li class="list-group-item">Introduction to Illustrator</li>
                                <li class="list-group-item">Tools & Workspaces</li>
                                <li class="list-group-item">Vector Drawing Techniques</li>
                                <li class="list-group-item">Creating Logos</li>
                                <li class="list-group-item">Typography & Fonts</li>
                                <li class="list-group-item">Color Theory & Gradients</li>
                                <li class="list-group-item">Pen Tool & Shapes</li>
                                <li class="list-group-item">Exporting & Formats</li>
                            </ul>
                        </div>
                    </div>

                    <!-- Photoshop -->
                    <div class="col-md-3">
                        <h5 class="fw-bold mb-3 text-danger">Adobe Photoshop</h5>
                        <div class="scrollable-list-wrapper">
                            <ul class="list-group list-group-flush">
                                <li class="list-group-item">Photoshop Basics</li>
                                <li class="list-group-item">Image Editing & Retouching</li>
                                <li class="list-group-item">Layers & Layer Masks</li>
                                <li class="list-group-item">Photo Manipulation</li>
                                <li class="list-group-item">Social Media Graphics</li>
                                <li class="list-group-item">Mockups & UI Elements</li>
                                <li class="list-group-item">Filters and Adjustments</li>
                                <li class="list-group-item">Smart Objects</li>
                                <li class="list-group-item">Saving for Web & Print</li>
                            </ul>
                        </div>
                    </div>

                    <!-- Animations -->
                    <div class="col-md-3">
                        <h5 class="fw-bold mb-3 text-warning">Animations</h5>
                        <div class="scrollable-list-wrapper">
                            <ul class="list-group list-group-flush">
                                <li class="list-group-item">Intro to Motion Graphics</li>
                                <li class="list-group-item">Tools for Animation (Canva & Others)</li>
                                <li class="list-group-item">Frame-by-Frame Animation</li>
                                <li class="list-group-item">Animating Text and Shapes</li>
                                <li class="list-group-item">Logo Animations</li>
                                <li class="list-group-item">Intro/Outro Video Graphics</li>
                                <li class="list-group-item">Exporting Animated Videos</li>
                                <li class="list-group-item">GIF Creation</li>
                                <li class="list-group-item">Best Practices for Animation</li>
                            </ul>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>

    <br>
    <hr style="border: 0; height: 5px; background-color: black;">
    <br>

    <div class="container my-5">
        <div class="row align-items-start gy-4">
            <h2 class="fw-bold display-6">Master .NET Full Stack Development with <span class="text-primary">ASK WebSolutions</span></h2>

            <!-- Text Column -->
            <div class="col-md-6">
                <p class="text-muted mt-3">
                    Become a full stack developer with our in-depth .NET Development Course. Learn how to build dynamic, database-driven web applications using <strong>.NET Core, C#, Razor Pages, and MySQL</strong>. Whether you're a beginner or an aspiring backend developer, this course is your gateway to mastering Microsoft’s modern development stack.
                </p>
                <p class="text-muted">
                    Gain hands-on experience with project-based learning, database integration, and secure login systems. Learn to deploy professional-grade applications and kickstart your career as a backend/full stack developer.
                </p>
            </div>

            <!-- Image Column -->
            <div class="col-md-6 text-center">
                <div class="bg-dark p-3 rounded shadow-lg">
                    <img src="../images/NET.jpg" alt=".NET Development" class="img-fluid rounded" style="max-height: 400px; object-fit: cover;">
                </div>
            </div>

            <!-- Course Content -->
            <div class="container my-5">
                <h4 class="fw-semibold mb-4">Course Content</h4>
                <div class="row g-4">

                    <!-- C# Basics -->
                    <div class="col-md-3">
                        <h5 class="fw-bold mb-3 text-primary">C# Fundamentals</h5>
                        <div class="scrollable-list-wrapper">
                            <ul class="list-group list-group-flush">
                                <li class="list-group-item">Intro to C# & .NET Ecosystem</li>
                                <li class="list-group-item">Variables & Data Types</li>
                                <li class="list-group-item">Control Structures</li>
                                <li class="list-group-item">Object-Oriented Programming</li>
                                <li class="list-group-item">Classes & Inheritance</li>
                                <li class="list-group-item">Interfaces & Abstract Classes</li>
                                <li class="list-group-item">Collections & LINQ</li>
                                <li class="list-group-item">Error Handling</li>
                            </ul>
                        </div>
                    </div>

                    <!-- Razor Pages -->
                    <div class="col-md-3">
                        <h5 class="fw-bold mb-3 text-success">Razor Pages</h5>
                        <div class="scrollable-list-wrapper">
                            <ul class="list-group list-group-flush">
                                <li class="list-group-item">Introduction to Razor Pages</li>
                                <li class="list-group-item">Routing & Page Model</li>
                                <li class="list-group-item">Working with Forms</li>
                                <li class="list-group-item">Model Binding & Validation</li>
                                <li class="list-group-item">Partial Views & Layout</li>
                                <li class="list-group-item">CRUD Operations</li>
                                <li class="list-group-item">Session & TempData</li>
                                <li class="list-group-item">Authentication Basics</li>
                            </ul>
                        </div>
                    </div>

                    <!-- MySQL Integration -->
                    <div class="col-md-3">
                        <h5 class="fw-bold mb-3 text-danger">MySQL Database</h5>
                        <div class="scrollable-list-wrapper">
                            <ul class="list-group list-group-flush">
                                <li class="list-group-item">Database Design & ERD</li>
                                <li class="list-group-item">Installing MySQL & Workbench</li>
                                <li class="list-group-item">Creating Tables & Relationships</li>
                                <li class="list-group-item">SQL Queries & Joins</li>
                                <li class="list-group-item">Connecting .NET to MySQL</li>
                                <li class="list-group-item">Using Entity Framework Core</li>
                                <li class="list-group-item">Migrations & Seeding</li>
                                <li class="list-group-item">LINQ Queries with MySQL</li>
                            </ul>
                        </div>
                    </div>

                    <!-- Full Stack Projects -->
                    <div class="col-md-3">
                        <h5 class="fw-bold mb-3 text-warning">Full Stack Projects</h5>
                        <div class="scrollable-list-wrapper">
                            <ul class="list-group list-group-flush">
                                <li class="list-group-item">User Registration & Login System</li>
                                <li class="list-group-item">Admin Dashboard & User Roles</li>
                                <li class="list-group-item">Email Notifications & Forms</li>
                                <li class="list-group-item">Blog/Portfolio Website</li>
                                <li class="list-group-item">CRUD Web App with MySQL</li>
                                <li class="list-group-item">Theme Toggle (Dark/Light)</li>
                                <li class="list-group-item">Hosting on IIS / Deployment</li>
                                <li class="list-group-item">Final Capstone Project</li>
                            </ul>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>

    <br>
    <hr style="border: 0; height: 5px; background-color: black;">
    <br>

    <div class="container my-5">
        <div class="row align-items-start gy-4">
            <h2 class="fw-bold display-6">Master PHP Full Stack Development with <span class="text-primary">ASK WebSolutions</span></h2>

            <!-- Text Column -->
            <div class="col-md-6">
                <p class="text-muted mt-3">
                    Join our practical PHP Development Course and become a full stack web developer. Learn how to build dynamic, database-driven websites using <strong>PHP, MySQL, HTML, CSS, and JavaScript</strong>. Ideal for aspiring backend developers and freelancers.
                </p>
                <p class="text-muted">
                    This course covers everything from core PHP to advanced backend systems with CRUD operations, login authentication, form handling, and deployment. Get hands-on experience with real-world projects and grow your web development skills.
                </p>
            </div>

            <!-- Image Column -->
            <div class="col-md-6 text-center">
                <div class="bg-dark p-3 rounded shadow-lg">
                    <img src="../images/php development.png" alt="PHP Development" class="img-fluid rounded" style="max-height: 400px; object-fit: cover;">
                </div>
            </div>

            <!-- Course Content -->
            <div class="container my-5">
                <h4 class="fw-semibold mb-4">Course Content</h4>
                <div class="row g-4">

                    <!-- PHP Basics -->
                    <div class="col-md-3">
                        <h5 class="fw-bold mb-3 text-primary">PHP Fundamentals</h5>
                        <div class="scrollable-list-wrapper">
                            <ul class="list-group list-group-flush">
                                <li class="list-group-item">Intro to PHP & Server-Side Concepts</li>
                                <li class="list-group-item">PHP Syntax & Variables</li>
                                <li class="list-group-item">Control Structures & Loops</li>
                                <li class="list-group-item">Functions & Arrays</li>
                                <li class="list-group-item">Forms and User Input</li>
                                <li class="list-group-item">GET vs POST Methods</li>
                                <li class="list-group-item">Sessions and Cookies</li>
                                <li class="list-group-item">Error Handling in PHP</li>
                            </ul>
                        </div>
                    </div>

                    <!-- MySQL Integration -->
                    <div class="col-md-3">
                        <h5 class="fw-bold mb-3 text-success">MySQL Database</h5>
                        <div class="scrollable-list-wrapper">
                            <ul class="list-group list-group-flush">
                                <li class="list-group-item">Database Setup & Tables</li>
                                <li class="list-group-item">PHPMyAdmin Usage</li>
                                <li class="list-group-item">CRUD with PHP & MySQL</li>
                                <li class="list-group-item">MySQL Joins and Filters</li>
                                <li class="list-group-item">Prepared Statements</li>
                                <li class="list-group-item">Database Security Best Practices</li>
                                <li class="list-group-item">Login Authentication</li>
                                <li class="list-group-item">Forgot Password System</li>
                            </ul>
                        </div>
                    </div>

                    <!-- Frontend + PHP -->
                    <div class="col-md-3">
                        <h5 class="fw-bold mb-3 text-danger">Frontend Integration</h5>
                        <div class="scrollable-list-wrapper">
                            <ul class="list-group list-group-flush">
                                <li class="list-group-item">Using PHP with HTML</li>
                                <li class="list-group-item">Dynamic Forms and Inputs</li>
                                <li class="list-group-item">Displaying MySQL Data in HTML</li>
                                <li class="list-group-item">Form Validations with PHP</li>
                                <li class="list-group-item">File Upload Handling</li>
                                <li class="list-group-item">AJAX with PHP</li>
                                <li class="list-group-item">Email Sending with PHP Mail()</li>
                                <li class="list-group-item">Theme Toggle Integration</li>
                            </ul>
                        </div>
                    </div>

                    <!-- Projects -->
                    <div class="col-md-3">
                        <h5 class="fw-bold mb-3 text-warning">Live Projects</h5>
                        <div class="scrollable-list-wrapper">
                            <ul class="list-group list-group-flush">
                                <li class="list-group-item">User Login & Registration System</li>
                                <li class="list-group-item">Contact Form with Email</li>
                                <li class="list-group-item">Simple Blog or CMS</li>
                                <li class="list-group-item">Admin Panel with CRUD</li>
                                <li class="list-group-item">Product Catalog System</li>
                                <li class="list-group-item">News Posting Website</li>
                                <li class="list-group-item">Portfolio Site with Backend</li>
                                <li class="list-group-item">Live Hosting & Deployment</li>
                            </ul>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>

    <br>
    <hr style="border: 0; height: 5px; background-color: black;">
    <br>

    <div class="container my-5">
        <div class="row align-items-start gy-4">
            <h2 class="fw-bold display-6">Become a Digital Marketing Expert with <span class="text-primary">ASK WebSolutions</span></h2>

            <!-- Text Column -->
            <div class="col-md-6">
                <p class="text-muted mt-3">
                    Our Digital Marketing Course is designed for students, entrepreneurs, and professionals who want to master the latest tools and strategies in the digital landscape. Learn how to drive traffic, generate leads, and grow online presence for businesses and brands.
                </p>
                <p class="text-muted">
                    This hands-on training includes SEO, social media marketing, email campaigns, paid advertising, and analytics — everything you need to become a certified digital marketer.
                </p>
            </div>

            <!-- Image Column -->
            <div class="col-md-6 text-center">
                <div class="bg-dark p-3 rounded shadow-lg">
                    <img src="../images/marketing.jpg" alt="Digital Marketing Skills" class="img-fluid rounded" style="max-height: 400px; object-fit: cover;">
                </div>
            </div>

            <!-- Course Content -->
            <div class="container my-5">
                <h4 class="fw-semibold mb-4">Course Content</h4>
                <div class="row g-4">

                    <!-- SEO -->
                    <div class="col-md-3">
                        <h5 class="fw-bold mb-3 text-primary">SEO (Search Engine Optimization)</h5>
                        <div class="scrollable-list-wrapper">
                            <ul class="list-group list-group-flush">
                                <li class="list-group-item">SEO Basics & Terminology</li>
                                <li class="list-group-item">On-Page SEO Techniques</li>
                                <li class="list-group-item">Off-Page SEO Strategies</li>
                                <li class="list-group-item">Keyword Research Tools</li>
                                <li class="list-group-item">Google Search Console & Analytics</li>
                            </ul>
                        </div>
                    </div>

                    <!-- Social Media -->
                    <div class="col-md-3">
                        <h5 class="fw-bold mb-3 text-success">Social Media Marketing</h5>
                        <div class="scrollable-list-wrapper">
                            <ul class="list-group list-group-flush">
                                <li class="list-group-item">Facebook & Instagram Marketing</li>
                                <li class="list-group-item">LinkedIn & Twitter Strategy</li>
                                <li class="list-group-item">Content Planning & Scheduling</li>
                                <li class="list-group-item">Hashtags & Engagement Tactics</li>
                                <li class="list-group-item">Creating Ads for Social Media</li>
                            </ul>
                        </div>
                    </div>

                    <!-- Google Ads & Email -->
                    <div class="col-md-3">
                        <h5 class="fw-bold mb-3 text-danger">Paid Ads & Email Marketing</h5>
                        <div class="scrollable-list-wrapper">
                            <ul class="list-group list-group-flush">
                                <li class="list-group-item">Introduction to Google Ads</li>
                                <li class="list-group-item">Campaign Types & Bidding</li>
                                <li class="list-group-item">Writing Effective Ad Copy</li>
                                <li class="list-group-item">Email Marketing Tools (Mailchimp etc.)</li>
                                <li class="list-group-item">Creating Email Campaigns</li>
                            </ul>
                        </div>
                    </div>

                    <!-- Analytics & Strategy -->
                    <div class="col-md-3">
                        <h5 class="fw-bold mb-3 text-warning">Analytics & Strategy</h5>
                        <div class="scrollable-list-wrapper">
                            <ul class="list-group list-group-flush">
                                <li class="list-group-item">Understanding Google Analytics</li>
                                <li class="list-group-item">Analyzing Traffic & Conversions</li>
                                <li class="list-group-item">Marketing Funnels & Customer Journey</li>
                                <li class="list-group-item">Creating Digital Strategies</li>
                                <li class="list-group-item">Building Your Portfolio</li>
                            </ul>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>

    <br>
    <hr style="border: 0; height: 5px; background-color: black;">
    <br>

    <div class="container my-5">
        <div class="row align-items-start gy-4">
            <h2 class="fw-bold display-6">Master Database Management with <span class="text-primary">ASK WebSolutions</span></h2>

            <!-- Text Column -->
            <div class="col-md-6">
                <p class="text-muted mt-3">
                    Learn how to manage, query, and design powerful databases with our hands-on Database Course. This course is perfect for web developers, data analysts, and IT students looking to master <strong>MySQL, SQL Queries, Relationships, and Normalization</strong>.
                </p>
                <p class="text-muted">
                    Through interactive lessons and real-world exercises, you'll understand the core concepts of database design and how to efficiently interact with databases using tools like PHPMyAdmin and SQL CLI.
                </p>
            </div>

            <!-- Image Column -->
            <div class="col-md-6 text-center">
                <div class="bg-dark p-3 rounded shadow-lg">
                    <img src="../images/database.jpg" alt="Database Course" class="img-fluid rounded" style="max-height: 400px; object-fit: cover;">
                </div>
            </div>

            <!-- Course Content -->
            <div class="container my-5">
                <h4 class="fw-semibold mb-4">Course Content</h4>
                <div class="row g-4">

                    <!-- MySQL Basics -->
                    <div class="col-md-3">
                        <h5 class="fw-bold mb-3 text-primary">MySQL Fundamentals</h5>
                        <div class="scrollable-list-wrapper">
                            <ul class="list-group list-group-flush">
                                <li class="list-group-item">Introduction to Databases</li>
                                <li class="list-group-item">MySQL Installation & Setup</li>
                                <li class="list-group-item">Database & Table Creation</li>
                                <li class="list-group-item">Data Types & Constraints</li>
                                <li class="list-group-item">Basic SQL Commands (SELECT, INSERT)</li>
                                <li class="list-group-item">UPDATE and DELETE Queries</li>
                                <li class="list-group-item">Using PHPMyAdmin</li>
                            </ul>
                        </div>
                    </div>

                    <!-- SQL Queries -->
                    <div class="col-md-3">
                        <h5 class="fw-bold mb-3 text-success">SQL Queries</h5>
                        <div class="scrollable-list-wrapper">
                            <ul class="list-group list-group-flush">
                                <li class="list-group-item">Filtering with WHERE</li>
                                <li class="list-group-item">Sorting & LIMIT</li>
                                <li class="list-group-item">Aggregate Functions (COUNT, SUM)</li>
                                <li class="list-group-item">GROUP BY & HAVING Clauses</li>
                                <li class="list-group-item">INNER JOIN & LEFT JOIN</li>
                                <li class="list-group-item">Subqueries</li>
                                <li class="list-group-item">Views and Stored Procedures</li>
                                <li class="list-group-item">Database Indexing</li>
                            </ul>
                        </div>
                    </div>

                    <!-- Database Design -->
                    <div class="col-md-3">
                        <h5 class="fw-bold mb-3 text-danger">Database Design</h5>
                        <div class="scrollable-list-wrapper">
                            <ul class="list-group list-group-flush">
                                <li class="list-group-item">Normalization (1NF, 2NF, 3NF)</li>
                                <li class="list-group-item">Primary and Foreign Keys</li>
                                <li class="list-group-item">Entity Relationship Diagrams (ERD)</li>
                                <li class="list-group-item">One-to-One Relationships</li>
                                <li class="list-group-item">One-to-Many Relationships</li>
                                <li class="list-group-item">Many-to-Many Modeling</li>
                                <li class="list-group-item">Data Integrity</li>
                                <li class="list-group-item">Backup & Restore</li>
                            </ul>
                        </div>
                    </div>

                    <!-- Real-World Projects -->
                    <div class="col-md-3">
                        <h5 class="fw-bold mb-3 text-warning">Hands-On Projects</h5>
                        <div class="scrollable-list-wrapper">
                            <ul class="list-group list-group-flush">
                                <li class="list-group-item">Student Records Database</li>
                                <li class="list-group-item">Inventory Management DB</li>
                                <li class="list-group-item">E-Commerce Product Catalog</li>
                                <li class="list-group-item">User Login Table Structure</li>
                                <li class="list-group-item">Blog or CMS Database</li>
                                <li class="list-group-item">Banking Transaction Records</li>
                                <li class="list-group-item">Library Management System</li>
                                <li class="list-group-item">Live Integration with Frontend</li>
                            </ul>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>

    <br>
    <hr style="border: 0; height: 5px; background-color: black;">
    <br>

    <div class="container my-5">
        <div class="row align-items-start gy-4">
            <h2 class="fw-bold display-6">Master WordPress Development with <span class="text-primary">ASK WebSolutions</span></h2>

            <!-- Text Column -->
            <div class="col-md-6">
                <p class="text-muted mt-3">
                    Launch your web development journey with our in-depth WordPress course. Learn how to create stunning, dynamic, and responsive websites using the world’s most popular CMS platform—<strong>WordPress</strong>.
                </p>
                <p class="text-muted">
                    Whether you’re a beginner or looking to enhance your skills, this course covers everything from basic setup to theme customization and plugin development. Build real-world projects and manage content like a pro!
                </p>
            </div>

            <!-- Image Column -->
            <div class="col-md-6 text-center">
                <div class="bg-dark p-3 rounded shadow-lg">
                    <img src="../images/wordpress.jpg" alt="WordPress Course" class="img-fluid rounded" style="max-height: 400px; object-fit: cover;">
                </div>
            </div>

            <!-- Course Content -->
            <div class="container my-5">
                <h4 class="fw-semibold mb-4">Course Content</h4>
                <div class="row g-4">

                    <!-- WordPress Basics -->
                    <div class="col-md-3">
                        <h5 class="fw-bold mb-3 text-primary">WordPress Basics</h5>
                        <div class="scrollable-list-wrapper">
                            <ul class="list-group list-group-flush">
                                <li class="list-group-item">Introduction to WordPress</li>
                                <li class="list-group-item">Local Server Setup (XAMPP/MAMP)</li>
                                <li class="list-group-item">Installing WordPress</li>
                                <li class="list-group-item">Understanding the Dashboard</li>
                                <li class="list-group-item">Creating Pages and Posts</li>
                                <li class="list-group-item">Categories and Tags</li>
                                <li class="list-group-item">Managing Media Library</li>
                                <li class="list-group-item">User Roles and Permissions</li>
                            </ul>
                        </div>
                    </div>

                    <!-- Themes & Customization -->
                    <div class="col-md-3">
                        <h5 class="fw-bold mb-3 text-success">Themes & Customization</h5>
                        <div class="scrollable-list-wrapper">
                            <ul class="list-group list-group-flush">
                                <li class="list-group-item">Installing and Activating Themes</li>
                                <li class="list-group-item">Customizing Themes</li>
                                <li class="list-group-item">Creating Child Themes</li>
                                <li class="list-group-item">Using Elementor or Page Builders</li>
                                <li class="list-group-item">Theme File Structure</li>
                                <li class="list-group-item">Working with Menus and Widgets</li>
                            </ul>
                        </div>
                    </div>

                    <!-- Plugins & Functionality -->
                    <div class="col-md-3">
                        <h5 class="fw-bold mb-3 text-danger">Plugins & Features</h5>
                        <div class="scrollable-list-wrapper">
                            <ul class="list-group list-group-flush">
                                <li class="list-group-item">Essential Plugins</li>
                                <li class="list-group-item">Forms with Contact Form 7</li>
                                <li class="list-group-item">SEO with Yoast</li>
                                <li class="list-group-item">Speed Optimization Plugins</li>
                                <li class="list-group-item">Security Plugins</li>
                                <li class="list-group-item">Creating Custom Plugins</li>
                                <li class="list-group-item">Backup & Restore</li>
                            </ul>
                        </div>
                    </div>

                    <!-- E-Commerce & Projects -->
                    <div class="col-md-3">
                        <h5 class="fw-bold mb-3 text-warning">E-Commerce & Projects</h5>
                        <div class="scrollable-list-wrapper">
                            <ul class="list-group list-group-flush">
                                <li class="list-group-item">Introduction to WooCommerce</li>
                                <li class="list-group-item">Creating Online Stores</li>
                                <li class="list-group-item">Adding Products & Categories</li>
                                <li class="list-group-item">Managing Orders & Customers</li>
                                <li class="list-group-item">Creating a Blog Website</li>
                                <li class="list-group-item">Portfolio Website Project</li>
                                <li class="list-group-item">Deploying Website Live</li>
                            </ul>
                        </div>
                    </div>

                </div>
            </div>
        </div>
    </div>

    <br>
    <hr style="border: 0; height: 5px; background-color: black;">
    <br>

    <div class="container my-5">
        <div class="row align-items-start gy-4">
            <h2 class="fw-bold display-6">Become an E-commerce Developer with <span class="text-primary">ASK WebSolutions</span></h2>

            <!-- Text Column -->
            <div class="col-md-6">
                <p class="text-muted mt-3">
                    Learn how to build powerful and scalable online stores from scratch. Our E-commerce Development Course covers everything you need to create, manage, and grow successful e-commerce websites.
                </p>
                <p class="text-muted">
                    From setting up payment gateways to managing product catalogs and customer orders, get hands-on experience with popular e-commerce platforms and tools. Perfect for aspiring developers and entrepreneurs.
                </p>
            </div>

            <!-- Image Column -->
            <div class="col-md-6 text-center">
                <div class="bg-dark p-3 rounded shadow-lg">
                    <img src="../images/ecommerce.jpg" alt="E-commerce Development" class="img-fluid rounded" style="max-height: 400px; object-fit: cover;">
                </div>
            </div>

            <!-- Course Content -->
            <div class="container my-5">
                <h4 class="fw-semibold mb-4">Course Content</h4>
                <div class="row g-4">

                    <!-- E-commerce Basics -->
                    <div class="col-md-3">
                        <h5 class="fw-bold mb-3 text-primary">E-commerce Basics</h5>
                        <div class="scrollable-list-wrapper">
                            <ul class="list-group list-group-flush">
                                <li class="list-group-item">Introduction to E-commerce</li>
                                <li class="list-group-item">Types of Online Stores</li>
                                <li class="list-group-item">Setting up Domain & Hosting</li>
                                <li class="list-group-item">Overview of Payment Gateways</li>
                                <li class="list-group-item">Security and SSL Certificates</li>
                            </ul>
                        </div>
                    </div>

                    <!-- Platforms & Tools -->
                    <div class="col-md-3">
                        <h5 class="fw-bold mb-3 text-success">Platforms & Tools</h5>
                        <div class="scrollable-list-wrapper">
                            <ul class="list-group list-group-flush">
                                <li class="list-group-item">WooCommerce with WordPress</li>
                                <li class="list-group-item">Shopify Setup and Customization</li>
                                <li class="list-group-item">Magento Basics</li>
                                <li class="list-group-item">Payment Gateway Integration</li>
                                <li class="list-group-item">Inventory & Order Management</li>
                            </ul>
                        </div>
                    </div>

                    <!-- Frontend & Backend -->
                    <div class="col-md-3">
                        <h5 class="fw-bold mb-3 text-danger">Frontend & Backend</h5>
                        <div class="scrollable-list-wrapper">
                            <ul class="list-group list-group-flush">
                                <li class="list-group-item">HTML, CSS & JavaScript for E-commerce</li>
                                <li class="list-group-item">Backend Setup with PHP/.NET</li>
                                <li class="list-group-item">Database Design for Products & Users</li>
                                <li class="list-group-item">REST APIs for Payment & Shipping</li>
                                <li class="list-group-item">User Authentication & Security</li>
                            </ul>
                        </div>
                    </div>

                    <!-- Marketing & Analytics -->
                    <div class="col-md-3">
                        <h5 class="fw-bold mb-3 text-warning">Marketing & Analytics</h5>
                        <div class="scrollable-list-wrapper">
                            <ul class="list-group list-group-flush">
                                <li class="list-group-item">SEO Best Practices</li>
                                <li class="list-group-item">Email Marketing Integration</li>
                                <li class="list-group-item">Google Analytics for E-commerce</li>
                                <li class="list-group-item">Conversion Rate Optimization</li>
                                <li class="list-group-item">Social Media Strategies</li>
                            </ul>
                        </div>
                    </div>

                </div>
            </div>
        </div>
    </div>

    <br>
    <hr style="border: 0; height: 5px; background-color: black;">
    <br>

    <div class="container my-5">
        <div class="row align-items-start gy-4">
            <h2 class="fw-bold display-6">Start Your Digital Journey with <span class="text-primary">ASK WebSolutions</span></h2>

            <!-- Text Column -->
            <div class="col-md-6">
                <p class="text-muted mt-3">
                    Our Basic Computer Course is designed for absolute beginners who want to gain essential computer skills. Learn how to operate computers confidently and efficiently in both personal and professional environments.
                </p>
                <p class="text-muted">
                    From understanding hardware components to mastering essential software, this course lays a strong foundation for further IT learning and everyday computer use.
                </p>
            </div>

            <!-- Image Column -->
            <div class="col-md-6 text-center">
                <div class="bg-dark p-3 rounded shadow-lg">
                    <img src="../images/comp.jpg" alt="Basic Computer Skills" class="img-fluid rounded" style="max-height: 400px; object-fit: cover;">
                </div>
            </div>

            <!-- Course Content -->
            <div class="container my-5">
                <h4 class="fw-semibold mb-4">Course Content</h4>
                <div class="row g-4">

                    <!-- Computer Basics -->
                    <div class="col-md-3">
                        <h5 class="fw-bold mb-3 text-primary">Computer Basics</h5>
                        <div class="scrollable-list-wrapper">
                            <ul class="list-group list-group-flush">
                                <li class="list-group-item">Introduction to Computers</li>
                                <li class="list-group-item">Hardware Components</li>
                                <li class="list-group-item">Operating Systems Overview</li>
                                <li class="list-group-item">Using the Keyboard and Mouse</li>
                                <li class="list-group-item">Basic Troubleshooting</li>
                            </ul>
                        </div>
                    </div>

                    <!-- Software Essentials -->
                    <div class="col-md-3">
                        <h5 class="fw-bold mb-3 text-success">Software Essentials</h5>
                        <div class="scrollable-list-wrapper">
                            <ul class="list-group list-group-flush">
                                <li class="list-group-item">Using Microsoft Windows</li>
                                <li class="list-group-item">Introduction to Microsoft Office</li>
                                <li class="list-group-item">Word Processing Basics</li>
                                <li class="list-group-item">Spreadsheets and Presentations</li>
                                <li class="list-group-item">Internet Browsing and Email</li>
                            </ul>
                        </div>
                    </div>

                    <!-- Digital Literacy -->
                    <div class="col-md-3">
                        <h5 class="fw-bold mb-3 text-danger">Digital Literacy</h5>
                        <div class="scrollable-list-wrapper">
                            <ul class="list-group list-group-flush">
                                <li class="list-group-item">Understanding File Management</li>
                                <li class="list-group-item">Basic Security & Privacy</li>
                                <li class="list-group-item">Using Cloud Storage</li>
                                <li class="list-group-item">Social Media Basics</li>
                                <li class="list-group-item">Introduction to Digital Communication</li>
                            </ul>
                        </div>
                    </div>

                    <!-- Practical Applications -->
                    <div class="col-md-3">
                        <h5 class="fw-bold mb-3 text-warning">Practical Applications</h5>
                        <div class="scrollable-list-wrapper">
                            <ul class="list-group list-group-flush">
                                <li class="list-group-item">Creating and Managing Documents</li>
                                <li class="list-group-item">Basic Image Editing</li>
                                <li class="list-group-item">Introduction to Multimedia</li>
                                <li class="list-group-item">Using Educational & Utility Software</li>
                                <li class="list-group-item">Preparing for Further IT Learning</li>
                            </ul>
                        </div>
                    </div>

                </div>
            </div>
        </div>
    </div>
    
</section>

<br>
<br>

<footer class="py-5 text-white" id="footer" style="background-color: #343a40;">
        <div class="container">
            <div class="row">
                <div class="col-lg-4 mb-4">
                    <h5>About Us</h5>
                    <p>AskWebSolutions provides innovative web solutions to elevate your business to new heights. We are dedicated to delivering exceptional service and support.</p>
                </div>
                <div class="col-lg-4 mb-4 contact-us">
                    <h5>Contact</h5>
                    <p><i class="bi bi-envelope"></i> Email: ask.websolutions03@gmail.com</p>
                    <p><i class="bi bi-telephone"></i> Phone: +92 336 9479196</p>
                    <p><i class="bi bi-geo-alt"></i> Address: Coming Soon</p>
                </div>
                <div class="col-lg-4 mb-4 text-center">
                    <h5>Follow Us</h5>
                    <div class="d-flex justify-content-center">
                        <a href="https://www.facebook.com/profile.php?id=61569716834993" class="text-white mx-2"><i class="bi bi-facebook"></i></a>
                        <a href="https://wa.me/923369479196" class="text-white mx-2"><i class="bi bi-whatsapp"></i></a>
                        <a href="https://www.instagram.com/ask_websolutions?igsh=MTJrbHVnZGd0aGUwYQ==" class="text-white mx-2"><i class="bi bi-instagram"></i></a>
                        <a href="#" class="text-white mx-2"><i class="bi bi-linkedin"></i></a>
                    </div>
                </div>
            </div>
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
                        <li><a href="signup.php" class="text-white text-decoration-none">Sign Up</a></li>
                        <li><a href="privacypolicy.php" class="text-white text-decoration-none">Privacy Policy</a></li>
                        <li><a href="termsofcondition.php" class="text-white text-decoration-none">Terms of Service</a></li>
                    </ul>
                </div>
            </div>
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
<script src="../scripts/servicescript.js"></script>
<script src="../scripts/subscribe.js"></script>


</body>
</html>