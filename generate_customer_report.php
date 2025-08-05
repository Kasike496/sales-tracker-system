<?php
date_default_timezone_set('Africa/Nairobi');
require_once 'dompdf/autoload.inc.php';
use Dompdf\Dompdf;

include 'db.php';

// Embed logo
$logo_file = realpath(__DIR__ . '/../images/company_logo.jpeg');
$logo_src = '';
if ($logo_file && file_exists($logo_file)) {
    $logo_data = base64_encode(file_get_contents($logo_file));
    $logo_src = 'data:image/jpeg;base64,' . $logo_data;
}

// Get timestamp
$timestamp = date("F j, Y, g:i a");

$from = $_POST['from'] ?? '';
$to = $_POST['to'] ?? '';
$whereClause = '';
$dateLabel = '';

if ($from && $to) {
    $fromEsc = $conn->real_escape_string($from);
    $toEsc = $conn->real_escape_string($to);
    $whereClause = "WHERE date BETWEEN '$fromEsc' AND '$toEsc'";
    $dateLabel = "<p><strong>Date Range:</strong> $fromEsc to $toEsc</p>";
}

$sql = "
  SELECT 
    i.customer_name,
    COUNT(i.id) AS transactions,
    SUM(i.total_amount) AS total_spent,
    MAX(i.date) AS last_purchase,
    (
      SELECT p.name 
      FROM invoice_items ii 
      JOIN products p ON ii.product_id = p.id 
      WHERE ii.invoice_id IN (
        SELECT id FROM invoices 
        WHERE customer_name = i.customer_name
        " . ($whereClause ? " AND date BETWEEN '$from' AND '$to'" : "") . "
      )
      GROUP BY p.name 
      ORDER BY COUNT(*) DESC 
      LIMIT 1
    ) AS frequent_product
  FROM invoices i
  $whereClause
  GROUP BY i.customer_name
  ORDER BY total_spent DESC
";

$result = $conn->query($sql);

$rows = [];
$total_customers = 0;
$total_transactions = 0;
$total_spent = 0;

while ($row = $result->fetch_assoc()) {
    $rows[] = $row;
    $total_customers++;
    $total_transactions += $row['transactions'];
    $total_spent += $row['total_spent'];
}

$most_frequent_customer = $rows[0]['customer_name'] ?? 'N/A';
$product_counts = [];
foreach ($rows as $r) {
    if (!empty($r['frequent_product'])) {
        $product = $r['frequent_product'];
        $product_counts[$product] = ($product_counts[$product] ?? 0) + 1;
    }
}
arsort($product_counts);
$most_frequent_product = array_key_first($product_counts) ?? 'N/A';

$topLabels = [];
$topValues = [];
foreach (array_slice($rows, 0, 5) as $r) {
    $topLabels[] = $r['customer_name'];
    $topValues[] = $r['total_spent'];
}
$chartUrl = "https://quickchart.io/chart?c=" . urlencode(json_encode([
    "type" => "bar",
    "data" => [
        "labels" => $topLabels,
        "datasets" => [[
            "label" => "Top 5 Customers (Ksh)",
            "data" => $topValues,
            "backgroundColor" => "#007bff"
        ]]
    ]
]));

$html = "
<style>
  body { font-family: Arial, sans-serif; font-size: 13px; }
  h2 { text-align: center; }
  table { border-collapse: collapse; width: 100%; margin-top: 15px; }
  th, td { border: 1px solid #000; padding: 6px; text-align: left; }
  .summary-box { margin: 10px 0; }
  .logo { text-align: center; margin-bottom: 10px; }
  .timestamp { text-align: right; font-size: 12px; font-style: italic; }
</style>
<div class='logo'>
  <img src='$logo_src' style='height:200px; width: auto;'>
</div>
<div class='timestamp'>Generated on: $timestamp</div>
<h2>Customer Report</h2>
$dateLabel

<div class='summary-box'>
  <strong>Total Customers:</strong> $total_customers<br>
  <strong>Total Transactions:</strong> $total_transactions<br>
  <strong>Total Sales:</strong> Ksh " . number_format($total_spent) . "<br>
  <strong>Most Frequent Customer:</strong> $most_frequent_customer<br>
  <strong>Most Frequently Purchased Product:</strong> $most_frequent_product
</div>";

if ($topLabels && $topValues) {
    $html .= "<img src='$chartUrl' style='width:100%; max-height:300px;'><br><br>";
}

$html .= "
<table>
  <thead>
    <tr>
      <th>Customer</th>
      <th>Transactions</th>
      <th>Total Spent (Ksh)</th>
      <th>Last Purchase</th>
      <th>Frequent Product</th>
    </tr>
  </thead>
  <tbody>";

if (count($rows) === 0) {
    $html .= "<tr><td colspan='5' style='text-align:center;'>No customer data found for this range.</td></tr>";
} else {
    foreach ($rows as $r) {
        $html .= "<tr>
          <td>" . htmlspecialchars($r['customer_name']) . "</td>
          <td>{$r['transactions']}</td>
          <td>" . number_format($r['total_spent']) . "</td>
          <td>{$r['last_purchase']}</td>
          <td>" . ($r['frequent_product'] ?? 'N/A') . "</td>
        </tr>";
    }
}

$html .= "</tbody></table>";

$dompdf = new Dompdf(['enable_remote' => true]);
$dompdf->loadHtml($html);
$dompdf->setPaper('A4', 'landscape');
$dompdf->render();
$dompdf->stream("customer_report.pdf", ["Attachment" => false]);
exit;
?>
