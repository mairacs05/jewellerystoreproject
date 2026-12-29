<?php
// Simora - Database connection & common helpers
session_start();

$dbHost = '127.0.0.1';
$dbPort = '3308';
$dbName = 'simora_db';
$dbUser = 'root';
$dbPass = '';

// Optional private settings for a different local XAMPP installation.
if (file_exists(__DIR__ . '/config.local.php')) {
    require __DIR__ . '/config.local.php';
}

try {
    $pdo = new PDO(
        "mysql:host=$dbHost;port=$dbPort;dbname=$dbName;charset=utf8mb4",
        $dbUser,
        $dbPass,
        [
            PDO::ATTR_ERRMODE            => PDO::ERRMODE_EXCEPTION,
            PDO::ATTR_DEFAULT_FETCH_MODE => PDO::FETCH_ASSOC,
        ]
    );
} catch (PDOException $e) {
    die('Database unavailable. Check the local MySQL connection settings.');
}

// CSRF token
if (empty($_SESSION['csrf'])) {
    $_SESSION['csrf'] = bin2hex(random_bytes(32));
}

function e(string $text): string {
    return htmlspecialchars($text, ENT_QUOTES, 'UTF-8');
}

function token(): string {
    return '<input type="hidden" name="csrf_token" value="' . e($_SESSION['csrf']) . '">';
}

function csrf_check(): void {
    $sent = $_POST['csrf_token'] ?? '';
    if (!is_string($sent) || !hash_equals($_SESSION['csrf'] ?? '', $sent)) {
        http_response_code(419);
        exit('Invalid CSRF token.');
    }
}

function money(float $amount): string {
    return 'PKR ' . number_format($amount, 0);
}

function user_required(): void {
    if (empty($_SESSION['user_id'])) {
        header('Location: login.php');
        exit;
    }
}

// Pricing label (fixed / range / custom)
function price_label(array $product): string {
    $type = $product['price_type'] ?? 'fixed';
    $min  = (float)($product['price'] ?? 0);
    $max  = isset($product['price_max']) ? (float)$product['price_max'] : null;

    if ($type === 'custom') {
        return $min > 0 ? 'Custom pricing (from ' . money($min) . ')' : 'Custom quote';
    }
    if ($type === 'range' && $max && $max > $min) {
        return money($min) . ' – ' . money($max);
    }
    return money($min);
}

// Prices that depend on the selected design need a confirmed quotation.
function requires_quote(array $product): bool {
    return (float)$product['price'] <= 0 || ($product['price_type'] ?? 'fixed') !== 'fixed';
}
