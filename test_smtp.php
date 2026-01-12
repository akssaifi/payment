<?php
// test_smtp.php - Test SMTP connection
require_once 'config.php';
require_once 'PHPMailer/src/PHPMailer.php';
require_once 'PHPMailer/src/SMTP.php';
require_once 'PHPMailer/src/Exception.php';

use PHPMailer\PHPMailer\PHPMailer;
use PHPMailer\PHPMailer\SMTP;
use PHPMailer\PHPMailer\Exception;

echo "<h2>Testing SMTP Connection</h2>";

try {
    $mail = new PHPMailer(true);
    
    // Enable verbose debug output
    $mail->SMTPDebug = SMTP::DEBUG_SERVER;
    $mail->Debugoutput = function($str, $level) {
        echo "<div style='background:#f0f0f0;padding:5px;margin:2px;font-family:monospace;'>$str</div>";
    };
    
    $mail->isSMTP();
    $mail->Host       = SMTP_HOST;
    $mail->SMTPAuth   = true;
    $mail->Username   = SMTP_USER;
    $mail->Password   = SMTP_PASS;
    $mail->SMTPSecure = SMTP_SECURE;
    $mail->Port       = SMTP_PORT;
    
    echo "<p>Attempting to connect to: " . SMTP_HOST . ":" . SMTP_PORT . "</p>";
    echo "<p>Username: " . SMTP_USER . "</p>";
    
    // Test connection
    if (!$mail->smtpConnect()) {
        echo "<p style='color:red;'><strong>Connection failed!</strong></p>";
    } else {
        echo "<p style='color:green;'><strong>Connection successful!</strong></p>";
        $mail->smtpClose();
        
        // Try to send a test email
        $mail->clearAddresses();
        $mail->setFrom(SMTP_USER, 'Test Sender');
        $mail->addAddress(SMTP_USER); // Send to yourself
        $mail->Subject = 'SMTP Test Email';
        $mail->Body = 'This is a test email from SMTP testing script.';
        
        if ($mail->send()) {
            echo "<p style='color:green;'><strong>Test email sent successfully!</strong></p>";
        } else {
            echo "<p style='color:red;'><strong>Failed to send test email: </strong>" . $mail->ErrorInfo . "</p>";
        }
    }
    
} catch (Exception $e) {
    echo "<p style='color:red;'><strong>Exception: </strong>" . $e->getMessage() . "</p>";
}