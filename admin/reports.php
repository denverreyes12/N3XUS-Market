<?php
/**
 * Admin → Reports: sales by category, monthly sales, top customers and top products
 * for a chosen date range, each downloadable as CSV.
 *
 *   reports.php?from=2026-11-01&to=2026-11-30
 *   reports.php?from=…&to=…&export=category|monthly|customers|products   → CSV file
 *
 * Only paid and completed orders count as sales. All values go through prepared statements.
 */
require dirname(__DIR__) . '/includes/bootstrap.php';
$admin = require_admin();
require __DIR__ . '/includes/admin.php';

// ---- Date range (defaults to the last 90 days). Invalid dates fall back to the defaults.
$validDate = fn(string $d): bool => (bool)preg_match('/^\d{4}-\d{2}-\d{2}$/', $d) && checkdate((int)substr($d, 5, 2), (int)substr($d, 8, 2), (int)substr($d, 0, 4));
$from = input('from');
$to = input('to');
$rangeError = '';
if (!$validDate($from)) { $from = date('Y-m-d', strtotime('-89 days')); }
if (!$validDate($to)) { $to = date('Y-m-d'); }
if ($from > $to) {
    $rangeError = 'The start date was after the end date, so they were swapped.';
    [$from, $to] = [$to, $from];
}
$range = [$from . ' 00:00:00', $to . ' 23:59:59'];
$paid = "o.status IN ('paid','completed') AND o.created_at BETWEEN ? AND ?";

// ---- Report queries
$summary = q("SELECT COUNT(DISTINCT o.id) AS orders, COALESCE(SUM(o.total), 0) AS revenue,
                     COUNT(DISTINCT o.user_id) AS buyers
              FROM orders o WHERE $paid", $range)->fetch();
$itemsSold = (int)q("SELECT COUNT(*) FROM order_items oi JOIN orders o ON o.id = oi.order_id WHERE $paid", $range)->fetchColumn();

$byCategory = q("SELECT c.name AS category, COUNT(oi.id) AS items, COALESCE(SUM(oi.unit_price), 0) AS revenue
                 FROM categories c
                 LEFT JOIN products p ON p.category_id = c.id
                 LEFT JOIN order_items oi ON oi.product_id = p.id
                     AND oi.order_id IN (SELECT o.id FROM orders o WHERE $paid)
                 GROUP BY c.id ORDER BY revenue DESC, c.name", $range)->fetchAll();

$monthly = q("SELECT DATE_FORMAT(o.created_at, '%Y-%m') AS month, COUNT(*) AS orders, SUM(o.total) AS revenue
              FROM orders o WHERE $paid
              GROUP BY month ORDER BY month", $range)->fetchAll();

$customers = q("SELECT u.id, u.first_name, u.last_name, u.email, COUNT(o.id) AS orders, SUM(o.total) AS spent
                FROM orders o JOIN users u ON u.id = o.user_id
                WHERE $paid GROUP BY u.id ORDER BY spent DESC, orders DESC LIMIT 10", $range)->fetchAll();

$products = q("SELECT p.name, p.sku, COUNT(oi.id) AS sold, SUM(oi.unit_price) AS revenue
               FROM order_items oi JOIN orders o ON o.id = oi.order_id JOIN products p ON p.id = oi.product_id
               WHERE $paid GROUP BY p.id ORDER BY revenue DESC, sold DESC LIMIT 10", $range)->fetchAll();

// ---- CSV export
$export = input('export');
$exports = [
    'category'  => [['Category', 'Items sold', 'Revenue'], array_map(fn($r) => [$r['category'], $r['items'], number_format((float)$r['revenue'], 2, '.', '')], $byCategory)],
    'monthly'   => [['Month', 'Orders', 'Revenue'], array_map(fn($r) => [$r['month'], $r['orders'], number_format((float)$r['revenue'], 2, '.', '')], $monthly)],
    'customers' => [['Customer', 'Email', 'Orders', 'Total spent'], array_map(fn($r) => [$r['first_name'] . ' ' . $r['last_name'], $r['email'], $r['orders'], number_format((float)$r['spent'], 2, '.', '')], $customers)],
    'products'  => [['Product', 'SKU', 'Sold', 'Revenue'], array_map(fn($r) => [$r['name'], $r['sku'], $r['sold'], number_format((float)$r['revenue'], 2, '.', '')], $products)],
];
if ($export !== '') {
    if (!isset($exports[$export])) {
        flash('error', 'Unknown report.');
        redirect('admin/reports.php');
    }
    log_activity('export', 'report', null, "$export report $from to $to");
    while (ob_get_level() > 0) {
        ob_end_clean();
    }
    header('Content-Type: text/csv; charset=utf-8');
    header('Content-Disposition: attachment; filename="n3xus-' . $export . '-' . $from . '-to-' . $to . '.csv"');
    header('Cache-Control: private, no-store');
    $out = fopen('php://output', 'w');
    fwrite($out, "\xEF\xBB\xBF"); // UTF-8 BOM so Excel shows ₱ and accents correctly
    fputcsv($out, $exports[$export][0]);
    foreach ($exports[$export][1] as $row) {
        // Neutralise spreadsheet formulas (CSV injection): prefix cells starting with = + - @
        fputcsv($out, array_map(fn($v) => preg_match('/^[=+\-@]/', (string)$v) ? "'" . $v : $v, $row));
    }
    fclose($out);
    exit;
}

$maxCategory = max(1, ...array_map(fn($r) => (float)$r['revenue'], $byCategory ?: [['revenue' => 1]]));
$maxMonth = max(1, ...array_map(fn($r) => (float)$r['revenue'], $monthly ?: [['revenue' => 1]]));
$csv = fn(string $type) => url('admin/reports.php?' . http_build_query(['from' => $from, 'to' => $to, 'export' => $type]));
$csvButton = fn(string $type) => '<a class="btn btn-secondary btn-sm" href="' . e($csv($type)) . '" data-no-lock>' . icon('download', 'w-4 h-4') . ' CSV</a>';

admin_start('Reports', 'reports.php');
?>
<form method="get" class="panel panel-pad flex flex-wrap items-end gap-4" aria-label="Report date range">
    <div class="field">
        <label class="label" for="from">From</label>
        <input class="input" type="date" id="from" name="from" value="<?= e($from) ?>" max="<?= e(date('Y-m-d')) ?>">
    </div>
    <div class="field">
        <label class="label" for="to">To</label>
        <input class="input" type="date" id="to" name="to" value="<?= e($to) ?>" max="<?= e(date('Y-m-d')) ?>">
    </div>
    <button type="submit" class="btn btn-primary"><?= icon('filter', 'w-4 h-4') ?> Update</button>
    <div class="flex flex-wrap gap-2 sm:ml-auto">
        <?php foreach (['Last 30 days' => '-29 days', 'Last 90 days' => '-89 days', 'This year' => date('Y') . '-01-01'] as $label => $start): ?>
            <a class="chip" href="<?= e(url('admin/reports.php?' . http_build_query(['from' => date('Y-m-d', strtotime($start)), 'to' => date('Y-m-d')]))) ?>"><?= e($label) ?></a>
        <?php endforeach; ?>
    </div>
</form>
<?php if ($rangeError): ?><p class="alert alert-info mt-4"><?= icon('info', 'w-5 h-5 shrink-0') ?><span><?= e($rangeError) ?></span></p><?php endif; ?>

<p class="mt-4 text-sm text-ink-dim">Showing paid and completed orders from <strong class="text-white"><?= e(format_date($from)) ?></strong> to <strong class="text-white"><?= e(format_date($to)) ?></strong>.</p>

<section class="mt-4 grid grid-cols-2 gap-4 xl:grid-cols-4" aria-label="Totals">
    <div class="stat-card"><p class="text-sm text-ink-dim">Revenue</p><p class="stat-value"><?= e(money($summary['revenue'])) ?></p></div>
    <div class="stat-card"><p class="text-sm text-ink-dim">Paid orders</p><p class="stat-value"><?= (int)$summary['orders'] ?></p></div>
    <div class="stat-card"><p class="text-sm text-ink-dim">Items sold</p><p class="stat-value"><?= $itemsSold ?></p></div>
    <div class="stat-card"><p class="text-sm text-ink-dim">Average order</p><p class="stat-value"><?= e(money($summary['orders'] ? $summary['revenue'] / $summary['orders'] : 0)) ?></p></div>
</section>

<div class="mt-6 grid grid-cols-1 gap-6 xl:grid-cols-2">
    <section class="panel panel-pad" aria-labelledby="cat-title">
        <div class="flex items-center justify-between gap-3"><h2 id="cat-title" class="font-semibold text-white">Sales by category</h2><?= $csvButton('category') ?></div>
        <ul class="mt-5 space-y-4">
            <?php foreach ($byCategory as $r): ?>
                <li>
                    <div class="flex justify-between gap-3 text-sm"><span class="text-white"><?= e($r['category']) ?></span><span class="tabular-nums text-ink-dim"><?= (int)$r['items'] ?> sold · <strong class="text-white"><?= e(money($r['revenue'])) ?></strong></span></div>
                    <div class="mt-1.5 h-2 overflow-hidden rounded-full bg-white/10" role="presentation"><div class="h-full rounded-full bg-gradient-to-r from-y2k-blue to-y2k-light" style="width: <?= round((float)$r['revenue'] / $maxCategory * 100, 1) ?>%"></div></div>
                </li>
            <?php endforeach; ?>
        </ul>
    </section>

    <section class="panel panel-pad" aria-labelledby="month-title">
        <div class="flex items-center justify-between gap-3"><h2 id="month-title" class="font-semibold text-white">Monthly sales</h2><?= $csvButton('monthly') ?></div>
        <?php if ($monthly): ?>
            <ul class="mt-5 space-y-4">
                <?php foreach ($monthly as $r): ?>
                    <li>
                        <div class="flex justify-between gap-3 text-sm"><span class="text-white"><?= e(date('F Y', strtotime($r['month'] . '-01'))) ?></span><span class="tabular-nums text-ink-dim"><?= (int)$r['orders'] ?> orders · <strong class="text-white"><?= e(money($r['revenue'])) ?></strong></span></div>
                        <div class="mt-1.5 h-2 overflow-hidden rounded-full bg-white/10" role="presentation"><div class="h-full rounded-full bg-gradient-to-r from-y2k-violet to-y2k-light" style="width: <?= round((float)$r['revenue'] / $maxMonth * 100, 1) ?>%"></div></div>
                    </li>
                <?php endforeach; ?>
            </ul>
        <?php else: ?>
            <p class="mt-5 text-sm text-ink-dim">No paid orders in this range.</p>
        <?php endif; ?>
    </section>

    <section class="panel panel-pad" aria-labelledby="cust-title">
        <div class="flex items-center justify-between gap-3"><h2 id="cust-title" class="font-semibold text-white">Top customers</h2><?= $csvButton('customers') ?></div>
        <?php if ($customers): ?>
            <div class="table-wrap mt-4"><table class="table">
                <thead><tr><th scope="col">Customer</th><th scope="col" class="num">Orders</th><th scope="col" class="num">Spent</th></tr></thead>
                <tbody>
                    <?php foreach ($customers as $r): ?>
                        <tr>
                            <td><a class="font-medium text-white hover:text-y2k-light" href="<?= e(url('admin/user.php?id=' . (int)$r['id'])) ?>"><?= e($r['first_name'] . ' ' . $r['last_name']) ?></a><p class="max-w-[16rem] truncate text-xs text-ink-faint"><?= e($r['email']) ?></p></td>
                            <td class="num"><?= (int)$r['orders'] ?></td>
                            <td class="num text-white"><?= e(money($r['spent'])) ?></td>
                        </tr>
                    <?php endforeach; ?>
                </tbody>
            </table></div>
        <?php else: ?>
            <p class="mt-5 text-sm text-ink-dim">No paid orders in this range.</p>
        <?php endif; ?>
    </section>

    <section class="panel panel-pad" aria-labelledby="prod-title">
        <div class="flex items-center justify-between gap-3"><h2 id="prod-title" class="font-semibold text-white">Top products</h2><?= $csvButton('products') ?></div>
        <?php if ($products): ?>
            <div class="table-wrap mt-4"><table class="table">
                <thead><tr><th scope="col">Product</th><th scope="col" class="num">Sold</th><th scope="col" class="num">Revenue</th></tr></thead>
                <tbody>
                    <?php foreach ($products as $r): ?>
                        <tr>
                            <td><span class="font-medium text-white"><?= e($r['name']) ?></span><p class="font-mono text-xs text-ink-faint"><?= e($r['sku']) ?></p></td>
                            <td class="num"><?= (int)$r['sold'] ?></td>
                            <td class="num text-white"><?= e(money($r['revenue'])) ?></td>
                        </tr>
                    <?php endforeach; ?>
                </tbody>
            </table></div>
        <?php else: ?>
            <p class="mt-5 text-sm text-ink-dim">No paid orders in this range.</p>
        <?php endif; ?>
    </section>
</div>
<?php admin_end(); ?>
