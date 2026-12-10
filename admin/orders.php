<?php
/**
 * Admin → Orders: filter by status / search / date, quick "Mark paid", CSV export.
 */
require dirname(__DIR__) . '/includes/bootstrap.php';
$admin = require_admin();
require __DIR__ . '/includes/admin.php';

$statuses = ['pending' => 'Pending', 'paid' => 'Paid', 'completed' => 'Completed', 'cancelled' => 'Cancelled', 'refunded' => 'Refunded'];
$filters = [
    'status' => array_key_exists(input('status'), $statuses) ? input('status') : '',
    'q'      => mb_substr(input('q'), 0, 80),
    'from'   => preg_match('/^\d{4}-\d{2}-\d{2}$/', input('from')) ? input('from') : '',
    'to'     => preg_match('/^\d{4}-\d{2}-\d{2}$/', input('to')) ? input('to') : '',
];
$where = ['1 = 1'];
$params = [];
if ($filters['status']) {
    $where[] = 'o.status = ?';
    $params[] = $filters['status'];
}
if ($filters['q'] !== '') {
    $where[] = '(o.order_no LIKE ? OR o.payment_ref LIKE ? OR u.email LIKE ? OR CONCAT(u.first_name, \' \', u.last_name) LIKE ?)';
    $like = like_escape($filters['q']);
    array_push($params, $like, $like, $like, $like);
}
if ($filters['from']) {
    $where[] = 'o.created_at >= ?';
    $params[] = $filters['from'] . ' 00:00:00';
}
if ($filters['to']) {
    $where[] = 'o.created_at <= ?';
    $params[] = $filters['to'] . ' 23:59:59';
}
$whereSql = implode(' AND ', $where);
$baseSql = "FROM orders o JOIN users u ON u.id = o.user_id WHERE $whereSql";

// CSV export of the filtered list (opens in Excel / Google Sheets).
if (input('export') === 'csv') {
    $rows = q("SELECT o.order_no, o.created_at, CONCAT(u.first_name, ' ', u.last_name) AS customer, u.email, o.status,
                      o.payment_method, o.payment_ref, o.subtotal, o.discount, o.total,
                      (SELECT GROUP_CONCAT(oi.product_name SEPARATOR '; ') FROM order_items oi WHERE oi.order_id = o.id) AS items
               $baseSql ORDER BY o.created_at DESC", $params)->fetchAll();
    log_activity('export', 'order', null, count($rows) . ' orders exported to CSV');
    header('Content-Type: text/csv; charset=utf-8');
    header('Content-Disposition: attachment; filename="orders-' . date('Y-m-d') . '.csv"');
    $out = fopen('php://output', 'w');
    fwrite($out, "\xEF\xBB\xBF"); // UTF-8 BOM so Excel shows ₱ correctly
    fputcsv($out, ['Order no', 'Date', 'Customer', 'Email', 'Status', 'Payment method', 'Reference', 'Subtotal', 'Discount', 'Total', 'Items']);
    foreach ($rows as $r) {
        // Prefix cells that start with = + - @ so spreadsheets don't run them as formulas.
        fputcsv($out, array_map(fn($v) => preg_match('/^[=+\-@]/', (string)$v) ? "'" . $v : $v, array_values($r)));
    }
    fclose($out);
    exit;
}

$total = (int)q("SELECT COUNT(*) $baseSql", $params)->fetchColumn();
$sum = (float)q("SELECT COALESCE(SUM(o.total), 0) $baseSql", $params)->fetchColumn();
[$page, $perPage, $offset, $pages] = paginate($total, ADMIN_PER_PAGE, input_int('page', 1));
$orders = q("SELECT o.*, u.first_name, u.last_name, u.email,
                    (SELECT COUNT(*) FROM order_items oi WHERE oi.order_id = o.id) AS item_count
             $baseSql ORDER BY o.created_at DESC, o.id DESC LIMIT $perPage OFFSET $offset", $params)->fetchAll();
$counts = q('SELECT status, COUNT(*) AS n FROM orders GROUP BY status')->fetchAll(PDO::FETCH_KEY_PAIR);
$methods = payment_methods();
$back = 'admin/orders.php' . (($qs = http_build_query(array_filter($filters + ['page' => $page > 1 ? $page : '']))) ? '?' . $qs : '');

admin_start('Orders', 'orders.php', '<a href="' . e(url('admin/orders.php' . query_with(['export' => 'csv', 'page' => null]))) . '" class="btn btn-secondary btn-sm">' . icon('download', 'w-4 h-4') . ' Export CSV</a>');
?>
<nav class="flex flex-wrap gap-2" aria-label="Order status">
    <a href="<?= e(url('admin/orders.php')) ?>" class="chip" aria-current="<?= $filters['status'] === '' ? 'true' : 'false' ?>">All <span class="count"><?= array_sum($counts) ?></span></a>
    <?php foreach ($statuses as $k => $label): ?>
        <a href="<?= e(url('admin/orders.php?status=' . $k)) ?>" class="chip" aria-current="<?= $filters['status'] === $k ? 'true' : 'false' ?>"><?= e($label) ?> <span class="count"><?= (int)($counts[$k] ?? 0) ?></span></a>
    <?php endforeach; ?>
</nav>

<form method="get" class="mt-4 flex flex-wrap items-end gap-3" role="search">
    <input type="hidden" name="status" value="<?= e($filters['status']) ?>">
    <div class="field min-w-[220px] flex-1">
        <label class="label" for="q">Search</label>
        <input class="input" type="search" id="q" name="q" value="<?= e($filters['q']) ?>" placeholder="Order no, reference, customer name or email">
    </div>
    <div class="field"><label class="label" for="from">From</label><input class="input" type="date" id="from" name="from" value="<?= e($filters['from']) ?>"></div>
    <div class="field"><label class="label" for="to">To</label><input class="input" type="date" id="to" name="to" value="<?= e($filters['to']) ?>"></div>
    <button class="btn btn-secondary" type="submit"><?= icon('filter', 'w-4 h-4') ?> Filter</button>
    <?php if (array_filter($filters)): ?><a href="<?= e(url('admin/orders.php')) ?>" class="btn btn-ghost">Clear</a><?php endif; ?>
</form>

<p class="mt-5 text-sm text-ink-dim"><?= $total ?> order<?= $total === 1 ? '' : 's' ?> · <?= e(money($sum)) ?> total value</p>

<?php if (!$orders): ?>
    <div class="empty-state mt-3"><?= icon('package', 'w-8 h-8 text-ink-faint') ?><h2>No orders found</h2><p>Try another status or search.</p></div>
<?php else: ?>
    <div class="table-wrap mt-3">
        <table class="table table-cards">
            <thead><tr><th scope="col">Order</th><th scope="col">Customer</th><th scope="col">Payment</th><th scope="col" class="num">Total</th><th scope="col">Status</th><th scope="col"><span class="sr-only">Actions</span></th></tr></thead>
            <tbody>
                <?php foreach ($orders as $o): ?>
                    <tr data-order-row="<?= (int)$o['id'] ?>">
                        <td class="cell-main">
                            <a class="font-mono text-white hover:text-y2k-light" href="<?= e(url('admin/order.php?id=' . (int)$o['id'])) ?>"><?= e($o['order_no']) ?></a>
                            <p class="text-xs text-ink-faint"><?= e(format_date($o['created_at'], true)) ?> · <?= (int)$o['item_count'] ?> item<?= (int)$o['item_count'] === 1 ? '' : 's' ?></p>
                        </td>
                        <td data-label="Customer"><a class="hover:text-white" href="<?= e(url('admin/user.php?id=' . (int)$o['user_id'])) ?>"><?= e($o['first_name'] . ' ' . $o['last_name']) ?></a><p class="hidden text-xs text-ink-faint md:block"><?= e($o['email']) ?></p></td>
                        <td data-label="Payment"><?= e(payment_label($o['payment_method'])) ?><p class="font-mono text-xs text-ink-faint"><?= e($o['payment_ref']) ?></p>
                            <?php if ($o['receipt_path']): ?><span class="mt-1 inline-flex items-center gap-1 text-xs text-success"><?= icon('receipt', 'w-3.5 h-3.5') ?> Proof attached</span><?php endif; ?>
                            <?php if ($o['amount_paid'] !== null && (float)$o['amount_paid'] < (float)$o['total']): ?><span class="mt-1 block text-xs font-medium text-danger">Sent <?= e(money($o['amount_paid'])) ?> (short)</span><?php endif; ?></td>
                        <td data-label="Total" class="num font-medium text-white"><?= e(money($o['total'])) ?></td>
                        <td data-label="Status"><span data-status-badge class="badge <?= ['pending' => 'badge-warning', 'paid' => 'badge-info', 'completed' => 'badge-success', 'cancelled' => 'badge-muted', 'refunded' => 'badge-danger'][$o['status']] ?>"><?= e(ucfirst($o['status'])) ?></span></td>
                        <td data-label="Actions">
                            <div class="flex items-center justify-end gap-1">
                                <?php if ($o['status'] === 'pending'): ?>
                                    <form method="post" action="<?= e(url('admin/api/order-status.php')) ?>">
                                        <?= csrf_field() ?><input type="hidden" name="order_id" value="<?= (int)$o['id'] ?>"><input type="hidden" name="status" value="paid"><input type="hidden" name="redirect" value="<?= e($back) ?>">
                                        <button type="submit" class="btn btn-primary btn-sm" data-quick-status="paid" data-order-id="<?= (int)$o['id'] ?>"><?= icon('check', 'w-4 h-4') ?> Mark paid</button>
                                    </form>
                                <?php endif; ?>
                                <a class="btn btn-ghost btn-icon btn-sm" href="<?= e(url('admin/order.php?id=' . (int)$o['id'])) ?>" aria-label="Open order <?= e($o['order_no']) ?>"><?= icon('chevron-right', 'w-4 h-4') ?></a>
                            </div>
                        </td>
                    </tr>
                <?php endforeach; ?>
            </tbody>
        </table>
    </div>
    <div class="mt-6"><?= pagination_html($page, $pages, 'admin/orders.php', $filters, 'Order pages') ?></div>
<?php endif; ?>
<?php admin_end(); ?>
