<?php
/**
 * admin.php — shared layout + helpers for the admin panel.
 *
 * Every admin page starts like this (the order matters):
 *     require dirname(__DIR__) . '/includes/bootstrap.php';
 *     $admin = require_admin();            // guests → admin login, customers → 403
 *     require __DIR__ . '/includes/admin.php';
 *
 * This folder is blocked from the web by .htaccess; PHP includes it.
 */

if (!function_exists('require_admin') || !is_admin()) {
    http_response_code(403);
    exit('Forbidden');
}

/** Sidebar entries: file => [icon, label, badge-count query or null] */
function admin_nav(): array
{
    return [
        'index.php'      => ['chart', 'Dashboard', null],
        'orders.php'     => ['package', 'Orders', "SELECT COUNT(*) FROM orders WHERE status = 'pending'"],
        'reports.php'    => ['activity', 'Reports', null],
        'products.php'   => ['grid', 'Products', null],
        'categories.php' => ['tag', 'Categories', null],
        'users.php'      => ['users', 'Customers', null],
        'reviews.php'    => ['star', 'Reviews', null],
        'inquiries.php'  => ['inbox', 'Inquiries', "SELECT COUNT(*) FROM inquiries WHERE status = 'new'"],
        'team.php'       => ['user', 'Team', null],
        'activity.php'   => ['activity', 'Activity log', null],
        'settings.php'   => ['settings', 'Settings', null],
        'account.php'    => ['key', 'My account', null],
    ];
}

/** Prints <head>, the sidebar and the top bar. $active = file name of the sidebar item to highlight. */
function admin_start(string $title, string $active, string $actionsHtml = ''): void
{
    $admin = current_user();
    $pageTitle = $title . ' · Admin';
    $noIndex = true;
    $bodyClass = 'admin-body no-effects';
    require APP_ROOT . '/includes/head.php';
    ?>
<div class="admin-shell">
    <aside class="admin-sidebar" id="admin-sidebar" aria-label="Admin navigation">
        <div class="flex h-16 items-center justify-between border-b border-line px-5">
            <a href="<?= e(url('admin/index.php')) ?>" class="nav-brand text-xl"><?= e(APP_SHORT_NAME) ?></a>
            <span class="badge badge-info">Admin</span>
        </div>
        <nav class="flex-1 space-y-1 overflow-y-auto p-3">
            <?php foreach (admin_nav() as $file => [$ico, $label, $countSql]): $count = $countSql ? (int)q($countSql)->fetchColumn() : 0; ?>
                <a href="<?= e(url('admin/' . $file)) ?>" class="admin-link"<?= $active === $file ? ' aria-current="page"' : '' ?>>
                    <?= icon($ico, 'w-[18px] h-[18px] shrink-0') ?> <?= e($label) ?>
                    <?php if ($count > 0): ?><span class="count" aria-label="<?= $count ?> need attention"><?= $count ?></span><?php endif; ?>
                </a>
            <?php endforeach; ?>
        </nav>
        <div class="space-y-1 border-t border-line p-3">
            <a href="<?= e(url('index.php')) ?>" class="admin-link" target="_blank" rel="noopener"><?= icon('external', 'w-[18px] h-[18px]') ?> View store</a>
            <form method="post" action="<?= e(url('logout.php')) ?>">
                <?= csrf_field() ?>
                <button type="submit" class="admin-link w-full text-danger hover:text-danger"><?= icon('logout', 'w-[18px] h-[18px]') ?> Log out</button>
            </form>
        </div>
    </aside>
    <div class="admin-backdrop fixed inset-0 z-[39] hidden bg-black/60 lg:hidden" data-admin-backdrop></div>

    <div class="flex min-w-0 flex-col">
        <header class="sticky top-0 z-30 flex h-16 items-center gap-3 border-b border-line bg-void/85 px-4 backdrop-blur sm:px-6">
            <button type="button" class="btn btn-ghost btn-icon lg:hidden" data-admin-menu aria-controls="admin-sidebar" aria-expanded="false" aria-label="Open admin menu"><?= icon('menu', 'w-5 h-5') ?></button>
            <?php
            $adminParents = ['order.php' => 'orders.php', 'receipt.php' => 'orders.php', 'product-edit.php' => 'products.php', 'user.php' => 'users.php'];
            if (current_page() !== 'index.php'): ?>
                <a href="<?= e(url('admin/' . ($adminParents[current_page()] ?? 'index.php'))) ?>" class="back-btn" data-back><?= icon('arrow-left', 'w-4 h-4') ?> <span class="hidden sm:inline">Back</span></a>
            <?php endif; ?>
            <h1 class="min-w-0 flex-1 truncate text-lg font-semibold text-white"><?= e($title) ?></h1>
            <div class="flex items-center gap-2"><?= $actionsHtml ?></div>
            <?php $toggleClass = 'btn btn-ghost btn-icon'; require APP_ROOT . '/includes/partials/theme-toggle.php'; ?>
            <span class="hidden items-center gap-2 text-sm text-ink-dim md:flex"><span class="avatar h-8 w-8 text-xs" aria-hidden="true"><?= e(initials($admin['first_name'] . ' ' . $admin['last_name'])) ?></span><?= e($admin['first_name']) ?></span>
        </header>

        <div class="toast-region" id="toast-region" role="status" aria-live="polite">
            <?php foreach (take_flashes() as $f): ?>
                <div class="toast toast-<?= e($f['type']) ?>" data-toast>
                    <?= icon($f['type'] === 'error' ? 'alert' : ($f['type'] === 'success' ? 'check-circle' : 'info'), 'w-5 h-5 shrink-0 mt-0.5 ' . ($f['type'] === 'error' ? 'text-danger' : ($f['type'] === 'success' ? 'text-success' : 'text-y2k-light'))) ?>
                    <p class="flex-1"><?= e($f['message']) ?></p>
                    <button type="button" class="toast-close" data-toast-close aria-label="Dismiss message"><?= icon('x', 'w-4 h-4') ?></button>
                </div>
            <?php endforeach; ?>
        </div>

        <main id="main" class="flex-1 px-4 py-6 sm:px-6 lg:py-8">
    <?php
}

/** Closes the layout: confirm dialog + scripts. */
function admin_end(): void
{
    ?>
        </main>
    </div>
</div>
<dialog id="confirm-dialog" class="modal max-w-md" aria-labelledby="confirm-title">
    <div class="p-6">
        <h2 id="confirm-title" class="text-lg font-semibold text-white">Are you sure?</h2>
        <p class="mt-2 text-sm text-ink-dim" data-confirm-message></p>
        <div class="mt-6 flex justify-end gap-2">
            <button type="button" class="btn btn-secondary" data-dialog-close>Cancel</button>
            <button type="button" class="btn btn-danger" data-confirm-ok>Confirm</button>
        </div>
    </div>
</dialog>
<script src="<?= e(asset('assets/js/app.js')) ?>" defer></script>
<script src="<?= e(asset('assets/js/admin.js')) ?>" defer></script>
</body>
</html>
    <?php
}

/** Small "Back to …" link used above forms. */
function admin_back(string $file, string $label): string
{
    return '<a href="' . e(url('admin/' . $file)) . '" class="inline-flex items-center gap-1.5 text-sm text-ink-dim hover:text-white">' . icon('arrow-left', 'w-4 h-4') . ' ' . e($label) . '</a>';
}

/** <select> options from [value => label]. */
function options_html(array $options, string $selected): string
{
    $html = '';
    foreach ($options as $value => $label) {
        $html .= '<option value="' . e((string)$value) . '"' . ((string)$value === $selected ? ' selected' : '') . '>' . e($label) . '</option>';
    }
    return $html;
}

/** Revenue (paid + completed) and order counts per day for the last $days days. Used by the dashboard and admin/api/stats.php. */
function admin_sales_stats(int $days): array
{
    $rows = q("SELECT DATE(created_at) AS day,
                      COALESCE(SUM(CASE WHEN status IN ('paid','completed') THEN total END), 0) AS revenue,
                      COUNT(*) AS orders
               FROM orders
               WHERE created_at >= CURDATE() - INTERVAL " . ($days - 1) . " DAY
               GROUP BY DATE(created_at)")->fetchAll();
    $byDay = [];
    foreach ($rows as $r) {
        $byDay[$r['day']] = $r;
    }
    $series = [];
    for ($i = $days - 1; $i >= 0; $i--) {
        $d = date('Y-m-d', strtotime("-$i day"));
        $series[] = [
            'date'    => $d,
            'label'   => date('M j', strtotime($d)),
            'revenue' => round((float)($byDay[$d]['revenue'] ?? 0), 2),
            'orders'  => (int)($byDay[$d]['orders'] ?? 0),
        ];
    }
    $revenue = array_sum(array_column($series, 'revenue'));
    return [
        'days'          => $days,
        'series'        => $series,
        'revenue'       => $revenue,
        'revenue_label' => money($revenue),
        'orders'        => array_sum(array_column($series, 'orders')),
    ];
}

/** Which status an order may move to next (prevents e.g. un-refunding an order). */
function order_transitions(): array
{
    return [
        'pending'   => ['paid', 'completed', 'cancelled'],
        'paid'      => ['completed', 'refunded', 'cancelled'],
        'completed' => ['refunded'],
        'cancelled' => ['pending'],
        'refunded'  => [],
    ];
}

/** Changes an order's status (+ optional note). Returns [bool ok, string message]. Logged in activity_logs. */
function admin_set_order_status(int $orderId, string $status, ?string $note = null): array
{
    $order = q('SELECT id, order_no, status FROM orders WHERE id = ?', [$orderId])->fetch();
    if (!$order) {
        return [false, 'Order not found.'];
    }
    if ($status === $order['status']) {
        if ($note !== null) {
            q('UPDATE orders SET admin_note = ? WHERE id = ?', [$note !== '' ? $note : null, $orderId]);
            log_activity('note', 'order', $orderId, $order['order_no']);
            return [true, 'Note saved for ' . $order['order_no'] . '.'];
        }
        return [true, $order['order_no'] . ' is already ' . $status . '.'];
    }
    if (!in_array($status, order_transitions()[$order['status']] ?? [], true)) {
        return [false, 'A ' . $order['status'] . ' order can\'t be changed to ' . $status . '.'];
    }
    if ($note !== null) {
        q('UPDATE orders SET status = ?, admin_note = ? WHERE id = ?', [$status, $note !== '' ? $note : null, $orderId]);
    } else {
        q('UPDATE orders SET status = ? WHERE id = ?', [$status, $orderId]);
    }
    if ($status === 'paid') {
        q('UPDATE orders SET verified_at = NOW() WHERE id = ? AND verified_at IS NULL', [$orderId]);
    }
    log_activity('status', 'order', $orderId, $order['order_no'] . ': ' . $order['status'] . ' → ' . $status);
    $messages = [
        'paid'      => 'Payment verified. The customer can download now.',
        'completed' => 'Order completed.',
        'cancelled' => 'Order cancelled. Downloads are locked.',
        'refunded'  => 'Order marked as refunded. Downloads are locked.',
        'pending'   => 'Order reopened as pending.',
    ];
    return [true, $order['order_no'] . ': ' . $messages[$status]];
}

// ---------------------------------------------------------------------------
// Uploads. Files are checked by their CONTENT (finfo), never by name or the
// browser's MIME type, and saved under a random name we choose.
// ---------------------------------------------------------------------------

/** Text for PHP's upload error codes. */
function upload_error_message(int $code): string
{
    return [
        UPLOAD_ERR_INI_SIZE   => 'The file is larger than the server allows.',
        UPLOAD_ERR_FORM_SIZE  => 'The file is too large.',
        UPLOAD_ERR_PARTIAL    => 'The upload was interrupted. Please try again.',
        UPLOAD_ERR_NO_TMP_DIR => 'Server error: no temp folder.',
        UPLOAD_ERR_CANT_WRITE => 'Server error: could not save the file.',
        UPLOAD_ERR_EXTENSION  => 'Upload blocked by the server.',
    ][$code] ?? 'Upload failed.';
}

/**
 * Validates and stores an uploaded image (JPG, PNG or WebP, max MAX_IMAGE_BYTES).
 * Returns [path relative to site root or null, error or null]. No file chosen → [null, null].
 */
function store_uploaded_image(string $field, string $folder): array
{
    $f = $_FILES[$field] ?? null;
    if (!$f || ($f['error'] ?? UPLOAD_ERR_NO_FILE) === UPLOAD_ERR_NO_FILE) {
        return [null, null];
    }
    if ($f['error'] !== UPLOAD_ERR_OK) {
        return [null, upload_error_message((int)$f['error'])];
    }
    if ($f['size'] > MAX_IMAGE_BYTES) {
        return [null, 'Images must be ' . format_bytes(MAX_IMAGE_BYTES) . ' or smaller.'];
    }
    $mime = (new finfo(FILEINFO_MIME_TYPE))->file($f['tmp_name']);
    $ext = ['image/jpeg' => 'jpg', 'image/png' => 'png', 'image/webp' => 'webp'][$mime] ?? null;
    if (!$ext || !@getimagesize($f['tmp_name'])) {
        return [null, 'Only JPG, PNG or WebP images are allowed.'];
    }
    [$w, $h] = getimagesize($f['tmp_name']);
    if ($w < 200 || $h < 150 || $w > 6000 || $h > 6000) {
        return [null, 'Image must be between 200×150 and 6000×6000 pixels.'];
    }
    $dir = APP_ROOT . '/uploads/' . $folder;
    if (!is_dir($dir) && !mkdir($dir, 0755, true)) {
        return [null, 'Server error: upload folder missing.'];
    }
    $name = date('Ymd') . '-' . bin2hex(random_bytes(8)) . '.' . $ext;
    if (!move_uploaded_file($f['tmp_name'], "$dir/$name")) {
        return [null, 'Server error: could not save the image.'];
    }
    return ["uploads/$folder/$name", null];
}

/**
 * Validates and stores a product .zip in storage/downloads/ (never web-accessible).
 * Returns [file name, size, error].
 */
function store_uploaded_zip(string $field, string $slug): array
{
    $f = $_FILES[$field] ?? null;
    if (!$f || ($f['error'] ?? UPLOAD_ERR_NO_FILE) === UPLOAD_ERR_NO_FILE) {
        return [null, 0, null];
    }
    if ($f['error'] !== UPLOAD_ERR_OK) {
        return [null, 0, upload_error_message((int)$f['error'])];
    }
    if ($f['size'] > MAX_PRODUCT_FILE_BYTES) {
        return [null, 0, 'Product files must be ' . format_bytes(MAX_PRODUCT_FILE_BYTES) . ' or smaller on this host.'];
    }
    $mime = (new finfo(FILEINFO_MIME_TYPE))->file($f['tmp_name']);
    $magic = (string)file_get_contents($f['tmp_name'], false, null, 0, 4);
    if (!in_array($mime, ['application/zip', 'application/x-zip-compressed', 'application/octet-stream'], true) || $magic !== "PK\x03\x04") {
        return [null, 0, 'The product file must be a .zip archive.'];
    }
    $name = preg_replace('/[^a-z0-9-]/', '', $slug) . '-' . bin2hex(random_bytes(4)) . '.zip';
    if (!move_uploaded_file($f['tmp_name'], APP_ROOT . '/storage/downloads/' . $name)) {
        return [null, 0, 'Server error: could not save the file.'];
    }
    return [$name, (int)$f['size'], null];
}

/** Deletes an image we uploaded (only paths inside uploads/; seed images in assets/ are never touched). */
function delete_upload(?string $relative): void
{
    if (!$relative || !str_starts_with($relative, 'uploads/')) {
        return;
    }
    $real = realpath(APP_ROOT . '/' . $relative);
    $base = realpath(APP_ROOT . '/uploads');
    if ($real && $base && str_starts_with($real, $base . DIRECTORY_SEPARATOR) && is_file($real)) {
        @unlink($real);
    }
}

/** Deletes a product file from storage/downloads/ (file name only, no folders allowed). */
function delete_product_file(?string $fileName): void
{
    if (!$fileName) {
        return;
    }
    $real = realpath(APP_ROOT . '/storage/downloads/' . basename($fileName));
    $base = realpath(APP_ROOT . '/storage/downloads');
    if ($real && $base && str_starts_with($real, $base . DIRECTORY_SEPARATOR) && is_file($real)) {
        @unlink($real);
    }
}
