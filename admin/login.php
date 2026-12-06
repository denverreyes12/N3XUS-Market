<?php
/**
 * Admin login. Same rate limiting as the customer login; a correct password for a
 * customer account is refused here (and counted as a failed attempt).
 */
require dirname(__DIR__) . '/includes/bootstrap.php';

if (is_admin()) {
    redirect('admin/index.php');
}

$errors = [];
$email = '';
if (is_post()) {
    csrf_verify('admin/login.php');
    $email = mb_strtolower(input('email'));
    $errors = validate($_POST, ['email' => 'required|email|max:150', 'password' => 'required|max:200']);
    if (!$errors) {
        $result = attempt_login($email, (string)$_POST['password']);
        if ($result['user'] && $result['user']['role'] === 'admin') {
            login_user($result['user']);
            log_activity('login', 'user', (int)$result['user']['id'], 'Admin signed in');
            flash('success', 'Welcome back, ' . $result['user']['first_name'] . '.');
            redirect('admin/index.php');
        }
        if ($result['user']) {
            record_failed_login($email); // valid customer, wrong door
            $errors['form'] = 'This account doesn\'t have admin access.';
        } else {
            $errors['form'] = $result['error'];
        }
    }
}

$pageTitle = 'Admin login';
$noIndex = true;
$bodyClass = 'no-effects';
require dirname(__DIR__) . '/includes/head.php';
?>
<main id="main" class="flex min-h-screen items-center justify-center px-4 py-16">
    <div class="w-full max-w-sm">
        <div class="text-center">
            <a href="<?= e(url('index.php')) ?>" class="nav-brand text-3xl"><?= e(APP_SHORT_NAME) ?></a>
            <h1 class="mt-6 text-2xl font-semibold text-white">Admin sign in</h1>
            <p class="mt-1 text-sm text-ink-dim">Store staff only.</p>
        </div>

        <?php foreach (take_flashes() as $f): ?>
            <p class="alert alert-<?= $f['type'] === 'error' ? 'error' : 'info' ?> mt-6" role="status"><?= e($f['message']) ?></p>
        <?php endforeach; ?>

        <form method="post" action="<?= e(url('admin/login.php')) ?>" class="panel panel-pad mt-6 space-y-5" novalidate>
            <?= csrf_field() ?>
            <?php if (!empty($errors['form'])): ?>
                <div class="alert alert-error" role="alert"><?= icon('alert', 'w-5 h-5 shrink-0') ?><span><?= e($errors['form']) ?></span></div>
            <?php endif; ?>
            <div class="field">
                <label class="label" for="email">Email</label>
                <input class="input" type="email" id="email" name="email" value="<?= e($email) ?>" autocomplete="username" required maxlength="150" autofocus<?= field_aria($errors, 'email') ?>>
                <?= field_error($errors, 'email') ?>
            </div>
            <div class="field">
                <label class="label" for="password">Password</label>
                <div class="input-group">
                    <input class="input" type="password" id="password" name="password" autocomplete="current-password" required maxlength="200"<?= field_aria($errors, 'password') ?>>
                    <button type="button" class="input-addon" data-toggle-password aria-label="Show password" aria-pressed="false"><?= icon('eye', 'w-5 h-5') ?></button>
                </div>
                <?= field_error($errors, 'password') ?>
            </div>
            <button type="submit" class="btn btn-primary btn-lg btn-block"><?= icon('shield', 'w-4 h-4') ?> Sign in</button>
        </form>
        <p class="mt-6 text-center text-sm text-ink-faint"><a class="hover:text-white" href="<?= e(url('index.php')) ?>">← Back to the store</a></p>
    </div>
</main>
<script src="<?= e(asset('assets/js/app.js')) ?>" defer></script>
</body>
</html>
