<?php
require_once 'config.php';

$order_id = isset($_GET['order_id']) ? sanitize($_GET['order_id']) : '';
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Payment Failed - Prep with Daljeet</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.1.3/dist/css/bootstrap.min.css" rel="stylesheet">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.0.0/css/all.min.css">
    <style>
        .failure-container {
            background: linear-gradient(135deg, #f5f7fa 0%, #e4edf5 100%);
            min-height: 100vh;
            padding: 20px 0;
        }
        .failure-card {
            border: none;
            border-radius: 15px;
            box-shadow: 0 10px 30px rgba(0,0,0,0.1);
        }
        .failure-header {
            background: linear-gradient(135deg, #dc3545 0%, #c82333 100%);
            color: white;
            border-radius: 15px 15px 0 0 !important;
        }
        .failure-icon {
            font-size: 4rem;
            color: #dc3545;
        }
    </style>
</head>
<body>
    <div class="failure-container">
        <div class="container py-4">
            <div class="row justify-content-center">
                <div class="col-lg-8">
                    <div class="card failure-card">
                        <div class="card-header failure-header text-center">
                            <h3 class="mb-0"><i class="fas fa-exclamation-triangle me-2"></i> Payment Failed</h3>
                        </div>
                        <div class="card-body text-center p-5">
                            <div class="mb-4">
                                <i class="fas fa-times-circle failure-icon"></i>
                            </div>
                            <h2 class="text-danger mb-3">Payment Not Completed</h2>
                            <p class="lead">Your payment could not be processed successfully.</p>
                            
                            <div class="alert alert-warning text-start mt-4">
                                <h5><i class="fas fa-info-circle me-2"></i> Possible Reasons:</h5>
                                <ul class="mb-0">
                                    <li>Insufficient funds in your account</li>
                                    <li>Payment gateway connection issues</li>
                                    <li>Incorrect payment details</li>
                                    <li>Transaction timeout</li>
                                </ul>
                            </div>
                            
                            <div class="mt-4">
                                <p class="mb-3">Please try again or contact our support team if the issue persists.</p>
                                <a href="javascript:history.back()" class="btn btn-primary me-2">
                                    <i class="fas fa-arrow-left me-2"></i> Try Again
                                </a>
                                <a href="index.php" class="btn btn-outline-secondary">
                                    <i class="fas fa-home me-2"></i> Return to Home
                                </a>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>

    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.1.3/dist/js/bootstrap.bundle.min.js"></script>
</body>
</html>