<?php
session_start();
include 'db.php';

// Ensure salesperson is logged in
if (!isset($_SESSION['user_id']) || $_SESSION['role'] !== 'salesperson') {
  echo "Unauthorized access.";
  exit;
}

$user_id = $_SESSION['user_id'];

echo "<h3>Sales History</h3>";
?>

<!-- 🔎 Filter Form -->
<form method="GET">
  <input type="text" name="customer" placeholder="Customer name" value="<?= htmlspecialchars($_GET['customer'] ?? '') ?>">
  
  <select name="payment">
    <option value="">All Payment Methods</option>
    <option value="cash" <?= ($_GET['payment'] ?? '') === 'cash' ? 'selected' : '' ?>>Cash</option>
    <option value="mpesa" <?= ($_GET['payment'] ?? '') === 'mpesa' ? 'selected' : '' ?>>Mpesa</option>
    <option value="bank" <?= ($_GET['payment'] ?? '') === 'bank' ? 'selected' : '' ?>>Bank</option>
    <option value="card" <?= ($_GET['payment'] ?? '') === 'card' ? 'selected' : '' ?>>Card</option>
  </select>

  <input type="date" name="from" value="<?= htmlspecialchars($_GET['from'] ?? '') ?>">
  <input type="date" name="to" value="<?= htmlspecialchars($_GET['to'] ?? '') ?>">

  <button type="submit">Filter</button>
</form>
<br>

<?php
// Build dynamic WHERE clause with placeholders
$conditions = ["user_id = ?"];
$params = [$user_id];
$types = "i";

if (!empty($_GET['customer'])) {
  $conditions[] = "customer_name LIKE ?";
  $params[] = "%" . $_GET['customer'] . "%";
  $types .= "s";
}

if (!empty($_GET['payment'])) {
  $conditions[] = "payment_method = ?";
  $params[] = $_GET['payment'];
  $types .= "s";
}

if (!empty($_GET['from']) && !empty($_GET['to'])) {
  $conditions[] = "date BETWEEN ? AND ?";
  $params[] = $_GET['from'];
  $params[] = $_GET['to'];
  $types .= "ss";
}

$where = implode(" AND ", $conditions);
$sql = "SELECT * FROM invoices WHERE $where ORDER BY date DESC";
$stmt = $conn->prepare($sql);
$stmt->bind_param($types, ...$params);
$stmt->execute();
$invoiceResult = $stmt->get_result();

// Loop through invoices
while ($invoice = $invoiceResult->fetch_assoc()) {
  echo "<h4>
    <strong>Customer:</strong> {$invoice['customer_name']} |
    <strong>Date:</strong> {$invoice['date']} |
    <strong>Total:</strong> Ksh {$invoice['total_amount']} |
    <strong>Payment:</strong> {$invoice['payment_method']}<br>
    <a href='edit_invoice.php?id={$invoice['id']}'>✏️ Edit</a> |
    <a href='delete_invoice.php?id={$invoice['id']}' onclick='return confirm(\"Are you sure you want to delete this invoice?\")'>🗑️ Delete</a> |
    <a href='generate_invoice_pdf.php?id={$invoice['id']}' target='_blank'>📄 PDF</a>
  </h4>";

  // Fetch item details
  $itemStmt = $conn->prepare("
    SELECT 
      ii.quantity, ii.price_per_item, ii.subtotal, ii.description, ii.warranty_period,
      p.name AS product_name, p.model
    FROM invoice_items ii
    JOIN products p ON ii.product_id = p.id
    WHERE ii.invoice_id = ?
  ");
  $itemStmt->bind_param("i", $invoice['id']);
  $itemStmt->execute();
  $result = $itemStmt->get_result();

  echo "<table border='1' width='100%' cellpadding='5' cellspacing='0'>
    <thead>
      <tr>
        <th>Product</th>
        <th>Model</th>
        <th>Description</th>
        <th>Warranty</th>
        <th>Qty</th>
        <th>Price per Item (Ksh)</th>
        <th>Subtotal (Ksh)</th>
      </tr>
    </thead>
    <tbody>";

  while ($row = $result->fetch_assoc()) {
    echo "<tr>
      <td>{$row['product_name']}</td>
      <td>{$row['model']}</td>
      <td>{$row['description']}</td>
      <td>{$row['warranty_period']}</td>
      <td>{$row['quantity']}</td>
      <td>{$row['price_per_item']}</td>
      <td>{$row['subtotal']}</td>
    </tr>";
  }

  echo "</tbody></table><br><hr><br>";
}

$conn->close();
?>
