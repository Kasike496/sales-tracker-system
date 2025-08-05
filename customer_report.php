<?php
include 'db.php';
session_start();

function getCustomerReport($periodCondition) {
    global $conn;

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
                    $periodCondition
                )
                GROUP BY p.name 
                ORDER BY COUNT(*) DESC 
                LIMIT 1
            ) AS frequent_product
        FROM invoices i
        WHERE 1 $periodCondition
        GROUP BY i.customer_name
        ORDER BY total_spent DESC
    ";

    return $conn->query($sql);
}

// 🗓️ Date ranges
$today = date('Y-m-d');
$weekStart = date('Y-m-d', strtotime('monday this week'));
$monthStart = date('Y-m-01');

// Reports
$daily = getCustomerReport("AND date = '$today'");
$weekly = getCustomerReport("AND date BETWEEN '$weekStart' AND '$today'");
$monthly = getCustomerReport("AND date BETWEEN '$monthStart' AND '$today'");
?>

<!DOCTYPE html>
<html>
<head>
    <title>Customer Reports</title>
    <style>
        body { font-family: Arial, sans-serif; margin: 20px; }
        h2 { margin-top: 30px; }
        table { border-collapse: collapse; width: 100%; margin-bottom: 20px; }
        th, td { border: 1px solid #ccc; padding: 8px; }
        th { background-color: #f2f2f2; }
        .highlight { background: #d1e7dd; }
    </style>
</head>
<body>
    <h1>📊 Customer Reports</h1>

    <?php function renderReport($label, $data) {
        echo "<h2>$label Report</h2>";
        echo "<table>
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
        $topCustomer = true;
        while ($row = $data->fetch_assoc()) {
            echo "<tr" . ($topCustomer ? " class='highlight'" : "") . ">
                <td>" . htmlspecialchars($row['customer_name']) . "</td>
                <td>{$row['transactions']}</td>
                <td>" . number_format($row['total_spent']) . "</td>
                <td>{$row['last_purchase']}</td>
                <td>" . ($row['frequent_product'] ?? 'N/A') . "</td>
            </tr>";
            $topCustomer = false;
        }
        echo "</tbody></table>";
    } ?>

    <?php renderReport("Daily", $daily); ?>
    <?php renderReport("Weekly", $weekly); ?>
    <?php renderReport("Monthly", $monthly); ?>
</body>
</html>
