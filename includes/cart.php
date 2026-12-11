<?php
/**
 * cart.php — shopping cart for guests AND logged-in users.
 *
 *  Guest      → product ids stored in $_SESSION['cart'] (lost when the browser closes)
 *  Logged in  → rows in the cart_items table (kept between visits and devices)
 *  On login   → the guest cart is merged into the database cart.
 *
 * The cart stores ONLY product ids. Prices are always looked up from the products
 * table, so editing a price in the browser's DevTools changes nothing.
 * Digital goods: each product can be in the cart once (quantity is always 1).
 */

function cart_product_ids(): array
{
    $user = current_user();
    if ($user) {
        return array_map('intval', q('SELECT product_id FROM cart_items WHERE user_id = ? ORDER BY added_at', [$user['id']])->fetchAll(PDO::FETCH_COLUMN));
    }
    return array_map('intval', array_keys($_SESSION['cart'] ?? []));
}

function cart_count(): int
{
    return count(cart_product_ids());
}

/** Adds a product. Returns [bool ok, string message]. */
function cart_add(int $productId): array
{
    $product = find_product_by_id($productId);
    if (!$product) {
        return [false, 'That product is no longer available.'];
    }
    $user = current_user();
    if ($user && $user['role'] === 'admin') {
        return [false, 'Admin accounts can\'t place orders. Log in with a customer account to buy.'];
    }
    if ($user) {
        if (user_owns_product((int)$user['id'], $productId)) {
            return [false, 'You already own ' . $product['name'] . '. Find it in My Orders.'];
        }
        $added = q('INSERT IGNORE INTO cart_items (user_id, product_id) VALUES (?, ?)', [$user['id'], $productId])->rowCount() > 0;
    } else {
        $added = !isset($_SESSION['cart'][$productId]);
        $_SESSION['cart'][$productId] = true;
    }
    return [true, $added ? $product['name'] . ' added to your cart.' : $product['name'] . ' is already in your cart.'];
}

function cart_remove(int $productId): void
{
    $user = current_user();
    if ($user) {
        q('DELETE FROM cart_items WHERE user_id = ? AND product_id = ?', [$user['id'], $productId]);
    } else {
        unset($_SESSION['cart'][$productId]);
    }
}

function cart_clear(): void
{
    $user = current_user();
    if ($user) {
        q('DELETE FROM cart_items WHERE user_id = ?', [$user['id']]);
    }
    unset($_SESSION['cart']);
}

/**
 * Cart contents with CURRENT prices from the database.
 * Products that were archived/drafted (or that a logged-in user already owns) are dropped.
 */
function cart_items(): array
{
    $ids = cart_product_ids();
    if (!$ids) {
        return [];
    }
    $placeholders = implode(',', array_fill(0, count($ids), '?'));
    $rows = q(product_select_sql() . " WHERE p.id IN ($placeholders) AND p.status = 'active'", $ids)->fetchAll();

    $user = current_user();
    $owned = $user ? array_keys(array_filter(user_product_states((int)$user['id']), fn($s) => $s === 'owned')) : [];
    $items = [];
    foreach ($rows as $row) {
        if (in_array((int)$row['id'], $owned, true)) {
            cart_remove((int)$row['id']);
            continue;
        }
        $items[(int)$row['id']] = $row;
    }
    // remove ids that no longer resolve to an active product
    foreach (array_diff($ids, array_keys($items)) as $gone) {
        cart_remove((int)$gone);
    }
    // keep the order the user added them in
    $ordered = [];
    foreach ($ids as $id) {
        if (isset($items[$id])) {
            $ordered[] = $items[$id];
        }
    }
    return $ordered;
}

/** Items + totals computed on the server. */
function cart_summary(): array
{
    $items = cart_items();
    $subtotal = array_sum(array_map(fn($p) => (float)$p['price'], $items));
    $discount = 0.0; // no coupons in this version (see docs/DECISIONS.md)
    return [
        'items'    => $items,
        'count'    => count($items),
        'subtotal' => $subtotal,
        'discount' => $discount,
        'total'    => max(0, $subtotal - $discount),
    ];
}

/** JSON-friendly cart (used by api/cart.php and the cart drawer). */
function cart_public_data(): array
{
    $s = cart_summary();
    return [
        'count'          => $s['count'],
        'subtotal'       => $s['subtotal'],
        'subtotal_label' => money($s['subtotal']),
        'total'          => $s['total'],
        'total_label'    => money($s['total']),
        'items'          => array_map(fn($p) => [
            'id'          => (int)$p['id'],
            'name'        => $p['name'],
            'category'    => $p['category_name'],
            'price_label' => money($p['price']),
            'image'       => product_image_url($p),
            'url'         => url('product.php?slug=' . urlencode($p['slug'])),
        ], $s['items']),
    ];
}

/** Called by login_user(): move guest cart items into the user's saved cart. */
function cart_merge_session_into_db(int $userId): void
{
    $ids = array_map('intval', array_keys($_SESSION['cart'] ?? []));
    $role = (string)q('SELECT role FROM users WHERE id = ?', [$userId])->fetchColumn();
    if ($role === 'admin') {
        $ids = []; // admins never get a cart
    }
    foreach ($ids as $pid) {
        if (find_product_by_id($pid) && !user_owns_product($userId, $pid)) {
            q('INSERT IGNORE INTO cart_items (user_id, product_id) VALUES (?, ?)', [$userId, $pid]);
        }
    }
    unset($_SESSION['cart']);
}
