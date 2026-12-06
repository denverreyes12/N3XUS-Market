<?php
/**
 * Admin → Customers → one account (user.php?id=N).
 * Actions: suspend / reactivate, change role, generate a one-time password reset code,
 * delete (only accounts without orders). Admins can't demote, suspend or delete themselves.
 */
require dirname(__DIR__) . '/includes/bootstrap.php';
$admin = require_admin();
require __DIR__ . '/includes/admin.php';

$id = input_int('id');
$user = q('SELECT * FROM users WHERE id = ?', [$id])->fetch();
if (!$user) {
    flash('error', 'Account not found.');
    redirect('admin/users.php');
}
$isSelf = (int)$user['id'] === (int)$admin['id'];
$orderCount = (int)q('SELECT COUNT(*) FROM orders WHERE user_id = ?', [$id])->fetchColumn();
$resetCode = null;

if (is_post()) {
    csrf_verify('admin/user.php?id=' . $id);
    $action = input('action');
    $name = $user['first_name'] . ' ' . $user['last_name'];

    if ($isSelf && in_array($action, ['status', 'role', 'delete'], true)) {
        flash('error', 'You can\'t change your own role or status, or delete yourself. Ask another admin.');
        redirect('admin/user.php?id=' . $id);
    }
    switch ($action) {
        case 'status':
            $new = $user['status'] === 'active' ? 'suspended' : 'active';
            q('UPDATE users SET status = ? WHERE id = ?', [$new, $id]);
            if ($new === 'suspended') {
                q('UPDATE password_resets SET used_at = NOW() WHERE user_id = ? AND used_at IS NULL', [$id]);
            }
            log_activity($new === 'suspended' ? 'suspend' : 'activate', 'user', $id, $name);
            flash('success', $name . ($new === 'suspended' ? ' was suspended and is logged out on their next click.' : ' can log in again.'));
            break;
        case 'role':
            $new = $user['role'] === 'admin' ? 'customer' : 'admin';
            q('UPDATE users SET role = ? WHERE id = ?', [$new, $id]);
            log_activity('role', 'user', $id, $name . ' → ' . $new);
            flash('success', $name . ' is now ' . ($new === 'admin' ? 'an admin' : 'a customer') . '.');
            break;
        case 'reset':
            $resetCode = create_reset_token($id, ADMIN_RESET_TOKEN_HOURS * 60, 'admin');
            log_activity('reset_code', 'user', $id, 'Reset code generated for ' . $name);
            // Shown once on this page (not stored in plain text, not redirected through the URL).
            break;
        case 'delete':
            if ($orderCount > 0) {
                flash('error', $name . ' has ' . $orderCount . ' order' . ($orderCount === 1 ? '' : 's') . ', so the account can\'t be deleted (order history must be kept). Suspend it instead.');
            } else {
                q('DELETE FROM users WHERE id = ?', [$id]);
                log_activity('delete', 'user', $id, $name . ' <' . $user['email'] . '>');
                flash('success', 'The account of ' . $name . ' was deleted.');
                redirect('admin/users.php');
            }
            break;
    }
    if ($action !== 'reset') {
        redirect('admin/user.php?id=' . $id);
    }
    $user = q('SELECT * FROM users WHERE id = ?', [$id])->fetch();
}

$orders = q('SELECT id, order_no, total, status, created_at FROM orders WHERE user_id = ? ORDER BY created_at DESC LIMIT 20', [$id])->fetchAll();
$spent = (float)q("SELECT COALESCE(SUM(total), 0) FROM orders WHERE user_id = ? AND status IN ('paid','completed')", [$id])->fetchColumn();
$reviews = (int)q('SELECT COUNT(*) FROM reviews WHERE user_id = ?', [$id])->fetchColumn();
$inquiries = (int)q('SELECT COUNT(*) FROM inquiries WHERE user_id = ?', [$id])->fetchColumn();
$openReset = q("SELECT expires_at, created_by FROM password_resets WHERE user_id = ? AND used_at IS NULL AND expires_at > NOW() ORDER BY id DESC LIMIT 1", [$id])->fetch();

admin_start($user['first_name'] . ' ' . $user['last_name'], 'users.php');
?>
<?= admin_back('users.php', 'All customers') ?>

<?php if ($resetCode): $resetLink = (IS_HTTPS ? 'https://' : 'http://') . ($_SERVER['HTTP_HOST'] ?? 'localhost') . url('reset-password.php?token=' . $resetCode); ?>
    <section class="alert alert-success mt-4 flex-col" role="status" aria-labelledby="code-title">
        <h2 id="code-title" class="font-semibold">Reset code created. Copy it now, it won't be shown again.</h2>
        <p>Valid for <?= ADMIN_RESET_TOKEN_HOURS ?> hours, works once. Send it to <?= e($user['email']) ?> privately after confirming it's really them.</p>
        <div class="mt-2 flex w-full flex-wrap gap-2">
            <input class="input min-w-0 flex-1 font-mono text-xs" id="reset-link" value="<?= e($resetLink) ?>" readonly aria-label="Reset link">
            <button type="button" class="btn btn-secondary btn-sm" data-copy="reset-link"><?= icon('file', 'w-4 h-4') ?> Copy link</button>
        </div>
        <p class="text-xs">Code only: <span class="select-all font-mono" id="reset-code"><?= e($resetCode) ?></span></p>
    </section>
<?php endif; ?>

<div class="mt-4 grid grid-cols-1 gap-6 xl:grid-cols-[minmax(0,1fr)_340px] xl:items-start">
    <div class="space-y-6">
        <section class="panel panel-pad">
            <div class="flex flex-wrap items-center gap-4">
                <span class="avatar h-14 w-14 text-lg" aria-hidden="true"><?= e(initials($user['first_name'] . ' ' . $user['last_name'])) ?></span>
                <div class="min-w-0 flex-1">
                    <p class="text-lg font-semibold text-white"><?= e($user['first_name'] . ' ' . $user['last_name']) ?><?= $isSelf ? ' <span class="text-sm font-normal text-ink-faint">(you)</span>' : '' ?></p>
                    <p class="truncate text-sm text-ink-dim"><?= e($user['email']) ?></p>
                </div>
                <div class="flex gap-2"><?= status_badge($user['role']) ?><?= status_badge($user['status']) ?></div>
            </div>
            <dl class="mt-5 grid grid-cols-1 gap-4 border-t border-white/10 pt-5 text-sm sm:grid-cols-4">
                <div><dt class="text-ink-faint">Joined</dt><dd class="mt-0.5 text-white"><?= e(format_date($user['created_at'])) ?></dd></div>
                <div><dt class="text-ink-faint">Last login</dt><dd class="mt-0.5 text-white"><?= e(format_date($user['last_login_at'], true)) ?></dd></div>
                <div><dt class="text-ink-faint">Spent</dt><dd class="mt-0.5 text-white"><?= e(money($spent)) ?></dd></div>
                <div><dt class="text-ink-faint">Reviews / messages</dt><dd class="mt-0.5 text-white"><?= $reviews ?> / <?= $inquiries ?></dd></div>
            </dl>
        </section>

        <section class="panel panel-pad" aria-labelledby="uo-title">
            <h2 id="uo-title" class="font-semibold text-white">Orders (<?= $orderCount ?>)</h2>
            <?php if (!$orders): ?>
                <p class="mt-3 text-sm text-ink-dim">No orders yet.</p>
            <?php else: ?>
                <ul class="mt-3 divide-y divide-white/5">
                    <?php foreach ($orders as $o): ?>
                        <li class="flex flex-wrap items-center gap-3 py-2.5 text-sm">
                            <a class="flex-1 font-mono text-white hover:text-y2k-light" href="<?= e(url('admin/order.php?id=' . (int)$o['id'])) ?>"><?= e($o['order_no']) ?></a>
                            <span class="text-ink-faint"><?= e(format_date($o['created_at'])) ?></span>
                            <span class="w-24 text-right text-white"><?= e(money($o['total'])) ?></span>
                            <?= status_badge($o['status']) ?>
                        </li>
                    <?php endforeach; ?>
                </ul>
            <?php endif; ?>
        </section>
    </div>

    <aside class="panel panel-pad space-y-5">
        <h2 class="font-semibold text-white">Actions</h2>

        <div>
            <form method="post">
                <?= csrf_field() ?><input type="hidden" name="action" value="reset">
                <button type="submit" class="btn btn-secondary btn-block"<?= $user['status'] !== 'active' ? ' disabled' : '' ?>><?= icon('key', 'w-4 h-4') ?> Generate reset code</button>
            </form>
            <p class="help mt-1.5"><?= $openReset ? 'A ' . e($openReset['created_by'] === 'admin' ? 'support' : 'self-service') . ' code is open until ' . e(format_date($openReset['expires_at'], true)) . '. A new one cancels it.' : 'For customers who forgot their password and security answer.' ?></p>
        </div>

        <?php if (!$isSelf): ?>
            <form method="post" data-confirm="<?= $user['status'] === 'active' ? 'Suspend ' . e($user['first_name']) . '? They will be logged out and can\'t log in until reactivated.' : 'Reactivate ' . e($user['first_name']) . '\'s account?' ?>" data-confirm-label="<?= $user['status'] === 'active' ? 'Suspend' : 'Reactivate' ?>">
                <?= csrf_field() ?><input type="hidden" name="action" value="status">
                <button type="submit" class="btn btn-block <?= $user['status'] === 'active' ? 'btn-secondary' : 'btn-primary' ?>"><?= icon($user['status'] === 'active' ? 'lock' : 'check', 'w-4 h-4') ?> <?= $user['status'] === 'active' ? 'Suspend account' : 'Reactivate account' ?></button>
            </form>
            <form method="post" data-confirm="<?= $user['role'] === 'admin' ? 'Remove admin access from ' . e($user['first_name']) . '?' : 'Give ' . e($user['first_name']) . ' FULL admin access (orders, products, customers)?' ?>" data-confirm-label="<?= $user['role'] === 'admin' ? 'Make customer' : 'Make admin' ?>">
                <?= csrf_field() ?><input type="hidden" name="action" value="role">
                <button type="submit" class="btn btn-secondary btn-block"><?= icon('shield', 'w-4 h-4') ?> <?= $user['role'] === 'admin' ? 'Make customer' : 'Make admin' ?></button>
            </form>
            <div class="divider"></div>
            <form method="post" data-confirm="Delete <?= e($user['first_name'] . ' ' . $user['last_name']) ?>'s account permanently? Their cart, wishlist and reviews are deleted too. This can't be undone." data-confirm-label="Delete account">
                <?= csrf_field() ?><input type="hidden" name="action" value="delete">
                <button type="submit" class="btn btn-danger btn-block"<?= $orderCount > 0 ? ' disabled aria-describedby="del-help"' : '' ?>><?= icon('trash', 'w-4 h-4') ?> Delete account</button>
            </form>
            <?php if ($orderCount > 0): ?><p class="help -mt-3" id="del-help">Accounts with orders can't be deleted. Suspend instead.</p><?php endif; ?>
        <?php else: ?>
            <p class="help">This is your own account. Role, status and deletion can only be changed by another admin.</p>
        <?php endif; ?>
    </aside>
</div>
<?php admin_end(); ?>
