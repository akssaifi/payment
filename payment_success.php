<?php
require_once 'config.php';

// Include PHPMailer (same as contact.php)
require_once 'PHPMailer/src/PHPMailer.php';
require_once 'PHPMailer/src/SMTP.php';
require_once 'PHPMailer/src/Exception.php';

use PHPMailer\PHPMailer\PHPMailer;
use PHPMailer\PHPMailer\SMTP;
use PHPMailer\PHPMailer\Exception;

// Email sending function (same as contact.php)
function sendPaymentEmail($transaction, $conn) {
    $settings = getSettings($conn);
    
    $to_user = $transaction['user_email'];
    $user_name = $transaction['user_name'];
    $item_name = $transaction['item_name'];
    $amount = $transaction['amount'];
    $order_id = $transaction['order_id'];
    
    // Admin email from settings
    $admin_email = $settings['email'] ?? 'info@prepwithdaljeet.com';
    
    try {
        // 1. Send email to user
        $mail_user = new PHPMailer(true);
        
        // Server settings
        $mail_user->isSMTP();
        $mail_user->Host       = SMTP_HOST;
        $mail_user->SMTPAuth   = true;
        $mail_user->Username   = SMTP_USER;
        $mail_user->Password   = SMTP_PASS;
        $mail_user->SMTPSecure = SMTP_SECURE;
        $mail_user->Port       = SMTP_PORT;
        
        // Recipients
        $mail_user->setFrom(SMTP_USER, $settings['site_name']);
        $mail_user->addAddress($to_user);
        
        // Content
        $mail_user->isHTML(true);
        $mail_user->Subject = "Thank you for your purchase - Order #{$order_id}";
        
        // User email body
        $user_body = "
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
                    
                    <p>Thank you for choosing <strong>{$settings['site_name']}</strong>. If you have any questions, please feel free to contact us.</p>
                    
                    <div class='footer'>
                        <p>Best regards,<br>
                        <strong>{$settings['site_name']} Team</strong></p>
                        <p style='font-size: 12px; color: #6c757d;'>
                            Phone: {$settings['primary_phone']}<br>
                            Email: {$settings['email']}
                        </p>
                    </div>
                </div>
            </div>
        </body>
        </html>
        ";
        
        $mail_user->Body = $user_body;
        $mail_user->send();
        
        // 2. Send email to admin
        $mail_admin = new PHPMailer(true);
        
        // Server settings
        $mail_admin->isSMTP();
        $mail_admin->Host       = SMTP_HOST;
        $mail_admin->SMTPAuth   = true;
        $mail_admin->Username   = SMTP_USER;
        $mail_admin->Password   = SMTP_PASS;
        $mail_admin->SMTPSecure = SMTP_SECURE;
        $mail_admin->Port       = SMTP_PORT;
        
        // Recipients
        $mail_admin->setFrom(SMTP_USER, $settings['site_name']);
        $mail_admin->addAddress($admin_email);
        
        // Content
        $mail_admin->isHTML(true);
        $mail_admin->Subject = "New Payment Received - Order #{$order_id}";
        
        // Admin email body
        $admin_body = "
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
                    
                    <div class='order-details'>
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
                                <td>{$to_user}</td>
                            </tr>
                            <tr>
                                <td>Customer Phone:</td>
                                <td>{$transaction['user_phone']}</td>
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
        
        $mail_admin->Body = $admin_body;
        $mail_admin->send();
        
        return true;
        
    } catch (Exception $e) {
        error_log("Payment email error: " . $e->getMessage());
        return false;
    }
}

// Get order ID from URL
$order_id = isset($_GET['order_id']) ? sanitize($_GET['order_id']) : '';

if (!$order_id) {
    header("Location: index.php");
    exit;
}

// Get transaction details
$sql = "SELECT * FROM transactions WHERE order_id = ? AND transaction_status = 'success'";
$stmt = mysqli_prepare($conn, $sql);
mysqli_stmt_bind_param($stmt, "s", $order_id);
mysqli_stmt_execute($stmt);
$transaction = mysqli_fetch_assoc(mysqli_stmt_get_result($stmt));

if (!$transaction) {
    header("Location: payment_failure.php");
    exit;
}

// Send emails (only once per session to avoid duplicates)
session_start();
if (!isset($_SESSION['emails_sent_' . $order_id])) {
    $email_sent = sendPaymentEmail($transaction, $conn);
    $_SESSION['emails_sent_' . $order_id] = true;
}

// Check if it's a material/book for download link
$download_url = null;
if ($transaction['item_type'] === 'material' || $transaction['item_type'] === 'book') {
    $sql = "SELECT id, file_url, title FROM books WHERE id = ?";
    $stmt = mysqli_prepare($conn, $sql);
    mysqli_stmt_bind_param($stmt, "i", $transaction['item_id']);
    mysqli_stmt_execute($stmt);
    $item = mysqli_fetch_assoc(mysqli_stmt_get_result($stmt));
    
    if ($item && !empty($item['file_url'])) {
        $download_url = "download.php?type=material&id=" . $item['id'] . "&order_id=" . $order_id;
    }
}

// Get settings for contact info
$settings = getSettings($conn);
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Payment Successful - Prep with Daljeet</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.1.3/dist/css/bootstrap.min.css" rel="stylesheet">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.0.0/css/all.min.css">
    <style>
        .success-container {
            background: linear-gradient(135deg, #f5f7fa 0%, #e4edf5 100%);
            min-height: 100vh;
            padding: 20px 0;
        }
        .success-card {
            border: none;
            border-radius: 15px;
            box-shadow: 0 10px 30px rgba(0,0,0,0.1);
        }
        .success-header {
            background: linear-gradient(135deg, #28a745 0%, #218838 100%);
            color: white;
            border-radius: 15px 15px 0 0 !important;
        }
        .success-icon {
            font-size: 4rem;
            color: #28a745;
        }
        .email-confirmation {
            background: rgba(40, 167, 69, 0.1);
            border-left: 4px solid #28a745;
            border-radius: 8px;
            padding: 15px;
            margin: 20px 0;
        }
        .download-section {
            background: rgba(212, 175, 55, 0.1);
            border: 2px dashed rgba(212, 175, 55, 0.3);
            border-radius: 10px;
            padding: 20px;
            margin: 20px 0;
        }
    </style>
</head>
<body>
    <div class="success-container">
        <div class="container py-4">
            <div class="row justify-content-center">
                <div class="col-lg-8">
                    <div class="card success-card">
                        <div class="card-header success-header text-center">
                            <h3 class="mb-0"><i class="fas fa-check-circle me-2"></i> Payment Successful</h3>
                        </div>
                        <div class="card-body p-5">
                            <!-- Success Icon -->
                            <div class="mb-4 text-center">
                                <i class="fas fa-check-circle success-icon"></i>
                            </div>
                            
                            <!-- Main Title -->
                            <h2 class="text-success text-center mb-4">Thank You for Your Purchase!</h2>
                            
                            <!-- Email Confirmation -->
                            <div class="email-confirmation">
                                <div class="d-flex align-items-center">
                                    <i class="fas fa-envelope-check text-success me-3" style="font-size: 24px;"></i>
                                    <div>
                                        <h5 class="mb-2">Emails Sent Successfully</h5>
                                        <p class="mb-0">
                                            A confirmation email has been sent to <strong><?php echo htmlspecialchars($transaction['user_email']); ?></strong> 
                                            and a notification has been sent to our admin team.
                                        </p>
                                    </div>
                                </div>
                            </div>
                            
                            <!-- Order Details -->
                            <div class="row justify-content-center mb-4">
                                <div class="col-md-10">
                                    <div class="card bg-light">
                                        <div class="card-header bg-white">
                                            <h5 class="mb-0">Order Details</h5>
                                        </div>
                                        <div class="card-body">
                                            <div class="row">
                                                <div class="col-md-6">
                                                    <p><strong>Order ID:</strong><br><?php echo htmlspecialchars($transaction['order_id']); ?></p>
                                                    <p><strong>Item:</strong><br><?php echo htmlspecialchars($transaction['item_name']); ?></p>
                                                    <p><strong>Customer:</strong><br><?php echo htmlspecialchars($transaction['user_name']); ?></p>
                                                </div>
                                                <div class="col-md-6">
                                                    <p><strong>Amount:</strong><br>₹<?php echo number_format($transaction['amount'], 2); ?></p>
                                                    <p><strong>Date:</strong><br><?php echo date('M d, Y h:i A', strtotime($transaction['created_at'])); ?></p>
                                                    <p><strong>Email:</strong><br><?php echo htmlspecialchars($transaction['user_email']); ?></p>
                                                </div>
                                            </div>
                                        </div>
                                    </div>
                                </div>
                            </div>
                            
                            <!-- Download Section for Materials -->
                            <?php if ($download_url): ?>
                            <div class="download-section text-center">
                                <h5 class="mb-3">
                                    <i class="fas fa-download text-gold me-2"></i>Download Your Material
                                </h5>
                                <p class="mb-4">Your purchased material is ready to download. Click the button below to download it now.</p>
                                <a href="<?php echo $download_url; ?>" class="btn btn-success btn-lg px-5">
                                    <i class="fas fa-download me-2"></i> Download Now
                                </a>
                                <p class="text-muted small mt-3 mb-0">
                                    <i class="fas fa-info-circle me-1"></i> The download link is also included in your confirmation email.
                                </p>
                            </div>
                            <?php endif; ?>
                            
                            <!-- Customer Support -->
                            <div class="alert alert-info mt-4">
                                <h5><i class="fas fa-headset me-2"></i> Need Help?</h5>
                                <p class="mb-2">If you have any questions about your purchase, please contact us:</p>
                                <div class="row">
                                    <div class="col-md-6">
                                        <p class="mb-1"><i class="fas fa-envelope me-2"></i> Email: <?php echo htmlspecialchars($settings['email']); ?></p>
                                    </div>
                                    <div class="col-md-6">
                                        <p class="mb-1"><i class="fas fa-phone me-2"></i> Phone: <?php echo htmlspecialchars($settings['primary_phone']); ?></p>
                                    </div>
                                </div>
                            </div>
                            
                            <!-- Action Buttons -->
                            <div class="text-center mt-4">
                                <div class="d-flex flex-column flex-md-row justify-content-center gap-3">
                                    <a href="index.php" class="btn btn-primary">
                                        <i class="fas fa-home me-2"></i> Return to Home
                                    </a>
                                    <?php if (!$download_url): ?>
                                    <a href="courses.php" class="btn btn-outline-primary">
                                        <i class="fas fa-graduation-cap me-2"></i> Browse Courses
                                    </a>
                                    <?php endif; ?>
                                    <a href="resources.php" class="btn btn-outline-secondary">
                                        <i class="fas fa-book me-2"></i> More Resources
                                    </a>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>

    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.1.3/dist/js/bootstrap.bundle.min.js"></script>
    <script>
        // Auto-download after 3 seconds if it's a material
        <?php if ($download_url): ?>
        document.addEventListener('DOMContentLoaded', function() {
            setTimeout(function() {
                console.log('Auto-downloading purchased material...');
                window.location.href = "<?php echo $download_url; ?>";
            }, 3000);
        });
        <?php endif; ?>
        
        // Show success message
        document.addEventListener('DOMContentLoaded', function() {
            setTimeout(function() {
                const emailConfirm = document.querySelector('.email-confirmation');
                if (emailConfirm) {
                    emailConfirm.classList.add('show');
                }
            }, 500);
        });
    </script>
</body>
</html>