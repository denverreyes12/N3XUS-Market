<?php
/**
 * Product details: product.php?slug=…
 * Shows the product, buying options for this visitor (buy / pending / owned),
 * reviews with a form for verified buyers, and related products.
 */
require __DIR__ . '/includes/bootstrap.php';

$slug = input('slug');
$product = preg_match('/^[a-z0-9-]{1,140}$/', $slug) ? find_product_by_slug($slug) : null;
if (!$product) {
    require __DIR__ . '/404.php';
    exit;
}
$pid = (int)$product['id'];
$user = current_user();
[$ownedMap, $wishIds] = viewer_product_context();
$state = $ownedMap[$pid] ?? null; // owned | pending | null
$inWish = in_array($pid, $wishIds, true);
$inCart = in_array($pid, cart_product_ids(), true);

$reviews = product_reviews($pid);
$reviewVoteSummaries = review_vote_summaries(
    array_column($reviews, 'id'),
    $user ? (int)$user['id'] : null
);
$myReview = $user ? q('SELECT * FROM reviews WHERE product_id = ? AND user_id = ?', [$pid, $user['id']])->fetch() : null;
$isAdmin = $user && $user['role'] === 'admin';
$canReview = $user && !$isAdmin && $state === 'owned' && user_can_review((int)$user['id'], $pid);
$distribution = array_fill(1, 5, 0);
foreach ($reviews as $r) {
    $distribution[(int)$r['rating']]++;
}
$included = included_list($product['whats_included']);
$related = related_products($product);
$back = 'product.php?slug=' . urlencode($product['slug']);

$pageTitle = $product['name'];
$pageDescription = $product['short_desc'];
$pageImage = product_image_url($product);
require __DIR__ . '/includes/head.php';
require __DIR__ . '/includes/header.php';
?>
<main id="main" class="container-site flex-1 pb-20 pt-28 lg:pt-32">
    <nav aria-label="Breadcrumb" class="text-sm text-ink-faint">
        <ol class="flex flex-wrap items-center gap-1.5">
            <li><a class="hover:text-white" href="<?= e(url('products.php')) ?>">Products</a></li>
            <li aria-hidden="true"><?= icon('chevron-right', 'w-3.5 h-3.5') ?></li>
            <li><a class="hover:text-white" href="<?= e(url('products.php?category=' . urlencode($product['category_slug']))) ?>"><?= e($product['category_name']) ?></a></li>
            <li aria-hidden="true"><?= icon('chevron-right', 'w-3.5 h-3.5') ?></li>
            <li class="truncate text-ink-dim" aria-current="page"><?= e($product['name']) ?></li>
        </ol>
    </nav>

    <div class="mt-6 grid grid-cols-1 gap-8 lg:grid-cols-[minmax(0,1.15fr)_minmax(0,1fr)] lg:gap-12">
        <div>
            <a href="<?= e(product_image_url($product)) ?>" target="_blank" rel="noopener" class="group block overflow-hidden rounded-2xl border border-line bg-deep" aria-label="Open full-size preview of <?= e($product['name']) ?>">
                <img src="<?= e(product_image_url($product)) ?>" alt="<?= e($product['name']) ?> preview image" width="1200" height="900" class="aspect-[4/3] w-full object-cover transition-transform duration-500 group-hover:scale-[1.02]" fetchpriority="high">
            </a>
            <p class="mt-2 text-[0.8125rem] text-ink-faint">Preview image. The download contains the full-quality files.</p>
        </div>

        <div class="flex flex-col gap-5">
            <div>
                <a href="<?= e(url('products.php?category=' . urlencode($product['category_slug']))) ?>" class="inline-flex items-center gap-2 text-sm text-ink-dim hover:text-white">
                    <span class="cat-dot cat-<?= e($product['category_slug']) ?>" aria-hidden="true"></span><?= e($product['category_name']) ?>
                </a>
                <h1 class="mt-2 text-3xl font-semibold leading-tight text-white sm:text-4xl"><?= e($product['name']) ?></h1>
                <div class="mt-3 flex flex-wrap items-center gap-3 text-sm text-ink-dim">
                    <?php if ((int)$product['review_count'] > 0): ?>
                        <?= star_rating((float)$product['avg_rating']) ?>
                        <a href="#reviews" class="hover:text-white"><?= number_format((float)$product['avg_rating'], 1) ?> · <?= (int)$product['review_count'] ?> review<?= (int)$product['review_count'] === 1 ? '' : 's' ?></a>
                    <?php else: ?>
                        <span>No reviews yet</span>
                    <?php endif; ?>
                    <span aria-hidden="true">·</span>
                    <span><?= number_format((int)$product['downloads_count']) ?> downloads</span>
                </div>
            </div>

            <p class="font-tech text-4xl tracking-[0.06em] text-y2k-light"><?= e(money($product['price'])) ?></p>
            <p class="leading-relaxed text-ink-dim"><?= e($product['short_desc']) ?></p>

            <div class="flex flex-col gap-3 sm:flex-row">
                <?php if ($isAdmin): ?>
                    <a href="<?= e(url('admin/product-edit.php?id=' . $pid)) ?>" class="btn btn-secondary btn-lg flex-1"><?= icon('edit', 'w-5 h-5') ?> Edit in admin panel</a>
                <?php elseif ($state === 'owned'): ?>
                    <a href="<?= e(url('orders.php')) ?>" class="btn btn-primary btn-lg flex-1"><?= icon('download', 'w-5 h-5') ?> You own this · Download</a>
                <?php elseif ($state === 'pending'): ?>
                    <a href="<?= e(url('orders.php')) ?>" class="btn btn-secondary btn-lg flex-1"><?= icon('clock', 'w-5 h-5') ?> Payment being verified</a>
                <?php else: ?>
                    <form method="post" action="<?= e(url('api/cart.php')) ?>" class="flex-1" data-cart-add>
                        <?= csrf_field() ?>
                        <input type="hidden" name="action" value="add">
                        <input type="hidden" name="product_id" value="<?= $pid ?>">
                        <input type="hidden" name="redirect" value="<?= e($back) ?>">
                        <button type="submit" class="btn btn-primary btn-lg w-full"<?= $inCart ? ' data-added="true"' : '' ?>><?= icon('cart', 'w-5 h-5') ?> <span data-btn-label><?= $inCart ? 'In cart' : 'Add to cart' ?></span></button>
                    </form>
                    <?php if ($inCart): ?>
                        <a href="<?= e(url('checkout.php')) ?>" class="btn btn-secondary btn-lg">Checkout</a>
                    <?php endif; ?>
                <?php endif; ?>
                <form method="post" action="<?= e(url('api/wishlist.php')) ?>" data-wishlist>
                    <?= csrf_field() ?>
                    <input type="hidden" name="product_id" value="<?= $pid ?>">
                    <input type="hidden" name="redirect" value="<?= e($back) ?>">
                    <button type="submit" class="btn btn-secondary btn-lg wish-btn w-full" aria-pressed="<?= $inWish ? 'true' : 'false' ?>" aria-label="<?= $inWish ? 'Remove from' : 'Save to' ?> wishlist"><?= icon('heart', 'w-5 h-5') ?> <span data-btn-label><?= $inWish ? 'Saved' : 'Save' ?></span></button>
                </form>
            </div>
            <?php if ($isAdmin): ?>
                <p class="alert alert-info"><?= icon('info', 'w-5 h-5 shrink-0') ?><span>You're signed in as an administrator. Admin accounts can't buy or review products; use a customer account to test buying.</span></p>
            <?php endif; ?>
            <?php if ($state === 'pending'): ?>
                <p class="alert alert-warning"><?= icon('info', 'w-5 h-5 shrink-0') ?><span>You already ordered this pack. Downloads unlock as soon as an admin verifies your payment.</span></p>
            <?php endif; ?>

            <dl class="grid grid-cols-2 gap-px overflow-hidden rounded-2xl border border-line bg-line text-sm">
                <div class="bg-panel px-4 py-3"><dt class="text-ink-faint">Product code</dt><dd class="mt-0.5 font-medium text-white"><?= e($product['sku']) ?></dd></div>
                <div class="bg-panel px-4 py-3"><dt class="text-ink-faint">File size</dt><dd class="mt-0.5 font-medium text-white"><?= $product['file_size'] ? e(format_bytes((int)$product['file_size'])) : '—' ?></dd></div>
                <div class="col-span-2 bg-panel px-4 py-3"><dt class="text-ink-faint">Works with</dt><dd class="mt-0.5 font-medium text-white"><?= e($product['software_req'] ?: 'Any software that opens standard files') ?></dd></div>
                <div class="col-span-2 bg-panel px-4 py-3"><dt class="text-ink-faint">License</dt><dd class="mt-0.5 text-white">Personal &amp; commercial use, no resale. <a class="link" href="<?= e(url('license.php')) ?>">Read the license</a></dd></div>
            </dl>
        </div>
    </div>

    <div class="mt-14 grid grid-cols-1 gap-10 lg:grid-cols-[minmax(0,1.15fr)_minmax(0,1fr)] lg:gap-12">
        <section aria-labelledby="desc-title">
            <h2 id="desc-title" class="text-xl font-semibold text-white">About this pack</h2>
            <div class="prose-n3 mt-3"><p><?= nl2br(e($product['description'])) ?></p></div>
        </section>
        <?php if ($included): ?>
            <section aria-labelledby="incl-title" class="panel panel-pad self-start">
                <h2 id="incl-title" class="text-xl font-semibold text-white">What's included</h2>
                <ul class="mt-4 space-y-2.5 text-sm text-ink-dim">
                    <?php foreach ($included as $line): ?>
                        <li class="flex gap-2.5"><?= icon('check', 'w-4 h-4 mt-0.5 shrink-0 text-success') ?><span class="min-w-0 [overflow-wrap:anywhere]"><?= e($line) ?></span></li>
                    <?php endforeach; ?>
                </ul>
            </section>
        <?php endif; ?>
    </div>

    <section id="reviews" class="mt-16 scroll-mt-28" aria-labelledby="reviews-title">
        <h2 id="reviews-title" class="text-2xl font-semibold text-white">Reviews</h2>
        <div class="mt-6 grid grid-cols-1 gap-8 lg:grid-cols-[300px_minmax(0,1fr)]">
            <div class="space-y-5">
                <div class="panel panel-pad">
                    <p class="text-5xl font-semibold text-white"><?= $reviews ? number_format((float)$product['avg_rating'], 1) : '–' ?></p>
                    <div class="mt-2"><?= star_rating((float)$product['avg_rating'], 'w-5 h-5') ?></div>
                    <p class="mt-1 text-sm text-ink-dim"><?= count($reviews) ?> review<?= count($reviews) === 1 ? '' : 's' ?> from verified buyers</p>
                    <ul class="mt-4 space-y-1.5" aria-label="Rating breakdown">
                        <?php for ($s = 5; $s >= 1; $s--): $pct = $reviews ? round($distribution[$s] / count($reviews) * 100) : 0; ?>
                            <li class="flex items-center gap-2 text-xs text-ink-dim">
                                <span class="w-3"><?= $s ?></span><?= icon('star', 'w-3 h-3 text-[#ffc857]') ?>
                                <span class="h-1.5 flex-1 overflow-hidden rounded-full bg-white/10"><span class="block h-full rounded-full bg-[#ffc857]" style="width: <?= (int)$pct ?>%"></span></span>
                                <span class="w-6 text-right tabular-nums"><?= $distribution[$s] ?></span>
                            </li>
                        <?php endfor; ?>
                    </ul>
                </div>

                <?php if ($canReview): ?>
                    <form method="post" action="<?= e(url('api/review.php')) ?>" class="panel panel-pad space-y-4" data-review-form novalidate>
                        <?= csrf_field() ?>
                        <input type="hidden" name="product_id" value="<?= $pid ?>">
                        <h3 class="font-semibold text-white"><?= $myReview ? 'Edit your review' : 'Write a review' ?></h3>
                        <p class="alert alert-error" data-review-errors role="alert" hidden></p>
                        <fieldset>
                            <legend class="label">Your rating</legend>
                            <div class="mt-1"><?php $ratingId = 'rate'; $ratingValue = (int)($myReview['rating'] ?? 0); require __DIR__ . '/includes/partials/rating-input.php'; ?></div>
                        </fieldset>
                        <div class="field">
                            <label class="label" for="review-comment">Your review <span class="font-normal text-ink-faint">(optional)</span></label>
                            <textarea class="textarea" id="review-comment" name="comment" rows="4" maxlength="1000" data-counter="review-count" placeholder="What did you make with it? How easy was it to use?"><?= e($myReview['comment'] ?? '') ?></textarea>
                            <p class="help text-right" id="review-count"></p>
                        </div>
                        <button type="submit" class="btn btn-primary btn-block"><?= $myReview ? 'Update rating' : 'Submit rating' ?></button>
                        <?php if ($myReview && $myReview['status'] === 'hidden'): ?>
                            <p class="help">Your review is currently hidden by a moderator.</p>
                        <?php endif; ?>
                    </form>
                <?php elseif ($isAdmin): ?>
                    <p class="text-sm text-ink-dim">Admin accounts can't review products.</p>
                <?php elseif ($state === 'owned'): ?>
                    <p class="panel panel-pad text-sm text-ink-dim"><?= icon('download', 'w-4 h-4 inline -mt-0.5') ?> Download this pack from <a class="link" href="<?= e(url('orders.php')) ?>">My Orders</a> first, then you can rate it here or on the order page.</p>
                <?php elseif ($user): ?>
                    <p class="text-sm text-ink-dim">Only customers who bought this pack can review it.</p>
                <?php else: ?>
                    <p class="text-sm text-ink-dim"><a class="link" href="<?= e(url('login.php?redirect=' . urlencode($back . '#reviews'))) ?>">Log in</a> to review packs you've bought.</p>
                <?php endif; ?>
            </div>

            <div>
                <?php if (!$reviews): ?>
                    <div class="empty-state">
                        <?= icon('star', 'w-8 h-8 text-ink-faint') ?>
                        <h3>No reviews yet</h3>
                        <p>Bought this pack? Be the first to say how it worked for you.</p>
                    </div>
                <?php else: ?>
                    <ul class="space-y-4">
                        <?php foreach ($reviews as $r): ?>
                            <li class="panel panel-pad">
                                <div class="flex flex-wrap items-center justify-between gap-2">
                                    <div class="flex items-center gap-3">
                                        <span class="avatar h-9 w-9 text-xs" aria-hidden="true"><?= e(initials($r['first_name'] . ' ' . $r['last_name'])) ?></span>
                                        <div>
                                            <p class="text-sm font-medium text-white"><?= e($r['first_name'] . ' ' . mb_substr($r['last_name'], 0, 1) . '.') ?></p>
                                            <p class="text-xs text-ink-faint"><?= e(format_date($r['created_at'])) ?> · Verified buyer</p>
                                        </div>
                                    </div>
                                    <?= star_rating((float)$r['rating']) ?>
                                </div>
                                <?php if (trim($r['comment']) !== ''): ?>
                                    <p class="mt-3 whitespace-pre-line break-words text-sm leading-relaxed text-ink-dim"><?= e($r['comment']) ?></p>
                                <?php else: ?>
                                    <p class="mt-3 text-sm italic text-ink-faint">Rated <?= (int)$r['rating'] ?> out of 5 stars without a written review.</p>
                                <?php endif; ?>
                                <?php
                                    $voteSummary = $reviewVoteSummaries[(int)$r['id']] ?? [
                                        'helpful_count' => 0,
                                        'not_helpful_count' => 0,
                                        'user_vote' => null,
                                    ];
                                    $reviewBack = $back . '#reviews';
                                ?>
                                <div class="mt-4 flex flex-wrap items-center gap-2">
                                    <span class="text-xs text-ink-faint">Was this review helpful?</span>

                                    <?php if ($user && (int)$r['user_id'] === (int)$user['id']): ?>
                                        <span class="text-xs text-ink-faint">Helpful: <?= (int)$voteSummary['helpful_count'] ?> · Not helpful: <?= (int)$voteSummary['not_helpful_count'] ?> (your review)</span>
                                    <?php elseif ($user): ?>
                                        <?php foreach (['helpful' => 'Helpful', 'not_helpful' => 'Not Helpful'] as $voteValue => $voteLabel): ?>
                                            <form method="POST" action="<?= e(url('api/review-vote.php')) ?>" data-review-vote-form>
                                                <?= csrf_field() ?>
                                                <input type="hidden" name="review_id" value="<?= (int)$r['id'] ?>">
                                                <input type="hidden" name="vote" value="<?= e($voteValue) ?>">
                                                <input type="hidden" name="redirect" value="<?= e($reviewBack) ?>">
                                                <button
                                                    type="submit"
                                                    class="btn btn-secondary text-xs"
                                                    aria-pressed="<?= $voteSummary['user_vote'] === $voteValue ? 'true' : 'false' ?>"
                                                >
                                                    <?= e($voteLabel) ?>
                                                    (<?= (int)$voteSummary[$voteValue . '_count'] ?>)
                                                </button>
                                            </form>
                                        <?php endforeach; ?>
                                    <?php else: ?>
                                        <a class="link text-xs" href="<?= e(url('login.php?redirect=' . urlencode($reviewBack))) ?>">
                                            Log in to vote
                                        </a>
                                        <span class="text-xs text-ink-faint">
                                            Helpful: <?= (int)$voteSummary['helpful_count'] ?>
                                            · Not Helpful: <?= (int)$voteSummary['not_helpful_count'] ?>
                                        </span>
                                    <?php endif; ?>
                                </div>
                            </li>
                        <?php endforeach; ?>
                    </ul>
                <?php endif; ?>
            </div>
        </div>
    </section>

    <?php if ($related): ?>
        <section class="mt-16" aria-labelledby="related-title">
            <div class="flex items-end justify-between gap-4">
                <h2 id="related-title" class="text-2xl font-semibold text-white">More <?= e($product['category_name']) ?></h2>
                <a href="<?= e(url('products.php?category=' . urlencode($product['category_slug']))) ?>" class="link text-sm">See all</a>
            </div>
            <div class="product-grid mt-6">
                <?= render_product_cards($related, $ownedMap, $wishIds, $back) ?>
            </div>
        </section>
    <?php endif; ?>
</main>
<?php require __DIR__ . '/includes/footer.php'; ?>
