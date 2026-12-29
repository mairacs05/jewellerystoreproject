<?php
require __DIR__ . '/includes/bootstrap.php';

// Use the categories that actually contain products.
$categories = $pdo->query('SELECT DISTINCT category FROM products ORDER BY category')->fetchAll(PDO::FETCH_COLUMN);
$favourite = $_COOKIE['simora_favourite'] ?? '';
$signedIn = !empty($_SESSION['user_id']);

// Registered customers keep their own preference in the database.
if ($signedIn) {
    $stmt = $pdo->prepare('SELECT favourite_category FROM users WHERE id = ?');
    $stmt->execute([$_SESSION['user_id']]);
    $favourite = $stmt->fetchColumn() ?: '';
}
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    csrf_check();
    $category = $_POST['category'] ?? '';
    if (in_array($category, $categories, true)) {
        if ($signedIn) {
            $stmt = $pdo->prepare('UPDATE users SET favourite_category = ? WHERE id = ?');
            $stmt->execute([$category, $_SESSION['user_id']]);
        }
        $cookiePath = rtrim(dirname($_SERVER['SCRIPT_NAME']), '/') . '/';
        setcookie('simora_favourite', $category, time() + 30 * 86400, $cookiePath, false, true);
        $_SESSION['simora_message'] = 'Your favourite category was saved.';
    }
    header('Location: preferences.php');
    exit;
}
$pageTitle = 'Preferences | Simora';
require __DIR__ . '/includes/header.php';
?>
<section class="panel form-panel">
  <h1>Your favourite category</h1>
  <p><?= $signedIn ? 'Your selected category is saved with your Simora account and can be viewed by the store admin.' : 'Your choice is saved in this browser. Sign in to save a preference with your account.' ?></p>
  <form method="post">
    <?= token() ?>
    <label>Choose a category
      <select name="category" required>
        <option value="">Select category</option>
        <?php foreach ($categories as $category): ?>
          <option value="<?= e($category) ?>" <?= $favourite === $category ? 'selected' : '' ?>><?= e($category) ?></option>
        <?php endforeach; ?>
      </select>
    </label>
    <button type="submit">Save preference</button>
  </form>
  <?php if (in_array($favourite, $categories, true)): ?>
    <p>Your favourite: <strong><?= e($favourite) ?></strong> <?= $signedIn ? '(saved to your account).' : '(saved in a cookie for 30 days).' ?></p>
    <a href="index.php?category=<?= e(rawurlencode($favourite)) ?>#collection">Shop my favourite category</a>
  <?php endif; ?>
</section>
<?php require __DIR__ . '/includes/footer.php'; ?>
