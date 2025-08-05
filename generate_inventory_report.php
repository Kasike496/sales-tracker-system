<?php
require_once 'dompdf/autoload.inc.php';
use Dompdf\Dompdf;

include 'db.php';

// Set timezone to Nairobi
date_default_timezone_set('Africa/Nairobi');
$timestamp = date('d M Y, h:i A');

// Base64 embed logo
$logo_file = realpath(__DIR__ . '/../images/company_logo.jpeg');
$logo_data = base64_encode(file_get_contents($logo_file));
$logo_src = 'data:image/jpeg;base64,' . $logo_data;

// 📦 Fetch products
$result = $conn->query("SELECT * FROM products ORDER BY category, name");

$products = [];
$categories = [];
$low_stock = [];

while ($row = $result->fetch_assoc()) {
    $products[] = $row;
    $categories[$row['category']] = ($categories[$row['category']] ?? 0) + $row['stock'];
    if ($row['stock'] <= $row['low_stock_threshold']) {
        $low_stock[] = $row;
    }
}

// 📊 Chart
$chartLabels = array_keys($categories);
$chartValues = array_values($categories);
$chartUrl = "https://quickchart.io/chart?c=" . urlencode(json_encode([
    "type" => "bar",
    "data" => [
        "labels" => $chartLabels,
        "datasets" => [[
            "label" => "Stock by Category",
            "data" => $chartValues,
            "backgroundColor" => "#36a2eb"
        ]]
    ]
]));

// 📄 Build HTML
$html = "
<style>
  body { font-family: Arial, sans-serif; font-size: 13px; }
  h2 { text-align: center; margin-bottom: 5px; }
  table { border-collapse: collapse; width: 100%; margin-top: 10px; }
  th, td { border: 1px solid #000; padding: 6px; text-align: left; }
  .header { display: flex; align-items: center; justify-content: space-between; }
  .logo { height: 200px; width:auto;}
  .timestamp { font-size: 12px; text-align: right; color: #333; margin-top: 5px; }
</style>

<div class='header'>
  <img src='$logo_src' class='logo'>
  <div class='timestamp'><strong>Generated on:</strong><br>$timestamp</div>
</div>

<h2>Inventory Report</h2>
<img src='$chartUrl' style='width:100%; max-height:250px;'><br><br>

<h3>Product Inventory</h3>
<table>
  <thead>
    <tr>
      <th>Name</th>
      <th>Model</th>
      <th>Category</th>
      <th>Description</th>
      <th>Price</th>
      <th>Stock</th>
      <th>Status</th>
    </tr>
  </thead>
  <tbody>";

foreach ($products as $p) {
    $status = ($p['stock'] <= $p['low_stock_threshold']) 
        ? "<span style='color: red;'>Low Stock</span>" 
        : "OK";
    $html .= "<tr>
      <td>{$p['name']}</td>
      <td>{$p['model']}</td>
      <td>{$p['category']}</td>
      <td>{$p['description']}</td>
      <td>Ksh " . number_format($p['price']) . "</td>
      <td>{$p['stock']}</td>
      <td>$status</td>
    </tr>";
}

$html .= "</tbody></table>";

if (count($low_stock)) {
    $html .= "<br><h3 style='color:red;'>Low Stock Products</h3>
    <table>
      <thead>
        <tr>
          <th>Name</th>
          <th>Model</th>
          <th>Category</th>
          <th>Stock</th>
          <th>Threshold</th>
        </tr>
      </thead>
      <tbody>";

    foreach ($low_stock as $p) {
        $html .= "<tr>
          <td>{$p['name']}</td>
          <td>{$p['model']}</td>
          <td>{$p['category']}</td>
          <td>{$p['stock']}</td>
          <td>{$p['low_stock_threshold']}</td>
        </tr>";
    }

    $html .= "</tbody></table>";
}

// 🧾 Generate PDF
$dompdf = new Dompdf(['enable_remote' => true]);
$dompdf->loadHtml($html);
$dompdf->setPaper('A4', 'landscape');
$dompdf->render();
$dompdf->stream("inventory_report.pdf", ["Attachment" => false]);
exit;
?>
