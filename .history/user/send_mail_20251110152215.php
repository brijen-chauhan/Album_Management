<?php
use PHPMailer\PHPMailer\PHPMailer;
use PHPMailer\PHPMailer\Exception;

require 'D:\xampp\htdocs\Album_Management\vendor/autoload.php';

function sendNotification($toEmail, $toName, $albumName, $senderName) {
    $mail = new PHPMailer(true);

    try {
        // Server settings
        $mail->isSMTP();
        $mail->Host       = 'smtp.gmail.com';
        $mail->SMTPAuth   = true;
        $mail->Username   = 'psparmar2005@gmail.com';     // your Gmail
        $mail->Password   = 'your-app-password';        // Gmail App Password (not your normal password)
        $mail->SMTPSecure = PHPMailer::ENCRYPTION_STARTTLS;
        $mail->Port       = 587;

        // Recipients
        $mail->setFrom('psparmar2005@gmail.com', $senderName);
        $mail->addAddress($toEmail, $toName);

        // Content
        $mail->isHTML(true);
        $mail->Subject = "New Album Shared with You!";
        $mail->Body    = "
            <h3>Hello $toName,</h3>
            <p><strong>$senderName</strong> just shared a new album with you:</p>
            <p>📸 <strong>$albumName</strong></p>
            <p><a href='https://yourwebsite.com/albums/$albumName'>Click here to view it</a></p>
            <br><small>This is an automated message.</small>
        ";

        $mail->send();
        return true;
    } catch (Exception $e) {
        error_log("Mail Error: {$mail->ErrorInfo}");
        return false;
    }
}
