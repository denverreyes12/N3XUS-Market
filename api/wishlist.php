<?php
/**
 * Wishlist API (logged-in users).
 *   GET  api/wishlist.php                → ids of saved products
 *   POST api/wishlist.php product_id=N   → toggle (add if missing, remove if saved)
 */
require dirname(__DIR__) . '/includes/bootstrap.php';
api_methods('GET', 'POST');

$back = safe_internal_path(input('redirect'), 'products.php');

// Plain form post by a guest → send them to log in instead of showing JSON.
if (!is_logged_in() && !is_ajax() && $_SERVER['REQUEST_METHOD'] === 'POST') {
    flash('info', 'Log in to save products to your wishlist.');
    redirect('login.php?redirect=' . urlencode($back));
}
$user = require_login();
$uid = (int)$user['id'];

if ($_SERVER['REQUEST_METHOD'] === 'GET') {
    json_response(true, 'OK', ['product_ids' => user_wishlist_ids($uid)]);
}

csrf_verify($back);
$productId = input_int('product_id');
$product = $productId > 0 ? find_product_by_id($productId) : null;
if (!$product) {
    api_reply(false, 'That product is no longer available.', null, 404, $back);
}

$removed = q('DELETE FROM wishlists WHERE user_id = ? AND product_id = ?', [$uid, $productId])->rowCount() > 0;
if (!$removed) {
    q('INSERT IGNORE INTO wishlists (user_id, product_id) VALUES (?, ?)', [$uid, $productId]);
}
api_reply(true,
    $removed ? $product['name'] . ' removed from your wishlist.' : $product['name'] . ' saved to your wishlist.',
    ['in_wishlist' => !$removed, 'product_id' => $productId, 'count' => count(user_wishlist_ids($uid))],
    200, $back);
