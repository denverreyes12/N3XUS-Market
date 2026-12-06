<?php
/**
 * Admin dashboard: key numbers, sales chart (admin/api/stats.php), things that need
 * attention (pending payments, new inquiries) and best sellers.
 */
require dirname(__DIR__) . '/includes/bootstrap.php';
$admin = require_admin();
require __DIR__ . '/includes/admin.php';

$totals = q("SELECT
    COALESCE(SUM(CASE WHEN status IN ('paid','completed') THEN total END), 0) AS revenue,
    COALESCE(SUM(CASE WHEN status IN ('paid','completed') AND created_at >= DATE_FORMAT(CURDATE(), '%Y-%m-01') THEN total END), 0) AS revenue_month,
    COUNT(*) AS orders,
    COALESCE(SUM(status = 'pending'), 0) AS pending
  FROM orders")->fetch();
$customers = (int)q("SELECT COUNT(*) FROM users WHERE role = 'customer'")->fetchColumn();
$newCustomers = (int)q("SELECT COUNT(*) FROM users WHERE role = 'customer' AND created_at >= CURDATE() - INTERVAL 30 DAY")->fetchColumn();
$activeProducts = (int)q("SELECT COUNT(*) FROM products WHERE status = 'active'")->fetchColumn();
$newInquiries = (int)q("SELECT COUNT(*) FROM inquiries WHERE status = 'new'")->fetchColumn();

$pendingOrders = q("SELECT o.id, o.order_no, o.total, o.payment_method, o.payment_ref, o.created_at, u.first_name, u.last_name
                    FROM orders o JOIN users u ON u.id = o.user_id
                    WHERE o.status = 'pending' ORDER BY o.created_at LIMIT 6")->fetchAll();
$bestSellers = q("SELECT p.id, p.name, p.sku, COUNT(oi.id) AS sold, SUM(oi.unit_price) AS revenue
                  FROM order_items oi JOIN orders o ON o.id = oi.order_id JOIN products p ON p.id = oi.product_id
                  WHERE o.status IN ('paid','completed')
                  GROUP BY p.id ORDER BY revenue DESC LIMIT 5")->fetchAll();
$recentInquiries = q("SELECT id, name, subject, created_at FROM inquiries WHERE status = 'new' ORDER BY created_at DESC LIMIT 4")->fetchAll();
$stats = admin_sales_stats(30);
$methods = payment_methods();

admin_start('Dashboard', 'index.php');
?>
<p class="text-sm text-ink-dim">Good to see you, <?= e($admin['first_name']) ?>. Here's how the store is doing.</p>

<section class="mt-6 grid grid-cols-1 gap-4 sm:grid-cols-2 xl:grid-cols-4" aria-label="Key numbers">
    <div class="stat-card">
        <p class="flex items-center gap-2 text-sm text-ink-dim"><?= icon('chart', 'w-4 h-4') ?> Revenue (all time)</p>
        <p class="stat-value"><?= e(money($totals['revenue'])) ?></p>
        <p class="mt-1 text-xs text-ink-faint"><?= e(money($totals['revenue_month'])) ?> this month</p>
    </div>
    <a href="<?= e(url('admin/orders.php?status=pending')) ?>" class="stat-card block transition-colors hover:border-white/20">
        <p class="flex items-center gap-2 text-sm text-ink-dim"><?= icon('clock', 'w-4 h-4') ?> Waiting for verification</p>
        <p class="stat-value <?= (int)$totals['pending'] ? 'text-warning' : '' ?>"><?= (int)$totals['pending'] ?></p>
        <p class="mt-1 text-xs text-ink-faint"><?= (int)$totals['orders'] ?> orders in total</p>
    </a>
    <a href="<?= e(url('admin/users.php')) ?>" class="stat-card block transition-colors hover:border-white/20">
        <p class="flex items-center gap-2 text-sm text-ink-dim"><?= icon('users', 'w-4 h-4') ?> Customers</p>
        <p class="stat-value"><?= $customers ?></p>
        <p class="mt-1 text-xs text-ink-faint">+<?= $newCustomers ?> in the last 30 days</p>
    </a>
    <a href="<?= e(url('admin/inquiries.php?status=new')) ?>" class="stat-card block transition-colors hover:border-white/20">
        <p class="flex items-center gap-2 text-sm text-ink-dim"><?= icon('inbox', 'w-4 h-4') ?> New inquiries</p>
        <p class="stat-value <?= $newInquiries ? 'text-info' : '' ?>"><?= $newInquiries ?></p>
        <p class="mt-1 text-xs text-ink-faint"><?= $activeProducts ?> active products</p>
    </a>
</section>

<section class="panel panel-pad mt-6" aria-labelledby="chart-title">
    <div class="flex flex-wrap items-center justify-between gap-3">
        <div>
            <h2 id="chart-title" class="font-semibold text-white">Sales</h2>
            <p class="text-sm text-ink-dim"><span data-chart-total><?= e($stats['revenue_label']) ?></span> from <span data-chart-orders><?= (int)$stats['orders'] ?></span> orders · paid &amp; completed only</p>
        </div>
        <div class="flex gap-1" role="group" aria-label="Chart period">
            <?php foreach ([7 => '7 days', 30 => '30 days', 90 => '90 days'] as $d => $label): ?>
                <button type="button" class="chip" data-chart-days="<?= $d ?>" aria-pressed="<?= $d === 30 ? 'true' : 'false' ?>"><?= $label ?></button>
            <?php endforeach; ?>
        </div>
    </div>
    <div class="mt-5 h-64" data-sales-chart aria-hidden="true"></div>
    <details class="mt-3 text-sm">
        <summary class="cursor-pointer text-ink-faint hover:text-white">Show as table</summary>
        <div class="table-wrap mt-3 max-h-72 overflow-y-auto">
            <table class="table" data-chart-table>
                <thead><tr><th scope="col">Day</th><th scope="col" class="num">Orders</th><th scope="col" class="num">Revenue</th></tr></thead>
                <tbody>
                    <?php foreach (array_reverse($stats['series']) as $row): ?>
                        <tr><td><?= e($row['label']) ?></td><td class="num"><?= $row['orders'] ?></td><td class="num"><?= e(money($row['revenue'])) ?></td></tr>
                    <?php endforeach; ?>
                </tbody>
            </table>
        </div>
    </details>
    <script type="application/json" id="initial-stats"><?= json_encode($stats, JSON_HEX_TAG | JSON_HEX_AMP | JSON_HEX_APOS | JSON_HEX_QUOT) ?></script>
</section>

<div class="mt-6 grid grid-cols-1 gap-6 xl:grid-cols-[minmax(0,1.4fr)_minmax(0,1fr)]">
    <section class="panel panel-pad" aria-labelledby="pending-title">
        <div class="flex items-center justify-between gap-3">
            <h2 id="pending-title" class="font-semibold text-white">Payments to verify</h2>
            <a href="<?= e(url('admin/orders.php?status=pending')) ?>" class="link text-sm">All pending</a>
        </div>
        <?php if (!$pendingOrders): ?>
            <p class="mt-4 flex items-center gap-2 text-sm text-ink-dim"><?= icon('check-circle', 'w-5 h-5 text-success') ?> All caught up. No payments waiting.</p>
        <?php else: ?>
            <ul class="mt-4 divide-y divide-white/5">
                <?php foreach ($pendingOrders as $o): ?>
                    <li class="flex flex-wrap items-center gap-3 py-3" data-order-row="<?= (int)$o['id'] ?>">
                        <div class="min-w-0 flex-1">
                            <a class="font-mono text-sm text-white hover:text-y2k-light" href="<?= e(url('admin/order.php?id=' . (int)$o['id'])) ?>"><?= e($o['order_no']) ?></a>
                            <p class="truncate text-xs text-ink-faint"><?= e($o['first_name'] . ' ' . $o['last_name']) ?> · <?= e($methods[$o['payment_method']][0] ?? $o['payment_method']) ?> <span class="font-mono"><?= e($o['payment_ref']) ?></span> · <?= e(format_date($o['created_at'], true)) ?></p>
                        </div>
                        <span class="text-sm font-semibold text-white"><?= e(money($o['total'])) ?></span>
                        <button type="button" class="btn btn-primary btn-sm" data-quick-status="paid" data-order-id="<?= (int)$o['id'] ?>" data-order-no="<?= e($o['order_no']) ?>"><?= icon('check', 'w-4 h-4') ?> Mark paid</button>
                    </li>
                <?php endforeach; ?>
            </ul>
        <?php endif; ?>
    </section>

    <div class="space-y-6">
        <section class="panel panel-pad" aria-labelledby="best-title">
            <h2 id="best-title" class="font-semibold text-white">Best sellers</h2>
            <?php if (!$bestSellers): ?>
                <p class="mt-3 text-sm text-ink-dim">No paid orders yet.</p>
            <?php else: ?>
                <ol class="mt-4 space-y-3">
                    <?php foreach ($bestSellers as $i => $b): ?>
                        <li class="flex items-center gap-3 text-sm">
                            <span class="flex h-7 w-7 shrink-0 items-center justify-center rounded-lg bg-white/5 text-xs text-ink-dim"><?= $i + 1 ?></span>
                            <a class="min-w-0 flex-1 truncate text-white hover:text-y2k-light" href="<?= e(url('admin/product-edit.php?id=' . (int)$b['id'])) ?>"><?= e($b['name']) ?></a>
                            <span class="text-ink-faint"><?= (int)$b['sold'] ?> sold</span>
                            <span class="w-24 text-right font-medium text-white"><?= e(money($b['revenue'])) ?></span>
                        </li>
                    <?php endforeach; ?>
                </ol>
            <?php endif; ?>
        </section>

        <section class="panel panel-pad" aria-labelledby="inq-title">
            <div class="flex items-center justify-between gap-3">
                <h2 id="inq-title" class="font-semibold text-white">New inquiries</h2>
                <a href="<?= e(url('admin/inquiries.php')) ?>" class="link text-sm">Inbox</a>
            </div>
            <?php if (!$recentInquiries): ?>
                <p class="mt-3 text-sm text-ink-dim">No new messages.</p>
            <?php else: ?>
                <ul class="mt-3 divide-y divide-white/5">
                    <?php foreach ($recentInquiries as $inq): ?>
                        <li class="py-2.5">
                            <a href="<?= e(url('admin/inquiries.php?id=' . (int)$inq['id'])) ?>" class="block truncate text-sm text-white hover:text-y2k-light"><?= e($inq['subject']) ?></a>
                            <p class="text-xs text-ink-faint"><?= e($inq['name']) ?> · <?= e(format_date($inq['created_at'], true)) ?></p>
                        </li>
                    <?php endforeach; ?>
                </ul>
            <?php endif; ?>
        </section>
    </div>
</div>
<?php admin_end(); ?>
