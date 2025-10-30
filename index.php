<?php
require "session.php"; // mulai session & cek login
?>
<!DOCTYPE html>
<html lang="en">
<head>
  <meta charset="utf-8">
  <meta name="viewport" content="width=device-width,initial-scale=1">
  <title>Home</title>
  <style>
    body {
      font-family: Arial, sans-serif;
      background-color: #f0f0f0;
      margin: 0;
      height: 100vh;
      display: flex;
      justify-content: center;
      align-items: center;
      flex-direction: column;
    }
  </style>
</head>
<body>
  <h1>Welcome <?php echo htmlspecialchars($_SESSION['email'] ?? ''); ?></h1>
  <a href="logout.php">Logout</a>
</body>
</html>
