<?php
/**
 * POST api/review.php  product_id, rating (1-5), comment (optional), redirect (optional)
 * Creates or updates the logged-in customer's review. Only buyers who have downloaded
 * the pack (or whose order is completed) may review — checked here, not just hidden in the UI.
 * After saving, a paid order whose items are all downloaded and rated becomes "completed".
 */
require dirname(__DIR__) . '/includes/bootstrap.php';
api_methods('POST');

$productId = input_int('product_id');
$slug = (string)q('SELECT slug FROM products WHERE id = ?', [$productId])->fetchColumn();
$back = safe_internal_path(input('redirect'), $slug ? 'product.php?slug=' . urlencode($slug) . '#reviews' : 'products.php');

if (!is_logged_in() && !is_ajax()) {
    flash('info', 'Log in to write a review.');
    redirect('login.php?redirect=' . urlencode($back));
}
$user = require_login();
csrf_verify($back);

if ($user['role'] === 'admin') {
    api_reply(false, 'Admin accounts can\'t review products.', null, 403, $back);
}
$product = $productId > 0 ? find_product_by_id($productId) : null;
if (!$product) {
    api_reply(false, 'That product is no longer available.', null, 404, 'products.php');
}
if (!user_owns_product((int)$user['id'], $productId)) {
    api_reply(false, 'Only customers who bought this pack can review it.', null, 403, $back);
}
if (!user_can_review((int)$user['id'], $productId)) {
    api_reply(false, 'Download the pack from My Orders first, then you can rate it.', null, 403, $back);
}

$comment = trim(input('comment'));
$errors = validate($_POST, [
    'rating'  => 'required|integer|between:1,5',
    'comment' => 'max:1000',
], ['rating' => 'Rating', 'comment' => 'Review']);
if (!$errors && $comment !== '' && mb_strlen($comment) < 10) {
    $errors['comment'] = 'Write at least 10 characters, or leave the review empty and just rate.';
}
if ($errors) {
    if (!is_ajax()) {
        flash('error', reset($errors));
        redirect($back);
    }
    json_response(false, reset($errors), ['errors' => $errors], 422);
}

$existing = q('SELECT id FROM reviews WHERE product_id = ? AND user_id = ?', [$productId, $user['id']])->fetchColumn();
if ($existing) {
    // Editing keeps an admin's "hidden" decision.
    q('UPDATE reviews SET rating = ?, comment = ? WHERE id = ?', [input_int('rating'), $comment, $existing]);
    $message = 'Your rating was updated.';
} else {
    q('INSERT INTO reviews (product_id, user_id, rating, comment) VALUES (?, ?, ?, ?)', [$productId, $user['id'], input_int('rating'), $comment]);
    $message = 'Thanks for rating ' . $product['name'] . '!';
}
$completed = complete_finished_orders((int)$user['id']);
if ($completed) {
    $message .= ' Order ' . implode(', ', $completed) . ' is now completed.';
}
api_reply(true, $message, ['product_id' => $productId, 'completed' => $completed], 200, $back);
