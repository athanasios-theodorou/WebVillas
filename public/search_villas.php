<?php
require_once __DIR__ . '/../config/bootstrap.php';

$search = trim($_GET['search'] ?? '');
$county = trim($_GET['county'] ?? '');
$equipment = trim($_GET['equipment'] ?? '');

$sql = "
    SELECT
        v.*,
        vi.image_filename
    FROM villas v
    LEFT JOIN villa_images vi
        ON vi.villa_id = v.id
        AND vi.is_primary = 1
    WHERE 1=1
";

$params = [];

if ($search !== '') {
    $sql .= ' AND (v.title LIKE :search OR v.address LIKE :search)';
    $params['search'] = '%' . $search . '%';
}

if ($county !== '') {
    $sql .= ' AND v.county = :county';
    $params['county'] = $county;
}

if ($equipment !== '') {
    $sql .= ' AND v.equipment = :equipment';
    $params['equipment'] = $equipment;
}

$sql .= ' ORDER BY v.id DESC';

$stmt = $pdo->prepare($sql);
$stmt->execute($params);
$villas = $stmt->fetchAll();

$countiesStmt = $pdo->query('SELECT DISTINCT county FROM villas ORDER BY county ASC');
$counties = $countiesStmt->fetchAll(PDO::FETCH_COLUMN);

$equipmentStmt = $pdo->query('SELECT DISTINCT equipment FROM villas ORDER BY equipment ASC');
$equipmentOptions = $equipmentStmt->fetchAll(PDO::FETCH_COLUMN);

require_once __DIR__ . '/../app/views/partials/header.php';
require_once __DIR__ . '/../app/views/partials/navbar.php';
?>

<main class="container">
    <section class="search-page">
        <div class="section-heading">
            <h1 class="section-title">Search Villas</h1>
            <p class="section-subtitle">Filter villas by keyword, county, or equipment.</p>
        </div>

        <div class="search-panel">
            <form action="<?= BASE_URL ?>/search_villas.php" method="get" class="search-form">
                <div class="search-form-grid">
                    <div class="form-group">
                        <label for="search">Keyword</label>
                        <input
                            type="text"
                            id="search"
                            name="search"
                            value="<?= htmlspecialchars($search) ?>"
                            placeholder="Search by title or address"
                        >
                    </div>

                    <div class="form-group">
                        <label for="county">County</label>
                        <select id="county" name="county">
                            <option value="">All counties</option>
                            <?php foreach ($counties as $countyOption): ?>
                                <option value="<?= htmlspecialchars($countyOption) ?>" <?= $county === $countyOption ? 'selected' : '' ?>>
                                    <?= htmlspecialchars($countyOption) ?>
                                </option>
                            <?php endforeach; ?>
                        </select>
                    </div>

                    <div class="form-group">
                        <label for="equipment">Equipment</label>
                        <select id="equipment" name="equipment">
                            <option value="">All equipment</option>
                            <?php foreach ($equipmentOptions as $equipmentOption): ?>
                                <option value="<?= htmlspecialchars($equipmentOption) ?>" <?= $equipment === $equipmentOption ? 'selected' : '' ?>>
                                    <?= htmlspecialchars($equipmentOption) ?>
                                </option>
                            <?php endforeach; ?>
                        </select>
                    </div>
                </div>

                <div class="search-actions">
                    <button type="submit" class="btn btn-primary">Search</button>
                    <a href="<?= BASE_URL ?>/search_villas.php" class="btn btn-outline">Reset</a>
                </div>
            </form>
        </div>

        <section class="section">
            <div class="section-heading">
                <h2 class="section-title">Results</h2>
                <p class="section-subtitle">
                    <?= count($villas) ?> villa<?= count($villas) === 1 ? '' : 's' ?> found
                </p>
            </div>

            <?php if (empty($villas)): ?>
                <div class="empty-state">
                    <p>No villas matched your search criteria.</p>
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
    </section>
</main>

<?php require_once __DIR__ . '/../app/views/partials/footer.php'; ?>