<?php

require_once __DIR__ . '/../../config/bootstrap.php';

if ($_SERVER['REQUEST_METHOD'] !== 'POST') {
    header('Location: ' . BASE_URL . '/login.php');
    exit;
}

$username = trim($_POST['username'] ?? '');
$password = $_POST['psw'] ?? '';
$recaptchaResponse = $_POST['g-recaptcha-response'] ?? '';

if ($username === '' || $password === '') {
    $error = urlencode('Please fill in all required fields.');
    header('Location: ' . BASE_URL . '/login.php?error=' . $error);
    exit;
}

if ($recaptchaResponse === '') {
    $error = urlencode('Please verify that you are not a robot.');
    header('Location: ' . BASE_URL . '/login.php?error=' . $error);
    exit;
}

$verifyUrl = 'https://www.google.com/recaptcha/api/siteverify?secret='
    . urlencode(RECAPTCHA_SECRET_KEY)
    . '&response='
    . urlencode($recaptchaResponse);

$verifyResponse = @file_get_contents($verifyUrl);
$captchaResult = $verifyResponse ? json_decode($verifyResponse, true) : null;

if (!$captchaResult || empty($captchaResult['success'])) {
    $error = urlencode('reCAPTCHA verification failed. Please try again.');
    header('Location: ' . BASE_URL . '/login.php?error=' . $error);
    exit;
}

$stmt = $pdo->prepare('SELECT id, username, password, status FROM users WHERE username = :username LIMIT 1');
$stmt->execute(['username' => $username]);
$user = $stmt->fetch();

if (!$user) {
    $error = urlencode('The credentials you entered are incorrect.');
    header('Location: ' . BASE_URL . '/login.php?error=' . $error);
    exit;
}

if ($user['status'] !== 'active') {
    $error = urlencode('Your account is not active yet.');
    header('Location: ' . BASE_URL . '/login.php?error=' . $error);
    exit;
}

if (!password_verify($password, $user['password'])) {
    $error = urlencode('The credentials you entered are incorrect.');
    header('Location: ' . BASE_URL . '/login.php?error=' . $error);
    exit;
}

session_regenerate_id(true);
$_SESSION['user_id'] = (int) $user['id'];
$_SESSION['username'] = $user['username'];

header('Location: ' . HOME_URL);
exit;