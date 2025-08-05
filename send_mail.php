<?php
use PHPMailer\PHPMailer\PHPMailer;
use PHPMailer\PHPMailer\Exception;

require 'PHPMailer/PHPMailer.php';
require 'PHPMailer/SMTP.php';
require 'PHPMailer/Exception.php';

$mail = new PHPMailer(true);

try {
    // SMTP settings
    $mail->isSMTP();
    $mail->Host       = 'smtp.gmail.com';
    $mail->SMTPAuth   = true;
    $mail->Username   = 'kasikeb866@gmail.com';         // your Gmail address
    $mail->Password   = 'yzytebjmceijrkcw';           // Gmail App Password
    $mail->SMTPSecure = 'tls';
    $mail->Port       = 587;

    // Sender and recipient
    $mail->setFrom('yourgmail@gmail.com', 'Sales Tracker');
    $mail->addAddress('receiver@example.com', 'User');

    // Content
    $mail->isHTML(true);
    $mail->Subject = 'Password Reset Link';
    $mail->Body    = 'Click <a href="http://localhost/sales-tracker-system/reset_password.php?token=exampletoken">here</a> to reset your password.';
    
    $mail->send();
    echo '✅ Email has been sent';
} catch (Exception $e) {
    echo "❌ Email could not be sent. Mailer Error: {$mail->ErrorInfo}";
}
?>
