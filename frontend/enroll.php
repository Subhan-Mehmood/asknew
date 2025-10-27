<!DOCTYPE html>
<html lang="en">
<head>
  <meta charset="UTF-8" />
  <meta name="viewport" content="width=device-width, initial-scale=1" />
  <title>Enroll Now - ASK WebSolutions</title>
  <link rel="stylesheet" href="../styles/style.css">
  <link rel="icon" type="image/x-icon" href="../images/favicon.png">
  <link href="https://fonts.googleapis.com/css2?family=Poppins&display=swap" rel="stylesheet" />
  <link rel="stylesheet" href="../styles/form.css">
</head>
<body>
  <div class="form-container">
    <button id="theme-toggle">Light Mode</button>
    <h2>Enroll Now</h2>
    
    <?php if (!empty($successMsg)): ?>
      <div class="alert alert-success"><?= $successMsg ?></div>
    <?php elseif (!empty($errorMsg)): ?>
      <div class="alert alert-error"><?= $errorMsg ?></div>
    <?php endif; ?>
    <form method="POST" action="../backend/enrolls.php">
      <div class="form-row">
        <div class="input-group">
          <label for="full_name">Full Name</label>
          <input type="text" id="full_name" name="full_name" placeholder="Enter your name" required />
        </div>
        <div class="input-group">
          <label for="email">Email</label>
          <input type="email" id="email" name="email" placeholder="Enter your email" required />
        </div>
      </div>
      <div class="form-row">
        <div class="input-group">
          <label for="phone">Phone Number</label>
          <input type="text" id="phone" name="phone" placeholder="03xx-xxxxxxx" required />
        </div>
        <div class="input-group">
          <label for="course">Select Course</label>
          <select id="course" name="course" required>
            <option value="">-- Choose a course --</option>
            <option value="frontend">FrontEnd Web Development</option>
            <option value="fullstack">Full Stack Development</option>
            <option value="graphic">Graphic Design</option>
            <option value="marketing">Digital Marketing</option>
            <option value="basic">Basic Computer Course</option>
            <option value="dotnet">.NET Development</option>
            <option value="python">Python Development Course</option>
            <option value="php">PHP Development</option>
            <option value="database">Database Management</option>
            <option value="wordpress">WordPress Development</option>
            <option value="ecommerce">E-Commerce Training</option>
          </select>
        </div>
      </div>
      <div class="form-row">
        <div class="input-group">
          <label for="start_date">Preferred Start Date</label>
          <input type="date" id="start_date" name="start_date" required />
        </div>
        <div class="input-group">
          <label for="referral">Referred By</label>
          <input type="text" id="referral" name="referral" placeholder="Optional" />
        </div>
      </div>
      <div class="input-group" style="width: 100%;">
        <label for="message">Message</label>
        <textarea id="message" name="message" placeholder="Anything you want to share..."></textarea>
      </div>
      <button type="submit" class="submit-btn">Enroll Now</button>
    </form>
  </div>
  <script src="../scripts/toggle.js"></script>
</body>
</html>
