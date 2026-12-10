<?php
/**
 * My orders & downloads.
 *   orders.php          → list of the customer's orders
 *   orders.php?no=…     → one order (ONLY if it belongs to the logged-in user: "AND user_id = ?")
 * Download buttons appear only for paid/completed orders; download.php checks again.
 */
require __DIR__ . '/includes/bootstrap.php';

$user = require_login();
$uid = (int)$user['id'];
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
                                <a href="<?= e(url('download.php?item=' . (int)$it['id'])) ?>" class="btn btn-primary btn-sm" data-no-lock><?= icon('download', 'w-4 h-4') ?> Download</a>
                            <?php elseif ($canDownload): ?>
                                <span class="text-[0.8125rem] text-ink-faint">File coming soon</span>
                            <?php elseif ($order['status'] === 'pending'): ?>
                                <span class="inline-flex items-center gap-1.5 text-[0.8125rem] text-warning"><?= icon('lock', 'w-4 h-4') ?> Unlocks after verification</span>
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
