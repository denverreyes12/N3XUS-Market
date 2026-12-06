<?php
/**
 * Admin → Activity log: who changed what, and when (read-only audit trail).
 */
require dirname(__DIR__) . '/includes/bootstrap.php';
$admin = require_admin();
require __DIR__ . '/includes/admin.php';

$entities = q('SELECT DISTINCT entity FROM activity_logs ORDER BY entity')->fetchAll(PDO::FETCH_COLUMN);
$admins = q("SELECT id, CONCAT(first_name, ' ', last_name) AS name FROM users WHERE id IN (SELECT DISTINCT admin_id FROM activity_logs) ORDER BY first_name")->fetchAll(PDO::FETCH_KEY_PAIR);
$filters = [
    'entity'   => in_array(input('entity'), $entities, true) ? input('entity') : '',
    'admin_id' => array_key_exists(input_int('admin_id'), $admins) ? (string)input_int('admin_id') : '',
];
$where = ['1 = 1'];
$params = [];
if ($filters['entity']) { $where[] = 'a.entity = ?'; $params[] = $filters['entity']; }
if ($filters['admin_id']) { $where[] = 'a.admin_id = ?'; $params[] = (int)$filters['admin_id']; }
$whereSql = implode(' AND ', $where);
$total = (int)q("SELECT COUNT(*) FROM activity_logs a WHERE $whereSql", $params)->fetchColumn();
[$page, $perPage, $offset, $pages] = paginate($total, 25, input_int('page', 1));
$logs = q("SELECT a.*, u.first_name, u.last_name FROM activity_logs a JOIN users u ON u.id = a.admin_id
           WHERE $whereSql ORDER BY a.created_at DESC, a.id DESC LIMIT $perPage OFFSET $offset", $params)->fetchAll();

/** Link to the changed thing, when it still exists. */
function activity_link(array $log): ?string
{
    if (!$log['entity_id']) {
        return null;
    }
    $map = ['order' => 'admin/order.php?id=', 'product' => 'admin/product-edit.php?id=', 'user' => 'admin/user.php?id=', 'inquiry' => 'admin/inquiries.php?id=', 'team' => 'admin/team.php?edit=', 'category' => 'admin/categories.php?edit='];
    return isset($map[$log['entity']]) && $log['action'] !== 'delete' ? url($map[$log['entity']] . (int)$log['entity_id']) : null;
}

admin_start('Activity log', 'activity.php');
?>
<form method="get" class="flex flex-wrap items-end gap-3" data-auto-submit>
    <div class="field"><label class="label" for="entity">Type</label><select class="select" id="entity" name="entity"><option value="">Everything</option><?= options_html(array_combine($entities, array_map('ucfirst', $entities)) ?: [], $filters['entity']) ?></select></div>
    <div class="field"><label class="label" for="admin_id">Admin</label><select class="select" id="admin_id" name="admin_id"><option value="">All admins</option><?= options_html($admins, $filters['admin_id']) ?></select></div>
    <button class="btn btn-secondary" type="submit"><?= icon('filter', 'w-4 h-4') ?> Filter</button>
</form>

<p class="mt-5 text-sm text-ink-dim"><?= $total ?> entr<?= $total === 1 ? 'y' : 'ies' ?></p>
<?php if (!$logs): ?>
    <div class="empty-state mt-3"><?= icon('activity', 'w-8 h-8 text-ink-faint') ?><h2>Nothing logged yet</h2></div>
<?php else: ?>
    <div class="table-wrap mt-3">
        <table class="table table-cards">
            <thead><tr><th scope="col">When</th><th scope="col">Admin</th><th scope="col">Action</th><th scope="col">Details</th></tr></thead>
            <tbody>
                <?php foreach ($logs as $l): $link = activity_link($l); ?>
                    <tr>
                        <td class="cell-main whitespace-nowrap text-ink-faint"><?= e(format_date($l['created_at'], true)) ?></td>
                        <td data-label="Admin"><?= e($l['first_name'] . ' ' . $l['last_name']) ?></td>
                        <td data-label="Action"><span class="badge badge-muted"><?= e($l['entity']) ?> · <?= e($l['action']) ?></span></td>
                        <td data-label="Details" class="break-words"><?= $link ? '<a class="hover:text-white" href="' . e($link) . '">' . e($l['details'] ?: '#' . $l['entity_id']) . '</a>' : e($l['details'] ?? '') ?></td>
                    </tr>
                <?php endforeach; ?>
            </tbody>
        </table>
    </div>
    <div class="mt-6"><?= pagination_html($page, $pages, 'admin/activity.php', $filters, 'Log pages') ?></div>
<?php endif; ?>
<?php admin_end(); ?>
