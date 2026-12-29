<?php
require __DIR__ . '/includes/bootstrap.php';
user_required();

// Only orders belonging to the signed-in user are shown.
$stmt = $pdo->prepare('SELECT * FROM orders WHERE user_id = ? ORDER BY id DESC');
$stmt->execute([$_SESSION['user_id']]);
$orders = $stmt->fetchAll();
$itemStmt = $pdo->prepare('SELECT product_name, quantity, unit_price, custom_size, custom_color, custom_note FROM order_items WHERE order_id = ?');
$pageTitle = 'My orders | Simora';
require __DIR__ . '/includes/header.php';
?>
<section class="panel orders-panel">
  <h1>Your orders</h1>
  <?php if (!$orders): ?>
    <p>No orders yet.</p>
    <a class="button" href="index.php#collection">Explore the collection</a>
  <?php endif; ?>
  <?php foreach ($orders as $order): ?>
    <article class="order-card">
      <h3>Order #<?= (int)$order['id'] ?> · <?= e(ucwords(str_replace('_', ' ', $order['status']))) ?></h3>
      <p><?= e($order['created_at']) ?> · <strong><?= e(money((float)$order['total'])) ?></strong></p>
      <p class="muted">Payment reference: <?= e($order['payment_reference']) ?></p>
      <?php $itemStmt->execute([$order['id']]); ?>
      <ul>
        <?php foreach ($itemStmt->fetchAll() as $item): ?>
          <li><?= e($item['product_name']) ?> × <?= (int)$item['quantity'] ?> — <?= e(money((float)$item['unit_price'])) ?>
            <small><?= e(implode(' · ', array_filter([$item['custom_size'], $item['custom_color'], $item['custom_note']]))) ?></small>
          </li>
        <?php endforeach; ?>
      </ul>
    </article>
  <?php endforeach; ?>
</section>
<?php require __DIR__ . '/includes/footer.php'; ?>
