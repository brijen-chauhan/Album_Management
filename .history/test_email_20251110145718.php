<?php
// PHPMailer Test File
// Save as: test_email.php in Album_Management folder


use PHPMailer\PHPMailer\PHPMailer;
use PHPMailer\PHPMailer\Exception;

require 'http://localhost/Album_Management/PHPMailer-FE_v4.11/src/Exception.php';
require 'http://localhost/Album_Management/PHPMailer-FE_v4.11/src/PHPMailer.php';
require 'http://localhost/Album_Management/PHPMailer-FE_v4.11/src/SMTP.php';

$mail = new PHPMailer(true);



// SMTP Configuration
$mail->IsSMTP();
$mail->Host = 'smtp.gmail.com';
$mail->SMTPAuth = true;
$mail->Username = 'psparmar2005@gmail.com';     // ⚠️ CHANGE THIS
$mail->Password = 'unidgcastgecejca';        // ⚠️ CHANGE THIS (16-char app password)
$mail->SMTPSecure = 'tls';
$mail->Port = 587;
$mail->SMTPDebug = 2; // Shows detailed debug info

// Email settings
$mail->setFrom('your-email@gmail.com', 'Test Sender');
$mail->AddAddress('', 'Test Receiver');  // ⚠️ CHANGE THIS

$mail->IsHTML(true);
$mail->Subject = 'PHPMailer Test Email';
$mail->Body = '
<html>
<body style="font-family: Arial; padding: 20px;">
    <h1 style="color: green;">✅ Success!</h1>
    <p>PHPMailer is working correctly!</p>
    <p>Your Album Management email system is ready.</p>
</body>
</html>
';
$mail->AltBody = 'PHPMailer test successful!';

// Try to send
if($mail->Send()) {
    echo '<div style="background: #d4edda; color: #155724; padding: 20px; border-radius: 5px; margin: 20px; font-family: Arial;">';
    echo '<h2>✅ Email Sent Successfully!</h2>';
    echo '<p>Check the inbox of the receiver email address.</p>';
    echo '<p><strong>Next step:</strong> You can now use the main photo sharing system!</p>';
    echo '</div>';
} else {
    echo '<div style="background: #f8d7da; color: #721c24; padding: 20px; border-radius: 5px; margin: 20px; font-family: Arial;">';
    echo '<h2>❌ Email Failed to Send</h2>';
    echo '<p><strong>Error:</strong> ' . $mail->ErrorInfo . '</p>';
    echo '<p><strong>Common fixes:</strong></p>';
    echo '<ul>';
    echo '<li>Make sure you are using Gmail App Password (not regular password)</li>';
    echo '<li>Enable 2-Step Verification on your Google account</li>';
    echo '<li>Remove any spaces from the app password</li>';
    echo '<li>Check that XAMPP Apache is running</li>';
    echo '</ul>';
    echo '</div>';
}
?>