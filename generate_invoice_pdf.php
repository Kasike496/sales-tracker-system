<?php
require_once 'dompdf/autoload.inc.php';
use Dompdf\Dompdf;

include 'db.php';
include '../partials/logo_path.php'; // $logo_src will now contain base64 image

if (!isset($_GET['id']) || !is_numeric($_GET['id'])) {
    die("Invalid invoice ID");
}

$invoice_id = intval($_GET['id']);

// 🔍 Fetch invoice details
$invoice = $conn->query("SELECT * FROM invoices WHERE id = $invoice_id")->fetch_assoc();
if (!$invoice) {
    die("Invoice not found.");
}

// 🔍 Fetch itemized products
$itemQuery = $conn->prepare("
    SELECT 
      ii.quantity, ii.price_per_item, ii.subtotal, ii.description, ii.warranty_period,
      p.name AS product_name, p.model
    FROM invoice_items ii
    JOIN products p ON ii.product_id = p.id
    WHERE ii.invoice_id = ?
");
$itemQuery->bind_param("i", $invoice_id);
$itemQuery->execute();
$itemResult = $itemQuery->get_result();

// 🕒 Timestamp
date_default_timezone_set('Africa/Nairobi');
$timestamp = date("F j, Y, g:i A");

// 📄 HTML with base64 logo
$html = "
<style>
  body { font-family: Arial, sans-serif; font-size: 14px; }
  h2, h3 { text-align: center; margin: 5px 0; }
  p { margin: 2px 0; }
  table { border-collapse: collapse; width: 100%; margin-top: 15px; }
  table, th, td { border: 1px solid #333; padding: 8px; text-align: left; }
  th { background-color: #f2f2f2; }
  .total { text-align: right; margin-top: 10px; font-weight: bold; }
  .header { display: flex; align-items: center; justify-content: space-between; }
  .logo { height: 200px; width: auto;}
  .footer { margin-top: 30px; font-size: 12px; text-align: center; color: #777; }
</style>

<div class='header'>
  <img src='" . $logo_src . "' class='logo'>
  <h2>Sales Tracking System</h2>
  <div></div>
</div>

<h3>Invoice #{$invoice['id']}</h3>
<p><strong>Customer:</strong> {$invoice['customer_name']}</p>
<p><strong>Date:</strong> {$invoice['date']}</p>
<p><strong>Payment Method:</strong> {$invoice['payment_method']}</p>

<table>
  <thead>
    <tr>
      <th>Product</th>
      <th>Model</th>
      <th>Description</th>
      <th>Warranty</th>
      <th>Qty</th>
      <th>Price/Item (Ksh)</th>
      <th>Subtotal (Ksh)</th>
    </tr>
  </thead>
  <tbody>";

// 🧾 Loop through items
while ($row = $itemResult->fetch_assoc()) {
    $html .= "<tr>
        <td>{$row['product_name']}</td>
        <td>{$row['model']}</td>
        <td>{$row['description']}</td>
        <td>{$row['warranty_period']}</td>
        <td>{$row['quantity']}</td>
        <td>{$row['price_per_item']}</td>
        <td>{$row['subtotal']}</td>
    </tr>";
}

$html .= "</tbody></table>
<p class='total'>Total: Ksh {$invoice['total_amount']}</p>
<div class='footer'>Generated on: {$timestamp}</div>";

// 🖨️ Create and stream the PDF
$dompdf = new Dompdf();
$dompdf->loadHtml($html);
$dompdf->setPaper('A4', 'portrait');
$dompdf->render();
$dompdf->stream("Invoice_{$invoice_id}.pdf", ["Attachment" => false]);
exit;
?>
