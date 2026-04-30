<!DOCTYPE html>
<html lang="en">
<head>
  <meta charset="UTF-8" />
  <meta name="viewport" content="width=device-width, initial-scale=1" />
  <title>BMI Calculator - Workout.lol</title>
  <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet" />
  <link href="./css/site-theme.css" rel="stylesheet" />
  <style>
    body {
      font-family: 'Segoe UI', Tahoma, Geneva, Verdana, sans-serif;
      background-color: #f8f9fa;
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

    .bmi-box {
      max-width: 500px;
      margin: 60px auto;
      padding: 30px;
      border-radius: 16px;
      background: white;
      box-shadow: 0 5px 20px rgba(0,0,0,0.1);
    }

    .result {
      font-weight: bold;
      font-size: 1.2rem;
    }

    .category {
      margin-top: 10px;
      font-size: 1rem;
    }

    .navbar-brand {
      font-weight: bold;
    }

    .bmi-img {
      max-width: 120px;
      margin: 0 auto 20px;
      display: block;
    }

    .form-label img {
      width: 20px;
      margin-right: 5px;
    }

    footer {
      background-image: url('./img/BMI.jpg');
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

  <!-- BMI Calculator -->
  <div class="container">
    <div class="bmi-box text-center">
      <img src="./img/BMI1.png" class="bmi-img" alt="BMI Icon" />
      <h2 class="text-primary mb-4">BMI Calculator</h2>
      <div class="text-start mb-3">
        <label for="height" class="form-label">
          <img src="./img/BMI2.png" alt="Height Icon">Height (cm)
        </label>
        <input type="number" class="form-control" id="height" placeholder="e.g. 170">
      </div>
      <div class="text-start mb-3">
        <label for="weight" class="form-label">
          <img src="./img/BMI3.png" alt="Weight Icon">Weight (kg)
        </label>
        <input type="number" class="form-control" id="weight" placeholder="e.g. 65">
      </div>
      <button class="btn btn-primary w-100" onclick="calculateBMI()">Calculate BMI</button>
      <div class="mt-4">
        <div class="result" id="bmi-result"></div>
        <div class="category text-muted" id="bmi-category"></div>
      </div>
    </div>
  </div>

  <?php
  include "footer.php"
  ?>

  <!-- Bootstrap JS -->
  <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/js/bootstrap.bundle.min.js"></script>

  <!-- BMI Script -->
  <script>
    function calculateBMI() {
      const height = parseFloat(document.getElementById("height").value) / 100;
      const weight = parseFloat(document.getElementById("weight").value);
      const resultBox = document.getElementById("bmi-result");
      const categoryBox = document.getElementById("bmi-category");

      if (!height || !weight || height <= 0 || weight <= 0) {
        resultBox.textContent = "Please enter valid height and weight.";
        categoryBox.textContent = "";
        return;
      }

      const bmi = weight / (height * height);
      resultBox.textContent = `Your BMI is ${bmi.toFixed(1)}`;

      let category = "";
      if (bmi < 18.5) category = "Underweight";
      else if (bmi < 24.9) category = "Normal weight";
      else if (bmi < 29.9) category = "Overweight";
      else category = "Obese";

      categoryBox.textContent = `Category: ${category}`;
    }
  </script>
  
</body>
</html>
