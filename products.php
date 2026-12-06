<?php
/**
 * Product catalogue: search, category filter, sort and pagination.
 * Works fully without JavaScript (plain GET form + links). With JavaScript the
 * results refresh as you type through api/products.php.
 */
require __DIR__ . '/includes/bootstrap.php';

$categories = category_list();
$validSlugs = array_column($categories, 'slug');
$category = in_array(input('category'), $validSlugs, true) ? input('category') : '';

$result = search_products([
    'q'        => input('q'),
    'category' => $category,
    'sort'     => input('sort'),
    'page'     => input_int('page', 1),
]);
[$owned, $wishIds] = viewer_product_context();
$sorts = product_sorts();
$params = ['q' => $result['q'], 'category' => $category, 'sort' => $result['sort'] === 'newest' ? '' : $result['sort']];
$activeCategory = null;
foreach ($categories as $c) {
    if ($c['slug'] === $category) {
        $activeCategory = $c;
    }
}

$pageTitle = $activeCategory ? $activeCategory['name'] : 'All products';
if ($result['q'] !== '') {
    $pageTitle = 'Search: ' . $result['q'];
}
$pageDescription = 'Browse ' . APP_NAME . ': presets, templates, overlays, sound effects, mockups and graphics for student creators.';
require __DIR__ . '/includes/head.php';
require __DIR__ . '/includes/header.php';
?>
<main id="main" class="container-site flex-1 pb-20 pt-28 lg:pt-32">
    <header class="flex flex-wrap items-end justify-between gap-4">
        <div>
            <h1 class="display text-4xl text-white sm:text-5xl"><?= e($activeCategory['name'] ?? 'Products') ?></h1>
            <p class="mt-2 max-w-xl text-ink-dim"><?= e($activeCategory['description'] ?? 'Ready-to-use creative assets. Pay once, download instantly after your payment is verified.') ?></p>
        </div>
    </header>

    <form id="catalog-filters" method="get" action="<?= e(url('products.php')) ?>" class="mt-8 flex flex-col gap-3 sm:flex-row sm:items-end" role="search">
        <input type="hidden" name="category" value="<?= e($category) ?>">
        <div class="field flex-1">
            <label class="label" for="catalog-search">Search products</label>
            <div class="relative">
                <?= icon('search', 'pointer-events-none absolute left-4 top-1/2 w-[18px] h-[18px] -translate-y-1/2 text-ink-faint') ?>
                <input class="input pl-11" type="search" id="catalog-search" name="q" value="<?= e($result['q']) ?>" placeholder="Try “lightroom”, “transitions” or “N3-012”" maxlength="80" autocomplete="off">
            </div>
        </div>
        <div class="field sm:w-56">
            <label class="label" for="catalog-sort">Sort by</label>
            <select class="select" id="catalog-sort" name="sort">
                <?php foreach ($sorts as $key => [$label]): ?>
                    <option value="<?= e($key) ?>"<?= $result['sort'] === $key ? ' selected' : '' ?>><?= e($label) ?></option>
                <?php endforeach; ?>
            </select>
        </div>
        <button type="submit" class="btn btn-secondary sm:w-auto">Search</button>
    </form>

    <nav class="-mx-1 mt-5 flex gap-2 overflow-x-auto px-1 pb-2" aria-label="Categories">
        <a href="<?= e(url('products.php' . ($result['q'] !== '' ? '?' . http_build_query(['q' => $result['q']]) : ''))) ?>" class="chip" data-category-chip="" aria-current="<?= $category === '' ? 'true' : 'false' ?>">All</a>
        <?php foreach ($categories as $c): ?>
            <a href="<?= e(url('products.php?' . http_build_query(array_filter(['category' => $c['slug'], 'q' => $result['q']])))) ?>"
               class="chip" data-category-chip="<?= e($c['slug']) ?>" aria-current="<?= $category === $c['slug'] ? 'true' : 'false' ?>">
                <span class="cat-dot cat-<?= e($c['slug']) ?>" aria-hidden="true"></span><?= e($c['name']) ?> <span class="count"><?= (int)$c['product_count'] ?></span>
            </a>
        <?php endforeach; ?>
    </nav>

    <p class="mt-4 text-sm text-ink-dim" aria-live="polite"><span id="result-count"><?= $result['total'] === 1 ? '1 product' : $result['total'] . ' products' ?></span></p>

    <h2 class="sr-only">Results</h2>
    <div id="product-results" class="product-grid mt-4" aria-busy="false"<?= $result['total'] ? '' : ' hidden' ?>>
        <?= render_product_cards($result['items'], $owned, $wishIds, 'products.php' . (array_filter($params) ? '?' . http_build_query(array_filter($params)) : '')) ?>
    </div>

    <div id="no-results" class="empty-state mt-4"<?= $result['total'] ? ' hidden' : '' ?>>
        <?= icon('search', 'w-8 h-8 text-ink-faint') ?>
        <h2>No products match</h2>
        <p>Try a shorter word, another category, or browse everything.</p>
        <a href="<?= e(url('products.php')) ?>" class="btn btn-secondary mt-2">Clear filters</a>
    </div>

    <div id="product-pagination" class="mt-10">
        <?= pagination_html($result['page'], $result['pages'], 'products.php', $params, 'Product pages') ?>
    </div>
</main>
<?php require __DIR__ . '/includes/footer.php'; ?>
