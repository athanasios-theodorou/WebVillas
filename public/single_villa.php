<?php
require_once __DIR__ . '/../config/bootstrap.php';

$id = filter_input(INPUT_GET, 'id', FILTER_VALIDATE_INT);

if (!$id) {
    $error = urlencode('Invalid villa ID.');
    header('Location: ' . HOME_URL . '?error=' . $error);
    exit;
}

$sql = "
    SELECT
        v.*,
        vi.image_filename
    FROM villas v
    LEFT JOIN villa_images vi
        ON vi.villa_id = v.id
        AND vi.is_primary = 1
    WHERE v.id = :id
    LIMIT 1
";

$stmt = $pdo->prepare($sql);
$stmt->execute(['id' => $id]);
$villa = $stmt->fetch();

if (!$villa) {
    $error = urlencode('Villa not found.');
    header('Location: ' . HOME_URL . '?error=' . $error);
    exit;
}

$imagePath = !empty($villa['image_filename'])
    ? UPLOADS_URL . '/' . $villa['image_filename']
    : IMAGE_PATH . '/villa-placeholder.jpg';

require_once __DIR__ . '/../app/views/partials/header.php';
require_once __DIR__ . '/../app/views/partials/navbar.php';
?>

<main class="container">
    <section class="villa-details-page">
        <div class="villa-details-grid">
            <div class="villa-details-media">
                <img
                    src="<?= htmlspecialchars($imagePath) ?>"
                    alt="<?= htmlspecialchars($villa['title']) ?>"
                    class="villa-details-image"
                >
            </div>

            <div class="villa-details-card">
                <p class="details-eyebrow">Villa Details</p>
                <h1 class="villa-details-title"><?= htmlspecialchars($villa['title']) ?></h1>

                <div class="villa-details-meta">
                    <span class="tag"><?= htmlspecialchars($villa['county']) ?></span>
                    <span class="tag"><?= htmlspecialchars($villa['equipment']) ?></span>
                    <span class="tag"><?= htmlspecialchars((string) $villa['space']) ?> m²</span>
                    <span class="tag">⭐ <?= htmlspecialchars((string) $villa['rating']) ?>/5</span>
                </div>

                <div class="villa-details-list">
                    <div class="details-item">
                        <span class="details-label">County</span>
                        <span class="details-value"><?= htmlspecialchars($villa['county']) ?></span>
                    </div>

                    <div class="details-item">
                        <span class="details-label">Address</span>
                        <span class="details-value"><?= htmlspecialchars($villa['address']) ?></span>
                    </div>

                    <div class="details-item">
                        <span class="details-label">Telephone</span>
                        <span class="details-value"><?= htmlspecialchars($villa['telephone']) ?></span>
                    </div>

                    <div class="details-item">
                        <span class="details-label">Equipment</span>
                        <span class="details-value"><?= htmlspecialchars($villa['equipment']) ?></span>
                    </div>

                    <div class="details-item">
                        <span class="details-label">Rating</span>
                        <span class="details-value"><?= htmlspecialchars((string) $villa['rating']) ?>/5</span>
                    </div>

                    <div class="details-item">
                        <span class="details-label">Space</span>
                        <span class="details-value"><?= htmlspecialchars((string) $villa['space']) ?> m²</span>
                    </div>
                </div>

                <div class="villa-details-actions">
                    <a href="<?= HOME_URL ?>" class="btn btn-outline">Back to Home</a>
                </div>
            </div>
        </div>

        <section class="villa-map-section">
            <div class="section-heading">
                <h2 class="section-title">Location Map</h2>
                <p class="section-subtitle">Explore the villa location on the map.</p>
            </div>

            <?php if (!empty(GOOGLE_MAPS_API_KEY)): ?>
                <div id="map" class="villa-map"></div>
            <?php else: ?>
                <div class="empty-state">
                    <p>Map preview is not available because the Google Maps API key is not configured yet.</p>
                </div>
            <?php endif; ?>
        </section>
    </section>
</main>

<?php if (!empty(GOOGLE_MAPS_API_KEY)): ?>
    <script
        src="https://maps.googleapis.com/maps/api/js?key=<?= htmlspecialchars(GOOGLE_MAPS_API_KEY) ?>&callback=initMap&v=weekly"
        defer
    ></script>
    <script>
        let map;

        function initMap() {
            map = new google.maps.Map(document.getElementById('map'), {
                center: {
                    lat: <?= json_encode((float) $villa['latitude']) ?>,
                    lng: <?= json_encode((float) $villa['longitude']) ?>
                },
                zoom: 8
            });

            new google.maps.Marker({
                position: {
                    lat: <?= json_encode((float) $villa['latitude']) ?>,
                    lng: <?= json_encode((float) $villa['longitude']) ?>
                },
                map: map,
                title: <?= json_encode($villa['title']) ?>
            });
        }

        window.initMap = initMap;
    </script>
<?php endif; ?>

<?php require_once __DIR__ . '/../app/views/partials/footer.php'; ?>