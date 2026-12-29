<?php
// Cart functions shared by the shopping bag and checkout.
function simora_find_product(PDO $pdo, $id, $lock = false)
{
    $sql = 'SELECT * FROM products WHERE id = ?';
    if ($lock) {
        $sql .= ' FOR UPDATE';
    }
    $stmt = $pdo->prepare($sql);
    $stmt->execute([(int)$id]);
    return $stmt->fetch();
}

function simora_cart_quantity(array $cart, $id)
{
    $quantity = 0;
    foreach ($cart as $item) {
        if ((int)$item['id'] === (int)$id) {
            $quantity++;
        }
    }
    return $quantity;
}

function simora_product_can_buy($product, $quantity = 1)
{
    if (!$product || requires_quote($product)) {
        return false;
    }
    if ($product['availability'] === 'made_to_order') {
        return true;
    }
    return $product['availability'] === 'ready' && (int)$product['stock'] >= $quantity;
}

function simora_cart_rows(PDO $pdo, array $cart)
{
    $rows = [];
    foreach ($cart as $index => $item) {
        $product = simora_find_product($pdo, $item['id']);
        $rows[] = ['index' => $index, 'item' => $item, 'product' => $product];
    }
    return $rows;
}

function simora_post_text($name, $limit)
{
    $value = $_POST[$name] ?? '';
    if (!is_string($value)) {
        return '';
    }
    // Limit user input on the server, not only in HTML.
    if (function_exists('mb_substr')) {
        return trim(mb_substr($value, 0, $limit));
    }
    return trim(substr($value, 0, $limit));
}

function simora_custom_text(array $item)
{
    return implode(' · ', array_filter([
        $item['size'] ?? '',
        $item['colour'] ?? '',
        $item['note'] ?? ''
    ]));
}
