<?php
/**
 * Side navigation shared by account.php and orders.php.
 * Expects $accountTab: profile | orders | wishlist | inquiries | security
 */
$accountLinks = [
    'profile'   => ['account.php', 'user', 'Profile'],
    'orders'    => ['orders.php', 'package', 'Orders & downloads'],
    'wishlist'  => ['account.php?tab=wishlist', 'heart', 'Wishlist'],
    'inquiries' => ['account.php?tab=inquiries', 'message', 'Support messages'],
    'security'  => ['account.php?tab=security', 'lock', 'Password & security'],
];
?>
<nav class="panel p-2 lg:sticky lg:top-[calc(var(--nav-h)+1.5rem)]" aria-label="Account">
    <ul class="flex gap-1 overflow-x-auto lg:flex-col">
        <?php foreach ($accountLinks as $key => [$href, $ico, $label]): ?>
            <li class="shrink-0">
                <a href="<?= e(url($href)) ?>"
                   class="flex items-center gap-3 rounded-xl px-3.5 py-2.5 text-sm transition-colors <?= $accountTab === $key ? 'bg-white/10 text-white' : 'text-ink-dim hover:bg-white/5 hover:text-white' ?>"
                   <?= $accountTab === $key ? 'aria-current="page"' : '' ?>>
                    <?= icon($ico, 'w-4 h-4 shrink-0') ?> <?= e($label) ?>
                </a>
            </li>
        <?php endforeach; ?>
    </ul>
</nav>
