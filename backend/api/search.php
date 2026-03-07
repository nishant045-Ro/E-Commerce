<?php
require_once __DIR__ . '/../includes/config.php';
require_once __DIR__ . '/../includes/helpers.php';
require_once __DIR__ . '/classes.php';

header('Content-Type: application/json');

$query = $_GET['q'] ?? '';

if (strlen($query) < 2) {
    apiResponse(false, 'Query too short');
}

$searchResults = $products->search($query, 20);
apiResponse(true, '', ['products' => $searchResults]);
?>
