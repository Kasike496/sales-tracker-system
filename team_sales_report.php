<?php
require 'db.php';
session_start();

if (!isset($_SESSION['username']) || $_SESSION['role'] !== 'manager') {
  header("Location: ../index.html");
  exit;
}

// Get all salespeople
$salespeople = $conn->query("SELECT DISTINCT username FROM users WHERE role = 'salesperson'");
?>

<!DOCTYPE html>
<html lang="en">
<head>
  <meta charset="UTF-8">
  <title>Team Sales Report Filter</title>
</head>
<body>
  <h2>Generate Team Sales Report</h2>

  <form action="generate_team_report.php" method="GET">
    <label for="from">From:</label>
    <input type="date" name="from" required>

    <label for="to">To:</label>
    <input type="date" name="to" required>

    <label for="salesperson">Salesperson:</label>
    <select name="salesperson">
      <option value="">-- All --</option>
      <?php while ($sp = $salespeople->fetch_assoc()): ?>
        <option value="<?= htmlspecialchars($sp['username']) ?>"><?= htmlspecialchars($sp['username']) ?></option>
      <?php endwhile; ?>
    </select>

    <button type="submit">Generate PDF</button>
  </form>
</body>
</html>
