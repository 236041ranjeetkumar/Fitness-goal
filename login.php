<?php
session_start();

// Database connection
$host = "localhost";
$user = "root";
$pass = "";
$db = "sign up page";

$conn = new mysqli($host, $user, $pass, $db);
if ($conn->connect_error) {
  die("Connection failed: " . $conn->connect_error);
}

$message = "";

// Login logic
if ($_SERVER["REQUEST_METHOD"] === "POST") {

  $email = strtolower(trim($_POST['email']));
  $password = $_POST['password'];

  $sql = "SELECT * FROM register_user WHERE email='$email'";
  $result = $conn->query($sql);

  if ($result->num_rows > 0) {
    $user = $result->fetch_assoc();

    if (password_verify($password, $user['password'])) {

      $_SESSION['user_name'] = $user['Name'];
      $_SESSION['user_email'] = $user['email'];

      header("Location: dashboard.php");
      exit();

    } else {
      $message = "Wrong Password!";
    }
  } else {
    $message = "User not found!";
  }
}
?>

<!DOCTYPE html>
<html lang="en">
<head>
  <meta charset="UTF-8" />
  <meta name="viewport" content="width=device-width, initial-scale=1" />
  <title>Login - Workout.lol</title>

  <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet" />
  <link href="./css/site-theme.css" rel="stylesheet" />

  <style>
    body {
      background: url('./img/login2.jpg') no-repeat center center fixed;
      background-size: cover;
      font-family: 'Segoe UI', Tahoma, Geneva, Verdana, sans-serif;
      min-height: 100vh;
      margin: 0;
      display: flex;
      align-items: center;
      justify-content: center;
    }

    .overlay {
      position: absolute;
      top: 0;
      left: 0;
      height: 100vh;
      width: 100%;
      background-color: rgba(0, 0, 0, 0.5);
      z-index: 0;
    }

    .login-container {
      position: relative;
      z-index: 1;
      background-color: #ffffff;
      padding: 40px;
      border-radius: 20px;
      box-shadow: 0 10px 30px rgba(0, 0, 0, 0.3);
      width: 100%;
      max-width: 420px;
      animation: fadeIn 0.6s ease-in-out;
    }

    .login-container h2 {
      text-align: center;
      color: #0072ff;
      margin-bottom: 30px;
    }

    .form-control:focus {
      border-color: #0072ff;
      box-shadow: 0 0 0 0.2rem rgba(0, 114, 255, 0.25);
    }

    .btn-primary {
      background-color: #0072ff;
      border: none;
    }

    .btn-primary:hover {
      background-color: #005edc;
    }

    .text-muted a {
      color: #0072ff;
      text-decoration: none;
    }

    footer {
      position: absolute;
      bottom: 20px;
      text-align: center;
      width: 100%;
      color: white;
      z-index: 2;
    }

    @keyframes fadeIn {
      from {
        transform: translateY(20px);
        opacity: 0;
      }
      to {
        transform: translateY(0);
        opacity: 1;
      }
    }
  </style>
</head>

<body class="auth-page">

<div class="overlay"></div>

<div class="login-container">
  <h2>Login to FITNESS GOAL</h2>

  <!-- Error Message -->
  <?php if($message != ""): ?>
    <div class="alert alert-danger text-center"><?php echo $message; ?></div>
  <?php endif; ?>

  <form method="POST">
    <div class="mb-3">
      <label class="form-label">Email address</label>
      <input type="email" class="form-control" name="email" required />
    </div>

    <div class="mb-3">
      <label class="form-label">Password</label>
      <input type="password" class="form-control" name="password" required />
    </div>

    <div class="mb-3 text-end">
      <a href="forgot_password.php" class="text-muted">Forgot password?</a>
    </div>

    <button type="submit" class="btn btn-primary w-100">Login</button>
  </form>

  <p class="mt-4 text-center text-muted">
    Don't have an account? <a href="signup.php">Sign up</a>
  </p>
</div>

<?php include "footer.php"; ?>

<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/js/bootstrap.bundle.min.js"></script>

</body>
</html>