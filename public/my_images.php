<?php
require_once __DIR__ . '/../config/bootstrap.php';

if (!isset($_SESSION['user_id'], $_SESSION['username'])) {
    $error = urlencode('You must be logged in to view your images.');
    header('Location: ' . BASE_URL . '/login.php?error=' . $error);
    exit;
}

$error = $_GET['error'] ?? '';
$success = $_GET['success'] ?? '';

$sql = "
    SELECT
        vi.id,
        vi.image_title,
        vi.image_filename,
        vi.is_primary,
        vi.villa_id,
        v.title AS villa_title
    FROM villa_images vi
    INNER JOIN villas v
        ON v.id = vi.villa_id
    WHERE vi.user_id = :user_id
    ORDER BY vi.id DESC
";

$stmt = $pdo->prepare($sql);
$stmt->execute([
    'user_id' => (int) $_SESSION['user_id']
]);

$images = $stmt->fetchAll();

require_once __DIR__ . '/../app/views/partials/header.php';
require_once __DIR__ . '/../app/views/partials/navbar.php';
?>

<main class="container">
    <section class="dashboard-page">
        <div class="section-heading">
            <h1 class="section-title">Image Gallery</h1>
            <p class="section-subtitle">Manage the uploaded images for your villas.</p>
        </div>

        <div class="gallery-actions">
            <a href="<?= BASE_URL ?>/upload_img.php" class="btn btn-primary">Upload New Image</a>
        </div>

        <?php if (!empty($error)): ?>
            <div class="alert alert-error">
                <p><?= htmlspecialchars($error) ?></p>
            </div>
        <?php endif; ?>

        <?php if (!empty($success)): ?>
            <div class="alert alert-success">
                <p><?= htmlspecialchars($success) ?></p>
            </div>
        <?php endif; ?>

        <?php if (empty($images)): ?>
            <div class="empty-state">
                <p>No images have been uploaded yet.</p>
            </div>
        <?php else: ?>
            <div class="image-gallery-grid">
                <?php foreach ($images as $image): ?>
                    <article class="image-card">
                        <div class="image-card-media">
                            <img
                                src="<?= UPLOADS_URL . '/' . htmlspecialchars($image['image_filename']) ?>"
                                alt="<?= htmlspecialchars($image['image_title']) ?>"
                                class="image-card-img"
                                loading="lazy"
                            >
                        </div>

                        <div class="image-card-body">
                            <h3 class="image-card-title"><?= htmlspecialchars($image['image_title']) ?></h3>

                            <p class="villa-card-location">
                                Villa: <?= htmlspecialchars($image['villa_title']) ?>
                            </p>

                            <?php if ((int) $image['is_primary'] === 1): ?>
                                <div class="villa-card-tags">
                                    <span class="tag">Primary Image</span>
                                </div>
                            <?php endif; ?>

                            <a
                                class="btn btn-outline"
                                href="<?= BASE_URL ?>/delete_image.php?id=<?= urlencode((string) $image['id']) ?>"
                                onclick="return confirm('Are you sure you want to delete this image?');"
                            >
                                Delete Image
                            </a>
                        </div>
                    </article>
                <?php endforeach; ?>
            </div>
        <?php endif; ?>
    </section>
</main>

<?php require_once __DIR__ . '/../app/views/partials/footer.php'; ?>