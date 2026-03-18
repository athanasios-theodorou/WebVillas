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
                <p class="auth-eyebrow">Welcome back</p>
                <h1 class="auth-title">Login to your account</h1>
                <p class="auth-subtitle">Access your villas, uploads, and account features.</p>
            </div>

            <form id="login-form" class="auth-form" action="<?= BASE_URL ?>/../app/auth/process_login.php" method="post">
                <input type="hidden" name="g-token" id="g-token" value="">

                <div class="form-group">
                    <label for="username">Username</label>
                    <input required type="text" name="username" id="username" autocomplete="username">
                </div>

                <div class="form-group">
                    <label for="password">Password</label>
                    <input required type="password" name="psw" id="password" autocomplete="current-password">
                </div>

                <div class="form-group">
                    <div class="g-recaptcha" data-sitekey="<?= htmlspecialchars(RECAPTCHA_SITE_KEY) ?>"></div>
                </div>

                <button type="submit" name="submit" class="btn btn-primary btn-block">Login</button>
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
                Don’t have an account?
                <a href="<?= BASE_URL ?>/register.php">Create one here</a>
            </p>
        </div>
    </section>
</main>

<script src="https://www.google.com/recaptcha/api.js"></script>
<script>
    function onSubmit(token) {
        document.getElementById("login-form").submit();
    }
</script>

<?php require_once __DIR__ . '/../app/views/partials/footer.php'; ?>