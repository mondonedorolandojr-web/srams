<?php

use PHPMailer\PHPMailer\PHPMailer;
use PHPMailer\PHPMailer\Exception;

// Load PHPMailer classes
require __DIR__ . '/PHPMailer-master/src/PHPMailer.php';
require __DIR__ . '/PHPMailer-master/src/Exception.php';
require __DIR__ . '/PHPMailer-master/src/SMTP.php';

function sendResetEmail($email, $resetLink)
{
    $mail = new PHPMailer(true);

    try {
        // SMTP SETTINGS
        $mail->isSMTP();
        $mail->Host       = 'smtp.gmail.com';
        $mail->SMTPAuth   = true;
        $mail->Username   = 'junmondonedo114@gmail.com';
        $mail->Password   = 'aymhuymvzpidnjha';   // Gmail App Password
        $mail->SMTPSecure = PHPMailer::ENCRYPTION_STARTTLS;
        $mail->Port       = 587;

        // EMAIL SETTINGS
        $mail->setFrom('junmondonedo114@gmail.com', 'srams_postgres');
        $mail->addAddress($email);

        $mail->isHTML(true);
        $mail->Subject = 'Password Reset Request';
        $mail->Body    = "
            Click the link to reset your password:<br><br>
            <a href='$resetLink' style='font-size:16px; color:blue;'>Reset Password</a>
            <br><br>
            If you didn’t request this, you can ignore this message.
        ";

        $mail->send();
        return true;
    } catch (Exception $e) {
        error_log("MAILER ERROR: " . $mail->ErrorInfo);
        return false;
    }
}
