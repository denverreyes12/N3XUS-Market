<?php
/**
 * Secure download: download.php?item=<order_items.id>
 *
 * The files live in storage/downloads/, which the web server refuses to serve
 * directly (.htaccess "Require all denied"). PHP streams the file only when:
 *   - the visitor is logged in,
 *   - the order item belongs to THEIR order,
 *   - that order is paid or completed,
 *   - the resolved file path is really inside storage/downloads/ (no ../ tricks).
 */
require __DIR__ . '/includes/bootstrap.php';

$user = require_login();
$itemId = input_int('item');

$row = $itemId > 0 ? q("SELECT oi.id, oi.product_id, p.name, p.slug, p.file_path, o.order_no, o.status
                        FROM order_items oi
                        JOIN orders o   ON o.id = oi.order_id
                        JOIN products p ON p.id = oi.product_id
                        WHERE oi.id = ? AND o.user_id = ?", [$itemId, $user['id']])->fetch() : null;

if (!$row) {
    http_response_code(404);
    flash('error', 'Download not found.');
    redirect('orders.php');
}
if (!in_array($row['status'], ['paid', 'completed'], true)) {
    http_response_code(403);
    flash('error', 'This download unlocks after your payment for ' . $row['order_no'] . ' is verified.');
    redirect('orders.php?no=' . urlencode($row['order_no']));
}

$baseDir = realpath(APP_ROOT . '/storage/downloads');
$file = $row['file_path'] ? realpath($baseDir . DIRECTORY_SEPARATOR . basename($row['file_path'])) : false;
if (!$baseDir || !$file || !str_starts_with($file, $baseDir . DIRECTORY_SEPARATOR) || !is_file($file) || !is_readable($file)) {
    error_log('Download missing for product ' . $row['product_id'] . ': ' . $row['file_path']);
    flash('error', 'The file for ' . $row['name'] . ' is temporarily unavailable. Please contact support.');
    redirect('orders.php?no=' . urlencode($row['order_no']));
}

q('UPDATE products SET downloads_count = downloads_count + 1 WHERE id = ?', [$row['product_id']]);
// First download of this item unlocks rating it; an order whose items are all
// downloaded and rated becomes "completed".
q('UPDATE order_items SET downloaded_at = NOW() WHERE id = ? AND downloaded_at IS NULL', [$row['id']]);
complete_finished_orders((int)$user['id']);

$ext = strtolower(pathinfo($file, PATHINFO_EXTENSION)) ?: 'zip';
$downloadName = preg_replace('/[^a-z0-9-]/', '', $row['slug']) . '.' . preg_replace('/[^a-z0-9]/', '', $ext);

// Stop any output buffering so large files stream instead of filling memory.
while (ob_get_level() > 0) {
    ob_end_clean();
}
session_write_close(); // don't lock the session while the file downloads

header('Content-Type: application/octet-stream');
header('Content-Disposition: attachment; filename="' . $downloadName . '"');
header('Content-Length: ' . filesize($file));
header('Cache-Control: private, no-store');
header('X-Content-Type-Options: nosniff');
readfile($file);
exit;
