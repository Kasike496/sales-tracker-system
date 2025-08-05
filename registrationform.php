<?php
include 'php/db.php';

// Check if admin exists
$adminExists = false;
$adminCheck = $conn->query("SELECT id FROM users WHERE role = 'admin' LIMIT 1");
if ($adminCheck->num_rows > 0) {
  $adminExists = true;
}

// Check if manager exists
$managerExists = false;
$managerCheck = $conn->query("SELECT id FROM users WHERE role = 'manager' LIMIT 1");
if ($managerCheck->num_rows > 0) {
  $managerExists = true;
}

$conn->close();
?>

<!DOCTYPE html>
<html lang="en">
<head>
  <meta charset="UTF-8">
  <title>Register - Sales Tracker</title>
  <link rel="stylesheet" href="css/style.css">
</head>
<body>
  <div class="auth-container">
    <h1>Create Account</h1>
    <form action="php/register.php" method="POST">
      <input type="text" name="username" placeholder="Username" required><br>
      <input type="email" name="email" placeholder="Email" required><br>
      <input type="password" name="password" placeholder="Password" required><br>

      <label for="role">Select Role:</label>
      <select name="role" required>
        <option value="salesperson">Salesperson</option>
        <?php if (!$managerExists): ?>
          <option value="manager">Manager</option>
        <?php endif; ?>
        <?php if (!$adminExists): ?>
          <option value="admin">Admin</option>
        <?php endif; ?>
      </select><br>

      <button type="submit">Register</button>
    </form>

    <p>Already have an account? <a href="login.html">Login here</a></p>
  </div>
</body>
</html>

