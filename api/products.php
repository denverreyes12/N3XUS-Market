<?php
/**
 * GET api/products.php?q=&category=&sort=&page=
 * Search / filter / sort / paginate active products (same rules as products.php).
 *
 * data: {
 *   items: [ {id, sku, name, slug, category, price, price_label, image, url, rating, ...} ],
 *   total, page, pages, sort,
 *   html:            product cards rendered by the server (escaped) for the live search,
 *   pagination_html: matching page links
 * }
 */
require dirname(__DIR__) . '/includes/bootstrap.php';
api_methods('GET');

$filters = [
    'q'        => (string)($_GET['q'] ?? ''),
    'category' => preg_replace('/[^a-z0-9-]/', '', (string)($_GET['category'] ?? '')),
    'sort'     => (string)($_GET['sort'] ?? 'newest'),
    'page'     => max(1, (int)($_GET['page'] ?? 1)),
];
$result = search_products($filters);
[$owned, $wishIds] = viewer_product_context();

$params = ['q' => $result['q'], 'category' => $result['category'], 'sort' => $result['sort'] === 'newest' ? '' : $result['sort']];
$back = 'products.php' . (array_filter($params) ? '?' . http_build_query(array_filter($params)) : '');

json_response(true, $result['total'] . ' product' . ($result['total'] === 1 ? '' : 's') . ' found.', [
    'items'           => array_map(function ($p) use ($owned, $wishIds) {
        $d = product_public_data($p);
        $d['state'] = $owned[(int)$p['id']] ?? null;          // "owned" | "pending" | null
        $d['in_wishlist'] = in_array((int)$p['id'], $wishIds, true);
        return $d;
    }, $result['items']),
    'total'           => $result['total'],
    'page'            => $result['page'],
    'pages'           => $result['pages'],
    'sort'            => $result['sort'],
    'html'            => render_product_cards($result['items'], $owned, $wishIds, $back),
    'pagination_html' => pagination_html($result['page'], $result['pages'], 'products.php', $params, 'Product pages'),
]);
