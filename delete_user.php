<?php
session_start();
require 'db.php';

if (!isset($_SESSION['role']) || $_SESSION['role'] !== 'admin') {
  echo "❌ Access denied.";
  exit;
}

if (!isset($_GET['id'])) {
  echo "❌ User ID is missing.";
  exit;
}

$userId = intval($_GET['id']);

$stmt = $conn->prepare("DELETE FROM users WHERE id = ?");
$stmt->bind_param("i", $userId);

if ($stmt->execute()) {
  header("Location: fetch_users.php?msg=deleted");
  exit;
} else {
  echo "❌ Failed to delete user.";
}
?>
