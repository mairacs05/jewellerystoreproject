<?php
require __DIR__ . '/includes/bootstrap.php';
$name = $email = $error = '';

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    csrf_check();
    $name = trim(is_string($_POST['name'] ?? null) ? $_POST['name'] : '');
    $email = trim(is_string($_POST['email'] ?? null) ? $_POST['email'] : '');
    $password = is_string($_POST['password'] ?? null) ? $_POST['password'] : '';
    $confirm = is_string($_POST['confirm_password'] ?? null) ? $_POST['confirm_password'] : '';

    // PHP validation: strings, email format and a regular expression.
    if (!$name || strlen($name) > 100 || !filter_var($email, FILTER_VALIDATE_EMAIL) ||
        strlen($email) > 191 || !preg_match('/^.{6,72}$/', $password) || $password !== $confirm) {
        $error = 'Enter valid details and matching passwords (6–72 characters).';
    } else {
        $stmt = $pdo->prepare('SELECT id FROM users WHERE email = ?');
        $stmt->execute([$email]);
        if ($stmt->fetch()) {
            $error = 'Email already registered. Please sign in.';
        } else {
            try {
                $stmt = $pdo->prepare('INSERT INTO users (name, email, password_hash, role) VALUES (?, ?, ?, ?)');
                $stmt->execute([$name, $email, password_hash($password, PASSWORD_DEFAULT), 'customer']);
                session_regenerate_id(true);
                $_SESSION['user_id'] = (int)$pdo->lastInsertId();
                $_SESSION['role'] = 'customer';
                header('Location: index.php#collection');
                exit;
            } catch (PDOException $e) {
                $error = 'Unable to create your account. Please try again.';
            }
        }
    }
}
$pageTitle = 'Join the circle | Simora';
require __DIR__ . '/includes/header.php';
?>
<section class="panel form-panel">
  <h1>Join the circle</h1>
  <?php if ($error): ?><p class="error" role="alert"><?= e($error) ?></p><?php endif; ?>
  <form method="post" onsubmit="return validateSignup()">
    <?= token() ?>
    <label>Full name <input name="name" value="<?= e($name) ?>" maxlength="100" required autocomplete="name"></label>
    <label>Email <input type="email" name="email" value="<?= e($email) ?>" maxlength="191" required autocomplete="email"></label>
    <label>Password (6+ characters) <input type="password" name="password" id="password" minlength="6" maxlength="72" required autocomplete="new-password"></label>
    <label>Confirm password <input type="password" name="confirm_password" id="confirm-password" minlength="6" maxlength="72" required autocomplete="new-password"></label>
    <button type="submit">Create account</button>
  </form>
  <p><a href="login.php">Already a member? Sign in</a></p>
</section>
<script>
function validateSignup() {
    var password = document.getElementById('password').value;
    var confirm = document.getElementById('confirm-password').value;
    var pattern = /^.{6,72}$/;
    if (!pattern.test(password) || password !== confirm) {
        alert('Enter matching passwords with 6–72 characters.');
        return false;
    }
    return true;
}
</script>
<?php require __DIR__ . '/includes/footer.php'; ?>
