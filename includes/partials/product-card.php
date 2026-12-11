<?php
/**
 * One product card. Expects:
 *   $p        product row from search_products()/featured_products()
 *   $owned    (optional) array product_id => 'owned'|'pending' for the logged-in user
 *   $wishIds  (optional) array of product ids in the user's wishlist
 *
 * The forms post to the JSON APIs; app.js intercepts them (no reload), and without
 * JavaScript the API redirects back here with a flash message.
 */
$owned = $owned ?? [];
$wishIds = $wishIds ?? [];
$pid = (int)$p['id'];
$state = $owned[$pid] ?? null;
$inWish = in_array($pid, $wishIds, true);
$back = e($cardBack ?? safe_internal_path(substr($_SERVER['REQUEST_URI'] ?? '', strlen(BASE_URL)), 'products.php'));
?>
<article class="product-card reveal">
    <div class="product-media">
        <img src="<?= e(product_image_url($p)) ?>" alt="<?= e($p['name']) ?> preview image" width="800" height="600" loading="lazy" decoding="async">
        <span class="product-tag"><span class="cat-dot cat-<?= e($p['category_slug']) ?>" aria-hidden="true"></span> <?= e($p['category_name']) ?></span>
    </div>
    <div class="product-body">
        <h3 class="product-title"><a href="<?= e(url('product.php?slug=' . urlencode($p['slug']))) ?>"><?= e($p['name']) ?></a></h3>
        <p class="line-clamp-2 text-sm leading-relaxed text-ink-dim"><?= e($p['short_desc']) ?></p>
        <div class="flex items-center justify-between gap-2">
            <span class="product-price"><?= e(money($p['price'])) ?></span>
            <span class="product-meta">
                <?php if ((int)$p['review_count'] > 0): ?>
                    <?= icon('star', 'w-3.5 h-3.5 text-[#ffc857]') ?>
                    <span><span class="sr-only">Rated </span><?= e(number_format((float)$p['avg_rating'], 1)) ?> <span class="sr-only">out of 5 from</span> (<?= (int)$p['review_count'] ?>)</span>
                <?php else: ?>
                    <span>New</span>
                <?php endif; ?>
            </span>
        </div>
        <div class="product-actions">
            <?php if (is_admin()): ?>
                <a href="<?= e(url('product.php?slug=' . urlencode($p['slug']))) ?>" class="btn btn-secondary btn-sm flex-1"><?= icon('eye', 'w-4 h-4') ?> View</a>
            <?php elseif ($state === 'owned'): ?>
                <a href="<?= e(url('orders.php')) ?>" class="btn btn-secondary btn-sm flex-1"><?= icon('download', 'w-4 h-4') ?> Owned</a>
            <?php else: ?>
                <form method="post" action="<?= e(url('api/cart.php')) ?>" class="flex-1" data-cart-add>
                    <?= csrf_field() ?>
                    <input type="hidden" name="action" value="add">
                    <input type="hidden" name="product_id" value="<?= $pid ?>">
                    <input type="hidden" name="redirect" value="<?= $back ?>">
                    <button type="submit" class="btn btn-primary btn-sm w-full" aria-label="Add <?= e($p['name']) ?> to cart"><?= icon('cart', 'w-4 h-4') ?> <span data-btn-label>Add to cart</span></button>
                </form>
            <?php endif; ?>
            <button type="button" class="btn btn-secondary btn-sm btn-icon" data-quick-view="<?= e($p['slug']) ?>" aria-label="Quick view <?= e($p['name']) ?>"><?= icon('eye', 'w-4 h-4') ?></button>
            <form method="post" action="<?= e(url('api/wishlist.php')) ?>" data-wishlist>
                <?= csrf_field() ?>
                <input type="hidden" name="product_id" value="<?= $pid ?>">
                <input type="hidden" name="redirect" value="<?= $back ?>">
                <button type="submit" class="btn btn-secondary btn-sm btn-icon wish-btn" aria-pressed="<?= $inWish ? 'true' : 'false' ?>" aria-label="<?= $inWish ? 'Remove from' : 'Save to' ?> wishlist"><?= icon('heart', 'w-4 h-4') ?></button>
            </form>
        </div>
    </div>
</article>
