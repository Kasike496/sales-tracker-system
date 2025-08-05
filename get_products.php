<?php
include 'db.php';

// Fetch all products, even those with zero stock
$result = $conn->query("
    SELECT id, name, model, price, stock, description, warranty_period 
    FROM products
");

$products = [];
while ($row = $result->fetch_assoc()) {
    $products[] = $row;
}

header('Content-Type: application/json');
echo json_encode($products);
?>

