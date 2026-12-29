<?php
// Shared header. The admin folder is one level below the store.
$base = strpos($_SERVER['SCRIPT_NAME'], '/admin/') !== false ? '../' : '';
$isSignedIn = !empty($_SESSION['user_id']);
$isAdmin = $isSignedIn && ($_SESSION['role'] ?? '') === 'admin';
$bagCount = count($_SESSION['cart'] ?? []);
$adminPage = $adminPage ?? false;
$pageTitle = $pageTitle ?? 'Simora by Maira | Handmade Accessories';
$logoPath = 'assets/images/logo.jpeg';
foreach (['logo.jpeg', 'logo.png', 'logo.jpg', 'logo.webp'] as $logo) {
    if (is_file(__DIR__ . '/../assets/images/' . $logo)) {
        $logoPath = 'assets/images/' . $logo;
        break;
    }
}
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title><?= e($pageTitle) ?></title>
    <link rel="icon" href="<?= $base . e($logoPath) ?>">
    <link rel="stylesheet" href="<?= $base ?>assets/css/brand.css?v=8">
    <link rel="stylesheet" href="<?= $base ?>assets/css/style.css?v=8">
    <link rel="stylesheet" href="<?= $base ?>assets/css/refinements.css?v=9">
</head>
<body>
<header class="site-header<?= $adminPage ? ' admin-header' : '' ?>">
  <div class="site-inner">
    <a class="site-brand" href="<?= $base ?>index.php">
      <img src="<?= $base . e($logoPath) ?>" alt="Simora logo">
      <span>Simora<small>by Maira</small></span>
    </a>
    <nav class="main-nav" aria-label="Main navigation">
      <?php if ($adminPage): ?>
        <a href="<?= $base ?>index.php">View shop</a>
        <a href="<?= $base ?>admin/dashboard.php">Dashboard</a>
        <form class="sign-out" method="post" action="<?= $base ?>logout.php">
          <?= token() ?>
          <button type="submit">Sign out</button>
        </form>
      <?php else: ?>
      <a href="<?= $base ?>index.php#collection">Shop</a>
      <a href="<?= $base ?>index.php#media">Our story</a>
      <?php if ($isSignedIn): ?>
        <?php if ($isAdmin): ?><a href="<?= $base ?>admin/dashboard.php">Dashboard</a><?php endif; ?>
        <a href="<?= $base ?>account.php">My account</a>
        <a href="<?= $base ?>orders.php">My orders</a>
        <form class="sign-out" method="post" action="<?= $base ?>logout.php">
          <?= token() ?>
          <button type="submit">Sign out</button>
        </form>
      <?php else: ?>
        <a href="<?= $base ?>login.php">Sign in</a>
        <a href="<?= $base ?>signup.php">Join the circle</a>
      <?php endif; ?>
      <a class="site-cart" href="<?= $base ?>cart.php">Bag (<?= $bagCount ?>)</a>
      <?php endif; ?>
    </nav>
  </div>
</header>
<main class="wrap<?= $adminPage ? ' admin-wrap' : '' ?>">
<?php if (!empty($_SESSION['simora_message'])): ?>
  <p class="notice" role="status"><?= e($_SESSION['simora_message']) ?></p>
  <?php unset($_SESSION['simora_message']); ?>
<?php endif; ?>
