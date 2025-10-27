<!DOCTYPE html>
<html lang="en">
<head>
  <meta charset="UTF-8" />
  <meta name="viewport" content="width=device-width, initial-scale=1" />
  <title>Request a Service - ASK WebSolutions</title>
  <link rel="icon" type="image/x-icon" href="../images/favicon.png">
  <link href="https://fonts.googleapis.com/css2?family=Poppins&display=swap" rel="stylesheet" />
  <link rel="stylesheet" href="../styles/form.css">
</head>
<body>
  <div class="form-container">
    <button id="theme-toggle">Light Mode</button>
    <h2>Request a Service</h2>
     <?php if (!empty($successMsg)): ?>
      <div class="alert alert-success"><?= $successMsg ?></div>
    <?php elseif (!empty($errorMsg)): ?>
      <div class="alert alert-error"><?= $errorMsg ?></div>
    <?php endif; ?>
    <form id="serviceForm" method="POST" action="../backend/serviceform.php">
      <div class="form-row">
        <div class="input-group">
          <label for="name">Full Name</label>
          <input type="text" id="name" name="name" placeholder="Enter your full name" required />
        </div>
        <div class="input-group">
          <label for="email">Email Address</label>
          <input type="email" id="email" name="email" placeholder="Enter your email" required />
        </div>
      </div>
      <div class="form-row">
        <div class="input-group">
          <label for="phone">Phone Number</label>
          <input type="text" id="phone" name="phone" placeholder="03xx-xxxxxxx" required />
        </div>
        <div class="input-group">
          <label for="service">Select a Service</label>
          <select id="service" name="service" required>
            <option value="">-- Choose Service --</option>
            <option value="web">Web Design & Development</option>
            <option value="frontend">Front-End Development</option>
            <option value="backend">Back-End Development</option>
            <option value="fullstack">Full Stack Development</option>
            <option value="seo">SEO Optimization</option>
            <option value="smm">Social Media Marketing</option>
            <option value="graphic">Graphic Designing</option>
            <option value="uiux">UI/UX Design</option>
            <option value="branding">Branding & Logo Design</option>
            <option value="content">Content Writing</option>
            <option value="app">Mobile App Development</option>
            <option value="ecommerce">E-Commerce Solutions</option>
            <option value="wordpress">WordPress Development</option>
            <option value="customcms">Custom CMS Development</option>
            <option value="software">Custom Software Development</option>
            <option value="database">Database Management</option>
            <option value="cloud">Cloud Services</option>
            <option value="hosting">Web Hosting & Domain Services</option>
            <option value="email">Email Marketing</option>
            <option value="cyber">Cybersecurity Services</option>
            <option value="support">Technical Support</option>
            <option value="consulting">IT Consulting</option>
            <option value="training">IT Training & Workshops</option>
            <option value="others">Other</option>
          </select>
        </div>
      </div>
      <div class="form-row">
        <div class="input-group">
          <label for="budget">Estimated Budget (PKR)</label>
          <input type="number" id="budget" name="budget" placeholder="e.g., 25000" required />
        </div>
        <div class="input-group">
          <label for="deadline">Time Limit / Deadline</label>
          <input type="date" id="deadline" name="deadline" required />
        </div>
      </div>
      <div class="input-group" style="width: 100%;">
        <label for="details">Project Details</label>
        <textarea id="details" name="details" placeholder="Tell us more about your project or request..." required></textarea>
      </div>
      <button type="submit" class="submit-btn">Submit Request</button>
    </form>
  </div>
   <script>
    const themeToggleBtn = document.getElementById('theme-toggle');
    const body = document.body;
    const serviceForm = document.getElementById('serviceForm');
    const formMessage = document.getElementById('form-message');

    function updateThemeButton() {
      themeToggleBtn.textContent = body.classList.contains('light-theme') ? 'Dark Mode' : 'Light Mode';
    }

    themeToggleBtn.addEventListener('click', () => {
      body.classList.toggle('light-theme');
      updateThemeButton();
    });

    updateThemeButton();
  </script>
</body>
</html>