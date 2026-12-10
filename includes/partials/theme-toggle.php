<?php
/**
 * Light / dark theme switch. The choice is saved in localStorage ('n3-theme') by
 * assets/js/app.js and applied before paint by the small script in head.php.
 * $toggleClass lets the admin header use a different button style.
 */
?>
<button type="button" class="<?= e($toggleClass ?? 'nav-action') ?> theme-toggle" data-theme-toggle aria-label="Switch to light theme" aria-pressed="false" title="Light / dark theme">
    <?= icon('moon', 'icon-moon w-[18px] h-[18px]') ?>
    <?= icon('sun', 'icon-sun w-[18px] h-[18px]') ?>
</button>
