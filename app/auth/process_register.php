<?php

declare(strict_types=1);

use PHPMailer\PHPMailer\PHPMailer;
use PHPMailer\PHPMailer\Exception;

require_once __DIR__ . '/../../config/bootstrap.php';
require_once __DIR__ . '/../../vendor/autoload.php';

if ($_SERVER['REQUEST_METHOD'] !== 'POST') {
    header('Location: ' . BASE_URL . '/register.php');
    exit;
}

$username = trim($_POST['username'] ?? '');
$password = $_POST['psw'] ?? '';
$email = trim($_POST['email'] ?? '');

if ($username === '' || $password === '' || $email === '') {
    $error = urlencode('Please fill in all required fields.');
    header('Location: ' . BASE_URL . '/register.php?error=' . $error);
    exit;
}

if (!filter_var($email, FILTER_VALIDATE_EMAIL)) {
    $error = urlencode('Please enter a valid email address.');
    header('Location: ' . BASE_URL . '/register.php?error=' . $error);
    exit;
}

if (mb_strlen($password) < 10) {
    $error = urlencode('Your password must be at least 10 characters long.');
    header('Location: ' . BASE_URL . '/register.php?error=' . $error);
    exit;
}

$stmt = $pdo->prepare('SELECT id FROM users WHERE username = :username LIMIT 1');
$stmt->execute(['username' => $username]);
$usernameExists = $stmt->fetch();

if ($usernameExists) {
    $error = urlencode('An account with this username already exists.');
    header('Location: ' . BASE_URL . '/register.php?error=' . $error);
    exit;
}

$stmt = $pdo->prepare('SELECT id FROM users WHERE email = :email LIMIT 1');
$stmt->execute(['email' => $email]);
$emailExists = $stmt->fetch();

if ($emailExists) {
    $error = urlencode('An account with this email address already exists.');
    header('Location: ' . BASE_URL . '/register.php?error=' . $error);
    exit;
}

$passwordHash = password_hash($password, PASSWORD_DEFAULT);
$activationCode = random_int(10000, 99999);

$insertStmt = $pdo->prepare(
    'INSERT INTO users (username, password, email, account_activator, status)
     VALUES (:username, :password, :email, :account_activator, :status)'
);

$insertStmt->execute([
    'username' => $username,
    'password' => $passwordHash,
    'email' => $email,
    'account_activator' => $activationCode,
    'status' => 'inactive',
]);

$activationUrl = BASE_URL . '/account_activation.php';

try {
    $mail = new PHPMailer(true);
    $mail->isSMTP();
    $mail->Host = MAIL_HOST;
    $mail->SMTPAuth = true;
    $mail->Username = MAIL_USERNAME;
    $mail->Password = MAIL_PASSWORD;
    $mail->SMTPSecure = PHPMailer::ENCRYPTION_STARTTLS;
    $mail->Port = MAIL_PORT;
    $mail->CharSet = 'UTF-8';

    $mail->setFrom(MAIL_FROM_EMAIL, MAIL_FROM_NAME);
    $mail->addAddress($email, $username);

    $mail->Subject = 'Account Activation Required';
    $mail->Body =
        "Hello {$username},\n\n" .
        "Your activation code is: {$activationCode}\n\n" .
        "Complete your account activation here:\n{$activationUrl}\n\n" .
        "WebVillas";

    $mail->send();
} catch (Exception $e) {
    $error = urlencode('Your account was created, but the activation email could not be sent.');
    header('Location: ' . BASE_URL . '/register.php?error=' . $error);
    exit;
}

$success = urlencode('Your account has been created successfully. Please check your email to activate it.');
header('Location: ' . BASE_URL . '/register.php?success=' . $success);
exit;