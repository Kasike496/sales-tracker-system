<?php
include 'db.php';
session_start();

$id = intval($_GET['id']);

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
  $customer = $_POST['customer_name'];
  $payment = $_POST['payment_method'];
  $date = $_POST['date'];
  $total = $_POST['total_amount'];

  $stmt = $conn->prepare("UPDATE invoices SET customer_name=?, payment_method=?, date=?, total_amount=? WHERE id=?");
  $stmt->bind_param("sssdi", $customer, $payment, $date, $total, $id);
  $stmt->execute();

  header("Location: fetch_sales.php?msg=Invoice+Updated");
  exit;
}

// 🔍 Fetch invoice
$invoice = $conn->query("SELECT * FROM invoices WHERE id = $id")->fetch_assoc();

// 🔍 Fetch items with product details
$itemStmt = $conn->prepare("
  SELECT 
    ii.quantity, ii.price_per_item, ii.subtotal, ii.description, ii.warranty_period,
    p.name AS product_name, p.model
  FROM invoice_items ii
  JOIN products p ON ii.product_id = p.id
  WHERE ii.invoice_id = ?
");
$itemStmt->bind_param("i", $id);
$itemStmt->execute();
$items = $itemStmt->get_result();
?>

<!DOCTYPE html>
<html>
<head>
  <title>Edit Invoice</title>
  <style>
    body {
      font-family: Arial, sans-serif;
      margin: 30px;
    }
    table {
      border-collapse: collapse;
      width: 100%;
      margin-top: 15px;
    }
    table, th, td {
      border: 1px solid #ccc;
      padding: 8px;
    }
    input, select, button {
      padding: 8px;
      width: 300px;
      margin-top: 5px;
    }
    h2, h3 {
      margin-bottom: 10px;
    }
  </style>
</head>
<body>

<h2>Edit Invoice #<?= $id ?></h2>

<form method="POST">
  <label>Customer Name:</label><br>
  <input type="text" name="customer_name" value="<?= htmlspecialchars($invoice['customer_name']) ?>" required><br><br>

  <label>Payment Method:</label><br>
  <select name="payment_method" required>
    <option value="cash" <?= $invoice['payment_method'] === 'cash' ? 'selected' : '' ?>>Cash</option>
    <option value="mpesa" <?= $invoice['payment_method'] === 'mpesa' ? 'selected' : '' ?>>Mpesa</option>
    <option value="bank" <?= $invoice['payment_method'] === 'bank' ? 'selected' : '' ?>>Bank</option>
    <option value="card" <?= $invoice['payment_method'] === 'card' ? 'selected' : '' ?>>Card</option>
  </select><br><br>

  <label>Invoice Date:</label><br>
  <input type="date" name="date" value="<?= $invoice['date'] ?>" required><br><br>

  <label>Total Amount (Ksh):</label><br>
  <input type="number" step="0.01" name="total_amount" value="<?= $invoice['total_amount'] ?>" required><br><br>

  <button type="submit">💾 Save Changes</button>
</form>

<hr>

<h3>Invoice Items</h3>
<table>
  <thead>
    <tr>
      <th>Product</th>
      <th>Model</th>
      <th>Description</th>
      <th>Warranty</th>
      <th>Qty</th>
      <th>Price</th>
      <th>Subtotal</th>
    </tr>
  </thead>
  <tbody>
    <?php while ($item = $items->fetch_assoc()): ?>
    <tr>
      <td><?= htmlspecialchars($item['product_name']) ?></td>
      <td><?= htmlspecialchars($item['model']) ?></td>
      <td><?= htmlspecialchars($item['description']) ?></td>
      <td><?= htmlspecialchars($item['warranty_period']) ?></td>
      <td><?= (int)$item['quantity'] ?></td>
      <td>Ksh <?= number_format($item['price_per_item'], 2) ?></td>
      <td>Ksh <?= number_format($item['subtotal'], 2) ?></td>
    </tr>
    <?php endwhile; ?>
  </tbody>
</table>

</body>
</html>
