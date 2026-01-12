<?php
require_once 'config.php';
$settings = getSettings($conn);

// Get all published blogs
$blogs_sql = "SELECT * FROM blogs WHERE status = 'published' ORDER BY created_at DESC";
$blogs_result = mysqli_query($conn, $blogs_sql);
$blogs = [];
if ($blogs_result) {
    while ($row = mysqli_fetch_assoc($blogs_result)) {
        $blogs[] = $row;
    }
}

include 'header.php';
?>

<div class="container-custom py-5">
    <div class="text-center mb-5">
        <nav aria-label="breadcrumb" class="mb-4">
            <ol class="breadcrumb bg-light p-3 rounded-3 justify-content-center">
                <li class="breadcrumb-item"><a href="index.php" class="text-gold">Home</a></li>
                <li class="breadcrumb-item active text-dark">Blog</li>
            </ol>
        </nav>

        <span class="text-gold fw-bold text-uppercase letter-spacing-2 d-block mb-2">Latest Updates</span>
        <h1 class="display-3 fw-bold mb-3 text-dark">Our Blog</h1>
        <p class="lead text-muted mb-4">Stay updated with our latest articles and insights</p>
    </div>

    <div class="blog-list-container">
        <?php foreach ($blogs as $blog): ?>
            <div class="blog-card">

                <?php if (!empty($blog['image'])): ?>
                    <div class="blog-image-side">
                        <div class="blog-image-container">
                            <img src="<?= htmlspecialchars($blog['image']) ?>"
                                 alt="<?= htmlspecialchars($blog['title']) ?>"
                                 class="blog-image">
                        </div>
                    </div>
                <?php endif; ?>

                <div class="blog-content-side">
                    <small class="blog-date text-muted">
                        <i class="fas fa-calendar me-1"></i>
                        <?= date('F j, Y', strtotime($blog['created_at'])) ?>
                    </small>

                    <h3 class="blog-title"><?= htmlspecialchars($blog['title']) ?></h3>

                    <div class="blog-excerpt">
                        <div class="blog-preview" id="preview-<?= $blog['id'] ?>">
                            <?= nl2br(htmlspecialchars(strip_tags($blog['content']))) ?>
                        </div>

                        <div class="blog-full d-none" id="full-<?= $blog['id'] ?>">
                            <?= nl2br(htmlspecialchars($blog['content'])) ?>
                        </div>

                        <button class="read-more-btn" data-id="<?= $blog['id'] ?>">Read More</button>
                        <button class="read-less-btn d-none" data-id="<?= $blog['id'] ?>">Read Less</button>
                    </div>
                </div>
            </div>
        <?php endforeach; ?>
    </div>
</div>

<style>
.blog-list-container {
    max-width: 1200px;
    margin: auto;
}

/* CARD */
.blog-card {
    display: flex;
    align-items: flex-start; /* IMPORTANT */
    background: #fff;
    border: 1px solid var(--royal-gold);
    border-radius: 12px;
    margin-bottom: 30px;
    overflow: visible;
}

/* IMAGE COLUMN */
.blog-image-side {
    width: 300px;
    
    top: 20px;
    align-self: flex-start;
    background: #f5f5f5;
}

.blog-image-container {
    width: 100%;
    height: 300px;
    overflow: hidden;
}

.blog-image {
    width: 100%;
    height: 100%;
    object-fit: cover;
}

/* CONTENT */
.blog-content-side {
    flex: 1;
    padding: 25px;
}

.blog-title {
    font-size: 1.5rem;
    margin: 10px 0;
}

/* TEXT LIMIT */
.blog-preview {
    display: -webkit-box;
    -webkit-line-clamp: 6; /* fills space first */
    -webkit-box-orient: vertical;
    overflow: hidden;
}

.blog-full {
    margin-top: 10px;
}

.read-more-btn,
.read-less-btn {
    background: none;
    border: none;
    color: var(--gold);
    font-weight: 600;
    margin-top: 10px;
    cursor: pointer;
    padding: 0;
}

.d-none {
    display: none;
}

/* MOBILE */
@media (max-width: 768px) {
    .blog-card {
        flex-direction: column;
    }

    .blog-image-side {
        position: relative;
        width: 100%;
        top: 0;
    }

    .blog-image-container {
        height: 300px;
    }
}
</style>

<script>
document.querySelectorAll('.read-more-btn').forEach(btn => {
    btn.addEventListener('click', () => {
        const id = btn.dataset.id;
        document.getElementById('preview-' + id).classList.add('d-none');
        document.getElementById('full-' + id).classList.remove('d-none');
        btn.classList.add('d-none');
        document.querySelector('.read-less-btn[data-id="'+id+'"]').classList.remove('d-none');
    });
});

document.querySelectorAll('.read-less-btn').forEach(btn => {
    btn.addEventListener('click', () => {
        const id = btn.dataset.id;
        document.getElementById('preview-' + id).classList.remove('d-none');
        document.getElementById('full-' + id).classList.add('d-none');
        btn.classList.add('d-none');
        document.querySelector('.read-more-btn[data-id="'+id+'"]').classList.remove('d-none');
    });
});
</script>

<?php include 'footer.php'; ?>
