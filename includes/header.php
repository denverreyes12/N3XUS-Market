<?php
/**
 * header.php — background layers, top navigation, mobile menu and flash messages.
 * Included right after head.php on every storefront page.
 */
$navUser = current_user();
$navCartCount = cart_count();
$navLinks = [
    'index.php'    => 'Home',
    'products.php' => 'Products',
    'about.php'    => 'About',
    'contact.php'  => 'Support',
];
$here = current_page();
if ($here === 'product.php') {
    $here = 'products.php';
}
?>
<div class="atmosphere" aria-hidden="true">
    <div class="atmosphere-glow"></div>
    <div class="atmosphere-grid"></div>
    <div class="atmosphere-scan"></div>
    <div class="atmosphere-noise"></div>
    <div class="atmosphere-bubbles">
        <?php foreach ([[6, 70, 22, 0], [18, 34, 30, 6], [31, 90, 26, 11], [47, 46, 34, 3], [62, 24, 24, 14], [74, 64, 38, 8], [88, 40, 28, 1], [95, 18, 32, 12]] as [$left, $size, $dur, $delay]): ?>
            <span class="bubble" style="left:<?= $left ?>%;width:<?= $size ?>px;height:<?= $size ?>px;animation-duration:<?= $dur ?>s;animation-delay:-<?= $delay ?>s"></span>
        <?php endforeach; ?>
    </div>
</div>

<header class="site-nav<?= ($solidNav ?? true) ? ' is-solid' : '' ?>" id="site-nav">
    <nav class="container-site flex h-full items-center justify-between gap-3" aria-label="Main">
        <a href="<?= e(url('index.php')) ?>" class="nav-brand" aria-label="<?= e(APP_NAME) ?> home"><?= e(APP_SHORT_NAME) ?></a>

        <div class="nav-pills absolute left-1/2 hidden -translate-x-1/2 lg:flex">
            <?php foreach ($navLinks as $file => $label): ?>
                <a href="<?= e(url($file)) ?>" class="nav-pill"<?= $here === $file ? ' aria-current="page"' : '' ?>><?= e($label) ?></a>
            <?php endforeach; ?>
        </div>

        <div class="flex items-center gap-2">
            <?php require __DIR__ . '/partials/theme-toggle.php'; ?>
            <a href="<?= e(url('products.php')) ?>#catalog-search" class="nav-action hidden sm:inline-flex" aria-label="Search products">
                <?= icon('search', 'w-[18px] h-[18px]') ?>
            </a>

            <?php if ($navUser): ?>
                <details class="relative" data-dropdown>
                    <summary class="nav-action list-none [&::-webkit-details-marker]:hidden" aria-label="Account menu for <?= e($navUser['first_name']) ?>">
                        <?= icon('user', 'w-[18px] h-[18px]') ?>
                        <span class="hidden max-w-[9rem] truncate text-sm md:inline lg:hidden xl:inline"><?= e($navUser['first_name']) ?></span>
                        <?= icon('chevron-down', 'hidden w-4 h-4 text-ink-dim md:block lg:hidden xl:block') ?>
                    </summary>
                    <div class="dropdown z-drawer">
                        <p class="truncate px-3 pb-2 pt-1.5 text-xs text-ink-faint">Signed in as <?= e($navUser['email']) ?></p>
                        <?php if ($navUser['role'] === 'admin'): ?>
                            <a href="<?= e(url('admin/index.php')) ?>"><?= icon('shield', 'w-4 h-4') ?> Admin panel</a>
                            <a href="<?= e(url('admin/account.php')) ?>"><?= icon('key', 'w-4 h-4') ?> My account &amp; password</a>
                        <?php else: ?>
                            <a href="<?= e(url('account.php')) ?>"><?= icon('user', 'w-4 h-4') ?> My account</a>
                            <a href="<?= e(url('orders.php')) ?>"><?= icon('package', 'w-4 h-4') ?> My orders &amp; downloads</a>
                            <a href="<?= e(url('account.php?tab=wishlist')) ?>"><?= icon('heart', 'w-4 h-4') ?> Wishlist</a>
                        <?php endif; ?>
                        <div class="divider my-1.5"></div>
                        <form method="post" action="<?= e(url('logout.php')) ?>">
                            <?= csrf_field() ?>
                            <button type="submit" class="!text-danger"><?= icon('logout', 'w-4 h-4') ?> Log out</button>
                        </form>
                    </div>
                </details>
            <?php else: ?>
                <a href="<?= e(url('login.php')) ?>" class="nav-action" aria-label="Log in">
                    <?= icon('user', 'w-[18px] h-[18px]') ?>
                    <span class="hidden text-sm md:inline lg:hidden xl:inline">Log in</span>
                </a>
            <?php endif; ?>

            <?php if (!is_admin()): /* admins can't order, so no cart for them */ ?>
            <a href="<?= e(url('cart.php')) ?>" class="nav-action" data-cart-open aria-label="Cart, <?= $navCartCount ?> item<?= $navCartCount === 1 ? '' : 's' ?>">
                <?= icon('cart', 'w-[18px] h-[18px]') ?>
                <span class="hidden text-sm md:inline lg:hidden xl:inline">Cart</span>
                <span class="cart-badge" data-cart-count<?= $navCartCount ? '' : ' hidden' ?>><?= $navCartCount ?></span>
            </a>
            <?php endif; ?>

            <button type="button" class="nav-action lg:hidden" data-dialog-open="mobile-menu" aria-label="Open menu" aria-haspopup="dialog">
                <?= icon('menu', 'w-5 h-5') ?>
            </button>
        </div>
    </nav>
</header>

<?php
// Back button on every page except the homepage. JS goes back in history when the visitor
// came from this site; otherwise (or without JS) the link opens a sensible parent page.
$backParents = ['product.php' => 'products.php', 'orders.php' => input('no') !== '' ? 'orders.php' : 'account.php',
                'checkout.php' => 'cart.php', 'reset-password.php' => 'forgot-password.php', 'forgot-password.php' => 'login.php'];
if (current_page() !== 'index.php'): ?>
<div class="back-bar container-site">
    <a href="<?= e(url($backParents[current_page()] ?? 'index.php')) ?>" class="back-btn" data-back><?= icon('arrow-left', 'w-4 h-4') ?> Back</a>
</div>
<?php endif; ?>

<dialog id="mobile-menu" class="mobile-menu" aria-label="Menu">
    <div class="container-site flex h-[var(--nav-h)] items-center justify-between">
        <span class="nav-brand"><?= e(APP_SHORT_NAME) ?></span>
        <button type="button" class="dialog-close" data-dialog-close aria-label="Close menu"><?= icon('x', 'w-6 h-6') ?></button>
    </div>
    <nav class="container-site mt-4 flex flex-col" aria-label="Mobile">
        <?php foreach ($navLinks as $file => $label): ?>
            <a href="<?= e(url($file)) ?>" class="mobile-link"<?= $here === $file ? ' aria-current="page"' : '' ?>><?= e($label) ?> <?= icon('chevron-right', 'w-5 h-5 text-ink-faint') ?></a>
        <?php endforeach; ?>
        <a href="<?= e(url('faq.php')) ?>" class="mobile-link">FAQ <?= icon('chevron-right', 'w-5 h-5 text-ink-faint') ?></a>
        <?php if ($navUser): ?>
            <?php if ($navUser['role'] === 'admin'): ?>
                <a href="<?= e(url('admin/index.php')) ?>" class="mobile-link">Admin panel <?= icon('chevron-right', 'w-5 h-5 text-ink-faint') ?></a>
                <a href="<?= e(url('admin/account.php')) ?>" class="mobile-link">My account &amp; password <?= icon('chevron-right', 'w-5 h-5 text-ink-faint') ?></a>
            <?php else: ?>
                <a href="<?= e(url('account.php')) ?>" class="mobile-link">My account <?= icon('chevron-right', 'w-5 h-5 text-ink-faint') ?></a>
                <a href="<?= e(url('orders.php')) ?>" class="mobile-link">My orders <?= icon('chevron-right', 'w-5 h-5 text-ink-faint') ?></a>
            <?php endif; ?>
            <form method="post" action="<?= e(url('logout.php')) ?>" class="mt-6">
                <?= csrf_field() ?>
                <button type="submit" class="btn btn-danger btn-block"><?= icon('logout', 'w-4 h-4') ?> Log out</button>
            </form>
        <?php else: ?>
            <div class="mt-6 grid grid-cols-2 gap-3">
                <a href="<?= e(url('login.php')) ?>" class="btn btn-secondary">Log in</a>
                <a href="<?= e(url('register.php')) ?>" class="btn btn-primary">Create account</a>
            </div>
        <?php endif; ?>
    </nav>
</dialog>

<div class="toast-region" id="toast-region" role="status" aria-live="polite">
    <?php foreach (take_flashes() as $f): ?>
        <div class="toast toast-<?= e($f['type']) ?>" data-toast>
            <?= icon($f['type'] === 'error' ? 'alert' : ($f['type'] === 'success' ? 'check-circle' : 'info'), 'w-5 h-5 shrink-0 mt-0.5 ' . ($f['type'] === 'error' ? 'text-danger' : ($f['type'] === 'success' ? 'text-success' : 'text-y2k-light'))) ?>
            <p class="flex-1"><?= e($f['message']) ?></p>
            <button type="button" class="toast-close" data-toast-close aria-label="Dismiss message"><?= icon('x', 'w-4 h-4') ?></button>
        </div>
    <?php endforeach; ?>
</div>
