<?php
require_once 'config.php';
$settings = getSettings($conn);

// Get ALL independent materials (both free and paid)
$independent_materials = mysqli_query($conn, 
    "SELECT * FROM books 
     WHERE is_independent = 1 
     AND status = 'published' 
     ORDER BY created_at DESC 
     LIMIT 12");

// Get speaking examples with audio files
$speaking_examples = mysqli_query($conn, 
    "SELECT * FROM speaking_examples 
     WHERE status = 'published' 
     AND audio_file IS NOT NULL 
     AND audio_file != '' 
     ORDER BY created_at DESC 
     LIMIT 12");

// Get video resources
$video_resources = mysqli_query($conn, 
    "SELECT * FROM video_resources 
     WHERE status = 'published' 
     AND video_url IS NOT NULL 
     AND video_url != '' 
     ORDER BY created_at DESC 
     LIMIT 12");

include 'header.php';
?>

<div class="container-custom py-5">
    <!-- Page Header -->
    <div class="text-center mb-5">
        <nav aria-label="breadcrumb" class="mb-4">
            <ol class="breadcrumb bg-light p-3 rounded-3 justify-content-center">
                <li class="breadcrumb-item"><a href="index.php" class="text-gold">Home</a></li>
                <li class="breadcrumb-item active text-dark">Resources</li>
            </ol>
        </nav>
        
        <span class="text-gold fw-bold text-uppercase letter-spacing-2 d-block mb-2">Learning Materials</span>
        <h1 class="display-3 fw-bold mb-3 text-dark">Independent Study Materials</h1>
        <p class="lead text-muted mb-4">Access our collection of independent study materials (both free and premium)</p>
    </div>
    
    <!-- Resource Stats -->
    <div class="row g-4 mb-5">
        <div class="col-md-4">
            <div class="resource-stat-card bg-white p-4 rounded-3 text-center border border-royal-gold shadow-sm">
                <div class="resource-stat-icon mb-3 mx-auto">
                    <i class="fas fa-book text-gold"></i>
                </div>
                <div class="h2 fw-bold mb-2 text-gold">
                    <?php 
                    $independent_count = mysqli_fetch_assoc(mysqli_query($conn, 
                        "SELECT COUNT(*) as count FROM books 
                         WHERE is_independent = 1 
                         AND status = 'published'"));
                    echo $independent_count['count'] ?? 0;
                    ?>
                </div>
                <div class="text-dark">Independent Materials</div>
            </div>
        </div>
        <div class="col-md-4">
            <div class="resource-stat-card bg-white p-4 rounded-3 text-center border border-royal-gold shadow-sm">
                <div class="resource-stat-icon mb-3 mx-auto">
                    <i class="fas fa-microphone text-gold"></i>
                </div>
                <div class="h2 fw-bold mb-2 text-gold">
                    <?php 
                    $speaking_count = mysqli_fetch_assoc(mysqli_query($conn, 
                        "SELECT COUNT(*) as count FROM speaking_examples 
                         WHERE status = 'published'"));
                    echo $speaking_count['count'] ?? 0;
                    ?>
                </div>
                <div class="text-dark">Speaking Examples</div>
            </div>
        </div>
        <div class="col-md-4">
            <div class="resource-stat-card bg-white p-4 rounded-3 text-center border border-royal-gold shadow-sm">
                <div class="resource-stat-icon mb-3 mx-auto">
                    <i class="fas fa-play-circle text-gold"></i>
                </div>
                <div class="h2 fw-bold mb-2 text-gold">
                    <?php 
                    $video_count = mysqli_fetch_assoc(mysqli_query($conn, 
                        "SELECT COUNT(*) as count FROM video_resources 
                         WHERE status = 'published'"));
                    echo $video_count['count'] ?? 0;
                    ?>
                </div>
                <div class="text-dark">Video Resources</div>
            </div>
        </div>
    </div>
    
    <!-- Independent Study Materials Section -->
    <section id="independent-materials" class="mb-5">
        <div class="d-flex justify-content-between align-items-center mb-4">
            <div>
                <h2 class="fw-bold text-dark mb-2">
                    <i class="fas fa-book me-3 text-gold"></i>Independent Study Materials
                </h2>
                <p class="text-muted">Browse all independent study materials (both free and premium)</p>
            </div>
        </div>
        
        <div class="row g-4 materials-container">
            <?php 
            $material_count = 0;
            if ($independent_materials && mysqli_num_rows($independent_materials) > 0):
                while($material = mysqli_fetch_assoc($independent_materials)): 
                $material_count++;
                
                // Check if material has file
                $has_file = !empty($material['file_url']) && $material['file_url'] != '';
                
                // Get file extension safely
                $file_extension = '';
                if ($has_file) {
                    $file_parts = explode('.', $material['file_url']);
                    $file_extension = strtolower(end($file_parts));
                }
                
                // Determine icon based on file extension
                $file_icon = 'fa-file';
                if ($has_file) {
                    if ($file_extension === 'pdf') {
                        $file_icon = 'fa-file-pdf';
                    } elseif (in_array($file_extension, ['doc', 'docx'])) {
                        $file_icon = 'fa-file-word';
                    } elseif ($file_extension === 'txt') {
                        $file_icon = 'fa-file-alt';
                    }
                }
                
                // Check pricing
                $is_free = isset($material['is_free']) ? $material['is_free'] : 1;
                $price = isset($material['price']) && $material['price'] > 0 ? $material['price'] : 0;
                
                
                ?>
                
                <div class="col-lg-4 col-md-6 material-item">
                    <div class="material-card bg-white p-4 rounded-3 h-100 border border-royal-gold position-relative">
                        <!-- Material Type Badge -->
                        <div class="material-type-badge mb-3">
                            <?php if($is_free == 1): ?>
                                <span class="badge bg-success">FREE</span>
                            <?php else: ?>
                                <span class="badge bg-warning text-dark">PREMIUM</span>
                                <?php if($price > 0): ?>
                                    <span class="badge bg-info ms-1">₹<?php echo number_format($price, 2); ?></span>
                                <?php endif; ?>
                            <?php endif; ?>
                        </div>
                        
                        <!-- Cover Image -->
                        <?php if(!empty($material['cover_image'])): ?>
                        <div class="cover-image mb-3">
                            <img src="<?php echo htmlspecialchars($material['cover_image']); ?>" 
                                 alt="<?php echo htmlspecialchars($material['title']); ?>" 
                                 class="img-fluid rounded" style="width: 100%; height: 200px; object-fit: cover;">
                        </div>
                        <?php endif; ?>
                        
                        <!-- File Icon and Stats -->
                        <div class="d-flex justify-content-between align-items-start mb-3">
                            <div class="material-icon me-3">
                                <i class="fas <?php echo $file_icon; ?> text-gold" style="font-size: 24px;"></i>
                            </div>
                            <div class="material-stats">
                                <?php if($has_file): ?>
                                <small class="text-muted">
                                    <i class="fas fa-download me-1"></i> 
                                    <?php echo $material['download_count'] ?? 0; ?>
                                </small>
                                <?php endif; ?>
                            </div>
                        </div>
                        
                        <!-- Title -->
                        <h5 class="fw-bold text-dark mb-3">
                            <?php echo htmlspecialchars($material['title']); ?>
                        </h5>
                        
                        <!-- Author -->
                        <?php if(!empty($material['author'])): ?>
                        <p class="text-muted small mb-3">
                            <i class="fas fa-user me-2"></i>
                            <?php echo htmlspecialchars($material['author']); ?>
                        </p>
                        <?php endif; ?>
                        
                        <!-- Description -->
                        <?php if(!empty($material['description'])): ?>
                        <p class="text-muted mb-4">
                            <?php echo htmlspecialchars(substr($material['description'], 0, 100)); ?>
                            <?php if(strlen($material['description']) > 100): ?>...<?php endif; ?>
                        </p>
                        <?php endif; ?>
                        
                        <!-- Action Buttons -->
                        <div class="d-flex justify-content-between align-items-center mt-auto">
                            <?php if($has_file && $is_free == 1): ?>
                                <!-- Free Download Button -->
                                <a href="download.php?type=material&id=<?php echo $material['id']; ?>" 
                                   class="btn-royal btn-sm" target="_blank">
                                    <i class="fas fa-download me-2"></i> Download
                                </a>
                            <?php elseif($has_file && $is_free == 0 && $price > 0): ?>
                                <!-- Purchase Button for Premium -->
                                <a href="checkout.php?type=material&id=<?php echo $material['id']; ?>&name=<?php echo urlencode($material['title']); ?>&price=<?php echo $price; ?>" 
                                   class="btn-warning btn-sm">
                                    <i class="fas fa-shopping-cart me-2"></i> Purchase
                                </a>
                            <?php else: ?>
                                <!-- No File Available -->
                                <span class="btn btn-outline-secondary btn-sm" disabled>
                                    <i class="fas fa-info-circle me-2"></i> No File
                                </span>
                            <?php endif; ?>
                            
                            <!-- File Format Badge -->
                            <?php if($has_file): ?>
                                <span class="badge badge-gold">
                                    <?php 
                                    if(!empty($material['file_format'])) {
                                        echo strtoupper($material['file_format']);
                                    } elseif(!empty($file_extension)) {
                                        echo strtoupper($file_extension);
                                    } else {
                                        echo 'FILE';
                                    }
                                    ?>
                                </span>
                            <?php else: ?>
                                <span class="badge badge-secondary">No File</span>
                            <?php endif; ?>
                        </div>
                    </div>
                </div>
                <?php endwhile; ?>
            <?php else: ?>
                <!-- No Materials Available -->
                <div class="col-12">
                    <div class="text-center py-5">
                        <div class="icon-circle-lg mx-auto mb-4">
                            <i class="fas fa-book"></i>
                        </div>
                        <h3 class="fw-bold text-dark mb-3">No Independent Materials Available</h3>
                        <p class="text-muted">Check back later for independent study materials.</p>
                    </div>
                </div>
            <?php endif; ?>
        </div>
    </section>
    
    <!-- Speaking Examples Section -->
    <section id="speaking-examples" class="mb-5">
        <div class="d-flex justify-content-between align-items-center mb-4">
            <div>
                <h2 class="fw-bold text-dark mb-2">
                    <i class="fas fa-microphone me-3 text-gold"></i>Speaking Examples
                </h2>
                <p class="text-muted">Listen to high-scoring speaking samples with transcripts</p>
            </div>
        </div>
        
        <div class="row g-4 examples-container">
            <?php 
            $example_count = 0;
            if ($speaking_examples && mysqli_num_rows($speaking_examples) > 0):
                while($example = mysqli_fetch_assoc($speaking_examples)): 
                $example_count++;
                $has_transcript = !empty($example['transcript']);
                ?>
                <div class="col-lg-4 col-md-6 example-item">
                    <div class="example-card bg-white p-4 rounded-3 h-100 border border-royal-gold">
                        <!-- Icon and Level Badge -->
                        <div class="d-flex justify-content-between align-items-start mb-3">
                            <div class="example-icon me-3">
                                <i class="fas fa-headphones text-gold" style="font-size: 24px;"></i>
                            </div>
                            <div class="level-badge">
                                <span class="badge level-<?php echo htmlspecialchars($example['level'] ?? 'intermediate'); ?>">
                                    <?php echo ucfirst($example['level'] ?? 'Intermediate'); ?>
                                </span>
                                <?php if($has_transcript): ?>
                                <span class="badge badge-transcript ms-1">
                                    <i class="fas fa-file-alt me-1"></i> Transcript
                                </span>
                                <?php endif; ?>
                            </div>
                        </div>
                        
                        <!-- Title -->
                        <h5 class="fw-bold text-dark mb-3">
                            <?php echo htmlspecialchars($example['title']); ?>
                        </h5>
                        
                        <!-- Description -->
                        <?php if(!empty($example['description'])): ?>
                        <p class="text-muted mb-3">
                            <?php echo htmlspecialchars(substr($example['description'], 0, 100)); ?>
                            <?php if(strlen($example['description']) > 100): ?>...<?php endif; ?>
                        </p>
                        <?php endif; ?>
                        
                        <!-- Duration -->
                        <?php if(!empty($example['duration'])): ?>
                        <p class="text-muted small mb-4">
                            <i class="fas fa-clock me-2"></i>Duration: <?php echo htmlspecialchars($example['duration']); ?>
                        </p>
                        <?php endif; ?>
                        
                        <!-- Audio Controls -->
                        <div class="d-flex gap-2">
                            <button class="btn-royal btn-sm flex-grow-1" 
                                    onclick="playAudio(<?php echo $example['id']; ?>, '<?php echo htmlspecialchars(addslashes($example['title'])); ?>')">
                                <i class="fas fa-play me-2"></i> Play Audio
                            </button>
                            <?php if(!empty($example['audio_file'])): ?>
                            <a href="download.php?type=example&id=<?php echo $example['id']; ?>" 
                               class="btn btn-outline-gold btn-sm" target="_blank">
                                <i class="fas fa-download"></i>
                            </a>
                            <?php endif; ?>
                        </div>
                    </div>
                </div>
                <?php endwhile; ?>
            <?php else: ?>
                <!-- No Speaking Examples Available -->
                <div class="col-12">
                    <div class="text-center py-5">
                        <div class="icon-circle-lg mx-auto mb-4">
                            <i class="fas fa-microphone"></i>
                        </div>
                        <h3 class="fw-bold text-dark mb-3">No Speaking Examples Available</h3>
                        <p class="text-muted">Check back later for speaking examples.</p>
                    </div>
                </div>
            <?php endif; ?>
        </div>
    </section>
    
    <!-- Video Resources Section -->
    <section id="video-resources">
        <div class="d-flex justify-content-between align-items-center mb-4">
            <div>
                <h2 class="fw-bold text-dark mb-2">
                    <i class="fas fa-play-circle me-3 text-gold"></i>Video Resources
                </h2>
                <p class="text-muted">Watch tutorials, tips, and strategy videos</p>
            </div>
        </div>
        
        <div class="row g-4 videos-container">
            <?php 
            $video_count = 0;
            if ($video_resources && mysqli_num_rows($video_resources) > 0):
                while($video = mysqli_fetch_assoc($video_resources)): 
                $video_count++;
                ?>
                <div class="col-lg-4 col-md-6 video-item">
                    <div class="video-card bg-white rounded-3 overflow-hidden border border-royal-gold">
                        <!-- Video Thumbnail -->
                        <div class="video-thumbnail position-relative" 
                             onclick="playVideo(<?php echo $video['id']; ?>, '<?php echo htmlspecialchars(addslashes($video['title'])); ?>')">
                            <?php if(!empty($video['thumbnail_url'])): ?>
                            <img src="<?php echo htmlspecialchars($video['thumbnail_url']); ?>" 
                                 alt="<?php echo htmlspecialchars($video['title']); ?>" 
                                 class="img-fluid w-100 h-100">
                            <?php else: ?>
                            <div class="w-100 h-100 d-flex align-items-center justify-content-center bg-light">
                                <i class="fas fa-play-circle text-gold" style="font-size: 48px;"></i>
                            </div>
                            <?php endif; ?>
                            
                            <!-- Play Button Overlay -->
                            <div class="play-overlay position-absolute top-0 start-0 w-100 h-100 d-flex align-items-center justify-content-center">
                                <div class="play-button">
                                    <i class="fas fa-play"></i>
                                </div>
                            </div>
                            
                            <!-- Video Duration -->
                            <?php if(!empty($video['duration'])): ?>
                            <div class="duration-badge position-absolute bottom-0 end-0 m-3">
                                <span class="badge bg-dark text-white">
                                    <?php echo htmlspecialchars($video['duration']); ?>
                                </span>
                            </div>
                            <?php endif; ?>
                        </div>
                        
                        <!-- Video Info -->
                        <div class="p-4">
                            <h5 class="fw-bold text-dark mb-3">
                                <?php echo htmlspecialchars($video['title']); ?>
                            </h5>
                            
                            <!-- Description -->
                            <?php if(!empty($video['description'])): ?>
                            <p class="text-muted mb-3 small">
                                <?php echo htmlspecialchars(substr($video['description'], 0, 80)); ?>
                                <?php if(strlen($video['description']) > 80): ?>...<?php endif; ?>
                            </p>
                            <?php endif; ?>
                            
                            <!-- Category and Platform -->
                            <div class="d-flex justify-content-between align-items-center">
                                <?php if(!empty($video['category'])): ?>
                                <span class="badge badge-gold">
                                    <?php echo htmlspecialchars($video['category']); ?>
                                </span>
                                <?php endif; ?>
                                <span class="badge badge-platform">
                                    <?php echo ucfirst($video['platform'] ?? 'YouTube'); ?>
                                </span>
                            </div>
                        </div>
                    </div>
                </div>
                <?php endwhile; ?>
            <?php else: ?>
                <!-- No Video Resources Available -->
                <div class="col-12">
                    <div class="text-center py-5">
                        <div class="icon-circle-lg mx-auto mb-4">
                            <i class="fas fa-video"></i>
                        </div>
                        <h3 class="fw-bold text-dark mb-3">No Video Resources Available</h3>
                        <p class="text-muted">Check back later for video resources.</p>
                    </div>
                </div>
            <?php endif; ?>
        </div>
    </section>
</div>

<!-- Audio Player Modal -->
<div class="modal fade" id="audioPlayerModal" tabindex="-1">
    <div class="modal-dialog modal-dialog-centered modal-lg">
        <div class="modal-content">
            <div class="modal-header">
                <h5 class="modal-title">
                    <i class="fas fa-headphones text-gold me-2"></i>
                    <span id="audioTitle">Audio Player</span>
                </h5>
                <button type="button" class="btn-close" data-bs-dismiss="modal"></button>
            </div>
            <div class="modal-body">
                <div class="audio-player">
                    <div id="audioContainer">
                        <p class="text-center text-muted">Loading audio...</p>
                    </div>
                </div>
            </div>
        </div>
    </div>
</div>

<!-- Video Player Modal -->
<div class="modal fade" id="videoPlayerModal" tabindex="-1">
    <div class="modal-dialog modal-dialog-centered modal-lg">
        <div class="modal-content">
            <div class="modal-header">
                <h5 class="modal-title">
                    <i class="fas fa-video text-gold me-2"></i>
                    <span id="videoTitle">Video Player</span>
                </h5>
                <button type="button" class="btn-close" data-bs-dismiss="modal"></button>
            </div>
            <div class="modal-body">
                <div class="video-player">
                    <div id="videoContainer" class="ratio ratio-16x9">
                        <!-- Video will be loaded here -->
                    </div>
                </div>
            </div>
        </div>
    </div>
</div>

<style>
    /* Resources Page Specific Styles */
    .resource-stat-card {
        transition: all 0.3s ease;
        border: 1px solid rgba(212, 175, 55, 0.2);
    }
    
    .resource-stat-card:hover {
        transform: translateY(-5px);
        box-shadow: 0 10px 25px rgba(0,0,0,0.1);
        border-color: var(--royal-gold);
    }
    
    .resource-stat-icon {
        width: 60px;
        height: 60px;
        background: rgba(212, 175, 55, 0.1);
        border-radius: 50%;
        display: flex;
        align-items: center;
        justify-content: center;
        font-size: 24px;
    }
    
    .material-card,
    .example-card,
    .video-card {
        transition: all 0.3s ease;
        border: 1px solid rgba(212, 175, 55, 0.2);
    }
    
    .material-card:hover,
    .example-card:hover,
    .video-card:hover {
        transform: translateY(-5px);
        box-shadow: 0 10px 25px rgba(0,0,0,0.1);
        border-color: var(--royal-gold);
    }
    
    .material-type-badge {
        position: absolute;
        top: 15px;
        right: 15px;
        z-index: 1;
    }
    
    .material-icon,
    .example-icon {
        width: 50px;
        height: 50px;
        background: rgba(212, 175, 55, 0.1);
        border-radius: 8px;
        display: flex;
        align-items: center;
        justify-content: center;
        font-size: 24px;
        color: var(--royal-gold);
    }
    
    .badge-gold {
        background: rgba(212, 175, 55, 0.1);
        color: var(--royal-gold);
        border: 1px solid rgba(212, 175, 55, 0.2);
        padding: 0.35rem 0.65rem;
    }
    
    .badge-platform {
        background: rgba(59, 130, 246, 0.1);
        color: #3B82F6;
        border: 1px solid rgba(59, 130, 246, 0.2);
        padding: 0.35rem 0.65rem;
    }
    
    .level-beginner {
        background: rgba(16, 185, 129, 0.1);
        color: #10B981;
        border: 1px solid rgba(16, 185, 129, 0.2);
        padding: 0.35rem 0.65rem;
    }
    
    .level-intermediate {
        background: rgba(245, 158, 11, 0.1);
        color: #F59E0B;
        border: 1px solid rgba(245, 158, 11, 0.2);
        padding: 0.35rem 0.65rem;
    }
    
    .level-advanced {
        background: rgba(239, 68, 68, 0.1);
        color: #EF4444;
        border: 1px solid rgba(239, 68, 68, 0.2);
        padding: 0.35rem 0.65rem;
    }
    
    .badge-transcript {
        background: rgba(139, 92, 246, 0.1);
        color: #8B5CF6;
        border: 1px solid rgba(139, 92, 246, 0.2);
        padding: 0.35rem 0.65rem;
    }
    
    .video-thumbnail {
        height: 200px;
        overflow: hidden;
        cursor: pointer;
        background: #f8f9fa;
    }
    
    .video-thumbnail img {
        width: 100%;
        height: 100%;
        object-fit: cover;
        transition: transform 0.3s ease;
    }
    
    .video-thumbnail:hover img {
        transform: scale(1.05);
    }
    
    .play-overlay {
        background: rgba(0, 0, 0, 0.5);
        opacity: 0;
        transition: opacity 0.3s ease;
    }
    
    .video-thumbnail:hover .play-overlay {
        opacity: 1;
    }
    
    .play-button {
        width: 60px;
        height: 60px;
        background: var(--royal-gold);
        border-radius: 50%;
        display: flex;
        align-items: center;
        justify-content: center;
        color: white;
        font-size: 24px;
        transition: transform 0.3s ease;
    }
    
    .video-thumbnail:hover .play-button {
        transform: scale(1.1);
    }
    
    .duration-badge .badge {
        font-size: 0.75rem;
        padding: 0.25rem 0.5rem;
    }
    
    .icon-circle-lg {
        width: 80px;
        height: 80px;
        background: rgba(212, 175, 55, 0.1);
        border-radius: 50%;
        display: flex;
        align-items: center;
        justify-content: center;
        font-size: 32px;
        color: var(--royal-gold);
    }
    
    .btn-royal {
        background: linear-gradient(135deg, var(--royal-gold), var(--royal-gold-light));
        color: white;
        border: none;
        padding: 8px 16px;
        border-radius: 8px;
        font-weight: 600;
        text-decoration: none;
        display: inline-flex;
        align-items: center;
        transition: all 0.3s ease;
        cursor: pointer;
    }
    
    .btn-royal:hover {
        transform: translateY(-2px);
        box-shadow: 0 5px 15px rgba(212, 175, 55, 0.3);
        color: white;
    }
    
    .btn-warning {
        background: linear-gradient(135deg, #FFC107, #FF9800);
        color: #212529;
        border: none;
        padding: 8px 16px;
        border-radius: 8px;
        font-weight: 600;
        text-decoration: none;
        display: inline-flex;
        align-items: center;
        transition: all 0.3s ease;
    }
    
    .btn-warning:hover {
        transform: translateY(-2px);
        box-shadow: 0 5px 15px rgba(255, 193, 7, 0.3);
        color: #212529;
    }
    
    .btn-outline-gold {
        color: var(--royal-gold);
        border: 2px solid var(--royal-gold);
        background: transparent;
        padding: 8px 16px;
        border-radius: 8px;
        font-weight: 600;
        transition: all 0.3s ease;
    }
    
    .btn-outline-gold:hover {
        background: var(--royal-gold);
        color: white;
        transform: translateY(-2px);
    }
    
    .letter-spacing-2 {
        letter-spacing: 2px;
    }
    
    /* Modal styles */
    .modal-content {
        border-radius: 16px;
        border: 1px solid rgba(212, 175, 55, 0.2);
        box-shadow: 0 25px 50px -12px rgba(0, 0, 0, 0.12);
    }
    
    .modal-header {
        border-bottom: 1px solid rgba(212, 175, 55, 0.1);
    }
</style>

<script>
document.addEventListener('DOMContentLoaded', function() {
    // Audio player functionality
    window.playAudio = function(audioId, title) {
        const modal = new bootstrap.Modal(document.getElementById('audioPlayerModal'));
        const audioTitle = document.getElementById('audioTitle');
        const audioContainer = document.getElementById('audioContainer');
        
        // Set title
        audioTitle.textContent = title;
        
        // Show loading
        audioContainer.innerHTML = '<p class="text-center text-muted">Loading audio...</p>';
        
        // Fetch audio file URL via AJAX
        fetch(`get_audio.php?id=${audioId}`)
            .then(response => response.json())
            .then(data => {
                if (data.success && data.audio_url) {
                    audioContainer.innerHTML = `
                        <audio controls class="w-100">
                            <source src="${data.audio_url}" type="audio/mpeg">
                            Your browser does not support the audio element.
                        </audio>
                        <div class="mt-3 text-center">
                            <a href="download.php?type=example&id=${audioId}" class="btn btn-outline-gold btn-sm">
                                <i class="fas fa-download me-2"></i> Download Audio
                            </a>
                        </div>
                    `;
                    
                    // Play audio automatically
                    setTimeout(() => {
                        const audio = audioContainer.querySelector('audio');
                        if (audio) audio.play();
                    }, 500);
                } else {
                    audioContainer.innerHTML = '<p class="text-center text-danger">Failed to load audio.</p>';
                }
            })
            .catch(error => {
                console.error('Error:', error);
                audioContainer.innerHTML = '<p class="text-center text-danger">Error loading audio.</p>';
            });
        
        // Show modal
        modal.show();
    };
    
    // Video player functionality
    window.playVideo = function(videoId, title) {
        const modal = new bootstrap.Modal(document.getElementById('videoPlayerModal'));
        const videoTitle = document.getElementById('videoTitle');
        const videoContainer = document.getElementById('videoContainer');
        
        // Set title
        videoTitle.textContent = title;
        
        // Show loading
        videoContainer.innerHTML = '<p class="text-center text-muted">Loading video...</p>';
        
        // Fetch video data via AJAX
        fetch(`get_video.php?id=${videoId}`)
            .then(response => response.json())
            .then(data => {
                if (data.success && data.video_url) {
                    if (data.platform === 'youtube') {
                        // Extract YouTube ID
                        const youtubeId = extractYouTubeId(data.video_url);
                        videoContainer.innerHTML = `
                            <iframe src="https://www.youtube.com/embed/${youtubeId}?autoplay=1" 
                                    frameborder="0" 
                                    allow="accelerometer; autoplay; clipboard-write; encrypted-media; gyroscope; picture-in-picture" 
                                    allowfullscreen></iframe>
                        `;
                    } else if (data.platform === 'vimeo') {
                        // Extract Vimeo ID
                        const vimeoId = extractVimeoId(data.video_url);
                        videoContainer.innerHTML = `
                            <iframe src="https://player.vimeo.com/video/${vimeoId}?autoplay=1" 
                                    frameborder="0" 
                                    allow="autoplay; fullscreen; picture-in-picture" 
                                    allowfullscreen></iframe>
                        `;
                    } else {
                        // Custom video
                        videoContainer.innerHTML = `
                            <video controls autoplay class="w-100 h-100">
                                <source src="${data.video_url}" type="video/mp4">
                                Your browser does not support the video tag.
                            </video>
                        `;
                    }
                } else {
                    videoContainer.innerHTML = '<p class="text-center text-danger">Failed to load video.</p>';
                }
            })
            .catch(error => {
                console.error('Error:', error);
                videoContainer.innerHTML = '<p class="text-center text-danger">Error loading video.</p>';
            });
        
        // Show modal
        modal.show();
    };
    
    // Helper function to extract YouTube ID
    function extractYouTubeId(url) {
        const regExp = /^.*((youtu.be\/)|(v\/)|(\/u\/\w\/)|(embed\/)|(watch\?))\??v?=?([^#&?]*).*/;
        const match = url.match(regExp);
        return (match && match[7].length === 11) ? match[7] : null;
    }
    
    // Helper function to extract Vimeo ID
    function extractVimeoId(url) {
        const regExp = /^.*(vimeo\.com\/)((channels\/[A-z]+\/)|(groups\/[A-z]+\/videos\/))?([0-9]+)/;
        const match = url.match(regExp);
        return match ? match[5] : null;
    }
    
    // Toast notification function
    window.showToast = function(message, type = 'success') {
        const toast = document.createElement('div');
        toast.className = `toast toast-${type}`;
        toast.innerHTML = `
            <div class="toast-body">
                <i class="fas fa-${type === 'success' ? 'check-circle' : 'exclamation-triangle'} me-2"></i>
                ${message}
            </div>
        `;
        
        document.body.appendChild(toast);
        
        // Show toast
        setTimeout(() => {
            toast.classList.add('show');
        }, 100);
        
        // Remove after 3 seconds
        setTimeout(() => {
            toast.classList.remove('show');
            setTimeout(() => {
                if (toast.parentNode) {
                    toast.parentNode.removeChild(toast);
                }
            }, 300);
        }, 3000);
    };
});

// Add toast styles
const toastStyle = document.createElement('style');
toastStyle.textContent = `
.toast {
    position: fixed;
    bottom: 20px;
    right: 20px;
    z-index: 9999;
    min-width: 250px;
    background: white;
    border: 1px solid var(--royal-gold);
    border-radius: 8px;
    box-shadow: 0 10px 25px rgba(0,0,0,0.1);
    opacity: 0;
    transition: opacity 0.3s, transform 0.3s;
    transform: translateY(20px);
}
.toast.show {
    opacity: 1;
    transform: translateY(0);
}
.toast-success {
    border-left: 4px solid #10B981;
}
.toast-error {
    border-left: 4px solid #EF4444;
}
.toast-body {
    padding: 1rem;
    display: flex;
    align-items: center;
}
`;
document.head.appendChild(toastStyle);
</script>

<?php include 'footer.php'; ?>