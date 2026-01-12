<?php
require_once 'config.php';

if (isset($_GET['id'])) {
    $id = intval($_GET['id']);
    $result = mysqli_query($conn, "SELECT * FROM speaking_examples WHERE id = $id");
    
    if ($row = mysqli_fetch_assoc($result)) {
        echo json_encode([
            'success' => true,
            'audio_url' => $row['audio_file'],
            'title' => $row['title'],
            'description' => $row['description']
        ]);
    } else {
        echo json_encode(['success' => false, 'message' => 'Audio not found']);
    }
} else {
    echo json_encode(['success' => false, 'message' => 'Invalid request']);
}
?>