<?php
/**
 * helpers.php — small functions used on almost every page.
 */

/**
 * e() = "escape". ALWAYS wrap user/database values with e() when printing HTML.
 * It turns <script> into &lt;script&gt; so injected code shows as text (prevents XSS).
 */
function e($value): string
{
    return htmlspecialchars((string)($value ?? ''), ENT_QUOTES | ENT_SUBSTITUTE, 'UTF-8');
}

/** Build a link inside the project, e.g. url('products.php?category=audio'). */
function url(string $path = ''): string
{
    return BASE_URL . ltrim($path, '/');
}

/** Link to a static file and add a version stamp so browsers re-download it after changes. */
function asset(string $path): string
{
    $file = APP_ROOT . '/' . ltrim($path, '/');
    $version = is_file($file) ? '?v=' . filemtime($file) : '';
    return url($path) . $version;
}

/** Send the browser to another page of this site and stop the script. */
function redirect(string $path): void
{
    // Only internal paths are allowed — this prevents "open redirect" attacks.
    header('Location: ' . url(ltrim(safe_internal_path($path), '/')));
    exit;
}

/**
 * Accepts things like "account.php" or "product.php?slug=x" and rejects
 * full URLs ("https://evil.com"), protocol-relative ("//evil.com") and "javascript:".
 */
function safe_internal_path(?string $path, string $fallback = 'index.php'): string
{
    $path = trim((string)$path);
    if ($path === '' || preg_match('~^(?:[a-z][a-z0-9+.-]*:|//|\\\\)~i', $path) || str_contains($path, "\n") || str_contains($path, "\r")) {
        return $fallback;
    }
    // Strip a leading BASE_URL if the caller passed a full site path.
    if (BASE_URL !== '/' && str_starts_with($path, BASE_URL)) {
        $path = substr($path, strlen(BASE_URL));
    }
    $path = ltrim($path, '/');
    return preg_match('~^[A-Za-z0-9_\-./?=&%#]+$~', $path) ? $path : $fallback;
}

function is_post(): bool
{
    return ($_SERVER['REQUEST_METHOD'] ?? 'GET') === 'POST';
}

/** Read a POST/GET value as a trimmed string ('' when missing — no "undefined index" warnings). */
function input(string $key, string $default = ''): string
{
    $value = $_POST[$key] ?? $_GET[$key] ?? $default;
    return is_string($value) ? trim($value) : $default;
}

function input_int(string $key, int $default = 0): int
{
    $value = $_POST[$key] ?? $_GET[$key] ?? null;
    return (is_string($value) && preg_match('/^-?\d+$/', trim($value))) ? (int)$value : $default;
}

/** Format money: 1499.5 → "₱1,499.50" */
function money($amount): string
{
    return STORE_CURRENCY_SYMBOL . number_format((float)$amount, 2);
}

/** "2026-12-06 14:30:00" → "Dec 6, 2026" (or with time) */
function format_date(?string $datetime, bool $withTime = false): string
{
    if (!$datetime) {
        return '—';
    }
    $ts = strtotime($datetime);
    return $withTime ? date('M j, Y · g:i A', $ts) : date('M j, Y', $ts);
}

function str_limit(string $text, int $max): string
{
    return mb_strlen($text) > $max ? rtrim(mb_substr($text, 0, $max - 1)) . '…' : $text;
}

/** "Brand Identity Starter Kit!" → "brand-identity-starter-kit" */
function slugify(string $text): string
{
    $text = strtolower(trim($text));
    $text = preg_replace('/[^a-z0-9]+/', '-', $text);
    return trim($text, '-') ?: 'item';
}

function initials(string $name): string
{
    $parts = preg_split('/\s+/', trim($name)) ?: [];
    $first = mb_substr($parts[0] ?? '?', 0, 1);
    $last = count($parts) > 1 ? mb_substr(end($parts), 0, 1) : '';
    return mb_strtoupper($first . $last);
}

function client_ip(): string
{
    // REMOTE_ADDR is the only value the client cannot fake; good enough for rate limiting.
    return substr((string)($_SERVER['REMOTE_ADDR'] ?? '0.0.0.0'), 0, 45);
}

/** True for calls to /api/ and /admin/api/ — used to answer errors in JSON. */
function is_api_request(): bool
{
    $script = str_replace('\\', '/', $_SERVER['SCRIPT_FILENAME'] ?? '');
    return str_contains($script, '/api/');
}

/** True when JavaScript (fetch) made the request rather than a normal form submit. */
function is_ajax(): bool
{
    return strtolower($_SERVER['HTTP_X_REQUESTED_WITH'] ?? '') === 'xmlhttprequest'
        || str_contains($_SERVER['HTTP_ACCEPT'] ?? '', 'application/json');
}

/** Standard JSON reply for every API: {"success", "message", "data"} + HTTP status code. */
function json_response(bool $success, string $message, $data = null, int $status = 200): void
{
    http_response_code($status);
    header('Content-Type: application/json; charset=utf-8');
    header('Cache-Control: no-store');
    echo json_encode(['success' => $success, 'message' => $message, 'data' => $data], JSON_UNESCAPED_UNICODE | JSON_UNESCAPED_SLASHES);
    exit;
}

/**
 * Pagination numbers. Returns [page, perPage, offset, totalPages].
 */
function paginate(int $total, int $perPage, int $page): array
{
    $totalPages = max(1, (int)ceil($total / $perPage));
    $page = min(max(1, $page), $totalPages);
    return [$page, $perPage, ($page - 1) * $perPage, $totalPages];
}

/** Current URL query string with some values replaced — used by pagination/sort links. */
function query_with(array $changes): string
{
    $params = array_merge($_GET, $changes);
    $params = array_filter($params, fn($v) => $v !== null && $v !== '');
    return $params ? '?' . http_build_query($params) : '?';
}

/** Name of the current script, e.g. "products.php" — used to highlight the active nav item. */
function current_page(): string
{
    return basename($_SERVER['SCRIPT_NAME'] ?? '');
}

/** Render an inline SVG icon from our small icon set (includes/icons.php). */
function icon(string $name, string $class = 'w-5 h-5'): string
{
    static $icons = null;
    if ($icons === null) {
        $icons = require APP_ROOT . '/includes/icons.php';
    }
    $path = $icons[$name] ?? $icons['dot'];
    return '<svg class="' . e($class) . '" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.75" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true" focusable="false">' . $path . '</svg>';
}

/** Write an entry to the admin audit trail (activity_logs table). */
function log_activity(string $action, string $entity, ?int $entityId = null, string $details = ''): void
{
    $admin = current_user();
    if (!$admin) {
        return;
    }
    q('INSERT INTO activity_logs (admin_id, action, entity, entity_id, details) VALUES (?, ?, ?, ?, ?)',
        [$admin['id'], $action, $entity, $entityId, mb_substr($details, 0, 500)]);
}

/** Read a store setting saved from the admin Settings page (with a default). */
function setting(string $key, string $default = ''): string
{
    static $cache = null;
    if ($cache === null) {
        $cache = [];
        foreach (q('SELECT setting_key, setting_value FROM settings')->fetchAll() as $row) {
            $cache[$row['setting_key']] = (string)$row['setting_value'];
        }
    }
    return $cache[$key] ?? $default;
}

/** Status → badge colour class (used on orders, inquiries, products, users). */
function status_badge(string $status): string
{
    $map = [
        'pending' => 'badge-warning', 'paid' => 'badge-info', 'completed' => 'badge-success',
        'cancelled' => 'badge-muted', 'refunded' => 'badge-danger',
        'active' => 'badge-success', 'draft' => 'badge-warning', 'archived' => 'badge-muted',
        'suspended' => 'badge-danger', 'new' => 'badge-info', 'read' => 'badge-warning', 'resolved' => 'badge-success',
        'visible' => 'badge-success', 'hidden' => 'badge-muted', 'admin' => 'badge-info', 'customer' => 'badge-muted',
    ];
    return '<span class="badge ' . ($map[$status] ?? 'badge-muted') . '">' . e(ucfirst($status)) . '</span>';
}

/**
 * Pagination links as HTML: ‹ 1 … 4 5 6 … 12 ›
 * $file + $params build each link (used by pages AND by the JSON API, so both match).
 */
function pagination_html(int $page, int $pages, string $file, array $params = [], string $label = 'Pagination'): string
{
    if ($pages <= 1) {
        return '';
    }
    $params = array_filter($params, fn($v) => $v !== null && $v !== '');
    $link = function (int $n) use ($file, $params): string {
        $p = $params;
        if ($n > 1) { $p['page'] = $n; } else { unset($p['page']); }
        return e(url($file . ($p ? '?' . http_build_query($p) : '')));
    };
    $html = '<nav class="pagination" aria-label="' . e($label) . '">';
    $html .= $page > 1
        ? '<a href="' . $link($page - 1) . '" aria-label="Previous page" rel="prev">‹</a>'
        : '<span aria-hidden="true" class="opacity-40">‹</span>';
    $shown = [];
    foreach ([1, $page - 1, $page, $page + 1, $pages] as $n) {
        if ($n >= 1 && $n <= $pages) { $shown[$n] = true; }
    }
    ksort($shown);
    $prev = 0;
    foreach (array_keys($shown) as $n) {
        if ($n - $prev > 1) {
            $html .= '<span aria-hidden="true" class="border-transparent">…</span>';
        }
        $html .= $n === $page
            ? '<span aria-current="page">' . $n . '</span>'
            : '<a href="' . $link($n) . '" aria-label="Page ' . $n . '">' . $n . '</a>';
        $prev = $n;
    }
    $html .= $page < $pages
        ? '<a href="' . $link($page + 1) . '" aria-label="Next page" rel="next">›</a>'
        : '<span aria-hidden="true" class="opacity-40">›</span>';
    return $html . '</nav>';
}

/** 1536000 → "1.5 MB" */
function format_bytes(int $bytes): string
{
    if ($bytes < 1024) {
        return $bytes . ' B';
    }
    $units = ['KB', 'MB', 'GB'];
    $value = $bytes / 1024;
    $i = 0;
    while ($value >= 1024 && $i < count($units) - 1) {
        $value /= 1024;
        $i++;
    }
    return rtrim(rtrim(number_format($value, 1), '0'), '.') . ' ' . $units[$i];
}

/**
 * Payment methods offered at checkout: key => [label, reference hint, reference regex].
 * Customers send the money to the store account shown at checkout (payment_accounts()),
 * then upload a screenshot of the transaction. An admin checks it and marks the order paid.
 */
function payment_methods(): array
{
    return [
        'gcash' => ['GCash', '13-digit GCash reference number', '/^\d{13}$/'],
        'maya'  => ['Maya', '12-character Maya reference (letters and numbers)', '/^[A-Za-z0-9]{12}$/'],
        'bank'  => ['Bank transfer', 'Bank transaction ID (8–20 letters/numbers)', '/^[A-Za-z0-9]{8,20}$/'],
    ];
}

/** Display name of a payment method, including ones no longer offered (old card orders). */
function payment_label(string $key): string
{
    $labels = ['card' => 'Credit / debit card'] + array_map(fn($m) => $m[0], payment_methods());
    return $labels[$key] ?? ucfirst($key);
}

/** The store's receiving accounts, edited in Admin → Settings: key => [account name, number, extra line]. */
function payment_accounts(): array
{
    return [
        'gcash' => [setting('pay_gcash_name', APP_NAME), setting('pay_gcash_number'), 'GCash'],
        'maya'  => [setting('pay_maya_name', APP_NAME), setting('pay_maya_number'), 'Maya'],
        'bank'  => [setting('pay_bank_account_name', APP_NAME), setting('pay_bank_account_number'), setting('pay_bank_name', 'Bank')],
    ];
}

/**
 * Validate an uploaded image (payment receipt). Returns [error|null, mime|null].
 * Checks the upload error code, the size, the REAL type (finfo, not the browser's claim)
 * and that the file actually decodes as an image.
 */
function check_image_upload(array $file, int $maxBytes = 5242880): array
{
    $types = ['image/jpeg', 'image/png', 'image/webp'];
    if (($file['error'] ?? UPLOAD_ERR_NO_FILE) === UPLOAD_ERR_NO_FILE) {
        return ['Upload a screenshot of your payment.', null];
    }
    if ($file['error'] === UPLOAD_ERR_INI_SIZE || $file['error'] === UPLOAD_ERR_FORM_SIZE || ($file['size'] ?? 0) > $maxBytes) {
        return ['The screenshot must be ' . format_bytes($maxBytes) . ' or smaller.', null];
    }
    if ($file['error'] !== UPLOAD_ERR_OK || !is_uploaded_file($file['tmp_name'])) {
        return ['The upload failed. Please try again.', null];
    }
    $mime = (new finfo(FILEINFO_MIME_TYPE))->file($file['tmp_name']);
    $info = @getimagesize($file['tmp_name']);
    if (!in_array($mime, $types, true) || !$info || ($info['mime'] ?? '') !== $mime) {
        return ['Upload a JPG, PNG or WebP image.', null];
    }
    return [null, $mime];
}

/**
 * Finish an API call that can also be reached by a plain HTML form (JavaScript off):
 *   fetch()     → JSON {"success","message","data"} with $status
 *   plain form  → flash message + redirect back to the form's "redirect" field
 */
function api_reply(bool $success, string $message, $data = null, int $status = 200, string $fallback = 'index.php'): void
{
    if (is_ajax() || $_SERVER['REQUEST_METHOD'] === 'GET') {
        json_response($success, $message, $data, $success ? 200 : $status);
    }
    flash($success ? 'success' : 'error', $message);
    redirect(safe_internal_path(input('redirect'), $fallback));
}

/** API entry check: allowed HTTP methods. */
function api_methods(string ...$allowed): void
{
    if (!in_array($_SERVER['REQUEST_METHOD'], $allowed, true)) {
        header('Allow: ' . implode(', ', $allowed));
        json_response(false, 'Method not allowed.', null, 405);
    }
}

/** Team member photo URL if the file exists, else null (→ the page shows an initials avatar). */
function team_photo_url(?string $photo): ?string
{
    if (!$photo || str_contains($photo, '..')) {
        return null;
    }
    return is_file(APP_ROOT . '/' . $photo) ? asset($photo) : null;
}

/**
 * Save an uploaded payment screenshot (already checked with check_image_upload) into the
 * private folder storage/payment-receipts/ under a random name.
 * Returns the relative path to store in orders.receipt_path, or null if it couldn't be saved.
 */
function store_payment_receipt(array $file, string $mime): ?string
{
    $dir = APP_ROOT . '/storage/payment-receipts';
    if (!is_dir($dir)) {
        @mkdir($dir, 0750, true);
    }
    if (!is_file($dir . '/.htaccess')) {
        @file_put_contents($dir . '/.htaccess', "Require all denied\n", LOCK_EX);
    }
    $ext = ['image/jpeg' => 'jpg', 'image/png' => 'png', 'image/webp' => 'webp'][$mime] ?? null;
    if (!$ext || !is_dir($dir)) {
        return null;
    }
    $name = bin2hex(random_bytes(20)) . '.' . $ext;
    return move_uploaded_file($file['tmp_name'], $dir . '/' . $name) ? 'storage/payment-receipts/' . $name : null;
}

/** Delete a stored payment screenshot (only paths inside storage/payment-receipts/). */
function delete_payment_receipt(?string $path): void
{
    if ($path && preg_match('#^storage/payment-receipts/[a-f0-9]{40}\.(jpg|png|webp)$#', $path) && is_file(APP_ROOT . '/' . $path)) {
        @unlink(APP_ROOT . '/' . $path);
    }
}

/**
 * Transparent-background version of a team photo for the 3D pop-out card on the
 * About page, or null when there is none. Looks for, in order:
 *   1. a transparent PNG with the same name (assets/img/team/member1.png), or the photo itself if it is one
 *   2. "<photo name>-cutout.webp" / "-cutout.png" next to the photo
 */
function team_cutout_url(?string $photo): ?string
{
    if (!$photo || str_contains($photo, '..') || !is_file(APP_ROOT . '/' . $photo)) {
        return null;
    }
    $base = preg_replace('/\.(jpe?g|png|webp)$/i', '', $photo);
    // 1. A transparent PNG with the same name (assets/img/team/member1.png next to member1.jpg),
    //    or the photo itself when it is a transparent PNG
    foreach (array_unique([$base . '.png', $photo]) as $png) {
        if (preg_match('/\.png$/i', $png) && is_file(APP_ROOT . '/' . $png)) {
            // PNG header: byte 25 is the colour type; 4 = grey + alpha, 6 = RGB + alpha
            $head = @file_get_contents(APP_ROOT . '/' . $png, false, null, 0, 26);
            if ($head !== false && strlen($head) === 26 && in_array(ord($head[25]), [4, 6], true)) {
                return asset($png);
            }
        }
    }
    // 2. A separate cut-out file
    foreach (['-cutout.webp', '-cutout.png'] as $suffix) {
        if (is_file(APP_ROOT . '/' . $base . $suffix)) {
            return asset($base . $suffix);
        }
    }
    return null;
}
