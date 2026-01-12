<?php
require_once 'config.php';

// Log callback for debugging
error_log("PhonePe Callback: " . date('Y-m-d H:i:s'));

// Handle GET request (redirect from PhonePe)
if ($_SERVER['REQUEST_METHOD'] === 'GET') {
    if (isset($_GET['transactionId']) && isset($_GET['merchantTransactionId'])) {
        $phonepe_transaction_id = sanitize($_GET['transactionId']);
        $merchant_transaction_id = sanitize($_GET['merchantTransactionId']);
        $code = sanitize($_GET['code'] ?? '');
        
        if ($code === 'PAYMENT_SUCCESS') {
            // Update transaction status to success
            $update_sql = "UPDATE transactions SET transaction_status = 'success', phonepe_transaction_id = ? WHERE order_id = ?";
            $stmt = mysqli_prepare($conn, $update_sql);
            mysqli_stmt_bind_param($stmt, "ss", $phonepe_transaction_id, $merchant_transaction_id);
            mysqli_stmt_execute($stmt);
            
            // Redirect to success page (emails will be sent from there)
            header("Location: payment_success.php?order_id=" . $merchant_transaction_id);
            exit;
            
        } elseif ($code === 'PAYMENT_ERROR' || $code === 'PAYMENT_PENDING' || $code === 'USER_DROPPED') {
            // Update transaction status to failed
            $update_sql = "UPDATE transactions SET transaction_status = 'failed' WHERE order_id = ?";
            $stmt = mysqli_prepare($conn, $update_sql);
            mysqli_stmt_bind_param($stmt, "s", $merchant_transaction_id);
            mysqli_stmt_execute($stmt);
            
            // Redirect to failure page
            header("Location: payment_failure.php?order_id=" . $merchant_transaction_id);
            exit;
        }
    }
}

// Handle webhook POST request
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $raw_data = file_get_contents('php://input');
    $callback_data = json_decode($raw_data, true);
    
    if ($callback_data && isset($callback_data['code'])) {
        if ($callback_data['code'] === 'PAYMENT_SUCCESS') {
            $merchant_transaction_id = $callback_data['data']['merchantTransactionId'] ?? '';
            $phonepe_transaction_id = $callback_data['data']['transactionId'] ?? '';
            
            if ($merchant_transaction_id) {
                // Update transaction status to success
                $update_sql = "UPDATE transactions SET transaction_status = 'success', phonepe_transaction_id = ? WHERE order_id = ?";
                $stmt = mysqli_prepare($conn, $update_sql);
                mysqli_stmt_bind_param($stmt, "ss", $phonepe_transaction_id, $merchant_transaction_id);
                mysqli_stmt_execute($stmt);
            }
            
            // Return success response to PhonePe
            header('Content-Type: application/json');
            echo json_encode(['success' => true, 'message' => 'Payment processed']);
            exit;
            
        } elseif ($callback_data['code'] === 'PAYMENT_ERROR') {
            $merchant_transaction_id = $callback_data['data']['merchantTransactionId'] ?? '';
            
            if ($merchant_transaction_id) {
                // Update transaction status to failed
                $update_sql = "UPDATE transactions SET transaction_status = 'failed' WHERE order_id = ?";
                $stmt = mysqli_prepare($conn, $update_sql);
                mysqli_stmt_bind_param($stmt, "s", $merchant_transaction_id);
                mysqli_stmt_execute($stmt);
            }
            
            // Return success response to PhonePe
            header('Content-Type: application/json');
            echo json_encode(['success' => true, 'message' => 'Payment failure processed']);
            exit;
        }
    }
}

// Default case
header("Location: payment_failure.php");
exit;
?>