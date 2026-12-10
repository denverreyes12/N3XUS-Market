<?php
/**
 * Admin → Orders → one order (order.php?id=N): items, customer, payment,
 * status change with an optional note for the customer.
 */
require dirname(__DIR__) . '/includes/bootstrap.php';
$admin = require_admin();
require __DIR__ . '/includes/admin.php';

$id = input_int('id');
if (is_post()) {
    csrf_verify('admin/order.php?id=' . $id);
    $status = input('status');
    if (!in_array($status, ['pending', 'paid', 'completed', 'cancelled', 'refunded'], true)) {
        flash('error', 'Choose a valid status.');
    } else {
        [$ok, $message] = admin_set_order_status($id, $status, mb_substr(input('admin_note'), 0, 500));
        flash($ok ? 'success' : 'error', $message);
    }
    redirect('admin/order.php?id=' . $id);
}

$order = q('SELECT o.*, u.first_name, u.last_name, u.email, u.status AS user_status, u.created_at AS user_since
            FROM orders o JOIN users u ON u.id = o.user_id WHERE o.id = ?', [$id])->fetch();
if (!$order) {
    flash('error', 'Order not found.');
    redirect('admin/orders.php');
}
$items = q('SELECT oi.*, p.slug, p.sku, p.image, p.status AS product_status, p.file_path, c.slug AS category_slug
            FROM order_items oi JOIN products p ON p.id = oi.product_id JOIN categories c ON c.id = p.category_id
            WHERE oi.order_id = ?', [$id])->fetchAll();
$history = q("SELECT a.action, a.details, a.created_at, u.first_name FROM activity_logs a JOIN users u ON u.id = a.admin_id
              WHERE a.entity = 'order' AND a.entity_id = ? ORDER BY a.created_at DESC LIMIT 10", [$id])->fetchAll();
$customerOrders = (int)q('SELECT COUNT(*) FROM orders WHERE user_id = ?', [$order['user_id']])->fetchColumn();
$methods = payment_methods();
$next = order_transitions()[$order['status']] ?? [];

admin_start('Order ' . $order['order_no'], 'orders.php');
?>
<?= admin_back('orders.php', 'All orders') ?>

<div class="mt-4 grid grid-cols-1 gap-6 xl:grid-cols-[minmax(0,1fr)_360px] xl:items-start">
    <div class="space-y-6">
        <section class="panel panel-pad">
            <div class="flex flex-wrap items-start justify-between gap-3">
                <div>
                    <p class="font-mono text-xl text-white"><?= e($order['order_no']) ?></p>
                    <p class="mt-1 text-sm text-ink-faint">Placed <?= e(format_date($order['created_at'], true)) ?> · updated <?= e(format_date($order['updated_at'], true)) ?></p>
                </div>
                <div class="flex items-center gap-2">
                    <a class="btn btn-ghost btn-sm" href="<?= e(url('invoice.php?no=' . urlencode($order['order_no']))) ?>" target="_blank" rel="noopener"><?= icon('printer', 'w-4 h-4') ?> Receipt</a>
                    <?= status_badge($order['status']) ?>
                </div>
            </div>
            <dl class="mt-5 grid grid-cols-2 gap-4 border-t border-white/10 pt-5 text-sm sm:grid-cols-3">
                <div><dt class="text-ink-faint">Payment method</dt><dd class="mt-0.5 text-white"><?= e(payment_label($order['payment_method'])) ?></dd></div>
                <div class="col-span-2 sm:col-span-1"><dt class="text-ink-faint">Reference to verify</dt><dd class="mt-0.5 break-all font-mono text-white"><?= e($order['payment_ref']) ?></dd></div>
                <div><dt class="text-ink-faint">Order total</dt><dd class="mt-0.5 font-semibold text-white"><?= e(money($order['total'])) ?></dd></div>
                <div><dt class="text-ink-faint">Sender name</dt><dd class="mt-0.5 break-words text-white"><?= e($order['payer_name'] ?: '—') ?></dd></div>
                <div><dt class="text-ink-faint">Sender number</dt><dd class="mt-0.5 break-all font-mono text-white"><?= e($order['payer_account'] ?: '—') ?></dd></div>
                <div><dt class="text-ink-faint">Amount sent</dt><dd class="mt-0.5 font-semibold <?= $order['amount_paid'] !== null && (float)$order['amount_paid'] + 0.001 < (float)$order['total'] ? 'text-danger' : 'text-white' ?>"><?= $order['amount_paid'] !== null ? e(money($order['amount_paid'])) : '—' ?></dd></div>
            </dl>
            <?php if ($order['amount_paid'] !== null && (float)$order['amount_paid'] + 0.001 < (float)$order['total']): ?>
                <p class="alert alert-warning mt-4"><?= icon('alert', 'w-5 h-5 shrink-0') ?><span>The amount sent is lower than the order total. Check the receipt before marking it paid.</span></p>
            <?php endif; ?>
            <?php if ($order['verified_at']): ?>
                <p class="mt-4 text-xs text-ink-faint">Payment verified <?= e(format_date($order['verified_at'], true)) ?></p>
            <?php endif; ?>
        </section>

        <!-- Proof of payment (uploaded at checkout; served only through admin/receipt.php) -->
        <section class="panel panel-pad" aria-labelledby="receipt-title">
            <h2 id="receipt-title" class="font-semibold text-white">Proof of payment</h2>
            <?php if (!empty($order['receipt_path'])): $receiptUrl = url('admin/receipt.php?id=' . (int)$order['id']); ?>
                <p class="mt-1 text-sm text-ink-faint">Compare the reference number and amount with your <?= e(payment_label($order['payment_method'])) ?> history before marking the order paid.</p>
                <button type="button" class="group mt-4 block w-full overflow-hidden rounded-xl border border-white/15 bg-black/20 sm:w-72" data-dialog-open="receipt-dialog" aria-label="Enlarge payment screenshot">
                    <img src="<?= e($receiptUrl) ?>" alt="Customer's payment screenshot" class="max-h-80 w-full object-contain transition-transform duration-300 group-hover:scale-[1.02]" loading="lazy">
                </button>
                <dialog id="receipt-dialog" class="modal max-w-2xl" aria-labelledby="receipt-dialog-title">
                    <div class="flex items-center justify-between gap-4 border-b border-white/10 px-5 py-3">
                        <h3 id="receipt-dialog-title" class="font-semibold text-white">Payment screenshot · <?= e($order['order_no']) ?></h3>
                        <button type="button" class="dialog-close" data-dialog-close aria-label="Close"><?= icon('x', 'w-5 h-5') ?></button>
                    </div>
                    <div class="max-h-[80vh] overflow-auto p-4">
                        <img src="<?= e($receiptUrl) ?>" alt="Customer's payment screenshot, full size" class="mx-auto block max-w-full object-contain">
                    </div>
                    <div class="flex justify-end border-t border-white/10 px-5 py-3">
                        <a class="btn btn-secondary btn-sm" href="<?= e($receiptUrl) ?>" target="_blank" rel="noopener"><?= icon('external', 'w-4 h-4') ?> Open in new tab</a>
                    </div>
                </dialog>
            <?php else: ?>
                <p class="mt-2 text-sm text-ink-dim">No screenshot was uploaded for this order. Match the reference number with your account history.</p>
            <?php endif; ?>
        </section>

        <section class="panel panel-pad" aria-labelledby="items-title">
            <h2 id="items-title" class="font-semibold text-white">Items (<?= count($items) ?>)</h2>
            <ul class="mt-4 divide-y divide-white/5">
                <?php foreach ($items as $it): ?>
                    <li class="flex items-center gap-3 py-3">
                        <img src="<?= e(product_image_url($it)) ?>" alt="" width="64" height="48" class="h-12 w-16 shrink-0 rounded-lg object-cover" loading="lazy">
                        <div class="min-w-0 flex-1">
                            <a class="font-medium text-white hover:text-y2k-light" href="<?= e(url('admin/product-edit.php?id=' . (int)$it['product_id'])) ?>"><?= e($it['product_name']) ?></a>
                            <p class="text-xs text-ink-faint"><?= e($it['sku']) ?><?= $it['product_status'] !== 'active' ? ' · product is ' . e($it['product_status']) : '' ?><?= $it['file_path'] ? '' : ' · <span class="text-danger">no file uploaded</span>' ?></p>
                        </div>
                        <span class="text-sm text-white"><?= e(money($it['unit_price'])) ?></span>
                    </li>
                <?php endforeach; ?>
            </ul>
            <dl class="mt-2 space-y-1.5 border-t border-white/10 pt-4 text-sm">
                <div class="flex justify-between"><dt class="text-ink-dim">Subtotal</dt><dd class="text-white"><?= e(money($order['subtotal'])) ?></dd></div>
                <?php if ((float)$order['discount'] > 0): ?><div class="flex justify-between"><dt class="text-ink-dim">Discount</dt><dd class="text-white">−<?= e(money($order['discount'])) ?></dd></div><?php endif; ?>
                <div class="flex justify-between font-semibold"><dt class="text-white">Total</dt><dd class="text-white"><?= e(money($order['total'])) ?></dd></div>
            </dl>
            <p class="mt-3 text-xs text-ink-faint">Prices are snapshots from checkout. Later price changes don't affect this order.</p>
        </section>

        <?php if ($history): ?>
            <section class="panel panel-pad" aria-labelledby="hist-title">
                <h2 id="hist-title" class="font-semibold text-white">History</h2>
                <ul class="mt-3 space-y-2 text-sm">
                    <?php foreach ($history as $h): ?>
                        <li class="flex flex-wrap justify-between gap-2"><span class="text-ink-dim"><?= e($h['details']) ?> <span class="text-ink-faint">by <?= e($h['first_name']) ?></span></span><span class="text-xs text-ink-faint"><?= e(format_date($h['created_at'], true)) ?></span></li>
                    <?php endforeach; ?>
                </ul>
            </section>
        <?php endif; ?>
    </div>

    <aside class="space-y-6">
        <form method="post" class="panel panel-pad space-y-4" data-confirm="Update the status of <?= e($order['order_no']) ?>? The customer sees the change right away." data-confirm-label="Update order">
            <?= csrf_field() ?>
            <h2 class="font-semibold text-white">Update order</h2>
            <?php if ($order['status'] === 'pending'): ?>
                <p class="text-sm text-ink-dim">Check that a payment with reference <span class="font-mono text-white"><?= e($order['payment_ref']) ?></span> for <?= e(money($order['total'])) ?> arrived, then mark it paid to unlock the downloads.</p>
            <?php endif; ?>
            <div class="field">
                <label class="label" for="status">Status</label>
                <select class="select" id="status" name="status">
                    <option value="<?= e($order['status']) ?>" selected><?= e(ucfirst($order['status'])) ?> (current)</option>
                    <?php foreach ($next as $s): ?><option value="<?= e($s) ?>"><?= e(ucfirst($s)) ?></option><?php endforeach; ?>
                </select>
                <?php if (!$next): ?><p class="help">Refunded orders are final.</p><?php endif; ?>
            </div>
            <div class="field">
                <label class="label" for="admin_note">Note to the customer <span class="font-normal text-ink-faint">(optional)</span></label>
                <textarea class="textarea" id="admin_note" name="admin_note" rows="3" maxlength="500" placeholder="e.g. Payment received, thank you!"><?= e($order['admin_note'] ?? '') ?></textarea>
                <p class="help">Shown on the customer's order page.</p>
            </div>
            <button type="submit" class="btn btn-primary btn-block">Save</button>
        </form>

        <section class="panel panel-pad text-sm" aria-labelledby="cust-title">
            <h2 id="cust-title" class="font-semibold text-white">Customer</h2>
            <div class="mt-3 flex items-center gap-3">
                <span class="avatar h-10 w-10 text-sm" aria-hidden="true"><?= e(initials($order['first_name'] . ' ' . $order['last_name'])) ?></span>
                <div class="min-w-0">
                    <a class="font-medium text-white hover:text-y2k-light" href="<?= e(url('admin/user.php?id=' . (int)$order['user_id'])) ?>"><?= e($order['first_name'] . ' ' . $order['last_name']) ?></a>
                    <p class="truncate text-ink-faint"><?= e($order['email']) ?></p>
                </div>
            </div>
            <dl class="mt-4 space-y-1.5 text-ink-dim">
                <div class="flex justify-between"><dt>Orders</dt><dd class="text-white"><?= $customerOrders ?></dd></div>
                <div class="flex justify-between"><dt>Customer since</dt><dd class="text-white"><?= e(format_date($order['user_since'])) ?></dd></div>
                <div class="flex justify-between"><dt>Account</dt><dd><?= status_badge($order['user_status']) ?></dd></div>
            </dl>
            <a class="btn btn-secondary btn-sm btn-block mt-4" href="<?= e(url('admin/inquiries.php?q=' . urlencode($order['order_no']))) ?>"><?= icon('inbox', 'w-4 h-4') ?> Messages about this order</a>
        </section>
    </aside>
</div>
<?php admin_end(); ?>
