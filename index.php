<?php
session_start();
$username = $_SESSION['username'] ?? null;
$role = $_SESSION['role'] ?? null;

$dashboardLink = 'login.html';
$buttonLabel = 'Login to Dashboard';

if ($username && $role) {
  if ($role === 'admin') {
    $dashboardLink = 'php/admin_dashboard.php';
  } elseif ($role === 'salesperson') {
    $dashboardLink = 'php/sales_dashboard.php';
  } elseif ($role === 'manager') {
    $dashboardLink = 'php/manager_dashboard.php';
  }
  $buttonLabel = 'Go to Dashboard';
}
?>

<!DOCTYPE html>
<html lang="en">
<head>
  <meta charset="UTF-8">
  <title>Sales Tracker</title>
  <link rel="stylesheet" href="style.css">
</head>
<body>
  <header class="header" style="display: flex; justify-content: space-between; align-items: center; padding: 10px;">
    <?php include 'partials/logo.php'; ?>
    <nav>
      <?php if ($username): ?>
        <span>Welcome, <strong><?php echo ucfirst($username); ?></strong> (<?php echo ucfirst($role); ?>)</span>
        <a href="php/logout.php">Logout</a>
      <?php else: ?>
        <a href="login.html">Login</a>
        <a href="registrationform.php">Register</a>
      <?php endif; ?>
    </nav>
  </header>

  <main class="main">
    <h1>Track Your Sales Efficiently</h1>
    <p>Manage your sales, inventory, customers, and get real-time analytics all in one platform.</p>

    <a href="<?php echo $dashboardLink; ?>" class="btn"><?php echo $buttonLabel; ?></a>

    <section class="features">
      <div class="card">
        <h3>Sales Management</h3>
        <p>Monitor and record daily sales transactions with ease.</p>
      </div>
      <div class="card">
        <h3>Inventory Tracking</h3>
        <p>Track your products and get alerts for low stock levels.</p>
      </div>
      <div class="card">
        <h3>Reports & Analytics</h3>
        <p>Visualize your performance with charts and smart insights.</p>
      </div>
    </section>
  </main>

  <footer>
    &copy; 2025 Sales Tracker System. All rights reserved.
  </footer>
</body>
</html>
