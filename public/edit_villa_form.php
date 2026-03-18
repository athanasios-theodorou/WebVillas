<?php
require_once __DIR__ . '/../config/bootstrap.php';

if (!isset($_SESSION['user_id'], $_SESSION['username'])) {
    $error = urlencode('You must be logged in to edit a villa.');
    header('Location: ' . BASE_URL . '/login.php?error=' . $error);
    exit;
}

$id = filter_input(INPUT_GET, 'id', FILTER_VALIDATE_INT);

if (!$id) {
    $error = urlencode('Invalid villa ID.');
    header('Location: ' . BASE_URL . '/edit_villa.php?error=' . $error);
    exit;
}

$stmt = $pdo->prepare('SELECT * FROM villas WHERE id = :id AND user_id = :user_id LIMIT 1');
$stmt->execute([
    'id' => $id,
    'user_id' => (int) $_SESSION['user_id']
]);

$villa = $stmt->fetch();

if (!$villa) {
    $error = urlencode('Villa not found or you do not have permission to edit it.');
    header('Location: ' . BASE_URL . '/edit_villa.php?error=' . $error);
    exit;
}

$error = $_GET['error'] ?? '';
$success = $_GET['success'] ?? '';

$counties = [
    'Thrace',
    'Macedonia',
    'Epirus',
    'Thessaly',
    'Central Greece',
    'Peloponnese',
    'Aegean Islands',
    'Ionian Islands',
    'Crete',
];

$equipmentOptions = [
    'Pool',
    'Gym',
    'Parking',
    'Sauna',
];

require_once __DIR__ . '/../app/views/partials/header.php';
require_once __DIR__ . '/../app/views/partials/navbar.php';
?>

<main class="auth-page">
    <section class="auth-section auth-section-wide">
        <div class="auth-card">
            <div class="auth-card-header">
                <p class="auth-eyebrow">Villa Management</p>
                <h1 class="auth-title">Edit villa</h1>
                <p class="auth-subtitle">
                    Update your villa details and save your changes.
                </p>
            </div>

            <form class="auth-form" action="<?= BASE_URL ?>/update_villa.php" method="post">
                <input type="hidden" name="villa_id" value="<?= htmlspecialchars((string) $villa['id']) ?>">

                <div class="form-group">
                    <label for="title">Title</label>
                    <input
                        required
                        type="text"
                        name="title"
                        id="title"
                        value="<?= htmlspecialchars($villa['title']) ?>"
                    >
                </div>

                <div class="form-group">
                    <label for="space">Capacity / Space (m²)</label>
                    <input
                        required
                        type="number"
                        name="space"
                        id="space"
                        min="1"
                        value="<?= htmlspecialchars((string) $villa['space']) ?>"
                    >
                </div>

                <div class="form-group">
                    <label for="address">Address</label>
                    <input
                        required
                        type="text"
                        name="address"
                        id="address"
                        value="<?= htmlspecialchars($villa['address']) ?>"
                    >
                </div>

                <div class="form-group">
                    <label for="telephone">Telephone</label>
                    <input
                        required
                        type="text"
                        name="telephone"
                        id="telephone"
                        value="<?= htmlspecialchars($villa['telephone']) ?>"
                    >
                </div>

                <div class="form-group">
                    <label for="longitude">Longitude</label>
                    <input
                        required
                        type="number"
                        step="0.01"
                        name="longitude"
                        id="longitude"
                        value="<?= htmlspecialchars((string) $villa['longitude']) ?>"
                    >
                </div>

                <div class="form-group">
                    <label for="latitude">Latitude</label>
                    <input
                        required
                        type="number"
                        step="0.01"
                        name="latitude"
                        id="latitude"
                        value="<?= htmlspecialchars((string) $villa['latitude']) ?>"
                    >
                </div>

                <div class="form-group">
                    <label for="county">County</label>
                    <select name="county" id="county" required>
                        <?php foreach ($counties as $county): ?>
                            <option value="<?= htmlspecialchars($county) ?>" <?= $villa['county'] === $county ? 'selected' : '' ?>>
                                <?= htmlspecialchars($county) ?>
                            </option>
                        <?php endforeach; ?>
                    </select>
                </div>

                <div class="form-group">
                    <label for="equipment">Equipment</label>
                    <select name="equipment" id="equipment" required>
                        <?php foreach ($equipmentOptions as $equipment): ?>
                            <option value="<?= htmlspecialchars($equipment) ?>" <?= $villa['equipment'] === $equipment ? 'selected' : '' ?>>
                                <?= htmlspecialchars($equipment) ?>
                            </option>
                        <?php endforeach; ?>
                    </select>
                </div>

                <div class="form-group">
                    <label for="rating">Villa Rating</label>
                    <input
                        required
                        type="number"
                        name="rating"
                        id="rating"
                        min="1"
                        max="5"
                        value="<?= htmlspecialchars((string) $villa['rating']) ?>"
                    >
                </div>

                <button type="submit" name="submit" class="btn btn-primary btn-block">
                    Save Changes
                </button>
            </form>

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
        </div>
    </section>
</main>

<?php require_once __DIR__ . '/../app/views/partials/footer.php'; ?>