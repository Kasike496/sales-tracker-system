<?php
require_once 'dompdf/autoload.inc.php';
use Dompdf\Dompdf;

include 'db.php';

// Set timezone to Nairobi
date_default_timezone_set('Africa/Nairobi');

// Current timestamp
$timestamp = date("F j, Y, g:i a");

// Convert the logo to base64
$logo_file = realpath(__DIR__ . '/../images/company_logo.jpeg');
$logo_data = base64_encode(file_get_contents($logo_file));
$logo_src = 'data:image/jpeg;base64,' . $logo_data;

$date = $_GET['date'] ?? date('Y-m-d');

// Fetch data
$stmt = $conn->prepare("
    SELECT invoices.id, invoices.customer_name, invoices.total_amount, invoices.payment_method, invoices.date,
           users.username AS salesperson
    FROM invoices
    JOIN users ON invoices.user_id = users.id
    WHERE invoices.date = ?
    ORDER BY invoices.id DESC
");
$stmt->bind_param("s", $date);
$stmt->execute();
$result = $stmt->get_result();

$total = 0;

// HTML content
$html = "
<div style='text-align: center;'>
    <img src='$logo_src' width='200px' height: auto; style='margin-bottom: 10px;'><br>
    <h2>Daily Sales Report</h2>
    <p style='margin-top: -10px;'>$date</p>
    <p style='font-size: 12px; margin-top: -8px;'>Generated on $timestamp</p>
</div>

<table width='100%' border='1' cellspacing='0' cellpadding='6' style='border-collapse: collapse; font-size: 13px;'>
<tr style='background:#f2f2f2;'>
  <th>Invoice #</th>
  <th>Customer</th>
  <th>Salesperson</th>
  <th>Payment</th>
  <th>Total (Ksh)</th>
  <th>Date</th>
</tr>";

while ($row = $result->fetch_assoc()) {
    $total += $row['total_amount'];
    $html .= "<tr>
        <td>{$row['id']}</td>
        <td>{$row['customer_name']}</td>
        <td>{$row['salesperson']}</td>
        <td>{$row['payment_method']}</td>
        <td>Ksh " . number_format($row['total_amount'], 2) . "</td>
        <td>{$row['date']}</td>
    </tr>";
}

$html .= "</table>
<h3 style='text-align:right;'>Total Sales: Ksh " . number_format($total, 2) . "</h3>";

// Generate PDF
$dompdf = new Dompdf();
$dompdf->loadHtml($html);
$dompdf->setPaper('A4', 'landscape');
$dompdf->render();
$dompdf->stream("Daily_Sales_Report_$date.pdf", ["Attachment" => false]);
?>

