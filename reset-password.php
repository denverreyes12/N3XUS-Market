<?php
/**
 * Set a new password with a one-time reset token.
 * The token comes from (in order): the form, the ?token= link an admin shared,
 * or the session after a correct security answer. Tokens are stored hashed,
 * expire, and are marked used so they only work once.
 */
require __DIR__ . '/includes/bootstrap.php';

$token = strtolower(trim((string)($_POST['token'] ?? $_GET['token'] ?? $_SESSION['reset_token'] ?? '')));
$reset = $token !== '' ? find_valid_reset($token) : null;
$fromSession = isset($_SESSION['reset_token']) && hash_equals((string)$_SESSION['reset_token'], $token);
$errors = [];

if (is_post()) {
    csrf_verify('reset-password.php');
    $errors = validate($_POST, [
        'password'         => 'required|password',
        'password_confirm' => 'required|same:password',
    ], ['password_confirm' => 'Password confirmation']);

    if (!$reset) {
        $errors['token'] = 'This reset code is invalid, expired or already used. Start again or ask support for a new code.';
    }

    if (!$errors) {
        db()->beginTransaction();
        q('UPDATE users SET password_hash = ? WHERE id = ?', [password_hash($_POST['password'], PASSWORD_DEFAULT), $reset['user_id']]);
        q('UPDATE password_resets SET used_at = NOW() WHERE user_id = ? AND used_at IS NULL', [$reset['user_id']]);
        db()->commit();

        clear_failed_logins($reset['email']);
        clear_failed_logins('reset:' . $reset['email']);
        unset($_SESSION['reset_token']);
        if (is_logged_in()) {
            logout_user(); // someone else's session must not survive a password change
        }
        flash('success', 'Password updated. You can log in with your new password now.');
        redirect('login.php');
    }
}

$pageTitle = 'Set a new password';
$noIndex = true;
require __DIR__ . '/includes/head.php';
require __DIR__ . '/includes/header.php';
?>
<main id="main" class="container-site flex flex-1 items-start justify-center pb-16 pt-32">
    <div class="w-full max-w-md">
        <h1 class="display text-4xl text-white">New password</h1>
        <?php if ($reset): ?>
            <p class="mt-2 text-ink-dim">Resetting the password for <strong class="font-medium text-white"><?= e($reset['email']) ?></strong>. This code expires <?= e(format_date($reset['expires_at'], true)) ?>.</p>
        <?php else: ?>
            <p class="mt-2 text-ink-dim">Paste the reset code you got from support, then choose a new password.</p>
        <?php endif; ?>

        <form method="post" action="<?= e(url('reset-password.php')) ?>" class="panel panel-pad mt-8 space-y-5" novalidate>
            <?= csrf_field() ?>

            <?php if ($token !== '' && !$reset): ?>
                <div class="alert alert-error" role="alert"><?= icon('alert', 'w-5 h-5 shrink-0') ?><span>This reset code is invalid, expired or already used.</span></div>
            <?php endif; ?>

            <?php if ($reset && $fromSession): ?>
                <input type="hidden" name="token" value="<?= e($token) ?>">
            <?php else: ?>
                <div class="field">
                    <label class="label" for="token">Reset code</label>
                    <input class="input font-mono text-sm" id="token" name="token" value="<?= e($reset ? $token : '') ?>" required maxlength="48" autocomplete="off" spellcheck="false"<?= field_aria($errors, 'token') ?>>
                    <p class="help">48 letters and numbers. Codes from support last <?= ADMIN_RESET_TOKEN_HOURS ?> hours and work once.</p>
                    <?= field_error($errors, 'token') ?>
                </div>
            <?php endif; ?>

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
                <div class="input-group">
                    <input class="input" type="password" id="password_confirm" name="password_confirm" autocomplete="new-password" required maxlength="72"<?= field_aria($errors, 'password_confirm') ?>>
                    <button type="button" class="input-addon" data-toggle-password aria-label="Show password" aria-pressed="false"><?= icon('eye', 'w-5 h-5') ?></button>
                </div>
                <?= field_error($errors, 'password_confirm') ?>
            </div>
            <ul class="grid gap-1.5 text-[0.8125rem]" data-password-rules="password" data-confirm="password_confirm" aria-label="Password requirements">
                <li data-rule="len" class="text-ink-faint">✓ At least 8 characters</li>
                <li data-rule="upper" class="text-ink-faint">✓ One uppercase letter</li>
                <li data-rule="lower" class="text-ink-faint">✓ One lowercase letter</li>
                <li data-rule="num" class="text-ink-faint">✓ One number</li>
                <li data-rule="match" class="text-ink-faint">✓ Both passwords match</li>
            </ul>
            <button type="submit" class="btn btn-primary btn-lg btn-block">Save new password</button>
        </form>
        <p class="mt-6 text-center text-sm text-ink-dim"><a class="link" href="<?= e(url('forgot-password.php?restart=1')) ?>">Start over</a> · <a class="link" href="<?= e(url('login.php')) ?>">Log in</a></p>
    </div>
</main>
<?php require __DIR__ . '/includes/footer.php'; ?>
