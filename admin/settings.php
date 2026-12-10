<?php
/**
 * Admin → Settings: store texts and the receiving accounts shown at checkout
 * (kept in the settings table, so no code changes are needed).
 */
require dirname(__DIR__) . '/includes/bootstrap.php';
$admin = require_admin();
require __DIR__ . '/includes/admin.php';

// key => [label, help, rules, group]
$fields = [
    'support_email' => ['Support email', 'Shown on the Support page.', 'required|email|max:150', 'Store'],
    'hero_tagline'  => ['Homepage tagline', 'The sentence under the big title on the homepage.', 'required|min:10|max:240', 'Store'],
    'announcement'  => ['Footer notice', 'Small line at the bottom of every page. Leave empty to hide it.', 'max:240', 'Store'],
    'pay_gcash_name'   => ['GCash account name', 'Shown at checkout so customers can check they are paying the right account.', 'required|max:100', 'GCash'],
    'pay_gcash_number' => ['GCash mobile number', 'Example: 0917 123 4567', 'required|max:20|regex:/^[0-9 +]{11,20}$/', 'GCash'],
    'pay_maya_name'    => ['Maya account name', '', 'required|max:100', 'Maya'],
    'pay_maya_number'  => ['Maya mobile number', 'Example: 0917 123 4567', 'required|max:20|regex:/^[0-9 +]{11,20}$/', 'Maya'],
    'pay_bank_name'           => ['Bank', 'Example: BDO Unibank, BPI, UnionBank', 'required|max:60', 'Bank transfer'],
    'pay_bank_account_name'   => ['Account name', '', 'required|max:100', 'Bank transfer'],
    'pay_bank_account_number' => ['Account number', '', 'required|max:30|regex:/^[0-9 -]{6,30}$/', 'Bank transfer'],
];
$errors = [];
$values = [];
foreach ($fields as $key => $_) {
    $values[$key] = setting($key);
}

if (is_post()) {
    csrf_verify('admin/settings.php');
    foreach ($fields as $key => $_) {
        $values[$key] = input($key);
    }
    $errors = validate($values, array_map(fn($f) => $f[2], $fields), array_map(fn($f) => $f[0], $fields));
    if (!$errors) {
        $stmt = db()->prepare('INSERT INTO settings (setting_key, setting_value) VALUES (?, ?) ON DUPLICATE KEY UPDATE setting_value = VALUES(setting_value)');
        foreach ($values as $key => $value) {
            $stmt->execute([$key, $value]);
        }
        log_activity('update', 'settings', null, implode(', ', array_keys($values)));
        flash('success', 'Settings saved.');
        redirect('admin/settings.php');
    }
}

admin_start('Settings', 'settings.php');
?>
<div class="grid grid-cols-1 gap-6 xl:grid-cols-[minmax(0,1fr)_340px] xl:items-start">
    <form method="post" class="panel panel-pad max-w-2xl space-y-5" novalidate>
        <?= csrf_field() ?>
        <?php $group = null; foreach ($fields as $key => [$label, $help, , $fieldGroup]): ?>
            <?php if ($fieldGroup !== $group): $group = $fieldGroup; ?>
                <h2 class="<?= $key === 'support_email' ? '' : 'border-t border-white/10 pt-6 ' ?>flex items-center gap-2 font-semibold text-white"><?= icon($group === 'Store' ? 'store' : 'wallet', 'w-5 h-5 text-y2k-light') ?> <?= e($group === 'Store' ? 'Store' : 'Receiving account: ' . $group) ?></h2>
            <?php endif; ?>
            <div class="field">
                <label class="label" for="<?= e($key) ?>"><?= e($label) ?></label>
                <?php if ($key === 'support_email'): ?>
                    <input class="input" type="email" id="<?= e($key) ?>" name="<?= e($key) ?>" value="<?= e($values[$key]) ?>" maxlength="150"<?= field_aria($errors, $key) ?>>
                <?php elseif (str_starts_with($key, 'pay_')): ?>
                    <input class="input<?= str_contains($key, 'number') ? ' font-mono' : '' ?>" id="<?= e($key) ?>" name="<?= e($key) ?>" value="<?= e($values[$key]) ?>" maxlength="100"<?= field_aria($errors, $key) ?>>
                <?php else: ?>
                    <textarea class="textarea" id="<?= e($key) ?>" name="<?= e($key) ?>" rows="2" maxlength="240" data-counter="<?= e($key) ?>-count"<?= field_aria($errors, $key) ?>><?= e($values[$key]) ?></textarea>
                <?php endif; ?>
                <div class="flex justify-between gap-3"><?= field_error($errors, $key) ?: ($help !== '' ? '<p class="help">' . e($help) . '</p>' : '') ?><?php if (in_array($key, ['hero_tagline', 'announcement'], true)): ?><p class="help" id="<?= e($key) ?>-count"></p><?php endif; ?></div>
            </div>
        <?php endforeach; ?>
        <button type="submit" class="btn btn-primary">Save settings</button>
    </form>

    <aside class="panel panel-pad text-sm text-ink-dim">
        <h2 class="font-semibold text-white">Set in code</h2>
        <p class="mt-1">These live in <span class="font-mono text-ink">config/app.php</span> because they rarely change:</p>
        <dl class="mt-4 space-y-2">
            <div class="flex justify-between gap-3"><dt>Store name</dt><dd class="text-right text-white"><?= e(APP_NAME) ?></dd></div>
            <div class="flex justify-between gap-3"><dt>Team</dt><dd class="text-right text-white"><?= e(APP_TEAM) ?></dd></div>
            <div class="flex justify-between gap-3"><dt>Course</dt><dd class="text-right text-white"><?= e(APP_COURSE) ?></dd></div>
            <div class="flex justify-between gap-3"><dt>Currency</dt><dd class="text-right text-white"><?= e(STORE_CURRENCY_SYMBOL) ?></dd></div>
            <div class="flex justify-between gap-3"><dt>Session timeout</dt><dd class="text-right text-white"><?= SESSION_IDLE_TIMEOUT / 60 ?> min</dd></div>
            <div class="flex justify-between gap-3"><dt>Max image upload</dt><dd class="text-right text-white"><?= e(format_bytes(MAX_IMAGE_BYTES)) ?></dd></div>
            <div class="flex justify-between gap-3"><dt>Max product file</dt><dd class="text-right text-white"><?= e(format_bytes(MAX_PRODUCT_FILE_BYTES)) ?></dd></div>
            <div class="flex justify-between gap-3"><dt>PHP version</dt><dd class="text-right text-white"><?= e(PHP_VERSION) ?></dd></div>
        </dl>
    </aside>
</div>
<?php admin_end(); ?>
