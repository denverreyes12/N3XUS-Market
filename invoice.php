<?php
/**
 * Printable receipt for one order: invoice.php?no=N3-2026-000123
 *
 * Customers can only open their own orders; admins can open any order (linked from
 * admin/order.php). A plain white page made for printing or "Save as PDF".
 */
require __DIR__ . '/includes/bootstrap.php';
$user = require_login();

$orderNo = strtoupper(input('no'));
$isAdmin = ($user['role'] ?? '') === 'admin';
$order = null;
if (preg_match('/^[A-Z0-9]{1,5}-\d{4}-\d{6}$/', $orderNo)) {
    $order = $isAdmin
        ? q('SELECT o.*, u.first_name, u.last_name, u.email FROM orders o JOIN users u ON u.id = o.user_id WHERE o.order_no = ?', [$orderNo])->fetch()
        : q('SELECT o.*, u.first_name, u.last_name, u.email FROM orders o JOIN users u ON u.id = o.user_id WHERE o.order_no = ? AND o.user_id = ?', [$orderNo, (int)$user['id']])->fetch();
}
if (!$order) {
    // Same answer whether the order doesn't exist or belongs to someone else.
    flash('error', 'Order not found.');
    redirect($isAdmin ? 'admin/orders.php' : 'orders.php');
}
$items = q('SELECT oi.product_name, oi.unit_price, p.sku FROM order_items oi LEFT JOIN products p ON p.id = oi.product_id
            WHERE oi.order_id = ? ORDER BY oi.id', [$order['id']])->fetchAll();
$isPaid = in_array($order['status'], ['paid', 'completed'], true);
$back = $isAdmin ? url('admin/order.php?id=' . (int)$order['id']) : url('orders.php?no=' . urlencode($order['order_no']));
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <meta name="robots" content="noindex">
    <title><?= e(($isPaid ? 'Receipt ' : 'Order summary ') . $order['order_no']) ?> · <?= e(APP_NAME) ?></title>
    <link rel="icon" href="<?= e(asset('favicon.svg')) ?>" type="image/svg+xml">
    <style>
        * { box-sizing: border-box; }
        body { margin: 0; background: #eef1f6; color: #14213d; font: 15px/1.5 Poppins, "Segoe UI", Arial, sans-serif; }
        .sheet { max-width: 760px; margin: 32px auto; background: #fff; border-radius: 14px; padding: 48px; box-shadow: 0 10px 40px rgba(20, 33, 61, .12); }
        .top { display: flex; justify-content: space-between; align-items: flex-start; gap: 24px; border-bottom: 2px solid #14213d; padding-bottom: 20px; }
        .brand { font-weight: 800; font-size: 26px; letter-spacing: .04em; margin: 0; }
        .muted { color: #5b6478; font-size: 13px; margin: 2px 0 0; }
        h1 { font-size: 20px; margin: 0; text-align: right; text-transform: uppercase; letter-spacing: .08em; }
        .stamp { display: inline-block; margin-top: 8px; padding: 3px 10px; border-radius: 99px; font-size: 12px; font-weight: 700; text-transform: uppercase; letter-spacing: .06em; }
        .stamp.paid { background: #dcf5e7; color: #13753f; }
        .stamp.other { background: #fff1d6; color: #8a5a00; }
        .grid { display: grid; grid-template-columns: 1fr 1fr; gap: 24px; margin: 28px 0; }
        .grid h2 { font-size: 11px; text-transform: uppercase; letter-spacing: .1em; color: #5b6478; margin: 0 0 6px; }
        .grid p { margin: 0; }
        table { width: 100%; border-collapse: collapse; }
        th { text-align: left; font-size: 11px; text-transform: uppercase; letter-spacing: .1em; color: #5b6478; border-bottom: 1px solid #d5dae4; padding: 8px 0; }
        td { padding: 12px 0; border-bottom: 1px solid #eceff4; vertical-align: top; }
        .num { text-align: right; font-variant-numeric: tabular-nums; }
        .sku { font-family: Consolas, monospace; font-size: 12px; color: #5b6478; }
        tfoot td { border: 0; padding: 6px 0; }
        tfoot .total td { font-size: 18px; font-weight: 700; border-top: 2px solid #14213d; padding-top: 12px; }
        .note { margin-top: 28px; padding: 14px 16px; background: #f4f6fa; border-radius: 10px; font-size: 13px; color: #3c465c; }
        .actions { max-width: 760px; margin: 24px auto 0; display: flex; justify-content: space-between; gap: 12px; padding: 0 4px; }
        .actions a, .actions button { font: inherit; font-size: 14px; padding: 10px 18px; border-radius: 10px; border: 1px solid #c9d0dc; background: #fff; color: #14213d; text-decoration: none; cursor: pointer; }
        .actions button { background: #2f5bd3; border-color: #2f5bd3; color: #fff; font-weight: 600; }
        @media (max-width: 600px) { .sheet { margin: 12px; padding: 24px; } .grid { grid-template-columns: 1fr; } .top { flex-direction: column; } h1 { text-align: left; } }
        @media print {
            body { background: #fff; }
            .sheet { box-shadow: none; margin: 0; padding: 0; max-width: none; }
            .actions { display: none; }
        }
    </style>
</head>
<body>
    <nav class="actions" aria-label="Receipt actions">
        <a href="<?= e($back) ?>">&larr; Back to order</a>
        <button type="button" onclick="window.print()">Print / Save as PDF</button>
    </nav>

    <main class="sheet">
        <header class="top">
            <div>
                <p class="brand"><?= e(APP_NAME) ?></p>
                <p class="muted"><?= e(APP_TAGLINE) ?></p>
                <p class="muted"><?= e(setting('support_email', 'support@n3xus.test')) ?></p>
            </div>
            <div style="text-align:right">
                <h1><?= $isPaid ? 'Official receipt' : 'Order summary' ?></h1>
                <p class="muted">No. <strong style="color:#14213d"><?= e($order['order_no']) ?></strong></p>
                <span class="stamp <?= $isPaid ? 'paid' : 'other' ?>"><?= e($isPaid ? 'Paid' : ucfirst($order['status'])) ?></span>
            </div>
        </header>

        <section class="grid">
            <div>
                <h2>Billed to</h2>
                <p><strong><?= e($order['first_name'] . ' ' . $order['last_name']) ?></strong></p>
                <p class="muted"><?= e($order['email']) ?></p>
            </div>
            <div>
                <h2>Payment</h2>
                <p><?= e(payment_label($order['payment_method'])) ?> · Ref. <span class="sku"><?= e($order['payment_ref']) ?></span></p>
                <p class="muted">Ordered <?= e(format_date($order['created_at'], true)) ?></p>
                <?php if (!empty($order['verified_at'])): ?><p class="muted">Payment confirmed <?= e(format_date($order['verified_at'], true)) ?></p><?php endif; ?>
            </div>
        </section>

        <table>
            <thead><tr><th scope="col">Item</th><th scope="col" class="num">Amount</th></tr></thead>
            <tbody>
                <?php foreach ($items as $it): ?>
                    <tr>
                        <td><?= e($it['product_name']) ?><?php if ($it['sku']): ?><br><span class="sku"><?= e($it['sku']) ?></span><?php endif; ?></td>
                        <td class="num"><?= e(money($it['unit_price'])) ?></td>
                    </tr>
                <?php endforeach; ?>
            </tbody>
            <tfoot>
                <tr><td>Subtotal</td><td class="num"><?= e(money($order['subtotal'] ?? $order['total'])) ?></td></tr>
                <?php if ((float)($order['discount'] ?? 0) > 0): ?><tr><td>Discount</td><td class="num">&minus;<?= e(money($order['discount'])) ?></td></tr><?php endif; ?>
                <tr class="total"><td>Total</td><td class="num"><?= e(money($order['total'])) ?></td></tr>
            </tfoot>
        </table>

        <p class="note">
            <?php if ($isPaid): ?>
                Thank you for your purchase. Your files are available any time under My Orders. Licence terms: <?= e(url('license.php')) ?>
            <?php else: ?>
                This order is <?= e($order['status']) ?>. A receipt is issued once our team confirms the payment.
            <?php endif; ?>
        </p>
    </main>
</body>
</html>
