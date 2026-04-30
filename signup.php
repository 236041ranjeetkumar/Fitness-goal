<?php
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

if ($_SERVER["REQUEST_METHOD"] === "POST") {

  $name = $conn->real_escape_string($_POST['name']);
  $email = strtolower(trim($_POST['email']));
  $password = $_POST['password'];
  $confirm_password = $_POST['confirm_password'];

  if ($password !== $confirm_password) {
    $message = "Passwords do not match!";
  } else {

    // Check if email exists
    $check = "SELECT * FROM register_user WHERE email='$email'";
    $result = $conn->query($check);

    if ($result->num_rows > 0) {
      $message = "Email already registered!";
    } else {

      // Hash password
      $hashed_password = password_hash($password, PASSWORD_DEFAULT);

      // Insert data
      $sql = "INSERT INTO register_user (Name, email, password, created_at)
              VALUES ('$name', '$email', '$hashed_password', NOW())";

      if ($conn->query($sql) === TRUE) {
        echo "<script>alert('Registration Successful!'); window.location.href='login.php';</script>";
        exit();
      } else {
        $message = "Error: " . $conn->error;
      }
    }
  }
}
?>

<!DOCTYPE html>
<html lang="en">
<head>
  <meta charset="UTF-8">
  <title>Signup - Workout.lol</title>
  <meta name="viewport" content="width=device-width, initial-scale=1">

  <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
  <link href="./css/site-theme.css" rel="stylesheet" />

  <style>
    body {
      background: url('./img/login.jpg') no-repeat center center fixed;
      background-size: cover;
      font-family: 'Segoe UI', sans-serif;
    }

    .signup-box {
      max-width: 420px;
      margin: 80px auto;
      background: rgba(255, 255, 255, 0.95);
      padding: 30px;
      border-radius: 16px;
      box-shadow: 0 8px 20px rgba(0,0,0,0.15);
    }

    .form-control {
      border-radius: 10px;
    }

    .btn-primary {
      border-radius: 10px;
    }
  </style>
</head>
<body class="auth-page">

<div class="signup-box">
  <h3 class="text-center text-primary mb-4">Create Your Account</h3>

  <!-- Error Message -->
  <?php if($message != ""): ?>
    <div class="alert alert-danger"><?php echo $message; ?></div>
  <?php endif; ?>

  <form method="POST">
    <div class="mb-3">
      <label class="form-label">Full Name</label>
      <input type="text" class="form-control" name="name" required>
    </div>

    <div class="mb-3">
      <label class="form-label">Email</label>
      <input type="email" class="form-control" name="email" required>
    </div>

    <div class="mb-3">
      <label class="form-label">Password</label>
      <input type="password" class="form-control" name="password" required>
    </div>

    <div class="mb-4">
      <label class="form-label">Confirm Password</label>
      <input type="password" class="form-control" name="confirm_password" required>
    </div>

    <button type="submit" class="btn btn-primary w-100">Sign Up</button>
  </form>

  <div class="text-center mt-3">
    Already have an account? <a href="login.php">Login</a>
  </div>
</div>

<?php include "footer.php"; ?>

</body>
</html>