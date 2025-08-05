<?php
include 'db.php';

$token = $_POST['token'];
$new_password = password_hash($_POST['new_password'], PASSWORD_DEFAULT);

// Verify token again
$stmt = $conn->prepare("UPDATE users SET password = ?, reset_token = NULL, token_expires = NULL WHERE reset_token = ?");
$stmt->bind_param("ss", $new_password, $token);
$stmt->execute();

if ($stmt->affected_rows > 0) {
    echo "✅ Password has been reset. <a href='../login.html'>Login here</a>";
} else {
    echo "❌ Failed to reset password. Token may be invalid or expired.";
}
$conn->close();
?>
