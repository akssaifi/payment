<?php
// debug.php - Add this temporarily to your directory
error_reporting(E_ALL);
ini_set('display_errors', 1);
ini_set('log_errors', 1);
ini_set('error_log', 'php_errors.log');

echo "Testing PHP configuration...<br>";
echo "PHP Version: " . phpversion() . "<br>";
echo "Session Status: " . session_status() . "<br>";
echo "Session ID: " . session_id() . "<br>";

// Test database connection
$conn = mysqli_connect('localhost', 'u211483608_prep', '+2l:KAhN', 'u211483608_prep');
if ($conn) {
    echo "Database connection: OK<br>";
} else {
    echo "Database connection: FAILED - " . mysqli_connect_error() . "<br>";
}

// Test session
session_start();
$_SESSION['test'] = 'Working';
echo "Session test: " . ($_SESSION['test'] ?? 'Not set') . "<br>";
?>