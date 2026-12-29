<?php
require __DIR__ . '/includes/bootstrap.php';
$error = '';
$email = '';

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    csrf_check();
    $email = trim(is_string($_POST['email'] ?? null) ? $_POST['email'] : '');
    $password = is_string($_POST['password'] ?? null) ? $_POST['password'] : '';
    $stmt = $pdo->prepare('SELECT id, role, password_hash FROM users WHERE email = ?');
    $stmt->execute([$email]);
    $user = $stmt->fetch();

    // Passwords are stored as hashes, not plain text.
    if ($user && password_verify($password, $user['password_hash'])) {
        session_regenerate_id(true);
        $_SESSION['user_id'] = (int)$user['id'];
        $_SESSION['role'] = $user['role'];
        header('Location: ' . ($user['role'] === 'admin' ? 'admin/dashboard.php' : 'index.php#collection'));
        exit;
    }
    $error = 'Invalid email or password.';
}
$pageTitle = 'Sign in | Simora';
require __DIR__ . '/includes/header.php';
?>
<section class="panel form-panel">
  <h1>Welcome back</h1>
  <?php if ($error): ?><p class="error" role="alert"><?= e($error) ?></p><?php endif; ?>
  <form method="post">
    <?= token() ?>
    <label>Email <input type="email" name="email" value="<?= e($email) ?>" required maxlength="191" autocomplete="email"></label>
    <label>Password <input type="password" name="password" required autocomplete="current-password"></label>
    <button type="submit">Sign in</button>
  </form>
  <p><a href="signup.php">New here? Join the circle</a></p>
</section>
<?php require __DIR__ . '/includes/footer.php'; ?>
