<?php

require_once __DIR__ . '/../../config/bootstrap.php';

if ($_SERVER['REQUEST_METHOD'] !== 'POST') {
    header('Location: ' . BASE_URL . '/edit_villa.php');
    exit;
}

if (!isset($_SESSION['user_id'], $_SESSION['username'])) {
    $error = urlencode('You must be logged in to update a villa.');
    header('Location: ' . BASE_URL . '/login.php?error=' . $error);
    exit;
}

$villaId = trim($_POST['villa_id'] ?? '');
$title = trim($_POST['title'] ?? '');
$space = trim($_POST['space'] ?? '');
$address = trim($_POST['address'] ?? '');
$telephone = trim($_POST['telephone'] ?? '');
$longitude = trim($_POST['longitude'] ?? '');
$latitude = trim($_POST['latitude'] ?? '');
$county = trim($_POST['county'] ?? '');
$equipment = trim($_POST['equipment'] ?? '');
$rating = trim($_POST['rating'] ?? '');

$userId = (int) $_SESSION['user_id'];

if (
    $villaId === '' ||
    $title === '' ||
    $space === '' ||
    $address === '' ||
    $telephone === '' ||
    $longitude === '' ||
    $latitude === '' ||
    $county === '' ||
    $equipment === '' ||
    $rating === ''
) {
    $error = urlencode('Please fill in all required fields.');
    header('Location: ' . BASE_URL . '/edit_villa_form.php?id=' . urlencode($villaId) . '&error=' . $error);
    exit;
}

if (!ctype_digit($villaId)) {
    $error = urlencode('Invalid villa ID.');
    header('Location: ' . BASE_URL . '/edit_villa.php?error=' . $error);
    exit;
}

if (!is_numeric($space) || (int) $space < 1) {
    $error = urlencode('Please enter a valid space value.');
    header('Location: ' . BASE_URL . '/edit_villa_form.php?id=' . urlencode($villaId) . '&error=' . $error);
    exit;
}

if (!is_numeric($rating) || (int) $rating < 1 || (int) $rating > 5) {
    $error = urlencode('Villa rating must be between 1 and 5.');
    header('Location: ' . BASE_URL . '/edit_villa_form.php?id=' . urlencode($villaId) . '&error=' . $error);
    exit;
}

if (!is_numeric($latitude) || !is_numeric($longitude)) {
    $error = urlencode('Please enter valid latitude and longitude values.');
    header('Location: ' . BASE_URL . '/edit_villa_form.php?id=' . urlencode($villaId) . '&error=' . $error);
    exit;
}

$ownershipStmt = $pdo->prepare('SELECT id FROM villas WHERE id = :id AND user_id = :user_id LIMIT 1');
$ownershipStmt->execute([
    'id' => (int) $villaId,
    'user_id' => $userId,
]);

$ownedVilla = $ownershipStmt->fetch();

if (!$ownedVilla) {
    $error = urlencode('Villa not found or you do not have permission to update it.');
    header('Location: ' . BASE_URL . '/edit_villa.php?error=' . $error);
    exit;
}

$updateStmt = $pdo->prepare(
    'UPDATE villas
     SET title = :title,
         space = :space,
         address = :address,
         telephone = :telephone,
         longitude = :longitude,
         latitude = :latitude,
         county = :county,
         equipment = :equipment,
         rating = :rating
     WHERE id = :id AND user_id = :user_id'
);

$result = $updateStmt->execute([
    'title' => $title,
    'space' => (int) $space,
    'address' => $address,
    'telephone' => $telephone,
    'longitude' => $longitude,
    'latitude' => $latitude,
    'county' => $county,
    'equipment' => $equipment,
    'rating' => (int) $rating,
    'id' => (int) $villaId,
    'user_id' => $userId,
]);

if (!$result) {
    $error = urlencode('Something went wrong. Please try again.');
    header('Location: ' . BASE_URL . '/edit_villa_form.php?id=' . urlencode($villaId) . '&error=' . $error);
    exit;
}

$success = urlencode('Your villa was updated successfully.');
header('Location: ' . BASE_URL . '/edit_villa.php?success=' . $success);
exit;