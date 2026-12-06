<?php
/**
 * Admin → Inquiries (support inbox).
 *   inquiries.php          list with status filter + search
 *   inquiries.php?id=N     read one (marks "new" as "read"), reply, change status, delete
 * Replies show up in the customer's Account → Support messages.
 */
require dirname(__DIR__) . '/includes/bootstrap.php';
$admin = require_admin();
require __DIR__ . '/includes/admin.php';

$id = input_int('id');
$errors = [];

if (is_post()) {
    csrf_verify('admin/inquiries.php' . ($id ? '?id=' . $id : ''));
    $inq = q('SELECT * FROM inquiries WHERE id = ?', [$id])->fetch();
    if (!$inq) {
        flash('error', 'Message not found.');
        redirect('admin/inquiries.php');
    }
    switch (input('action')) {
        case 'reply':
            $errors = validate($_POST, ['reply' => 'required|min:5|max:3000'], ['reply' => 'Reply']);
            if (!$errors) {
                q("UPDATE inquiries SET admin_reply = ?, replied_at = NOW(), status = 'resolved' WHERE id = ?", [input('reply'), $id]);
                log_activity('reply', 'inquiry', $id, $inq['subject']);
                flash('success', $inq['user_id'] ? 'Reply saved. The customer sees it under Account → Support messages.' : 'Reply saved. This was a guest, so also email them at ' . $inq['email'] . '.');
                redirect('admin/inquiries.php?id=' . $id);
            }
            break;
        case 'status':
            $status = input('status');
            if (in_array($status, ['new', 'read', 'resolved'], true)) {
                q('UPDATE inquiries SET status = ? WHERE id = ?', [$status, $id]);
                log_activity('status', 'inquiry', $id, $inq['subject'] . ' → ' . $status);
                flash('success', 'Marked as ' . $status . '.');
            }
            redirect('admin/inquiries.php?id=' . $id);
            break;
        case 'delete':
            q('DELETE FROM inquiries WHERE id = ?', [$id]);
            log_activity('delete', 'inquiry', $id, $inq['subject'] . ' from ' . $inq['email']);
            flash('success', 'Message deleted.');
            redirect('admin/inquiries.php');
            break;
    }
}

if ($id) {
    $inq = q('SELECT i.*, u.first_name, u.last_name FROM inquiries i LEFT JOIN users u ON u.id = i.user_id WHERE i.id = ?', [$id])->fetch();
    if (!$inq) {
        flash('error', 'Message not found.');
        redirect('admin/inquiries.php');
    }
    if ($inq['status'] === 'new') {
        q("UPDATE inquiries SET status = 'read' WHERE id = ?", [$id]);
        $inq['status'] = 'read';
    }
    $order = $inq['order_no'] ? q('SELECT id, status FROM orders WHERE order_no = ?', [$inq['order_no']])->fetch() : null;

    admin_start('Message', 'inquiries.php');
    ?>
    <?= admin_back('inquiries.php', 'Inbox') ?>
    <div class="mt-4 grid grid-cols-1 gap-6 xl:grid-cols-[minmax(0,1fr)_320px] xl:items-start">
        <div class="space-y-6">
            <article class="panel panel-pad">
                <div class="flex flex-wrap items-start justify-between gap-3">
                    <h2 class="break-words text-lg font-semibold text-white"><?= e($inq['subject']) ?></h2>
                    <?= status_badge($inq['status']) ?>
                </div>
                <p class="mt-1 text-sm text-ink-faint">
                    From <?= e($inq['name']) ?> &lt;<a class="hover:text-white" href="mailto:<?= e($inq['email']) ?>"><?= e($inq['email']) ?></a>&gt;
                    · <?= e(format_date($inq['created_at'], true)) ?>
                    · <?= $inq['user_id'] ? '<a class="link" href="' . e(url('admin/user.php?id=' . (int)$inq['user_id'])) . '">Customer account</a>' : 'Guest' ?>
                </p>
                <p class="mt-5 whitespace-pre-line break-words leading-relaxed text-ink"><?= e($inq['message']) ?></p>
            </article>

            <form method="post" class="panel panel-pad space-y-4" novalidate>
                <?= csrf_field() ?><input type="hidden" name="action" value="reply">
                <h2 class="font-semibold text-white"><?= $inq['admin_reply'] ? 'Your reply (sent ' . e(format_date($inq['replied_at'], true)) . ')' : 'Reply' ?></h2>
                <div class="field">
                    <label class="sr-only" for="reply">Reply</label>
                    <textarea class="textarea" id="reply" name="reply" rows="6" maxlength="3000" data-counter="reply-count" placeholder="Hi <?= e(strtok($inq['name'], ' ')) ?>, …"<?= field_aria($errors, 'reply') ?>><?= e(input('reply') ?: ($inq['admin_reply'] ?? '')) ?></textarea>
                    <div class="flex justify-between gap-3"><?= field_error($errors, 'reply') ?: '<p class="help">Saving a reply marks the message as resolved.</p>' ?><p class="help" id="reply-count"></p></div>
                </div>
                <button type="submit" class="btn btn-primary"><?= icon('mail', 'w-4 h-4') ?> <?= $inq['admin_reply'] ? 'Update reply' : 'Send reply' ?></button>
            </form>
        </div>

        <aside class="panel panel-pad space-y-4 text-sm">
            <?php if ($inq['order_no']): ?>
                <div>
                    <p class="text-ink-faint">Order</p>
                    <?php if ($order): ?>
                        <a class="font-mono text-white hover:text-y2k-light" href="<?= e(url('admin/order.php?id=' . (int)$order['id'])) ?>"><?= e($inq['order_no']) ?></a> <?= status_badge($order['status']) ?>
                    <?php else: ?>
                        <p class="font-mono text-white"><?= e($inq['order_no']) ?> <span class="font-sans text-xs text-danger">(not found)</span></p>
                    <?php endif; ?>
                </div>
            <?php endif; ?>
            <form method="post" class="space-y-2">
                <?= csrf_field() ?><input type="hidden" name="action" value="status">
                <label class="label" for="status">Status</label>
                <div class="flex gap-2">
                    <select class="select flex-1" id="status" name="status"><?= options_html(['new' => 'New', 'read' => 'Read', 'resolved' => 'Resolved'], $inq['status']) ?></select>
                    <button type="submit" class="btn btn-secondary">Set</button>
                </div>
            </form>
            <div class="divider"></div>
            <form method="post" data-confirm="Delete this message permanently?" data-confirm-label="Delete">
                <?= csrf_field() ?><input type="hidden" name="action" value="delete">
                <button type="submit" class="btn btn-ghost btn-block text-danger"><?= icon('trash', 'w-4 h-4') ?> Delete message</button>
            </form>
        </aside>
    </div>
    <?php
    admin_end();
    exit;
}

$filters = [
    'status' => in_array(input('status'), ['new', 'read', 'resolved'], true) ? input('status') : '',
    'q'      => mb_substr(input('q'), 0, 80),
];
$where = ['1 = 1'];
$params = [];
if ($filters['status']) {
    $where[] = 'status = ?';
    $params[] = $filters['status'];
}
if ($filters['q'] !== '') {
    $where[] = '(subject LIKE ? OR email LIKE ? OR name LIKE ? OR order_no LIKE ?)';
    $like = like_escape($filters['q']);
    array_push($params, $like, $like, $like, $like);
}
$whereSql = implode(' AND ', $where);
$total = (int)q("SELECT COUNT(*) FROM inquiries WHERE $whereSql", $params)->fetchColumn();
[$page, $perPage, $offset, $pages] = paginate($total, ADMIN_PER_PAGE, input_int('page', 1));
$rows = q("SELECT * FROM inquiries WHERE $whereSql ORDER BY FIELD(status, 'new', 'read', 'resolved'), created_at DESC LIMIT $perPage OFFSET $offset", $params)->fetchAll();
$counts = q('SELECT status, COUNT(*) FROM inquiries GROUP BY status')->fetchAll(PDO::FETCH_KEY_PAIR);

admin_start('Inquiries', 'inquiries.php');
?>
<nav class="flex flex-wrap gap-2" aria-label="Message status">
    <?php foreach (['' => 'All', 'new' => 'New', 'read' => 'Read', 'resolved' => 'Resolved'] as $k => $label): ?>
        <a href="<?= e(url('admin/inquiries.php' . ($k ? '?status=' . $k : ''))) ?>" class="chip" aria-current="<?= $filters['status'] === $k ? 'true' : 'false' ?>"><?= e($label) ?> <span class="count"><?= $k ? (int)($counts[$k] ?? 0) : array_sum($counts) ?></span></a>
    <?php endforeach; ?>
</nav>
<form method="get" class="mt-4 flex flex-wrap items-end gap-3" role="search">
    <input type="hidden" name="status" value="<?= e($filters['status']) ?>">
    <div class="field min-w-[220px] flex-1"><label class="label" for="q">Search</label><input class="input" type="search" id="q" name="q" value="<?= e($filters['q']) ?>" placeholder="Subject, name, email or order no"></div>
    <button class="btn btn-secondary" type="submit"><?= icon('search', 'w-4 h-4') ?> Search</button>
</form>

<?php if (!$rows): ?>
    <div class="empty-state mt-6"><?= icon('inbox', 'w-8 h-8 text-ink-faint') ?><h2>Inbox zero</h2><p>No messages match.</p></div>
<?php else: ?>
    <ul class="mt-6 space-y-2">
        <?php foreach ($rows as $r): ?>
            <li>
                <a href="<?= e(url('admin/inquiries.php?id=' . (int)$r['id'])) ?>" class="panel flex flex-wrap items-center gap-x-4 gap-y-1 p-4 transition-colors hover:border-white/20 <?= $r['status'] === 'new' ? 'border-l-2 border-l-info' : '' ?>">
                    <div class="min-w-0 flex-1 basis-64">
                        <p class="truncate <?= $r['status'] === 'new' ? 'font-semibold text-white' : 'text-ink' ?>"><?= e($r['subject']) ?></p>
                        <p class="truncate text-xs text-ink-faint"><?= e($r['name']) ?> · <?= e(str_limit($r['message'], 90)) ?></p>
                    </div>
                    <?php if ($r['order_no']): ?><span class="font-mono text-xs text-ink-dim"><?= e($r['order_no']) ?></span><?php endif; ?>
                    <span class="text-xs text-ink-faint"><?= e(format_date($r['created_at'], true)) ?></span>
                    <?= status_badge($r['status']) ?>
                </a>
            </li>
        <?php endforeach; ?>
    </ul>
    <div class="mt-6"><?= pagination_html($page, $pages, 'admin/inquiries.php', $filters, 'Inbox pages') ?></div>
<?php endif; ?>
<?php admin_end(); ?>
