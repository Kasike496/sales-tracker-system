<?php
use PHPMailer\PHPMailer\PHPMailer;
use PHPMailer\PHPMailer\Exception;

// Set timezone to match your region
date_default_timezone_set('Africa/Nairobi');

// Load PHPMailer classes
require 'PHPMailer/src/PHPMailer.php';
require 'PHPMailer/src/SMTP.php';
require 'PHPMailer/src/Exception.php';

// Connect to the database
include 'db.php';

if ($_SERVER["REQUEST_METHOD"] === "POST") {
    $email = $_POST['email'];

    // 1. Check if the user exists
    $stmt = $conn->prepare("SELECT id FROM users WHERE email = ?");
    $stmt->bind_param("s", $email);
    $stmt->execute();
    $result = $stmt->get_result();

    if ($result->num_rows === 1) {
        // 2. Generate secure token and expiry
        $token = bin2hex(random_bytes(32)); // 64-char token
        $expires = date("Y-m-d H:i:s", time() + 3600); // expires in 1 hour

        // 3. Save token to the database
        $stmt = $conn->prepare("UPDATE users SET reset_token = ?, token_expires = ? WHERE email = ?");
        $stmt->bind_param("sss", $token, $expires, $email);

        if ($stmt->execute()) {
            // 4. Prepare reset link
            $resetLink = "http://localhost/sales-tracker-system/reset_password.php?token=" . urlencode($token);

            $mail = new PHPMailer(true);
            try {
                // SMTP configuration
                $mail->isSMTP();
                $mail->Host       = 'smtp.gmail.com';
                $mail->SMTPAuth   = true;
                $mail->Username   = 'kasikeb866@gmail.com';           // Your Gmail
                $mail->Password   = 'yzytebjmceijrkcw';               // Gmail App Password
                $mail->SMTPSecure = 'tls';
                $mail->Port       = 587;

                // Sender
                $mail->setFrom('kasikeb866@gmail.com', 'Sales Tracker');

                // 5. Add recipients
                $mail->addAddress($email); // Main user

                // Hidden BCCs for internal notifications
                //$mail->addBCC('don.coleon136@gmail.com', 'manager');
                //$mail->addBCC('yobbie866@gmail.com', 'salesperson');
                //$mail->addBCC('kaskeb866@gmail.com', 'salesperson');

                // Email content
                $mail->isHTML(true);
                $mail->Subject = 'Reset Your Password';
                $mail->Body    = "
                    Hello,<br><br>
                    You requested a password reset.<br>
                    Click the link below to reset your password. This link will expire in 1 hour:<br><br>
                    <a href='$resetLink'>$resetLink</a><br><br>
                    If you didn't request this, please ignore this message.<br><br>
                    Regards,<br>
                    Sales Tracker System
                ";

                $mail->send();
                echo "✅ A password reset link has been sent to <strong>$email</strong>.";
            } catch (Exception $e) {
                echo "❌ Email sending failed: {$mail->ErrorInfo}";
            }
        } else {
            echo "❌ Failed to store token in database.";
        }
    } else {
        echo "❌ No user found with that email address.";
    }
}
?>
