<?php
/**
 * Customer registration. ALL rules are checked here on the server; the live
 * checklist in the browser is only a convenience.
 */
require __DIR__ . '/includes/bootstrap.php';

$redirectTo = input('redirect');
if (is_logged_in()) {
    redirect(after_login_path($redirectTo, current_user()));
}

$questions = security_questions();
$errors = [];
$old = ['first_name' => '', 'last_name' => '', 'email' => '', 'security_question' => '', 'security_answer' => ''];

if (is_post()) {
    csrf_verify('register.php');
    foreach ($old as $k => $_) {
        $old[$k] = input($k);
    }
    $old['email'] = mb_strtolower($old['email']);

    $errors = validate($_POST, [
        'first_name'        => 'required|name|max:50',
        'last_name'         => 'required|name|max:50',
        'email'             => 'required|email|max:150',
        'password'          => 'required|password',
        'password_confirm'  => 'required|same:password',
        'security_question' => 'required|in:' . implode(',', array_keys($questions)),
        'security_answer'   => 'required|min:2|max:60',
    ], ['password_confirm' => 'Password confirmation', 'security_question' => 'Security question', 'security_answer' => 'Security answer']);

    if (empty($_POST['terms'])) {
        $errors['terms'] = 'Please accept the license terms to create an account.';
    }

    // Duplicate email: checked explicitly (not by guessing from a database error).
    if (empty($errors['email'])) {
        $exists = q('SELECT 1 FROM users WHERE email = ?', [$old['email']])->fetchColumn();
        if ($exists) {
            $errors['email'] = 'An account with this email already exists. Log in or reset your password.';
        }
    }

    if (!$errors) {
        q('INSERT INTO users (first_name, last_name, email, password_hash, security_question, security_answer_hash)
           VALUES (?, ?, ?, ?, ?, ?)', [
            $old['first_name'],
            $old['last_name'],
            $old['email'],
            password_hash($_POST['password'], PASSWORD_DEFAULT),
            $questions[(int)$old['security_question']],
            password_hash(normalize_answer($old['security_answer']), PASSWORD_DEFAULT),
        ]);
        $user = q('SELECT id, first_name, email, role, status FROM users WHERE id = ?', [db()->lastInsertId()])->fetch();
        login_user($user);
        flash('success', 'Account created. Welcome to ' . APP_NAME . ', ' . $user['first_name'] . '!');
        redirect(after_login_path($redirectTo, $user));
    }
}

$pageTitle = 'Create account';
$pageDescription = 'Create a free ' . APP_NAME . ' account to buy and download creative assets.';
$noIndex = true;
require __DIR__ . '/includes/head.php';
require __DIR__ . '/includes/header.php';
?>
<main id="main" class="container-site flex flex-1 items-start justify-center pb-16 pt-32">
    <div class="w-full max-w-xl">
        <h1 class="display text-4xl text-white">Create account</h1>
        <p class="mt-2 text-ink-dim">Free, takes a minute. You'll need it to check out and download.</p>

        <form method="post" action="<?= e(url('register.php')) ?>" class="panel panel-pad mt-8 space-y-5" novalidate>
            <?= csrf_field() ?>
            <input type="hidden" name="redirect" value="<?= e($redirectTo) ?>">

            <?php if ($errors): ?>
                <div class="alert alert-error" role="alert"><?= icon('alert', 'w-5 h-5 shrink-0') ?><span>Please fix the <?= count($errors) === 1 ? 'field' : count($errors) . ' fields' ?> marked below.</span></div>
            <?php endif; ?>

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
                <input class="input" type="email" id="email" name="email" value="<?= old($old, 'email') ?>" autocomplete="email" required maxlength="150" data-check-email="email-live"<?= field_aria($errors, 'email') ?>>
                <?= field_error($errors, 'email') ?>
                <p class="help" id="email-live" aria-live="polite"></p>
            </div>

            <div class="grid grid-cols-1 gap-5 sm:grid-cols-2">
                <div class="field">
                    <label class="label" for="password">Password</label>
                    <div class="input-group">
                        <input class="input" type="password" id="password" name="password" autocomplete="new-password" required maxlength="72"<?= field_aria($errors, 'password') ?>>
                        <button type="button" class="input-addon" data-toggle-password aria-label="Show password" aria-pressed="false"><?= icon('eye', 'w-5 h-5') ?></button>
                    </div>
                    <?= field_error($errors, 'password') ?>
                </div>
                <div class="field">
                    <label class="label" for="password_confirm">Confirm password</label>
                    <div class="input-group">
                        <input class="input" type="password" id="password_confirm" name="password_confirm" autocomplete="new-password" required maxlength="72"<?= field_aria($errors, 'password_confirm') ?>>
                        <button type="button" class="input-addon" data-toggle-password aria-label="Show password" aria-pressed="false"><?= icon('eye', 'w-5 h-5') ?></button>
                    </div>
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

            <fieldset class="space-y-4 rounded-xl border border-white/10 p-4">
                <legend class="px-1 text-sm font-medium text-white">Account recovery</legend>
                <p class="help -mt-1">Used to reset your password without email. Pick something you'll remember.</p>
                <div class="field">
                    <label class="label" for="security_question">Security question</label>
                    <select class="select" id="security_question" name="security_question" required<?= field_aria($errors, 'security_question') ?>>
                        <option value="">Choose a question…</option>
                        <?php foreach ($questions as $i => $qText): ?>
                            <option value="<?= $i ?>"<?= $old['security_question'] === (string)$i ? ' selected' : '' ?>><?= e($qText) ?></option>
                        <?php endforeach; ?>
                    </select>
                    <?= field_error($errors, 'security_question') ?>
                </div>
                <div class="field">
                    <label class="label" for="security_answer">Answer</label>
                    <input class="input" id="security_answer" name="security_answer" value="<?= old($old, 'security_answer') ?>" required maxlength="60" autocomplete="off"<?= field_aria($errors, 'security_answer') ?>>
                    <p class="help">Not case-sensitive.</p>
                    <?= field_error($errors, 'security_answer') ?>
                </div>
            </fieldset>

            <div class="field">
                <label class="flex items-start gap-3 text-sm text-ink-dim">
                    <input type="checkbox" class="checkbox mt-0.5" name="terms" value="1"<?= !empty($_POST['terms']) ? ' checked' : '' ?><?= field_aria($errors, 'terms') ?>>
                    <span>I agree to the <a class="link" href="<?= e(url('license.php')) ?>" target="_blank" rel="noopener">license terms</a> and understand this is a school demo store with simulated payments.</span>
                </label>
                <?= field_error($errors, 'terms') ?>
            </div>

            <button type="submit" class="btn btn-primary btn-lg btn-block">Create account</button>
        </form>

        <p class="mt-6 text-center text-sm text-ink-dim">
            Already have an account?
            <a class="link" href="<?= e(url('login.php' . ($redirectTo !== '' ? '?redirect=' . urlencode($redirectTo) : ''))) ?>">Log in</a>
        </p>
    </div>
</main>
<?php require __DIR__ . '/includes/footer.php'; ?>
