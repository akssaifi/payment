<?php
// process_newsletter.php

// Start session and set headers first
session_start();
ob_start(); // Start output buffering to prevent any stray output

// Set JSON header
header('Content-Type: application/json');

// Check if it's a valid newsletter request
if ($_SERVER['REQUEST_METHOD'] !== 'POST' || !isset($_POST['action']) || $_POST['action'] !== 'newsletter_subscribe') {
    echo json_encode(['success' => false, 'message' => 'Invalid request']);
    exit;
}

// Include required files
require_once 'config.php';

// Include PHPMailer files
require_once 'PHPMailer/src/PHPMailer.php';
require_once 'PHPMailer/src/SMTP.php';
require_once 'PHPMailer/src/Exception.php';

use PHPMailer\PHPMailer\PHPMailer;
use PHPMailer\PHPMailer\SMTP;
use PHPMailer\PHPMailer\Exception;

// Get settings from database
$settings = getSettings($conn);

// Function to send email - EXACTLY THE SAME AS contact.php
function sendEmail($to, $subject, $body, $replyTo = '', $replyName = '') {
    global $settings;
    
    try {
        $mail = new PHPMailer(true);
        
        // Server settings - SAME AS contact.php
        $mail->isSMTP();
        $mail->Host       = SMTP_HOST;
        $mail->SMTPAuth   = true;
        $mail->Username   = SMTP_USER;
        $mail->Password   = SMTP_PASS;
        $mail->SMTPSecure = SMTP_SECURE;
        $mail->Port       = SMTP_PORT;
        
        // IMPORTANT: Disable debug output
        $mail->SMTPDebug = 0;
        
        // Recipients
        $mail->setFrom(SMTP_USER, $settings['site_name']);
        $mail->addAddress($to);
        
        if (!empty($replyTo)) {
            $mail->addReplyTo($replyTo, $replyName);
        }
        
        // Content
        $mail->isHTML(true);
        $mail->Subject = $subject;
        $mail->Body    = $body;
        
        if ($mail->send()) {
            return true;
        } else {
            return false;
        }
    } catch (Exception $e) {
        return false;
    }
}

// Validate and sanitize input
$response = ['success' => false, 'message' => ''];
$email = '';

if (isset($_POST['email'])) {
    $email = trim($_POST['email']);
    
    // Validate email
    if (empty($email)) {
        $response['message'] = 'Email is required.';
    } elseif (!filter_var($email, FILTER_VALIDATE_EMAIL)) {
        $response['message'] = 'Please enter a valid email address.';
    } else {
        // Check if email already subscribed
        $check_query = mysqli_query($conn, "SELECT id FROM newsletter_subscribers WHERE email = '" . mysqli_real_escape_string($conn, $email) . "'");
        if ($check_query && mysqli_num_rows($check_query) > 0) {
            $response['message'] = 'This email is already subscribed.';
        } else {
            // Proceed with sending emails
            $admin_email = $settings['email'];
            $admin_subject = "New Newsletter Subscription - " . $settings['site_name'];
            $user_subject = "Welcome to " . $settings['site_name'] . " Newsletter!";
            
            // Email to admin (HTML)
            $admin_body = "
            <!DOCTYPE html>
            <html>
            <head>
                <style>
                    body { font-family: 'Inter', Arial, sans-serif; line-height: 1.6; color: #2C3E50; }
                    .container { max-width: 600px; margin: 0 auto; padding: 20px; }
                    .header { background: linear-gradient(135deg, #D4AF37, #FFD700); color: white; padding: 20px; border-radius: 8px 8px 0 0; }
                    .content { background: #f8f9fa; padding: 20px; border-radius: 0 0 8px 8px; }
                    .info-table { width: 100%; border-collapse: collapse; margin: 20px 0; }
                    .info-table td { padding: 12px; border-bottom: 1px solid #dee2e6; }
                    .info-table td:first-child { font-weight: bold; color: #D4AF37; width: 30%; }
                    .footer { text-align: center; margin-top: 30px; color: #6c757d; font-size: 14px; }
                </style>
            </head>
            <body>
                <div class='container'>
                    <div class='header'>
                        <h2 style='margin: 0; color: white;'>New Newsletter Subscription</h2>
                        <p style='margin: 5px 0 0 0; opacity: 0.9;'>$settings[site_name]</p>
                    </div>
                    <div class='content'>
                        <p>A new user has subscribed to your newsletter:</p>
                        <table class='info-table'>
                            <tr>
                                <td>Email:</td>
                                <td>$email</td>
                            </tr>
                            <tr>
                                <td>Date:</td>
                                <td>" . date('F j, Y, g:i a') . "</td>
                            </tr>
                            <tr>
                                <td>IP Address:</td>
                                <td>" . $_SERVER['REMOTE_ADDR'] . "</td>
                            </tr>
                        </table>
                        <div class='footer'>
                            <p>This is an automated notification from $settings[site_name] website.</p>
                        </div>
                    </div>
                </div>
            </body>
            </html>
            ";
            
            // Email to user (HTML)
            $user_body = "
            <!DOCTYPE html>
            <html>
            <head>
                <style>
                    body { font-family: 'Inter', Arial, sans-serif; line-height: 1.6; color: #2C3E50; }
                    .container { max-width: 600px; margin: 0 auto; padding: 20px; }
                    .header { background: linear-gradient(135deg, #D4AF37, #FFD700); color: white; padding: 20px; border-radius: 8px 8px 0 0; text-align: center; }
                    .content { background: #f8f9fa; padding: 20px; border-radius: 0 0 8px 8px; }
                    .footer { text-align: center; margin-top: 30px; color: #6c757d; font-size: 14px; }
                    .btn { display: inline-block; background: linear-gradient(135deg, #D4AF37, #FFD700); color: white; padding: 12px 30px; text-decoration: none; border-radius: 8px; margin: 10px 0; }
                </style>
            </head>
            <body>
                <div class='container'>
                    <div class='header'>
                        <h2 style='margin: 0; color: white;'>Welcome to Our Newsletter!</h2>
                    </div>
                    <div class='content'>
                        <p>Dear Subscriber,</p>
                        <p>Thank you for subscribing to the <strong>$settings[site_name]</strong> newsletter!</p>
                        
                        <p><strong>Here's what you'll receive:</strong></p>
                        <ul>
                            <li>Latest course updates and offers</li>
                            <li>Study tips and learning resources</li>
                            <li>Webinar invitations and workshop details</li>
                            <li>Immigration news and updates</li>
                        </ul>
                        
                        <div style='background: #fff; padding: 20px; border-radius: 8px; border: 2px solid #D4AF37; margin: 20px 0;'>
                            <p><strong>Your Subscription Details:</strong></p>
                            <p><strong>Email:</strong> $email</p>
                            <p><strong>Date:</strong> " . date('F j, Y') . "</p>
                            <p><strong>Status:</strong> Active ✅</p>
                        </div>
                        
                        <p><strong>Need immediate assistance?</strong></p>
                        <p>Phone: " . htmlspecialchars($settings['primary_phone']) . "</p>
                        <p>Email: " . htmlspecialchars($settings['email']) . "</p>
                        
                        " . ($settings['whatsapp_number'] ? "<p>WhatsApp: <a href='https://wa.me/" . preg_replace('/[^0-9]/', '', $settings['whatsapp_number']) . "' style='color: #D4AF37;'>Click to Chat</a></p>" : "") . "
                        
                        <div style='text-align: center; margin: 30px 0;'>
                            <a href='" . SITE_URL . "' class='btn'>Visit Our Website</a>
                        </div>
                        
                        <div class='footer'>
                            <p>Best regards,<br>
                            <strong>" . htmlspecialchars($settings['site_name']) . " Team</strong></p>
                        </div>
                    </div>
                </div>
            </body>
            </html>
            ";
            
            // Send emails using the SAME function as contact.php
            $admin_sent = sendEmail($admin_email, $admin_subject, $admin_body, $email, 'Newsletter Subscriber');
            
            if ($admin_sent) {
                // Send confirmation to user
                sendEmail($email, $user_subject, $user_body, $settings['email'], $settings['site_name']);
                
                // Save to database
                $timestamp = date('Y-m-d H:i:s');
                $ip_address = $_SERVER['REMOTE_ADDR'];
                
                // Check and create table if not exists
                $table_check = mysqli_query($conn, "SHOW TABLES LIKE 'newsletter_subscribers'");
                if (mysqli_num_rows($table_check) == 0) {
                    $create_table = "CREATE TABLE newsletter_subscribers (
                        id INT(11) AUTO_INCREMENT PRIMARY KEY,
                        email VARCHAR(100) NOT NULL UNIQUE,
                        ip_address VARCHAR(45),
                        created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
                        status ENUM('active', 'unsubscribed') DEFAULT 'active',
                        INDEX idx_email (email)
                    )";
                    mysqli_query($conn, $create_table);
                }
                
                // Insert subscriber
                $insert_query = "INSERT INTO newsletter_subscribers (email, ip_address, created_at) 
                                VALUES ('" . mysqli_real_escape_string($conn, $email) . "', 
                                        '" . mysqli_real_escape_string($conn, $ip_address) . "', 
                                        '$timestamp')";
                
                mysqli_query($conn, $insert_query);
                
                $response['success'] = true;
                $response['message'] = 'Thank you for subscribing to our newsletter!';
            } else {
                $response['message'] = 'Sorry, there was an error sending your subscription. Please try again.';
            }
        }
    }
} else {
    $response['message'] = 'Email is required.';
}

// Clear output buffer and send JSON response
ob_end_clean();
echo json_encode($response);
exit;
?>