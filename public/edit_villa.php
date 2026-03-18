<?php
require_once __DIR__ . '/../config/bootstrap.php';

if (!isset($_SESSION['user_id'], $_SESSION['username'])) {
    $error = urlencode('You must be logged in to manage your villas.');
    header('Location: ' . BASE_URL . '/login.php?error=' . $error);
    exit;
}

$error = $_GET['error'] ?? '';
$success = $_GET['success'] ?? '';

$sql = "
    SELECT
        v.*,
        vi.image_filename
    FROM villas v
    LEFT JOIN villa_images vi
        ON vi.villa_id = v.id
        AND vi.is_primary = 1
    WHERE v.user_id = :user_id
    ORDER BY v.id DESC
";

$stmt = $pdo->prepare($sql);
$stmt->execute([
    'user_id' => (int) $_SESSION['user_id']
]);

$villas = $stmt->fetchAll();

require_once __DIR__ . '/../app/views/partials/header.php';
require_once __DIR__ . '/../app/views/partials/navbar.php';
?>

<main class="container">
    <section class="dashboard-page">
        <div class="section-heading">
            <h1 class="section-title">Edit Your Villas</h1>
            <p class="section-subtitle">Manage your listings and update villa details.</p>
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

        <?php if (empty($villas)): ?>
            <div class="empty-state">
                <p>You have not created any villas yet.</p>
            </div>
        <?php else: ?>
            <div class="villa-grid">
                <?php foreach ($villas as $villa): ?>
                    <?php
                    $imagePath = !empty($villa['image_filename'])
                        ? UPLOADS_URL . '/' . $villa['image_filename']
                        : IMAGE_PATH . '/villa-placeholder.jpg';
                    ?>

                    <article class="villa-card">
                        <div class="villa-card-image-wrapper">
                            <img
                                src="<?= htmlspecialchars($imagePath) ?>"
                                alt="<?= htmlspecialchars($villa['title']) ?>"
                                class="villa-card-image"
                                loading="lazy"
                            >
                        </div>

                        <div class="villa-card-body">
                            <div class="villa-card-top">
                                <h3 class="villa-card-title"><?= htmlspecialchars($villa['title']) ?></h3>
                                <span class="villa-rating">⭐ <?= htmlspecialchars((string) $villa['rating']) ?>/5</span>
                            </div>

                            <p class="villa-card-location">
                                <?= htmlspecialchars($villa['county']) ?> · <?= htmlspecialchars($villa['address']) ?>
                            </p>

                            <div class="villa-card-tags">
                                <span class="tag"><?= htmlspecialchars($villa['equipment']) ?></span>
                                <span class="tag"><?= htmlspecialchars((string) $villa['space']) ?> m²</span>
                            </div>

                            <p class="villa-card-phone">
                                Tel: <?= htmlspecialchars($villa['telephone']) ?>
                            </p>

                            <div class="dashboard-actions">
                                <a
                                    href="<?= BASE_URL ?>/edit_villa_form.php?id=<?= urlencode((string) $villa['id']) ?>"
                                    class="btn btn-outline"
                                >
                                    Edit Villa
                                </a>
                            </div>
                        </div>
                    </article>
                <?php endforeach; ?>
            </div>
        <?php endif; ?>
    </section>
</main>

<?php require_once __DIR__ . '/../app/views/partials/footer.php'; ?>