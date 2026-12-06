<?php
/**
 * Cart API (works for guests and logged-in users).
 *
 *   GET  api/cart.php                         → current cart
 *   POST api/cart.php  action=add     product_id=N
 *   POST api/cart.php  action=remove  product_id=N
 *   POST api/cart.php  action=clear
 *
 * POST needs the CSRF token (form field or X-CSRF-Token header).
 * Every answer includes the full cart, with prices read from the database.
 * Without JavaScript the forms post here directly and get redirected back with a message.
 */
require dirname(__DIR__) . '/includes/bootstrap.php';
api_methods('GET', 'POST');

if ($_SERVER['REQUEST_METHOD'] === 'GET') {
    json_response(true, 'OK', cart_public_data());
}

csrf_verify(safe_internal_path(input('redirect'), 'cart.php'));

$action = input('action');
$productId = input_int('product_id');

switch ($action) {
    case 'add':
        if ($productId <= 0) {
            api_reply(false, 'Choose a product to add.', null, 422, 'products.php');
        }
        [$ok, $message] = cart_add($productId);
        api_reply($ok, $message, cart_public_data(), $ok ? 200 : 409, 'products.php');
        break;

    case 'remove':
        if ($productId <= 0) {
            api_reply(false, 'Choose a product to remove.', null, 422, 'cart.php');
        }
        $name = (string)q('SELECT name FROM products WHERE id = ?', [$productId])->fetchColumn();
        cart_remove($productId);
        api_reply(true, ($name ?: 'Item') . ' removed from your cart.', cart_public_data(), 200, 'cart.php');
        break;

    case 'clear':
        cart_clear();
        api_reply(true, 'Your cart is empty now.', cart_public_data(), 200, 'cart.php');
        break;

    default:
        api_reply(false, 'Unknown cart action.', null, 400, 'cart.php');
}
