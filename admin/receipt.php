
<?php
/**
 * Admin-only payment receipt viewer.
 */
require dirname(__DIR__) . '/includes/bootstrap.php';

require_admin();

$id = input_int('id');

$order = q(
    'SELECT receipt_path FROM orders WHERE id = ?',
    [$id]
)->fetch();

if (!$order || empty($order['receipt_path'])) {
    http_response_code(404);
    exit('Receipt not found.');
}

$relativePath = str_replace('\\', '/', $order['receipt_path']);

// Only allow files inside the payment-receipts directory.
if (
    !preg_match(
        '#^storage/payment-receipts/[a-f0-9]{40}\.(jpg|jpeg|png|webp)$#i',
        $relativePath
    )
) {
    http_response_code(404);
    exit('Receipt not found.');
}

$baseDir = realpath(APP_ROOT . '/storage/payment-receipts');
$file = realpath(APP_ROOT . '/' . $relativePath);


if (
    !$baseDir ||
    !$file ||
    !str_starts_with($file, $baseDir . DIRECTORY_SEPARATOR) ||
    !is_file($file) ||
    !is_readable($file)
) {
    http_response_code(404);
    exit('Receipt not found.');
}

$finfo = new finfo(FILEINFO_MIME_TYPE);
$mime = $finfo->file($file);

$allowedTypes = [
    'image/jpeg',
    'image/png',
    'image/webp',
];

if (!in_array($mime, $allowedTypes, true)) {
    http_response_code(415);
    exit('Unsupported receipt format.');
}

// Clear any buffered output before streaming binary image data.
while (ob_get_level() > 0) {
    ob_end_clean();
}

$extension = match ($mime) {
    'image/jpeg' => 'jpg',
    'image/png'  => 'png',
    'image/webp' => 'webp',
};

header('Content-Type: ' . $mime);
header('Content-Length: ' . filesize($file));
header('Content-Disposition: inline; filename="payment-receipt.' . $extension . '"');
header('X-Content-Type-Options: nosniff');
header('Cache-Control: private, no-store');

readfile($file);
exit;