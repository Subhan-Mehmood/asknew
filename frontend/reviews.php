<?php
// Load reviews from backend
include_once('../backend/review.php');
?>

<!DOCTYPE html>
<html lang="en">
<head>
  <meta charset="UTF-8" />
  <meta name="viewport" content="width=device-width, initial-scale=1" />
  <title>Submit a Review - ASK WebSolutions</title>
  <link rel="icon" type="image/x-icon" href="../images/favicon.png">
  <link href="https://fonts.googleapis.com/css2?family=Poppins&display=swap" rel="stylesheet" />
  <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet" integrity="sha384-QWTKZyjpPEjISv5WaRU9OFeRpok6YctnYmDr5pNlyT2bRjXh0JMhjY6hW+ALEwIH" crossorigin="anonymous" />
  <link rel="stylesheet" href="../styles/review.css">
</head>
<body>
  <div class="review-container">
    <button id="theme-toggle">Light Mode</button>
    <h2>Submit Your Review</h2>
    <form id="review-form">
      <div class="form-row">
        <div class="input-group">
          <label for="name">Your Name</label>
          <input type="text" id="name" name="name" placeholder="Enter your name" required />
        </div>
        <div class="input-group">
          <label for="rating">Review Rating</label>
          <select id="rating" name="rating" required>
            <option value="">-- Select rating --</option>
            <option value="5">★★★★★ (5 Stars)</option>
            <option value="4">★★★★☆ (4 Stars)</option>
            <option value="3">★★★☆☆ (3 Stars)</option>
            <option value="2">★★☆☆☆ (2 Stars)</option>
            <option value="1">★☆☆☆☆ (1 Star)</option>
          </select>
        </div>
      </div>

      <div class="form-row">
        <div class="input-group">
          <label for="project-link">Project Link (Optional)</label>
          <input type="url" id="project-link" name="project_link" placeholder="https://example.com" />
        </div>
        <div class="input-group">
          <label for="delivery">Project Delivery</label>
          <select id="delivery" name="delivery" required>
            <option value="">-- Select delivery status --</option>
            <option value="before">Before Time</option>
            <option value="on-time">On Time</option>
            <option value="little-late">A Little Late</option>
            <option value="late">Late Delivery</option>
          </select>
        </div>
      </div>

      <div class="form-row">
        <div class="input-group" style="width: 100%;">
          <label for="service">Service</label>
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

      <div class="input-group" style="width: 100%;">
        <label for="message">Your Review</label>
        <textarea id="message" name="message" placeholder="Share your experience..." required></textarea>
      </div>

      <button type="submit" class="submit-btn">Submit Review</button>
    </form>

    <div class="review-list" id="review-list">
      <?php foreach ($reviews as $review): ?>
        <div class="review-card">
          <h5><?php echo htmlspecialchars($review['name']); ?></h5>
          <p class="star-rating"><?php echo str_repeat('★', $review['rating']) . str_repeat('☆', 5 - $review['rating']); ?></p>
          <p><strong>Service:</strong> <?php echo htmlspecialchars(str_replace('-', ' ', $review['service'])); ?></p>
          <?php if (!empty($review['project_link'])): ?>
            <p><a href="<?php echo htmlspecialchars($review['project_link']); ?>" target="_blank">View Project</a></p>
          <?php endif; ?>
          <p><strong>Delivery:</strong> <?php echo htmlspecialchars(str_replace('-', ' ', $review['delivery'])); ?></p>
          <p><?php echo htmlspecialchars($review['message']); ?></p>
        </div>
      <?php endforeach; ?>
    </div>
  </div>

  <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/js/bootstrap.bundle.min.js" integrity="sha384-YvpcrYf0tY3lHB60NNkmXc5s9fDVZLESaAA55NDzOxhy9GkcIdslK1eN7N6jIeHz" crossorigin="anonymous"></script>
  <script src="../scripts/reviewscript.js"></script>
</body>
</html>