<?php
require_once 'config.php';

// Enable error reporting for debugging
error_reporting(E_ALL);
ini_set('display_errors', 1);

if (isset($_GET['type']) && isset($_GET['id'])) {
    $type = sanitize($_GET['type']);
    $id = intval($_GET['id']);
    
    if ($type === 'material' || $type === 'book') {
        $result = mysqli_query($conn, "SELECT * FROM books WHERE id = $id AND status = 'published'");
        if ($result && mysqli_num_rows($result) > 0) {
            $row = mysqli_fetch_assoc($result);
            $file_url = $row['file_url'];
            $price = $row['price'];
            $is_free = $row['is_free'];
            
            // Check if the material is paid (not free)
            if (!$is_free && $price > 0) {
                // For paid materials, require order_id parameter
                if (!isset($_GET['order_id'])) {
                    die("Invalid download request. Order ID is required for paid materials.");
                }
                
                $order_id = sanitize($_GET['order_id']);
                
                // Verify the transaction
                $transaction_query = mysqli_query($conn, 
                    "SELECT * FROM transactions 
                     WHERE order_id = '$order_id' 
                     AND item_id = $id 
                     AND item_type = '$type'
                     AND transaction_status = 'success'");
                
                if (mysqli_num_rows($transaction_query) == 0) {
                    // Check if it's a different type (material vs book)
                    $alt_type = ($type === 'material') ? 'book' : 'material';
                    $transaction_query = mysqli_query($conn, 
                        "SELECT * FROM transactions 
                         WHERE order_id = '$order_id' 
                         AND item_id = $id 
                         AND item_type = '$alt_type'
                         AND transaction_status = 'success'");
                    
                    if (mysqli_num_rows($transaction_query) == 0) {
                        die("Download not authorized. Please complete your payment first or contact support.");
                    }
                }
                
                // Update download count in transaction as well
                mysqli_query($conn, 
                    "UPDATE transactions SET updated_at = CURRENT_TIMESTAMP 
                     WHERE order_id = '$order_id' 
                     AND transaction_status = 'success'");
            }
            
            // Debug: Log the file path
            error_log("Material Download - ID: $id, File: $file_url");
            
            if (!empty($file_url) && file_exists($file_url)) {
                // Track download in books table
                mysqli_query($conn, "UPDATE books SET download_count = download_count + 1 WHERE id = $id");
                
                // Get file name
                $filename = basename($file_url);
                
                // Force download
                header('Content-Description: File Transfer');
                header('Content-Type: application/octet-stream');
                header('Content-Disposition: attachment; filename="' . $filename . '"');
                header('Expires: 0');
                header('Cache-Control: must-revalidate');
                header('Pragma: public');
                header('Content-Length: ' . filesize($file_url));
                flush(); // Flush system output buffer
                readfile($file_url);
                exit;
            } else {
                // File doesn't exist - try alternative paths
                if (file_exists(__DIR__ . '/' . $file_url)) {
                    $file_url = __DIR__ . '/' . $file_url;
                    mysqli_query($conn, "UPDATE books SET download_count = download_count + 1 WHERE id = $id");
                    
                    $filename = basename($file_url);
                    header('Content-Description: File Transfer');
                    header('Content-Type: application/octet-stream');
                    header('Content-Disposition: attachment; filename="' . $filename . '"');
                    header('Expires: 0');
                    header('Cache-Control: must-revalidate');
                    header('Pragma: public');
                    header('Content-Length: ' . filesize($file_url));
                    flush();
                    readfile($file_url);
                    exit;
                } else {
                    // File not found - redirect to resources page
                    header('Location: resources.php?error=File not found');
                    exit;
                }
            }
        } else {
            header('Location: resources.php?error=Invalid material ID');
            exit;
        }
    } elseif ($type === 'example') {
        // Handle speaking examples (always free)
        $result = mysqli_query($conn, "SELECT * FROM speaking_examples WHERE id = $id AND status = 'published'");
        if ($result && mysqli_num_rows($result) > 0) {
            $row = mysqli_fetch_assoc($result);
            $file_url = $row['audio_file'];
            
            // Debug: Log the file path
            error_log("Audio Download - ID: $id, File: $file_url");
            
            if (!empty($file_url) && file_exists($file_url)) {
                // Track download
                mysqli_query($conn, "UPDATE speaking_examples SET download_count = download_count + 1 WHERE id = $id");
                
                // Get file name
                $filename = basename($file_url);
                
                // Force download
                header('Content-Description: File Transfer');
                header('Content-Type: application/octet-stream');
                header('Content-Disposition: attachment; filename="' . $filename . '"');
                header('Expires: 0');
                header('Cache-Control: must-revalidate');
                header('Pragma: public');
                header('Content-Length: ' . filesize($file_url));
                flush();
                readfile($file_url);
                exit;
            } else {
                // File doesn't exist - try alternative paths
                if (file_exists(__DIR__ . '/' . $file_url)) {
                    $file_url = __DIR__ . '/' . $file_url;
                    mysqli_query($conn, "UPDATE speaking_examples SET download_count = download_count + 1 WHERE id = $id");
                    
                    $filename = basename($file_url);
                    header('Content-Description: File Transfer');
                    header('Content-Type: application/octet-stream');
                    header('Content-Disposition: attachment; filename="' . $filename . '"');
                    header('Expires: 0');
                    header('Cache-Control: must-revalidate');
                    header('Pragma: public');
                    header('Content-Length: ' . filesize($file_url));
                    flush();
                    readfile($file_url);
                    exit;
                } else {
                    // File not found - redirect to resources page
                    header('Location: resources.php?error=Audio file not found');
                    exit;
                }
            }
        } else {
            header('Location: resources.php?error=Invalid example ID');
            exit;
        }
    } else {
        header('Location: resources.php?error=Invalid download type');
        exit;
    }
} else {
    header('Location: resources.php?error=Invalid request');
    exit;
}
?>