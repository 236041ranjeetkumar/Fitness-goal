<!DOCTYPE html>
<html lang="en">
<head>
  <meta charset="UTF-8" />
  <meta name="viewport" content="width=device-width, initial-scale=1" />
  <title>Progress Tracker - Workout.lol</title>
  <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet" />
  <link href="./css/site-theme.css" rel="stylesheet" />
  <style>
    body {
      background-color: #f3f7fa;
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
    .section-title {
      text-align: center;
      margin-top: 40px;
      font-weight: bold;
    }
    .form-section {
      background: white;
      border-radius: 16px;
      padding: 30px;
      box-shadow: 0 4px 16px rgba(0, 0, 0, 0.05);
      margin-bottom: 40px;
    }
    .progress-img {
      width: 100%;
      height: 200px;
      object-fit: cover;
      border-radius: 12px;
    }
    .card h5 {
      color: #0d6efd;
    }
    .entry-img {
      width: 100px;
      height: 100px;
      object-fit: cover;
      border-radius: 8px;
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
          <li class="nav-item"><a class="nav-link" href="./Workout_Plans.php">Workout-Plans</a></li>
        </ul>
      </div>
    </div>
  </nav>

  <!-- Title -->
  <div class="container">
    <h2 class="section-title">📈 Progress Tracker</h2>
    <p class="text-center text-muted">Track your fitness journey with weekly and monthly stats.</p>

    <!-- Form Section -->
    <div class="form-section">
      <form id="progressForm">
        <div class="row g-3">
          <div class="col-md-4">
            <label for="weight" class="form-label">Current Weight (kg)</label>
            <input type="number" class="form-control" id="weight" required />
          </div>
          <div class="col-md-4">
            <label for="waist" class="form-label">Waist (cm)</label>
            <input type="number" class="form-control" id="waist" required />
          </div>
          <div class="col-md-4">
            <label for="biceps" class="form-label">Biceps (cm)</label>
            <input type="number" class="form-control" id="biceps" required />
          </div>
          <div class="col-md-6">
            <label for="photo" class="form-label">Upload Progress Photo</label>
            <input type="file" class="form-control" id="photo" accept="image/*" required />
          </div>
          <div class="col-md-6">
            <label for="date" class="form-label">Date</label>
            <input type="date" class="form-control" id="date" required />
          </div>
        </div>
        <button type="submit" class="btn btn-primary mt-4">Save Progress</button>
      </form>
    </div>

    <!-- Saved Entries -->
    <h4 class="mb-3">Your Logged Progress</h4>
    <div id="entriesContainer" class="row row-cols-1 row-cols-md-2 g-3 mb-5">
      <!-- Entries will appear here -->
    </div>
  </div>

  <!-- Bootstrap JS -->
  <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/js/bootstrap.bundle.min.js"></script>

  <!-- JavaScript for functionality -->
  <script>
    const form = document.getElementById("progressForm");
    const entriesContainer = document.getElementById("entriesContainer");

    const getEntries = () => JSON.parse(localStorage.getItem("progressEntries") || "[]");

    const saveEntries = (entries) => localStorage.setItem("progressEntries", JSON.stringify(entries));

    function renderEntries() {
      entriesContainer.innerHTML = "";
      const entries = getEntries();
      entries.forEach(entry => {
        const col = document.createElement("div");
        col.className = "col";
        col.innerHTML = `
          <div class="card shadow-sm">
            <div class="card-body">
              <h5 class="card-title">${entry.date}</h5>
              <p>Weight: <strong>${entry.weight} kg</strong></p>
              <p>Waist: <strong>${entry.waist} cm</strong></p>
              <p>Biceps: <strong>${entry.biceps} cm</strong></p>
              <img src="${entry.photo}" class="entry-img" alt="Progress Photo" />
            </div>
          </div>
        `;
        entriesContainer.appendChild(col);
      });
    }

    form.addEventListener("submit", function (e) {
      e.preventDefault();
      const weight = document.getElementById("weight").value;
      const waist = document.getElementById("waist").value;
      const biceps = document.getElementById("biceps").value;
      const date = document.getElementById("date").value;
      const photoFile = document.getElementById("photo").files[0];

      const reader = new FileReader();
      reader.onloadend = function () {
        const photoData = reader.result;
        const newEntry = { weight, waist, biceps, date, photo: photoData };
        const allEntries = getEntries();
        allEntries.push(newEntry);
        saveEntries(allEntries);
        renderEntries();
        form.reset();
      };
      if (photoFile) reader.readAsDataURL(photoFile);
    });

    // Initial render
    renderEntries();
  </script>
   <?php
  include "footer.php"
  ?>

</body>
</html>
