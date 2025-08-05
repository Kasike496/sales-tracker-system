<?php
session_start();
include 'db.php';
if (!isset($_SESSION['username']) || !in_array($_SESSION['role'], ['admin', 'manager'])) {
  header("Location: ../index.php");
  exit;
}

// Get Filters
$today = $_GET['daily'] ?? date('Y-m-d');
$week = $_GET['weekly'] ?? date('Y-\WW');
$month = $_GET['monthly'] ?? date('Y-m');

// Prepare Dates
$weekStart = date('Y-m-d', strtotime($week));
$weekEnd = date('Y-m-d', strtotime("$weekStart +6 days"));

// DAILY QUERY
$dailyStmt = $conn->prepare("SELECT * FROM invoices WHERE date = ?");
$dailyStmt->bind_param("s", $today);
$dailyStmt->execute();
$dailySales = $dailyStmt->get_result();
$dailyTotal = 0;

// WEEKLY QUERY
$weeklyStmt = $conn->prepare("SELECT * FROM invoices WHERE date BETWEEN ? AND ?");
$weeklyStmt->bind_param("ss", $weekStart, $weekEnd);
$weeklyStmt->execute();
$weeklySales = $weeklyStmt->get_result();
$weeklyTotal = 0;

// MONTHLY QUERY
$monthlyStmt = $conn->prepare("SELECT * FROM invoices WHERE DATE_FORMAT(date, '%Y-%m') = ?");
$monthlyStmt->bind_param("s", $month);
$monthlyStmt->execute();
$monthlySales = $monthlyStmt->get_result();
$monthlyTotal = 0;
?>
<!DOCTYPE html>
<html>
<head>
  <title>Sales Summary Report</title>
  <style>
    body { font-family: Arial, sans-serif; margin: 20px; }
    table { width: 100%; border-collapse: collapse; margin-top: 10px; }
    th, td { border: 1px solid #ccc; padding: 8px; }
    h2 { background: #f0f0f0; padding: 10px; }
    .filter { margin-bottom: 15px; }
  </style>
</head>
<body>

<h1>📊 Sales Summary Report</h1>

<!-- ✅ DAILY -->
<h2>🗓️ Daily Sales (<?= $today ?>)</h2>
<form class="filter" method="get">
  <label>Select Date: </label>
  <input type="date" name="daily" value="<?= $today ?>">
  <button type="submit">View</button>
  <a href="generate_daily_pdf.php?date=<?= $today ?>" target="_blank">📄 Export PDF</a>
</form>
<table>
  <tr><th>Invoice</th><th>Customer</th><th>Payment</th><th>Total</th><th>Date</th></tr>
  <?php while ($row = $dailySales->fetch_assoc()): $dailyTotal += $row['total_amount']; ?>
    <tr>
      <td>#<?= $row['id'] ?></td>
      <td><?= $row['customer_name'] ?></td>
      <td><?= $row['payment_method'] ?></td>
      <td>Ksh <?= number_format($row['total_amount'], 2) ?></td>
      <td><?= $row['date'] ?></td>
    </tr>
  <?php endwhile; ?>
</table>
<h4>Total Daily Sales: Ksh <?= number_format($dailyTotal, 2) ?></h4>

<!-- ✅ WEEKLY -->
<h2>📅 Weekly Sales (<?= $weekStart ?> to <?= $weekEnd ?>)</h2>
<form class="filter" method="get">
  <label>Select Week: </label>
  <input type="week" name="weekly" value="<?= $week ?>">
  <button type="submit">View</button>
  <a href="generate_weekly_pdf.php?start=<?= $weekStart ?>&end=<?= $weekEnd ?>" target="_blank">📄 Export PDF</a>
</form>
<table>
  <tr><th>Invoice</th><th>Customer</th><th>Payment</th><th>Total</th><th>Date</th></tr>
  <?php while ($row = $weeklySales->fetch_assoc()): $weeklyTotal += $row['total_amount']; ?>
    <tr>
      <td>#<?= $row['id'] ?></td>
      <td><?= $row['customer_name'] ?></td>
      <td><?= $row['payment_method'] ?></td>
      <td>Ksh <?= number_format($row['total_amount'], 2) ?></td>
      <td><?= $row['date'] ?></td>
    </tr>
  <?php endwhile; ?>
</table>
<h4>Total Weekly Sales: Ksh <?= number_format($weeklyTotal, 2) ?></h4>

<!-- ✅ MONTHLY -->
<h2>📆 Monthly Sales (<?= $month ?>)</h2>
<form class="filter" method="get">
  <label>Select Month: </label>
  <input type="month" name="monthly" value="<?= $month ?>">
  <button type="submit">View</button>
  <a href="generate_monthly_pdf.php?month=<?= $month ?>" target="_blank">📄 Export PDF</a>
</form>
<table>
  <tr><th>Invoice</th><th>Customer</th><th>Payment</th><th>Total</th><th>Date</th></tr>
  <?php while ($row = $monthlySales->fetch_assoc()): $monthlyTotal += $row['total_amount']; ?>
    <tr>
      <td>#<?= $row['id'] ?></td>
      <td><?= $row['customer_name'] ?></td>
      <td><?= $row['payment_method'] ?></td>
      <td>Ksh <?= number_format($row['total_amount'], 2) ?></td>
      <td><?= $row['date'] ?></td>
    </tr>
  <?php endwhile; ?>
</table>
<h4>Total Monthly Sales: Ksh <?= number_format($monthlyTotal, 2) ?></h4>

</body>
</html>
