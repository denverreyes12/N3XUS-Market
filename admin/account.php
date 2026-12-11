<?php
/**
 * Admin → My account: the signed-in administrator's own name, email and password.
 * Changing the email or password needs the current password. Every change is logged.
 */
require dirname(__DIR__) . '/includes/bootstrap.php';
$admin = require_admin();
require __DIR__ . '/includes/admin.php';

$aid = (int)$admin['id'];
$errors = [];
$old = ['first_name' => $admin['first_name'], 'last_name' => $admin['last_name'], 'email' => $admin['email']];

$checkPassword = static function (string $password) use ($aid): bool {
    $hash = (string)q('SELECT password_hash FROM users WHERE id = ?', [$aid])->fetchColumn();
    return $password !== '' && password_verify($password, $hash);
};

if (is_post()) {
    csrf_verify('admin/account.php');
    $action = input('action');

    if ($action === 'profile') {
        foreach ($old as $k => $_) {
            $old[$k] = input($k);
        }
        $old['email'] = mb_strtolower($old['email']);
        $errors = validate($old, [
            'first_name' => 'required|name|max:50',
            'last_name'  => 'required|name|max:50',
            'email'      => 'required|email|max:150',
        ]);
        if ($old['email'] !== $admin['email'] && empty($errors['email'])) {
            if (q('SELECT 1 FROM users WHERE email = ? AND id <> ?', [$old['email'], $aid])->fetchColumn()) {
                $errors['email'] = 'Another account already uses this email.';
            } elseif (!$checkPassword((string)($_POST['profile_password'] ?? ''))) {
                $errors['profile_password'] = 'Enter your current password to change your email.';
            }
        }
        if (!$errors) {
            q('UPDATE users SET first_name = ?, last_name = ?, email = ? WHERE id = ?', [$old['first_name'], $old['last_name'], $old['email'], $aid]);
            log_activity('update', 'admin account', $aid, 'Profile details');
            flash('success', 'Your details were saved.');
            redirect('admin/account.php');
        }
    } elseif ($action === 'password') {
        $errors = validate($_POST, [
            'current_password' => 'required|max:200',
            'password'         => 'required|password',
            'password_confirm' => 'required|same:password',
        ], ['current_password' => 'Current password', 'password' => 'New password', 'password_confirm' => 'Password confirmation']);
        if (empty($errors['current_password']) && !$checkPassword((string)$_POST['current_password'])) {
            $errors['current_password'] = 'Your current password is incorrect.';
        }
        if (!$errors && hash_equals((string)$_POST['current_password'], (string)$_POST['password'])) {
            $errors['password'] = 'Choose a password different from your current one.';
        }
        if (!$errors) {
            q('UPDATE users SET password_hash = ? WHERE id = ?', [password_hash($_POST['password'], PASSWORD_DEFAULT), $aid]);
            q('UPDATE password_resets SET used_at = NOW() WHERE user_id = ? AND used_at IS NULL', [$aid]);
            session_regenerate_id(true);
            log_activity('update', 'admin account', $aid, 'Password changed');
            flash('success', 'Password changed. Use the new password next time you log in.');
            redirect('admin/account.php');
        }
    } else {
        redirect('admin/account.php');
    }
}

admin_start('My account', 'account.php');
?>
<div class="grid max-w-3xl grid-cols-1 gap-6">
    <form method="post" class="panel panel-pad space-y-5" novalidate>
        <?= csrf_field() ?>
        <input type="hidden" name="action" value="profile">
        <h2 class="flex items-center gap-2 font-semibold text-white"><?= icon('user', 'w-5 h-5 text-y2k-light') ?> Your details</h2>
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
            <label class="label" for="email">Email address (used to log in)</label>
            <input class="input" type="email" id="email" name="email" value="<?= old($old, 'email') ?>" autocomplete="email" required maxlength="150"<?= field_aria($errors, 'email') ?>>
            <?= field_error($errors, 'email') ?>
        </div>
        <div class="field">
            <label class="label" for="profile_password">Current password <span class="font-normal text-ink-faint">(only needed to change your email)</span></label>
            <input class="input" type="password" id="profile_password" name="profile_password" autocomplete="current-password" maxlength="200"<?= field_aria($errors, 'profile_password') ?>>
            <?= field_error($errors, 'profile_password') ?>
        </div>
        <div class="flex justify-end"><button type="submit" class="btn btn-primary">Save details</button></div>
    </form>

    <form method="post" class="panel panel-pad space-y-5" novalidate>
        <?= csrf_field() ?>
        <input type="hidden" name="action" value="password">
        <div>
            <h2 class="flex items-center gap-2 font-semibold text-white"><?= icon('key', 'w-5 h-5 text-y2k-light') ?> Change password</h2>
            <p class="help mt-1">Change the demo password before the store goes live. The change is recorded in the activity log.</p>
        </div>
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

    <p class="text-sm text-ink-dim">Last login: <?= e(format_date($admin['last_login_at'], true)) ?>. You're logged out automatically after <?= SESSION_IDLE_TIMEOUT / 60 ?> minutes of inactivity.</p>
</div>
<?php admin_end(); ?>
