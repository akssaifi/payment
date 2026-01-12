<?php
require_once 'config.php';

// Set content type to JSON
header('Content-Type: application/json');

// Check if request method is POST
if ($_SERVER['REQUEST_METHOD'] !== 'POST') {
    echo json_encode(['success' => false, 'message' => 'Invalid request method']);
    exit;
}

// Get JSON input
$input = json_decode(file_get_contents('php://input'), true);

if (!$input) {
    echo json_encode(['success' => false, 'message' => 'Invalid JSON input']);
    exit;
}

// Extract data
$order_id = $input['order_id'] ?? '';
$user_name = $input['user_name'] ?? '';
$user_email = $input['user_email'] ?? '';
$user_phone = $input['user_phone'] ?? '';
$item_type = $input['item_type'] ?? '';
$item_id = $input['item_id'] ?? 0;
$item_name = $input['item_name'] ?? '';
$amount = $input['amount'] ?? 0;

// Validate required fields
if (empty($order_id) || empty($user_name) || empty($user_email) || empty($user_phone) || empty($item_type) || empty($item_id) || empty($item_name) || $amount <= 0) {
    echo json_encode(['success' => false, 'message' => 'Missing required fields']);
    exit;
}

// Sanitize inputs
$order_id = sanitize($order_id);
$user_name = sanitize($user_name);
$user_email = filter_var(sanitize($user_email), FILTER_VALIDATE_EMAIL);
$user_phone = sanitize($user_phone);
$item_type = sanitize($item_type);
$item_id = intval($item_id);
$item_name = sanitize($item_name);
$amount = floatval($amount);

if (!$user_email) {
    echo json_encode(['success' => false, 'message' => 'Invalid email address']);
    exit;
}

// Insert transaction into database
$sql = "INSERT INTO transactions (order_id, user_name, user_email, user_phone, item_type, item_id, item_name, amount, payment_method) 
        VALUES (?, ?, ?, ?, ?, ?, ?, ?, 'phonepe')";

$stmt = mysqli_prepare($conn, $sql);
mysqli_stmt_bind_param($stmt, "sssisssd", $order_id, $user_name, $user_email, $user_phone, $item_type, $item_id, $item_name, $amount);

if (!mysqli_stmt_execute($stmt)) {
    echo json_encode(['success' => false, 'message' => 'Error saving transaction to database']);
    exit;
}

// ============================================
// PHONEPE PAYMENT INTEGRATION (Simplified)
// ============================================

$merchantId = PHONEPE_MERCHANT_ID;
$saltKey = PHONEPE_SALT_KEY;
$saltIndex = PHONEPE_SALT_INDEX;
$baseUrl = PHONEPE_BASE_URL;

// Generate a unique order ID if not provided
if (empty($order_id)) {
    $order_id = 'TXN' . time() . rand(1000, 9999);
}

// Prepare payload - SIMPLIFIED VERSION
$payload = [
    "merchantId" => $merchantId,
    "merchantTransactionId" => $order_id,
    "merchantUserId" => "MUID_" . preg_replace('/[^0-9]/', '', $user_phone),
    "amount" => (int)($amount * 100), // Convert to paise
    "redirectUrl" => SITE_URL . "/phonepe_callback.php?order_id=" . $order_id,
    "redirectMode" => "REDIRECT",
    "callbackUrl" => SITE_URL . "/phonepe_callback.php",
    "mobileNumber" => $user_phone,
    "paymentInstrument" => [
        "type" => "PAY_PAGE"
    ]
];

// Encode payload
$payloadBase64 = base64_encode(json_encode($payload));

// Calculate X-VERIFY - SIMPLIFIED METHOD
$string = $payloadBase64 . "/pg/v1/pay" . $saltKey;
$sha256 = hash("sha256", $string);
$xVerify = $sha256 . "###" . $saltIndex;

// Prepare cURL request
$curl = curl_init();

curl_setopt_array($curl, [
    CURLOPT_URL => $baseUrl . "/pg/v1/pay",
    CURLOPT_RETURNTRANSFER => true,
    CURLOPT_POST => true,
    CURLOPT_POSTFIELDS => json_encode(['request' => $payloadBase64]),
    CURLOPT_HTTPHEADER => [
        "Content-Type: application/json",
        "X-VERIFY: " . $xVerify,
        "accept: application/json"
    ],
    CURLOPT_TIMEOUT => 30,
    CURLOPT_SSL_VERIFYPEER => true,
]);

$response = curl_exec($curl);
$error = curl_error($curl);
$httpCode = curl_getinfo($curl, CURLINFO_HTTP_CODE);
curl_close($curl);

// Log for debugging
error_log("PhonePe Request URL: " . $baseUrl . "/pg/v1/pay");
error_log("PhonePe Payload: " . json_encode($payload));
error_log("PhonePe X-VERIFY: " . $xVerify);
error_log("PhonePe Response HTTP Code: " . $httpCode);
error_log("PhonePe Response: " . $response);

if ($error) {
    echo json_encode([
        'success' => false,
        'message' => 'cURL Error: ' . $error
    ]);
    exit;
}

$responseData = json_decode($response, true);

if ($httpCode == 200 && isset($responseData['success']) && $responseData['success'] == true) {
    // Success - get redirect URL
    $redirectUrl = $responseData['data']['instrumentResponse']['redirectInfo']['url'] ?? '';
    
    if (!empty($redirectUrl)) {
        echo json_encode([
            'success' => true,
            'message' => 'Payment initiated successfully',
            'payment_url' => $redirectUrl,
            'order_id' => $order_id
        ]);
    } else {
        echo json_encode([
            'success' => false,
            'message' => 'No payment URL in response',
            'debug' => $responseData
        ]);
    }
} else {
    // Parse error message
    $errorMsg = 'Unknown error';
    if (isset($responseData['message'])) {
        $errorMsg = $responseData['message'];
    } elseif (isset($responseData['code'])) {
        $errorMsg = $responseData['code'];
    }
    
    echo json_encode([
        'success' => false,
        'message' => 'PhonePe Error: ' . $errorMsg,
        'debug' => [
            'http_code' => $httpCode,
            'response' => $responseData
        ]
    ]);
}
?>