<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8" />
    <meta name="viewport" content="width=device-width, initial-scale=1" />
    <title>About Us - Workout.lol</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet" />
  <link href="./css/site-theme.css" rel="stylesheet" />

    <style>
    body {
        font-family: 'Segoe UI', sans-serif;
        background-color: #f9fbfd;
    }

    /* Fancy Navbar (same as homepage) */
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

    .section-title {
        text-align: center;
        font-weight: bold;
        margin: 50px 0 30px;
    }

    .card-img-top {
        height: 250px;
        object-fit: cover;
    }

    .mission-box {
        background: #e3f2fd;
        padding: 40px;
        border-radius: 12px;
    }

    .transformation-img {
        border-radius: 12px;
        object-fit: cover;
        width: 100%;
        height: 200px;
    }

    .trainer-card {
        border: none;
        border-radius: 16px;
        box-shadow: 0 5px 20px rgba(0, 0, 0, 0.1);
        overflow: hidden;
    }

    .trainer-img {
        height: 300px;
        object-fit: cover;
        width: 100%;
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
                    <li class="nav-item"><a class="nav-link" href="./course.php">Course</a></li>
                    <li class="nav-item"><a class="nav-link" href="./Progress_Tracker.php">Progress-Tracker</a></li>
                    <li class="nav-item"><a class="nav-link" href="./Workout_Plans.php">Workout-Plans</a></li>
                </ul>
            </div>
        </div>
    </nav>

    <!-- Mission & Vision -->
    <div class="container">
        <h2 class="section-title">🚀 Our Mission & Vision</h2>
        <div class="mission-box">
            <h4>Our Mission</h4>
            <p>To make fitness accessible and enjoyable for everyone — no matter your equipment, time, or experience
                level.</p>
            <h4 class="mt-4">Our Vision</h4>
            <p>To create a global platform that motivates and guides individuals toward a healthier, stronger, and
                happier life through smart workouts and community support.</p>
        </div>
    </div>

    <!-- Trainer Info -->
    <div class="container mt-5">
        <h2 class="section-title">💪 Meet the Trainer</h2>
        <div class="row justify-content-center">
            <div class="col-md-6 col-lg-4">
                <div class="card trainer-card">
                    <img src="./img/OIP123.webp" class="trainer-img" alt="Trainer" />
                    <div class="card-body">
                        <h5 class="card-title">Trainer Thorne</h5>
                        <p class="card-text">Certified personal trainer with 7+ years of experience transforming lives
                            through customized workouts and diet planning.</p>
                    </div>
                </div>
            </div>
        </div>
    </div>

    <!-- Transformations -->
    <div class="container mt-5">
        <h2 class="section-title">🔥 Transformation Stories</h2>
        <div class="row g-4">
            <div class="col-md-4">
                <img src="./img/about4.jpg" class="transformation-img" alt="Transformation 1">
                <p class="mt-2 text-center">Rohit lost 12kg in 3 months with home workouts.</p>
            </div>
            <div class="col-md-4">
                <img src="./img/About2.jpg" class="transformation-img" alt="Transformation 2">
                <p class="mt-2 text-center">Meera built lean muscle with our intermediate gym plan.</p>
            </div>
            <div class="col-md-4">
                <img src="./img/About1.jpg" class="transformation-img" alt="Transformation 3">
                <p class="mt-2 text-center">Ankit toned his body and gained strength with our weekly split program.</p>
            </div>
        </div>
    </div>
    <?php
  include "footer.php"
  ?>


    <!-- Bootstrap JS -->
    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/js/bootstrap.bundle.min.js"></script>
</body>

</html>