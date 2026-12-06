<?php
/**
 * POST admin/api/order-status.php  order_id, status[, note]   (admins only, CSRF)
 * Used by the "Mark paid" buttons on the dashboard and orders list.
 * Without JavaScript the form posts here and is redirected back.
 */
require dirname(__DIR__, 2) . '/includes/bootstrap.php';
require_admin();
require dirname(__DIR__) . '/includes/admin.php';
api_methods('POST');

$back = safe_internal_path(input('redirect'), 'admin/orders.php');
csrf_verify($back);

$status = input('status');
if (!in_array($status, ['pending', 'paid', 'completed', 'cancelled', 'refunded'], true)) {
    api_reply(false, 'Unknown status.', null, 422, $back);
}
$note = isset($_POST['note']) ? mb_substr(input('note'), 0, 500) : null;
[$ok, $message] = admin_set_order_status(input_int('order_id'), $status, $note);
$current = q('SELECT status FROM orders WHERE id = ?', [input_int('order_id')])->fetchColumn();
api_reply($ok, $message, ['order_id' => input_int('order_id'), 'status' => $current ?: null], 409, $back);
