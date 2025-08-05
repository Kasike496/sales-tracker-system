<?php
include 'db.php';

$id = $_POST['id'];
$name = $_POST['name'];
$model = $_POST['model'];
$category = $_POST['category'];
$description = $_POST['description'];
$price = $_POST['price'];
$stock = $_POST['stock'];
$low_stock = $_POST['low_stock_threshold'];
$supplier = $_POST['supplier'];
$warranty = $_POST['warranty_period'];

$stmt = $conn->prepare("UPDATE products SET name=?, model=?, category=?, description=?, price=?, stock=?, low_stock_threshold=?, supplier=?, warranty_period=? WHERE id=?");
$stmt->bind_param("ssssdiissi", $name, $model, $category, $description, $price, $stock, $low_stock, $supplier, $warranty_period, $id);
$stmt->execute();
$stmt->close();
$conn->close();

header("Location: fetch_products.php");
exit;
?>
