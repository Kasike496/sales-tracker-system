<?php
require_once 'dompdf/autoload.inc.php';
use Dompdf\Dompdf;

date_default_timezone_set('Africa/Nairobi'); // Set timezone to Nairobi

include 'db.php';

$month = $_GET['month'] ?? date('Y-m');

// Fetch invoice data for the specified month
$stmt = $conn->prepare("SELECT * FROM invoices WHERE DATE_FORMAT(date, '%Y-%m') = ?");
$stmt->bind_param("s", $month);
$stmt->execute();
$result = $stmt->get_result();

// Convert logo to base64
$logo_file = realpath(__DIR__ . '/../images/company_logo.jpeg');
$logo_data = base64_encode(file_get_contents($logo_file));
$logo_src = 'data:image/jpeg;base64,' . $logo_data;

// Start HTML with embedded logo
$html = "
<div style='text-align:center;'>
    <img src='{$logo_src}' width='200' height: auto; style='margin-bottom:10px;'>
    <h2>Monthly Sales Report</h2>
    <p><strong>Period:</strong> $month</p>
    <p><strong>Generated on:</strong> " . date('Y-m-d H:i:s') . "</p>
</div>

<table width='100%' border='1' cellspacing='0' cellpadding='6' style='border-collapse: collapse; font-size: 13px;'>
    <thead style='background-color:#f2f2f2;'>
        <tr>
            <th>Invoice #</th>
            <th>Customer</th>
            <th>Payment</th>
            <th>Total (Ksh)</th>
            <th>Date</th>
        </tr>
    </thead>
    <tbody>
";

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

$html .= "</tbody></table>
<h3 style='text-align:right; margin-top: 20px;'>Total: Ksh " . number_format($total, 2) . "</h3>";

// Generate PDF
$dompdf = new Dompdf();
$dompdf->loadHtml($html);
$dompdf->setPaper('A4', 'portrait');
$dompdf->render();
$dompdf->stream("monthly_sales_{$month}.pdf", ["Attachment" => false]);
?>


