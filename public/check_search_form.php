<?php

require_once __DIR__ . '/../config/bootstrap.php';

header('Content-Type: application/json');

$query = trim($_GET['query'] ?? '');

if ($query === '') {
    echo json_encode([
        'count' => 0,
        'message' => 'No results yet.'
    ]);
    exit;
}

$stmt = $pdo->prepare(
    'SELECT COUNT(*) 
     FROM villas
     WHERE title LIKE :query
        OR county LIKE :query
        OR address LIKE :query
        OR equipment LIKE :query'
);

$searchTerm = '%' . $query . '%';

$stmt->execute([
    'query' => $searchTerm
]);

$count = (int) $stmt->fetchColumn();

echo json_encode([
    'count' => $count,
    'message' => $count . ' result' . ($count === 1 ? '' : 's') . ' found.'
]);
exit;