<?php
require 'db.php';
require 'dompdf/autoload.inc.php';

use Dompdf\Dompdf;
use Dompdf\Options;

date_default_timezone_set('Africa/Nairobi');
$timestamp = date("F j, Y, g:i A");

// 🖼️ Convert logo to base64
$logo_path = realpath(__DIR__ . '/../images/company_logo.jpeg');
$logo_data = base64_encode(file_get_contents($logo_path));
$logo_src = 'data:image/jpeg;base64,' . $logo_data;

session_start();
if (!isset($_SESSION['username']) || $_SESSION['role'] !== 'manager') {
    header("Location: ../index.html");
    exit;
}

// 📥 Get filters
$start_date = $_GET['from'] ?? '';
$end_date = $_GET['to'] ?? '';
$salesperson = $_GET['salesperson'] ?? '';

// 🛠️ Build SQL query with filters
$sql = "
SELECT 
  invoices.date, 
  invoices.customer_name, 
  invoice_items.quantity, 
  invoice_items.price_per_item, 
  invoice_items.subtotal, 
  invoices.payment_method, 
  users.username AS salesperson,
  products.name AS product_name,
  products.model AS product_model
FROM invoices
JOIN invoice_items ON invoices.id = invoice_items.invoice_id
JOIN products ON invoice_items.product_id = products.id
JOIN users ON invoices.user_id = users.id
WHERE 1=1
";

$params = [];
if (!empty($start_date)) {
    $sql .= " AND invoices.date >= ?";
    $params[] = $start_date;
}
if (!empty($end_date)) {
    $sql .= " AND invoices.date <= ?";
    $params[] = $end_date;
}
if (!empty($salesperson)) {
    $sql .= " AND users.username = ?";
    $params[] = $salesperson;
}
$sql .= " ORDER BY invoices.date DESC";

$stmt = $conn->prepare($sql);
if ($params) {
    $types = str_repeat("s", count($params));
    $stmt->bind_param($types, ...$params);
}
$stmt->execute();
$result = $stmt->get_result();

// 🎨 Start HTML
$html = "
<style>
  body { font-family: Arial, sans-serif; }
  h2, h4 { text-align: center; margin: 5px; }
  .logo { text-align: center; margin-bottom: 5px; }
  .timestamp, .filters, .totals { text-align: center; font-size: 12px; margin: 5px 0; }
  table { width: 100%; border-collapse: collapse; margin-top: 10px; }
  th, td { border: 1px solid #000; padding: 6px; font-size: 12px; text-align: center; }
</style>

<div class='logo'>
  <img src='$logo_src' width='150'>
</div>
<h2>Team Sales Report</h2>
<div class='timestamp'>Generated on $timestamp</div>
<div class='filters'>
  ";

// 📋 Display filters
if (!empty($start_date)) $html .= "From: <strong>$start_date</strong> &nbsp;";
if (!empty($end_date)) $html .= "To: <strong>$end_date</strong> &nbsp;";
if (!empty($salesperson)) $html .= "Salesperson: <strong>$salesperson</strong>";

$html .= "</div>
<table>
  <tr>
    <th>Date</th>
    <th>Customer</th>
    <th>Product</th>
    <th>Model</th>
    <th>Qty</th>
    <th>Price/Item (Ksh)</th>
    <th>Subtotal (Ksh)</th>
    <th>Payment Method</th>
    <th>Salesperson</th>
  </tr>";

// 📊 Table rows + total calculation
$total_sales = 0;
while ($row = $result->fetch_assoc()) {
    $html .= "<tr>
      <td>{$row['date']}</td>
      <td>{$row['customer_name']}</td>
      <td>{$row['product_name']}</td>
      <td>{$row['product_model']}</td>
      <td>{$row['quantity']}</td>
      <td>Ksh " . number_format($row['price_per_item'], 2) . "</td>
      <td>Ksh " . number_format($row['subtotal'], 2) . "</td>
      <td>{$row['payment_method']}</td>
      <td>{$row['salesperson']}</td>
    </tr>";
    $total_sales += $row['subtotal'];
}
$html .= "</table>";

// 💰 Total sales
$html .= "<div class='totals'><strong>Total Sales: Ksh " . number_format($total_sales, 2) . "</strong></div>";

$conn->close();

// 🖨️ Generate PDF
$options = new Options();
$options->set('defaultFont', 'Arial');
$dompdf = new Dompdf($options);
$dompdf->loadHtml($html);
$dompdf->setPaper('A4', 'landscape');
$dompdf->render();
$dompdf->stream("team_sales_report.pdf", ["Attachment" => false]);
exit;
?>
