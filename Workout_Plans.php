<!DOCTYPE html>
<html lang="en">
<head>
  <meta charset="UTF-8" />
  <meta name="viewport" content="width=device-width, initial-scale=1" />
  <title>Workout.lol - Workout Plans</title>
  <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet" />
  <link href="./css/site-theme.css" rel="stylesheet" />
  <style>
    body {
      font-family: 'Segoe UI', sans-serif;
      background-color: #f0f4f7;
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

    .plan-card {
      height: 270px;
      border-radius: 16px;
      overflow: hidden;
      border: none;
      color: white;
      background-size: cover;
      background-position: center;
      position: relative;
      transition: 0.3s ease;
    }

    .plan-card:hover {
      transform: scale(1.03);
      box-shadow: 0 10px 25px rgba(0, 0, 0, 0.2);
    }

    .overlay {
      position: absolute;
      bottom: 0;
      width: 100%;
      padding: 20px;
      background: linear-gradient(to top, rgba(0, 0, 0, 0.8), transparent);
    }

    .overlay h5 {
      font-weight: 700;
    }

    .section-title {
      text-align: center;
      font-weight: 700;
      margin: 40px 0 30px;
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
          <li class="nav-item"><a class="nav-link" href="./contact.php">Contact</a></li>
          <li class="nav-item"><a class="nav-link" href="./about.php">About</a></li>
          <li class="nav-item"><a class="nav-link" href="./course.php">Course</a></li>
          <li class="nav-item"><a class="nav-link" href="./Progress_Tracker.php">Progress-Tracker</a></li>
        </ul>
      </div>
    </div>
  </nav>

  <!-- Title -->
  <div class="container">
    <h2 class="section-title">🏋️‍♂️ Workout Plans</h2>
    <div class="row g-4">

      <!-- Beginner/Intermediate/Advanced -->
      <div class="col-md-6 col-lg-4">
        <div class="plan-card" style="background-image: url('./img/BeginnerIntermediatAdvanced.jpg');">
          <div class="overlay">
            <h5>🔰 Beginner / Intermediate / Advanced</h5>
            <p>Choose a level that fits your experience and grow progressively.</p>
          </div>
        </div>
      </div>

      <!-- Home Workouts -->
      <div class="col-md-6 col-lg-4">
        <div class="plan-card" style="background-image: url('./img/Home\ Workouts.jpg');">
          <div class="overlay">
            <h5>🏠 Home Workouts</h5>
            <p>No equipment? No problem. Effective routines for your living room.</p>
          </div>
        </div>
      </div>

      <!-- Gym Workouts -->
      <div class="col-md-6 col-lg-4">
        <div class="plan-card" style="background-image: url('./img/Gym\ Workouts.webp');">
          <div class="overlay">
            <h5>🏋️ Gym Workouts</h5>
            <p>Maximize your gains with machines, weights, and targeted plans.</p>
          </div>
        </div>
      </div>

      <!-- Weekly Split -->
      <div class="col-md-6 col-lg-6 mx-auto">
        <div class="plan-card" style="background-image: url('./img/Weekly\ Split.jpg');">
          <div class="overlay">
            <h5>📅 Weekly Split</h5>
            <p>Structured weekly plans for full-body development & rest balance.</p>
          </div>
        </div>
      </div>

    </div>
  </div>

  <!-- Bootstrap JS -->
  <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/js/bootstrap.bundle.min.js"></script>
  <?php
  include "footer.php"
  ?>

</body>
</html>
