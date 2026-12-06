<?php
/**
 * Admin → Reviews: hide / show / delete customer reviews.
 */
require dirname(__DIR__) . '/includes/bootstrap.php';
$admin = require_admin();
require __DIR__ . '/includes/admin.php';

if (is_post()) {
    $back = safe_internal_path(input('redirect'), 'admin/reviews.php');
    csrf_verify($back);
    $review = q('SELECT r.*, p.name AS product FROM reviews r JOIN products p ON p.id = r.product_id WHERE r.id = ?', [input_int('id')])->fetch();
    if (!$review) {
        flash('error', 'Review not found.');
    } elseif (input('action') === 'toggle') {
        $new = $review['status'] === 'visible' ? 'hidden' : 'visible';
        q('UPDATE reviews SET status = ? WHERE id = ?', [$new, $review['id']]);
        log_activity($new === 'hidden' ? 'hide' : 'show', 'review', (int)$review['id'], $review['product']);
        flash('success', 'Review ' . ($new === 'hidden' ? 'hidden from' : 'shown on') . ' the product page.');
    } elseif (input('action') === 'delete') {
        q('DELETE FROM reviews WHERE id = ?', [$review['id']]);
        log_activity('delete', 'review', (int)$review['id'], $review['product'] . ': ' . str_limit($review['comment'], 80));
        flash('success', 'Review deleted.');
    }
    redirect($back);
}

$filters = [
    'status' => in_array(input('status'), ['visible', 'hidden'], true) ? input('status') : '',
    'rating' => in_array(input('rating'), ['1', '2', '3', '4', '5'], true) ? input('rating') : '',
    'q'      => mb_substr(input('q'), 0, 80),
];
$where = ['1 = 1'];
$params = [];
if ($filters['status']) { $where[] = 'r.status = ?'; $params[] = $filters['status']; }
if ($filters['rating']) { $where[] = 'r.rating = ?'; $params[] = (int)$filters['rating']; }
if ($filters['q'] !== '') {
    $where[] = '(r.comment LIKE ? OR p.name LIKE ? OR u.email LIKE ?)';
    $like = like_escape($filters['q']);
    array_push($params, $like, $like, $like);
}
$whereSql = implode(' AND ', $where);
$from = "FROM reviews r JOIN products p ON p.id = r.product_id JOIN users u ON u.id = r.user_id WHERE $whereSql";
$total = (int)q("SELECT COUNT(*) $from", $params)->fetchColumn();
[$page, $perPage, $offset, $pages] = paginate($total, ADMIN_PER_PAGE, input_int('page', 1));
$reviews = q("SELECT r.*, p.name AS product, p.slug, u.first_name, u.last_name, u.email $from ORDER BY r.created_at DESC LIMIT $perPage OFFSET $offset", $params)->fetchAll();
$back = 'admin/reviews.php' . (($qs = http_build_query(array_filter($filters + ['page' => $page > 1 ? $page : '']))) ? '?' . $qs : '');

admin_start('Reviews', 'reviews.php');
?>
<form method="get" class="flex flex-wrap items-end gap-3" data-auto-submit role="search">
    <div class="field min-w-[220px] flex-1"><label class="label" for="q">Search</label><input class="input" type="search" id="q" name="q" value="<?= e($filters['q']) ?>" placeholder="Text, product or email"></div>
    <div class="field"><label class="label" for="status">Visibility</label><select class="select" id="status" name="status"><?= options_html(['' => 'All', 'visible' => 'Visible', 'hidden' => 'Hidden'], $filters['status']) ?></select></div>
    <div class="field"><label class="label" for="rating">Rating</label><select class="select" id="rating" name="rating"><?= options_html(['' => 'Any', '5' => '5 stars', '4' => '4 stars', '3' => '3 stars', '2' => '2 stars', '1' => '1 star'], $filters['rating']) ?></select></div>
    <button class="btn btn-secondary" type="submit"><?= icon('filter', 'w-4 h-4') ?> Filter</button>
</form>

<p class="mt-5 text-sm text-ink-dim"><?= $total ?> review<?= $total === 1 ? '' : 's' ?></p>
<?php if (!$reviews): ?>
    <div class="empty-state mt-3"><?= icon('star', 'w-8 h-8 text-ink-faint') ?><h2>No reviews found</h2></div>
<?php else: ?>
    <ul class="mt-3 space-y-3">
        <?php foreach ($reviews as $r): ?>
            <li class="panel panel-pad <?= $r['status'] === 'hidden' ? 'opacity-70' : '' ?>">
                <div class="flex flex-wrap items-start justify-between gap-3">
                    <div class="min-w-0">
                        <a class="font-medium text-white hover:text-y2k-light" href="<?= e(url('product.php?slug=' . urlencode($r['slug']) . '#reviews')) ?>" target="_blank" rel="noopener"><?= e($r['product']) ?></a>
                        <p class="text-xs text-ink-faint"><?= e($r['first_name'] . ' ' . $r['last_name']) ?> · <?= e($r['email']) ?> · <?= e(format_date($r['created_at'], true)) ?></p>
                    </div>
                    <div class="flex items-center gap-3"><?= star_rating((float)$r['rating']) ?><?= status_badge($r['status']) ?></div>
                </div>
                <p class="mt-3 whitespace-pre-line break-words text-sm text-ink-dim"><?= e($r['comment']) ?></p>
                <div class="mt-4 flex flex-wrap gap-2">
                    <form method="post">
                        <?= csrf_field() ?><input type="hidden" name="action" value="toggle"><input type="hidden" name="id" value="<?= (int)$r['id'] ?>"><input type="hidden" name="redirect" value="<?= e($back) ?>">
                        <button type="submit" class="btn btn-secondary btn-sm"><?= icon($r['status'] === 'visible' ? 'eye-off' : 'eye', 'w-4 h-4') ?> <?= $r['status'] === 'visible' ? 'Hide' : 'Show' ?></button>
                    </form>
                    <form method="post" data-confirm="Delete this review permanently?" data-confirm-label="Delete">
                        <?= csrf_field() ?><input type="hidden" name="action" value="delete"><input type="hidden" name="id" value="<?= (int)$r['id'] ?>"><input type="hidden" name="redirect" value="<?= e($back) ?>">
                        <button type="submit" class="btn btn-ghost btn-sm text-danger"><?= icon('trash', 'w-4 h-4') ?> Delete</button>
                    </form>
                </div>
            </li>
        <?php endforeach; ?>
    </ul>
    <div class="mt-6"><?= pagination_html($page, $pages, 'admin/reviews.php', $filters, 'Review pages') ?></div>
<?php endif; ?>
<?php admin_end(); ?>
