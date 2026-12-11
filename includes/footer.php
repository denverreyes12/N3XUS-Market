<?php
/**
 * footer.php — site footer, the shared dialogs (cart drawer, quick view, confirm)
 * and the ONE JavaScript file. Closes </body></html>.
 * Dialog contents are filled by assets/js/app.js using our JSON APIs.
 */
$year = date('Y');
?>
<footer class="site-footer relative z-10 mt-24 border-t border-white/10 bg-void/90">
    <div class="container-site grid grid-cols-1 gap-10 py-14 md:grid-cols-12">
        <div class="md:col-span-5">
            <p class="display text-3xl text-white"><?= e(APP_SHORT_NAME) ?></p>
            <p class="mt-4 max-w-sm text-sm leading-relaxed text-ink-dim">
                <?= e(APP_NAME) ?> is a digital marketplace for affordable presets, templates, overlays, sound effects and graphics, built for student creators and freelancers.
            </p>
            <p class="mt-4 max-w-sm text-[0.8125rem] leading-relaxed text-ink-faint">
                A group project by <?= e(APP_TEAM) ?> (<?= e(APP_COURSE) ?>).
            </p>
        </div>
        <nav class="md:col-span-2" aria-label="Marketplace">
            <h2 class="tech-label text-white">Marketplace</h2>
            <ul class="mt-4 space-y-2.5 text-sm text-ink-dim">
                <li><a class="hover:text-white" href="<?= e(url('products.php')) ?>">All products</a></li>
                <li><a class="hover:text-white" href="<?= e(url('products.php?sort=popular')) ?>">Best sellers</a></li>
                <li><a class="hover:text-white" href="<?= e(url('products.php?sort=newest')) ?>">New arrivals</a></li>
                <li><a class="hover:text-white" href="<?= e(url('license.php')) ?>">License details</a></li>
            </ul>
        </nav>
        <nav class="md:col-span-2" aria-label="Account">
            <h2 class="tech-label text-white">Account</h2>
            <ul class="mt-4 space-y-2.5 text-sm text-ink-dim">
                <li><a class="hover:text-white" href="<?= e(url('account.php')) ?>">My account</a></li>
                <li><a class="hover:text-white" href="<?= e(url('orders.php')) ?>">Orders &amp; downloads</a></li>
                <li><a class="hover:text-white" href="<?= e(url('account.php?tab=wishlist')) ?>">Wishlist</a></li>
                <li><a class="hover:text-white" href="<?= e(url('cart.php')) ?>">Cart</a></li>
            </ul>
        </nav>
        <nav class="md:col-span-3" aria-label="Support">
            <h2 class="tech-label text-white">Support</h2>
            <ul class="mt-4 space-y-2.5 text-sm text-ink-dim">
                <li><a class="hover:text-white" href="<?= e(url('contact.php')) ?>">Contact us</a></li>
                <li><a class="hover:text-white" href="<?= e(url('faq.php')) ?>">FAQ</a></li>
                <li><a class="hover:text-white" href="<?= e(url('about.php#team')) ?>">Meet the team</a></li>
                <li><a class="hover:text-white" href="<?= e(url('forgot-password.php')) ?>">Reset password</a></li>
            </ul>
        </nav>
    </div>
    <div class="container-site flex flex-col gap-2 border-t border-white/10 py-6 text-xs text-ink-faint sm:flex-row sm:items-center sm:justify-between">
        <p>© <?= $year ?> <?= e(APP_NAME) ?> · <?= e(APP_TEAM) ?>, <?= e(APP_COURSE) ?></p>
        <?php if (setting('announcement') !== ''): ?>
            <p class="flex items-center gap-2"><?= icon('info', 'w-4 h-4 shrink-0 text-y2k-light') ?><?= e(setting('announcement')) ?></p>
        <?php endif; ?>
    </div>
</footer>

<!-- Cart drawer (filled from api/cart.php) -->
<dialog id="cart-drawer" class="drawer" aria-labelledby="cart-drawer-title">
    <div class="flex h-full flex-col">
        <div class="flex items-center justify-between border-b border-white/10 px-5 py-4">
            <h2 id="cart-drawer-title" class="display text-2xl text-white">Your cart</h2>
            <button type="button" class="dialog-close" data-dialog-close aria-label="Close cart"><?= icon('x', 'w-6 h-6') ?></button>
        </div>
        <div class="flex-1 overflow-y-auto px-5 py-4" data-cart-items aria-live="polite">
            <div class="space-y-3" aria-hidden="true">
                <div class="skeleton h-20"></div><div class="skeleton h-20"></div>
            </div>
        </div>
        <div class="border-t border-white/10 bg-void/60 px-5 py-5">
            <div class="mb-4 flex items-baseline justify-between">
                <span class="text-sm text-ink-dim">Subtotal</span>
                <span class="font-tech text-2xl tracking-[0.06em] text-y2k-light" data-cart-subtotal>—</span>
            </div>
            <a href="<?= e(url('checkout.php')) ?>" class="btn btn-primary btn-lg btn-block" data-cart-checkout>Checkout</a>
            <a href="<?= e(url('cart.php')) ?>" class="btn btn-ghost btn-block mt-2">View full cart</a>
        </div>
    </div>
</dialog>

<!-- Product quick view (filled from api/product.php) -->
<dialog id="quick-view" class="modal" aria-labelledby="qv-title">
    <div class="relative grid grid-cols-1 max-h-[calc(100dvh-2rem)] overflow-y-auto md:grid-cols-2">
        <button type="button" class="dialog-close absolute right-3 top-3 z-10 bg-void/70" data-dialog-close aria-label="Close preview"><?= icon('x', 'w-5 h-5') ?></button>
        <div class="flex items-center bg-deep">
            <img data-qv-image alt="" class="aspect-[4/3] w-full object-cover" width="800" height="600">
        </div>
        <div class="flex flex-col gap-3 p-6 sm:p-8">
            <p class="tech-label text-y2k-light" data-qv-category></p>
            <h2 id="qv-title" class="text-2xl font-semibold text-white" data-qv-title>Loading…</h2>
            <div class="flex items-center gap-2 text-sm text-ink-faint" data-qv-rating></div>
            <p class="font-tech text-2xl tracking-[0.06em] text-y2k-light" data-qv-price></p>
            <p class="text-sm leading-relaxed text-ink-dim" data-qv-desc></p>
            <ul class="space-y-1.5 text-sm text-ink-dim" data-qv-included></ul>
            <p class="text-[0.8125rem] text-ink-faint" data-qv-software></p>
            <div class="mt-auto flex flex-col gap-2 pt-3 sm:flex-row">
                <button type="button" class="btn btn-primary flex-1" data-qv-add<?= is_admin() ? ' data-admin-hide hidden' : '' ?>><?= icon('cart', 'w-4 h-4') ?> <span data-btn-label>Add to cart</span></button>
                <a href="<?= e(url('orders.php')) ?>" class="btn btn-primary flex-1" data-qv-state hidden></a>
                <a href="<?= e(url('products.php')) ?>" class="btn btn-secondary flex-1" data-qv-link>Full details</a>
            </div>
        </div>
    </div>
</dialog>

<!-- Confirmation dialog for destructive actions (forms with data-confirm) -->
<dialog id="confirm-dialog" class="modal max-w-md" aria-labelledby="confirm-title">
    <div class="p-6">
        <h2 id="confirm-title" class="text-lg font-semibold text-white">Are you sure?</h2>
        <p class="mt-2 text-sm text-ink-dim" data-confirm-message></p>
        <div class="mt-6 flex justify-end gap-2">
            <button type="button" class="btn btn-secondary" data-dialog-close>Cancel</button>
            <button type="button" class="btn btn-danger" data-confirm-ok>Confirm</button>
        </div>
    </div>
</dialog>

<script src="<?= e(asset('assets/js/app.js')) ?>" defer></script>
<?php foreach ($pageScripts ?? [] as $script): ?>
<script src="<?= e(asset($script)) ?>" defer></script>
<?php endforeach; ?>
</body>
</html>
