<!DOCTYPE html>
<html lang="en">
<head>
  <meta charset="UTF-8" />
  <title>🌿 Veg Diet Plan</title>
  <meta name="viewport" content="width=device-width, initial-scale=1" />
  <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet" />
  <link href="./css/site-theme.css" rel="stylesheet" />
  <style>
    body {
      background: #f4fbf6;
      font-family: 'Segoe UI', sans-serif;
    }

    .diet-container {
      max-width: 800px;
      margin: auto;
      background: white;
      border-radius: 16px;
      box-shadow: 0 8px 24px rgba(0, 0, 0, 0.06);
      padding: 40px;
    }

    h2 {
      font-weight: bold;
      color: #2e7d32;
      margin-bottom: 30px;
    }

    .table th {
      background-color: #a5d6a7;
      color: #1b5e20;
    }

    .table td {
      background-color: #e8f5e9;
    }

    .btn-primary {
      background-color: #66bb6a;
      border: none;
    }

    .btn-primary:hover {
      background-color: #4caf50;
    }
  </style>
</head>
<body>

  <div class="container mt-5">
    <div class="diet-container">
      <h2 class="text-center">🌿 Veg Diet Plan</h2>
      <table class="table table-bordered">
        <thead>
          <tr>
            <th>Meal</th>
            <th>What to Eat</th>
          </tr>
        </thead>
        <tbody>
          <tr><td>Breakfast</td><td>Oats + Milk + Banana + Chana</td></tr>
          <tr><td>Mid-Morning</td><td>1 Fruit + Handful of dry fruits</td></tr>
          <tr><td>Lunch</td><td>2 Roti + Sabzi + Dal + Rice + Salad</td></tr>
          <tr><td>Evening Snack</td><td>Sattu drink + Roasted chana</td></tr>
          <tr><td>Dinner</td><td>Vegetable khichdi + Curd</td></tr>
          <tr><td>Post-Dinner</td><td>Warm milk + 2 Dates</td></tr>
        </tbody>
      </table>
      <div class="text-center mt-4">
        <a href="Dite_plan.php" class="btn btn-primary">⬅ Back to Diet Plans</a>
      </div>
    </div>
  </div>

<?php include "footer.php"; ?>

</body>
</html>
