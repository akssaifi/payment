<?php
require_once 'config.php';

// Create transactions table if it doesn't exist
$create_transactions_table = "CREATE TABLE IF NOT EXISTS transactions (
    id INT PRIMARY KEY AUTO_INCREMENT,
    order_id VARCHAR(50) NOT NULL UNIQUE,
    user_name VARCHAR(100) NOT NULL,
    user_email VARCHAR(100) NOT NULL,
    user_phone VARCHAR(20) NOT NULL,
    item_type VARCHAR(20) NOT NULL,
    item_id INT NOT NULL,
    item_name VARCHAR(200) NOT NULL,
    amount DECIMAL(10,2) NOT NULL,
    currency VARCHAR(3) DEFAULT 'INR',
    transaction_status ENUM('pending', 'success', 'failed', 'cancelled') DEFAULT 'pending',
    phonepe_transaction_id VARCHAR(100),
    payment_method VARCHAR(50),
    created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
    updated_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP
)";

mysqli_query($conn, $create_transactions_table);

if (!isset($_GET['type']) || !isset($_GET['id'])) {
    header('Location: index.php');
    exit;
}

$type = sanitize($_GET['type']);
$id = intval($_GET['id']);
$price = isset($_GET['price']) ? floatval($_GET['price']) : 0;
$name = isset($_GET['name']) ? urldecode($_GET['name']) : '';

if ($type === 'subject') {
    $sql = "SELECT * FROM subjects WHERE id = $id";
    $result = mysqli_query($conn, $sql);
    $item = mysqli_fetch_assoc($result);
    $item_type = 'Subject';
} elseif ($type === 'book' || $type === 'material') {
    // Both 'book' and 'material' refer to books table
    $sql = "SELECT * FROM books WHERE id = $id";
    $result = mysqli_query($conn, $sql);
    $item = mysqli_fetch_assoc($result);
    $item_type = ($type === 'material') ? 'Study Material' : 'Book';
    
    // Check if material is independent
    if ($type === 'material' && isset($item['is_independent']) && $item['is_independent'] == 0) {
        die("This material is not available for individual purchase.");
    }
    
    // Use database price if not provided in URL
    if ($price <= 0 && isset($item['price'])) {
        $price = $item['price'];
    }
    
    // Check if free
    if (isset($item['is_free']) && $item['is_free'] == 1) {
        header("Location: download.php?type=material&id=" . $id);
        exit;
    }
    
    if (empty($name) && isset($item['title'])) {
        $name = $item['title'];
    }
} else {
    die("Invalid item type.");
}

if (!$item) {
    die("Item not found.");
}

// PhonePe Configuration
define('PHONEPE_MERCHANT_ID', 'M22NL5SNTHS4B');
define('PHONEPE_CLIENT_SECRET', 'ZTYzNmY2MzUtMTJmYi00M2EzLWFjMzAtNzA0MTU1YmE0ZGRm');
define('PHONEPE_CLIENT_ID', 'M22NL5SNTHS4B_2512191335');
define('PHONEPE_CLIENT_VERSION', '1');

// Get site settings for admin email
$settings = getSettings($conn);
$admin_email = $settings['email'] ?? 'info@prepwithdaljeet.com';

// Generate unique order ID
$order_id = 'ORD_' . time() . '_' . uniqid();
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Checkout - <?php echo htmlspecialchars($name); ?></title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.1.3/dist/css/bootstrap.min.css" rel="stylesheet">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.0.0/css/all.min.css">
    <style>
        .checkout-container {
            background: linear-gradient(135deg, #f5f7fa 0%, #e4edf5 100%);
            min-height: 100vh;
            padding: 20px 0;
        }
        .checkout-card {
            border: none;
            border-radius: 15px;
            box-shadow: 0 10px 30px rgba(0,0,0,0.1);
        }
        .checkout-header {
            background: linear-gradient(135deg, #D4AF37 0%, #FFD700 100%);
            color: white;
            border-radius: 15px 15px 0 0 !important;
        }
        .order-summary {
            background-color: #f8f9fa;
            border-radius: 10px;
        }
        .payment-method-card {
            border: 2px solid #e9ecef;
            border-radius: 10px;
            transition: all 0.3s ease;
        }
        .payment-method-card.active {
            border-color: #D4AF37;
            box-shadow: 0 0 0 3px rgba(212, 175, 55, 0.25);
        }
        .btn-phonepe {
            background: linear-gradient(135deg, #0d59ff 0%, #0033cc 100%);
            color: white;
            border: none;
        }
        .btn-phonepe:hover {
            background: linear-gradient(135deg, #0033cc 0%, #0022aa 100%);
            color: white;
        }
        .form-control:focus {
            border-color: #D4AF37;
            box-shadow: 0 0 0 0.2rem rgba(212, 175, 55, 0.25);
        }
    </style>
</head>
<body>
    <div class="checkout-container">
        <div class="container py-4">
            <div class="row justify-content-center">
                <div class="col-lg-8">
                    <div class="card checkout-card">
                        <div class="card-header checkout-header text-center">
                            <h3 class="mb-0"><i class="fas fa-shopping-cart me-2"></i> Secure Checkout</h3>
                            <p class="mb-0">Complete your purchase with PhonePe</p>
                        </div>
                        <div class="card-body p-4">
                            <div class="row">
                                <div class="col-md-6">
                                    <h4 class="mb-4">Order Summary</h4>
                                    
                                    <div class="order-summary p-3 mb-4">
                                        <div class="d-flex justify-content-between mb-2">
                                            <span class="text-muted">Item:</span>
                                            <strong><?php echo htmlspecialchars($name); ?></strong>
                                        </div>
                                        <div class="d-flex justify-content-between mb-2">
                                            <span class="text-muted">Type:</span>
                                            <span class="badge bg-info"><?php echo $item_type; ?></span>
                                        </div>
                                        <div class="d-flex justify-content-between">
                                            <span class="text-muted">Price:</span>
                                            <strong class="text-primary">₹<?php echo number_format($price, 2); ?></strong>
                                        </div>
                                    </div>

                                    <h5 class="mb-3">Payment Method</h5>
                                    <div class="payment-method-card p-3 mb-4">
                                        <div class="form-check mb-2">
                                            <input class="form-check-input" type="radio" name="paymentMethod" id="phonepe" value="phonepe" checked>
                                            <label class="form-check-label" for="phonepe">
                                                <i class="fas fa-mobile-alt me-2 text-success"></i> PhonePe Payment
                                            </label>
                                        </div>
                                        <div class="alert alert-info small mt-2 mb-0">
                                            <i class="fas fa-info-circle me-1"></i> Pay securely using PhonePe UPI, Cards, Net Banking, or Wallet
                                        </div>
                                    </div>
                                </div>
                                
                                <div class="col-md-6">
                                    <h5 class="mb-3">Contact Information</h5>
                                    <form id="checkoutForm">
                                        <input type="hidden" id="itemType" value="<?php echo $type; ?>">
                                        <input type="hidden" id="itemId" value="<?php echo $id; ?>">
                                        <input type="hidden" id="itemName" value="<?php echo htmlspecialchars($name, ENT_QUOTES); ?>">
                                        <input type="hidden" id="itemPrice" value="<?php echo $price; ?>">
                                        <input type="hidden" id="orderId" value="<?php echo $order_id; ?>">
                                        
                                        <div class="mb-3">
                                            <label for="name" class="form-label">Full Name *</label>
                                            <input type="text" class="form-control" id="name" required>
                                        </div>
                                        <div class="mb-3">
                                            <label for="email" class="form-label">Email *</label>
                                            <input type="email" class="form-control" id="email" required>
                                        </div>
                                        <div class="mb-3">
                                            <label for="phone" class="form-label">Phone Number *</label>
                                            <input type="tel" class="form-control" id="phone" required>
                                        </div>
                                        
                                        <div class="d-grid gap-2 mt-4">
                                            <button type="submit" class="btn btn-phonepe btn-lg">
                                                <i class="fas fa-lock me-2"></i> Pay ₹<?php echo number_format($price, 2); ?> with PhonePe
                                            </button>
                                            <a href="javascript:history.back()" class="btn btn-outline-secondary">
                                                <i class="fas fa-arrow-left me-2"></i> Back to Product
                                            </a>
                                        </div>
                                    </form>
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
        document.getElementById('checkoutForm').addEventListener('submit', function(e) {
            e.preventDefault();
            
            // Get form values
            const name = document.getElementById('name').value;
            const email = document.getElementById('email').value;
            const phone = document.getElementById('phone').value;
            const itemType = document.getElementById('itemType').value;
            const itemId = document.getElementById('itemId').value;
            const itemName = document.getElementById('itemName').value;
            const itemPrice = document.getElementById('itemPrice').value;
            const orderId = document.getElementById('orderId').value;
            
            // Validate inputs
            if (!name || !email || !phone) {
                alert('Please fill in all required fields');
                return;
            }
            
            // Create transaction in database
            const transactionData = {
                order_id: orderId,
                user_name: name,
                user_email: email,
                user_phone: phone,
                item_type: itemType,
                item_id: itemId,
                item_name: itemName,
                amount: parseFloat(itemPrice),
                payment_method: 'phonepe'
            };
            
            // Show loading state
            const submitBtn = document.querySelector('button[type="submit"]');
            const originalText = submitBtn.innerHTML;
            submitBtn.innerHTML = '<span class="spinner-border spinner-border-sm me-2" role="status" aria-hidden="true"></span> Processing...';
            submitBtn.disabled = true;
            
            // Make AJAX call to initiate PhonePe payment
            fetch('phonepe_initiate.php', {
                method: 'POST',
                headers: {
                    'Content-Type': 'application/json',
                },
                body: JSON.stringify(transactionData)
            })
            .then(response => response.json())
            .then(data => {
                if (data.success) {
                    // Redirect to PhonePe payment page
                    window.location.href = data.payment_url;
                } else {
                    console.log('Server response:', data);
                    let errorMessage = data.message || 'An error occurred while processing your payment.';
                    if (data.debug_info) {
                        errorMessage += ' (Debug: HTTP ' + data.debug_info.http_code + ')';
                    }
                    alert('Error: ' + errorMessage);
                    submitBtn.innerHTML = originalText;
                    submitBtn.disabled = false;
                }
            })
            .catch(error => {
                console.error('Error:', error);
                alert('Payment processing failed. Please check your internet connection and try again. If the problem persists, contact support.');
                submitBtn.innerHTML = originalText;
                submitBtn.disabled = false;
            });
        });
        
        // Payment method selection
        document.querySelectorAll('input[name="paymentMethod"]').forEach(radio => {
            radio.addEventListener('change', function() {
                document.querySelectorAll('.payment-method-card').forEach(card => {
                    card.classList.remove('active');
                });
                
                if (this.checked) {
                    this.closest('.payment-method-card').classList.add('active');
                }
            });
        });
        
        // Initialize active state for default payment method
        document.getElementById('phonepe').closest('.payment-method-card').classList.add('active');
    </script>
</body>
</html>