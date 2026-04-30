<!DOCTYPE html>
<html lang="en">
<head>
  <meta charset="UTF-8" />
  <title>Custom Meal Planner</title>
  <meta name="viewport" content="width=device-width, initial-scale=1" />
  <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet" />
  <link href="./css/site-theme.css" rel="stylesheet" />
  <style>
    body {
      background: #f0f8ff;
      font-family: 'Segoe UI', sans-serif;
    }

    .planner-container {
      max-width: 700px;
      margin: auto;
      margin-top: 60px;
      background: white;
      padding: 40px;
      border-radius: 20px;
      box-shadow: 0 8px 24px rgba(0, 0, 0, 0.08);
    }

    h2 {
      font-weight: 700;
      color: #00796b;
    }

    label {
      font-weight: 500;
    }

    .btn-success {
      background-color: #26a69a;
      border: none;
    }

    .btn-success:hover {
      background-color: #2bbbad;
    }

    #result {
      background-color: #e0f7fa;
      padding: 20px;
      border-radius: 12px;
      margin-top: 30px;
    }

    .back-button {
      background-color: #f0f0f0;
      border: none;
      padding: 10px 20px;
      font-size: 16px;
      color: #00796b;
      text-decoration: none;
      border-radius: 5px;
      transition: background-color 0.3s ease;
    }

    .back-button:hover {
      background-color: #b2dfdb;
    }
  </style>
</head>
<body>

  <div class="container">
    <div class="planner-container">
      <h2 class="text-center mb-4">🧠 Custom Meal Planner</h2>
      <form id="mealForm">
        <div class="mb-3">
          <label for="weight">Weight (kg):</label>
          <input type="number" class="form-control" id="weight" placeholder="Enter your weight..." required />
        </div>
        <div class="mb-3">
          <label for="goal">Goal:</label>
          <select class="form-control" id="goal">
            <option value="gain">💪 Muscle Gain</option>
            <option value="loss">🔥 Fat Loss</option>
          </select>
        </div>
        <div class="mb-3">
          <label for="type">Diet Type:</label>
          <select class="form-control" id="type">
            <option value="veg">🥦 Veg</option>
            <option value="nonveg">🍗 Non-Veg</option>
            <option value="vegan">🌱 Vegan</option>
          </select>
        </div>
        <div class="d-grid">
          <button type="submit" class="btn btn-success">Get My Plan</button>
        </div>
      </form>

      <div id="result" class="mt-4" style="display:none;"></div>

      <!-- Back to Diet Plans Button -->
      <div class="text-center mt-4">
        <a href="Dite_plan.php" class="back-button">⬅️ Back to Diet Plans</a>
      </div>
    </div>
  </div>

  <script>
    document.getElementById('mealForm').addEventListener('submit', function(e) {
      e.preventDefault();
      const weight = document.getElementById('weight').value;
      const goal = document.getElementById('goal').value;
      const type = document.getElementById('type').value;

      let plan = `<h5 class="mb-3">🍽️ Your Custom Diet Plan</h5><ul class="mb-0">`;
      if (goal === "gain") {
        plan += `<li>✅ Eat calorie surplus meals</li>`;
        plan += `<li>✅ Add protein-rich items: milk, dal, eggs, chana</li>`;
        plan += `<li>✅ Post-workout shake with banana + peanut butter</li>`;
      } else {
        plan += `<li>✅ Eat in calorie deficit</li>`;
        plan += `<li>✅ More fiber, less sugar, high protein</li>`;
        plan += `<li>✅ Avoid fried foods, junk, and late-night snacks</li>`;
      }

      if (type === "veg") {
        plan += `<li>🥦 Veg Protein: paneer, soya, moong dal, sprouts, nuts</li>`;
      } else if (type === "nonveg") {
        plan += `<li>🍗 Non-Veg Protein: eggs, chicken breast, fish (grilled)</li>`;
      } else {
        plan += `<li>🌱 Vegan Protein: tofu, lentils, quinoa, flax seeds</li>`;
      }

      plan += `</ul>`;

      const resultBox = document.getElementById('result');
      resultBox.innerHTML = plan;
      resultBox.style.display = "block";
    });
  </script>
   <?php
  include "footer.php"
  ?>


</body>
</html>
