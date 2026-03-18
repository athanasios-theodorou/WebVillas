<?php

require_once __DIR__ . '/../../config/bootstrap.php';

if (!isset($_SESSION['user_id'], $_SESSION['username'])) {
    $error = urlencode('You must be logged in to delete images.');
    header('Location: ' . BASE_URL . '/login.php?error=' . $error);
    exit;
}

$id = trim($_GET['id'] ?? '');

if ($id === '' || !ctype_digit($id)) {
    $error = urlencode('Invalid image request.');
    header('Location: ' . BASE_URL . '/my_images.php?error=' . $error);
    exit;
}

$stmt = $pdo->prepare(
    'SELECT id, image_filename
     FROM villa_images
     WHERE id = :id AND user_id = :user_id
     LIMIT 1'
);

$stmt->execute([
    'id' => (int) $id,
    'user_id' => (int) $_SESSION['user_id']
]);

$image = $stmt->fetch();

if (!$image) {
    $error = urlencode('Image not found or you do not have permission to delete it.');
    header('Location: ' . BASE_URL . '/my_images.php?error=' . $error);
    exit;
}

$filePath = UPLOADS_ROOT . '/' . $image['image_filename'];

if (file_exists($filePath)) {
    unlink($filePath);
}

$deleteStmt = $pdo->prepare('DELETE FROM villa_images WHERE id = :id AND user_id = :user_id');
$deleteStmt->execute([
    'id' => (int) $id,
    'user_id' => (int) $_SESSION['user_id']
]);

$success = urlencode('The image was deleted successfully.');
header('Location: ' . BASE_URL . '/my_images.php?success=' . $success);
exit;