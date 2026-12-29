<?php
require __DIR__ . '/includes/bootstrap.php';
require __DIR__ . '/includes/cart_helpers.php';
user_required();

$cart = $_SESSION['cart'] ?? [];
if (!$cart) {
    header('Location: cart.php');
    exit;
}
$rows = simora_cart_rows($pdo, $cart);
$total = 0;
$canCheckout = true;
foreach ($rows as $row) {
    if (!simora_product_can_buy($row['product'], simora_cart_quantity($cart, $row['item']['id']))) {
        $canCheckout = false;
    }
    if ($row['product']) {
        $total += (float)$row['product']['price'];
    }
}
$error = $canCheckout ? '' : 'A product is unavailable. Please return to your bag.';
$name = $phone = $city = $address = $reference = '';

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    csrf_check();
    $name = simora_post_text('name', 100);
    $phone = simora_post_text('phone', 30);
    $city = simora_post_text('city', 100);
    $address = simora_post_text('address', 500);
    $reference = simora_post_text('reference', 150);

    if (!$canCheckout) {
        $error = 'Your bag contains unavailable products.';
    } elseif (!$name || !$city || !$address || !$reference || !preg_match('/^[0-9+() -]{7,30}$/', $phone)) {
        $error = 'Please complete all details and enter a valid phone number.';
    } else {
        try {
            // Recheck prices and stock inside a database transaction.
            $pdo->beginTransaction();
            $orderRows = [];
            $total = 0;
            $reduceStock = $pdo->prepare('UPDATE products SET stock = stock - 1 WHERE id = ?');
            foreach ($cart as $item) {
                $product = simora_find_product($pdo, $item['id'], true);
                if (!simora_product_can_buy($product)) {
                    throw new RuntimeException('A product is no longer available.');
                }
                if ($product['availability'] === 'ready') {
                    $reduceStock->execute([$product['id']]);
                }
                $total += (float)$product['price'];
                $orderRows[] = ['product' => $product, 'item' => $item];
            }
            $stmt = $pdo->prepare(
                'INSERT INTO orders (user_id, customer_name, phone, city, address, total, payment_reference)
                 VALUES (?, ?, ?, ?, ?, ?, ?)'
            );
            $stmt->execute([$_SESSION['user_id'], $name, $phone, $city, $address, $total, $reference]);
            $orderId = (int)$pdo->lastInsertId();

            $stmt = $pdo->prepare(
                'INSERT INTO order_items (order_id, product_id, product_name, quantity, unit_price, custom_size, custom_color, custom_note)
                 VALUES (?, ?, ?, 1, ?, ?, ?, ?)'
            );
            foreach ($orderRows as $row) {
                $p = $row['product'];
                $i = $row['item'];
                $stmt->execute([$orderId, $p['id'], $p['name'], $p['price'], $i['size'] ?? '', $i['colour'] ?? '', $i['note'] ?? '']);
            }
            $pdo->commit();
            unset($_SESSION['cart']);

        } catch (Throwable $e) {
            if ($pdo->inTransaction()) {
                $pdo->rollBack();
            }
            $error = 'Unable to place the order. Check your stock and try again.';
        }
        if (!$error) {
            // File handling exercise: CSV logging AFTER the order succeeds.
            // Do not write customer names, phone numbers, addresses or payment references into this file.
            $logDir = __DIR__ . '/logs';
            if (!is_dir($logDir)) {
                @mkdir($logDir, 0755, true);
            }
            $file = @fopen($logDir . '/orders.csv', 'a');
            if ($file) {
                if (flock($file, LOCK_EX)) {
                    fputcsv($file, [$orderId, $total, date('Y-m-d H:i:s')]);
                    flock($file, LOCK_UN);
                }
                fclose($file);
            }
            $_SESSION['simora_message'] = 'Order received. Payment reference awaits verification.';
            header('Location: orders.php');
            exit;
        }
    }
}
$pageTitle = 'Checkout | Simora';
require __DIR__ . '/includes/header.php';
?>
<section class="panel form-panel">
  <h1>Checkout</h1>
  <?php if ($error): ?><p class="error" role="alert"><?= e($error) ?></p><?php endif; ?>
  <?php if ($canCheckout): ?>
    <div class="checkout-summary">
      <h3>Your order</h3>
      <?php foreach ($rows as $row): ?>
        <p><?= e($row['product']['name']) ?> — <?= e(money((float)$row['product']['price'])) ?></p>
      <?php endforeach; ?>
      <p><strong>Total: <?= e(money($total)) ?></strong></p>
    </div>
    <form method="post">
      <?= token() ?>
      <label>Full name <input name="name" value="<?= e($name) ?>" required maxlength="100" autocomplete="name"></label>
      <label>Phone <input type="tel" name="phone" value="<?= e($phone) ?>" required maxlength="30" autocomplete="tel"></label>
      <label>City <input name="city" value="<?= e($city) ?>" required maxlength="100"></label>
      <label>Delivery address <textarea name="address" required maxlength="500"><?= e($address) ?></textarea></label>
      <label>Easypaisa transaction reference <input name="reference" value="<?= e($reference) ?>" required maxlength="150"></label>
      <p class="muted">Payment is manually verified. This is not an automatic payment gateway.</p>
      <button type="submit">Place my order</button>
    </form>
  <?php endif; ?>
  <p><a href="cart.php">Back to your bag</a></p>
</section>
<?php require __DIR__ . '/includes/footer.php'; ?>
