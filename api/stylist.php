<?php
require __DIR__ . '/../includes/bootstrap.php';
header('Content-Type: application/json');

$occasion = $_GET['occasion'] ?? 'everyday';
$mood     = $_GET['mood'] ?? 'soft';
$budget   = (float)($_GET['budget'] ?? 500);
if (!in_array($occasion, ['everyday', 'gift', 'party'], true)) $occasion = 'everyday';
if (!in_array($mood, ['soft', 'playful', 'bold'], true)) $mood = 'soft';
$budget = max(0, min(10000, $budget));

$stmt = $pdo->prepare("SELECT * FROM products WHERE price > 0 AND price <= ? AND (stock > 0 OR availability = 'made_to_order') ORDER BY price ASC");
$stmt->execute([$budget]);
$products = $stmt->fetchAll();

$picks = [];

foreach ($products as $p) {
    if (requires_quote($p)) continue;
    $tags = explode(',', strtolower($p['tags'] ?? ''));
    $score = 0;

    if (in_array(strtolower($mood), $tags, true)) $score += 2;
    if ($mood === 'soft' && (in_array('pearl', $tags) || in_array('pastel', $tags) || in_array('blush', $tags) || in_array('satin', $tags))) $score += 1;
    if ($mood === 'playful' && (in_array('star', $tags) || in_array('beaded', $tags) || in_array('butterfly', $tags) || in_array('colorful', $tags))) $score += 2;
    if ($mood === 'bold' && (in_array('red', $tags) || in_array('party', $tags) || in_array('premium', $tags))) $score += 2;
    if (in_array(strtolower($occasion), $tags, true)) $score += 2;

    $picks[] = [
        'id'     => (int)$p['id'],
        'name'   => $p['name'],
        'price'  => price_label($p),
        'reason' => "Picked for your $mood mood ($occasion wear).",
        'score'  => $score
    ];
}

function compare_score($a, $b) {
    return $b['score'] - $a['score'];
}
usort($picks, 'compare_score');
$top = array_slice($picks, 0, 3);

echo json_encode(['recommendations' => $top]);