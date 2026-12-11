<?php
/**
 * My account. Tabs (?tab=): profile (default), wishlist, inquiries, security.
 * Orders & downloads live on orders.php (same side navigation).
 * Every form posts back here with an "action" field and a CSRF token.
 */
require __DIR__ . '/includes/bootstrap.php';

$user = require_login();
if ($user['role'] === 'admin') {
    redirect('admin/account.php'); // admins manage their name, email and password in the admin panel
}
$uid = (int)$user['id'];
$tabs = ['profile', 'wishlist', 'inquiries', 'security'];
$accountTab = in_array(input('tab'), $tabs, true) ? input('tab') : 'profile';
$questions = security_questions();
$errors = [];
$old = [
    'first_name' => $user['first_name'],
    'last_name'  => $user['last_name'],
    'email'      => $user['email'],
];

/** Checks the current password for sensitive changes. */
function confirm_current_password(int $uid, string $password): bool
{
    $hash = (string)q('SELECT password_hash FROM users WHERE id = ?', [$uid])->fetchColumn();
    return $password !== '' && password_verify($password, $hash);
}

if (is_post()) {
    $action = input('action');
    csrf_verify('account.php?tab=' . $accountTab);

    if ($action === 'profile') {
        $accountTab = 'profile';
        foreach ($old as $k => $_) {
            $old[$k] = input($k);
        }
        $old['email'] = mb_strtolower($old['email']);
        $errors = validate($_POST, [
            'first_name' => 'required|name|max:50',
            'last_name'  => 'required|name|max:50',
            'email'      => 'required|email|max:150',
        ]);
        $emailChanged = $old['email'] !== $user['email'];
        if ($emailChanged && empty($errors['email'])) {
            if (q('SELECT 1 FROM users WHERE email = ? AND id <> ?', [$old['email'], $uid])->fetchColumn()) {
                $errors['email'] = 'Another account already uses this email.';
            } elseif (!confirm_current_password($uid, (string)($_POST['current_password'] ?? ''))) {
                $errors['current_password'] = 'Enter your current password to change your email.';
            }
        }
        if (!$errors) {
            q('UPDATE users SET first_name = ?, last_name = ?, email = ? WHERE id = ?',
                [$old['first_name'], $old['last_name'], $old['email'], $uid]);
            flash('success', 'Profile saved.');
            redirect('account.php');
        }
    } elseif ($action === 'password') {
        $accountTab = 'security';
        $errors = validate($_POST, [
            'current_password' => 'required|max:200',
            'password'         => 'required|password',
            'password_confirm' => 'required|same:password',
        ], ['current_password' => 'Current password', 'password' => 'New password', 'password_confirm' => 'Password confirmation']);
        if (empty($errors['current_password']) && !confirm_current_password($uid, (string)$_POST['current_password'])) {
            $errors['current_password'] = 'Your current password is incorrect.';
        }
        if (!$errors && hash_equals((string)$_POST['current_password'], (string)$_POST['password'])) {
            $errors['password'] = 'Choose a password different from your current one.';
        }
        if (!$errors) {
            q('UPDATE users SET password_hash = ? WHERE id = ?', [password_hash($_POST['password'], PASSWORD_DEFAULT), $uid]);
            q('UPDATE password_resets SET used_at = NOW() WHERE user_id = ? AND used_at IS NULL', [$uid]);
            session_regenerate_id(true);
            flash('success', 'Password changed.');
            redirect('account.php?tab=security');
        }
    } elseif ($action === 'question') {
        $accountTab = 'security';
        $errors = validate($_POST, [
            'security_question' => 'required|in:' . implode(',', array_keys($questions)),
            'security_answer'   => 'required|min:2|max:60',
            'question_password' => 'required|max:200',
        ], ['security_question' => 'Security question', 'security_answer' => 'Answer', 'question_password' => 'Current password']);
        if (empty($errors['question_password']) && !confirm_current_password($uid, (string)$_POST['question_password'])) {
            $errors['question_password'] = 'Your current password is incorrect.';
        }
        if (!$errors) {
            q('UPDATE users SET security_question = ?, security_answer_hash = ? WHERE id = ?', [
                $questions[(int)input('security_question')],
                password_hash(normalize_answer(input('security_answer')), PASSWORD_DEFAULT),
                $uid,
            ]);
            flash('success', 'Security question updated.');
            redirect('account.php?tab=security');
        }
    } else {
        redirect('account.php');
    }
}

// Data for the header strip and the current tab.
$stats = q("SELECT COUNT(*) AS orders,
                   COALESCE(SUM(status IN ('paid','completed')), 0) AS paid,
                   COALESCE(SUM(status = 'pending'), 0) AS pending
            FROM orders WHERE user_id = ?", [$uid])->fetch();
$ownedCount = (int)q("SELECT COUNT(DISTINCT oi.product_id) FROM orders o JOIN order_items oi ON oi.order_id = o.id
                      WHERE o.user_id = ? AND o.status IN ('paid','completed')", [$uid])->fetchColumn();

$wishlist = [];
$inquiries = [];
if ($accountTab === 'wishlist') {
    $wishlist = q(product_select_sql() . " JOIN wishlists w ON w.product_id = p.id
                  WHERE w.user_id = ? AND p.status = 'active' ORDER BY w.added_at DESC", [$uid])->fetchAll();
    [$owned, $wishIds] = viewer_product_context();
} elseif ($accountTab === 'inquiries') {
    $inquiries = q('SELECT * FROM inquiries WHERE user_id = ? ORDER BY created_at DESC', [$uid])->fetchAll();
}
$currentQuestion = array_search($user['security_question'], $questions, true);

$titles = ['profile' => 'My account', 'wishlist' => 'Wishlist', 'inquiries' => 'Support messages', 'security' => 'Password & security'];
$pageTitle = $titles[$accountTab];
$noIndex = true;
require __DIR__ . '/includes/head.php';
require __DIR__ . '/includes/header.php';
?>
<main id="main" class="container-site flex-1 pb-20 pt-28 lg:pt-32">
    <header class="flex flex-wrap items-end justify-between gap-4">
        <div>
            <p class="text-sm text-ink-dim">Hi, <?= e($user['first_name']) ?></p>
            <h1 class="display mt-1 text-4xl text-white"><?= e($titles[$accountTab]) ?></h1>
        </div>
        <dl class="flex flex-wrap gap-3 text-sm">
            <div class="panel px-4 py-2.5"><dt class="text-ink-faint">Orders</dt><dd class="font-semibold text-white"><?= (int)$stats['orders'] ?></dd></div>
            <div class="panel px-4 py-2.5"><dt class="text-ink-faint">Owned packs</dt><dd class="font-semibold text-white"><?= $ownedCount ?></dd></div>
            <?php if ((int)$stats['pending'] > 0): ?>
                <div class="panel px-4 py-2.5"><dt class="text-ink-faint">Awaiting payment check</dt><dd class="font-semibold text-warning"><?= (int)$stats['pending'] ?></dd></div>
            <?php endif; ?>
        </dl>
    </header>

    <div class="mt-8 grid grid-cols-1 gap-6 lg:grid-cols-[240px_minmax(0,1fr)] lg:items-start">
        <?php require __DIR__ . '/includes/partials/account-nav.php'; ?>

        <section aria-labelledby="tab-heading">
            <h2 id="tab-heading" class="sr-only"><?= e($titles[$accountTab]) ?></h2>

            <?php if ($accountTab === 'profile'): ?>
                <form method="post" action="<?= e(url('account.php')) ?>" class="panel panel-pad max-w-2xl space-y-5" novalidate>
                    <?= csrf_field() ?>
                    <input type="hidden" name="action" value="profile">
                    <div class="grid grid-cols-1 gap-5 sm:grid-cols-2">
                        <div class="field">
                            <label class="label" for="first_name">First name</label>
                            <input class="input" id="first_name" name="first_name" value="<?= old($old, 'first_name') ?>" autocomplete="given-name" required maxlength="50"<?= field_aria($errors, 'first_name') ?>>
                            <?= field_error($errors, 'first_name') ?>
                        </div>
                        <div class="field">
                            <label class="label" for="last_name">Last name</label>
                            <input class="input" id="last_name" name="last_name" value="<?= old($old, 'last_name') ?>" autocomplete="family-name" required maxlength="50"<?= field_aria($errors, 'last_name') ?>>
                            <?= field_error($errors, 'last_name') ?>
                        </div>
                    </div>
                    <div class="field">
                        <label class="label" for="email">Email address</label>
                        <input class="input" type="email" id="email" name="email" value="<?= old($old, 'email') ?>" autocomplete="email" required maxlength="150"<?= field_aria($errors, 'email') ?>>
                        <?= field_error($errors, 'email') ?>
                    </div>
                    <div class="field">
                        <label class="label" for="current_password">Current password <span class="font-normal text-ink-faint">(only needed to change your email)</span></label>
                        <input class="input" type="password" id="current_password" name="current_password" autocomplete="current-password" maxlength="200"<?= field_aria($errors, 'current_password') ?>>
                        <?= field_error($errors, 'current_password') ?>
                    </div>
                    <div class="flex flex-wrap items-center justify-between gap-3 pt-1">
                        <p class="text-[0.8125rem] text-ink-faint">Member since <?= e(format_date($user['created_at'])) ?></p>
                        <button type="submit" class="btn btn-primary">Save profile</button>
                    </div>
                </form>

            <?php elseif ($accountTab === 'wishlist'): ?>
                <?php if (!$wishlist): ?>
                    <div class="empty-state">
                        <?= icon('heart', 'w-8 h-8 text-ink-faint') ?>
                        <h3>Your wishlist is empty</h3>
                        <p>Tap the heart on any pack to save it here for later.</p>
                        <a href="<?= e(url('products.php')) ?>" class="btn btn-primary mt-2">Browse products</a>
                    </div>
                <?php else: ?>
                    <div class="product-grid lg:grid-cols-3">
                        <?php foreach ($wishlist as $p) { require __DIR__ . '/includes/partials/product-card.php'; } ?>
                    </div>
                <?php endif; ?>

            <?php elseif ($accountTab === 'inquiries'): ?>
                <div class="mb-5 flex flex-wrap items-center justify-between gap-3">
                    <p class="text-sm text-ink-dim">Messages you sent to support while logged in, with our replies.</p>
                    <a href="<?= e(url('contact.php')) ?>" class="btn btn-secondary btn-sm"><?= icon('plus', 'w-4 h-4') ?> New message</a>
                </div>
                <?php if (!$inquiries): ?>
                    <div class="empty-state">
                        <?= icon('message', 'w-8 h-8 text-ink-faint') ?>
                        <h3>No messages yet</h3>
                        <p>Questions about an order or a license? Support usually replies within a day.</p>
                    </div>
                <?php else: ?>
                    <ul class="space-y-4">
                        <?php foreach ($inquiries as $inq): ?>
                            <li class="panel panel-pad">
                                <div class="flex flex-wrap items-start justify-between gap-3">
                                    <div class="min-w-0">
                                        <h3 class="break-words font-semibold text-white"><?= e($inq['subject']) ?></h3>
                                        <p class="mt-0.5 text-[0.8125rem] text-ink-faint">
                                            Sent <?= e(format_date($inq['created_at'], true)) ?>
                                            <?php if ($inq['order_no']): ?> · Order <?= e($inq['order_no']) ?><?php endif; ?>
                                        </p>
                                    </div>
                                    <?= status_badge($inq['status']) ?>
                                </div>
                                <p class="mt-3 whitespace-pre-line break-words text-sm text-ink-dim"><?= e($inq['message']) ?></p>
                                <?php if ($inq['admin_reply']): ?>
                                    <div class="mt-4 rounded-xl border border-y2k-light/25 bg-y2k-light/5 p-4">
                                        <p class="text-[0.8125rem] font-medium text-y2k-light">Reply from support · <?= e(format_date($inq['replied_at'], true)) ?></p>
                                        <p class="mt-1.5 whitespace-pre-line break-words text-sm text-ink"><?= e($inq['admin_reply']) ?></p>
                                    </div>
                                <?php endif; ?>
                            </li>
                        <?php endforeach; ?>
                    </ul>
                <?php endif; ?>

            <?php else: /* security */ ?>
                <div class="grid max-w-2xl gap-6">
                    <form method="post" action="<?= e(url('account.php?tab=security')) ?>" class="panel panel-pad space-y-5" novalidate>
                        <?= csrf_field() ?>
                        <input type="hidden" name="action" value="password">
                        <h3 class="text-lg font-semibold text-white">Change password</h3>
                        <div class="field">
                            <label class="label" for="current_password">Current password</label>
                            <input class="input" type="password" id="current_password" name="current_password" autocomplete="current-password" required maxlength="200"<?= field_aria($errors, 'current_password') ?>>
                            <?= field_error($errors, 'current_password') ?>
                        </div>
                        <div class="grid grid-cols-1 gap-5 sm:grid-cols-2">
                            <div class="field">
                                <label class="label" for="password">New password</label>
                                <div class="input-group">
                                    <input class="input" type="password" id="password" name="password" autocomplete="new-password" required maxlength="72"<?= field_aria($errors, 'password') ?>>
                                    <button type="button" class="input-addon" data-toggle-password aria-label="Show password" aria-pressed="false"><?= icon('eye', 'w-5 h-5') ?></button>
                                </div>
                                <?= field_error($errors, 'password') ?>
                            </div>
                            <div class="field">
                                <label class="label" for="password_confirm">Confirm new password</label>
                                <input class="input" type="password" id="password_confirm" name="password_confirm" autocomplete="new-password" required maxlength="72"<?= field_aria($errors, 'password_confirm') ?>>
                                <?= field_error($errors, 'password_confirm') ?>
                            </div>
                        </div>
                        <ul class="grid grid-cols-1 gap-1.5 text-[0.8125rem] sm:grid-cols-2" data-password-rules="password" data-confirm="password_confirm" aria-label="Password requirements">
                            <li data-rule="len" class="text-ink-faint">✓ At least 8 characters</li>
                            <li data-rule="upper" class="text-ink-faint">✓ One uppercase letter</li>
                            <li data-rule="lower" class="text-ink-faint">✓ One lowercase letter</li>
                            <li data-rule="num" class="text-ink-faint">✓ One number</li>
                            <li data-rule="match" class="text-ink-faint">✓ Both passwords match</li>
                        </ul>
                        <div class="flex justify-end"><button type="submit" class="btn btn-primary">Change password</button></div>
                    </form>

                    <form method="post" action="<?= e(url('account.php?tab=security')) ?>" class="panel panel-pad space-y-5" novalidate>
                        <?= csrf_field() ?>
                        <input type="hidden" name="action" value="question">
                        <div>
                            <h3 class="text-lg font-semibold text-white">Security question</h3>
                            <p class="help mt-1">
                                <?= $user['security_question']
                                    ? 'Used to reset your password if you forget it. Current question: “' . e($user['security_question']) . '”'
                                    : 'You haven\'t set one yet. Without it, only support can reset your password.' ?>
                            </p>
                        </div>
                        <div class="field">
                            <label class="label" for="security_question">Question</label>
                            <select class="select" id="security_question" name="security_question" required<?= field_aria($errors, 'security_question') ?>>
                                <option value="">Choose a question…</option>
                                <?php foreach ($questions as $i => $qText): ?>
                                    <option value="<?= $i ?>"<?= (input('security_question') !== '' ? input('security_question') === (string)$i : $currentQuestion === $i) ? ' selected' : '' ?>><?= e($qText) ?></option>
                                <?php endforeach; ?>
                            </select>
                            <?= field_error($errors, 'security_question') ?>
                        </div>
                        <div class="grid grid-cols-1 gap-5 sm:grid-cols-2">
                            <div class="field">
                                <label class="label" for="security_answer">New answer</label>
                                <input class="input" id="security_answer" name="security_answer" required maxlength="60" autocomplete="off"<?= field_aria($errors, 'security_answer') ?>>
                                <?= field_error($errors, 'security_answer') ?>
                            </div>
                            <div class="field">
                                <label class="label" for="question_password">Current password</label>
                                <input class="input" type="password" id="question_password" name="question_password" autocomplete="current-password" required maxlength="200"<?= field_aria($errors, 'question_password') ?>>
                                <?= field_error($errors, 'question_password') ?>
                            </div>
                        </div>
                        <div class="flex justify-end"><button type="submit" class="btn btn-secondary">Update question</button></div>
                    </form>

                    <div class="panel panel-pad text-sm text-ink-dim">
                        <h3 class="text-lg font-semibold text-white">Sessions</h3>
                        <p class="mt-1">For your safety you're logged out automatically after 30 minutes of inactivity. Last login: <?= e(format_date($user['last_login_at'], true)) ?>.</p>
                    </div>
                </div>
            <?php endif; ?>
        </section>
    </div>
</main>
<?php require __DIR__ . '/includes/footer.php'; ?>
