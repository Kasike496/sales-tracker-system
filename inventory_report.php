<?php
include 'db.php';

$result = $conn->query("SELECT name, model, category, stock, low_stock_threshold FROM products ORDER BY stock ASC");
$data = [];
$labels = [];
$stocks = [];

while ($row = $result->fetch_assoc()) {
    $data[] = $row;
    $labels[] = $row['name'] . ' ' . $row['model'];
    $stocks[] = (int)$row['stock'];
}
?>
<!DOCTYPE html>
<html>
<head>
  <title>Inventory Report</title>
  <script src="https://cdn.jsdelivr.net/npm/chart.js"></script>
  <style>
    table { border-collapse: collapse; width: 100%; margin-top: 20px; }
    th, td { border: 1px solid #ccc; padding: 8px; text-align: left; }
    .low { background-color: #ffe5e5; color: red; }
    .btn-download { background: #007bff; color: #fff; padding: 8px 12px; text-decoration: none; border-radius: 4px; }
  </style>
</head>
<body>
  <h2>📦 Inventory Report</h2>

  <canvas id="stockChart" height="150"></canvas>
  <br>
  <a class="btn-download" href="generate_inventory_report.php" target="_blank">📄 Download PDF</a>

  <table>
    <thead>
      <tr>
        <th>Product</th>
        <th>Model</th>
        <th>Category</th>
        <th>Stock</th>
        <th>Status</th>
      </tr>
    </thead>
    <tbody>
      <?php foreach ($data as $item): ?>
        <tr class="<?= $item['stock'] <= $item['low_stock_threshold'] ? 'low' : '' ?>">
          <td><?= $item['name'] ?></td>
          <td><?= $item['model'] ?></td>
          <td><?= $item['category'] ?></td>
          <td><?= $item['stock'] ?></td>
          <td><?= $item['stock'] <= $item['low_stock_threshold'] ? 'Low Stock' : 'OK' ?></td>
        </tr>
      <?php endforeach; ?>
    </tbody>
  </table>

  <script>
    const ctx = document.getElementById('stockChart').getContext('2d');
    new Chart(ctx, {
      type: 'bar',
      data: {
        labels: <?= json_encode($labels) ?>,
        datasets: [{
          label: 'Available Stock',
          data: <?= json_encode($stocks) ?>,
          backgroundColor: 'rgba(54, 162, 235, 0.7)'
        }]
      },
      options: {
        responsive: true,
        scales: { y: { beginAtZero: true } }
      }
    });
  </script>
</body>
</html>
