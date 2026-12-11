<?php
/**
 * catalog.php — reading products, categories, reviews and ownership from the database.
 * Every query uses prepared statements; user input never goes straight into SQL.
 */

/** All categories with the number of ACTIVE products in each. */
function category_list(): array
{
    static $cache = null;
    if ($cache === null) {
        $cache = q("SELECT c.*, COUNT(p.id) AS product_count
                    FROM categories c
                    LEFT JOIN products p ON p.category_id = c.id AND p.status = 'active'
                    GROUP BY c.id ORDER BY c.sort_order, c.name")->fetchAll();
    }
    return $cache;
}

/**
 * Image URL for a product. If the file is missing (deleted upload, typo) we fall
 * back to the category placeholder so visitors never see a broken image icon.
 */
function product_image_url(array $p): string
{
    $image = (string)($p['image'] ?? '');
    if ($image !== '' && is_file(APP_ROOT . '/' . $image)) {
        return asset($image);
    }
    $cat = preg_replace('/[^a-z0-9-]/', '', (string)($p['category_slug'] ?? 'graphics'));
    $fallback = "assets/products/placeholders/category-$cat.svg";
    return asset(is_file(APP_ROOT . '/' . $fallback) ? $fallback : 'assets/products/placeholders/category-graphics.svg');
}

/** SELECT part shared by product queries (adds category + rating info). */
function product_select_sql(): string
{
    return "SELECT p.*, c.name AS category_name, c.slug AS category_slug,
                   COALESCE(r.avg_rating, 0) AS avg_rating, COALESCE(r.review_count, 0) AS review_count
            FROM products p
            JOIN categories c ON c.id = p.category_id
            LEFT JOIN (SELECT product_id, AVG(rating) AS avg_rating, COUNT(*) AS review_count
                       FROM reviews WHERE status = 'visible' GROUP BY product_id) r ON r.product_id = p.id";
}

/** Allowed sort options. The key comes from the URL; only these exact SQL strings are ever used. */
function product_sorts(): array
{
    return [
        'newest'     => ['Newest', 'p.created_at DESC, p.id DESC'],
        'popular'    => ['Most popular', 'p.downloads_count DESC, p.id DESC'],
        'rating'     => ['Top rated', 'avg_rating DESC, review_count DESC, p.id DESC'],
        'price_asc'  => ['Price: low to high', 'p.price ASC, p.id ASC'],
        'price_desc' => ['Price: high to low', 'p.price DESC, p.id DESC'],
    ];
}

/** Escape % and _ so a search for "50%" doesn't act as a wildcard. */
function like_escape(string $s): string
{
    return '%' . addcslashes($s, '%_\\') . '%';
}

/**
 * Search/filter/sort/paginate active products.
 * $filters: q, category (slug), sort (key of product_sorts()), page
 * Returns ['items' => [...], 'total' => n, 'page' => n, 'pages' => n, 'sort' => key]
 */
function search_products(array $filters, int $perPage = PRODUCTS_PER_PAGE): array
{
    $where = ["p.status = 'active'"];
    $params = [];

    $search = mb_substr(trim((string)($filters['q'] ?? '')), 0, 80);
    if ($search !== '') {
        $where[] = '(p.name LIKE ? OR p.short_desc LIKE ? OR p.sku LIKE ? OR c.name LIKE ?)';
        $like = like_escape($search);
        array_push($params, $like, $like, $like, $like);
    }

    $category = (string)($filters['category'] ?? '');
    if ($category !== '') {
        $where[] = 'c.slug = ?';
        $params[] = $category;
    }

    $sorts = product_sorts();
    $sort = array_key_exists($filters['sort'] ?? '', $sorts) ? $filters['sort'] : 'newest';
    $orderBy = $sorts[$sort][1]; // safe: chosen from our whitelist, not from the user

    $whereSql = implode(' AND ', $where);
    $total = (int)q("SELECT COUNT(*) FROM products p JOIN categories c ON c.id = p.category_id WHERE $whereSql", $params)->fetchColumn();
    [$page, $perPage, $offset, $pages] = paginate($total, $perPage, (int)($filters['page'] ?? 1));

    $items = q(product_select_sql() . " WHERE $whereSql ORDER BY $orderBy LIMIT " . (int)$perPage . ' OFFSET ' . (int)$offset, $params)->fetchAll();

    return ['items' => $items, 'total' => $total, 'page' => $page, 'pages' => $pages, 'sort' => $sort, 'q' => $search, 'category' => $category];
}

function featured_products(int $limit = 8): array
{
    return q(product_select_sql() . " WHERE p.status = 'active' AND p.is_featured = 1
             ORDER BY p.downloads_count DESC LIMIT " . (int)$limit)->fetchAll();
}

/** One product by slug (only active ones unless $any is true — used by admin previews). */
function find_product_by_slug(string $slug, bool $any = false): ?array
{
    $row = q(product_select_sql() . ' WHERE p.slug = ?' . ($any ? '' : " AND p.status = 'active'"), [$slug])->fetch();
    return $row ?: null;
}

function find_product_by_id(int $id, bool $any = false): ?array
{
    $row = q(product_select_sql() . ' WHERE p.id = ?' . ($any ? '' : " AND p.status = 'active'"), [$id])->fetch();
    return $row ?: null;
}

function related_products(array $product, int $limit = 4): array
{
    return q(product_select_sql() . " WHERE p.status = 'active' AND p.category_id = ? AND p.id <> ?
             ORDER BY p.downloads_count DESC LIMIT " . (int)$limit, [$product['category_id'], $product['id']])->fetchAll();
}

function product_reviews(int $productId): array
{
    return q("SELECT r.*, u.first_name, u.last_name FROM reviews r JOIN users u ON u.id = r.user_id
              WHERE r.product_id = ? AND r.status = 'visible' ORDER BY r.created_at DESC", [$productId])->fetchAll();
}


/** Helpful and not-helpful vote counts for a product's visible reviews. */
function review_vote_summaries(array $reviewIds, ?int $userId = null): array
{
    $reviewIds = array_values(array_unique(array_filter(
        array_map('intval', $reviewIds),
        fn($id) => $id > 0
    )));

    if (!$reviewIds) {
        return [];
    }

    $placeholders = implode(',', array_fill(0, count($reviewIds), '?'));

    $rows = q(
        "SELECT review_id,
                SUM(vote = 'helpful') AS helpful_count,
                SUM(vote = 'not_helpful') AS not_helpful_count,
                MAX(CASE WHEN user_id = ? THEN vote ELSE NULL END) AS user_vote
         FROM review_votes
         WHERE review_id IN ($placeholders)
         GROUP BY review_id",
        array_merge([$userId ?? 0], $reviewIds)
    )->fetchAll();

    $summaries = [];

    foreach ($rows as $row) {
        $summaries[(int)$row['review_id']] = [
            'helpful_count' => (int)$row['helpful_count'],
            'not_helpful_count' => (int)$row['not_helpful_count'],
            'user_vote' => $row['user_vote'],
        ];
    }

    return $summaries;
}


/** "What's included" column → array of lines. */
function included_list(?string $text): array
{
    return array_values(array_filter(array_map('trim', preg_split('/\R/', (string)$text) ?: [])));
}

/** True if the user has a PAID or COMPLETED order containing this product. */
function user_owns_product(int $userId, int $productId): bool
{
    return (bool)q("SELECT 1 FROM orders o JOIN order_items oi ON oi.order_id = o.id
                    WHERE o.user_id = ? AND oi.product_id = ? AND o.status IN ('paid','completed') LIMIT 1",
                   [$userId, $productId])->fetchColumn();
}

/**
 * A customer may rate a pack once they own it AND have downloaded it at least once
 * (or an admin already marked the order completed).
 */
function user_can_review(int $userId, int $productId): bool
{
    return (bool)q("SELECT 1 FROM orders o JOIN order_items oi ON oi.order_id = o.id
                    WHERE o.user_id = ? AND oi.product_id = ?
                      AND (o.status = 'completed' OR (o.status = 'paid' AND oi.downloaded_at IS NOT NULL))
                    LIMIT 1", [$userId, $productId])->fetchColumn();
}

/**
 * Marks the customer's PAID orders as COMPLETED when every item in them has been
 * downloaded and rated by that customer. Returns the order numbers that changed.
 */
function complete_finished_orders(int $userId): array
{
    $orders = q("SELECT o.id, o.order_no FROM orders o
                 WHERE o.user_id = ? AND o.status = 'paid'
                   AND NOT EXISTS (
                       SELECT 1 FROM order_items oi
                       LEFT JOIN reviews r ON r.product_id = oi.product_id AND r.user_id = o.user_id
                       WHERE oi.order_id = o.id AND (oi.downloaded_at IS NULL OR r.id IS NULL)
                   )", [$userId])->fetchAll();
    foreach ($orders as $o) {
        q("UPDATE orders SET status = 'completed' WHERE id = ? AND status = 'paid'", [$o['id']]);
    }
    return array_column($orders, 'order_no');
}

/** Product ids the user owns (paid/completed) or has a pending order for. */
function user_product_states(int $userId): array
{
    $rows = q("SELECT oi.product_id, MAX(o.status IN ('paid','completed')) AS owned, MAX(o.status = 'pending') AS pending
               FROM orders o JOIN order_items oi ON oi.order_id = o.id
               WHERE o.user_id = ? GROUP BY oi.product_id", [$userId])->fetchAll();
    $states = [];
    foreach ($rows as $r) {
        $states[(int)$r['product_id']] = $r['owned'] ? 'owned' : ($r['pending'] ? 'pending' : null);
    }
    return array_filter($states);
}

function user_wishlist_ids(int $userId): array
{
    return array_map('intval', q('SELECT product_id FROM wishlists WHERE user_id = ?', [$userId])->fetchAll(PDO::FETCH_COLUMN));
}

/** Data the storefront JS needs about a product (used by the APIs). */
function product_public_data(array $p): array
{
    return [
        'id'           => (int)$p['id'],
        'sku'          => $p['sku'],
        'name'         => $p['name'],
        'slug'         => $p['slug'],
        'category'     => $p['category_name'],
        'category_slug'=> $p['category_slug'],
        'short_desc'   => $p['short_desc'],
        'price'        => (float)$p['price'],
        'price_label'  => money($p['price']),
        'image'        => product_image_url($p),
        'url'          => url('product.php?slug=' . urlencode($p['slug'])),
        'rating'       => round((float)$p['avg_rating'], 1),
        'review_count' => (int)$p['review_count'],
        'is_featured'  => (bool)$p['is_featured'],
        'software'     => $p['software_req'],
        'included'     => included_list($p['whats_included'] ?? ''),
    ];
}

/** Five small stars (filled up to the rating) as HTML. */
function star_rating(float $rating, string $size = 'w-4 h-4'): string
{
    $html = '<span class="stars" role="img" aria-label="Rated ' . e(number_format($rating, 1)) . ' out of 5">';
    for ($i = 1; $i <= 5; $i++) {
        $html .= '<svg class="' . e($size) . ($rating >= $i - 0.25 ? ' star-on' : ' star-off') . '" viewBox="0 0 24 24" aria-hidden="true"><path d="M12 2.5l2.94 5.96 6.56.95-4.75 4.63 1.12 6.53L12 17.5l-5.87 3.07 1.12-6.53L2.5 9.41l6.56-.95z" fill="currentColor"/></svg>';
    }
    return $html . '</span>';
}

/** For product cards: what the current viewer owns and has wishlisted (empty for guests). */
function viewer_product_context(): array
{
    $user = current_user();
    if (!$user) {
        return [[], []];
    }
    return [user_product_states((int)$user['id']), user_wishlist_ids((int)$user['id'])];
}

/**
 * Product cards as HTML, rendered by the same partial the pages use.
 * api/products.php sends this to the live search so JS never builds markup from data.
 */
function render_product_cards(array $items, array $owned, array $wishIds, string $cardBack = 'products.php'): string
{
    ob_start();
    foreach ($items as $p) {
        require APP_ROOT . '/includes/partials/product-card.php';
    }
    return (string)ob_get_clean();
}

/** Order number shown to customers: N3-2026-000042 */
function order_number(int $orderId, ?string $createdAt = null): string
{
    $year = $createdAt ? date('Y', strtotime($createdAt)) : date('Y');
    return ORDER_PREFIX . '-' . $year . '-' . sprintf('%06d', $orderId);
}
