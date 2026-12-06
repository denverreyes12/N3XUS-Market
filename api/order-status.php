<?php
/**
 * GET api/order-status.php?order_no=N3-2026-000042
 * Status of ONE of the logged-in user's own orders (other people's orders → 404).
 */
require dirname(__DIR__) . '/includes/bootstrap.php';
api_methods('GET');
$user = require_login();

$orderNo = strtoupper(trim((string)($_GET['order_no'] ?? '')));
if (!preg_match('/^[A-Z0-9]{1,5}-\d{4}-\d{6}$/', $orderNo)) {
    json_response(false, 'Invalid order number.', null, 422);
}
$order = q('SELECT order_no, status, total, created_at, updated_at FROM orders WHERE order_no = ? AND user_id = ?',
    [$orderNo, $user['id']])->fetch();
if (!$order) {
    json_response(false, 'Order not found.', null, 404);
}
json_response(true, 'Order is ' . $order['status'] . '.', [
    'order_no'        => $order['order_no'],
    'status'          => $order['status'],
    'can_download'    => in_array($order['status'], ['paid', 'completed'], true),
    'total_label'     => money($order['total']),
    'updated_at'      => $order['updated_at'],
]);
