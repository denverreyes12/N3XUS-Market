<?php
/**
 * Support / contact form. Messages are saved to the inquiries table and answered
 * from Admin → Inquiries; logged-in customers see the reply under Account → Support messages.
 * Spam protection: CSRF token, hidden honeypot field, max 5 messages per session per hour.
 */
require __DIR__ . '/includes/bootstrap.php';

$user = current_user();
$errors = [];
$old = [
    'name'     => $user ? $user['first_name'] . ' ' . $user['last_name'] : '',
    'email'    => $user['email'] ?? '',
    'order_no' => strtoupper(mb_substr(input('order_no'), 0, 30)),
    'subject'  => mb_substr(input('subject'), 0, 150),
    'message'  => '',
];
$myOrders = $user ? q('SELECT order_no FROM orders WHERE user_id = ? ORDER BY created_at DESC LIMIT 20', [$user['id']])->fetchAll(PDO::FETCH_COLUMN) : [];

if (is_post()) {
    csrf_verify('contact.php');
    foreach ($old as $k => $_) {
        $old[$k] = input($k);
    }
    $old['email'] = mb_strtolower($old['email']);
    $old['order_no'] = strtoupper($old['order_no']);

    // Bots fill every field, people never see this one.
    if (input('website') !== '') {
        flash('success', 'Thanks! Your message was sent.');
        redirect('contact.php');
    }

    $errors = validate($old, [
        'name'     => 'required|name|max:100',
        'email'    => 'required|email|max:150',
        'order_no' => 'max:30|regex:/^([A-Z0-9]{1,5}-\d{4}-\d{6})?$/',
        'subject'  => 'required|min:3|max:150',
        'message'  => 'required|min:10|max:3000',
    ], ['order_no' => 'Order number']);
    if (!empty($errors['order_no'])) {
        $errors['order_no'] = 'Order numbers look like ' . ORDER_PREFIX . '-' . date('Y') . '-000123. Leave it empty if this isn\'t about an order.';
    }

    $recent = array_filter($_SESSION['contact_sent'] ?? [], fn($t) => $t > time() - 3600);
    if (count($recent) >= 5) {
        $errors['form'] = 'You\'ve sent several messages in the last hour. Please wait for a reply before sending more.';
    }

    if (!$errors) {
        q('INSERT INTO inquiries (user_id, name, email, order_no, subject, message) VALUES (?, ?, ?, ?, ?, ?)', [
            $user['id'] ?? null, $old['name'], $old['email'], $old['order_no'] ?: null, $old['subject'], $old['message'],
        ]);
        $recent[] = time();
        $_SESSION['contact_sent'] = array_values($recent);
        flash('success', 'Thanks, ' . strtok($old['name'], ' ') . '! Your message was sent. We usually reply within a day.');
        redirect($user ? 'account.php?tab=inquiries' : 'contact.php');
    }
}

$pageTitle = 'Support';
$pageDescription = 'Questions about an order, a download or a license? Contact ' . APP_NAME . ' support.';
require __DIR__ . '/includes/head.php';
require __DIR__ . '/includes/header.php';
?>
<main id="main" class="container-site flex-1 pb-20 pt-28 lg:pt-32">
    <div class="grid grid-cols-1 gap-10 lg:grid-cols-[minmax(0,1fr)_minmax(0,1.2fr)] lg:gap-16">
        <div>
            <h1 class="display text-4xl text-white sm:text-5xl">Support</h1>
            <p class="mt-4 max-w-md leading-relaxed text-ink-dim">Questions about an order, a download or what you can do with a license? Send us a message. We usually reply within one day.</p>

            <ul class="mt-8 space-y-4 text-sm">
                <li class="flex gap-3"><?= icon('help', 'w-5 h-5 shrink-0 text-y2k-light') ?><span class="text-ink-dim">Most answers are already in the <a class="link" href="<?= e(url('faq.php')) ?>">FAQ</a>: downloads, payments, refunds and licenses.</span></li>
                <li class="flex gap-3"><?= icon('package', 'w-5 h-5 shrink-0 text-y2k-light') ?><span class="text-ink-dim">About an order? Include the order number (like <?= e(ORDER_PREFIX . '-' . date('Y') . '-000123') ?>) so we can find it fast.</span></li>
                <li class="flex gap-3"><?= icon('mail', 'w-5 h-5 shrink-0 text-y2k-light') ?><span class="text-ink-dim">Email: <?= e(setting('support_email', 'support@example.com')) ?></span></li>
                <?php if ($user): ?>
                    <li class="flex gap-3"><?= icon('message', 'w-5 h-5 shrink-0 text-y2k-light') ?><span class="text-ink-dim">Replies appear in <a class="link" href="<?= e(url('account.php?tab=inquiries')) ?>">Account → Support messages</a>.</span></li>
                <?php endif; ?>
            </ul>
        </div>

        <form method="post" action="<?= e(url('contact.php')) ?>" class="panel panel-pad space-y-5" novalidate>
            <?= csrf_field() ?>
            <?php if (!empty($errors['form'])): ?>
                <div class="alert alert-error" role="alert"><?= icon('alert', 'w-5 h-5 shrink-0') ?><span><?= e($errors['form']) ?></span></div>
            <?php elseif ($errors): ?>
                <div class="alert alert-error" role="alert"><?= icon('alert', 'w-5 h-5 shrink-0') ?><span>Please fix the highlighted fields.</span></div>
            <?php endif; ?>

            <div class="hidden" aria-hidden="true">
                <label for="website">Leave this empty</label>
                <input id="website" name="website" tabindex="-1" autocomplete="off">
            </div>

            <div class="grid grid-cols-1 gap-5 sm:grid-cols-2">
                <div class="field">
                    <label class="label" for="name">Your name</label>
                    <input class="input" id="name" name="name" value="<?= old($old, 'name') ?>" autocomplete="name" required maxlength="100"<?= field_aria($errors, 'name') ?>>
                    <?= field_error($errors, 'name') ?>
                </div>
                <div class="field">
                    <label class="label" for="email">Email for the reply</label>
                    <input class="input" type="email" id="email" name="email" value="<?= old($old, 'email') ?>" autocomplete="email" required maxlength="150"<?= field_aria($errors, 'email') ?>>
                    <?= field_error($errors, 'email') ?>
                </div>
            </div>

            <div class="field">
                <label class="label" for="order_no">Order number <span class="font-normal text-ink-faint">(optional)</span></label>
                <?php if ($myOrders): ?>
                    <select class="select" id="order_no" name="order_no"<?= field_aria($errors, 'order_no') ?>>
                        <option value="">Not about an order</option>
                        <?php foreach ($myOrders as $no): ?>
                            <option value="<?= e($no) ?>"<?= $old['order_no'] === $no ? ' selected' : '' ?>><?= e($no) ?></option>
                        <?php endforeach; ?>
                    </select>
                <?php else: ?>
                    <input class="input font-mono" id="order_no" name="order_no" value="<?= old($old, 'order_no') ?>" maxlength="30" placeholder="<?= e(ORDER_PREFIX . '-' . date('Y') . '-000123') ?>" autocomplete="off"<?= field_aria($errors, 'order_no') ?>>
                <?php endif; ?>
                <?= field_error($errors, 'order_no') ?>
            </div>

            <div class="field">
                <label class="label" for="subject">Subject</label>
                <input class="input" id="subject" name="subject" value="<?= old($old, 'subject') ?>" required maxlength="150"<?= field_aria($errors, 'subject') ?>>
                <?= field_error($errors, 'subject') ?>
            </div>

            <div class="field">
                <label class="label" for="message">Message</label>
                <textarea class="textarea" id="message" name="message" rows="6" required maxlength="3000" data-counter="message-count"<?= field_aria($errors, 'message') ?>><?= old($old, 'message') ?></textarea>
                <div class="flex justify-between gap-3"><?= field_error($errors, 'message') ?: '<span></span>' ?><p class="help" id="message-count"></p></div>
            </div>

            <button type="submit" class="btn btn-primary btn-lg btn-block"><?= icon('mail', 'w-4 h-4') ?> Send message</button>
        </form>
    </div>
</main>
<?php require __DIR__ . '/includes/footer.php'; ?>
