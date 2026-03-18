<?php

require_once __DIR__ . '/../../config/bootstrap.php';

if ($_SERVER['REQUEST_METHOD'] !== 'POST') {
    header('Location: ' . BASE_URL . '/insert_new_villa.php');
    exit;
}

if (!isset($_SESSION['user_id'], $_SESSION['username'])) {
    $error = urlencode('You must be logged in to create a villa.');
    header('Location: ' . BASE_URL . '/login.php?error=' . $error);
    exit;
}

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
    header('Location: ' . BASE_URL . '/insert_new_villa.php?error=' . $error);
    exit;
}

if (!is_numeric($space) || (int) $space < 1) {
    $error = urlencode('Please enter a valid space value.');
    header('Location: ' . BASE_URL . '/insert_new_villa.php?error=' . $error);
    exit;
}

if (!is_numeric($rating) || (int) $rating < 1 || (int) $rating > 5) {
    $error = urlencode('Villa rating must be between 1 and 5.');
    header('Location: ' . BASE_URL . '/insert_new_villa.php?error=' . $error);
    exit;
}

if (!is_numeric($latitude) || !is_numeric($longitude)) {
    $error = urlencode('Please enter valid latitude and longitude values.');
    header('Location: ' . BASE_URL . '/insert_new_villa.php?error=' . $error);
    exit;
}

$stmt = $pdo->prepare(
    'INSERT INTO villas (
        title,
        county,
        address,
        telephone,
        equipment,
        latitude,
        longitude,
        user_id,
        rating,
        space
    ) VALUES (
        :title,
        :county,
        :address,
        :telephone,
        :equipment,
        :latitude,
        :longitude,
        :user_id,
        :rating,
        :space
    )'
);

$result = $stmt->execute([
    'title' => $title,
    'county' => $county,
    'address' => $address,
    'telephone' => $telephone,
    'equipment' => $equipment,
    'latitude' => $latitude,
    'longitude' => $longitude,
    'user_id' => $userId,
    'rating' => (int) $rating,
    'space' => (int) $space,
]);

if (!$result) {
    $error = urlencode('Something went wrong. Please try again.');
    header('Location: ' . BASE_URL . '/insert_new_villa.php?error=' . $error);
    exit;
}

$success = urlencode('The villa was created successfully.');
header('Location: ' . BASE_URL . '/insert_new_villa.php?success=' . $success);
exit;