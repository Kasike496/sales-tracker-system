<?php
include 'db.php';
$data = [];

$start = $_GET['start_date'] ?? null;
$end = $_GET['end_date'] ?? null;

// Sanitize dates
$dateFilter = '';
if ($start && $end) {
    $start = $conn->real_escape_string($start);
    $end = $conn->real_escape_string($end);
    $dateFilter = "WHERE DATE(date) BETWEEN '$start' AND '$end'";
}

// 📊 1. Sales Over Time
$salesQuery = "
    SELECT DATE(date) AS sale_date, SUM(total_amount) AS total 
    FROM invoices 
    $dateFilter
    GROUP BY DATE(date) 
    ORDER BY DATE(date) ASC
";
$result = $conn->query($salesQuery);
while ($row = $result->fetch_assoc()) {
    $data['labels'][] = $row['sale_date'];
    $data['totals'][] = $row['total'];
}

// 💳 2. Payment Method Breakdown (using total amount instead of count)
$paymentQuery = "
    SELECT payment_method, SUM(total_amount) AS total_paid 
    FROM invoices 
    $dateFilter
    GROUP BY payment_method
";
$payments = $conn->query($paymentQuery);
while ($row = $payments->fetch_assoc()) {
    $data['payment_labels'][] = ucfirst($row['payment_method']);
    $data['payment_counts'][] = round($row['total_paid'], 2); // total paid per method
}


// 🏆 3. Top 5 Products by Quantity Sold (filtered by invoice date)
$topProductsQuery = "
    SELECT p.name AS product_name, SUM(ii.quantity) AS qty_sold 
    FROM invoice_items ii
    JOIN invoices i ON ii.invoice_id = i.id
    JOIN products p ON ii.product_id = p.id
    " . ($dateFilter ? str_replace("date", "i.date", $dateFilter) : "") . "
    GROUP BY ii.product_id
    ORDER BY qty_sold DESC
    LIMIT 5
";
$topProducts = $conn->query($topProductsQuery);
while ($row = $topProducts->fetch_assoc()) {
    $data['top_product_names'][] = $row['product_name'];
    $data['top_product_quantities'][] = $row['qty_sold'];
}

// 🧑‍💼 4. Sales by User (filtered by invoice date)
$userSalesQuery = "
    SELECT u.username, SUM(i.total_amount) AS total_sales 
    FROM invoices i
    JOIN users u ON i.user_id = u.id
    " . ($dateFilter ? str_replace("date", "i.date", $dateFilter) : "") . "
    GROUP BY i.user_id
";
$userSales = $conn->query($userSalesQuery);
while ($row = $userSales->fetch_assoc()) {
    $data['user_names'][] = $row['username'];
    $data['user_sales'][] = $row['total_sales'];
}

// Return as JSON
header('Content-Type: application/json');
echo json_encode($data);
?>
