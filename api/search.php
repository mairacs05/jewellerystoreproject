<?php
require __DIR__ . '/../includes/bootstrap.php';
header('Content-Type: application/json');

$q = $_GET['q'] ?? '';
$q = is_string($q) ? trim($q) : '';
if ($q === '' || strlen($q) > 100) {
    echo json_encode(['results' => []]);
    exit;
}

$stmt = $pdo->prepare(
    'SELECT * FROM products
     WHERE name LIKE ? OR tags LIKE ? OR category LIKE ?
     ORDER BY name ASC LIMIT 6'
);
$like = '%' . $q . '%';
$stmt->execute([$like, $like, $like]);
$results = $stmt->fetchAll();

foreach ($results as $i => $product) {
    $results[$i] = ['id' => (int)$product['id'], 'name' => $product['name'], 'price' => price_label($product)];
}

echo json_encode(['results' => $results]);