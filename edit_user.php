<?php
session_start();
require 'db.php';

if (!isset($_SESSION['role']) || $_SESSION['role'] !== 'admin') {
  echo "❌ Access denied.";
  exit;
}

if (!isset($_GET['id'])) {
  echo "❌ User ID missing.";
  exit;
}

$userId = intval($_GET['id']);
$success = '';
$error = '';

// Handle form submission
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
  $newRole = $_POST['role'];

  $stmt = $conn->prepare("UPDATE users SET role = ? WHERE id = ?");
  $stmt->bind_param("si", $newRole, $userId);

  if ($stmt->execute()) {
    $success = "✅ Role updated successfully.";
  } else {
    $error = "❌ Failed to update role.";
  }
}

// Fetch user
$stmt = $conn->prepare("SELECT username, role FROM users WHERE id = ?");
$stmt->bind_param("i", $userId);
$stmt->execute();
$result = $stmt->get_result();
$user = $result->fetch_assoc();

if (!$user) {
  echo "❌ User not found.";
  exit;
}
?>

<!DOCTYPE html>
<html>
<head>
  <title>Edit User Role</title>
</head>
<body>
  <h3>Edit Role for <?= ucfirst($user['username']); ?></h3>

  <?php if ($success) echo "<p style='color: green;'>$success</p>"; ?>
  <?php if ($error) echo "<p style='color: red;'>$error</p>"; ?>

  <form method="POST">
    <label for="role">Select New Role:</label><br>
    <select name="role" required>
      <option value="admin" <?= $user['role'] === 'admin' ? 'selected' : '' ?>>Admin</option>
      <option value="salesperson" <?= $user['role'] === 'salesperson' ? 'selected' : '' ?>>Salesperson</option>
      <option value="manager" <?= $user['role'] === 'manager' ? 'selected' : '' ?>>Manager</option>
    </select><br><br>
    <button type="submit">Update Role</button>
  </form>

  <p><a href="fetch_users.php">← Back to User Management</a></p>
</body>
</html>
