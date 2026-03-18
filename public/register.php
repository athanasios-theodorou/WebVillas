<?php
require_once __DIR__ . '/../config/bootstrap.php';

require_once __DIR__ . '/../app/views/partials/header.php';
require_once __DIR__ . '/../app/views/partials/navbar.php';

$error = $_GET['error'] ?? '';
$success = $_GET['success'] ?? '';
?>

<main class="auth-page">
    <section class="auth-section">
        <div class="auth-card">
            <div class="auth-card-header">
                <p class="auth-eyebrow">Join WebVillas</p>
                <h1 class="auth-title">Create your account</h1>
                <p class="auth-subtitle">Register to upload villas, manage listings, and explore the platform.</p>
            </div>

            <form class="auth-form" action="<?= BASE_URL ?>/../app/auth/process_register.php" method="post">
                <div class="form-group">
                    <label for="username">Username</label>
                    <input
                        required
                        id="username"
                        oninput="checkUsernameAvailability()"
                        type="text"
                        name="username"
                        autocomplete="username"
                    >
                    <p id="username-availability" class="form-helper"></p>
                </div>

                <div class="form-group">
                    <label for="password">Password</label>
                    <input
                        minlength="10"
                        required
                        type="password"
                        name="psw"
                        id="password"
                        autocomplete="new-password"
                    >
                </div>

                <div class="form-group">
                    <label for="email">Email</label>
                    <input
                        required
                        type="email"
                        name="email"
                        id="email"
                        autocomplete="email"
                    >
                </div>

                <button type="submit" name="submit" class="btn btn-primary btn-block">Register</button>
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

            <p class="auth-helper-text">
                Already have an account?
                <a href="<?= BASE_URL ?>/login.php">Login here</a>
            </p>
        </div>
    </section>
</main>

<?php require_once __DIR__ . '/../app/views/partials/footer.php'; ?>