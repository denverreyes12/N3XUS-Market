<?php
/**
 * My orders & downloads.
 *   orders.php          → list of the customer's orders
 *   orders.php?no=…     → one order (ONLY if it belongs to the logged-in user: "AND user_id = ?")
 * Download buttons appear only for paid/completed orders; download.php checks again.
 */
require __DIR__ . '/includes/bootstrap.php';

$user = require_login();
if ($user['role'] === 'admin') {
    redirect('admin/orders.php'); // admins don't buy; customer orders are managed in the admin panel
}
$uid = (int)$user['id'];

// Replace the payment screenshot (wrong image uploaded). Only while the order is pending,
// only for the customer's own order. The old file is deleted after the new one is saved.
if (is_post() && input('action') === 'replace_receipt') {
    $no = strtoupper(input('order_no'));
    csrf_verify('orders.php?no=' . urlencode($no));
    $target = preg_match('/^[A-Z0-9]{1,5}-\d{4}-\d{6}$/', $no)
        ? q("SELECT id, order_no, receipt_path FROM orders WHERE order_no = ? AND user_id = ? AND status = 'pending'", [$no, $uid])->fetch()
        : null;
    if (!$target) {
        flash('error', 'You can only change the screenshot of an order that is still waiting for verification.');
        redirect('orders.php');
    }
    [$uploadError, $mime] = check_image_upload($_FILES['payment_receipt'] ?? []);
    if ($uploadError) {
        flash('error', $uploadError);
        redirect('orders.php?no=' . urlencode($target['order_no']));
    }
    $newPath = store_payment_receipt($_FILES['payment_receipt'], $mime);
    if (!$newPath) {
        flash('error', 'We couldn\'t save your screenshot. Please try again.');
        redirect('orders.php?no=' . urlencode($target['order_no']));
    }
    q('UPDATE orders SET receipt_path = ? WHERE id = ?', [$newPath, $target['id']]);
    delete_payment_receipt($target['receipt_path']);
    flash('success', 'Screenshot updated. Our team will check the new one.');
    redirect('orders.php?no=' . urlencode($target['order_no']));
}
$accountTab = 'orders';
$methods = payment_methods();
$orderNo = strtoupper(input('no'));
$order = null;
$items = [];

if ($orderNo !== '') {
    $order = preg_match('/^[A-Z0-9]{1,5}-\d{4}-\d{6}$/', $orderNo)
        ? q('SELECT * FROM orders WHERE order_no = ? AND user_id = ?', [$orderNo, $uid])->fetch()
        : null;
    if (!$order) {
        // Same answer whether the order doesn't exist or belongs to someone else.
        http_response_code(404);
        flash('error', 'Order not found.');
        redirect('orders.php');
    }
    $items = q('SELECT oi.*, p.slug, p.image, p.file_path, p.file_size, p.status AS product_status, c.slug AS category_slug
                FROM order_items oi JOIN products p ON p.id = oi.product_id JOIN categories c ON c.id = p.category_id
                WHERE oi.order_id = ? ORDER BY oi.id', [$order['id']])->fetchAll();
    // This customer's existing ratings for the products in this order.
    $myReviews = [];
    if ($items) {
        $pids = array_map('intval', array_column($items, 'product_id'));
        $marks = implode(',', array_fill(0, count($pids), '?'));
        foreach (q("SELECT product_id, rating, comment, status FROM reviews WHERE user_id = ? AND product_id IN ($marks)", array_merge([$uid], $pids))->fetchAll() as $rv) {
            $myReviews[(int)$rv['product_id']] = $rv;
        }
    }
} else {
    $statusFilter = in_array(input('status'), ['pending', 'paid', 'completed', 'cancelled', 'refunded'], true) ? input('status') : '';
    $where = 'o.user_id = ?' . ($statusFilter ? ' AND o.status = ?' : '');
    $params = $statusFilter ? [$uid, $statusFilter] : [$uid];
    $total = (int)q("SELECT COUNT(*) FROM orders o WHERE $where", $params)->fetchColumn();
    [$page, $perPage, $offset, $pages] = paginate($total, 10, input_int('page', 1));
    $orders = q("SELECT o.*, COUNT(oi.id) AS item_count,
                        GROUP_CONCAT(oi.product_name ORDER BY oi.id SEPARATOR ', ') AS item_names
                 FROM orders o JOIN order_items oi ON oi.order_id = o.id
                 WHERE $where GROUP BY o.id ORDER BY o.created_at DESC, o.id DESC
                 LIMIT $perPage OFFSET $offset", $params)->fetchAll();
}

$canDownload = $order && in_array($order['status'], ['paid', 'completed'], true);
$pageTitle = $order ? 'Order ' . $order['order_no'] : 'My orders';
$noIndex = true;
require __DIR__ . '/includes/head.php';
require __DIR__ . '/includes/header.php';
?>
<main id="main" class="container-site flex-1 pb-20 pt-28 lg:pt-32">
    <header>
        <p class="text-sm text-ink-dim"><?= $order ? '<a class="hover:text-white" href="' . e(url('orders.php')) . '">← All orders</a>' : 'Hi, ' . e($user['first_name']) ?></p>
        <h1 class="display mt-1 text-4xl text-white"><?= $order ? 'Order details' : 'Orders &amp; downloads' ?></h1>
    </header>

    <div class="mt-8 grid grid-cols-1 gap-6 lg:grid-cols-[240px_minmax(0,1fr)] lg:items-start">
        <?php require __DIR__ . '/includes/partials/account-nav.php'; ?>

        <section aria-label="<?= $order ? 'Order details' : 'Your orders' ?>">
            <?php if ($order): ?>
                <?php if (input('placed') === '1' && $order['status'] === 'pending'): ?>
                    <div class="alert alert-success mb-6" role="status"><?= icon('check-circle', 'w-5 h-5 shrink-0') ?>
                        <span><strong>Thanks, your order is in!</strong> We received your payment details (reference <span class="font-mono"><?= e($order['payment_ref']) ?></span>). Your downloads unlock on this page as soon as our team confirms the payment, usually within a few hours.</span>
                    </div>
                <?php endif; ?>

                <div class="panel panel-pad">
                    <div class="flex flex-wrap items-start justify-between gap-4">
                        <div>
                            <p class="font-mono text-lg text-white"><?= e($order['order_no']) ?></p>
                            <p class="mt-1 text-sm text-ink-faint">Placed <?= e(format_date($order['created_at'], true)) ?></p>
                        </div>
                        <div class="flex items-center gap-3">
                            <?= status_badge($order['status']) ?>
                            <a class="btn btn-ghost btn-sm" href="<?= e(url('invoice.php?no=' . urlencode($order['order_no']))) ?>"><?= icon('printer', 'w-4 h-4') ?> <?= $canDownload ? 'Receipt' : 'Summary' ?></a>
                            <?php if ($order['status'] === 'pending'): ?>
                                <button type="button" class="btn btn-secondary btn-sm" data-order-status="<?= e($order['order_no']) ?>" data-current="pending"><?= icon('refresh', 'w-4 h-4') ?> Check status</button>
                            <?php endif; ?>
                        </div>
                    </div>

                    <?php
                    $steps = ['pending' => 'Order placed', 'paid' => 'Payment verified', 'completed' => 'Completed'];
                    $reached = ['pending' => 1, 'paid' => 2, 'completed' => 3][$order['status']] ?? 0;
                    ?>
                    <?php if ($reached): ?>
                        <ol class="mt-6 grid grid-cols-3 gap-2 text-center text-xs sm:text-sm" aria-label="Order progress">
                            <?php $i = 0; foreach ($steps as $key => $label): $i++; ?>
                                <li class="flex flex-col items-center gap-2 <?= $i <= $reached ? 'text-white' : 'text-ink-faint' ?>">
                                    <span class="h-1.5 w-full rounded-full <?= $i <= $reached ? 'bg-y2k-light' : 'bg-white/10' ?>"></span>
                                    <?= e($label) ?><?= $i <= $reached ? '<span class="sr-only"> (done)</span>' : '' ?>
                                </li>
                            <?php endforeach; ?>
                        </ol>
                    <?php else: ?>
                        <p class="alert alert-<?= $order['status'] === 'refunded' ? 'info' : 'warning' ?> mt-5"><?= icon('info', 'w-5 h-5 shrink-0') ?>
                            <span>This order was <?= e($order['status']) ?>. Downloads are not available. <a class="link" href="<?= e(url('contact.php?order_no=' . urlencode($order['order_no']))) ?>">Contact support</a> if this is a mistake.</span>
                        </p>
                    <?php endif; ?>

                    <dl class="mt-6 grid grid-cols-1 gap-4 border-t border-white/10 pt-5 text-sm sm:grid-cols-3">
                        <div><dt class="text-ink-faint">Payment method</dt><dd class="mt-0.5 text-white"><?= e(payment_label($order['payment_method'])) ?></dd></div>
                        <div><dt class="text-ink-faint">Reference</dt><dd class="mt-0.5 break-all font-mono text-white"><?= e($order['payment_ref']) ?></dd></div>
                        <div><dt class="text-ink-faint">Total</dt><dd class="mt-0.5 font-semibold text-white"><?= e(money($order['total'])) ?></dd></div>
                    </dl>
                    <?php if ($order['status'] === 'pending'): ?>
                        <div class="mt-5 flex flex-wrap items-center justify-between gap-3 rounded-xl border border-line bg-white/[0.03] p-4 text-sm">
                            <p class="flex items-center gap-2 text-ink-dim">
                                <?= icon($order['receipt_path'] ? 'check' : 'info', 'w-4 h-4 shrink-0 ' . ($order['receipt_path'] ? 'text-success' : 'text-warning')) ?>
                                <?= $order['receipt_path'] ? 'Payment screenshot received.' : 'No payment screenshot on file yet.' ?>
                            </p>
                            <form method="post" enctype="multipart/form-data" class="flex flex-wrap items-center gap-2">
                                <?= csrf_field() ?>
                                <input type="hidden" name="action" value="replace_receipt">
                                <input type="hidden" name="order_no" value="<?= e($order['order_no']) ?>">
                                <label class="sr-only" for="replace-receipt">Payment screenshot</label>
                                <input id="replace-receipt" type="file" name="payment_receipt" accept="image/jpeg,image/png,image/webp" required class="max-w-[220px] text-xs text-ink-dim file:mr-2 file:rounded-lg file:border-0 file:bg-y2k-blue/15 file:px-3 file:py-1.5 file:text-y2k-light">
                                <button type="submit" class="btn btn-secondary btn-sm"><?= icon('upload', 'w-4 h-4') ?> <?= $order['receipt_path'] ? 'Replace screenshot' : 'Upload screenshot' ?></button>
                            </form>
                        </div>
                    <?php endif; ?>
                    <?php if ($order['status'] === 'paid'): ?>
                        <p class="mt-5 flex items-start gap-2 rounded-xl border border-y2k-light/25 bg-y2k-light/5 p-4 text-sm text-ink-dim">
                            <?= icon('star', 'w-4 h-4 mt-0.5 shrink-0 text-[#f5a623]') ?>
                            <span>Download your files, then rate each pack below. When every item is downloaded and rated, this order is marked <strong class="text-white">Completed</strong>.</span>
                        </p>
                    <?php endif; ?>
                    <?php if ($order['admin_note']): ?>
                        <p class="mt-4 rounded-xl border border-white/10 bg-white/[0.03] p-3 text-sm text-ink-dim"><span class="text-ink-faint">Note from the store:</span> <?= e($order['admin_note']) ?></p>
                    <?php endif; ?>
                </div>

                <h2 class="mt-8 text-lg font-semibold text-white">Items</h2>
                <ul class="mt-3 space-y-3">
                    <?php foreach ($items as $it): ?>
                        <li class="panel flex flex-wrap items-center gap-4 p-3 sm:p-4">
                            <img src="<?= e(product_image_url($it)) ?>" alt="" width="128" height="96" class="h-16 w-20 shrink-0 rounded-lg object-cover" loading="lazy">
                            <div class="min-w-0 flex-1">
                                <?php if ($it['product_status'] === 'active'): ?>
                                    <a class="font-medium text-white hover:text-y2k-light" href="<?= e(url('product.php?slug=' . urlencode($it['slug']))) ?>"><?= e($it['product_name']) ?></a>
                                <?php else: ?>
                                    <p class="font-medium text-white"><?= e($it['product_name']) ?></p>
                                <?php endif; ?>
                                <p class="mt-0.5 text-[0.8125rem] text-ink-faint"><?= e(money($it['unit_price'])) ?><?= $it['file_size'] ? ' · ' . e(format_bytes((int)$it['file_size'])) : '' ?></p>
                            </div>
                            <?php if ($canDownload && $it['file_path']): ?>
                                <a href="<?= e(url('download.php?item=' . (int)$it['id'])) ?>" class="btn btn-primary btn-sm" data-no-lock<?= $it['downloaded_at'] === null ? ' data-refresh-after-download' : '' ?>><?= icon('download', 'w-4 h-4') ?> Download</a>
                            <?php elseif ($canDownload): ?>
                                <span class="text-[0.8125rem] text-ink-faint">File coming soon</span>
                            <?php elseif ($order['status'] === 'pending'): ?>
                                <span class="inline-flex items-center gap-1.5 text-[0.8125rem] text-warning"><?= icon('lock', 'w-4 h-4') ?> Unlocks after verification</span>
                            <?php endif; ?>

                            <?php if ($canDownload):
                                $pid = (int)$it['product_id'];
                                $myReview = $myReviews[$pid] ?? null;
                                $mayRate = $order['status'] === 'completed' || $it['downloaded_at'] !== null;
                                $orderBack = 'orders.php?no=' . urlencode($order['order_no']);
                            ?>
                                <div class="w-full border-t border-white/10 pt-3">
                                    <?php if (!$mayRate): ?>
                                        <p class="flex items-center gap-2 text-[0.8125rem] text-ink-faint"><?= icon('star', 'w-4 h-4') ?> Download this pack to rate it.</p>
                                    <?php else: ?>
                                        <?php if ($myReview): ?>
                                            <div class="flex flex-wrap items-center gap-x-3 gap-y-1 text-[0.8125rem] text-ink-dim">
                                                <span>Your rating</span><?= star_rating((float)$myReview['rating']) ?>
                                                <?php if ($myReview['status'] === 'hidden'): ?><span class="text-ink-faint">(hidden by a moderator)</span><?php endif; ?>
                                            </div>
                                            <?php if (trim($myReview['comment']) !== ''): ?>
                                                <p class="mt-1.5 whitespace-pre-line break-words text-sm text-ink-dim"><?= e($myReview['comment']) ?></p>
                                            <?php endif; ?>
                                        <?php endif; ?>
                                        <details class="rate-box mt-2"<?= $myReview ? '' : ' open' ?>>
                                            <summary class="link text-[0.8125rem]"><?= $myReview ? 'Edit your rating' : 'Rate this pack' ?></summary>
                                            <form method="post" action="<?= e(url('api/review.php')) ?>" class="mt-3 space-y-3" novalidate>
                                                <?= csrf_field() ?>
                                                <input type="hidden" name="product_id" value="<?= $pid ?>">
                                                <input type="hidden" name="redirect" value="<?= e($orderBack) ?>">
                                                <fieldset>
                                                    <legend class="label">Your rating for <?= e($it['product_name']) ?></legend>
                                                    <div class="mt-1"><?php $ratingId = 'rate-' . (int)$it['id']; $ratingValue = (int)($myReview['rating'] ?? 0); require __DIR__ . '/includes/partials/rating-input.php'; ?></div>
                                                </fieldset>
                                                <div class="field">
                                                    <label class="label" for="comment-<?= (int)$it['id'] ?>">Review <span class="font-normal text-ink-faint">(optional)</span></label>
                                                    <textarea class="textarea" id="comment-<?= (int)$it['id'] ?>" name="comment" rows="3" maxlength="1000" placeholder="How did this pack work for you?"><?= e($myReview['comment'] ?? '') ?></textarea>
                                                </div>
                                                <button type="submit" class="btn btn-primary btn-sm"><?= icon('star', 'w-4 h-4') ?> <?= $myReview ? 'Update rating' : 'Submit rating' ?></button>
                                            </form>
                                        </details>
                                    <?php endif; ?>
                                </div>
                            <?php endif; ?>
                        </li>
                    <?php endforeach; ?>
                </ul>
                <p class="mt-6 text-sm text-ink-dim">Problem with this order? <a class="link" href="<?= e(url('contact.php?order_no=' . urlencode($order['order_no']))) ?>">Contact support</a> and mention <?= e($order['order_no']) ?>.</p>

            <?php else: ?>
                <nav class="mb-5 flex flex-wrap gap-2" aria-label="Filter orders">
                    <?php foreach (['' => 'All', 'pending' => 'Pending', 'paid' => 'Paid', 'completed' => 'Completed', 'cancelled' => 'Cancelled'] as $k => $label): ?>
                        <a href="<?= e(url('orders.php' . ($k ? '?status=' . $k : ''))) ?>" class="chip" aria-current="<?= $statusFilter === $k ? 'true' : 'false' ?>"><?= e($label) ?></a>
                    <?php endforeach; ?>
                </nav>
                <?php if (!$orders): ?>
                    <div class="empty-state">
                        <?= icon('package', 'w-8 h-8 text-ink-faint') ?>
                        <h2><?= $statusFilter ? 'No ' . e($statusFilter) . ' orders' : 'No orders yet' ?></h2>
                        <p>When you buy a pack, it shows up here with its download links.</p>
                        <a href="<?= e(url('products.php')) ?>" class="btn btn-primary mt-2">Browse products</a>
                    </div>
                <?php else: ?>
                    <ul class="space-y-3">
                        <?php foreach ($orders as $o): ?>
                            <li>
                                <a href="<?= e(url('orders.php?no=' . urlencode($o['order_no']))) ?>" class="panel flex flex-wrap items-center gap-x-6 gap-y-2 p-4 transition-colors hover:border-white/20 sm:p-5">
                                    <div class="min-w-0 flex-1 basis-60">
                                        <p class="font-mono text-white"><?= e($o['order_no']) ?></p>
                                        <p class="mt-0.5 truncate text-[0.8125rem] text-ink-faint"><?= (int)$o['item_count'] ?> item<?= (int)$o['item_count'] === 1 ? '' : 's' ?>: <?= e($o['item_names']) ?></p>
                                    </div>
                                    <p class="text-sm text-ink-dim"><?= e(format_date($o['created_at'])) ?></p>
                                    <p class="w-24 text-right font-semibold text-white"><?= e(money($o['total'])) ?></p>
                                    <?= status_badge($o['status']) ?>
                                    <?= icon('chevron-right', 'w-5 h-5 text-ink-faint') ?>
                                </a>
                            </li>
                        <?php endforeach; ?>
                    </ul>
                    <div class="mt-8"><?= pagination_html($page, $pages, 'orders.php', ['status' => $statusFilter], 'Order pages') ?></div>
                <?php endif; ?>
            <?php endif; ?>
        </section>
    </div>
</main>
<?php require __DIR__ . '/includes/footer.php'; ?>
