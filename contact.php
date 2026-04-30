<!DOCTYPE html>
<html lang="en">
<head>
  <meta charset="UTF-8" />
  <meta name="viewport" content="width=device-width, initial-scale=1" />
  <title>Contact Us - Workout.lol</title>
  <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet" />
  <link href="./css/site-theme.css" rel="stylesheet" />
  <link href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.5.0/css/all.min.css" rel="stylesheet" />
  <style>
    body {
      background-color: #f2f4f7;
      font-family: 'Segoe UI', sans-serif;
    }

    .contact-container {
      max-width: 1100px;
      margin: 80px auto;
      background: #fff;
      border-radius: 16px;
      overflow: hidden;
      box-shadow: 0 8px 30px rgba(0, 0, 0, 0.05);
    }

    .contact-left {
      background-image: url('./img/contact.jpg');
      background-size: cover;
      background-position: center;
      min-height: 100%;
    }
    .navbar {
      background: linear-gradient(90deg, #4facfe 0%, #00f2fe 100%);
      box-shadow: 0 2px 6px rgba(0, 0, 0, 0.1);
    }

    .navbar-brand {
      font-size: 1.8rem;
      font-weight: bold;
      color: #fff !important;
      transition: 0.3s ease;
    }

    .navbar-brand:hover {
      color: #e0f7fa !important;
    }

    .nav-link {
      color: #fff !important;
      font-weight: 500;
      position: relative;
      transition: 0.3s ease;
    }

    .nav-link::after {
      content: "";
      position: absolute;
      bottom: 0;
      left: 50%;
      transform: translateX(-50%);
      width: 0%;
      height: 2px;
      background-color: #fff;
      transition: 0.4s ease;
    }

    .nav-link:hover::after {
      width: 80%;
    }

    .nav-link:hover {
      color: #e0f7fa !important;
    }

    .contact-content {
      padding: 40px;
    }

    .contact-header h2 {
      font-weight: bold;
    }

    .contact-info i {
      font-size: 1.4rem;
      color: #0d6efd;
    }

    .info-box {
      display: flex;
      align-items: center;
      gap: 15px;
      padding: 10px 0;
    }

    .form-control {
      border-radius: 10px;
    }

    .btn-send {
      background: #0d6efd;
      color: white;
      border-radius: 8px;
    }

    .btn-send:hover {
      background: #0b5ed7;
    }

    .footer {
      text-align: center;
      font-size: 0.85rem;
      padding: 20px;
      color: #777;
    }

    /* Navbar styling for consistency */
    .navbar-brand {
      font-weight: bold;
    }
  </style>
</head>
<body>

  <!-- Navbar -->
  <nav class="navbar navbar-expand-lg sticky-top">
    <div class="container">
      <a class="navbar-brand" href="#">FITNESS GOAL</a>
      <button class="navbar-toggler bg-light" type="button" data-bs-toggle="collapse" data-bs-target="#navbarNav">
        <span class="navbar-toggler-icon"></span>
      </button>
      <div class="collapse navbar-collapse justify-content-end" id="navbarNav">
        <ul class="navbar-nav">
          <li class="nav-item"><a class="nav-link" href="./index.php">Home</a></li>
          <li class="nav-item"><a class="nav-link" href="./Fitness_Goals.php">Fitness-Goals</a></li>
          <li class="nav-item"><a class="nav-link" href="./BMI.php">BMI</a></li>
          <li class="nav-item"><a class="nav-link" href="./Dite_plan.php">Diet-Plans</a></li>
          <li class="nav-item"><a class="nav-link" href="./Blog_Tips.php">Blog</a></li>
          <li class="nav-item"><a class="nav-link" href="./about.php">About</a></li>
          <li class="nav-item"><a class="nav-link" href="./course.php">Course</a></li>
          <li class="nav-item"><a class="nav-link" href="./Progress_Tracker.php">Progress-Tracker</a></li>
          <li class="nav-item"><a class="nav-link" href="./Workout_Plans.php">Workout-Plans</a></li>
        </ul>
      </div>
    </div>
  </nav>

  <!-- Contact Form Section -->
  <div class="container contact-container d-flex flex-column flex-md-row">
    <!-- Left image -->
    <div class="col-md-6 contact-left d-none d-md-block"></div>

    <!-- Right form -->
    <div class="col-md-6 contact-content">
      <div class="contact-header mb-4">
        <h2>Get in Touch</h2>
        <p class="text-muted">We’d love to hear from you!</p>
      </div>

      <!-- Contact Info -->
      <div class="contact-info mb-4">
        <div class="info-box"><i class="fas fa-map-marker-alt"></i> <span>123 Gym Street, City</span></div>
        <div class="info-box"><i class="fas fa-phone-alt"></i> <span>+91 6387266267</span></div>
        <div class="info-box"><i class="fas fa-envelope"></i> <span>support@FITNESS GOAL</span></div>
      </div>

      <!-- Contact Form -->
      <form>
        <div class="mb-3">
          <label class="form-label">Your Name</label>
          <input type="text" class="form-control" placeholder="John Doe" required />
        </div>
        <div class="mb-3">
          <label class="form-label">Email Address</label>
          <input type="email" class="form-control" placeholder="you@email.com" required />
        </div>
        <div class="mb-3">
          <label class="form-label">Your Message</label>
          <textarea class="form-control" rows="4" placeholder="Write something..." required></textarea>
        </div>
        <button type="submit" class="btn btn-send w-100">Send Message</button>
      </form>
    </div>
  </div>

  <?php
  include "footer.php"
  ?>

  <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/js/bootstrap.bundle.min.js"></script>
</body>
</html>
