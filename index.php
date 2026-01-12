<?php
require_once 'config.php';

// Include PHPMailer only when needed (at the top)
require_once 'PHPMailer/src/PHPMailer.php';
require_once 'PHPMailer/src/SMTP.php';
require_once 'PHPMailer/src/Exception.php';

use PHPMailer\PHPMailer\PHPMailer;
use PHPMailer\PHPMailer\SMTP;
use PHPMailer\PHPMailer\Exception;

$settings = getSettings($conn);
$featured_courses = getFeaturedCourses($conn, 6);
$free_materials = getFreeStudyMaterials($conn, 3);
$speaking_examples = getSpeakingExamples($conn, 3);
$video_resources = getVideoResources($conn, 3);
$all_courses = getAllActiveCourses($conn);

// Get additional stats
$stats = getDashboardStats($conn);

// Function to send email using PHPMailer (same as contact.php)
function sendEmail($to, $subject, $body, $replyTo = '', $replyName = '') {
    global $settings;
    
    try {
        $mail = new PHPMailer(true);
        
        // Server settings
        $mail->isSMTP();
        $mail->Host       = SMTP_HOST;
        $mail->SMTPAuth   = true;
        $mail->Username   = SMTP_USER;
        $mail->Password   = SMTP_PASS;
        $mail->SMTPSecure = SMTP_SECURE;
        $mail->Port       = SMTP_PORT;
        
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
        
        $mail->send();
        return true;
    } catch (Exception $e) {
        error_log("Message could not be sent. Mailer Error: {$mail->ErrorInfo}");
        return false;
    }
}

// Handle demo form submission
$success_message = '';
$error_message = '';

if ($_SERVER['REQUEST_METHOD'] === 'POST' && isset($_POST['action']) && $_POST['action'] === 'demo_form') {
    $name = sanitize($_POST['name']);
    $email = sanitize($_POST['email']);
    $phone = sanitize($_POST['phone']);
    $course_id = isset($_POST['course']) ? intval($_POST['course']) : 0;
    $message = isset($_POST['message']) ? sanitize($_POST['message']) : '';
    
    // Get course name if selected
    $course_name = 'Not specified';
    if ($course_id > 0) {
        $course_query = mysqli_query($conn, "SELECT name FROM courses WHERE id = $course_id");
        if ($course_query && $course = mysqli_fetch_assoc($course_query)) {
            $course_name = $course['name'];
        }
    }
    
    // Validate inputs
    $errors = [];
    
    if (empty($name)) $errors[] = 'Name is required';
    if (empty($email) || !filter_var($email, FILTER_VALIDATE_EMAIL)) $errors[] = 'Valid email is required';
    if (empty($phone)) $errors[] = 'Phone number is required';
    
    if (empty($errors)) {
        // Prepare email content for admin
        $to = $settings['email'];
        $email_subject = "Demo Request - $settings[site_name]";
        
        $email_body = "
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
                .message-box { background: white; padding: 15px; border-left: 4px solid #D4AF37; margin: 20px 0; }
                .footer { text-align: center; margin-top: 30px; color: #6c757d; font-size: 14px; }
            </style>
        </head>
        <body>
            <div class='container'>
                <div class='header'>
                    <h2 style='margin: 0; color: white;'>New Demo Class Request</h2>
                    <p style='margin: 5px 0 0 0; opacity: 0.9;'>$settings[site_name]</p>
                </div>
                <div class='content'>
                    <table class='info-table'>
                        <tr>
                            <td>Name:</td>
                            <td>$name</td>
                        </tr>
                        <tr>
                            <td>Email:</td>
                            <td>$email</td>
                        </tr>
                        <tr>
                            <td>Phone:</td>
                            <td>$phone</td>
                        </tr>
                        <tr>
                            <td>Interested Course:</td>
                            <td>$course_name</td>
                        </tr>
                    </table>
                    
                    <div style='margin: 20px 0;'>
                        <strong style='color: #D4AF37;'>Message:</strong>
                        <div class='message-box'>" . nl2br(htmlspecialchars($message)) . "</div>
                    </div>
                    
                    <div class='footer'>
                        <p>This demo request was submitted from the website.</p>
                        <p>Submitted at: " . date('F j, Y, g:i a') . "</p>
                    </div>
                </div>
            </div>
        </body>
        </html>
        ";
        
        // Send email to admin using PHPMailer
        if (sendEmail($to, $email_subject, $email_body, $email, $name)) {
            // Send auto-reply to user
            $user_subject = "Demo Request Confirmation - " . $settings['site_name'];
            $user_message = "
            <!DOCTYPE html>
            <html>
            <head>
                <style>
                    body { font-family: 'Inter', Arial, sans-serif; line-height: 1.6; color: #2C3E50; }
                    .container { max-width: 600px; margin: 0 auto; padding: 20px; }
                    .header { background: linear-gradient(135deg, #D4AF37, #FFD700); color: white; padding: 20px; border-radius: 8px 8px 0 0; text-align: center; }
                    .content { background: #f8f9fa; padding: 20px; border-radius: 0 0 8px 8px; }
                    .message-box { background: white; padding: 15px; border-left: 4px solid #D4AF37; margin: 20px 0; }
                    .footer { text-align: center; margin-top: 30px; color: #6c757d; font-size: 14px; }
                    .btn { display: inline-block; background: linear-gradient(135deg, #D4AF37, #FFD700); color: white; padding: 12px 30px; text-decoration: none; border-radius: 8px; margin: 10px 0; }
                </style>
            </head>
            <body>
                <div class='container'>
                    <div class='header'>
                        <h2 style='margin: 0; color: white;'>Demo Request Received!</h2>
                    </div>
                    <div class='content'>
                        <p>Dear $name,</p>
                        <p>Thank you for requesting a demo class for <strong>$course_name</strong>.</p>
                        
                        <p>Our team will contact you within <strong>24 hours</strong> to schedule your free demo session.</p>
                        
                        <div style='background: #fff; padding: 20px; border-radius: 8px; border: 2px solid #D4AF37; margin: 20px 0;'>
                            <p><strong>📋 Your Request Details:</strong></p>
                            <p><strong>Course:</strong> $course_name</p>
                            <p><strong>Submitted:</strong> " . date('F j, Y') . "</p>
                        </div>
                        
                        <p><strong>📞 Need immediate assistance?</strong></p>
                        <p>Phone: " . htmlspecialchars($settings['primary_phone']) . "</p>
                        <p>Email: " . htmlspecialchars($settings['email']) . "</p>
                        
                        " . ($settings['whatsapp_number'] ? "<p>WhatsApp: <a href='https://wa.me/" . preg_replace('/[^0-9]/', '', $settings['whatsapp_number']) . "' style='color: #D4AF37;'>Click to Chat</a></p>" : "") . "
                        
                        <div style='text-align: center; margin: 30px 0;'>
                            <a href='prepwithdaljeet.com/all_courses.php' class='btn'>Browse All Courses</a>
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
            
            // Send confirmation to user
            sendEmail($email, $user_subject, $user_message, $settings['email'], $settings['site_name']);
            
            $success_message = 'Thank you! Your demo request has been submitted. We will contact you shortly.';
            
            // Clear form data
            $_POST = [];
        } else {
            $error_message = 'Sorry, there was an error sending your request. Please try again or contact us directly.';
        }
    } else {
        $error_message = 'Please fill in all required fields correctly.';
    }
}
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title><?php echo htmlspecialchars($settings['site_name']); ?> | Excellence in Education & Immigration</title>
    
    <!-- Meta Tags for SEO -->
    <meta name="description" content="Prep with Daljeet offers premium IELTS, PTE, CELPIP coaching and language training courses. Expert faculty, proven methodology, and excellent success rates.">
    <meta name="keywords" content="IELTS coaching, PTE training, CELPIP preparation, English language courses, immigration consultation">
    <meta name="author" content="Prep with Daljeet">
    
    <!-- Open Graph Tags -->
    <meta property="og:title" content="<?php echo htmlspecialchars($settings['site_name']); ?>">
    <meta property="og:description" content="Premium education and immigration services with proven track record">
    <meta property="og:type" content="website">
    <meta property="og:url" content="<?php echo SITE_URL; ?>">
    <?php include 'header.php'; ?>
    
    <!-- Custom CSS for index.php -->
    <style>
        :root {
            
            /* Layout Variables */
            --border-radius: 12px;
            --border-radius-sm: 8px;
            --border-radius-lg: 16px;
            --transition: all 0.3s cubic-bezier(0.4, 0, 0.2, 1);
            --shadow-sm: 0 4px 6px -1px rgba(0, 0, 0, 0.05);
            --shadow: 0 10px 15px -3px rgba(0, 0, 0, 0.08);
            --shadow-lg: 0 20px 25px -5px rgba(0, 0, 0, 0.1);
            --shadow-xl: 0 25px 50px -12px rgba(0, 0, 0, 0.12);
            --glow: 0 0 30px rgba(212, 175, 55, 0.15);
            --gold-gradient: linear-gradient(135deg, var(--royal-gold), var(--royal-gold-light));
            --light-gradient: linear-gradient(135deg, var(--royal-white), var(--royal-lighter));
            --navbar-height: 80px;
        }
        
        /* Add message toast styles */
        .royal-toast {
            position: fixed;
            top: 100px;
            right: 30px;
            padding: 20px 25px;
            border-radius: var(--border-radius);
            box-shadow: var(--shadow-lg);
            display: flex;
            align-items: center;
            gap: 15px;
            z-index: 2000;
            animation: slideInRight 0.5s ease-out;
            max-width: 400px;
            border-left: 4px solid;
            background: white;
            border: 1px solid rgba(212, 175, 55, 0.1);
        }
        
        .toast-success {
            border-left-color: var(--royal-success);
        }
        
        .toast-error {
            border-left-color: var(--royal-danger);
        }
        
        .toast-icon {
            font-size: 24px;
            color: var(--royal-gold);
        }
        
        @keyframes slideInRight {
            from {
                transform: translateX(100%);
                opacity: 0;
            }
            to {
                transform: translateX(0);
                opacity: 1;
            }
        }
        
        /* Hero Carousel */
        .hero-section {
            margin-top: calc(-1 * var(--navbar-height));
            position: relative;
        }
        
        .royal-carousel {
            position: relative;
            overflow: hidden;
            width: 100%;
            height: 100vh;
            min-height: 700px;
        }
        
        @media (max-width: 992px) {
            .royal-carousel {
                height: 80vh;
                min-height: 600px;
            }
        }
        
        @media (max-width: 768px) {
            .royal-carousel {
                height: 70vh;
                min-height: 500px;
            }
        }
        
        @media (max-width: 576px) {
            .royal-carousel {
                height: 60vh;
                min-height: 450px;
            }
        }
        
        .carousel-track {
            position: relative;
            width: 100%;
            height: 100%;
        }
        
        .carousel-slide {
            position: absolute;
            top: 0;
            left: 0;
            width: 100%;
            height: 100%;
            opacity: 0;
            transition: opacity 0.8s ease, transform 1s ease;
            pointer-events: none;
        }
        
        .carousel-slide.active {
            opacity: 1;
            pointer-events: all;
            z-index: 1;
        }
        
        .slide-image {
            position: absolute;
            top: 0;
            left: 0;
            width: 100%;
            height: 100%;
            background-size: cover;
            background-position: center;
            background-repeat: no-repeat;
            z-index: 1;
            transform: scale(1.1);
            transition: transform 10s ease;
        }
        
        .carousel-slide.active .slide-image {
            transform: scale(1);
        }
        
        .slide-overlay {
            position: absolute;
            top: 0;
            left: 0;
            width: 100%;
            height: 100%;
            background: linear-gradient(90deg, 
                rgba(255, 255, 255, 0.9) 0%,
                rgba(255, 255, 255, 0.6) 50%,
                rgba(255, 255, 255, 0.3) 100%);
            z-index: 2;
        }
        
        .slide-content {
            position: relative;
            z-index: 3;
            height: 100%;
            display: flex;
            align-items: center;
        }
        
        .hero-badge {
            animation: fadeInUp 0.8s ease 0.3s both;
        }
        
        .badge-gold {
            display: inline-flex;
            align-items: center;
            background: rgba(212, 175, 55, 0.1);
            border: 1px solid rgba(212, 175, 55, 0.3);
            color: var(--royal-gold);
            padding: 0.5rem 1.25rem;
            border-radius: 50px;
            font-size: 0.9rem;
            font-weight: 500;
        }
        
        .hero-title {
            font-size: 4rem;
            font-weight: 700;
            color: var(--royal-darker);
            line-height: 1.1;
            margin-bottom: 1.5rem;
            animation: fadeInUp 0.8s ease 0.5s both;
        }
        
        .hero-subtitle {
            font-size: 1.25rem;
            color: var(--royal-text-light);
            opacity: 0.9;
            margin-bottom: 2rem;
            animation: fadeInUp 0.8s ease 0.7s both;
        }
        
        .hero-buttons {
            display: flex;
            gap: 1rem;
            flex-wrap: wrap;
            animation: fadeInUp 0.8s ease 0.9s both;
        }
        
        /* Stats Section */
        .stats-section {
            background: var(--royal-lighter);
            padding: 5rem 0;
            position: relative;
            overflow: hidden;
        }
        
        .stats-section::before {
            content: '';
            position: absolute;
            top: 0;
            left: 0;
            right: 0;
            height: 3px;
            background: var(--gold-gradient);
        }
        
        .stat-item {
            text-align: center;
            padding: 2rem;
            position: relative;
        }
        
        .stat-number {
            font-size: 3.5rem;
            font-weight: 700;
            background: var(--gold-gradient);
            -webkit-background-clip: text;
            -webkit-text-fill-color: transparent;
            background-clip: text;
            margin-bottom: 0.5rem;
            font-family: 'Cinzel', serif;
        }
        
        .stat-label {
            font-size: 1rem;
            color: var(--royal-gray);
            text-transform: uppercase;
            letter-spacing: 1.5px;
        }
        
        /* Featured Courses */
        .courses-section {
            padding: 6rem 0;
            background: var(--royal-white);
        }
        
        .section-header {
            text-align: center;
            margin-bottom: 4rem;
        }
        
        .section-subtitle {
            color: var(--royal-gold);
            font-size: 0.9rem;
            text-transform: uppercase;
            letter-spacing: 2px;
            margin-bottom: 1rem;
            display: block;
        }
        
        .section-title {
            font-size: 3rem;
            margin-bottom: 1rem;
            color: var(--royal-dark);
        }
        
        .section-description {
            color: var(--royal-text-dark);
            font-size: 1.1rem;
            max-width: 700px;
            margin: 0 auto;
        }
        
        .course-card {
            background: var(--royal-white);
            border-radius: var(--border-radius);
            overflow: hidden;
            border: 1px solid var(--royal-border);
            transition: var(--transition);
            height: 100%;
            position: relative;
            box-shadow: var(--shadow-sm);
        }
        
        .course-card:hover {
            transform: translateY(-10px);
            border-color: var(--royal-gold);
            box-shadow: var(--shadow-xl);
        }
        
        .course-card::before {
            content: '';
            position: absolute;
            top: 0;
            left: 0;
            right: 0;
            height: 4px;
            background: var(--gold-gradient);
            z-index: 2;
        }
        
        .course-image {
            height: 200px;
            width: 100%;
            background: var(--royal-light-accent);
            display: flex;
            align-items: center;
            justify-content: center;
            color: var(--royal-gold);
            font-size: 4rem;
            position: relative;
            overflow: hidden;
        }
        
        .course-image img {
            width: 100%;
            height: 100%;
            object-fit: cover;
        }
        
        .course-body {
            padding: 2rem;
        }
        
        .course-title {
            font-size: 1.5rem;
            margin-bottom: 1rem;
            color: var(--royal-dark);
        }
        
        .course-description {
            color: var(--royal-text-dark);
            margin-bottom: 1.5rem;
            font-size: 0.95rem;
        }
        
        .course-meta {
            display: flex;
            justify-content: space-between;
            align-items: center;
            margin-top: 2rem;
            padding-top: 1.5rem;
            border-top: 1px solid rgba(212, 175, 55, 0.1);
        }
        
        /* Resources Section */
        .resources-section {
            padding: 6rem 0;
            background: var(--royal-lighter);
        }
        
        .resource-card {
            background: var(--royal-white);
            border-radius: var(--border-radius);
            padding: 3rem 2rem;
            text-align: center;
            border: 1px solid var(--royal-border);
            transition: var(--transition);
            height: 100%;
            box-shadow: var(--shadow-sm);
        }
        
        .resource-card:hover {
            transform: translateY(-5px);
            border-color: var(--royal-gold);
            box-shadow: var(--shadow-lg);
        }
        
        .resource-icon {
            width: 80px;
            height: 80px;
            background: var(--gold-gradient);
            border-radius: 50%;
            display: flex;
            align-items: center;
            justify-content: center;
            color: var(--royal-white);
            font-size: 2rem;
            margin: 0 auto 2rem;
        }
        
        .resource-title {
            font-size: 1.5rem;
            margin-bottom: 1rem;
            color: var(--royal-dark);
        }
        
        .resource-description {
            color: var(--royal-text-dark);
            margin-bottom: 1.5rem;
        }
        
        /* Testimonials */
        .testimonials-section {
            padding: 6rem 0;
            background: var(--royal-white);
        }
        
        .testimonial-card {
            background: var(--royal-white);
            border-radius: var(--border-radius);
            padding: 2.5rem;
            border: 1px solid var(--royal-border);
            position: relative;
            margin: 1rem;
            box-shadow: var(--shadow);
        }
        
        .testimonial-card::before {
            content: '"';
            position: absolute;
            top: -20px;
            left: 30px;
            font-size: 5rem;
            color: var(--royal-gold);
            font-family: serif;
            opacity: 0.2;
        }
        
        .testimonial-text {
            font-style: italic;
            margin-bottom: 2rem;
            color: var(--royal-text);
        }
        
        .testimonial-author {
            display: flex;
            align-items: center;
            gap: 1rem;
        }
        
        .author-avatar {
            width: 50px;
            height: 50px;
            border-radius: 50%;
            background: var(--gold-gradient);
            display: flex;
            align-items: center;
            justify-content: center;
            color: var(--royal-white);
            font-weight: bold;
        }
        
        .author-info h4 {
            margin: 0;
            font-size: 1.1rem;
            color: var(--royal-dark);
        }
        
        .author-info p {
            color: var(--royal-text-dark);
            margin: 0;
            font-size: 0.9rem;
        }
        
        /* Demo Form */
        .demo-section {
            padding: 6rem 0;
            background: var(--royal-lighter);
        }
        
        .form-card {
            background: var(--royal-white);
            border-radius: var(--border-radius-lg);
            overflow: hidden;
            box-shadow: var(--shadow-xl);
            border: 1px solid var(--royal-border);
        }
        
        .form-image {
            height: 100%;
            min-height: 400px;
            background: var(--gold-gradient);
            padding: 3rem;
            display: flex;
            flex-direction: column;
            justify-content: center;
            color: var(--royal-white);
        }
        
        .form-content {
            padding: 3rem;
        }
        
        .form-title {
            font-size: 2rem;
            margin-bottom: 0.5rem;
            color: var(--royal-dark);
        }
        
        .form-subtitle {
            color: var(--royal-text-dark);
            margin-bottom: 2rem;
        }
        
        .form-control-custom {
            background: var(--royal-lighter);
            border: 1px solid var(--royal-border);
            border-radius: var(--border-radius-sm);
            color: var(--royal-text);
            padding: 0.875rem 1rem;
            transition: var(--transition);
        }
        
        .form-control-custom:focus {
            background: var(--royal-white);
            border-color: var(--royal-gold);
            box-shadow: 0 0 0 3px rgba(212, 175, 55, 0.1);
            color: var(--royal-text);
        }
        
        /* Carousel Controls */
        .carousel-control {
            position: absolute;
            top: 50%;
            transform: translateY(-50%);
            background: rgba(255, 255, 255, 0.9);
            border: 2px solid rgba(212, 175, 55, 0.3);
            color: var(--royal-gold);
            width: 60px;
            height: 60px;
            border-radius: 50%;
            display: flex;
            align-items: center;
            justify-content: center;
            font-size: 1.5rem;
            cursor: pointer;
            z-index: 10;
            transition: var(--transition);
            backdrop-filter: blur(10px);
            opacity: 0.9;
            box-shadow: var(--shadow);
        }
        
        .carousel-control:hover {
            background: var(--royal-gold);
            color: var(--royal-white);
            transform: translateY(-50%) scale(1.1);
            opacity: 1;
        }
        
        .carousel-control.prev {
            left: 2rem;
        }
        
        .carousel-control.next {
            right: 2rem;
        }
        
        /* Carousel Indicators */
        .carousel-indicators {
            position: absolute;
            bottom: 3rem;
            left: 0;
            right: 0;
            display: flex;
            justify-content: center;
            gap: 1rem;
            z-index: 10;
        }
        
        .indicator {
            width: 14px;
            height: 14px;
            border-radius: 50%;
            background: rgba(212, 175, 55, 0.3);
            border: 2px solid transparent;
            cursor: pointer;
            transition: var(--transition);
            padding: 0;
        }
        
        .indicator.active {
            background: var(--royal-gold);
            transform: scale(1.2);
        }
        
        .indicator:hover {
            background: var(--royal-gold);
            transform: scale(1.2);
        }
        
        /* Animations */
        @keyframes fadeInUp {
            from {
                opacity: 0;
                transform: translateY(30px);
            }
            to {
                opacity: 1;
                transform: translateY(0);
            }
        }
        
        @keyframes float {
            0%, 100% { transform: translateY(0); }
            50% { transform: translateY(-10px); }
        }
        
        /* WhatsApp Float */
        .whatsapp-float {
            position: fixed;
            bottom: 2rem;
            right: 2rem;
            width: 60px;
            height: 60px;
            background: linear-gradient(135deg, #25D366, #128C7E);
            color: white;
            border-radius: 50%;
            display: flex;
            align-items: center;
            justify-content: center;
            font-size: 28px;
            box-shadow: var(--shadow-xl);
            z-index: 998;
            transition: var(--transition);
            animation: float 3s ease-in-out infinite;
        }
        
        .whatsapp-float:hover {
            transform: scale(1.1);
            box-shadow: 0 15px 35px rgba(37, 211, 102, 0.4);
        }
        
        /* Responsive Typography */
        @media (max-width: 1200px) {
            .hero-title {
                font-size: 3.5rem;
            }
            
            .section-title {
                font-size: 2.5rem;
            }
        }
        
        @media (max-width: 992px) {
            .hero-title {
                font-size: 3rem;
            }
            
            .section-title {
                font-size: 2.25rem;
            }
            
            .carousel-control {
                width: 50px;
                height: 50px;
                font-size: 1.25rem;
            }
            
            .carousel-control.prev {
                left: 1rem;
            }
            
            .carousel-control.next {
                right: 1rem;
            }
        }
        
        @media (max-width: 768px) {
            :root {
                --navbar-height: 70px;
            }
            
            .hero-title {
                font-size: 2.5rem;
            }
            
            .hero-subtitle {
                font-size: 1.1rem;
            }
            
            .section-title {
                font-size: 2rem;
            }
            
            .stat-number {
                font-size: 2.5rem;
            }
            
            .form-image {
                min-height: 300px;
            }
            
            .whatsapp-float {
                bottom: 1.5rem;
                right: 1.5rem;
                width: 55px;
                height: 55px;
                font-size: 24px;
            }
        }
        
        @media (max-width: 576px) {
            .hero-title {
                font-size: 2rem;
            }
            
            .hero-subtitle {
                font-size: 1rem;
            }
            
            .hero-buttons {
                flex-direction: column;
            }
            
            .hero-buttons a {
                width: 100%;
                justify-content: center;
            }
            
            .carousel-control {
                display: none;
            }
            
            .carousel-indicators {
                bottom: 2rem;
            }
            
            .section-title {
                font-size: 1.75rem;
            }
            
            .whatsapp-float {
                bottom: 1rem;
                right: 1rem;
                width: 50px;
                height: 50px;
                font-size: 22px;
            }
        }
        
        /* Scrollbar */
        ::-webkit-scrollbar {
            width: 10px;
        }
        
        ::-webkit-scrollbar-track {
            background: var(--royal-lighter);
            border-radius: 5px;
        }
        
        ::-webkit-scrollbar-thumb {
            background: var(--royal-gold);
            border-radius: 5px;
        }
        
        ::-webkit-scrollbar-thumb:hover {
            background: var(--royal-gold-dark);
        }
    </style>
</head>
<body>
    <!-- WhatsApp Float Button -->
    <?php if($settings['enable_whatsapp_chat'] && $settings['whatsapp_number']): ?>
    <a href="https://wa.me/<?php echo preg_replace('/[^0-9]/', '', $settings['whatsapp_number']); ?>?text=Hi%20I'm%20interested%20in%20your%20courses" 
       class="whatsapp-float" target="_blank" title="Chat on WhatsApp">
        <i class="fab fa-whatsapp"></i>
    </a>
    <?php endif; ?>

    <!-- Success/Error Messages -->
    <?php if ($success_message): ?>
        <div class="royal-toast toast-success" id="successToast">
            <i class="fas fa-check-circle toast-icon"></i>
            <div>
                <strong class="text-gold">Success!</strong>
                <p><?php echo htmlspecialchars($success_message); ?></p>
            </div>
        </div>
    <?php endif; ?>
    
    <?php if ($error_message): ?>
        <div class="royal-toast toast-error" id="errorToast">
            <i class="fas fa-exclamation-triangle toast-icon"></i>
            <div>
                <strong class="text-gold">Error!</strong>
                <p><?php echo htmlspecialchars($error_message); ?></p>
            </div>
        </div>
    <?php endif; ?>

    <!-- Hero Carousel -->
    <section class="hero-section">
        <div class="royal-carousel" id="royalCarousel">
            <div class="carousel-track">
                <!-- Slide 1 -->
                <div class="carousel-slide active" data-slide="0">
                    <div class="slide-image" style="background-image: url('https://i.ytimg.com/vi/GpZlQnSH81c/maxresdefault.jpg');"></div>
                    <div class="slide-overlay"></div>
                    <div class="slide-content">
                        <div class="container-custom">
                            <div class="row align-items-center">
                                <div class="col-lg-8 col-md-10">
                                    <div class="hero-badge mb-4">
                                        <span class="badge-gold">
                                            <i class="fas fa-star me-2"></i> Trusted by 2,500+ Students
                                        </span>
                                    </div>
                                    <h1 class="hero-title mb-4">Achieve Your Dream Score with Expert Coaching</h1>
                                    <p class="hero-subtitle mb-5">Join thousands of successful students who achieved their desired IELTS, PTE, and CELPIP scores with our proven methods and personalized approach.</p>
                                    <div class="hero-buttons">
                                        <a href="#demo-form" class="btn-royal btn-lg">
                                            <i class="fas fa-calendar-check me-2"></i> Book Free Demo
                                        </a>
                                        <a href="#courses" class="btn-outline-gold btn-lg">
                                            <i class="fas fa-graduation-cap me-2"></i> Explore Courses
                                        </a>
                                    </div>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>
                
                <!-- Slide 2 -->
                <div class="carousel-slide" data-slide="1">
                    <div class="slide-image" style="background-image: url('https://www.shutterstock.com/image-photo/ielts-acronym-international-english-language-260nw-2582216865.jpg');"></div>
                    <div class="slide-overlay"></div>
                    <div class="slide-content">
                        <div class="container-custom">
                            <div class="row align-items-center">
                                <div class="col-lg-8 col-md-10">
                                    <div class="hero-badge mb-4">
                                        <span class="badge-gold">
                                            <i class="fas fa-award me-2"></i> Expert Guidance
                                        </span>
                                    </div>
                                    <h1 class="hero-title mb-4">Premium Language Training Programs</h1>
                                    <p class="hero-subtitle mb-5">Master English, French, and other languages with our certified instructors and comprehensive curriculum.</p>
                                    <div class="hero-buttons">
                                        <a href="#courses" class="btn-royal btn-lg">
                                            <i class="fas fa-globe-americas me-2"></i> View Language Courses
                                        </a>
                                        <a href="#demo-form" class="btn-outline-gold btn-lg">
                                            <i class="fas fa-headset me-2"></i> Free Consultation
                                        </a>
                                    </div>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>
                
                <!-- Slide 3 -->
                <div class="carousel-slide" data-slide="2">
                    <div class="slide-image" style="background-image: url('https://images.unsplash.com/photo-1501504905252-473c47e087f8?ixlib=rb-4.0.3&auto=format&fit=crop&w=1600&q=80');"></div>
                    <div class="slide-overlay"></div>
                    <div class="slide-content">
                        <div class="container-custom">
                            <div class="row align-items-center">
                                <div class="col-lg-8 col-md-10">
                                    <div class="hero-badge mb-4">
                                        <span class="badge-gold">
                                            <i class="fas fa-check-circle me-2"></i> Premium Support
                                        </span>
                                    </div>
                                    <h1 class="hero-title mb-4">Study Materials & Resources</h1>
                                    <p class="hero-subtitle mb-5">Access our extensive library of free study materials, speaking examples, and video resources.</p>
                                    <div class="hero-buttons">
                                        <a href="#resources" class="btn-royal btn-lg">
                                            <i class="fas fa-download me-2"></i> Free Resources
                                        </a>
                                        <a href="#demo-form" class="btn-outline-gold btn-lg">
                                            <i class="fas fa-file-alt me-2"></i> Get Materials
                                        </a>
                                    </div>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
            
            <button class="carousel-control prev" aria-label="Previous slide">
                <i class="fas fa-chevron-left"></i>
            </button>
            <button class="carousel-control next" aria-label="Next slide">
                <i class="fas fa-chevron-right"></i>
            </button>
            
            <div class="carousel-indicators">
                <button class="indicator active" data-slide="0" aria-label="Go to slide 1"></button>
                <button class="indicator" data-slide="1" aria-label="Go to slide 2"></button>
                <button class="indicator" data-slide="2" aria-label="Go to slide 3"></button>
            </div>
        </div>
    </section>

    <!-- Stats Section -->
    <section class="stats-section" id="stats">
        <div class="container-custom">
            <div class="row g-4">
                <div class="col-lg-3 col-md-6">
                    <div class="stat-item">
                        <div class="stat-number"><?php echo $stats['total_courses'] + 5; ?>+</div>
                        <div class="stat-label">Courses</div>
                    </div>
                </div>
                <div class="col-lg-3 col-md-6">
                    <div class="stat-item">
                        <div class="stat-number">2,500+</div>
                        <div class="stat-label">Successful Students</div>
                    </div>
                </div>
                <div class="col-lg-3 col-md-6">
                    <div class="stat-item">
                        <div class="stat-number">98%</div>
                        <div class="stat-label">Success Rate</div>
                    </div>
                </div>
                <div class="col-lg-3 col-md-6">
                    <div class="stat-item">
                        <div class="stat-number">50+</div>
                        <div class="stat-label">Expert Trainers</div>
                    </div>
                </div>
            </div>
        </div>
    </section>

    <!-- Featured Courses -->
    <section class="courses-section" id="courses">
        <div class="container-custom">
            <div class="section-header">
                <span class="section-subtitle">Our Programs</span>
                <h2 class="section-title">Featured Courses</h2>
                <p class="section-description">Choose from our comprehensive range of English proficiency and language training programs</p>
            </div>
            
            <div class="row g-4">
                <?php foreach($featured_courses as $course): ?>
                <div class="col-lg-4 col-md-6">
                    <div class="course-card">
                        <div class="course-image">
                            <?php if($course['cover_image']): ?>
                                <img src="<?php echo htmlspecialchars($course['cover_image']); ?>" alt="<?php echo htmlspecialchars($course['name']); ?>">
                            <?php else: ?>
                                <i class="<?php echo htmlspecialchars($course['icon']); ?>"></i>
                            <?php endif; ?>
                        </div>
                        <div class="course-body">
                            <h3 class="course-title"><?php echo htmlspecialchars($course['name']); ?></h3>
                            <p class="course-description"><?php echo htmlspecialchars($course['short_description']); ?></p>
                            <div class="course-meta">
                                <a href="courses.php?slug=<?php echo $course['slug']; ?>" class="btn-royal btn-sm">
                                    <i class="fas fa-info-circle me-2"></i> View Details
                                </a>
                                <?php if($settings['whatsapp_number']): ?>
                                <a href="https://wa.me/<?php echo preg_replace('/[^0-9]/', '', $settings['whatsapp_number']); ?>?text=I'm%20interested%20in%20<?php echo urlencode($course['name']); ?>" 
                                   class="btn-outline-gold btn-sm" target="_blank">
                                    <i class="fab fa-whatsapp me-1"></i> Enquire
                                </a>
                                <?php endif; ?>
                            </div>
                        </div>
                    </div>
                </div>
                <?php endforeach; ?>
            </div>
            
            <?php if(count($all_courses) > 6): ?>
            <div class="text-center mt-5">
                <a href="all_courses.php" class="btn-royal btn-lg">
                    <i class="fas fa-eye me-2"></i> View All Courses
                </a>
            </div>
            <?php endif; ?>
        </div>
    </section>

    <!-- Resources Section -->
    <section class="resources-section" id="resources">
        <div class="container-custom">
            <div class="section-header">
                <span class="section-subtitle">Free Resources</span>
                <h2 class="section-title">Study Materials & Examples</h2>
                <p class="section-description">Access our premium collection of free resources to enhance your learning</p>
            </div>
            
            <div class="row g-4">
                <?php if(!empty($free_materials)): ?>
                <div class="col-md-4">
                    <div class="resource-card">
                        <div class="resource-icon">
                            <i class="fas fa-book"></i>
                        </div>
                        <h3 class="resource-title">Free Study Materials</h3>
                        <p class="resource-description">Download PDFs, guides, and study materials for various tests</p>
                        <a href="resources.php#free-material" class="btn-royal">
                            <i class="fas fa-download me-2"></i> View Materials
                        </a>
                    </div>
                </div>
                <?php endif; ?>
                
                <?php if(!empty($speaking_examples)): ?>
                <div class="col-md-4">
                    <div class="resource-card">
                        <div class="resource-icon">
                            <i class="fas fa-microphone"></i>
                        </div>
                        <h3 class="resource-title">Speaking Examples</h3>
                        <p class="resource-description">Listen to high-scoring speaking samples with transcripts</p>
                        <a href="resources.php#speaking-examples" class="btn-royal">
                            <i class="fas fa-headphones me-2"></i> Listen Now
                        </a>
                    </div>
                </div>
                <?php endif; ?>
                
                <?php if(!empty($video_resources)): ?>
                <div class="col-md-4">
                    <div class="resource-card">
                        <div class="resource-icon">
                            <i class="fas fa-play-circle"></i>
                        </div>
                        <h3 class="resource-title">Video Resources</h3>
                        <p class="resource-description">Watch tutorials, tips, and strategy videos</p>
                        <a href="resources.php#video-resources" class="btn-royal">
                            <i class="fas fa-play me-2"></i> Watch Videos
                        </a>
                    </div>
                </div>
                <?php endif; ?>
            </div>
            
            <div class="text-center mt-5">
                <a href="resources.php" class="btn-outline-gold btn-lg">
                    <i class="fas fa-external-link-alt me-2"></i> Explore All Resources
                </a>
            </div>
        </div>
    </section>

    <!-- Testimonials -->
    <section class="testimonials-section" id="testimonials">
        <div class="container-custom">
            <div class="section-header">
                <span class="section-subtitle">Success Stories</span>
                <h2 class="section-title">What Our Students Say</h2>
                <p class="section-description">Hear from our successful students who achieved their dreams with our guidance</p>
            </div>
            
            <div class="row g-4">
                <div class="col-md-4">
                    <div class="testimonial-card">
                        <p class="testimonial-text">"The IELTS coaching was exceptional! I scored 8.0 in my first attempt. The faculty's personalized attention made all the difference."</p>
                        <div class="testimonial-author">
                            <div class="author-avatar">RK</div>
                            <div class="author-info">
                                <h4>Rahul Kumar</h4>
                                <p>IELTS Student | Band 8.0</p>
                            </div>
                        </div>
                    </div>
                </div>
                
                <div class="col-md-4">
                    <div class="testimonial-card">
                        <p class="testimonial-text">"PTE coaching helped me achieve 90/90! The mock tests and speaking practice sessions were incredibly helpful."</p>
                        <div class="testimonial-author">
                            <div class="author-avatar">PS</div>
                            <div class="author-info">
                                <h4>Priya Sharma</h4>
                                <p>PTE Student | 90/90 Score</p>
                            </div>
                        </div>
                    </div>
                </div>
                
                <div class="col-md-4">
                    <div class="testimonial-card">
                        <p class="testimonial-text">"The study materials and speaking examples are gold! They helped me improve my pronunciation and fluency significantly."</p>
                        <div class="testimonial-author">
                            <div class="author-avatar">AS</div>
                            <div class="author-info">
                                <h4>Ankit Singh</h4>
                                <p>CELPIP Student | CLB 9</p>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </section>

    <!-- Demo Form -->
    <section class="demo-section" id="demo-form">
        <div class="container-custom">
            <div class="section-header">
                <span class="section-subtitle">Get Started</span>
                <h2 class="section-title">Book a Free Demo Class</h2>
                <p class="section-description">Experience our teaching methodology firsthand with a free demo session</p>
            </div>
            
            <div class="row justify-content-center">
                <div class="col-lg-10">
                    <div class="form-card">
                        <div class="row g-0">
                            <div class="col-lg-6">
                                <div class="form-image">
                                    <h3 class="text-white fw-bold mb-4">Experience Excellence</h3>
                                    <p class="text-white mb-4">Book a free demo class and experience our teaching methodology firsthand.</p>
                                    <ul class="list-unstyled text-white">
                                        <li class="mb-3"><i class="fas fa-check-circle me-2"></i> Personalized Attention</li>
                                        <li class="mb-3"><i class="fas fa-check-circle me-2"></i> Expert Faculty</li>
                                        <li class="mb-3"><i class="fas fa-check-circle me-2"></i> Proven Methodology</li>
                                        <li class="mb-3"><i class="fas fa-check-circle me-2"></i> Flexible Schedule</li>
                                        <li><i class="fas fa-check-circle me-2"></i> Free Study Materials</li>
                                    </ul>
                                </div>
                            </div>
                            <div class="col-lg-6">
                                <div class="form-content">
                                    <h3 class="form-title">Request Free Demo</h3>
                                    <p class="form-subtitle">Fill in your details and we'll contact you to schedule your demo</p>
                                    
                                    <form method="POST">
                                        <input type="hidden" name="action" value="demo_form">
                                        
                                        <div class="row g-3">
                                            <div class="col-md-6">
                                                <div class="form-group">
                                                    <label for="name" class="form-label text-dark">Full Name *</label>
                                                    <input type="text" class="form-control form-control-custom" id="name" name="name" required 
                                                           value="<?php echo isset($_POST['name']) ? htmlspecialchars($_POST['name']) : ''; ?>">
                                                </div>
                                            </div>
                                            <div class="col-md-6">
                                                <div class="form-group">
                                                    <label for="email" class="form-label text-dark">Email Address *</label>
                                                    <input type="email" class="form-control form-control-custom" id="email" name="email" required 
                                                           value="<?php echo isset($_POST['email']) ? htmlspecialchars($_POST['email']) : ''; ?>">
                                                </div>
                                            </div>
                                            <div class="col-md-6">
                                                <div class="form-group">
                                                    <label for="phone" class="form-label text-dark">Phone Number *</label>
                                                    <input type="tel" class="form-control form-control-custom" id="phone" name="phone" required 
                                                           value="<?php echo isset($_POST['phone']) ? htmlspecialchars($_POST['phone']) : ''; ?>">
                                                </div>
                                            </div>
                                            <div class="col-md-6">
                                                <div class="form-group">
                                                    <label for="course" class="form-label text-dark">Interested Course</label>
                                                    <select class="form-select form-control-custom" id="course" name="course">
                                                        <option value="">Select a course</option>
                                                        <?php foreach($featured_courses as $course): ?>
                                                        <option value="<?php echo $course['id']; ?>" <?php echo (isset($_POST['course']) && $_POST['course'] == $course['id']) ? 'selected' : ''; ?>>
                                                            <?php echo htmlspecialchars($course['name']); ?>
                                                        </option>
                                                        <?php endforeach; ?>
                                                    </select>
                                                </div>
                                            </div>
                                            <div class="col-12">
                                                <div class="form-group">
                                                    <label for="message" class="form-label text-dark">Message (Optional)</label>
                                                    <textarea class="form-control form-control-custom" id="message" name="message" rows="3" placeholder="Any specific requirements or questions..."><?php echo isset($_POST['message']) ? htmlspecialchars($_POST['message']) : ''; ?></textarea>
                                                </div>
                                            </div>
                                            <div class="col-12">
                                                <div class="form-check">
                                                    <input class="form-check-input" type="checkbox" id="privacyPolicy" name="privacyPolicy" required>
                                                    <label class="form-check-label text-dark" for="privacyPolicy">
                                                        I agree to the privacy policy and allow <?php echo htmlspecialchars($settings['site_name']); ?> to contact me.
                                                    </label>
                                                </div>
                                            </div>
                                            <div class="col-12">
                                                <button type="submit" class="btn-royal w-100 py-3">
                                                    <i class="fas fa-paper-plane me-2"></i> Submit Request
                                                </button>
                                            </div>
                                        </div>
                                    </form>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </section>

    <!-- Footer -->
    <?php include 'footer.php';?>

    <!-- JavaScript Libraries -->
    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/js/bootstrap.bundle.min.js"></script>
    
    <!-- Main JavaScript -->
    <script>
        // Enhanced Carousel Class
        class PremiumCarousel {
            constructor(containerId, options = {}) {
                this.container = document.getElementById(containerId);
                this.slides = this.container.querySelectorAll('.carousel-slide');
                this.indicators = this.container.querySelectorAll('.indicator');
                this.prevBtn = this.container.querySelector('.carousel-control.prev');
                this.nextBtn = this.container.querySelector('.carousel-control.next');
                
                this.currentIndex = 0;
                this.totalSlides = this.slides.length;
                this.isAnimating = false;
                this.autoPlay = true;
                this.interval = null;
                this.autoPlayDelay = options.autoPlayDelay || 6000;
                this.pauseOnHover = options.pauseOnHover !== false;
                
                this.init();
            }
            
            init() {
                // Initialize first slide
                this.slides[0].classList.add('active');
                this.indicators[0].classList.add('active');
                
                // Event listeners
                this.prevBtn.addEventListener('click', () => this.prevSlide());
                this.nextBtn.addEventListener('click', () => this.nextSlide());
                
                // Indicator click events
                this.indicators.forEach((indicator, index) => {
                    indicator.addEventListener('click', () => this.goToSlide(index));
                });
                
                // Keyboard navigation
                document.addEventListener('keydown', (e) => {
                    if (e.key === 'ArrowLeft') this.prevSlide();
                    if (e.key === 'ArrowRight') this.nextSlide();
                });
                
                // Touch/swipe support
                this.setupTouchEvents();
                
                // Auto-play
                this.startAutoPlay();
                
                // Pause on hover
                if (this.pauseOnHover) {
                    this.container.addEventListener('mouseenter', () => this.stopAutoPlay());
                    this.container.addEventListener('mouseleave', () => {
                        if (this.autoPlay) this.startAutoPlay();
                    });
                }
            }
            
            setupTouchEvents() {
                let startX = 0;
                let endX = 0;
                
                this.container.addEventListener('touchstart', (e) => {
                    startX = e.touches[0].clientX;
                    this.stopAutoPlay();
                });
                
                this.container.addEventListener('touchmove', (e) => {
                    endX = e.touches[0].clientX;
                });
                
                this.container.addEventListener('touchend', () => {
                    const diff = startX - endX;
                    const threshold = 50;
                    
                    if (Math.abs(diff) > threshold) {
                        if (diff > 0) {
                            this.nextSlide();
                        } else {
                            this.prevSlide();
                        }
                    }
                    
                    if (this.autoPlay) {
                        setTimeout(() => this.startAutoPlay(), 1000);
                    }
                });
            }
            
            updateSlides() {
                if (this.isAnimating) return;
                this.isAnimating = true;
                
                // Remove active classes
                this.slides.forEach(slide => {
                    slide.classList.remove('active');
                });
                
                this.indicators.forEach(indicator => {
                    indicator.classList.remove('active');
                });
                
                // Add active class to current slide
                this.slides[this.currentIndex].classList.add('active');
                this.indicators[this.currentIndex].classList.add('active');
                
                // Reset animation flag
                setTimeout(() => {
                    this.isAnimating = false;
                }, 800);
            }
            
            nextSlide() {
                if (this.isAnimating) return;
                
                this.currentIndex = (this.currentIndex + 1) % this.totalSlides;
                this.updateSlides();
            }
            
            prevSlide() {
                if (this.isAnimating) return;
                
                this.currentIndex = (this.currentIndex - 1 + this.totalSlides) % this.totalSlides;
                this.updateSlides();
            }
            
            goToSlide(index) {
                if (this.isAnimating || index === this.currentIndex) return;
                
                this.currentIndex = index;
                this.updateSlides();
            }
            
            startAutoPlay() {
                if (this.interval) return;
                
                this.interval = setInterval(() => {
                    this.nextSlide();
                }, this.autoPlayDelay);
            }
            
            stopAutoPlay() {
                if (this.interval) {
                    clearInterval(this.interval);
                    this.interval = null;
                }
            }
            
            toggleAutoPlay() {
                if (this.autoPlay) {
                    this.stopAutoPlay();
                } else {
                    this.startAutoPlay();
                }
                this.autoPlay = !this.autoPlay;
            }
        }
        
        // Smooth scroll for anchor links
        document.querySelectorAll('a[href^="#"]').forEach(anchor => {
            anchor.addEventListener('click', function(e) {
                const href = this.getAttribute('href');
                
                if (href === '#') return;
                
                if (href.startsWith('#')) {
                    e.preventDefault();
                    const targetId = href.substring(1);
                    const targetElement = document.getElementById(targetId);
                    
                    if (targetElement) {
                        // Close mobile menu if open
                        const mobileMenu = document.getElementById('mobileMenu');
                        const mobileToggle = document.getElementById('mobileToggle');
                        if (mobileMenu && mobileMenu.classList.contains('active')) {
                            mobileMenu.classList.remove('active');
                            mobileToggle.innerHTML = '<i class="fas fa-bars"></i>';
                        }
                        
                        // Smooth scroll
                        window.scrollTo({
                            top: targetElement.offsetTop - 100,
                            behavior: 'smooth'
                        });
                    }
                }
            });
        });
        
        // Animate elements on scroll
        function animateOnScroll() {
            const elements = document.querySelectorAll('.course-card, .resource-card, .testimonial-card, .stat-item');
            
            elements.forEach(element => {
                const elementTop = element.getBoundingClientRect().top;
                const windowHeight = window.innerHeight;
                
                if (elementTop < windowHeight - 100) {
                    element.classList.add('animate__animated', 'animate__fadeInUp');
                }
            });
        }
        
        // Auto-hide toast messages
        document.addEventListener('DOMContentLoaded', function() {
            const toasts = document.querySelectorAll('.royal-toast');
            toasts.forEach(toast => {
                setTimeout(() => {
                    toast.style.opacity = '0';
                    toast.style.transform = 'translateX(100%)';
                    setTimeout(() => {
                        toast.remove();
                    }, 300);
                }, 5000);
            });
            
            // Initialize carousel
            const carousel = new PremiumCarousel('royalCarousel', {
                autoPlayDelay: 5000,
                pauseOnHover: true
            });
            
            // Initialize animations
            animateOnScroll();
            window.addEventListener('scroll', animateOnScroll);
            
            // Parallax effect for hero image
            window.addEventListener('scroll', () => {
                const scrolled = window.pageYOffset;
                const heroImage = document.querySelector('.slide-image');
                if (heroImage) {
                    heroImage.style.transform = `scale(${1 + scrolled * 0.0005})`;
                }
            });
            
            // Form validation for demo form
            const demoForm = document.querySelector('#demo-form form');
            if (demoForm) {
                demoForm.addEventListener('submit', function(e) {
                    let isValid = true;
                    const requiredFields = this.querySelectorAll('[required]');
                    
                    requiredFields.forEach(field => {
                        if (!field.value.trim()) {
                            isValid = false;
                            field.style.borderColor = 'var(--royal-danger)';
                        } else {
                            field.style.borderColor = '';
                        }
                        
                        // Email validation
                        if (field.type === 'email') {
                            const emailRegex = /^[^\s@]+@[^\s@]+\.[^\s@]+$/;
                            if (!emailRegex.test(field.value)) {
                                isValid = false;
                                field.style.borderColor = 'var(--royal-danger)';
                            }
                        }
                    });
                    
                    if (!isValid) {
                        e.preventDefault();
                        showToast('Please fill in all required fields correctly.', 'error');
                    }
                });
            }
            
            // Phone number formatting
            const phoneInput = document.getElementById('phone');
            if (phoneInput) {
                phoneInput.addEventListener('input', function(e) {
                    let value = e.target.value.replace(/\D/g, '');
                    if (value.length > 10) {
                        value = value.substring(0, 10);
                    }
                    
                    // Format: XXX-XXX-XXXX
                    if (value.length > 6) {
                        value = value.substring(0, 3) + '-' + value.substring(3, 6) + '-' + value.substring(6);
                    } else if (value.length > 3) {
                        value = value.substring(0, 3) + '-' + value.substring(3);
                    }
                    
                    e.target.value = value;
                });
            }
            
            // Show toast function
            function showToast(message, type = 'success') {
                const toast = document.createElement('div');
                toast.className = `royal-toast toast-${type}`;
                toast.innerHTML = `
                    <i class="fas fa-${type === 'success' ? 'check-circle' : 'exclamation-triangle'} toast-icon"></i>
                    <div>
                        <strong class="text-gold">${type === 'success' ? 'Success!' : 'Error!'}</strong>
                        <p>${message}</p>
                    </div>
                `;
                
                document.body.appendChild(toast);
                
                setTimeout(() => {
                    toast.style.opacity = '0';
                    toast.style.transform = 'translateX(100%)';
                    setTimeout(() => toast.remove(), 300);
                }, 5000);
            }
        });
        
        // Sticky navbar on scroll
        window.addEventListener('scroll', () => {
            const navbar = document.querySelector('.navbar-royal');
            if (window.scrollY > 100) {
                navbar.style.background = 'rgba(255, 255, 255, 0.98)';
                navbar.style.backdropFilter = 'blur(10px)';
            } else {
                navbar.style.background = 'rgba(255, 255, 255, 0.98)';
            }
        });
    </script>
</body>
</html>