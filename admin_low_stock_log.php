<?php
include 'db.php';
$result = $conn->query("SELECT * FROM low_stock_notifications ORDER BY notified_at DESC");
?>

<!DOCTYPE html>
<html>
<head>
    <title>Low Stock Notifications</title>
    <style>
        table { border-collapse: collapse; width: 100%; font-family: Arial; }
        th, td { border: 1px solid #ccc; padding: 8px; text-align: center; }
        th { background-color: #f4f4f4; }
        .resolved { background-color: #d4edda; }
        .unresolved { background-color: #f8d7da; }
        button { padding: 6px 12px; }
    </style>
</head>
<body>
    <h2>📦 Low Stock Notifications</h2>
    <table>
        <thead>
            <tr>
                <th>Product</th>
                <th>Model</th>
                <th>Stock</th>
                <th>Threshold</th>
                <th>Time</th>
                <th>Status</th>
                <th>Action</th>
            </tr>
        </thead>
        <tbody>
        <?php while($row = $result->fetch_assoc()): ?>
            <tr class="<?= $row['resolved'] ? 'resolved' : 'unresolved' ?>">
                <td><?= $row['product_name'] ?></td>
                <td><?= $row['model'] ?></td>
                <td><?= $row['stock_quantity'] ?></td>
                <td><?= $row['threshold'] ?></td>
                <td><?= $row['notified_at'] ?></td>
                <td><?= $row['resolved'] ? '✅ Resolved' : '❗ Pending' ?></td>
                <td>
                    <?php if (!$row['resolved']): ?>
                        <form method="POST" action="resolve_low_stock.php" style="display:inline;">
                            <input type="hidden" name="id" value="<?= $row['id'] ?>">
                            <button type="submit" onclick="return confirm('Mark as resolved?')">Mark as Restocked</button>
                        </form>
                    <?php else: ?>
                        ✔
                    <?php endif; ?>
                </td>
            </tr>
        <?php endwhile; ?>
        </tbody>
    </table>
</body>
</html>
