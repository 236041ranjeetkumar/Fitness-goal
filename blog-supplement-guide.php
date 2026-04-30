<!DOCTYPE html>
<html lang="en">
<head>
  <meta charset="UTF-8" />
  <meta name="viewport" content="width=device-width, initial-scale=1" />
  <title>Supplement Guide - Workout.lol</title>
  <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet" />
  <link href="./css/site-theme.css" rel="stylesheet" />
  <style>
    body {
      font-family: 'Segoe UI', sans-serif;
      background-color: #f5f8fa;
    }

    .hero {
      background: url('./img/Blog2.jpg') no-repeat center center/cover;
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
  <h1>Supplement Guide</h1>
</div>

<!-- Content Section -->
<div class="container content bg-white rounded card-shadow">

  <h2 class="section-title">What Are Supplements?</h2>
  <p>Supplements are products used to add nutritional value to your diet. While whole foods should always be your first choice, supplements can help fill in the gaps — especially for athletes and fitness enthusiasts.</p>

  <div class="quote">
    "Supplements support your journey — they don’t replace hard work or real food."
  </div>

  <h2 class="section-title">Top Fitness Supplements</h2>
  <ul>
    <li><strong>Protein Powder:</strong> Great for post-workout recovery and building muscle mass. Go for whey or plant-based options.</li>
    <li><strong>BCAAs:</strong> Branched-chain amino acids help reduce muscle soreness and support recovery.</li>
    <li><strong>Creatine:</strong> One of the most researched supplements; improves performance during high-intensity training.</li>
    <li><strong>Multivitamins:</strong> Help cover any deficiencies from your diet.</li>
  </ul>

  <h2 class="section-title">Do You Really Need Them?</h2>
  <p>Not everyone needs supplements — if you're eating a balanced, whole-food diet, you may not need much. But for those training intensely, or with dietary restrictions, they can make a difference.</p>

  <a href="Blog_Tips.php" class="btn btn-outline-primary btn-back">← Back to Blog</a>
</div>


<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/js/bootstrap.bundle.min.js"></script>
<?php include "footer.php"; ?>

</body>
</html>
