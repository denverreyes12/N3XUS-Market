<?php
/**
 * Checkout (SIMULATED payment, school project, no real money moves).
 *
 *  1. Customer picks a payment method and types the reference number they "paid" with.
 *  2. In ONE database transaction we create the order (status "pending") and its items,
 *     with name + price copied from the products table (never from the browser).
 *  3. The cart is emptied and the customer lands on the order page.
 *  4. An admin checks the reference and marks the order paid/completed → downloads unlock.
 */
require __DIR__ . '/includes/bootstrap.php';

$user = require_login();
$uid = (int)$user['id'];
$methods = payment_methods();
$cart = cart_summary();
$errors = [];
$old = ['payment_method' => 'gcash', 'payment_ref' => ''];

if (!$cart['items'] && !is_post()) {
    flash('info', 'Your cart is empty. Add a product before checking out.');
    redirect('products.php');
}

if (is_post()) {
    csrf_verify('checkout.php');
    $old['payment_method'] = input('payment_method');
    $old['payment_ref'] = strtoupper(preg_replace('/\s+/', '', input('payment_ref')));

    $errors = validate($old + $_POST, [
        'payment_method' => 'required|in:' . implode(',', array_keys($methods)),
        'payment_ref'    => 'required|max:60',
    ], ['payment_method' => 'Payment method', 'payment_ref' => 'Reference number']);

    if (empty($errors['payment_method']) && empty($errors['payment_ref'])
        && !preg_match($methods[$old['payment_method']][2], $old['payment_ref'])) {
        $errors['payment_ref'] = 'Enter the ' . $methods[$old['payment_method']][1] . '.';
    }
    if (empty($_POST['agree'])) {
        $errors['agree'] = 'Please confirm you accept the license terms.';
    }

    // Re-read the cart right now (an item may have been archived or bought in another tab).
    $cart = cart_summary();
    if (!$cart['items']) {
        $errors['form'] = 'Your cart is empty, or its items are no longer available.';
    }
    $postedTotal = input('expected_total');
    if (!$errors && $postedTotal !== '' && abs((float)$postedTotal - $cart['total']) > 0.001) {
        $errors['form'] = 'A price in your cart changed since you opened this page. Please review the new total and confirm again.';
    }

    if (!$errors) {
        $pdo = db();
        try {
            $pdo->beginTransaction();
            q('INSERT INTO orders (order_no, user_id, subtotal, discount, total, payment_method, payment_ref, status)
               VALUES (?, ?, ?, ?, ?, ?, ?, ?)',
                ['TMP-' . bin2hex(random_bytes(6)), $uid, $cart['subtotal'], $cart['discount'], $cart['total'], $old['payment_method'], $old['payment_ref'], 'pending']);
            $orderId = (int)$pdo->lastInsertId();
            $orderNo = order_number($orderId);
            q('UPDATE orders SET order_no = ? WHERE id = ?', [$orderNo, $orderId]);

            $insertItem = $pdo->prepare('INSERT INTO order_items (order_id, product_id, product_name, unit_price) VALUES (?, ?, ?, ?)');
            foreach ($cart['items'] as $item) {
                $insertItem->execute([$orderId, $item['id'], $item['name'], $item['price']]);
            }
            q('DELETE FROM cart_items WHERE user_id = ?', [$uid]);
            $pdo->commit();
        } catch (Throwable $ex) {
            if ($pdo->inTransaction()) {
                $pdo->rollBack();
            }
            error_log('Checkout failed: ' . $ex->getMessage());
            $errors['form'] = 'We couldn\'t place your order. Nothing was charged. Please try again.';
        }

        if (!$errors) {
            unset($_SESSION['cart']);
            flash('success', 'Order ' . $orderNo . ' placed! We\'ll verify your payment shortly.');
            redirect('orders.php?no=' . urlencode($orderNo) . '&placed=1');
        }
    }
}

$pageTitle = 'Checkout';
$noIndex = true;
require __DIR__ . '/includes/head.php';
require __DIR__ . '/includes/header.php';
?>
<main id="main" class="container-site flex-1 pb-20 pt-28 lg:pt-32">
    <h1 class="display text-4xl text-white sm:text-5xl">Checkout</h1>
    <p class="alert alert-warning mt-6 max-w-3xl"><?= icon('info', 'w-5 h-5 shrink-0') ?>
        <span><strong>Simulated payment, school project.</strong> No real money is charged. Type any reference in the format shown; an admin will "verify" it from the admin panel.</span>
    </p>

    <?php if (!empty($errors['form'])): ?>
        <div class="alert alert-error mt-4 max-w-3xl" role="alert"><?= icon('alert', 'w-5 h-5 shrink-0') ?><span><?= e($errors['form']) ?></span></div>
    <?php endif; ?>

    <form method="post" action="<?= e(url('checkout.php')) ?>" class="mt-8 grid grid-cols-1 gap-8 lg:grid-cols-[minmax(0,1fr)_380px] lg:items-start" novalidate>
        <?= csrf_field() ?>
        <input type="hidden" name="expected_total" value="<?= e(number_format($cart['total'], 2, '.', '')) ?>">

        <div class="space-y-6">
            <section class="panel panel-pad" aria-labelledby="buyer-title">
                <h2 id="buyer-title" class="text-lg font-semibold text-white">Buyer</h2>
                <p class="mt-2 text-sm text-ink-dim"><?= e($user['first_name'] . ' ' . $user['last_name']) ?> · <?= e($user['email']) ?></p>
                <p class="help mt-1">Downloads will appear in <a class="link" href="<?= e(url('orders.php')) ?>">My orders</a> on this account.</p>
            </section>

            <fieldset class="panel panel-pad" aria-describedby="pm-help">
                <legend class="sr-only">Payment method</legend>
                <h2 class="text-lg font-semibold text-white" aria-hidden="true">Payment method</h2>
                
                <details class="mt-3 rounded-xl border border-white/10 bg-white/5">
                    <summary class="cursor-pointer select-none p-4 text-sm font-semibold text-white hover:text-y2k-light">
                        View Payment Instructions
                    </summary>

                    <div class="border-t border-white/10 p-4">
                        <div class="space-y-5 text-sm">
                            <div>
                                <p class="font-semibold text-white">GCash</p>
                                <ol style="list-style-type: decimal; padding-left: 1.5rem; margin-top: 0.5rem; color: var(--ink-dim);">
                                    <li style="padding-left: 0.25rem; margin-bottom: 0.25rem;">Open your GCash application.</li>
                                    <li style="padding-left: 0.25rem; margin-bottom: 0.25rem;">Select <strong>Send Money</strong>.</li>
                                    <li style="padding-left: 0.25rem; margin-bottom: 0.25rem;">Enter the recipient number: <strong>0961-591-92XX</strong>.</li>
                                    <li style="padding-left: 0.25rem; margin-bottom: 0.25rem;">Enter the order total as the amount.</li>
                                    <li style="padding-left: 0.25rem; margin-bottom: 0.25rem;">Proceed with the transaction.</li>
                                    <li style="padding-left: 0.25rem;">Copy the transaction reference number and enter it in the checkout form below.</li>
                                </ol>
                            </div>

                            <div>
                                <p class="font-semibold text-white">Maya</p>
                                <ol style="list-style-type: decimal; padding-left: 1.5rem; margin-top: 0.5rem; color: var(--ink-dim);">
                                    <li style="padding-left: 0.25rem; margin-bottom: 0.25rem;">Open your Maya application.</li>
                                    <li style="padding-left: 0.25rem; margin-bottom: 0.25rem;">Select the option to send money.</li>
                                    <li style="padding-left: 0.25rem; margin-bottom: 0.25rem;">Enter the recipient number: <strong>0961-591-92XX</strong>.</li>
                                    <li style="padding-left: 0.25rem; margin-bottom: 0.25rem;">Enter the order total as the amount.</li>
                                    <li style="padding-left: 0.25rem; margin-bottom: 0.25rem;">Proceed with the transaction.</li>
                                    <li style="padding-left: 0.25rem;">Copy the transaction reference number and enter it in the checkout form below.</li>
                                </ol>
                            </div>

                            <div>
                                <p class="font-semibold text-white">Card</p>
                                <ol style="list-style-type: decimal; padding-left: 1.5rem; margin-top: 0.5rem; color: var(--ink-dim);">
                                    <li style="padding-left: 0.25rem; margin-bottom: 0.25rem;">Select the card payment option.</li>
                                    <li style="padding-left: 0.25rem; margin-bottom: 0.25rem;">Use the card details provided for testing.</li>
                                    <li style="padding-left: 0.25rem; margin-bottom: 0.25rem;">Enter the required card information.</li>
                                    <li style="padding-left: 0.25rem; margin-bottom: 0.25rem;">Proceed with the payment.</li>
                                    <li style="padding-left: 0.25rem;">Copy the displayed transaction reference number and enter it below.</li>
                                </ol>
                            </div>

                            <div>
                                <p class="font-semibold text-white">Bank Transfer</p>
                                <ol style="list-style-type: decimal; padding-left: 1.5rem; margin-top: 0.5rem; color: var(--ink-dim);">
                                    <li style="padding-left: 0.25rem; margin-bottom: 0.25rem;">Open your banking application.</li>
                                    <li style="padding-left: 0.25rem; margin-bottom: 0.25rem;">Select <strong>Transfer Money</strong>.</li>
                                    <li style="padding-left: 0.25rem; margin-bottom: 0.25rem;">Enter the bank account number: <strong>0000-0000-0000</strong>.</li>
                                    <li style="padding-left: 0.25rem; margin-bottom: 0.25rem;">Enter the order total as the amount.</li>
                                    <li style="padding-left: 0.25rem; margin-bottom: 0.25rem;">Proceed with the transaction.</li>
                                    <li style="padding-left: 0.25rem;">Copy the bank transaction reference number and enter it below.</li>
                                </ol>
                            </div>
                        </div>

                        <p class="mt-4 text-xs text-ink-dim">
                            These are fictional demo payment details for testing. No real money should be sent.
                        </p>
                    </div>
                </details>

                <div class="mt-4 grid grid-cols-1 gap-3 sm:grid-cols-2">
                    <?php foreach ($methods as $key => [$label, $hint]): ?>
                        <label class="flex cursor-pointer items-start gap-3 rounded-xl border border-white/10 p-4 transition-colors hover:border-white/25 has-[:checked]:border-y2k-light has-[:checked]:bg-y2k-blue/10">
                            <input type="radio" class="mt-1 accent-[#5b8cff]" name="payment_method" value="<?= e($key) ?>"<?= $old['payment_method'] === $key ? ' checked' : '' ?> data-ref-hint="<?= e($hint) ?>">
                            <span>
                                <span class="block font-medium text-white"><?= e($label) ?></span>
                                <span class="block text-[0.8125rem] text-ink-faint"><?= e($hint) ?></span>
                            </span>
                        </label>
                    <?php endforeach; ?>
                </div>
                <?= field_error($errors, 'payment_method') ?>

                <div class="field mt-5">
                    <label class="label" for="payment_ref">Reference number</label>
                    <input class="input font-mono" id="payment_ref" name="payment_ref" value="<?= old($old, 'payment_ref') ?>" required maxlength="60" autocomplete="off" spellcheck="false" aria-describedby="ref-hint"<?= field_aria($errors, 'payment_ref') ?>>
                    <p class="help" id="ref-hint" data-ref-hint-out><?= e($methods[$old['payment_method']][1] ?? $methods['gcash'][1]) ?></p>
                    <?= field_error($errors, 'payment_ref') ?>
                </div>
            </fieldset>

            <div class="field">
                <label class="flex items-start gap-3 text-sm text-ink-dim">
                    <input type="checkbox" class="checkbox mt-0.5" name="agree" value="1"<?= !empty($_POST['agree']) ? ' checked' : '' ?><?= field_aria($errors, 'agree') ?>>
                    <span>I accept the <a class="link" href="<?= e(url('license.php')) ?>" target="_blank" rel="noopener">license terms</a>. Digital downloads can't be returned once downloaded.</span>
                </label>
                <?= field_error($errors, 'agree') ?>
            </div>
        </div>

        <aside class="panel panel-pad lg:sticky lg:top-[calc(var(--nav-h)+1.5rem)]" aria-labelledby="co-summary">
            <h2 id="co-summary" class="text-lg font-semibold text-white">Your order</h2>
            <ul class="mt-4 space-y-3">
                <?php foreach ($cart['items'] as $p): ?>
                    <li class="flex items-center gap-3">
                        <img src="<?= e(product_image_url($p)) ?>" alt="" width="64" height="48" class="h-12 w-16 shrink-0 rounded-lg object-cover">
                        <span class="min-w-0 flex-1 text-sm text-ink"><span class="line-clamp-2"><?= e($p['name']) ?></span></span>
                        <span class="text-sm text-white"><?= e(money($p['price'])) ?></span>
                    </li>
                <?php endforeach; ?>
            </ul>
            <dl class="mt-5 space-y-2 border-t border-white/10 pt-4 text-sm">
                <div class="flex justify-between"><dt class="text-ink-dim">Subtotal</dt><dd class="text-white"><?= e(money($cart['subtotal'])) ?></dd></div>
                <div class="flex items-baseline justify-between"><dt class="font-medium text-white">Total</dt><dd class="font-tech text-2xl tracking-[0.06em] text-y2k-light"><?= e(money($cart['total'])) ?></dd></div>
            </dl>
            <button type="submit" class="btn btn-primary btn-lg btn-block mt-6"<?= $cart['items'] ? '' : ' disabled' ?>><?= icon('lock', 'w-4 h-4') ?> Place order</button>
            <a href="<?= e(url('cart.php')) ?>" class="btn btn-ghost btn-block mt-2">Back to cart</a>
        </aside>
    </form>
</main>
<?php require __DIR__ . '/includes/footer.php'; ?>
