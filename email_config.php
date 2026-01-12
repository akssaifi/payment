<?php
// Email Configuration for Production
// Include PHPMailer
require_once 'PHPMailer/src/PHPMailer.php';
require_once 'PHPMailer/src/SMTP.php';
require_once 'PHPMailer/src/Exception.php';

use PHPMailer\PHPMailer\PHPMailer;
use PHPMailer\PHPMailer\SMTP;
use PHPMailer\PHPMailer\Exception;

/**
 * Send email using PHPMailer
 * @param string $to Recipient email address
 * @param string $subject Email subject
 * @param string $body Email HTML body
 * @param string $replyTo Reply-to email address (optional)
 * @param string $replyName Reply-to name (optional)
 * @return bool True if email sent successfully, false otherwise
 */
function sendEmail($to, $subject, $body, $replyTo = '', $replyName = '') {
    global $conn;
    
    // Get settings from database
    $settings = getSettings($conn);
    $site_name = $settings['site_name'] ?? 'Prep with Daljeet';
    
    try {
        $mail = new PHPMailer(true);
        
        // Server settings
        $mail->isSMTP();
        $mail->Host       = defined('SMTP_HOST') ? SMTP_HOST : 'smtp.hostinger.com';
        $mail->SMTPAuth   = true;
        $mail->Username   = defined('SMTP_USER') ? SMTP_USER : 'prep@prepwithdaljeet.com';
        $mail->Password   = defined('SMTP_PASS') ? SMTP_PASS : 'W7*@NZ[wl@';
        $mail->SMTPSecure = defined('SMTP_SECURE') ? SMTP_SECURE : PHPMailer::ENCRYPTION_SMTPS;
        $mail->Port       = defined('SMTP_PORT') ? SMTP_PORT : 465;
        
        // Recipients
        $mail->setFrom(defined('SMTP_USER') ? SMTP_USER : 'prep@prepwithdaljeet.com', $site_name);
        $mail->addAddress($to);
        
        if (!empty($replyTo)) {
            $mail->addReplyTo($replyTo, $replyName);
        }
        
        // Content
        $mail->isHTML(true);
        $mail->Subject = $subject;
        $mail->Body    = $body;
        
        $mail->send();
        return true;
    } catch (Exception $e) {
        error_log("Message could not be sent. Mailer Error: {$mail->ErrorInfo}");
        return false;
    }
}

/**
 * Send payment success emails to both user and admin
 * @param array $transaction Transaction details
 * @param mysqli $conn Database connection
 * @return bool True if emails sent successfully, false otherwise
 */
function sendPaymentSuccessEmails($transaction, $conn) {
    $settings = getSettings($conn);
    
    $user_email = $transaction['user_email'];
    $user_name = $transaction['user_name'];
    $item_name = $transaction['item_name'];
    $amount = $transaction['amount'];
    $order_id = $transaction['order_id'];
    $user_phone = $transaction['user_phone'] ?? '';
    
    // Get admin email
    $admin_settings = getSettings($conn);
    $admin_email = $admin_settings['email'] ?? 'info@prepwithdaljeet.com';
    
    // Prepare user email content
    $user_subject = "Thank you for your purchase - Order #{$order_id}";
    $user_message = "
    <!DOCTYPE html>
    <html>
    <head>
        <style>
            body { font-family: 'Inter', Arial, sans-serif; line-height: 1.6; color: #2C3E50; }
            .container { max-width: 600px; margin: 0 auto; padding: 20px; }
            .header { background: linear-gradient(135deg, #D4AF37, #FFD700); color: white; padding: 20px; border-radius: 8px 8px 0 0; text-align: center; }
            .content { background: #f8f9fa; padding: 20px; border-radius: 0 0 8px 8px; }
            .order-details { background: white; padding: 15px; border-left: 4px solid #D4AF37; margin: 20px 0; }
            .info-table { width: 100%; border-collapse: collapse; margin: 20px 0; }
            .info-table td { padding: 12px; border-bottom: 1px solid #dee2e6; }
            .info-table td:first-child { font-weight: bold; color: #D4AF37; width: 30%; }
            .footer { text-align: center; margin-top: 30px; color: #6c757d; font-size: 14px; }
            .btn { display: inline-block; background: linear-gradient(135deg, #D4AF37, #FFD700); color: white; padding: 12px 30px; text-decoration: none; border-radius: 8px; margin: 10px 0; }
        </style>
    </head>
    <body>
        <div class='container'>
            <div class='header'>
                <h2 style='margin: 0; color: white;'>Thank You for Your Purchase</h2>
                <p style='margin: 5px 0 0 0; opacity: 0.9;'>{$settings['site_name']}</p>
            </div>
            <div class='content'>
                <p>Dear <strong>{$user_name}</strong>,</p>
                <p>We are pleased to inform you that your payment has been processed successfully.</p>
                
                <div class='order-details'>
                    <h4 style='margin-top: 0; color: #D4AF37;'>Order Details:</h4>
                    <table class='info-table'>
                        <tr>
                            <td>Order ID:</td>
                            <td>{$order_id}</td>
                        </tr>
                        <tr>
                            <td>Item Purchased:</td>
                            <td>{$item_name}</td>
                        </tr>
                        <tr>
                            <td>Amount Paid:</td>
                            <td>₹" . number_format($amount, 2) . "</td>
                        </tr>
                        <tr>
                            <td>Payment Status:</td>
                            <td><span style='color: green; font-weight: bold;'>SUCCESS</span></td>
                        </tr>
                        <tr>
                            <td>Transaction Date:</td>
                            <td>" . date('F j, Y, g:i a') . "</td>
                        </tr>
                    </table>
                </div>
                
                <p>If you purchased a downloadable material, you can now access it from your account dashboard.</p>
                <p>If you purchased access to a subject/module, your access has been activated immediately.</p>
                
                <p>Thank you for choosing <strong>{$settings['site_name']}</strong>. If you have any questions, please feel free to contact us.</p>
                
                <div class='footer'>
                    <p>Best regards,<br>
                    <strong>{$settings['site_name']} Team</strong></p>
                    <p style='font-size: 12px; color: #6c757d;'>
                        Phone: {$admin_settings['primary_phone']}<br>
                        Email: {$admin_settings['email']}
                    </p>
                    <p>This message was sent from the payment system on {$settings['site_name']} website.</p>
                </div>
            </div>
        </div>
    </body>
    </html>
    ";
    
    // Send email to user
    $email_sent_to_user = sendEmail($user_email, $user_subject, $user_message, $admin_email, $settings['site_name']);

    // Prepare admin email content
    $admin_subject = "New Payment Received - Order #{$order_id}";
    $admin_message = "
    <!DOCTYPE html>
    <html>
    <head>
        <style>
            body { font-family: 'Inter', Arial, sans-serif; line-height: 1.6; color: #2C3E50; }
            .container { max-width: 600px; margin: 0 auto; padding: 20px; }
            .header { background: linear-gradient(135deg, #D4AF37, #FFD700); color: white; padding: 20px; border-radius: 8px 8px 0 0; text-align: center; }
            .content { background: #f8f9fa; padding: 20px; border-radius: 0 0 8px 8px; }
            .payment-details { background: white; padding: 15px; border-left: 4px solid #D4AF37; margin: 20px 0; }
            .info-table { width: 100%; border-collapse: collapse; margin: 20px 0; }
            .info-table td { padding: 12px; border-bottom: 1px solid #dee2e6; }
            .info-table td:first-child { font-weight: bold; color: #D4AF37; width: 30%; }
            .footer { text-align: center; margin-top: 30px; color: #6c757d; font-size: 14px; }
        </style>
    </head>
    <body>
        <div class='container'>
            <div class='header'>
                <h2 style='margin: 0; color: white;'>New Payment Received</h2>
                <p style='margin: 5px 0 0 0; opacity: 0.9;'>{$settings['site_name']} Admin</p>
            </div>
            <div class='content'>
                <p>Dear Admin,</p>
                <p>A new payment has been received on your platform.</p>
                
                <div class='payment-details'>
                    <h4 style='margin-top: 0; color: #D4AF37;'>Payment Details:</h4>
                    <table class='info-table'>
                        <tr>
                            <td>Order ID:</td>
                            <td>{$order_id}</td>
                        </tr>
                        <tr>
                            <td>Customer Name:</td>
                            <td>{$user_name}</td>
                        </tr>
                        <tr>
                            <td>Customer Email:</td>
                            <td>{$user_email}</td>
                        </tr>
                        <tr>
                            <td>Customer Phone:</td>
                            <td>{$user_phone}</td>
                        </tr>
                        <tr>
                            <td>Item Purchased:</td>
                            <td>{$item_name}</td>
                        </tr>
                        <tr>
                            <td>Amount:</td>
                            <td>₹" . number_format($amount, 2) . "</td>
                        </tr>
                        <tr>
                            <td>Payment Status:</td>
                            <td><span style='color: green; font-weight: bold;'>SUCCESS</span></td>
                        </tr>
                        <tr>
                            <td>Transaction Date:</td>
                            <td>" . date('F j, Y, g:i a') . "</td>
                        </tr>
                    </table>
                </div>
                
                <p>Please review this transaction in your admin panel.</p>
                
                <div class='footer'>
                    <p>This message was sent from the payment system on {$settings['site_name']} website.</p>
                    <p>Received at: " . date('F j, Y, g:i a') . "</p>
                </div>
            </div>
        </div>
    </body>
    </html>
    ";
    
    // Send email to admin
    $email_sent_to_admin = sendEmail($admin_email, $admin_subject, $admin_message, $user_email, $user_name);
    
    // Return true if at least one email was sent successfully
    return $email_sent_to_user || $email_sent_to_admin;
}

/**
 * Test email function
 * @param string $to Email address to send test to
 * @return bool True if test email sent successfully, false otherwise
 */
function sendTestEmail($to) {
    global $conn;
    
    $settings = getSettings($conn);
    $site_name = $settings['site_name'] ?? 'Prep with Daljeet';
    
    $subject = "Test Email - " . $site_name;
    $body = "
    <!DOCTYPE html>
    <html>
    <head>
        <style>
            body { font-family: 'Inter', Arial, sans-serif; line-height: 1.6; color: #2C3E50; }
            .container { max-width: 600px; margin: 0 auto; padding: 20px; }
            .header { background: linear-gradient(135deg, #D4AF37, #FFD700); color: white; padding: 20px; border-radius: 8px 8px 0 0; text-align: center; }
            .content { background: #f8f9fa; padding: 20px; border-radius: 0 0 8px 8px; }
            .footer { text-align: center; margin-top: 30px; color: #6c757d; font-size: 14px; }
        </style>
    </head>
    <body>
        <div class='container'>
            <div class='header'>
                <h2 style='margin: 0; color: white;'>Email Configuration Test</h2>
                <p style='margin: 5px 0 0 0; opacity: 0.9;'>{$site_name}</p>
            </div>
            <div class='content'>
                <p>Hello,</p>
                <p>This is a test email to verify that your email configuration is working properly.</p>
                <p>If you received this email, your SMTP settings are correctly configured.</p>
                
                <div class='footer'>
                    <p>Sent from: {$site_name}</p>
                    <p>Time: " . date('F j, Y, g:i a') . "</p>
                </div>
            </div>
        </div>
    </body>
    </html>
    ";
    
    return sendEmail($to, $subject, $body);
}
?>