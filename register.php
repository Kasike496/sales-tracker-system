<?php
include 'db.php';

$username = $_POST['username'];
$email = $_POST['email'];
$password = password_hash($_POST['password'], PASSWORD_DEFAULT);
$role = $_POST['role'];

// Check if admin already exists
if ($role === 'admin') {
  $check = $conn->query("SELECT id FROM users WHERE role = 'admin' LIMIT 1");
  if ($check->num_rows > 0) {
    echo "❌ Admin already exists.";
    exit;
  }
}

// Check if manager already exists
if ($role === 'manager') {
  $check = $conn->query("SELECT id FROM users WHERE role = 'manager' LIMIT 1");
  if ($check->num_rows > 0) {
    echo "❌ Manager already exists.";
    exit;
  }
}

// Register user
$sql = "INSERT INTO users (username, email, password, role) VALUES (?, ?, ?, ?)";
$stmt = $conn->prepare($sql);
$stmt->bind_param("ssss", $username, $email, $password, $role);

if ($stmt->execute()) {
  echo "✅ Registration successful. <a href='../login.html'>Login here</a>";
} else {
  echo "❌ Error: " . $stmt->error;
}
$conn->close();
?>

