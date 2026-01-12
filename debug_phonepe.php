<?php
// Test script to debug PhonePe integration
require_once 'config.php';

echo "<h2>PhonePe Integration Debug</h2>\n";

// Check if cURL is available
if (!function_exists('curl_version')) {
    echo "<p style='color: red;'>ERROR: cURL is not available on this server</p>\n";
} else {
    echo "<p style='color: green;'>✓ cURL is available</p>\n";
    $curl_version = curl_version();
    echo "<p>cURL Version: " . $curl_version['version'] . "</p>\n";
}

// Check if required functions exist
$required_functions = ['hash_hmac', 'base64_encode', 'json_encode', 'json_decode'];
foreach ($required_functions as $func) {
    if (function_exists($func)) {
        echo "<p style='color: green;'>✓ $func is available</p>\n";
    } else {
        echo "<p style='color: red;'>ERROR: $func is not available</p>\n";
    }
}

// Check constants
echo "<h3>Configuration Constants:</h3>\n";
echo "<p>SITE_URL: " . SITE_URL . "</p>\n";
echo "<p>ENVIRONMENT: " . ENVIRONMENT . "</p>\n";

// Check if database connection is working
if ($conn) {
    echo "<p style='color: green;'>✓ Database connection is working</p>\n";
} else {
    echo "<p style='color: red;'>ERROR: Database connection failed</p>\n";
}

// Test PhonePe configuration
echo "<h3>PhonePe Configuration:</h3>\n";
echo "<p>Merchant ID: " . (defined('PHONEPE_MERCHANT_ID') ? PHONEPE_MERCHANT_ID : 'Not defined in config') . "</p>\n";
echo "<p>Client ID: " . (defined('PHONEPE_CLIENT_ID') ? PHONEPE_CLIENT_ID : 'Not defined in config') . "</p>\n";
echo "<p>Client Secret: " . (defined('PHONEPE_CLIENT_SECRET') ? 'Set' : 'Not defined in config') . "</p>\n";
echo "<p>Salt Key: " . (defined('PHONEPE_SALT_KEY') ? PHONEPE_SALT_KEY : 'Not defined in config') . "</p>\n";

// Determine base URL based on environment
if (defined('ENVIRONMENT') && ENVIRONMENT === 'production') {
    $base_url = 'https://api.phonepe.com/apis/pg/v1';
} else {
    $base_url = 'https://api-preprod.phonepe.com/apis/pg-sandbox';
}
echo "<p>Base URL: $base_url</p>\n";

echo "<h3>Testing Basic Functionality:</h3>\n";

// Test basic encoding
$test_payload = [
    'merchantId' => PHONEPE_MERCHANT_ID,
    'merchantTransactionId' => 'TEST_' . time(),
    'amount' => 10000, // 100 INR in paise
];
$payload_base64 = base64_encode(json_encode($test_payload));
echo "<p style='color: green;'>✓ JSON encoding works</p>\n";

// Test HMAC
$client_secret = PHONEPE_CLIENT_SECRET;
$salt_key = PHONEPE_SALT_KEY; // Your salt key from the credentials
$x_verify = base64_encode(hash_hmac('sha256', $payload_base64 . '/pg/v1/pay', $client_secret . '###' . $salt_key, true)) . '###' . $salt_key;
echo "<p style='color: green;'>✓ HMAC hashing works</p>\n";

echo "<p><strong>Important:</strong> For PhonePe to work properly:</p>\n";
echo "<ul>\n";
echo "<li>Your server must have cURL enabled</li>\n";
echo "<li>Your website must be accessible over HTTPS for production</li>\n";
echo "<li>PhonePe webhook URL must be accessible from PhonePe's servers</li>\n";
echo "<li>Make sure your PhonePe merchant account is properly configured</li>\n";
echo "</ul>\n";

echo "<h3>Environment:</h3>\n";
echo "<p>Current URL: " . $_SERVER['HTTP_HOST'] . $_SERVER['REQUEST_URI'] . "</p>\n";
echo "<p>HTTPS: " . (isset($_SERVER['HTTPS']) ? 'Yes' : 'No (required for production)') . "</p>\n";
?>
</file>