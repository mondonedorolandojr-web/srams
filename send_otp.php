<?php
session_start();
include 'db.php';

// Load PHPMailer
use PHPMailer\PHPMailer\PHPMailer;
use PHPMailer\PHPMailer\Exception;

require 'PHPMailer-master/src/Exception.php';
require 'PHPMailer-master/src/PHPMailer.php';
require 'PHPMailer-master/src/SMTP.php';

if (!isset($_SESSION['reset_email'])) {
    header("Location: forgot_password.php");
    exit();
}

$email = $_SESSION['reset_email'];

// Generate OTP
$otp = rand(100000, 999999);
$expires_at = date("Y-m-d H:i:s", time() + 300);

// Delete old OTP
$pdo->prepare("DELETE FROM otp_codes WHERE email = ?")->execute([$email]);

// Insert OTP
$stmt = $pdo->prepare("INSERT INTO otp_codes (email, otp, expires_at) VALUES (?, ?, ?)");
$stmt->execute([$email, $otp, $expires_at]);

$mail = new PHPMailer(true);

try {
    $mail->isSMTP();
    $mail->Host       = 'smtp.gmail.com';
    $mail->SMTPAuth   = true;
    $mail->Username   = 'junmondonedo114@gmail.com';
    $mail->Password   = 'aymhuymvzpidnjha'; // FIXED (no space)
    $mail->SMTPSecure = 'ssl';
    $mail->Port       = 465;

    $mail->setFrom('junmondonedo114@gmail.com', 'Gadget Store');
    $mail->addAddress($email);

    $mail->isHTML(true);
    $mail->Subject = "Your OTP Code";
    $mail->Body = "
        <h3>Your OTP Code</h3>
        <p>Your OTP is: <b>$otp</b></p>
        <p>This code expires in 5 minutes.</p>
    ";

    $mail->send();
    header("Location: verify_otp.php");
    exit();
} catch (Exception $e) {
    echo "Email Error: {$mail->ErrorInfo}";
}
