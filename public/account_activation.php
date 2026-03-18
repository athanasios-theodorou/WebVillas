<?php
require_once __DIR__ . '/../config/bootstrap.php';

$error = $_GET['error'] ?? '';
$success = $_GET['success'] ?? '';

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $verificationNumber = trim($_POST['verification_number'] ?? '');

    if ($verificationNumber === '') {
        $error = urlencode('Please enter your activation code.');
        header('Location: ' . BASE_URL . '/account_activation.php?error=' . $error);
        exit;
    }

    $stmt = $pdo->prepare('SELECT id, account_activator, status FROM users WHERE account_activator = :account_activator LIMIT 1');
    $stmt->execute([
        'account_activator' => $verificationNumber
    ]);

    $user = $stmt->fetch();

    if (!$user) {
        $error = urlencode('The activation code you entered is invalid.');
        header('Location: ' . BASE_URL . '/account_activation.php?error=' . $error);
        exit;
    }

    if ($user['status'] === 'active') {
        $success = urlencode('Your account is already active. You can now log in.');
        header('Location: ' . BASE_URL . '/login.php?success=' . $success);
        exit;
    }

    $updateStmt = $pdo->prepare('UPDATE users SET status = :status WHERE id = :id');
    $updateStmt->execute([
        'status' => 'active',
        'id' => $user['id']
    ]);

    $success = urlencode('Your account has been activated successfully. You can now log in.');
    header('Location: ' . BASE_URL . '/login.php?success=' . $success);
    exit;
}

require_once __DIR__ . '/../app/views/partials/header.php';
require_once __DIR__ . '/../app/views/partials/navbar.php';
?>

<main class="auth-page">
    <section class="auth-section">
        <div class="auth-card">
            <div class="auth-card-header">
                <p class="auth-eyebrow">Account Activation</p>
                <h1 class="auth-title">Activate your account</h1>
                <p class="auth-subtitle">
                    Enter the activation code you received by email to complete your registration.
                </p>
            </div>

            <form class="auth-form" action="<?= BASE_URL ?>/account_activation.php" method="post">
                <div class="form-group">
                    <label for="verification_number">Activation Code</label>
                    <input
                        required
                        type="text"
                        name="verification_number"
                        id="verification_number"
                        inputmode="numeric"
                        pattern="\d{5}"
                        maxlength="5"
                        autocomplete="one-time-code"
                    >
                </div>

                <button type="submit" name="submit" class="btn btn-primary btn-block">
                    Activate Account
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

            <p class="auth-helper-text">
                Already activated your account?
                <a href="<?= BASE_URL ?>/login.php">Go to login</a>
            </p>
        </div>
    </section>
</main>

<?php require_once __DIR__ . '/../app/views/partials/footer.php'; ?>