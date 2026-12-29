<?php
require __DIR__ . '/includes/bootstrap.php';
user_required();

$stmt = $pdo->prepare('SELECT name, email, role FROM users WHERE id = ?');
$stmt->execute([$_SESSION['user_id']]);
$user = $stmt->fetch();
if (!$user) {
    session_unset();
    header('Location: login.php');
    exit;
}
$pageTitle = 'My account | Simora';
require __DIR__ . '/includes/header.php';
?>
<section class="panel account-panel">
  <h1>Hello, <?= e($user['name']) ?>.</h1>
  <p><?= e($user['email']) ?></p>
  <div class="action-row">
    <a class="button" href="orders.php">My orders</a>
    <a class="button" href="preferences.php">Your preferences</a>
    <?php if ($user['role'] === 'admin'): ?><a class="button" href="admin/dashboard.php">Admin dashboard</a><?php endif; ?>
    <a href="index.php#collection">Explore collection</a>
  </div>
</section>
<?php require __DIR__ . '/includes/footer.php'; ?>
