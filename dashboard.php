<?php
session_start();

if (!isset($_SESSION['user_name'])) {
  header("Location: login.php");
  exit();
}
?>

<!DOCTYPE html>
<html lang="en">
<head>
  <meta charset="UTF-8" />
  <meta name="viewport" content="width=device-width, initial-scale=1" />
  <title>Dashboard</title>
  <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
  <link href="./css/site-theme.css" rel="stylesheet" />
</head>

<body class="dashboard-page">
  <div class="container">
    <div class="dashboard-card text-center">
      <p class="text-uppercase text-muted fw-bold mb-2">Member Dashboard</p>
      <h1>Welcome, <?php echo htmlspecialchars($_SESSION['user_name']); ?></h1>
      <p class="text-muted mb-4">Your account is ready. Keep training, keep showing up, and let your consistency compound.</p>
      <a href="logout.php" class="btn btn-danger px-4">Logout</a>
    </div>
  </div>

  <?php include "footer.php"; ?>
</body>
</html>
