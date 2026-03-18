<?php
require_once __DIR__ . '/../config/bootstrap.php';

if (!isset($_SESSION['user_id'], $_SESSION['username'])) {
    $error = urlencode('You must be logged in to upload images.');
    header('Location: ' . BASE_URL . '/login.php?error=' . $error);
    exit;
}

$error = $_GET['error'] ?? '';
$success = $_GET['success'] ?? '';

$stmt = $pdo->prepare('SELECT id, title FROM villas WHERE user_id = :user_id ORDER BY id DESC');
$stmt->execute([
    'user_id' => (int) $_SESSION['user_id']
]);

$villas = $stmt->fetchAll();

require_once __DIR__ . '/../app/views/partials/header.php';
require_once __DIR__ . '/../app/views/partials/navbar.php';
?>

<main class="auth-page">
    <section class="auth-section">
        <div class="auth-card">
            <div class="auth-card-header">
                <p class="auth-eyebrow">Image Upload</p>
                <h1 class="auth-title">Upload a new image</h1>
                <p class="auth-subtitle">
                    Add a JPG image and attach it to one of your villas.
                </p>
            </div>

            <?php if (empty($villas)): ?>
                <div class="empty-state">
                    <p>You need to create a villa before uploading images.</p>
                </div>
            <?php else: ?>
                <form
                    class="auth-form"
                    action="<?= BASE_URL ?>/upload.php"
                    method="post"
                    enctype="multipart/form-data"
                >
                    <div class="form-group">
                        <label for="villa_id">Select Villa</label>
                        <select name="villa_id" id="villa_id" required>
                            <option value="">Choose a villa</option>
                            <?php foreach ($villas as $villa): ?>
                                <option value="<?= htmlspecialchars((string) $villa['id']) ?>">
                                    <?= htmlspecialchars($villa['title']) ?>
                                </option>
                            <?php endforeach; ?>
                        </select>
                    </div>

                    <div class="form-group">
                        <label for="image">Select Image File</label>
                        <input required type="file" name="image" id="image" accept=".jpg,.jpeg,image/jpeg">
                    </div>

                    <div class="form-group">
                        <label for="name">Image Title</label>
                        <input required type="text" name="name" id="name" placeholder="Enter image title">
                    </div>

                    <div class="form-group">
                        <label class="checkbox-label">
                            <input type="checkbox" name="is_primary" value="1">
                            Set as primary image
                        </label>
                    </div>

                    <button type="submit" name="submit" class="btn btn-primary btn-block">
                        Upload Image
                    </button>
                </form>
            <?php endif; ?>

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