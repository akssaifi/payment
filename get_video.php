<?php
require_once 'config.php';

if (isset($_GET['id'])) {
    $id = intval($_GET['id']);
    $result = mysqli_query($conn, "SELECT * FROM video_resources WHERE id = $id");
    
    if ($row = mysqli_fetch_assoc($result)) {
        echo json_encode([
            'success' => true,
            'video_url' => $row['video_url'],
            'platform' => $row['platform'],
            'title' => $row['title'],
            'description' => $row['description']
        ]);
    } else {
        echo json_encode(['success' => false, 'message' => 'Video not found']);
    }
} else {
    echo json_encode(['success' => false, 'message' => 'Invalid request']);
}
?>