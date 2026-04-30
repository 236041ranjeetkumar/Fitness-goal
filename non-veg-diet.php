<!DOCTYPE html>
<html lang="en">
<head>
  <meta charset="UTF-8">
  <title>Non-Veg Diet Plan</title>
  <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet" />
  <link href="./css/site-theme.css" rel="stylesheet" />
  <style>
    body {
      font-family: 'Segoe UI', sans-serif;
      background-color: #f3f7fa;
    }

    h2 {
      color: #0d6efd;
      margin-bottom: 30px;
      font-size: 2.5rem;
      font-weight: bold;
      text-align: center;
    }

    .table th, .table td {
      text-align: center;
    }

    .table {
      border-radius: 10px;
      overflow: hidden;
      box-shadow: 0 4px 12px rgba(0, 0, 0, 0.1);
    }

    .table th {
      background-color: #0d6efd;
      color: #fff;
    }

    .table td {
      background-color: #ffffff;
      font-weight: 500;
    }

    .btn-primary {
      background-color: #0d6efd;
      border: none;
      padding: 10px 20px;
      font-size: 1.2rem;
      text-transform: uppercase;
      letter-spacing: 1px;
      border-radius: 5px;
      box-shadow: 0 4px 10px rgba(0, 0, 0, 0.1);
    }

    .btn-primary:hover {
      background-color: #0056b3;
      box-shadow: 0 4px 15px rgba(0, 0, 0, 0.2);
    }

    .container {
      margin-top: 50px;
    }

    .meal-img {
      width: 100%;
      border-radius: 10px;
      margin-bottom: 20px;
    }

    .meal-info {
      text-align: center;
      font-size: 1.1rem;
      color: #333;
      margin-bottom: 30px;
    }

    .meal-plan {
      display: flex;
      justify-content: space-between;
      margin-bottom: 20px;
    }

    .meal-plan div {
      text-align: center;
      flex: 1;
      padding: 15px;
      background-color: #f9f9f9;
      border-radius: 8px;
      box-shadow: 0 4px 10px rgba(0, 0, 0, 0.05);
    }

    .meal-plan div h5 {
      font-size: 1.4rem;
      color: #0d6efd;
      margin-bottom: 10px;
    }

  </style>
</head>
<body>

  <div class="container">
    <h2>🍗 Non-Veg Diet Plan</h2>

    <div class="meal-info">
      <p>Here's a high-protein, balanced Non-Veg Diet Plan ideal for building muscle and fat loss.</p>
      <img src="./img/dite2.jpg" class="meal-img" alt="Non-Veg Diet">
    </div>

    <div class="meal-plan">
      <div>
        <h5>Breakfast</h5>
        <p>Scrambled eggs + Whole wheat bread + Banana + Chana</p>
      </div>
      <div>
        <h5>Mid-Morning</h5>
        <p>1 Fruit + Handful of almonds</p>
      </div>
      <div>
        <h5>Lunch</h5>
        <p>2 Roti + Chicken curry + Rice + Salad</p>
      </div>
    </div>

    <div class="meal-plan">
      <div>
        <h5>Evening Snack</h5>
        <p>Protein shake + Roasted chana</p>
      </div>
      <div>
        <h5>Dinner</h5>
        <p>Grilled chicken + Steamed veggies + Curd</p>
      </div>
      <div>
        <h5>Post-Dinner</h5>
        <p>Warm milk + 2 Dates</p>
      </div>
    </div>

    <a href="Dite_plan.php" class="btn btn-primary">⬅ Back to Diet Plans</a>
  </div>

  <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/js/bootstrap.bundle.min.js"></script>
<?php include "footer.php"; ?>

</body>
</html>
