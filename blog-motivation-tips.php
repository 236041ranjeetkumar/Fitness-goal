<!DOCTYPE html>
<html lang="en">
<head>
  <meta charset="UTF-8" />
  <meta name="viewport" content="width=device-width, initial-scale=1" />
  <title>Motivation Tips - Workout.lol</title>
  <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet" />
  <link href="./css/site-theme.css" rel="stylesheet" />
  <style>
    body {
      font-family: 'Segoe UI', sans-serif;
      background-color: #f5f8fa;
    }

    .hero {
      background: url('./img/about3.jpg') no-repeat center center/cover;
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
      border-left: 4px solid #00bcd4;
      padding-left: 1rem;
      margin: 2rem 0;
    }

    .section-title {
      font-weight: 600;
      color: #00bcd4;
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
  <h1>Motivation Tips</h1>
</div>

<!-- Content Section -->
<div class="container content bg-white rounded card-shadow">

  <h2 class="section-title">Why Motivation Matters</h2>
  <p>Every fitness journey begins with motivation. But staying motivated—especially when results are slow—can be tough.</p>

  <div class="quote">
    "Discipline is doing what needs to be done, even when you don’t feel like it."
  </div>

  <h2 class="section-title">Tips to Stay Motivated</h2>
  <ul>
    <li><strong>Set Realistic Goals:</strong> Focus on small wins. A 10-minute workout is better than none.</li>
    <li><strong>Track Progress:</strong> Use our <a href="./Progress_Tracker.php">Progress Tracker</a> to see your improvement.</li>
    <li><strong>Workout with Friends:</strong> Accountability boosts consistency.</li>
    <li><strong>Celebrate Milestones:</strong> Treat yourself (non-food rewards!) when you hit goals.</li>
  </ul>

  <h2 class="section-title">Keep Going!</h2>
  <p>Motivation comes and goes — but if you build habits, you won't need to rely on motivation alone. Keep pushing, and the results will follow!</p>

  <a href="Blog_Tips.php" class="btn btn-outline-primary btn-back">← Back to Blog</a>
</div>

<?php include 'footer.php'; ?>

<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/js/bootstrap.bundle.min.js"></script>
</body>
</html>
