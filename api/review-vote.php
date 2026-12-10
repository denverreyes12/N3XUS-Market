<?php
/**
 * POST api/review-vote.php
 * Saves or updates the logged-in user's vote on a visible review.
 */
require dirname(__DIR__) . '/includes/bootstrap.php';
api_methods('POST');

$reviewId = input_int('review_id');

$errors = validate($_POST, [
    'review_id' => 'required|integer',
    'vote'      => 'required|in:helpful,not_helpful',
], [
    'review_id' => 'Review',
    'vote'      => 'Vote',
]);

if ($errors) {
    api_reply(false, reset($errors), ['errors' => $errors], 422, 'products.php');
}

$review = q(
    "SELECT r.id, r.user_id, p.slug
     FROM reviews r
     JOIN products p ON p.id = r.product_id
     WHERE r.id = ? AND r.status = 'visible'",
    [$reviewId]
)->fetch();

$back = $review
    ? 'product.php?slug=' . urlencode($review['slug']) . '#reviews'
    : 'products.php';

if (!is_logged_in() && !is_ajax()) {
    flash('info', 'Log in to vote on a review.');
    redirect('login.php?redirect=' . urlencode($back));
}

$user = require_login();
csrf_verify($back);

if (!$review) {
    api_reply(false, 'This review is no longer available.', null, 404, $back);
}
if ((int)$review['user_id'] === (int)$user['id']) {
    api_reply(false, 'You can\'t vote on your own review.', null, 403, $back);
}

q(
    "INSERT INTO review_votes (review_id, user_id, vote)
     VALUES (?, ?, ?)
     ON DUPLICATE KEY UPDATE
        vote = VALUES(vote),
        updated_at = CURRENT_TIMESTAMP",
    [$reviewId, $user['id'], input('vote')]
);

api_reply(true, 'Your vote was saved.', ['review_id' => $reviewId], 200, $back);
