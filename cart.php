<?php
/**
 * Full cart page. Totals are computed on the server from current database prices.
 * Remove / clear buttons post to api/cart.php (JS enhances them, they also work without JS).
 */
require __DIR__ . '/includes/bootstrap.php';

if (is_admin()) {
    flash('info', 'Admin accounts can\'t place orders. Log in with a customer account to buy.');
    redirect('admin/index.php');
}
$cart = cart_summary();
$pageTitle = 'Your cart';
$noIndex = true;
$bodyClass = 'page-cart';
require __DIR__ . '/includes/head.php';
require __DIR__ . '/includes/header.php';
?>
<main id="main" class="container-site flex-1 pb-20 pt-28 lg:pt-32">
    <h1 class="display text-4xl text-white sm:text-5xl">Your cart</h1>

    <?php if (!$cart['items']): ?>
        <div class="empty-state mt-8">
            <?= icon('cart', 'w-8 h-8 text-ink-faint') ?>
            <h2>Your cart is empty</h2>
            <p>Find a preset, template or sound pack you like and add it here.</p>
            <a href="<?= e(url('products.php')) ?>" class="btn btn-primary mt-2">Browse products</a>
        </div>
    <?php else: ?>
        <div class="mt-8 grid grid-cols-1 gap-8 lg:grid-cols-[minmax(0,1fr)_360px] lg:items-start">
            <section aria-label="Items in your cart">
                <ul class="space-y-3">
                    <?php foreach ($cart['items'] as $p): ?>
                        <li class="panel flex items-center gap-4 p-3 sm:p-4">
                            <a href="<?= e(url('product.php?slug=' . urlencode($p['slug']))) ?>" class="shrink-0">
                                <img src="<?= e(product_image_url($p)) ?>" alt="" width="128" height="96" class="h-16 w-20 rounded-lg object-cover sm:h-20 sm:w-28" loading="lazy">
                            </a>
                            <div class="min-w-0 flex-1">
                                <a href="<?= e(url('product.php?slug=' . urlencode($p['slug']))) ?>" class="line-clamp-2 font-medium text-white hover:text-y2k-light"><?= e($p['name']) ?></a>
                                <p class="mt-0.5 text-[0.8125rem] text-ink-faint"><?= e($p['category_name']) ?> · <?= e($p['sku']) ?> · Digital download</p>
                            </div>
                            <p class="font-tech text-lg tracking-[0.06em] text-white"><?= e(money($p['price'])) ?></p>
                            <form method="post" action="<?= e(url('api/cart.php')) ?>">
                                <?= csrf_field() ?>
                                <input type="hidden" name="action" value="remove">
                                <input type="hidden" name="product_id" value="<?= (int)$p['id'] ?>">
                                <input type="hidden" name="redirect" value="cart.php">
                                <button type="submit" class="btn btn-ghost btn-icon btn-sm" aria-label="Remove <?= e($p['name']) ?> from cart"><?= icon('trash', 'w-4 h-4') ?></button>
                            </form>
                        </li>
                    <?php endforeach; ?>
                </ul>
                <div class="mt-4 flex flex-wrap items-center justify-between gap-3">
                    <a href="<?= e(url('products.php')) ?>" class="link text-sm">← Keep shopping</a>
                    <form method="post" action="<?= e(url('api/cart.php')) ?>" data-confirm="Remove all items from your cart?" data-confirm-label="Clear cart">
                        <?= csrf_field() ?>
                        <input type="hidden" name="action" value="clear">
                        <input type="hidden" name="redirect" value="cart.php">
                        <button type="submit" class="btn btn-ghost btn-sm text-danger"><?= icon('trash', 'w-4 h-4') ?> Clear cart</button>
                    </form>
                </div>
            </section>

            <aside class="panel panel-pad lg:sticky lg:top-[calc(var(--nav-h)+1.5rem)]" aria-labelledby="summary-title">
                <h2 id="summary-title" class="text-lg font-semibold text-white">Order summary</h2>
                <dl class="mt-4 space-y-2 text-sm">
                    <div class="flex justify-between"><dt class="text-ink-dim">Items</dt><dd class="text-white"><?= $cart['count'] ?></dd></div>
                    <div class="flex justify-between"><dt class="text-ink-dim">Subtotal</dt><dd class="text-white"><?= e(money($cart['subtotal'])) ?></dd></div>
                    <div class="divider my-3"></div>
                    <div class="flex items-baseline justify-between"><dt class="font-medium text-white">Total</dt><dd class="font-tech text-2xl tracking-[0.06em] text-y2k-light"><?= e(money($cart['total'])) ?></dd></div>
                </dl>
                <a href="<?= e(url('checkout.php')) ?>" class="btn btn-primary btn-lg btn-block mt-6">Checkout <?= icon('arrow-right', 'w-4 h-4') ?></a>
                <p class="mt-3 flex items-start gap-2 text-[0.8125rem] text-ink-faint"><?= icon('lock', 'w-4 h-4 mt-px shrink-0') ?> Prices are checked again on the server at checkout.</p>
            </aside>
        </div>
    <?php endif; ?>
</main>
<?php require __DIR__ . '/includes/footer.php'; ?>
