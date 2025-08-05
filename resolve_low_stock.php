<?php
include 'db.php';

if ($_SERVER['REQUEST_METHOD'] === 'POST' && isset($_POST['id'])) {
    $id = (int) $_POST['id'];

    // Check if alert exists and is unresolved
    $check = $conn->prepare("SELECT * FROM low_stock_notifications WHERE id = ? AND resolved = 0");
    $check->bind_param("i", $id);
    $check->execute();
    $result = $check->get_result();

    if ($result->num_rows > 0) {
        // Update only if unresolved
        $stmt = $conn->prepare("UPDATE low_stock_notifications SET resolved = 1, resolved_at = NOW() WHERE id = ?");
        $stmt->bind_param("i", $id);
        $stmt->execute();
    }
}

header("Location: admin_low_stock_log.php");
exit;
?>

