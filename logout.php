<?php
session_start();
session_unset();
session_destroy();
?>

<!DOCTYPE html>
<html lang="en">
<head>
  <meta charset="UTF-8">
  <title>Logged Out - Sales Tracker</title>
  <meta http-equiv="refresh" content="2;url=../index.php">
  <style>
    body {
      font-family: Arial, sans-serif;
      text-align: center;
      margin-top: 100px;
      background-color: #f4f4f4;
    }
    .box {
      background: white;
      display: inline-block;
      padding: 40px;
      border-radius: 10px;
      box-shadow: 0 0 15px rgba(0,0,0,0.2);
    }
  </style>
</head>
<body>
  <div class="box">
    <h2>✅ You have been logged out.</h2>
    <p>Redirecting to homepage in 2 seconds...</p>
    <p>If not redirected, <a href="../index.php">click here</a>.</p>
  </div>
</body>
</html>
