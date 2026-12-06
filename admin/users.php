<?php
/**
 * Admin → Customers (all accounts): search and filter by role/status.
 */
require dirname(__DIR__) . '/includes/bootstrap.php';
$admin = require_admin();
require __DIR__ . '/includes/admin.php';

$filters = [
    'q'      => mb_substr(input('q'), 0, 80),
    'role'   => in_array(input('role'), ['customer', 'admin'], true) ? input('role') : '',
    'status' => in_array(input('status'), ['active', 'suspended'], true) ? input('status') : '',
];
$where = ['1 = 1'];
$params = [];
if ($filters['q'] !== '') {
    $where[] = '(u.email LIKE ? OR CONCAT(u.first_name, \' \', u.last_name) LIKE ?)';
    $like = like_escape($filters['q']);
    array_push($params, $like, $like);
}
if ($filters['role']) {
    $where[] = 'u.role = ?';
    $params[] = $filters['role'];
}
if ($filters['status']) {
    $where[] = 'u.status = ?';
    $params[] = $filters['status'];
}
$whereSql = implode(' AND ', $where);
$total = (int)q("SELECT COUNT(*) FROM users u WHERE $whereSql", $params)->fetchColumn();
[$page, $perPage, $offset, $pages] = paginate($total, ADMIN_PER_PAGE, input_int('page', 1));
$users = q("SELECT u.*,
                   (SELECT COUNT(*) FROM orders o WHERE o.user_id = u.id) AS order_count,
                   (SELECT COALESCE(SUM(o.total), 0) FROM orders o WHERE o.user_id = u.id AND o.status IN ('paid','completed')) AS spent
            FROM users u WHERE $whereSql ORDER BY u.created_at DESC LIMIT $perPage OFFSET $offset", $params)->fetchAll();

admin_start('Customers', 'users.php');
?>
<form method="get" class="flex flex-wrap items-end gap-3" data-auto-submit role="search">
    <div class="field min-w-[220px] flex-1">
        <label class="label" for="q">Search</label>
        <input class="input" type="search" id="q" name="q" value="<?= e($filters['q']) ?>" placeholder="Name or email">
    </div>
    <div class="field"><label class="label" for="role">Role</label><select class="select" id="role" name="role"><?= options_html(['' => 'Everyone', 'customer' => 'Customers', 'admin' => 'Admins'], $filters['role']) ?></select></div>
    <div class="field"><label class="label" for="status">Status</label><select class="select" id="status" name="status"><?= options_html(['' => 'Any status', 'active' => 'Active', 'suspended' => 'Suspended'], $filters['status']) ?></select></div>
    <button class="btn btn-secondary" type="submit"><?= icon('filter', 'w-4 h-4') ?> Filter</button>
</form>

<p class="mt-5 text-sm text-ink-dim"><?= $total ?> account<?= $total === 1 ? '' : 's' ?></p>
<?php if (!$users): ?>
    <div class="empty-state mt-3"><?= icon('users', 'w-8 h-8 text-ink-faint') ?><h2>No accounts found</h2><p>Try another search.</p></div>
<?php else: ?>
    <div class="table-wrap mt-3">
        <table class="table table-cards">
            <thead><tr><th scope="col">Name</th><th scope="col">Role</th><th scope="col">Status</th><th scope="col" class="num">Orders</th><th scope="col" class="num">Spent</th><th scope="col">Joined</th><th scope="col"><span class="sr-only">Open</span></th></tr></thead>
            <tbody>
                <?php foreach ($users as $u): ?>
                    <tr>
                        <td class="cell-main">
                            <div class="flex items-center gap-3">
                                <span class="avatar h-9 w-9 shrink-0 text-xs" aria-hidden="true"><?= e(initials($u['first_name'] . ' ' . $u['last_name'])) ?></span>
                                <div class="min-w-0">
                                    <a class="font-medium text-white hover:text-y2k-light" href="<?= e(url('admin/user.php?id=' . (int)$u['id'])) ?>"><?= e($u['first_name'] . ' ' . $u['last_name']) ?></a><?= (int)$u['id'] === (int)$admin['id'] ? ' <span class="text-xs text-ink-faint">(you)</span>' : '' ?>
                                    <p class="max-w-[16rem] truncate text-xs text-ink-faint" title="<?= e($u['email']) ?>"><?= e($u['email']) ?></p>
                                </div>
                            </div>
                        </td>
                        <td data-label="Role"><?= status_badge($u['role']) ?></td>
                        <td data-label="Status"><?= status_badge($u['status']) ?></td>
                        <td data-label="Orders" class="num"><?= (int)$u['order_count'] ?></td>
                        <td data-label="Spent" class="num text-white"><?= e(money($u['spent'])) ?></td>
                        <td data-label="Joined"><?= e(format_date($u['created_at'])) ?></td>
                        <td data-label="Open"><a class="btn btn-ghost btn-icon btn-sm" href="<?= e(url('admin/user.php?id=' . (int)$u['id'])) ?>" aria-label="Open <?= e($u['first_name'] . ' ' . $u['last_name']) ?>"><?= icon('chevron-right', 'w-4 h-4') ?></a></td>
                    </tr>
                <?php endforeach; ?>
            </tbody>
        </table>
    </div>
    <div class="mt-6"><?= pagination_html($page, $pages, 'admin/users.php', $filters, 'Customer pages') ?></div>
<?php endif; ?>
<?php admin_end(); ?>
