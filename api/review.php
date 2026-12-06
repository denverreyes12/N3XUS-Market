<?php
/**
 * POST api/review.php  product_id, rating (1-5), comment
 * Creates or updates the logged-in user's review. Only buyers with a PAID or
 * COMPLETED order for the product may review (checked here, not just hidden in the UI).
 */
require dirname(__DIR__) . '/includes/bootstrap.php';
api_methods('POST');

$productId = input_int('product_id');
$slug = (string)q('SELECT slug FROM products WHERE id = ?', [$productId])->fetchColumn();
$back = $slug ? 'product.php?slug=' . urlencode($slug) . '#reviews' : 'products.php';

if (!is_logged_in() && !is_ajax()) {
    flash('info', 'Log in to write a review.');
    redirect('login.php?redirect=' . urlencode($back));
}
$user = require_login();
csrf_verify($back);

$product = $productId > 0 ? find_product_by_id($productId) : null;
if (!$product) {
    api_reply(false, 'That product is no longer available.', null, 404, 'products.php');
}
if (!user_owns_product((int)$user['id'], $productId)) {
    api_reply(false, 'Only customers who bought this pack can review it.', null, 403, $back);
}

$errors = validate($_POST, [
    'rating'  => 'required|integer|between:1,5',
    'comment' => 'required|min:10|max:1000',
], ['comment' => 'Review']);
if ($errors) {
    if (!is_ajax()) {
        flash('error', reset($errors));
        redirect($back);
    }
    json_response(false, 'Please fix the review form.', ['errors' => $errors], 422);
}

$existing = q('SELECT id FROM reviews WHERE product_id = ? AND user_id = ?', [$productId, $user['id']])->fetchColumn();
if ($existing) {
    // Editing keeps an admin's "hidden" decision.
    q('UPDATE reviews SET rating = ?, comment = ? WHERE id = ?', [input_int('rating'), input('comment'), $existing]);
    $message = 'Your review was updated.';
} else {
    q('INSERT INTO reviews (product_id, user_id, rating, comment) VALUES (?, ?, ?, ?)', [$productId, $user['id'], input_int('rating'), input('comment')]);
    $message = 'Thanks! Your review is live.';
}
api_reply(true, $message, ['product_id' => $productId], 200, $back);
