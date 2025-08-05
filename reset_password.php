<?php
include 'php/db.php';

$token = $_GET['token'];
$stmt = $conn->prepare("SELECT id FROM users WHERE reset_token = ? AND token_expires > NOW()");
$stmt->bind_param("s", $token);
$stmt->execute();
$result = $stmt->get_result();
?>

<!DOCTYPE html>
<html lang="en">
<head>
  <meta charset="UTF-8">
  <title>Reset Password</title>
  <link rel="stylesheet" href="css/style.css">
</head>
<body>

<?php
if ($result->num_rows === 1):
?>
  <div class="auth-container">
    <h2>Reset Your Password</h2>
    <form action="php/update_password.php" method="POST">
      <input type="hidden" name="token" value="<?php echo htmlspecialchars($token); ?>">
      <input type="password" name="new_password" placeholder="New Password" required>
      <button type="submit">Reset Password</button>
    </form>
  </div>
<?php else: ?>
  <div class="auth-container">
    <h2>Reset Link Invalid</h2>
    <p>❌ This link is invalid or has expired.</p>
    <p><a href="forgot_password.html">Try again</a></p>
  </div>
<?php endif; ?>

</body>
</html>

