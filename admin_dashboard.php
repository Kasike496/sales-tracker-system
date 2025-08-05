<?php
session_start();
if (!isset($_SESSION['username']) || $_SESSION['role'] !== 'admin') {
    header("Location: ../index.php");
    exit;
}
include 'db.php';
$username = $_SESSION['username'];
$alert = $conn->query("SELECT COUNT(*) AS count FROM low_stock_notifications WHERE resolved = 0")->fetch_assoc();
?>
<!DOCTYPE html>
<html lang="en">
<head>
  <meta charset="UTF-8" />
  <title>Admin Dashboard - Sales Tracker</title>
  <link rel="stylesheet" href="../css/dashboard.css" />
  <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/flatpickr/dist/flatpickr.min.css">
  <script src="https://cdn.jsdelivr.net/npm/chart.js"></script>
  <script src="https://cdn.jsdelivr.net/npm/chartjs-plugin-datalabels@2"></script>
  <script src="https://cdn.jsdelivr.net/npm/flatpickr"></script>
  <style>
    .chart-wrapper {
      width: 100%;
      max-width: 600px;
      margin: auto;
    }
  </style>
</head>
<body>
<header class="dashboard-header" style="background-color: #005eff; display: flex; align-items: center; justify-content: space-between; padding: 10px 20px;">
  <div style="display: flex; align-items: center;">
    <img src="../images/company_logo.jpeg" alt="Company Logo" style="height: 100px; width: auto; margin-right: 15px;">
    <span style="color: white; font-size: 20px; font-weight: bold;">
      Sales Tracking System
    </span>
  </div>

  <div style="display: flex; align-items: center;">
    <span style="color: white; font-size: 16px; margin-right: 20px;">
      Welcome, <?= ucfirst($username); ?> (Admin)
    </span>
    <nav>
      <a href="../index.php" style="color: white; margin-right: 15px; text-decoration: none; font-size:20px;">Home</a>
      <a href="logout.php" style="color: white; text-decoration: none; font-size: 20px;">Logout</a>
    </nav>
  </div>
</header>


<main class="dashboard-main">
  <?php if (isset($_SESSION['success'])): ?>
    <div class="success-msg"><?= $_SESSION['success']; unset($_SESSION['success']); ?></div>
  <?php endif; ?>

  <?php if ($alert['count'] > 0): ?>
    <div class="alert-msg">⚠️ Alert: <?= $alert['count'] ?> product(s) are low on stock!</div><br>
  <?php endif; ?>

  <!-- 📅 Filter by Date -->
  <section class="card">
    <h3>📅 Filter by Date</h3>
    <form id="filterForm" style="display:flex; flex-wrap:wrap; gap:10px;">
      <input type="text" id="start_date" placeholder="Start Date" required>
      <input type="text" id="end_date" placeholder="End Date" required>
      <button type="submit" class="btn-success">🔍 Apply Filter</button>
    </form>
  </section>

  <!-- 📊 Charts -->
  <section class="card"><h3>📈 Sales Overview</h3><div class="chart-wrapper"><canvas id="salesChart"></canvas></div></section>
  <section class="card"><h3>💳 Payment Method Distribution</h3><div class="chart-wrapper"><canvas id="paymentChart"></canvas></div></section>
  <section class="card"><h3>🏆 Top 5 Products</h3><div class="chart-wrapper"><canvas id="topProductsChart"></canvas></div></section>
  <section class="card"><h3>👤 Sales by User</h3><div class="chart-wrapper"><canvas id="userSalesChart"></canvas></div></section>

  <!-- 📋 Tables -->
  <section class="card"><h3>User Management</h3><iframe src="fetch_users.php" style="width:100%; height:300px; border:none;"></iframe></section>
  <section class="card"><h3>Product Inventory</h3><iframe src="fetch_products.php" style="width:100%; height:300px; border:none;"></iframe></section>

  <!-- 🔔 Stock & Add Product -->
  <section class="card">
    <h3>Low Stock Notifications</h3>
    <p>View all low stock alerts and mark restocked products.</p>
    <a href="admin_low_stock_log.php" target="_blank" class="btn-danger">🛑 View Low Stock Logs</a>
  </section>

  <section class="card">
    <h3>Add New Product</h3>
    <form action="add_product.php" method="POST">
      <input type="text" name="name" placeholder="Product Name" required><br>
      <input type="text" name="model" placeholder="Model" required><br>
      <input type="text" name="category" placeholder="Category" required><br>
      <input type="text" name="description" placeholder="Description"><br>
      <input type="number" name="price" placeholder="Price" required><br>
      <input type="number" name="stock" placeholder="Stock" required><br>
      <input type="number" name="low_stock_threshold" placeholder="Low Stock Alert At" required><br>
      <input type="text" name="supplier" placeholder="Supplier"><br>
      <input type="text" name="warranty_period" placeholder="Warranty Period"><br>
      <button type="submit">➕ Add Product</button>
    </form>
  </section>

  <section class="card">
    <h3>Sales Summary Reports</h3>
    <a href="sales_summary_report.php" target="_blank" class="btn-primary">📊 View Sales Summary</a>
  </section>  

  <section class="card">
    <form action="generate_inventory_report.php" method="post" target="_blank">
      <button type="submit" class="btn-success">📦 Download Inventory Report</button>
    </form>
  </section>
</main>

<!-- 📊 Chart Scripts -->
<script>
  flatpickr("#start_date", { dateFormat: "Y-m-d" });
  flatpickr("#end_date", { dateFormat: "Y-m-d" });

  let salesChart, paymentChart, topProductsChart, userSalesChart;

  function renderCharts(data) {
    const pluginOptions = {
      anchor: 'end',
      align: 'top',
      color: '#000',
      font: { weight: 'bold', size: 10 },
      display: false, // ❌ Remove values from line chart
    };

    if (salesChart) salesChart.destroy();
    if (paymentChart) paymentChart.destroy();
    if (topProductsChart) topProductsChart.destroy();
    if (userSalesChart) userSalesChart.destroy();

    salesChart = new Chart(document.getElementById('salesChart'), {
      type: 'line',
      data: {
        labels: data.labels,
        datasets: [{
          label: 'Daily Sales (Ksh)',
          data: data.totals,
          borderColor: '#007bff',
          backgroundColor: 'rgba(0,123,255,0.1)',
          fill: true,
          tension: 0.3
        }]
      },
      options: {
        plugins: {
          datalabels: pluginOptions
        },
        responsive: true
      },
      plugins: [ChartDataLabels]
    });

    paymentChart = new Chart(document.getElementById('paymentChart'), {
      type: 'pie',
      data: {
        labels: data.payment_labels,
        datasets: [{
          data: data.payment_counts,
          backgroundColor: ['#4CAF50', '#FF9800', '#2196F3', '#f44336']
        }]
      },
      options: {
        plugins: {
          datalabels: {
            color: '#fff',
            font: { weight: 'bold', size: 14 },
            formatter: function(value, ctx) {
              const dataArr = ctx.chart.data.datasets[0].data;
              const total = dataArr.reduce((a, b) => a + b, 0);
              const percent = total ? Math.round((value / total) * 100) : 0;
              return `${percent}%`;
            }
          },
          legend: {
            position: 'bottom',
            labels: { boxWidth: 12 }
          }
        }
      },
      plugins: [ChartDataLabels]
    });

    topProductsChart = new Chart(document.getElementById('topProductsChart'), {
      type: 'bar',
      data: {
        labels: data.top_product_names,
        datasets: [{
          label: 'Qty Sold',
          data: data.top_product_quantities,
          backgroundColor: '#ffc107'
        }]
      },
      options: {
        plugins: {
          datalabels: pluginOptions
        },
        responsive: true
      },
      plugins: [ChartDataLabels]
    });

    userSalesChart = new Chart(document.getElementById('userSalesChart'), {
      type: 'bar',
      data: {
        labels: data.user_names,
        datasets: [{
          label: 'Total Sales (Ksh)',
          data: data.user_sales,
          backgroundColor: '#17a2b8'
        }]
      },
      options: {
        plugins: {
          datalabels: pluginOptions
        },
        responsive: true
      },
      plugins: [ChartDataLabels]
    });
  }

  function loadCharts() {
    const start = document.getElementById('start_date').value;
    const end = document.getElementById('end_date').value;
    const url = new URL('get_chart_data.php', window.location.href);
    if (start && end) {
      url.searchParams.append('start_date', start);
      url.searchParams.append('end_date', end);
    }
    fetch(url)
      .then(res => res.json())
      .then(data => renderCharts(data));
  }

  document.getElementById('filterForm').addEventListener('submit', function (e) {
    e.preventDefault();
    loadCharts();
  });

  document.addEventListener('DOMContentLoaded', () => {
    const start = new Date(); start.setDate(1);
    const end = new Date();
    document.getElementById('start_date').value = start.toISOString().split('T')[0];
    document.getElementById('end_date').value = end.toISOString().split('T')[0];
    loadCharts();
  });
</script>
</body>
</html>
