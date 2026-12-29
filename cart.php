<?php
require __DIR__ . '/includes/bootstrap.php';
require __DIR__ . '/includes/cart_helpers.php';

// Sessions store one row for each item added to the shopping bag.
$cart = $_SESSION['cart'] ?? [];
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    csrf_check();
    if (isset($_POST['clear'])) {
        $cart = [];
    } elseif (isset($_POST['remove'])) {
        unset($cart[(int)$_POST['remove']]);
    } else {
        $item = null;
        if (isset($_POST['plus'])) {
            $item = $cart[(int)$_POST['plus']] ?? null;
        } elseif (isset($_POST['product_id'])) {
            $item = [
                'id' => (int)$_POST['product_id'],
                'size' => simora_post_text('size', 25),
                'colour' => simora_post_text('colour', 25),
                'note' => simora_post_text('note', 100)
            ];
        }
        if ($item) {
            $product = simora_find_product($pdo, $item['id']);
            $quantity = simora_cart_quantity($cart, $item['id']) + 1;
            if (count($cart) < 50 && simora_product_can_buy($product, $quantity)) {
                $cart[] = $item;
            } else {
                $_SESSION['simora_message'] = 'This item is sold out, requires a quote, or exceeds available stock.';
            }
        }
    }
    $_SESSION['cart'] = array_values($cart);
    header('Location: cart.php');
    exit;
}

$rows = simora_cart_rows($pdo, $cart);
$total = 0;
$canCheckout = count($rows) > 0;
foreach ($rows as $row) {
    $product = $row['product'];
    if (!simora_product_can_buy($product, simora_cart_quantity($cart, $row['item']['id']))) {
        $canCheckout = false;
    }
    if ($product) {
        $total += (float)$product['price'];
    }
}
$pageTitle = 'Your bag | Simora';
require __DIR__ . '/includes/header.php';
?>
<section class="panel shopping-panel">
  <h1>Your shopping bag</h1>
  <?php if (!$rows): ?>
    <p>Your bag is empty.</p>
    <a class="button" href="index.php#collection">Explore the collection</a>
  <?php else: ?>
    <?php foreach ($rows as $row): ?>
      <div class="cart-line">
        <div>
          <?php if ($row['product']): ?>
            <strong><?= e($row['product']['name']) ?></strong>
            <p><?= (float)$row['product']['price'] > 0 ? e(money((float)$row['product']['price'])) : 'Custom quote' ?></p>
            <p class="muted"><?= e(simora_custom_text($row['item'])) ?></p>
          <?php else: ?>
            <strong>Product no longer available</strong>
          <?php endif; ?>
          <?php if (!simora_product_can_buy($row['product'], simora_cart_quantity($cart, $row['item']['id']))): ?>
            <small class="muted">Remove this item before checking out.</small>
          <?php endif; ?>
        </div>
        <form method="post">
          <?= token() ?>
          <button type="submit" name="remove" value="<?= (int)$row['index'] ?>" aria-label="Remove item">−</button>
          <button type="submit" name="plus" value="<?= (int)$row['index'] ?>" aria-label="Add another" <?= simora_product_can_buy($row['product'], simora_cart_quantity($cart, $row['item']['id']) + 1) ? '' : 'disabled' ?>>+</button>
        </form>
      </div>
    <?php endforeach; ?>
    <h2 class="bag-total">Total: <?= e(money($total)) ?></h2>
    <?php if (!$canCheckout): ?><p class="error">Please remove unavailable items before checkout.</p><?php endif; ?>
    <div class="action-row">
      <?php if ($canCheckout): ?><a class="button" href="checkout.php">Proceed to checkout</a><?php endif; ?>
      <a href="index.php#collection">Continue shopping</a>
      <form method="post">
        <?= token() ?>
        <button type="submit" name="clear" value="1">Clear bag</button>
      </form>
    </div>
  <?php endif; ?>
</section>
<?php require __DIR__ . '/includes/footer.php'; ?>
