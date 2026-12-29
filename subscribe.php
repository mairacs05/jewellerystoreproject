<?php
require __DIR__ . '/includes/bootstrap.php';
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    csrf_check();
    $email = trim(is_string($_POST['email'] ?? null) ? $_POST['email'] : '');
    if (filter_var($email, FILTER_VALIDATE_EMAIL) && strlen($email) <= 191) {
        $stmt = $pdo->prepare('INSERT IGNORE INTO subscribers (email) VALUES (?)');
        $stmt->execute([$email]);
        $_SESSION['simora_message'] = 'Thank you! You are on the Simora newsletter list.';
    } else {
        $_SESSION['simora_message'] = 'Please enter a valid email address.';
    }
}
header('Location: index.php#newsletter');
exit;
