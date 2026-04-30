<!DOCTYPE html>
<html lang="en">
<head>
  <meta charset="UTF-8" />
  <meta name="viewport" content="width=device-width, initial-scale=1" />
  <title>Workout.lol - Courses</title>
  <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet" />
  <link href="./css/site-theme.css" rel="stylesheet" />
  <style>
    body {
      font-family: 'Segoe UI', sans-serif;
      background-color: #f2f4f7;
    }

    .course-header {
      text-align: center;
      padding: 50px 0 30px;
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

    .course-card {
      border-radius: 16px;
      box-shadow: 0 8px 20px rgba(0, 0, 0, 0.05);
      overflow: hidden;
      transition: all 0.3s ease-in-out;
    }

    .course-card:hover {
      transform: translateY(-6px);
      box-shadow: 0 12px 30px rgba(0, 0, 0, 0.1);
    }

    .course-card img {
      height: 200px;
      object-fit: cover;
      width: 100%;
    }

    .course-body {
      padding: 20px;
    }

    .course-body h5 {
      font-weight: 600;
    }

    .btn-enroll {
      background: #0d6efd;
      color: #fff;
      border-radius: 8px;
    }

    .btn-enroll:hover {
      background-color: #0b5ed7;
    }

    .footer {
      text-align: center;
      font-size: 0.85rem;
      padding: 20px;
      color: #777;
      margin-top: 40px;
    }

    .navbar-brand {
      font-weight: bold;
    }

    .enrolled {
      border: 2px solid #198754;
      box-shadow: 0 0 16px rgba(25, 135, 84, 0.4);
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
          <li class="nav-item"><a class="nav-link" href="./Progress_Tracker.php">Progress-Tracker</a></li>
          <li class="nav-item"><a class="nav-link" href="./Workout_Plans.php">Workout-Plans</a></li>
        </ul>
      </div>
    </div>
  </nav>

  <!-- Header Section -->
  <div class="course-header">
    <h2>Our Fitness Courses</h2>
    <p class="text-muted">Choose a plan that fits your goal!</p>
  </div>

  <!-- Course Grid -->
  <div class="container pb-5">
    <div class="row g-4">

      <!-- Course 1 -->
      <div class="col-md-4">
        <div class="card course-card text-center">
          <img src="./img/Beginner Full Body.webp" alt="Course Image" />
          <div class="course-body">
            <h5>Beginner Full Body</h5>
            <p>Perfect for those starting their fitness journey. No equipment needed!</p>
            <button class="btn btn-enroll w-100">Enroll Now</button>
          </div>
        </div>
      </div>

      <!-- Course 2 -->
      <div class="col-md-4">
        <div class="card course-card text-center">
          <img src="./img/Strength Training.webp" alt="Course Image" />
          <div class="course-body">
            <h5>Strength Training</h5>
            <p>Build muscle and strength using barbells and dumbbells.</p>
            <button class="btn btn-enroll w-100">Join Now</button>
          </div>
        </div>
      </div>

      <!-- Course 3 -->
      <div class="col-md-4">
        <div class="card course-card text-center">
          <img src="./img/Yoga & Mobility.png" alt="Course Image" />
          <div class="course-body">
            <h5>Yoga & Mobility</h5>
            <p>Improve flexibility and reduce stress with guided sessions.</p>
            <button class="btn btn-enroll w-100">Start Course</button>
          </div>
        </div>
      </div>

    </div>
  </div>

<!-- Bootstrap JS -->
  <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/js/bootstrap.bundle.min.js"></script>

  <!-- Custom JavaScript -->
  <script>
    // Scroll to top on page load
    window.onload = () => window.scrollTo({ top: 0, behavior: 'smooth' });

    // Handle enroll button click
    document.querySelectorAll('.btn-enroll').forEach((btn) => {
      btn.addEventListener('click', function () {
        const card = this.closest('.course-card');
        card.classList.toggle('enrolled');

        if (card.classList.contains('enrolled')) {
          alert('✅ Enrolled successfully!');
        } else {
          alert('❌ Unenrolled from the course.');
        }
      });
    });
  </script>
   <?php
  include "footer.php"
  ?>

</body>
</html>
