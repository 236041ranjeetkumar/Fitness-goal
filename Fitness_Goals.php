<!DOCTYPE html>
<html lang="en">
<head>
  <meta charset="UTF-8" />
  <meta name="viewport" content="width=device-width, initial-scale=1" />
  <title>Workout.lol - Fitness Goals</title>
  <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet" />
  <link href="./css/site-theme.css" rel="stylesheet" />
  <style>
    body {
      background-color: #f8f9fa;
      font-family: 'Segoe UI', sans-serif;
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

    .goal-card {
      position: relative;
      color: white;
      border: none;
      border-radius: 20px;
      overflow: hidden;
      height: 280px;
      background-size: cover;
      background-position: center;
      transition: transform 0.3s ease, box-shadow 0.3s ease;
    }

    .goal-card:hover {
      transform: scale(1.03);
      box-shadow: 0 10px 30px rgba(0, 0, 0, 0.25);
    }

    .goal-overlay {
      position: absolute;
      bottom: 0;
      width: 100%;
      background: linear-gradient(to top, rgba(0,0,0,0.7), rgba(0,0,0,0));
      padding: 20px;
    }

    .goal-title {
      font-size: 1.25rem;
      font-weight: 600;
    }

    .goal-text {
      font-size: 0.95rem;
    }

    .section-title {
      text-align: center;
      font-weight: 700;
      margin-top: 40px;
      margin-bottom: 30px;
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
          <li class="nav-item"><a class="nav-link" href="./BMI.php">BMI</a></li>
          <li class="nav-item"><a class="nav-link" href="./Dite_plan.php">Diet-Plans</a></li>
          <li class="nav-item"><a class="nav-link" href="./Blog_Tips.php">Blog</a></li>
          <li class="nav-item"><a class="nav-link" href="./contact.php">Contact</a></li>
          <li class="nav-item"><a class="nav-link" href="./about.php">About</a></li>
          <li class="nav-item"><a class="nav-link" href="./course.php">Course</a></li>
          <li class="nav-item"><a class="nav-link" href="./Progress_Tracker.php">Progress-Tracker</a></li>
          <li class="nav-item"><a class="nav-link" href="./Workout_Plans.php">Workout-Plans</a></li>
        </ul>
      </div>
    </div>
  </nav>

  <!-- Section -->
  <div class="container">
    <h2 class="section-title">🏁 Fitness Goals</h2>
    <div class="row g-4">

      <!-- Weight Loss -->
      <div class="col-md-6 col-lg-4">
        <div class="goal-card" style="background-image: url('./img/Weight\ Loss.jpg');">
          <div class="goal-overlay">
            <div class="goal-title">⚖️ Weight Loss</div>
            <div class="goal-text">Burn fat and boost metabolism with expert-designed cardio plans.</div>
          </div>
        </div>
      </div>

      <!-- Muscle Gain -->
      <div class="col-md-6 col-lg-4">
        <div class="goal-card" style="background-image: url('./img/Muscle\ Gain.jpg');">
          <div class="goal-overlay">
            <div class="goal-title">💪 Muscle Gain</div>
            <div class="goal-text">Build size and strength with structured strength training programs.</div>
          </div>
        </div>
      </div>

      <!-- Body Toning -->
      <div class="col-md-6 col-lg-4">
        <div class="goal-card" style="background-image: url('./img/Body\ Toning.webp');">
          <div class="goal-overlay">
            <div class="goal-title">🧘‍♀️ Body Toning</div>
            <div class="goal-text">Shape your muscles and tighten your core with toning workouts.</div>
          </div>
        </div>
      </div>

      <!-- Belly Fat Reduction -->
      <div class="col-md-6 col-lg-6">
        <div class="goal-card" style="background-image: url('./img/Belly\ Fat\ Reduction.jpg');">
          <div class="goal-overlay">
            <div class="goal-title">🔥 Belly Fat Reduction</div>
            <div class="goal-text">Target belly fat with high intensity interval training and abs workouts.</div>
          </div>
        </div>
      </div>

      <!-- Strength Building -->
      <div class="col-md-6 col-lg-6">
        <div class="goal-card" style="background-image: url('./img/Strength\ Building.webp');">
          <div class="goal-overlay">
            <div class="goal-title">🏋️ Strength Building</div>
            <div class="goal-text">Increase power, improve form, and lift heavy with smart routines.</div>
          </div>
        </div>
      </div>

    </div>
  </div>

  <!-- Bootstrap JS -->
  <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/js/bootstrap.bundle.min.js"></script>
<?php include "footer.php"; ?>

</body>
</html>
