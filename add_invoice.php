<?php
session_start();
include 'db.php';

use PHPMailer\PHPMailer\PHPMailer;
use PHPMailer\PHPMailer\Exception;

require 'PHPMailer/src/PHPMailer.php';
require 'PHPMailer/src/SMTP.php';
require 'PHPMailer/src/Exception.php';

date_default_timezone_set('Africa/Nairobi');

// 🔐 Auth check
if (!isset($_SESSION['user_id'])) {
    $_SESSION['error'] = "Unauthorized.";
    header("Location: ../index.php");
    exit;
}

$user_id = $_SESSION['user_id'];

$customer_name = $_POST['customer_name'] ?? '';
$date = $_POST['date'] ?? '';
$total_amount = $_POST['total_amount'] ?? 0;
$payment_method = $_POST['payment_method'] ?? '';

$product_ids = $_POST['product_id'] ?? [];
$quantities = $_POST['quantity'] ?? [];
$prices = $_POST['price'] ?? [];
$subtotals = $_POST['subtotal'] ?? [];
$descriptions = $_POST['description'] ?? [];
$warranties = $_POST['warranty_period'] ?? [];

if (
    empty($customer_name) || empty($date) || empty($payment_method) ||
    count($product_ids) !== count($quantities) ||
    count($product_ids) !== count($prices) ||
    count($product_ids) !== count($subtotals)
) {
    $_SESSION['error'] = "❌ Missing or mismatched invoice data.";
    header("Location: sales_dashboard.php");
    exit;
}

// Validate stock and filter valid items
$validItems = [];
$skippedProducts = [];

for ($i = 0; $i < count($product_ids); $i++) {
    $pid = (int)$product_ids[$i];
    $qty = (float)$quantities[$i];

    $productCheck = $conn->prepare("SELECT stock FROM products WHERE id = ?");
    $productCheck->bind_param("i", $pid);
    $productCheck->execute();
    $stockResult = $productCheck->get_result()->fetch_assoc();

    if ($stockResult && $stockResult['stock'] >= $qty) {
        $validItems[] = $i;
    } else {
        $skippedProducts[] = $pid;
    }
}

// Abort if no valid items
if (empty($validItems)) {
    $_SESSION['error'] = "❌ Invoice cancelled. All selected items exceed available stock.";
    header("Location: sales_dashboard.php");
    exit;
}

// Recalculate total amount only for valid items
$updatedTotal = 0;
foreach ($validItems as $i) {
    $updatedTotal += (float)$subtotals[$i];
}

// Insert invoice
$invoiceStmt = $conn->prepare("INSERT INTO invoices (customer_name, date, total_amount, payment_method, user_id) VALUES (?, ?, ?, ?, ?)");
$invoiceStmt->bind_param("ssdsi", $customer_name, $date, $updatedTotal, $payment_method, $user_id);
$invoiceStmt->execute();
$invoice_id = $conn->insert_id;

$itemStmt = $conn->prepare("INSERT INTO invoice_items (invoice_id, product_id, quantity, price_per_item, subtotal, description, warranty_period) VALUES (?, ?, ?, ?, ?, ?, ?)");
$updateStockStmt = $conn->prepare("UPDATE products SET stock = stock - ? WHERE id = ?");

$lowStockRows = [];
$lowStockItemsHTML = "";

foreach ($validItems as $i) {
    $pid = (int)$product_ids[$i];
    $qty = (float)$quantities[$i];
    $price = (float)$prices[$i];
    $sub = (float)$subtotals[$i];
    $desc = $descriptions[$i] ?? '';
    $warranty = $warranties[$i] ?? '';

    $itemStmt->bind_param("iiiddss", $invoice_id, $pid, $qty, $price, $sub, $desc, $warranty);
    $itemStmt->execute();

    $updateStockStmt->bind_param("ii", $qty, $pid);
    $updateStockStmt->execute();

    $productResult = $conn->prepare("SELECT * FROM products WHERE id = ?");
    $productResult->bind_param("i", $pid);
    $productResult->execute();
    $product = $productResult->get_result()->fetch_assoc();

    if ($product && $product['stock'] < $product['low_stock_threshold']) {
        $checkStmt = $conn->prepare("SELECT id FROM low_stock_notifications WHERE product_id = ? AND resolved = 0");
        $checkStmt->bind_param("i", $pid);
        $checkStmt->execute();
        $checkResult = $checkStmt->get_result();

        if ($checkResult->num_rows === 0) {
            $logStmt = $conn->prepare("INSERT INTO low_stock_notifications (product_id, product_name, model, stock_quantity, threshold) VALUES (?, ?, ?, ?, ?)");
            $logStmt->bind_param("issii", $pid, $product['name'], $product['model'], $product['stock'], $product['low_stock_threshold']);
            $logStmt->execute();

            $lowStockRows[] = $product;
            $lowStockItemsHTML .= "
                <tr>
                    <td>{$product['name']}</td>
                    <td>{$product['model']}</td>
                    <td>{$product['stock']}</td>
                    <td>{$product['low_stock_threshold']}</td>
                </tr>";
        }
    }
}

// Admin/Manager emails
$emails = [];
$userResult = $conn->query("SELECT email FROM users WHERE role IN ('Admin', 'Manager')");
while ($row = $userResult->fetch_assoc()) {
    $emails[] = $row['email'];
}

// Send email if low stock found
if (!empty($lowStockRows) && !empty($emails)) {
    $mail = new PHPMailer(true);
    try {
        $mail->isSMTP();
        $mail->Host = 'smtp.gmail.com';
        $mail->SMTPAuth = true;
        $mail->Username = 'kasikeb866@gmail.com'; // Use your email
        $mail->Password = 'yzytebjmceijrkcw';     // App password
        $mail->SMTPSecure = 'tls';
        $mail->Port = 587;

        $mail->setFrom('noreply@salestracker.com', 'Sales Tracker');
        foreach ($emails as $email) {
            $mail->addAddress($email);
        }

        $mail->isHTML(true);
        $mail->Subject = '⚠️ Real-Time Low Stock Alert';
        $mail->Body = "
            <h2>🚨 Low Stock Alert</h2>
            <p>The following products are below threshold:</p>
            <table border='1' cellpadding='8' cellspacing='0' style='border-collapse: collapse; font-family: Arial, sans-serif;'>
                <thead style='background-color: #f8f8f8;'>
                    <tr>
                        <th>Product Name</th>
                        <th>Model</th>
                        <th>Stock Qty</th>
                        <th>Threshold</th>
                    </tr>
                </thead>
                <tbody>
                    $lowStockItemsHTML
                </tbody>
            </table>
            <br><p><strong>Sales Tracker System</strong></p>
        ";
        $mail->send();
    } catch (Exception $e) {
        error_log("Email error: " . $mail->ErrorInfo);
    }
}

$conn->close();

// Show success message with optional skipped warning
if (!empty($skippedProducts)) {
    $_SESSION['success'] = "✅ Invoice saved. Some items skipped due to low stock.";
} else {
    $_SESSION['success'] = "✅ Invoice saved, stock updated, and alert sent if needed.";
}
header("Location: sales_dashboard.php");
exit;
