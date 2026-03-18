<?php

require_once __DIR__ . '/../../config/bootstrap.php';

if ($_SERVER['REQUEST_METHOD'] !== 'POST') {
    header('Location: ' . BASE_URL . '/upload_img.php');
    exit;
}

if (!isset($_SESSION['user_id'], $_SESSION['username'])) {
    $error = urlencode('You must be logged in to upload images.');
    header('Location: ' . BASE_URL . '/login.php?error=' . $error);
    exit;
}

$userId = (int) $_SESSION['user_id'];
$villaId = trim($_POST['villa_id'] ?? '');
$imageTitle = trim($_POST['name'] ?? '');
$isPrimary = isset($_POST['is_primary']) ? 1 : 0;

if ($villaId === '' || $imageTitle === '' || !isset($_FILES['image'])) {
    $error = urlencode('Please fill in all required fields.');
    header('Location: ' . BASE_URL . '/upload_img.php?error=' . $error);
    exit;
}

if (!ctype_digit($villaId)) {
    $error = urlencode('Invalid villa selection.');
    header('Location: ' . BASE_URL . '/upload_img.php?error=' . $error);
    exit;
}

$ownershipStmt = $pdo->prepare('SELECT id FROM villas WHERE id = :id AND user_id = :user_id LIMIT 1');
$ownershipStmt->execute([
    'id' => (int) $villaId,
    'user_id' => $userId
]);

$ownedVilla = $ownershipStmt->fetch();

if (!$ownedVilla) {
    $error = urlencode('You can only upload images for your own villas.');
    header('Location: ' . BASE_URL . '/upload_img.php?error=' . $error);
    exit;
}

if ($_FILES['image']['error'] !== UPLOAD_ERR_OK) {
    $error = urlencode('Image upload failed. Please try again.');
    header('Location: ' . BASE_URL . '/upload_img.php?error=' . $error);
    exit;
}

$originalName = $_FILES['image']['name'];
$fileSize = (int) $_FILES['image']['size'];
$tmpName = $_FILES['image']['tmp_name'];
$extension = strtolower(pathinfo($originalName, PATHINFO_EXTENSION));

if ($fileSize > 500000) {
    $error = urlencode('The file is too large. Please choose a smaller image.');
    header('Location: ' . BASE_URL . '/upload_img.php?error=' . $error);
    exit;
}

if (!in_array($extension, ['jpg', 'jpeg'], true)) {
    $error = urlencode('Only JPG and JPEG image files are allowed.');
    header('Location: ' . BASE_URL . '/upload_img.php?error=' . $error);
    exit;
}

$baseFileName = preg_replace('/[^a-zA-Z0-9_-]/', '_', pathinfo($originalName, PATHINFO_FILENAME));
$finalFileName = $baseFileName . '_' . time() . '.' . $extension;
$targetPath = UPLOADS_ROOT . '/' . $finalFileName;

$stmt = $pdo->prepare('SELECT COUNT(*) FROM villa_images WHERE image_filename = :image_filename');
$stmt->execute([
    'image_filename' => $finalFileName
]);

$exists = (int) $stmt->fetchColumn();

if ($exists > 0) {
    $error = urlencode('An image with this filename already exists.');
    header('Location: ' . BASE_URL . '/upload_img.php?error=' . $error);
    exit;
}

if (!move_uploaded_file($tmpName, $targetPath)) {
    $error = urlencode('Failed to save the uploaded image.');
    header('Location: ' . BASE_URL . '/upload_img.php?error=' . $error);
    exit;
}

try {
    $pdo->beginTransaction();

    if ($isPrimary === 1) {
        $resetStmt = $pdo->prepare('UPDATE villa_images SET is_primary = 0 WHERE villa_id = :villa_id');
        $resetStmt->execute([
            'villa_id' => (int) $villaId
        ]);
    }

    $insertStmt = $pdo->prepare(
        'INSERT INTO villa_images (villa_id, user_id, image_title, image_filename, is_primary)
         VALUES (:villa_id, :user_id, :image_title, :image_filename, :is_primary)'
    );

    $insertStmt->execute([
        'villa_id' => (int) $villaId,
        'user_id' => $userId,
        'image_title' => $imageTitle,
        'image_filename' => $finalFileName,
        'is_primary' => $isPrimary
    ]);

    $pdo->commit();
} catch (Throwable $e) {
    $pdo->rollBack();

    if (file_exists($targetPath)) {
        unlink($targetPath);
    }

    $error = urlencode('Something went wrong while saving the image.');
    header('Location: ' . BASE_URL . '/upload_img.php?error=' . $error);
    exit;
}

$success = urlencode('The image was uploaded successfully.');
header('Location: ' . BASE_URL . '/my_images.php?success=' . $success);
exit;