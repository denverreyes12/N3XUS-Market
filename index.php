<?php
/**
 * Homepage: hero, categories, featured products (from the database), how it works.
 */
require __DIR__ . '/includes/bootstrap.php';

$featured = featured_products(8);
$categories = category_list();
[$owned, $wishIds] = viewer_product_context();
$stats = q("SELECT COUNT(*) AS products, COALESCE(SUM(downloads_count), 0) AS downloads FROM products WHERE status = 'active'")->fetch();

$categoryIcons = ['graphics' => 'image', 'presets' => 'sliders', 'templates' => 'layout', 'video' => 'film', 'audio' => 'music', 'mockups' => 'phone'];

$pageTitle = APP_NAME;
$pageDescription = 'Affordable presets, templates, overlays, sound effects, mockups and graphics for student creators, designers and video editors.';
$solidNav = false;
require __DIR__ . '/includes/head.php';
require __DIR__ . '/includes/header.php';
?>
<main id="main" class="flex-1">
    <section class="hero" aria-labelledby="hero-title">
        <!-- CSS-only hero background (the old video showed a personal logo; see docs/DECISIONS.md) -->
        <div class="hero-backdrop" aria-hidden="true"><span class="hero-ring hero-ring-1"></span><span class="hero-ring hero-ring-2"></span><span class="hero-beam"></span></div>
        <div class="hero-vignette" aria-hidden="true"></div>

        <div class="container-site relative z-10 flex flex-col items-center text-center">
            <!-- The Figma-style selection box (brand motif) frames the key word of the headline -->
            <h1 id="hero-title" class="hero-title reveal">Make <span class="transform-box hero-select"><span class="bb bb-tl" aria-hidden="true"></span><span class="bb bb-tr" aria-hidden="true"></span><span class="bb bb-bl" aria-hidden="true"></span><span class="bb bb-br" aria-hidden="true"></span>something</span><br>worth looking at.</h1>
            <p class="reveal mx-auto mt-6 max-w-2xl text-base leading-relaxed text-ink-dim sm:text-lg">
                <?= e(setting('hero_tagline', APP_TAGLINE)) ?>
            </p>

            <form action="<?= e(url('products.php')) ?>" method="get" role="search" class="reveal mt-9 flex w-full max-w-xl items-center gap-2 rounded-2xl border border-white/15 bg-void/70 p-2 backdrop-blur">
                <label for="hero-search" class="sr-only">Search products</label>
                <?= icon('search', 'ml-2 w-5 h-5 shrink-0 text-ink-faint') ?>
                <input id="hero-search" type="search" name="q" maxlength="80" placeholder="Search presets, LUTs, mockups…" class="min-h-[44px] w-full bg-transparent px-1 text-base text-white placeholder:text-ink-faint focus:outline-none">
                <button type="submit" class="btn btn-primary shrink-0">Search</button>
            </form>

            <div class="reveal mt-6 flex flex-wrap items-center justify-center gap-3">
                <a href="<?= e(url('products.php')) ?>" class="btn btn-secondary">Browse all <?= (int)$stats['products'] ?> products <?= icon('arrow-right', 'w-4 h-4') ?></a>
                <a href="<?= e(url('products.php?sort=popular')) ?>" class="btn btn-ghost">See best sellers</a>
            </div>
        </div>
    </section>

    <!-- Categories -->
    <section class="container-site py-16" aria-labelledby="cat-title">
        <div class="mb-8 flex flex-wrap items-end justify-between gap-4">
            <h2 id="cat-title" class="display text-3xl text-white sm:text-4xl">Shop by category</h2>
            <p class="text-sm text-ink-dim"><?= number_format((int)$stats['downloads']) ?> downloads and counting</p>
        </div>
        <ul class="grid grid-cols-1 gap-3 sm:grid-cols-2 lg:grid-cols-3">
            <?php foreach ($categories as $c): ?>
                <li>
                    <a href="<?= e(url('products.php?category=' . urlencode($c['slug']))) ?>" class="group flex min-h-[76px] items-center gap-4 rounded-2xl border border-white/10 bg-panel/70 px-5 py-4 transition-colors hover:border-white/25 hover:bg-panel-2">
                        <span class="flex h-11 w-11 shrink-0 items-center justify-center rounded-xl border border-white/10 bg-void text-cat-<?= e($c['slug']) ?>">
                            <?= icon($categoryIcons[$c['slug']] ?? 'grid', 'w-5 h-5') ?>
                        </span>
                        <span class="min-w-0 flex-1">
                            <span class="block font-semibold text-white"><?= e($c['name']) ?></span>
                            <span class="block truncate text-[0.8125rem] text-ink-faint"><?= e($c['description']) ?></span>
                        </span>
                        <span class="text-sm tabular-nums text-ink-dim"><?= (int)$c['product_count'] ?></span>
                        <?= icon('chevron-right', 'w-5 h-5 text-ink-faint transition-transform group-hover:translate-x-0.5') ?>
                    </a>
                </li>
            <?php endforeach; ?>
        </ul>
    </section>

    <!-- Featured -->
    <section class="container-site py-12" aria-labelledby="featured-title" id="featured">
        <div class="mb-8 flex flex-wrap items-end justify-between gap-4">
            <div>
                <h2 id="featured-title" class="display text-3xl text-white sm:text-4xl">Featured packs</h2>
                <p class="mt-2 text-sm text-ink-dim">Hand-picked by the team. Instant download after payment is verified.</p>
            </div>
            <a href="<?= e(url('products.php')) ?>" class="link text-sm">View all products</a>
        </div>
        <?php if ($featured): ?>
            <div class="product-grid">
                <?php foreach ($featured as $p): include __DIR__ . '/includes/partials/product-card.php'; endforeach; ?>
            </div>
        <?php else: ?>
            <div class="empty-state">
                <h3>No featured products yet</h3>
                <p>Check back soon, or browse the full catalogue.</p>
                <a href="<?= e(url('products.php')) ?>" class="btn btn-secondary">Browse products</a>
            </div>
        <?php endif; ?>
    </section>

    <!-- How it works (a real sequence, so the numbers carry meaning) -->
    <section class="container-site py-16" aria-labelledby="how-title">
        <h2 id="how-title" class="display text-3xl text-white sm:text-4xl">How buying works</h2>
        <ol class="mt-8 grid grid-cols-1 gap-6 md:grid-cols-3">
            <li class="border-t border-white/15 pt-5">
                <span class="font-tech text-sm text-y2k-light">Step 1</span>
                <h3 class="mt-2 text-lg font-semibold text-white">Add packs to your cart</h3>
                <p class="mt-2 text-sm leading-relaxed text-ink-dim">No account needed to browse or fill a cart. Log in at checkout and your cart comes with you.</p>
            </li>
            <li class="border-t border-white/15 pt-5">
                <span class="font-tech text-sm text-y2k-light">Step 2</span>
                <h3 class="mt-2 text-lg font-semibold text-white">Pay with GCash, Maya, card or bank</h3>
                <p class="mt-2 text-sm leading-relaxed text-ink-dim">Enter your payment reference. In this demo the payment is simulated, and an admin marks the order as paid.</p>
            </li>
            <li class="border-t border-white/15 pt-5">
                <span class="font-tech text-sm text-y2k-light">Step 3</span>
                <h3 class="mt-2 text-lg font-semibold text-white">Download from My Orders</h3>
                <p class="mt-2 text-sm leading-relaxed text-ink-dim">Paid orders unlock secure downloads that only you can access, any time, from any device.</p>
            </li>
        </ol>
    </section>

    <section class="container-site py-8">
        <div class="panel panel-pad flex flex-col items-start justify-between gap-6 md:flex-row md:items-center">
            <div>
                <h2 class="text-2xl font-semibold text-white">Need help choosing a pack?</h2>
                <p class="mt-2 max-w-xl text-sm text-ink-dim">Ask us about software requirements, licensing for client work, or a pack for your org. We reply within a day.</p>
            </div>
            <div class="flex flex-wrap gap-3">
                <a href="<?= e(url('faq.php')) ?>" class="btn btn-secondary">Read the FAQ</a>
                <a href="<?= e(url('contact.php')) ?>" class="btn btn-primary">Contact support</a>
            </div>
        </div>
    </section>
</main>
<?php require __DIR__ . '/includes/footer.php'; ?>
