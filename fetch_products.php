<?php
include 'db.php';

$result = $conn->query("SELECT * FROM products ORDER BY stock ASC");

echo "<h3>Product Inventory</h3>";
echo "<table border='1' cellpadding='6' cellspacing='0' width='100%'>
<tr>
  <th>Name</th>
  <th>Model</th>
  <th>Category</th>
  <th>Price</th>
  <th>Stock</th>
  <th>Low Stock Threshold</th>
  <th>Status</th>
  <th>Action</th>
</tr>";

while ($row = $result->fetch_assoc()) {
  $status = ($row['stock'] <= $row['low_stock_threshold']) 
            ? "<span style='color: red;'>Low Stock</span>" 
            : "<span style='color: green;'>OK</span>";

  echo "<tr>
    <td>{$row['name']}</td>
    <td>{$row['model']}</td>
    <td>{$row['category']}</td>
    <td>Ksh {$row['price']}</td>
    <td>{$row['stock']}</td>
    <td>{$row['low_stock_threshold']}</td>
    <td>{$status}</td>
    <td>
      <a href='edit_product.php?id={$row['id']}'>✏️ Edit</a> | 
      <a href='delete_product.php?id={$row['id']}' onclick='return confirm(\"Are you sure you want to delete this product?\")'>🗑️ Delete</a>
    </td>
  </tr>";
}

echo "</table>";
$conn->close();
?>
