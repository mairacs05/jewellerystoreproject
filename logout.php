<?php
require __DIR__ . '/includes/bootstrap.php';

// A POST form and CSRF token prevent unwanted sign-out requests.
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    csrf_check();
    session_unset();
    session_destroy();
    if (ini_get('session.use_cookies')) {
        $cookie = session_get_cookie_params();
        setcookie(session_name(), '', time() - 3600, $cookie['path'], $cookie['domain'], $cookie['secure'], $cookie['httponly']);
    }
    header('Location: index.php');
    exit;
}

// Older links using GET can still open a confirmation page safely.
if (empty($_SESSION['user_id'])) {
    header('Location: index.php');
    exit;
}
$pageTitle = 'Sign out | Simora';
require __DIR__ . '/includes/header.php';
?>
<section class="panel form-panel">
  <h1>Sign out?</h1>
  <form method="post">
    <?= token() ?>
    <button type="submit">Sign out</button>
  </form>
  <p><a href="index.php">Stay signed in</a></p>
</section>
<?php require __DIR__ . '/includes/footer.php'; ?>
