<?php
require_once __DIR__ . '/../config/bootstrap.php';

require_once __DIR__ . '/../app/views/partials/header.php';
require_once __DIR__ . '/../app/views/partials/navbar.php';

$sql = "
    SELECT
        v.*,
        vi.image_filename
    FROM villas v
    LEFT JOIN villa_images vi
        ON vi.villa_id = v.id
        AND vi.is_primary = 1
    ORDER BY v.id DESC
";

$stmt = $pdo->query($sql);
$villas = $stmt->fetchAll();
?>

<main class="container">
    <section class="hero">
        <div class="hero-content">
            <p class="hero-eyebrow">Find your next stay</p>
            <h1 class="hero-title">Discover unique villas across Greece</h1>
            <p class="hero-text">
                Browse available villas, explore locations, and find the stay that matches your style.
            </p>
            <a href="<?= BASE_URL ?>/search_villas.php" class="btn btn-primary">Search Villas</a>
        </div>
    </section>

    <section class="section">
        <div class="section-heading">
            <h2 class="section-title">Available Villas</h2>
            <p class="section-subtitle">Handpicked listings from the current database</p>
        </div>

        <?php if (empty($villas)): ?>
            <div class="empty-state">
                <p>No villas found.</p>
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
                                <h3 class="villa-card-title">
                                    <?= htmlspecialchars($villa['title']) ?>
                                </h3>
                                <span class="villa-rating">
                                    ⭐ <?= htmlspecialchars((string) $villa['rating']) ?>/5
                                </span>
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

                            <a
                                href="<?= BASE_URL ?>/single_villa.php?id=<?= urlencode((string) $villa['id']) ?>"
                                class="btn btn-outline"
                            >
                                View Details
                            </a>
                        </div>
                    </article>
                <?php endforeach; ?>
            </div>
        <?php endif; ?>
    </section>
</main>

<?php require_once __DIR__ . '/../app/views/partials/footer.php'; ?>