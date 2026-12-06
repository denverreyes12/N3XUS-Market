<?php
/**
 * GET api/product.php?slug=…  (or ?id=…)
 * One active product, used by the quick-view dialog.
 */
require dirname(__DIR__) . '/includes/bootstrap.php';
api_methods('GET');

$slug = (string)($_GET['slug'] ?? '');
$id = (int)($_GET['id'] ?? 0);

$product = null;
if ($slug !== '' && preg_match('/^[a-z0-9-]{1,140}$/', $slug)) {
    $product = find_product_by_slug($slug);
} elseif ($id > 0) {
    $product = find_product_by_id($id);
}
if (!$product) {
    json_response(false, 'Product not found.', null, 404);
}

$data = product_public_data($product);
$user = current_user();
$data['state'] = $user ? (user_product_states((int)$user['id'])[(int)$product['id']] ?? null) : null;
$data['file_size_label'] = $product['file_size'] ? format_bytes((int)$product['file_size']) : null;
json_response(true, 'OK', $data);
