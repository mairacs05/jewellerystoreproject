<?php
require __DIR__ . '/../includes/bootstrap.php';
require __DIR__ . '/../includes/Product.php';

if (empty($_SESSION['user_id']) || ($_SESSION['role'] ?? '') !== 'admin') {
    header('Location: ../login.php');
    exit;
}

$productModel = new Product($pdo);
$message = '';
$edit = isset($_GET['edit']) ? $productModel->find((int)$_GET['edit']) : null;

// Add or edit a product
if ($_SERVER['REQUEST_METHOD'] === 'POST' && isset($_POST['save_product'])) {
    csrf_check();
    $id = (int)($_POST['product_id'] ?? 0);
    $oldProduct = $id > 0 ? $productModel->find($id) : null;
    $edit = $oldProduct;
    $imagePath = $oldProduct['image'] ?? '';
    if (!empty($_FILES['image']['name'])) $imagePath = '';
    $name = trim($_POST['name'] ?? '');
    $price = (float)($_POST['price'] ?? 0);
    $stock = (int)($_POST['stock'] ?? 0);
    $priceType = $_POST['price_type'] ?? 'fixed';
    $priceMax = ($_POST['price_max'] ?? '') === '' ? null : (float)$_POST['price_max'];
    if (($id > 0 && !$oldProduct) || !$name || strlen($name) > 150 || $stock < 0 || $price < 0 || !in_array($priceType, ['fixed', 'range', 'custom'], true) || ($priceType !== 'custom' && $price == 0) || ($priceType === 'range' && (!$priceMax || $priceMax <= $price))) {
        $message = 'Enter a valid product, price and stock.';
    } else {

        // Ch 7: File upload with MIME + size check + unique filename
        if (!empty($_FILES['image']['name']) && $_FILES['image']['error'] === UPLOAD_ERR_OK) {
            $allowed = ['image/jpeg' => 'jpg', 'image/png' => 'png', 'image/webp' => 'webp'];
            $mime = (new finfo(FILEINFO_MIME_TYPE))->file($_FILES['image']['tmp_name']);

            if (isset($allowed[$mime]) && $_FILES['image']['size'] <= 3 * 1024 * 1024) {
                $dir = __DIR__ . '/../uploads/products';
                if (!is_dir($dir)) mkdir($dir, 0755, true);
                $filename = bin2hex(random_bytes(16)) . '.' . $allowed[$mime];
                if (move_uploaded_file($_FILES['image']['tmp_name'], $dir . '/' . $filename)) {
                    $imagePath = 'uploads/products/' . $filename;
                }
            }
        }

        if ($imagePath === '') {
            $message = 'Please upload a valid JPEG, PNG or WebP image (maximum 3 MB).';
        } else {
            $productModel->save([
                'name'         => trim($_POST['name'] ?? ''),
                'category'     => trim($_POST['category'] ?? 'Bracelets'),
                'price'        => $price,
                'price_type'   => $priceType,
                'price_max'    => $priceType === 'range' ? $priceMax : null,
                'stock'        => (int)($_POST['stock'] ?? 0),
                'availability' => ($_POST['availability'] ?? 'ready') === 'made_to_order' ? 'made_to_order' : 'ready',
                'description'  => trim($_POST['description'] ?? ''),
                'image'        => $imagePath,
                'tags'         => trim($_POST['tags'] ?? ''),
            ], $id);

            $message = $id > 0 ? 'Product updated successfully.' : 'Product added successfully.';
            $edit = null;
        }
    }
}

// Delete Product
if ($_SERVER['REQUEST_METHOD'] === 'POST' && isset($_POST['delete_product'])) {
    csrf_check();
    $productModel->delete((int)$_POST['delete_product']);
    $message = 'Product deleted.';
}

// Update Order Status
if ($_SERVER['REQUEST_METHOD'] === 'POST' && isset($_POST['update_order'])) {
    csrf_check();
    $status = $_POST['status'] ?? 'Pending';
    $allowedStatus = ['Pending', 'Verified', 'Shipped', 'Delivered', 'Cancelled'];
    if (in_array($status, $allowedStatus, true)) {
        $pdo->prepare('UPDATE orders SET status = ? WHERE id = ?')
            ->execute([$status, (int)$_POST['order_id']]);
        $message = 'Order status updated.';
    }
}

// Ch 7: CSV export
if (isset($_GET['export_csv'])) {
    header('Content-Type: text/csv');
    header('Content-Disposition: attachment; filename="simora-orders.csv"');
    $out = fopen('php://output', 'w');
    fputcsv($out, ['Order ID', 'Customer', 'City', 'Total', 'Status', 'Date']);
    foreach ($pdo->query('SELECT * FROM orders ORDER BY id DESC') as $o) {
        $name = preg_match('/^[=+@\t\r-]/', $o['customer_name']) ? "'" . $o['customer_name'] : $o['customer_name'];
        $city = preg_match('/^[=+@\t\r-]/', $o['city']) ? "'" . $o['city'] : $o['city'];
        fputcsv($out, [$o['id'], $name, $city, $o['total'], $o['status'], $o['created_at']]);
    }
    fclose($out);
    exit;
}

// Ch 7: Download the newsletter subscriber list (admin only).
if (isset($_GET['export_subscribers'])) {
    header('Content-Type: text/csv; charset=UTF-8');
    header('Content-Disposition: attachment; filename="simora-subscribers.csv"');
    $file = fopen('php://output', 'w');
    fputcsv($file, ['Email', 'Favourite category', 'Subscribed on']);
    $rows = $pdo->query('SELECT s.email, s.created_at, u.favourite_category FROM subscribers s LEFT JOIN users u ON s.email = u.email ORDER BY s.id DESC');
    foreach ($rows as $subscriber) {
        $email = $subscriber['email'];
        // Keep spreadsheet programs from interpreting an email as a formula.
        if (preg_match('/^[=+@\t\r-]/', $email)) {
            $email = "'" . $email;
        }
        $favourite = $subscriber['favourite_category'] ?: 'Not selected';
        if (preg_match('/^[=+@\t\r-]/', $favourite)) {
            $favourite = "'" . $favourite;
        }
        fputcsv($file, [$email, $favourite, $subscriber['created_at']]);
    }
    fclose($file);
    exit;
}

$subscribers = $pdo->query('SELECT s.email, s.created_at, u.favourite_category FROM subscribers s LEFT JOIN users u ON s.email = u.email ORDER BY s.id DESC')->fetchAll();
// Add registered customers who have not joined the newsletter.
$otherCustomers = $pdo->query("SELECT u.email, u.favourite_category FROM users u LEFT JOIN subscribers s ON u.email = s.email WHERE u.role = 'customer' AND s.id IS NULL ORDER BY u.email")->fetchAll();
$contacts = $subscribers;
foreach ($otherCustomers as $customer) {
    $contacts[] = [
        'email' => $customer['email'],
        'favourite_category' => $customer['favourite_category'],
        'created_at' => null
    ];
}
$products = $productModel->all();
$orders   = $pdo->query('SELECT * FROM orders ORDER BY id DESC')->fetchAll();
$pageTitle = 'Admin dashboard | Simora';
$adminPage = true;
require __DIR__ . '/../includes/header.php';
?>
  <section class="admin-overview">
    <h1>Admin dashboard</h1>
    <div class="admin-summary">
      <a href="#products"><span>Products</span><strong><?= count($products) ?></strong></a>
      <a href="#orders"><span>Orders</span><strong><?= count($orders) ?></strong></a>
      <a href="#customers"><span>Contacts</span><strong><?= count($contacts) ?></strong></a>
    </div>
  </section>

  <?php if ($message): ?><p style="background:#e4abb1;padding:10px;border-radius:8px"><?= e($message) ?></p><?php endif; ?>

  <section class="panel">
    <h2><?= $edit ? 'Edit Product' : 'Add Product' ?></h2>
    <form method="post" action="dashboard.php" enctype="multipart/form-data">
      <?= token() ?>
      <input type="hidden" name="save_product" value="1">
      <input type="hidden" name="product_id" value="<?= (int)($edit['id'] ?? 0) ?>">
      <label>Name <input name="name" value="<?= e($edit['name'] ?? '') ?>" required maxlength="150"></label>
      <label>Category
        <select name="category">
          <?php foreach ($pdo->query('SELECT name FROM categories ORDER BY name') as $category): ?>
            <option <?= ($edit['category'] ?? '') === $category['name'] ? 'selected' : '' ?>><?= e($category['name']) ?></option>
          <?php endforeach; ?>
        </select>
      </label>
      <label>Price (PKR) <input type="number" name="price" value="<?= e((string)($edit['price'] ?? '')) ?>" min="0" step="0.01" required></label>
      <label>Price type <select name="price_type"><option value="fixed" <?= ($edit['price_type'] ?? 'fixed') === 'fixed' ? 'selected' : '' ?>>Fixed</option><option value="range" <?= ($edit['price_type'] ?? 'fixed') === 'range' ? 'selected' : '' ?>>Range (request a quote)</option><option value="custom" <?= ($edit['price_type'] ?? 'fixed') === 'custom' ? 'selected' : '' ?>>Custom quote</option></select></label>
      <label>Maximum price (range only) <input name="price_max" value="<?= e((string)($edit['price_max'] ?? '')) ?>" type="number" min="0" step="0.01"></label>
      <label>Stock <input type="number" name="stock" value="<?= (int)($edit['stock'] ?? 5) ?>" min="0" required></label>
      <label>Availability
        <select name="availability">
          <option value="ready">Ready stock</option>
          <option value="made_to_order" <?= ($edit['availability'] ?? 'ready') === 'made_to_order' ? 'selected' : '' ?>>Made to order</option>
        </select>
      </label>
      <label>Description <textarea name="description"><?= e($edit['description'] ?? '') ?></textarea></label>
      <label>Tags (comma separated) <input name="tags" value="<?= e($edit['tags'] ?? '') ?>" placeholder="pearl,soft,gift"></label>
      <label>Image <input type="file" name="image" accept="image/jpeg,image/png,image/webp" <?= $edit ? '' : 'required' ?>></label>
      <button type="submit">Save Product</button>
      <?php if ($edit): ?><a href="dashboard.php">Cancel edit</a><?php endif; ?>
    </form>
  </section>

  <section class="panel" id="products">
    <h2>Products (<?= count($products) ?>)</h2>
    <table>
      <tr><th>ID</th><th>Name</th><th>Category</th><th>Price</th><th>Stock</th><th>Action</th></tr>
      <?php foreach ($products as $p): ?>
        <tr>
          <td><?= (int)$p['id'] ?></td>
          <td><?= e($p['name']) ?></td>
          <td><?= e($p['category']) ?></td>
          <td><?= e(price_label($p)) ?></td>
          <td><?= (int)$p['stock'] ?></td>
          <td>
            <a href="dashboard.php?edit=<?= (int)$p['id'] ?>">Edit</a>
            <form method="post" style="margin:0" onsubmit="return confirm('Delete this product?')">
              <?= token() ?>
              <button type="submit" name="delete_product" value="<?= (int)$p['id'] ?>">Delete</button>
            </form>
          </td>
        </tr>
      <?php endforeach; ?>
    </table>
  </section>

  <section class="panel" id="orders">
    <div class="admin-section-head">
      <h2>Orders (<?= count($orders) ?>)</h2>
      <a class="button" href="dashboard.php?export_csv=1">Download orders CSV</a>
    </div>
    <?php if (empty($orders)): ?><p>No orders yet.</p><?php endif; ?>
    <?php foreach ($orders as $o): ?>
      <div class="admin-order-row">
        <strong>Order #<?= (int)$o['id'] ?></strong> — <?= e($o['customer_name']) ?> (<?= e($o['city']) ?>) · <?= money((float)$o['total']) ?>
        <form method="post" class="admin-order-form">
          <?= token() ?>
          <input type="hidden" name="order_id" value="<?= (int)$o['id'] ?>">
          <input type="hidden" name="update_order" value="1">
          <select name="status" style="width:auto">
            <?php foreach (['Pending', 'Verified', 'Shipped', 'Delivered', 'Cancelled'] as $st): ?>
              <option <?= $o['status'] === $st ? 'selected' : '' ?>><?= $st ?></option>
            <?php endforeach; ?>
          </select>
          <button type="submit">Update</button>
        </form>
      </div>
    <?php endforeach; ?>
  </section>
  <section class="panel" id="customers">
    <div class="admin-section-head">
      <div>
        <h2>Customer directory</h2>
        <p class="muted"><?= count($contacts) ?> contacts · <?= count($subscribers) ?> newsletter subscribers</p>
      </div>
      <?php if ($subscribers): ?>
        <a class="button" href="dashboard.php?export_subscribers=1">Download subscribers CSV</a>
      <?php endif; ?>
    </div>
    <?php if (empty($contacts)): ?>
      <p>No customers or subscribers yet.</p>
    <?php else: ?>
      <table class="customer-table">
        <thead>
          <tr><th>Email</th><th>Favourite category</th><th>Newsletter</th><th>Subscribed on</th></tr>
        </thead>
        <tbody>
          <?php foreach ($contacts as $contact): ?>
            <tr>
              <td><?= e($contact['email']) ?></td>
              <td><?= e($contact['favourite_category'] ?: 'Not selected') ?></td>
              <td><span class="<?= $contact['created_at'] ? 'admin-status active' : 'admin-status' ?>"><?= $contact['created_at'] ? 'Subscribed' : 'Not subscribed' ?></span></td>
              <td><?= $contact['created_at'] ? e(date('d M Y', strtotime($contact['created_at']))) : '—' ?></td>
            </tr>
          <?php endforeach; ?>
        </tbody>
      </table>
    <?php endif; ?>
  </section>
<?php require __DIR__ . '/../includes/footer.php'; ?>
