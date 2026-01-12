<?php
// popup-admin.php - UPDATED (NO SESSION, NO CONFIG)
// Remove require_once 'config.php';

// Start output buffering to prevent headers already sent errors
ob_start();

// Direct database connection (without config.php)
$db_host = 'localhost';
$db_user = 'u211483608_prep'; // Replace with your actual credentials
$db_pass = '+2l:KAhN'; // Replace with your actual password
$db_name = 'u211483608_prep'; // Replace with your actual database name

$conn = mysqli_connect($db_host, $db_user, $db_pass, $db_name);

if (!$conn) {
    die("Database connection failed: " . mysqli_connect_error());
}

// Set charset
mysqli_set_charset($conn, 'utf8mb4');

error_reporting(E_ALL);
ini_set('display_errors', 1);

// ... rest of your existing code ...
// Initialize variables
$success = '';
$error = '';

// Handle form submissions
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    if (isset($_POST['add_popup'])) {
        // Add new popup
        $title = mysqli_real_escape_string($conn, $_POST['title'] ?? '');
        $content = mysqli_real_escape_string($conn, $_POST['content'] ?? '');
        $button_text = mysqli_real_escape_string($conn, $_POST['button_text'] ?? '');
        $button_link = mysqli_real_escape_string($conn, $_POST['button_link'] ?? '');
        $type = mysqli_real_escape_string($conn, $_POST['type'] ?? 'info');
        $position = mysqli_real_escape_string($conn, $_POST['position'] ?? 'center');
        $bg_color = mysqli_real_escape_string($conn, $_POST['background_color'] ?? '#1A365D');
        $text_color = mysqli_real_escape_string($conn, $_POST['text_color'] ?? '#FFFFFF');
        $btn_color = mysqli_real_escape_string($conn, $_POST['button_color'] ?? '#D4AF37');
        $btn_text_color = mysqli_real_escape_string($conn, $_POST['button_text_color'] ?? '#000000');
        $show_close = isset($_POST['show_close_button']) ? 1 : 0;
        $show_delay = (int)($_POST['show_on_delay'] ?? 5);
        $show_exit = isset($_POST['show_on_exit']) ? 1 : 0;
        $show_once = isset($_POST['show_once_per_session']) ? 1 : 0;
        $is_active = isset($_POST['is_active']) ? 1 : 0;
        $priority = (int)($_POST['priority'] ?? 0);
        
        $start_date = !empty($_POST['start_date']) ? mysqli_real_escape_string($conn, $_POST['start_date']) : NULL;
        $end_date = !empty($_POST['end_date']) ? mysqli_real_escape_string($conn, $_POST['end_date']) : NULL;
        
        $query = "INSERT INTO popups (title, content, button_text, button_link, type, position, 
                  background_color, text_color, button_color, button_text_color, show_close_button, 
                  show_on_delay, show_on_exit, show_once_per_session, start_date, end_date, 
                  is_active, priority) 
                  VALUES (?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?)";
        
        $stmt = mysqli_prepare($conn, $query);
        mysqli_stmt_bind_param($stmt, "ssssssssssiiisssii", 
            $title, $content, $button_text, $button_link, $type, $position,
            $bg_color, $text_color, $btn_color, $btn_text_color, $show_close,
            $show_delay, $show_exit, $show_once, $start_date, $end_date,
            $is_active, $priority);
        
        if (mysqli_stmt_execute($stmt)) {
            $success = "Popup added successfully!";
        } else {
            $error = "Error adding popup: " . mysqli_error($conn);
        }
    }
    
    if (isset($_POST['update_popup'])) {
        // Update existing popup
        $id = (int)($_POST['popup_id'] ?? 0);
        
        if ($id > 0) {
            $title = mysqli_real_escape_string($conn, $_POST['title'] ?? '');
            $content = mysqli_real_escape_string($conn, $_POST['content'] ?? '');
            $button_text = mysqli_real_escape_string($conn, $_POST['button_text'] ?? '');
            $button_link = mysqli_real_escape_string($conn, $_POST['button_link'] ?? '');
            $type = mysqli_real_escape_string($conn, $_POST['type'] ?? 'info');
            $position = mysqli_real_escape_string($conn, $_POST['position'] ?? 'center');
            $bg_color = mysqli_real_escape_string($conn, $_POST['background_color'] ?? '#1A365D');
            $text_color = mysqli_real_escape_string($conn, $_POST['text_color'] ?? '#FFFFFF');
            $btn_color = mysqli_real_escape_string($conn, $_POST['button_color'] ?? '#D4AF37');
            $btn_text_color = mysqli_real_escape_string($conn, $_POST['button_text_color'] ?? '#000000');
            $show_close = isset($_POST['show_close_button']) ? 1 : 0;
            $show_delay = (int)($_POST['show_on_delay'] ?? 5);
            $show_exit = isset($_POST['show_on_exit']) ? 1 : 0;
            $show_once = isset($_POST['show_once_per_session']) ? 1 : 0;
            $is_active = isset($_POST['is_active']) ? 1 : 0;
            $priority = (int)($_POST['priority'] ?? 0);
            
            $start_date = !empty($_POST['start_date']) ? mysqli_real_escape_string($conn, $_POST['start_date']) : NULL;
            $end_date = !empty($_POST['end_date']) ? mysqli_real_escape_string($conn, $_POST['end_date']) : NULL;
            
            $query = "UPDATE popups SET 
                      title = ?,
                      content = ?,
                      button_text = ?,
                      button_link = ?,
                      type = ?,
                      position = ?,
                      background_color = ?,
                      text_color = ?,
                      button_color = ?,
                      button_text_color = ?,
                      show_close_button = ?,
                      show_on_delay = ?,
                      show_on_exit = ?,
                      show_once_per_session = ?,
                      start_date = ?,
                      end_date = ?,
                      is_active = ?,
                      priority = ?,
                      updated_at = NOW()
                      WHERE id = ?";
            
            $stmt = mysqli_prepare($conn, $query);
            
            // FIXED: Correct format string - 19 parameters total
            mysqli_stmt_bind_param($stmt, "ssssssssssiiisssiii", 
                $title, $content, $button_text, $button_link, $type, $position,
                $bg_color, $text_color, $btn_color, $btn_text_color, $show_close,
                $show_delay, $show_exit, $show_once, $start_date, $end_date,
                $is_active, $priority, $id);
            
            if (mysqli_stmt_execute($stmt)) {
                $success = "Popup updated successfully!";
            } else {
                $error = "Error updating popup: " . mysqli_error($conn);
            }
        }
    }
    
    if (isset($_POST['delete_popup'])) {
        // Delete popup
        $id = (int)($_POST['popup_id'] ?? 0);
        
        if ($id > 0) {
            $query = "DELETE FROM popups WHERE id = ?";
            $stmt = mysqli_prepare($conn, $query);
            mysqli_stmt_bind_param($stmt, "i", $id);
            
            if (mysqli_stmt_execute($stmt)) {
                $success = "Popup deleted successfully!";
            } else {
                $error = "Error deleting popup: " . mysqli_error($conn);
            }
        }
    }
    
    if (isset($_POST['toggle_active'])) {
        // Toggle active status
        $id = (int)($_POST['popup_id'] ?? 0);
        
        if ($id > 0) {
            $query = "UPDATE popups SET is_active = NOT is_active WHERE id = ?";
            $stmt = mysqli_prepare($conn, $query);
            mysqli_stmt_bind_param($stmt, "i", $id);
            
            if (mysqli_stmt_execute($stmt)) {
                $success = "Popup status updated!";
            } else {
                $error = "Error updating popup status: " . mysqli_error($conn);
            }
        }
    }
}

// Fetch all popups
$popups = [];
$popups_query = "SELECT * FROM popups ORDER BY priority DESC, created_at DESC";
$popups_result = mysqli_query($conn, $popups_query);
if ($popups_result) {
    $popups = mysqli_fetch_all($popups_result, MYSQLI_ASSOC);
}

// Fetch single popup for editing
$edit_popup = null;
if (isset($_GET['edit']) && is_numeric($_GET['edit'])) {
    $edit_id = (int)$_GET['edit'];
    $edit_query = "SELECT * FROM popups WHERE id = ?";
    $stmt = mysqli_prepare($conn, $edit_query);
    mysqli_stmt_bind_param($stmt, "i", $edit_id);
    mysqli_stmt_execute($stmt);
    $edit_result = mysqli_stmt_get_result($stmt);
    
    if ($edit_result && mysqli_num_rows($edit_result) > 0) {
        $edit_popup = mysqli_fetch_assoc($edit_result);
    }
}
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Manage Pop-ups - Admin Panel</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.5.1/css/all.min.css">
    <style>
        :root {
            --royal-gold: #1A365D;
            --royal-gold-light: #2D5A87;
            --royal-white: #F8FAFC;
        }
        
        body {
            background: #f8f9fa;
            font-family: 'Segoe UI', Tahoma, Geneva, Verdana, sans-serif;
            padding: 20px;
        }
        
        .admin-header {
            background: var(--royal-gold);
            color: white;
            padding: 1.5rem;
            border-radius: 10px;
            margin-bottom: 2rem;
        }
        
        .card {
            border: none;
            border-radius: 10px;
            box-shadow: 0 3px 10px rgba(0,0,0,0.08);
            margin-bottom: 20px;
        }
        
        .card-header {
            background: linear-gradient(135deg, var(--royal-gold), var(--royal-gold-light));
            color: white;
            border-radius: 10px 10px 0 0 !important;
            padding: 1rem;
        }
        
        .btn-admin {
            background: linear-gradient(135deg, var(--royal-gold), var(--royal-gold-light));
            color: white;
            border: none;
            padding: 8px 20px;
            border-radius: 6px;
            font-weight: 600;
        }
        
        .btn-admin:hover {
            transform: translateY(-2px);
            box-shadow: 0 5px 15px rgba(26, 54, 93, 0.3);
            color: white;
        }
        
        .popup-preview {
            border: 2px dashed #dee2e6;
            border-radius: 8px;
            padding: 20px;
            background: white;
            margin-top: 10px;
        }
        
        .status-badge {
            padding: 5px 10px;
            border-radius: 20px;
            font-size: 0.85rem;
            font-weight: 600;
        }
        
        .status-active {
            background: #d4edda;
            color: #155724;
        }
        
        .status-inactive {
            background: #f8d7da;
            color: #721c24;
        }
        
        .form-section {
            background: #f8f9fa;
            padding: 1rem;
            border-radius: 6px;
            margin-bottom: 1rem;
        }
        
        .form-section-title {
            font-size: 1rem;
            font-weight: 600;
            color: var(--royal-gold);
            margin-bottom: 0.75rem;
        }
        
        .popup-field-group {
            display: grid;
            grid-template-columns: repeat(auto-fit, minmax(200px, 1fr));
            gap: 1rem;
        }
        
        .template-options {
            display: grid;
            grid-template-columns: repeat(auto-fit, minmax(200px, 1fr));
            gap: 0.75rem;
            margin-top: 0.75rem;
        }
        
        .template-card {
            border: 1px solid #dee2e6;
            border-radius: 6px;
            padding: 0.75rem;
            cursor: pointer;
            transition: all 0.3s ease;
            background: white;
            font-size: 0.9rem;
        }
        
        .template-card:hover {
            border-color: var(--royal-gold);
            transform: translateY(-2px);
        }
        
        .template-card.active {
            border-color: var(--royal-gold);
            background: rgba(26, 54, 93, 0.05);
        }
        
        .template-title {
            font-weight: 600;
            margin-bottom: 0.25rem;
            color: var(--royal-gold);
            font-size: 0.9rem;
        }
        
        .template-desc {
            font-size: 0.8rem;
            color: #6c757d;
        }
        
        .priority-slider-container {
            padding: 0.5rem;
            background: white;
            border-radius: 6px;
            border: 1px solid #dee2e6;
        }
        
        .priority-value {
            display: inline-block;
            min-width: 30px;
            text-align: center;
            font-weight: bold;
            color: var(--royal-gold);
        }
        
        @media (max-width: 768px) {
            .popup-field-group {
                grid-template-columns: 1fr;
            }
            
            .template-options {
                grid-template-columns: 1fr;
            }
        }
    </style>
</head>
<body>
    <div class="container-fluid">
            <div class="admin-header">
        <h1 class="h4 mb-0"><i class="fas fa-bullhorn me-2"></i> Pop-up Manager</h1>
        <p class="mb-0">Manage website pop-ups and notifications</p>
       
    </div>
        
        <?php if($error): ?>
            <div class="alert alert-danger alert-dismissible fade show" role="alert">
                <?php echo htmlspecialchars($error); ?>
                <button type="button" class="btn-close" data-bs-dismiss="alert"></button>
            </div>
        <?php endif; ?>
        
        <?php if($success): ?>
            <div class="alert alert-success alert-dismissible fade show" role="alert">
                <?php echo htmlspecialchars($success); ?>
                <button type="button" class="btn-close" data-bs-dismiss="alert"></button>
            </div>
        <?php endif; ?>
        
        <div class="row">
            <!-- Add/Edit Form -->
            <div class="col-lg-6">
                <div class="card">
                    <div class="card-header">
                        <h5 class="mb-0">
                            <i class="fas fa-<?php echo $edit_popup ? 'edit' : 'plus'; ?> me-2"></i>
                            <?php echo $edit_popup ? 'Edit Pop-up' : 'Add New Pop-up'; ?>
                        </h5>
                    </div>
                    <div class="card-body">
                        <form method="POST" action="" id="popupForm">
                            <?php if($edit_popup): ?>
                                <input type="hidden" name="popup_id" value="<?php echo $edit_popup['id']; ?>">
                            <?php endif; ?>
                            
                            <div class="form-section">
                                <h6 class="form-section-title">Basic Information</h6>
                                <div class="popup-field-group">
                                    <div class="mb-3">
                                        <label class="form-label fw-bold">Title *</label>
                                        <input type="text" name="title" class="form-control" 
                                               value="<?php echo $edit_popup ? htmlspecialchars($edit_popup['title']) : ''; ?>" 
                                               required placeholder="Enter pop-up title">
                                    </div>
                                    
                                    <div class="mb-3">
                                        <label class="form-label fw-bold">Type</label>
                                        <select name="type" class="form-select">
                                            <option value="info" <?php echo ($edit_popup && $edit_popup['type'] == 'info') ? 'selected' : ''; ?>>Information</option>
                                            <option value="promo" <?php echo ($edit_popup && $edit_popup['type'] == 'promo') ? 'selected' : ''; ?>>Promotional</option>
                                            <option value="alert" <?php echo ($edit_popup && $edit_popup['type'] == 'alert') ? 'selected' : ''; ?>>Alert</option>
                                            <option value="newsletter" <?php echo ($edit_popup && $edit_popup['type'] == 'newsletter') ? 'selected' : ''; ?>>Newsletter</option>
                                        </select>
                                    </div>
                                </div>
                            </div>
                            
                            <div class="form-section">
                                <h6 class="form-section-title">Content</h6>
                                <div class="mb-3">
                                    <label class="form-label fw-bold">Main Message *</label>
                                    <textarea name="content" class="form-control" rows="3" required 
                                              placeholder="Enter your main message here"><?php echo $edit_popup ? htmlspecialchars($edit_popup['content']) : ''; ?></textarea>
                                    <small class="text-muted">Brief message that will appear in the pop-up</small>
                                </div>
                                
                                <div class="popup-field-group">
                                    <div class="mb-3">
                                        <label class="form-label fw-bold">Button Text (Optional)</label>
                                        <input type="text" name="button_text" class="form-control" 
                                               value="<?php echo $edit_popup ? htmlspecialchars($edit_popup['button_text'] ?? '') : ''; ?>" 
                                               placeholder="e.g., Learn More, Download Now">
                                        <small class="text-muted">Leave empty if no button needed</small>
                                    </div>
                                    
                                    <div class="mb-3">
                                        <label class="form-label fw-bold">Button Link (Optional)</label>
                                        <input type="url" name="button_link" class="form-control" 
                                               value="<?php echo $edit_popup ? htmlspecialchars($edit_popup['button_link'] ?? '') : ''; ?>" 
                                               placeholder="https://example.com/action">
                                        <small class="text-muted">Required if button text is provided</small>
                                    </div>
                                </div>
                            </div>
                            
                            <div class="form-section">
                                <h6 class="form-section-title">Quick Templates</h6>
                                <div class="template-options">
                                    <div class="template-card" onclick="useTemplate('promo')">
                                        <div class="template-title">Promotional Offer</div>
                                        <div class="template-desc">Offer discounts or special deals</div>
                                    </div>
                                    <div class="template-card" onclick="useTemplate('newsletter')">
                                        <div class="template-title">Newsletter Signup</div>
                                        <div class="template-desc">Collect email subscriptions</div>
                                    </div>
                                    <div class="template-card" onclick="useTemplate('alert')">
                                        <div class="template-title">Important Alert</div>
                                        <div class="template-desc">Urgent announcements</div>
                                    </div>
                                    <div class="template-card" onclick="useTemplate('info')">
                                        <div class="template-title">Information</div>
                                        <div class="template-desc">General information</div>
                                    </div>
                                </div>
                            </div>
                            
                            <div class="form-section">
                                <h6 class="form-section-title">Appearance & Behavior</h6>
                                <div class="popup-field-group">
                                    <div class="mb-3">
                                        <label class="form-label fw-bold">Position</label>
                                        <select name="position" class="form-select">
                                            <option value="center" <?php echo ($edit_popup && $edit_popup['position'] == 'center') ? 'selected' : ''; ?>>Center</option>
                                            <option value="bottom-right" <?php echo ($edit_popup && $edit_popup['position'] == 'bottom-right') ? 'selected' : ''; ?>>Bottom Right</option>
                                            <option value="bottom-left" <?php echo ($edit_popup && $edit_popup['position'] == 'bottom-left') ? 'selected' : ''; ?>>Bottom Left</option>
                                            <option value="top-center" <?php echo ($edit_popup && $edit_popup['position'] == 'top-center') ? 'selected' : ''; ?>>Top Center</option>
                                        </select>
                                    </div>
                                    
                                    <div class="mb-3">
                                        <label class="form-label fw-bold">Show Delay (seconds)</label>
                                        <input type="number" name="show_on_delay" class="form-control" min="0" max="60" 
                                               value="<?php echo $edit_popup ? $edit_popup['show_on_delay'] : '5'; ?>">
                                    </div>
                                </div>
                                
                                <div class="popup-field-group">
                                    <div class="mb-3">
                                        <label class="form-label fw-bold">Background Color</label>
                                        <input type="color" name="background_color" class="form-control form-control-color" 
                                               value="<?php echo $edit_popup ? $edit_popup['background_color'] : '#1A365D'; ?>">
                                    </div>
                                    
                                    <div class="mb-3">
                                        <label class="form-label fw-bold">Text Color</label>
                                        <input type="color" name="text_color" class="form-control form-control-color" 
                                               value="<?php echo $edit_popup ? $edit_popup['text_color'] : '#FFFFFF'; ?>">
                                    </div>
                                </div>
                                
                                <div class="popup-field-group">
                                    <div class="mb-3">
                                        <label class="form-label fw-bold">Button Color</label>
                                        <input type="color" name="button_color" class="form-control form-control-color" 
                                               value="<?php echo $edit_popup ? $edit_popup['button_color'] : '#D4AF37'; ?>">
                                    </div>
                                    
                                    <div class="mb-3">
                                        <label class="form-label fw-bold">Button Text Color</label>
                                        <input type="color" name="button_text_color" class="form-control form-control-color" 
                                               value="<?php echo $edit_popup ? $edit_popup['button_text_color'] : '#000000'; ?>">
                                    </div>
                                </div>
                                
                                <div class="row">
                                    <div class="col-md-6 mb-3">
                                        <label class="form-label fw-bold">Priority (0-10)</label>
                                        <div class="priority-slider-container">
                                            <input type="range" name="priority" class="form-range" min="0" max="10" 
                                                   value="<?php echo $edit_popup ? $edit_popup['priority'] : '0'; ?>"
                                                   oninput="document.getElementById('priorityValue').textContent = this.value; document.getElementById('priorityValue').style.color = this.value >= 8 ? '#198754' : this.value >= 5 ? '#ffc107' : '#dc3545';">
                                            <div class="text-center mt-2">
                                                Priority: <span id="priorityValue" class="priority-value"><?php echo $edit_popup ? $edit_popup['priority'] : '0'; ?></span>
                                            </div>
                                        </div>
                                    </div>
                                    
                                    <div class="col-md-6 mb-3">
                                        <label class="form-label fw-bold">Date Range (Optional)</label>
                                        <input type="date" name="start_date" class="form-control mb-2" 
                                               value="<?php echo $edit_popup && $edit_popup['start_date'] ? $edit_popup['start_date'] : ''; ?>">
                                        <input type="date" name="end_date" class="form-control" 
                                               value="<?php echo $edit_popup && $edit_popup['end_date'] ? $edit_popup['end_date'] : ''; ?>">
                                    </div>
                                </div>
                                
                                <div class="row mb-3">
                                    <div class="col-md-3">
                                        <div class="form-check">
                                            <input class="form-check-input" type="checkbox" name="show_close_button" 
                                                   <?php echo ($edit_popup && $edit_popup['show_close_button']) || !$edit_popup ? 'checked' : ''; ?>>
                                            <label class="form-check-label">Close Button</label>
                                        </div>
                                    </div>
                                    
                                    <div class="col-md-3">
                                        <div class="form-check">
                                            <input class="form-check-input" type="checkbox" name="show_on_exit" 
                                                   <?php echo ($edit_popup && $edit_popup['show_on_exit']) ? 'checked' : ''; ?>>
                                            <label class="form-check-label">On Exit Intent</label>
                                        </div>
                                    </div>
                                    
                                    <div class="col-md-3">
                                        <div class="form-check">
                                            <input class="form-check-input" type="checkbox" name="show_once_per_session" 
                                                   <?php echo ($edit_popup && $edit_popup['show_once_per_session']) || !$edit_popup ? 'checked' : ''; ?>>
                                            <label class="form-check-label">Once/Session</label>
                                        </div>
                                    </div>
                                    
                                    <div class="col-md-3">
                                        <div class="form-check">
                                            <input class="form-check-input" type="checkbox" name="is_active" 
                                                   <?php echo ($edit_popup && $edit_popup['is_active']) || !$edit_popup ? 'checked' : ''; ?>>
                                            <label class="form-check-label">Active</label>
                                        </div>
                                    </div>
                                </div>
                            </div>
                            
                            <div class="d-flex justify-content-between">
                                <?php if($edit_popup): ?>
                                    <button type="submit" name="update_popup" class="btn btn-admin">
                                        <i class="fas fa-save me-2"></i> Update Pop-up
                                    </button>
                                    <a href="popup-admin.php" class="btn btn-outline-secondary">
                                        <i class="fas fa-times me-2"></i> Cancel
                                    </a>
                                <?php else: ?>
                                    <button type="submit" name="add_popup" class="btn btn-admin">
                                        <i class="fas fa-plus me-2"></i> Add Pop-up
                                    </button>
                                <?php endif; ?>
                            </div>
                        </form>
                    </div>
                </div>
            </div>
            
            <!-- Pop-ups List -->
            <div class="col-lg-6">
                <div class="card">
                    <div class="card-header">
                        <h5 class="mb-0"><i class="fas fa-list me-2"></i> All Pop-ups (<?php echo count($popups); ?>)</h5>
                    </div>
                    <div class="card-body">
                        <?php if(empty($popups)): ?>
                            <div class="text-center py-4">
                                <i class="fas fa-inbox fa-2x text-muted mb-3"></i>
                                <p class="text-muted mb-0">No pop-ups yet</p>
                                <small>Click "Add Pop-up" to create your first one</small>
                            </div>
                        <?php else: ?>
                            <div class="table-responsive">
                                <table class="table table-sm">
                                    <thead>
                                        <tr>
                                            <th>Title</th>
                                            <th>Type</th>
                                            <th>Priority</th>
                                            <th>Status</th>
                                            <th>Actions</th>
                                        </tr>
                                    </thead>
                                    <tbody>
                                        <?php foreach($popups as $popup): ?>
                                            <tr>
                                                <td>
                                                    <strong><?php echo htmlspecialchars(substr($popup['title'], 0, 20)); ?><?php echo strlen($popup['title']) > 20 ? '...' : ''; ?></strong>
                                                    <?php if(!empty($popup['button_text'])): ?>
                                                        <br><small class="text-muted">Button: <?php echo htmlspecialchars($popup['button_text']); ?></small>
                                                    <?php endif; ?>
                                                </td>
                                                <td>
                                                    <span class="badge bg-secondary">
                                                        <?php echo ucfirst($popup['type']); ?>
                                                    </span>
                                                </td>
                                                <td>
                                                    <span class="badge <?php echo $popup['priority'] >= 8 ? 'bg-success' : ($popup['priority'] >= 5 ? 'bg-warning' : 'bg-danger'); ?>">
                                                        <?php echo $popup['priority']; ?>
                                                    </span>
                                                </td>
                                                <td>
                                                    <span class="status-badge <?php echo $popup['is_active'] ? 'status-active' : 'status-inactive'; ?>">
                                                        <?php echo $popup['is_active'] ? 'Active' : 'Inactive'; ?>
                                                    </span>
                                                </td>
                                                <td>
                                                    <div class="btn-group btn-group-sm">
                                                        <a href="popup-admin.php?edit=<?php echo $popup['id']; ?>" class="btn btn-outline-primary btn-sm">
                                                            <i class="fas fa-edit"></i>
                                                        </a>
                                                        <form method="POST" style="display: inline;">
                                                            <input type="hidden" name="popup_id" value="<?php echo $popup['id']; ?>">
                                                            <button type="submit" name="toggle_active" class="btn btn-outline-<?php echo $popup['is_active'] ? 'warning' : 'success'; ?> btn-sm">
                                                                <i class="fas fa-power-off"></i>
                                                            </button>
                                                        </form>
                                                        <form method="POST" style="display: inline;" onsubmit="return confirm('Are you sure you want to delete this pop-up?');">
                                                            <input type="hidden" name="popup_id" value="<?php echo $popup['id']; ?>">
                                                            <button type="submit" name="delete_popup" class="btn btn-outline-danger btn-sm">
                                                                <i class="fas fa-trash"></i>
                                                            </button>
                                                        </form>
                                                    </div>
                                                </td>
                                            </tr>
                                        <?php endforeach; ?>
                                    </tbody>
                                </table>
                            </div>
                        <?php endif; ?>
                    </div>
                </div>
                
                <!-- Quick Stats -->
                <div class="row">
                    <div class="col-md-12">
                        <div class="card">
                            <div class="card-body text-center py-3">
                                <h5 class="mb-0"><?php echo count(array_filter($popups, fn($p) => $p['is_active'])); ?> / <?php echo count($popups); ?></h5>
                                <p class="text-muted mb-0 small">Active Pop-ups</p>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>
    
    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/js/bootstrap.bundle.min.js"></script>
    <script>
        // Template presets
        const templates = {
            promo: {
                title: "Special Offer!",
                content: "Get 20% off on all courses this month. Limited time offer!",
                type: "promo",
                button_text: "Claim Offer",
                button_link: "https://prepwithdaljeet.com/all_courses.php",
                bg_color: "#DC3545",
                text_color: "#FFFFFF",
                btn_color: "#FFFFFF",
                btn_text_color: "#DC3545"
            },
            newsletter: {
                title: "Subscribe to Newsletter",
                content: "Get weekly tips, resources, and course updates delivered to your inbox.",
                type: "newsletter",
                button_text: "Subscribe Now",
                button_link: "#",
                bg_color: "#17A2B8",
                text_color: "#FFFFFF",
                btn_color: "#FFFFFF",
                btn_text_color: "#17A2B8"
            },
            alert: {
                title: "Important Announcement",
                content: "New course batches starting next week. Register now to secure your seat!",
                type: "alert",
                button_text: "Learn More",
                button_link: "https://prepwithdaljeet.com/courses.php",
                bg_color: "#FFC107",
                text_color: "#000000",
                btn_color: "#000000",
                btn_text_color: "#FFFFFF"
            },
            info: {
                title: "Information",
                content: "New study materials have been added to your course dashboard.",
                type: "info",
                button_text: "View Materials",
                button_link: "https://prepwithdaljeet.com/resources.php",
                bg_color: "#1A365D",
                text_color: "#FFFFFF",
                btn_color: "#D4AF37",
                btn_text_color: "#000000"
            }
        };
        
        // Initialize priority display
        document.addEventListener('DOMContentLoaded', function() {
            const priorityValue = document.getElementById('priorityValue');
            if (priorityValue) {
                const initialValue = priorityValue.textContent;
                priorityValue.style.color = initialValue >= 8 ? '#198754' : initialValue >= 5 ? '#ffc107' : '#dc3545';
            }
        });
        
        // Use template function
        function useTemplate(templateKey) {
            const template = templates[templateKey];
            const form = document.getElementById('popupForm');
            
            // Set form values
            form.querySelector('[name="title"]').value = template.title;
            form.querySelector('[name="content"]').value = template.content;
            form.querySelector('[name="type"]').value = template.type;
            form.querySelector('[name="button_text"]').value = template.button_text;
            form.querySelector('[name="button_link"]').value = template.button_link;
            form.querySelector('[name="background_color"]').value = template.bg_color;
            form.querySelector('[name="text_color"]').value = template.text_color;
            form.querySelector('[name="button_color"]').value = template.btn_color;
            form.querySelector('[name="button_text_color"]').value = template.btn_text_color;
            
            // Highlight selected template
            document.querySelectorAll('.template-card').forEach(card => {
                card.classList.remove('active');
            });
            event.currentTarget.classList.add('active');
            
            // Show preview
            showPopupPreview();
        }
        
        // Show popup preview
        function showPopupPreview() {
            // You can implement a live preview here if needed
            console.log('Preview updated');
        }
    </script>
</body>
</html>