<?php
include 'db.php';
$id = $_GET['id'];
$product = $conn->query("SELECT * FROM products WHERE id=$id")->fetch_assoc();
?>

<h3>Edit Product</h3>
<form action="update_product.php" method="POST">
  <input type="hidden" name="id" value="<?= $product['id'] ?>">
  <input type="text" name="name" value="<?= $product['name'] ?>" required><br>
  <input type="text" name="model" value="<?= $product['model'] ?>" required><br>
  <input type="text" name="category" value="<?= $product['category'] ?>" required><br>
  <input type="text" name="description" value="<?= $product['description'] ?>"><br>
  <input type="number" name="price" value="<?= $product['price'] ?>" required><br>
  <input type="number" name="stock" value="<?= $product['stock'] ?>" required><br>
  <input type="number" name="low_stock_threshold" value="<?= $product['low_stock_threshold'] ?>" required><br>
  <input type="text" name="supplier" value="<?= $product['supplier'] ?>"><br>
  <input type="text" name="warranty_period" value="<?= $product['warranty_period'] ?>"><br>
  <button type="submit">💾 Save</button>
</form>
