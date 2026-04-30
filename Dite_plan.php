<!DOCTYPE html>
<html lang="en">
<head>
  <meta charset="UTF-8" />
  <meta name="viewport" content="width=device-width, initial-scale=1" />
  <title>Diet Plans - Workout.lol</title>
  <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet" />
  <link href="./css/site-theme.css" rel="stylesheet" />
  <style>
    body {
      font-family: "Segoe UI", sans-serif;
      background-color: #f3f7fa;
    }

    .diet-card img {
      height: 200px;
      object-fit: cover;
    }
  </style>
</head>
<body>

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

  <div class="container">
    <h2 class="section-title">Diet Plans</h2>
    <p class="text-center text-muted">Choose a plan that matches your goals, recovery needs, and lifestyle.</p>

    <div class="row row-cols-1 row-cols-md-2 row-cols-lg-3 g-4 mt-4">
      <div class="col">
        <a href="diet-veg.php" class="text-decoration-none">
          <div class="card diet-card h-100">
            <img src="./img/dite1.jpeg" class="card-img-top" alt="Veg Diet" />
            <div class="card-body">
              <h5 class="card-title">Veg Diet</h5>
              <p class="card-text">Balanced vegetarian meals with smart protein, fiber, and steady energy.</p>
            </div>
          </div>
        </a>
      </div>

      <div class="col">
        <a href="non-veg-diet.php" class="text-decoration-none">
          <div class="card diet-card h-100">
            <img src="./img/dite2.jpg" class="card-img-top" alt="Non-Veg Diet" />
            <div class="card-body">
              <h5 class="card-title">Non-Veg Diet</h5>
              <p class="card-text">Protein-rich meals with eggs, chicken, and fish for muscle gain or fat loss.</p>
            </div>
          </div>
        </a>
      </div>

      <div class="col">
        <a href="vegan-diet.php" class="text-decoration-none">
          <div class="card diet-card h-100">
            <img src="./img/Vegan Diet2.jpg" class="card-img-top" alt="Vegan Diet" />
            <div class="card-body">
              <h5 class="card-title">Vegan Diet</h5>
              <p class="card-text">Plant-based nutrition packed with fiber, vitamins, and cruelty-free protein sources.</p>
            </div>
          </div>
        </a>
      </div>

      <div class="col">
        <a href="muscle-gain-diet.php" class="text-decoration-none">
          <div class="card diet-card h-100">
            <img src="./img/Muscle Gain Diet.png" class="card-img-top" alt="Muscle Gain Diet" />
            <div class="card-body">
              <h5 class="card-title">Muscle Gain Diet</h5>
              <p class="card-text">High-calorie meals with carbs, protein, and healthy fats to support hypertrophy.</p>
            </div>
          </div>
        </a>
      </div>

      <div class="col">
        <a href="fat-loss-diet.php" class="text-decoration-none">
          <div class="card diet-card h-100">
            <img src="./img/Fat Loss Diet.jpg" class="card-img-top" alt="Fat Loss Diet" />
            <div class="card-body">
              <h5 class="card-title text-danger">Fat Loss Diet</h5>
              <p class="card-text">A calorie-deficit plan designed to burn fat while maintaining lean muscle.</p>
              <button class="btn btn-danger">Learn More</button>
            </div>
          </div>
        </a>
      </div>

      <div class="col">
        <div class="card diet-card h-100">
          <img src="./img/Custom Meal Planner.jpeg" class="card-img-top" alt="Custom Meal Planner" />
          <div class="card-body">
            <h5 class="card-title">Custom Meal Planner</h5>
            <p class="card-text">Build a plan around your goal, food preference, and day-to-day routine.</p>
            <a href="custom-meal.php" class="stretched-link"></a>
          </div>
        </div>
      </div>
    </div>
  </div>

  <?php include "footer.php"; ?>

  <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/js/bootstrap.bundle.min.js"></script>
</body>
</html>
