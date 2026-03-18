<?php
require_once __DIR__ . '/../config/bootstrap.php';

if (!isset($_SESSION['user_id'], $_SESSION['username'])) {
    $error = urlencode('You must be logged in to add a new villa.');
    header('Location: ' . BASE_URL . '/login.php?error=' . $error);
    exit;
}

$error = $_GET['error'] ?? '';
$success = $_GET['success'] ?? '';

require_once __DIR__ . '/../app/views/partials/header.php';
require_once __DIR__ . '/../app/views/partials/navbar.php';
?>

<main class="auth-page">
    <section class="auth-section auth-section-wide">
        <div class="auth-card">
            <div class="auth-card-header">
                <p class="auth-eyebrow">Villa Management</p>
                <h1 class="auth-title">Add a new villa</h1>
                <p class="auth-subtitle">
                    Fill in the details below to create a new villa listing.
                </p>
            </div>

            <form class="auth-form" action="<?= BASE_URL ?>/../app/controllers/insert_new_villa_post.php" method="post">
                <div class="form-group">
                    <label for="title">Title</label>
                    <input required type="text" name="title" id="title" autocomplete="off">
                </div>

                <div class="form-group">
                    <label for="space">Capacity / Space (m²)</label>
                    <input required type="number" name="space" id="space" min="1">
                </div>

                <div class="form-group">
                    <label for="address">Address</label>
                    <input required type="text" name="address" id="address" autocomplete="street-address">
                </div>

                <div class="form-group">
                    <label for="telephone">Telephone</label>
                    <input required type="text" name="telephone" id="telephone" autocomplete="tel">
                </div>

                <div class="form-group">
                    <label for="longitude">Longitude</label>
                    <input required type="number" step="0.01" name="longitude" id="longitude">
                </div>

                <div class="form-group">
                    <label for="latitude">Latitude</label>
                    <input required type="number" step="0.01" name="latitude" id="latitude">
                </div>

                <div class="form-group">
                    <label for="county">County</label>
                    <select name="county" id="county" required>
                        <option value="Thrace">Thrace</option>
                        <option value="Macedonia">Macedonia</option>
                        <option value="Epirus">Epirus</option>
                        <option value="Thessaly">Thessaly</option>
                        <option value="Central Greece">Central Greece</option>
                        <option value="Peloponnese">Peloponnese</option>
                        <option value="Aegean Islands">Aegean Islands</option>
                        <option value="Ionian Islands">Ionian Islands</option>
                        <option value="Crete">Crete</option>
                    </select>
                </div>

                <div class="form-group">
                    <label for="equipment">Equipment</label>
                    <select name="equipment" id="equipment" required>
                        <option value="Pool">Pool</option>
                        <option value="Gym">Gym</option>
                        <option value="Parking">Parking</option>
                        <option value="Sauna">Sauna</option>
                    </select>
                </div>

                <div class="form-group">
                    <label for="rating">Villa Rating</label>
                    <input
                        min="1"
                        max="5"
                        required
                        type="number"
                        name="rating"
                        id="rating"
                        placeholder="From 1 to 5"
                    >
                </div>

                <button type="submit" name="submit" class="btn btn-primary btn-block">
                    Create Villa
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