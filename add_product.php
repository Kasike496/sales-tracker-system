<?php
session_start();
include 'db.php';

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
  $name = $_POST['name'];
  $model = $_POST['model'];
  $category = $_POST['category'];
  $description = $_POST['description'];
  $price = $_POST['price'];
  $stock = $_POST['stock'];
  $low_stock = $_POST['low_stock_threshold'];
  $supplier = $_POST['supplier'];
  $warranty = $_POST['warranty_period'];

  $stmt = $conn->prepare("INSERT INTO products (name, model, category, description, price, stock, low_stock_threshold, supplier, warranty_period) VALUES (?, ?, ?, ?, ?, ?, ?, ?, ?)");
  $stmt->bind_param("ssssdiiss", $name, $model, $category, $description, $price, $stock, $low_stock, $supplier, $warranty_period);
  $stmt->execute();
  $stmt->close();
  $conn->close();

  $_SESSION['success'] = "✅ Product added successfully!";
  header("Location: admin_dashboard.php");
  exit;
}
?>
