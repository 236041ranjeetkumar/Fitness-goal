<!DOCTYPE html>
<html lang="en">
<head>
  <meta charset="UTF-8" />
  <meta name="viewport" content="width=device-width, initial-scale=1" />
  <title>Common Workout Mistakes - Workout.lol</title>
  <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet" />
  <link href="./css/site-theme.css" rel="stylesheet" />
  <style>
    body {
      font-family: 'Segoe UI', sans-serif;
      background-color: #f5f8fa;
    }

    .hero {
      background: url('./img/blog3.jpg') no-repeat center center/cover;
      height: 300px;
      display: flex;
      align-items: center;
      justify-content: center;
      color: white;
      text-shadow: 1px 1px 4px rgba(0, 0, 0, 0.6);
    }

    .hero h1 {
      font-size: 3rem;
      font-weight: bold;
    }

    .content {
      padding: 3rem 1rem;
    }

    .quote {
      font-style: italic;
      color: #555;
      border-left: 4px solid #f44336;
      padding-left: 1rem;
      margin: 2rem 0;
    }

    .section-title {
      font-weight: 600;
      color: #f44336;
      margin-top: 2rem;
    }

    .btn-back {
      margin-top: 2rem;
    }

    .card-shadow {
      box-shadow: 0 4px 16px rgba(0,0,0,0.1);
    }
  </style>
</head>
<body>


<!-- Hero Section -->
<div class="hero">
  <h1>Common Workout Mistakes</h1>
</div>

<!-- Content Section -->
<div class="container content bg-white rounded card-shadow">

  <h2 class="section-title">Avoid These Common Pitfalls</h2>
  <p>Even experienced gym-goers fall into these traps. These mistakes can slow down your progress or lead to injuries if you're not careful.</p>

  <div class="quote">
    "It’s not just about working hard — it’s about working smart."
  </div>

  <h2 class="section-title">Top Mistakes to Watch For</h2>
  <ul>
    <li><strong>Skipping Warm-Ups:</strong> Going straight into heavy lifting can increase the risk of injury.</li>
    <li><strong>Bad Form:</strong> Always prioritize proper technique over lifting heavier weights.</li>
    <li><strong>Overtraining:</strong> More isn't always better. Muscles grow during rest, not in the gym.</li>
    <li><strong>No Progress Tracking:</strong> Without tracking, it’s hard to know if you're improving. Use our <a href="./Progress_Tracker.php">Progress Tracker</a>.</li>
    <li><strong>Neglecting Nutrition:</strong> Your body needs fuel to build muscle and recover properly.</li>
  </ul>

  <h2 class="section-title">Fix It and Thrive</h2>
  <p>Everyone makes mistakes — what matters is learning from them. Focus on your form, fuel your body, and give yourself rest when needed.</p>

  <a href="Blog_Tips.php" class="btn btn-outline-danger btn-back">← Back to Blog</a>
</div>



<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/js/bootstrap.bundle.min.js"></script>
<?php include "footer.php"; ?>

</body>
</html>
