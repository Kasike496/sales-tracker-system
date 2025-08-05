<?php
require_once 'dompdf/autoload.inc.php';
use Dompdf\Dompdf;

include 'db.php';

// Set timezone to Nairobi
date_default_timezone_set('Africa/Nairobi');

// Convert logo to base64
$logo_file = realpath(__DIR__ . '/../images/company_logo.jpeg');
$logo_data = base64_encode(file_get_contents($logo_file));
$logo_src = 'data:image/jpeg;base64,' . $logo_data;

// Get date range
$start = $_GET['start'] ?? date('Y-m-d');
$end = $_GET['end'] ?? date('Y-m-d', strtotime("$start +6 days"));
$current_time = date('F j, Y, g:i a');

// Fetch invoice data
$stmt = $conn->prepare("SELECT * FROM invoices WHERE date BETWEEN ? AND ?");
$stmt->bind_param("ss", $start, $end);
$stmt->execute();
$result = $stmt->get_result();

// Build HTML
$html = "
<div style='text-align:center;'>
    <img src='$logo_src' style='width: auto; height: 200px margin-bottom:10px;'><br>
    <h2>Weekly Sales Report</h2>
    <p><strong>From:</strong> $start &nbsp; <strong>To:</strong> $end</p>
    <p><strong>Generated on:</strong> $current_time</p>
</div>
<table border='1' width='100%' cellpadding='6' cellspacing='0' style='border-collapse:collapse; font-size:13px;'>
<tr style='background:#f2f2f2;'>
    <th>Invoice #</th>
    <th>Customer</th>
    <th>Payment</th>
    <th>Total (Ksh)</th>
    <th>Date</th>
</tr>";

$total = 0;
while ($row = $result->fetch_assoc()) {
    $total += $row['total_amount'];
    $html .= "<tr>
        <td>#{$row['id']}</td>
        <td>{$row['customer_name']}</td>
        <td>{$row['payment_method']}</td>
        <td>Ksh " . number_format($row['total_amount'], 2) . "</td>
        <td>{$row['date']}</td>
    </tr>";
}

$html .= "</table>
<h4 style='text-align:right;'>Total: Ksh " . number_format($total, 2) . "</h4>";

// Generate PDF
$dompdf = new Dompdf();
$dompdf->loadHtml($html);
$dompdf->setPaper('A4', 'portrait');
$dompdf->render();
$dompdf->stream("weekly_sales_{$start}_to_{$end}.pdf", ["Attachment" => false]);
?>
