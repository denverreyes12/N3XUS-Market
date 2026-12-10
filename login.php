<?php
/**
 * The ONE login page for customers and admins. Admins land on the admin dashboard
 * (or the admin page they were trying to open); customers go to their account.
 * Handles its own POST (validation errors re-render the form).
 * Security: CSRF token, rate limiting (5 failures / 15 min per email+IP),
 * session ID regenerated on success, only internal ?redirect= targets allowed.
 */
require __DIR__ . '/includes/bootstrap.php';

$redirectTo = input('redirect');

if (is_logged_in()) {
    redirect(after_login_path($redirectTo, current_user()));
}

$errors = [];
$old = ['email' => ''];

if (is_post()) {
    csrf_verify('login.php');
    $old['email'] = mb_strtolower(input('email'));
    $errors = validate($_POST, [
        'email'    => 'required|email|max:150',
        'password' => 'required|max:200',
    ]);

    if (!$errors) {
        $result = attempt_login($old['email'], (string)($_POST['password'] ?? ''));
        if ($result['user']) {
            login_user($result['user']);
            if ($result['user']['role'] === 'admin') {
                log_activity('login', 'user', (int)$result['user']['id'], 'Admin signed in');
            }
            flash('success', 'Welcome back, ' . $result['user']['first_name'] . '!');
            redirect(after_login_path($redirectTo, $result['user']));
        }
        $errors['form'] = $result['error'];
    }
}

$pageTitle = 'Log in';
$pageDescription = 'Log in to your ' . APP_NAME . ' account to check out and download your purchases.';
$noIndex = true;
require __DIR__ . '/includes/head.php';
require __DIR__ . '/includes/header.php';
?>
<main id="main" class="container-site flex flex-1 items-start justify-center pb-16 pt-32">
    <div class="w-full max-w-md">
        <h1 class="display text-4xl text-white">Log in</h1>
        <p class="mt-2 text-ink-dim">Access your orders, downloads and wishlist. Store admins sign in here too.</p>

        <form method="post" action="<?= e(url('login.php')) ?>" class="panel panel-pad mt-8 space-y-5" novalidate>
            <?= csrf_field() ?>
            <input type="hidden" name="redirect" value="<?= e($redirectTo) ?>">

            <?php if (!empty($errors['form'])): ?>
                <div class="alert alert-error" role="alert"><?= icon('alert', 'w-5 h-5 shrink-0') ?><span><?= e($errors['form']) ?></span></div>
            <?php endif; ?>

            <div class="field">
                <label class="label" for="email">Email address</label>
                <input class="input" type="email" id="email" name="email" value="<?= old($old, 'email') ?>" autocomplete="email" required maxlength="150" autofocus<?= field_aria($errors, 'email') ?>>
                <?= field_error($errors, 'email') ?>
            </div>

            <div class="field">
                <div class="flex items-center justify-between">
                    <label class="label" for="password">Password</label>
                    <a href="<?= e(url('forgot-password.php')) ?>" class="link text-[0.8125rem]">Forgot password?</a>
                </div>
                <div class="input-group">
                    <input class="input" type="password" id="password" name="password" autocomplete="current-password" required maxlength="200"<?= field_aria($errors, 'password') ?>>
                    <button type="button" class="input-addon" data-toggle-password aria-label="Show password" aria-pressed="false"><?= icon('eye', 'w-5 h-5') ?></button>
                </div>
                <?= field_error($errors, 'password') ?>
            </div>

            <button type="submit" class="btn btn-primary btn-lg btn-block">Log in <?= icon('arrow-right', 'w-4 h-4') ?></button>
        </form>

        <p class="mt-6 text-center text-sm text-ink-dim">
            New to <?= e(APP_NAME) ?>?
            <a class="link" href="<?= e(url('register.php' . ($redirectTo !== '' ? '?redirect=' . urlencode($redirectTo) : ''))) ?>">Create an account</a>
        </p>
    </div>
</main>
<?php require __DIR__ . '/includes/footer.php'; ?>
