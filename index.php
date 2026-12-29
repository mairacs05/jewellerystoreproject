<?php
require __DIR__ . '/includes/bootstrap.php';
require __DIR__ . '/includes/Product.php';

// OOP: fetch the existing catalogue, without changing any product data.
$productModel = new Product($pdo);
$products = $productModel->all();
$categories = array_unique(array_column($products, 'category'));
sort($categories);
$chosenCategory = $_GET['category'] ?? '';
if (!in_array($chosenCategory, $categories, true)) {
    $chosenCategory = '';
}

// Use only media files that already exist in the project.
function first_media_file(array $paths)
{
    foreach ($paths as $path) {
        if (is_file(__DIR__ . '/' . $path)) {
            return $path;
        }
    }
    return '';
}
$audio = first_media_file(['assets/media/intro-audio.mp3', 'assets/media/intro-audio.wav', 'assets/media/intro-audio.m4a', 'assets/media/intro-audio.ogg']);
$video = first_media_file(['assets/media/gift-box.mp4', 'assets/media/jewelry-making.mp4', 'assets/media/product-video.mp4', 'assets/media/gift-box.webm', 'assets/media/jewelry-making.webm', 'assets/media/product-video.webm']);
$poster = first_media_file(['assets/media/video-poster.jpeg', 'assets/media/video-poster.jpg', 'assets/media/video-poster.png']);
$pageTitle = 'Simora by Maira | Handmade Accessories';
require __DIR__ . '/includes/header.php';
?>
<section class="hero">
  <div class="hero-copy">
    <span class="eyebrow">HANDMADE IN PAKISTAN · MADE PERSONAL</span>
    <h1>Little charms, personal touches.</h1>
    <p>Handmade jewelry and charms for you and the people you love.</p>
    <a class="button" href="#collection">Shop the collection</a>
  </div>
  <div class="hero-photo" role="img" aria-label="Original Simora bracelet collection"></div>
</section>

<section id="media" aria-label="Discover Simora">
  <div class="media-grid">
    <div class="media-audio">
      <h3>A note from Maira</h3>
      <?php if ($audio): ?>
        <audio controls preload="metadata">
          <source src="<?= e($audio) ?>">
          Your browser cannot play this audio.
        </audio>
      <?php endif; ?>
    </div>
    <div class="media-video">
      <div>
        <h3>Custom gift boxes</h3>
        <p>Personalized pieces, beautifully packed.</p>
      </div>
      <?php if ($video): ?>
        <video controls preload="metadata" <?php if ($poster): ?>poster="<?= e($poster) ?>"<?php endif; ?>>
          <source src="<?= e($video) ?>">
          Your browser cannot play this video.
        </video>
      <?php endif; ?>
    </div>
  </div>
</section>

<section id="collection">
  <h2>Find your little favourite.</h2>
  <div class="search-box">
    <label for="product-search">Search products</label>
    <input type="search" id="product-search" maxlength="100" placeholder="Search pearls, stars, earrings...">
    <div id="search-results" aria-live="polite"></div>
  </div>
  <nav class="categories" id="category-nav" aria-label="Product categories" data-initial-category="<?= e($chosenCategory) ?>">
    <button type="button" data-category="" aria-pressed="true">All products</button>
    <?php foreach ($categories as $category): ?>
      <button type="button" data-category="<?= e($category) ?>" aria-pressed="false"><?= e($category) ?></button>
    <?php endforeach; ?>
  </nav>
  <div class="grid" id="product-grid">
    <p id="no-products" <?= $products ? 'hidden' : '' ?>>No products available in this category yet.</p>
    <?php foreach ($products as $product): ?>
      <?php
      $quoteOnly = requires_quote($product);
      $soldOut = $product['availability'] === 'ready' && (int)$product['stock'] <= 0;
      ?>
      <article class="product" id="product-<?= (int)$product['id'] ?>" data-category="<?= e($product['category']) ?>">
        <?php if ($product['image'] && is_file(__DIR__ . '/' . $product['image'])): ?>
          <img class="photo" src="<?= e($product['image']) ?>" alt="<?= e($product['name']) ?>" loading="lazy">
        <?php else: ?>
          <div class="photo image-placeholder"><?= e($product['name']) ?></div>
        <?php endif; ?>
        <div class="product-info">
          <h3><?= e($product['name']) ?></h3>
          <p class="muted"><?= e($product['category']) ?> · <strong><?= e(price_label($product)) ?></strong></p>
          <p class="availability"><?= $quoteOnly ? 'Price confirmed on request' : ($soldOut ? 'Sold out' : ($product['availability'] === 'made_to_order' ? 'Made to order' : 'In stock')) ?></p>
          <p class="muted"><?= e($product['description']) ?></p>
          <?php if ($quoteOnly): ?>
            <a class="button quote-button" href="https://www.instagram.com/simora.co/" target="_blank" rel="noopener">Request a quote</a>
          <?php else: ?>
            <form method="post" action="cart.php">
              <?= token() ?>
              <input type="hidden" name="product_id" value="<?= (int)$product['id'] ?>">
              <details>
                <summary>Customize this item</summary>
                <?php if ($product['category'] === 'Bracelets'): ?>
                  <label>Size <input name="size" maxlength="25" placeholder="e.g. 6 inches"></label>
                <?php endif; ?>
                <label>Colour <input name="colour" maxlength="25" placeholder="Optional"></label>
                <label>Custom note <textarea name="note" maxlength="100" rows="2"></textarea></label>
              </details>
              <button type="submit" <?= $soldOut ? 'disabled' : '' ?>><?= $soldOut ? 'Sold out' : 'Add to cart' ?></button>
            </form>
          <?php endif; ?>
        </div>
      </article>
    <?php endforeach; ?>
  </div>
</section>

<section class="panel" id="newsletter">
  <h2>Little letters from Simora</h2>
  <p>New collections, little surprises and offers.</p>
  <form method="post" action="subscribe.php">
    <?= token() ?>
    <label>Email address <input type="email" name="email" placeholder="you@example.com" required maxlength="191"></label>
    <button type="submit">Subscribe</button>
  </form>
</section>

<button class="chat-launcher" id="chat-launcher" type="button" aria-expanded="false" aria-controls="simora-chat">
  <img class="cat" src="assets/images/simora-cat.png" alt="">
  Ask Simora
</button>
<aside class="chat" id="simora-chat" hidden aria-label="Simora Stylist">
  <div class="chat-title">
    <h2>Simora Stylist</h2>
    <button type="button" id="chat-close">Close</button>
  </div>
  <p>Find pieces that suit your occasion and budget.</p>
  <form id="simora-form">
    <label>Occasion
      <select name="occasion">
        <option value="everyday">Everyday wear</option>
        <option value="gift">A gift</option>
        <option value="party">A party</option>
      </select>
    </label>
    <label>Mood
      <select name="mood">
        <option value="soft">Soft and simple</option>
        <option value="playful">Playful</option>
        <option value="bold">Bold</option>
      </select>
    </label>
    <label>Budget
      <select name="budget">
        <option value="200">Up to Rs. 200</option>
        <option value="350">Up to Rs. 350</option>
        <option value="500" selected>Up to Rs. 500</option>
        <option value="1000">Up to Rs. 1,000</option>
      </select>
    </label>
    <button type="submit">Show my picks</button>
  </form>
  <div class="reply" id="simora-reply" aria-live="polite"></div>
</aside>
<script src="assets/js/catalogue.js?v=8" defer></script>
<script src="assets/js/search.js?v=8" defer></script>
<script src="assets/js/stylist.js?v=8" defer></script>
<?php require __DIR__ . '/includes/footer.php'; ?>
