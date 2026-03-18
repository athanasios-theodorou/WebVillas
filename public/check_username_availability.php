<?php

require_once __DIR__ . '/../config/bootstrap.php';

header('Content-Type: application/json');

$username = trim($_GET['username'] ?? '');

if ($username === '') {
    echo json_encode([
        'available' => false,
        'message' => 'Please enter a username.'
    ]);
    exit;
}

$stmt = $pdo->prepare('SELECT COUNT(*) FROM users WHERE username = :username');
$stmt->execute([
    'username' => $username
]);

$count = (int) $stmt->fetchColumn();

if ($count > 0) {
    echo json_encode([
        'available' => false,
        'message' => 'Username is not available.'
    ]);
    exit;
}

echo json_encode([
    'available' => true,
    'message' => 'Username is available.'
]);
exit;