<?php
/**
 * Checkout: manual e-wallet / bank payment with proof of payment.
 *
 *  1. Customer picks GCash, Maya or bank transfer and sees the store's receiving account.
 *  2. They send the exact total, then type the transaction details (reference number,
 *     sender name, sender number, amount sent) and upload a screenshot of the receipt.
 *  3. Order + items are created in ONE database transaction; the screenshot is saved
 *     in storage/payment-receipts/ (blocked from the web, shown only via admin/receipt.php).
 *  4. An admin compares the screenshot with the account statement and marks the order paid,
 *     which unlocks the downloads.
 *
 * Original receipt upload: Joshua (cofreros-branch). Payment details + required proof: final review.
 */
require __DIR__ . '/includes/bootstrap.php';

$user = require_login();
$uid = (int)$user['id'];
$methods = payment_methods();
$accounts = payment_accounts();
$cart = cart_summary();
$errors = [];
$old = [
    'payment_method' => 'gcash',
    'payment_ref'    => '',
    'payer_name'     => trim($user['first_name'] . ' ' . $user['last_name']),
    'payer_account'  => '',
    'amount_paid'    => '',
];

if (!$cart['items'] && !is_post()) {
    flash('info', 'Your cart is empty. Add a product before checking out.');
    redirect('products.php');
}

if (is_post()) {
    csrf_verify('checkout.php');

    $old['payment_method'] = input('payment_method');
    $old['payment_ref']    = strtoupper(preg_replace('/[\s-]+/', '', input('payment_ref')));
    $old['payer_name']     = trim(preg_replace('/\s+/', ' ', input('payer_name')));
    $old['payer_account']  = preg_replace('/[\s-]+/', '', input('payer_account'));
    $old['amount_paid']    = str_replace([',', '₱', ' '], '', input('amount_paid'));

    $errors = validate($old, [
        'payment_method' => 'required|in:' . implode(',', array_keys($methods)),
        'payment_ref'    => 'required|max:60',
        'payer_name'     => 'required|name|min:2|max:100',
        'payer_account'  => 'required|max:40',
        'amount_paid'    => 'required|numeric|between:1,1000000',
    ], [
        'payment_method' => 'payment method',
        'payment_ref'    => 'Reference number',
        'payer_name'     => 'Sender name',
        'payer_account'  => 'Sender number',
        'amount_paid'    => 'Amount sent',
    ]);

    $method = $old['payment_method'];
    if (empty($errors['payment_ref']) && isset($methods[$method]) && !preg_match($methods[$method][2], $old['payment_ref'])) {
        $errors['payment_ref'] = 'Enter the ' . $methods[$method][1] . '.';
    }
    if (empty($errors['payer_account']) && isset($methods[$method])) {
        $ok = $method === 'bank'
            ? preg_match('/^\d{6,20}$/', $old['payer_account'])
            : preg_match('/^(09\d{9}|\+639\d{9})$/', $old['payer_account']);
        if (!$ok) {
            $errors['payer_account'] = $method === 'bank'
                ? 'Enter the account number you sent from (6–20 digits).'
                : 'Enter the mobile number you sent from, like 0917 123 4567.';
        }
    }

    // Re-read the cart now: prices or availability may have changed since the page loaded.
    $cart = cart_summary();
    if (!$cart['items']) {
        $errors['form'] = 'Your cart is empty, or its items are no longer available.';
    }
    $postedTotal = input('expected_total');
    if (empty($errors['form']) && $postedTotal !== '' && abs((float)$postedTotal - $cart['total']) > 0.001) {
        $errors['form'] = 'A price in your cart changed since you opened this page. Please review the new total and confirm again.';
    }
    if (empty($errors['amount_paid']) && $cart['items'] && (float)$old['amount_paid'] + 0.001 < $cart['total']) {
        $errors['amount_paid'] = 'The amount sent is less than your order total of ' . money($cart['total']) . '.';
    }

    if (empty($_POST['agree'])) {
        $errors['agree'] = 'Please confirm you accept the license terms.';
    }

    // Proof of payment is required. Checked last and only SAVED when everything else
    // is valid, so failed attempts never leave orphan files on the server.
    [$uploadError, $mime] = check_image_upload($_FILES['payment_receipt'] ?? []);
    if ($uploadError) {
        $errors['payment_receipt'] = $uploadError;
    }

    $savedFile = null;
    if (!$errors) {
        $dir = APP_ROOT . '/storage/payment-receipts';
        if (!is_dir($dir)) {
            @mkdir($dir, 0750, true);
        }
        if (!is_file($dir . '/.htaccess')) {
            @file_put_contents($dir . '/.htaccess', "Require all denied\n", LOCK_EX);
        }
        $ext = ['image/jpeg' => 'jpg', 'image/png' => 'png', 'image/webp' => 'webp'][$mime];
        $name = bin2hex(random_bytes(20)) . '.' . $ext;
        if (is_dir($dir) && move_uploaded_file($_FILES['payment_receipt']['tmp_name'], $dir . '/' . $name)) {
            $savedFile = $dir . '/' . $name;
            $receiptPath = 'storage/payment-receipts/' . $name;
        } else {
            $errors['payment_receipt'] = 'We couldn\'t save your screenshot. Please try again.';
        }
    }

    if (!$errors) {
        $pdo = db();
        try {
            $pdo->beginTransaction();
            q('INSERT INTO orders (order_no, user_id, subtotal, discount, total, payment_method, payment_ref,
                                   payer_name, payer_account, amount_paid, receipt_path, status)
               VALUES (?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?)', [
                'TMP-' . bin2hex(random_bytes(6)), $uid, $cart['subtotal'], $cart['discount'], $cart['total'],
                $method, $old['payment_ref'], $old['payer_name'], $old['payer_account'],
                round((float)$old['amount_paid'], 2), $receiptPath, 'pending',
            ]);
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
            if ($savedFile && is_file($savedFile)) {
                @unlink($savedFile);
            }
            error_log('Checkout failed: ' . $ex->getMessage());
            $errors['form'] = 'We couldn\'t place your order. Please try again in a moment.';
        }

        if (!$errors) {
            unset($_SESSION['cart']);
            flash('success', 'Order ' . $orderNo . ' placed! We\'re checking your payment now.');
            redirect('orders.php?no=' . urlencode($orderNo) . '&placed=1');
        }
    }
}

$pageTitle = 'Checkout';
$noIndex = true;
require __DIR__ . '/includes/head.php';
require __DIR__ . '/includes/header.php';
$stepClass = 'step-dot';
?>
<main id="main" class="container-site flex-1 pb-20 pt-28 lg:pt-32">
    <nav class="text-sm text-ink-faint" aria-label="Breadcrumb"><a class="hover:text-white" href="<?= e(url('cart.php')) ?>">Cart</a> <span aria-hidden="true">/</span> <span class="text-ink-dim" aria-current="page">Checkout</span></nav>
    <h1 class="display mt-1 text-4xl text-white sm:text-5xl">Checkout</h1>
    <p class="mt-3 max-w-2xl text-ink-dim">Send your payment to our account, then upload the receipt. We check every payment by hand and unlock your downloads as soon as it's confirmed, usually within a few hours.</p>

    <?php if (!empty($errors['form'])): ?>
        <div class="alert alert-error mt-6 max-w-3xl" role="alert"><?= icon('alert', 'w-5 h-5 shrink-0') ?><span><?= e($errors['form']) ?></span></div>
    <?php elseif ($errors): ?>
        <div class="alert alert-error mt-6 max-w-3xl" role="alert"><?= icon('alert', 'w-5 h-5 shrink-0') ?><span>Please fix the highlighted fields below.</span></div>
    <?php endif; ?>

    <form method="post" action="<?= e(url('checkout.php')) ?>" enctype="multipart/form-data" class="mt-8 grid grid-cols-1 gap-8 lg:grid-cols-[minmax(0,1fr)_380px] lg:items-start" novalidate data-checkout>
        <?= csrf_field() ?>
        <input type="hidden" name="MAX_FILE_SIZE" value="5242880">
        <input type="hidden" name="expected_total" value="<?= e(number_format($cart['total'], 2, '.', '')) ?>">

        <div class="space-y-6">
            <!-- Step 1: payment method -->
            <fieldset class="panel panel-pad">
                <legend class="flex items-center gap-3 text-lg font-semibold text-white"><span class="<?= $stepClass ?>" aria-hidden="true">1</span> Choose how you'll pay</legend>
                <div class="mt-5 grid grid-cols-1 gap-3 sm:grid-cols-3">
                    <?php foreach ($methods as $key => [$label, $hint]): ?>
                        <label class="pay-option">
                            <input type="radio" class="sr-only" name="payment_method" value="<?= e($key) ?>"<?= $old['payment_method'] === $key ? ' checked' : '' ?> data-ref-hint="<?= e($hint) ?>" data-pay-method>
                            <span class="pay-logo pay-logo-<?= e($key) ?>" aria-hidden="true"><?= $key === 'bank' ? icon('store', 'w-5 h-5') : e(strtoupper(substr($label, 0, 1))) ?></span>
                            <span class="font-medium text-white"><?= e($label) ?></span>
                            <?= icon('check-circle', 'pay-check w-5 h-5') ?>
                        </label>
                    <?php endforeach; ?>
                </div>
                <?= field_error($errors, 'payment_method') ?>
            </fieldset>

            <!-- Step 2: where to send the money -->
            <section class="panel panel-pad" aria-labelledby="send-title">
                <h2 id="send-title" class="flex items-center gap-3 text-lg font-semibold text-white"><span class="<?= $stepClass ?>" aria-hidden="true">2</span> Send exactly <span class="font-tech text-y2k-light"><?= e(money($cart['total'])) ?></span></h2>
                <?php foreach ($accounts as $key => [$accName, $accNumber, $accBank]): ?>
                    <div class="pay-account mt-5" data-pay-account="<?= e($key) ?>"<?= $old['payment_method'] === $key ? '' : ' hidden' ?>>
                        <dl class="grid grid-cols-1 gap-4 sm:grid-cols-3">
                            <div><dt class="text-xs uppercase tracking-wider text-ink-faint"><?= $key === 'bank' ? 'Bank' : 'Send via' ?></dt><dd class="mt-1 font-medium text-white"><?= e($accBank) ?></dd></div>
                            <div><dt class="text-xs uppercase tracking-wider text-ink-faint">Account name</dt><dd class="mt-1 font-medium text-white"><?= e($accName) ?></dd></div>
                            <div><dt class="text-xs uppercase tracking-wider text-ink-faint"><?= $key === 'bank' ? 'Account number' : 'Mobile number' ?></dt>
                                <dd class="mt-1 flex items-center gap-2">
                                    <span class="font-mono text-lg text-white"><?= e($accNumber !== '' ? $accNumber : '—') ?></span>
                                    <?php if ($accNumber !== ''): ?>
                                        <button type="button" class="btn btn-ghost btn-icon btn-sm" data-copy="<?= e(preg_replace('/\s+/', '', $accNumber)) ?>" aria-label="Copy number"><?= icon('copy', 'w-4 h-4') ?></button>
                                    <?php endif; ?>
                                </dd></div>
                        </dl>
                        <ol class="mt-5 list-decimal space-y-1.5 pl-5 text-sm text-ink-dim">
                            <?php if ($key === 'bank'): ?>
                                <li>Open your bank's app and choose <strong class="text-ink-white">Transfer to another bank</strong> (InstaPay or PESONet).</li>
                                <li>Pick <?= e($accBank) ?>, then enter the account name and number above.</li>
                            <?php else: ?>
                                <li>Open your <?= e($accBank) ?> app and tap <strong class="text-ink-white">Send money</strong>.</li>
                                <li>Enter the mobile number above and check that the name shown is <strong class="text-ink-white"><?= e($accName) ?></strong>.</li>
                            <?php endif; ?>
                            <li>Send <strong class="text-ink-white"><?= e(money($cart['total'])) ?></strong>, then take a screenshot of the receipt with the reference number.</li>
                        </ol>
                    </div>
                <?php endforeach; ?>
            </section>

            <!-- Step 3: proof of payment -->
            <section class="panel panel-pad" aria-labelledby="proof-title">
                <h2 id="proof-title" class="flex items-center gap-3 text-lg font-semibold text-white"><span class="<?= $stepClass ?>" aria-hidden="true">3</span> Tell us about your payment</h2>

                <div class="mt-5 grid grid-cols-1 gap-5 sm:grid-cols-2">
                    <div class="field sm:col-span-2">
                        <label class="label" for="payment_ref">Reference number</label>
                        <input class="input font-mono" id="payment_ref" name="payment_ref" value="<?= old($old, 'payment_ref') ?>" required maxlength="60" autocomplete="off" spellcheck="false" aria-describedby="ref-hint"<?= field_aria($errors, 'payment_ref') ?>>
                        <p class="help" id="ref-hint" data-ref-hint-out><?= e($methods[$old['payment_method']][1] ?? $methods['gcash'][1]) ?></p>
                        <?= field_error($errors, 'payment_ref') ?>
                    </div>
                    <div class="field">
                        <label class="label" for="payer_name">Sender name</label>
                        <input class="input" id="payer_name" name="payer_name" value="<?= old($old, 'payer_name') ?>" required maxlength="100" autocomplete="name"<?= field_aria($errors, 'payer_name') ?>>
                        <p class="help">The name on the account you paid from.</p>
                        <?= field_error($errors, 'payer_name') ?>
                    </div>
                    <div class="field">
                        <label class="label" for="payer_account" data-payer-label><?= $old['payment_method'] === 'bank' ? 'Your account number' : 'Your mobile number' ?></label>
                        <input class="input font-mono" id="payer_account" name="payer_account" value="<?= old($old, 'payer_account') ?>" required maxlength="40" inputmode="numeric" autocomplete="off"<?= field_aria($errors, 'payer_account') ?>>
                        <?= field_error($errors, 'payer_account') ?>
                    </div>
                    <div class="field sm:col-span-2">
                        <label class="label" for="amount_paid">Amount sent</label>
                        <div class="relative">
                            <span class="pointer-events-none absolute inset-y-0 left-4 flex items-center text-ink-faint"><?= e(STORE_CURRENCY_SYMBOL) ?></span>
                            <input class="input pl-9 tabular-nums" id="amount_paid" name="amount_paid" value="<?= old($old, 'amount_paid') ?>" required inputmode="decimal" placeholder="<?= e(number_format($cart['total'], 2, '.', '')) ?>"<?= field_aria($errors, 'amount_paid') ?>>
                        </div>
                        <?= field_error($errors, 'amount_paid') ?>
                    </div>
                </div>

                <div class="field mt-5">
                    <span class="label" id="receipt-label">Screenshot of your receipt</span>
                    <label class="dropzone" for="payment_receipt" data-dropzone>
                        <input class="sr-only" type="file" id="payment_receipt" name="payment_receipt" accept="image/jpeg,image/png,image/webp" required aria-labelledby="receipt-label" aria-describedby="receipt-help"<?= field_aria($errors, 'payment_receipt') ?>>
                        <img src="" alt="" class="dropzone-preview" data-dropzone-preview hidden>
                        <span class="flex flex-col items-center gap-2 text-center" data-dropzone-empty>
                            <span class="flex h-12 w-12 items-center justify-center rounded-2xl bg-y2k-blue/15 text-y2k-light"><?= icon('upload', 'w-6 h-6') ?></span>
                            <span class="font-medium text-white">Click to upload or drop the image here</span>
                            <span class="text-[0.8125rem] text-ink-faint" id="receipt-help">JPG, PNG or WebP, up to 5 MB. Make sure the reference number and amount are readable.</span>
                        </span>
                        <span class="text-sm text-ink-dim" data-dropzone-name hidden></span>
                    </label>
                    <?= field_error($errors, 'payment_receipt') ?>
                    <?php if ($errors && empty($errors['payment_receipt'])): ?>
                        <p class="help text-warning">For your security, please choose the screenshot again.</p>
                    <?php endif; ?>
                </div>
            </section>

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
            <p class="mt-1 text-sm text-ink-faint"><?= e($user['first_name'] . ' ' . $user['last_name']) ?> · <?= e($user['email']) ?></p>
            <ul class="mt-4 space-y-3">
                <?php foreach ($cart['items'] as $p): ?>
                    <li class="flex items-center gap-3">
                        <img src="<?= e(product_image_url($p)) ?>" alt="" width="64" height="48" class="h-12 w-16 shrink-0 rounded-lg object-cover">
                        <span class="min-w-0 flex-1 text-sm text-ink-white"><span class="line-clamp-2"><?= e($p['name']) ?></span></span>
                        <span class="text-sm text-white"><?= e(money($p['price'])) ?></span>
                    </li>
                <?php endforeach; ?>
            </ul>
            <dl class="mt-5 space-y-2 border-t border-white/10 pt-4 text-sm">
                <div class="flex justify-between"><dt class="text-ink-dim">Subtotal</dt><dd class="text-white"><?= e(money($cart['subtotal'])) ?></dd></div>
                <div class="flex items-baseline justify-between"><dt class="font-medium text-white">Total to send</dt><dd class="font-tech text-2xl tracking-[0.06em] text-y2k-light"><?= e(money($cart['total'])) ?></dd></div>
            </dl>
            <button type="submit" class="btn btn-primary btn-lg btn-block mt-6"<?= $cart['items'] ? '' : ' disabled' ?>><?= icon('lock', 'w-4 h-4') ?> Place order</button>
            <p class="mt-3 flex items-start gap-2 text-xs text-ink-faint"><?= icon('shield', 'w-4 h-4 shrink-0') ?> Your receipt is stored privately and only our payment team can see it.</p>
            <a href="<?= e(url('cart.php')) ?>" class="btn btn-ghost btn-block mt-2">Back to cart</a>
        </aside>
    </form>
</main>
<?php require __DIR__ . '/includes/footer.php'; ?>
