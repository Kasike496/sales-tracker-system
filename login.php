<?php
session_start();
include 'db.php';

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $username = trim($_POST['username']);
    $password = $_POST['password'];

    $sql = "SELECT * FROM users WHERE username = ?";
    $stmt = $conn->prepare($sql);

    if (!$stmt) {
        $_SESSION['error'] = "Database error: " . $conn->error;
        header("Location: ../login.html");
        exit;
    }

    $stmt->bind_param("s", $username);
    $stmt->execute();
    $result = $stmt->get_result();

    if ($user = $result->fetch_assoc()) {
        if (password_verify($password, $user['password'])) {
            // Set session variables
            $_SESSION['user_id'] = $user['id'];
            $_SESSION['username'] = $user['username'];
            $_SESSION['role'] = $user['role'];

            // Redirect based on role
            switch ($user['role']) {
                case 'admin':
                    header("Location: admin_dashboard.php");
                    break;
                case 'salesperson':
                    header("Location: sales_dashboard.php");
                    break;
                case 'manager':
                    header("Location: manager_dashboard.php");
                    break;
                default:
                    $_SESSION['error'] = "❌ Unknown user role.";
                    header("Location: ../login.html");
            }
            exit;
        } else {
            $_SESSION['error'] = "❌ Invalid password.";
            header("Location: ../login.html");
            exit;
        }
    } else {
        $_SESSION['error'] = "❌ No user found with that username.";
        header("Location: ../login.html");
        exit;
    }

    $stmt->close();
    $conn->close();
} else {
    header("Location: ../login.html");
    exit;
}
?>
