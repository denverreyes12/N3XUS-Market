<?php
/**
 * Admin → Products: list, search, filter, toggle featured, archive / delete.
 * Products that appear in any order can't be deleted (the database blocks it with
 * ON DELETE RESTRICT); they are archived instead so old orders keep working.
 */
require dirname(__DIR__) . '/includes/bootstrap.php';
$admin = require_admin();
require __DIR__ . '/includes/admin.php';

if (is_post()) {
    $back = safe_internal_path(input('redirect'), 'admin/products.php');
    csrf_verify($back);
    $id = input_int('id');
    $product = q('SELECT p.*, (SELECT COUNT(*) FROM order_items oi WHERE oi.product_id = p.id) AS times_ordered FROM products p WHERE p.id = ?', [$id])->fetch();
    if (!$product) {
        flash('error', 'Product not found.');
        redirect($back);
    }
    switch (input('action')) {
        case 'feature':
            q('UPDATE products SET is_featured = 1 - is_featured WHERE id = ?', [$id]);
            log_activity($product['is_featured'] ? 'unfeature' : 'feature', 'product', $id, $product['name']);
            flash('success', $product['name'] . ($product['is_featured'] ? ' removed from' : ' added to') . ' featured packs.');
            break;
        case 'status':
            $status = input('status');
            if (in_array($status, ['active', 'draft', 'archived'], true)) {
                q('UPDATE products SET status = ? WHERE id = ?', [$status, $id]);
                log_activity('status', 'product', $id, $product['name'] . ' → ' . $status);
                flash('success', $product['name'] . ' is now ' . $status . '.');
            }
            break;
        case 'delete':
            if ((int)$product['times_ordered'] > 0) {
                q("UPDATE products SET status = 'archived', is_featured = 0 WHERE id = ?", [$id]);
                log_activity('archive', 'product', $id, $product['name'] . ' (has orders, archived instead of deleted)');
                flash('info', $product['name'] . ' has been ordered before, so it was archived instead of deleted. Old orders keep their downloads.');
            } else {
                q('DELETE FROM products WHERE id = ?', [$id]);
                delete_upload($product['image']);
                delete_product_file($product['file_path']);
                log_activity('delete', 'product', $id, $product['name']);
                flash('success', $product['name'] . ' was deleted.');
            }
            break;
    }
    redirect($back);
}

$categories = category_list();
$filters = [
    'q'        => mb_substr(input('q'), 0, 80),
    'category' => in_array(input('category'), array_column($categories, 'slug'), true) ? input('category') : '',
    'status'   => in_array(input('status'), ['active', 'draft', 'archived'], true) ? input('status') : '',
    'sort'     => in_array(input('sort'), ['newest', 'name', 'price', 'sales'], true) ? input('sort') : 'newest',
];
$where = ['1 = 1'];
$params = [];
if ($filters['q'] !== '') {
    $where[] = '(p.name LIKE ? OR p.sku LIKE ? OR p.slug LIKE ?)';
    $like = like_escape($filters['q']);
    array_push($params, $like, $like, $like);
}
if ($filters['category'] !== '') {
    $where[] = 'c.slug = ?';
    $params[] = $filters['category'];
}
if ($filters['status'] !== '') {
    $where[] = 'p.status = ?';
    $params[] = $filters['status'];
}
$orderBy = ['newest' => 'p.created_at DESC, p.id DESC', 'name' => 'p.name ASC', 'price' => 'p.price DESC', 'sales' => 'sold DESC, p.id'][$filters['sort']];
$whereSql = implode(' AND ', $where);
$total = (int)q("SELECT COUNT(*) FROM products p JOIN categories c ON c.id = p.category_id WHERE $whereSql", $params)->fetchColumn();
[$page, $perPage, $offset, $pages] = paginate($total, ADMIN_PER_PAGE, input_int('page', 1));
$products = q("SELECT p.*, c.name AS category_name, c.slug AS category_slug,
                      (SELECT COUNT(*) FROM order_items oi JOIN orders o ON o.id = oi.order_id
                       WHERE oi.product_id = p.id AND o.status IN ('paid','completed')) AS sold,
                      (SELECT COUNT(*) FROM order_items oi WHERE oi.product_id = p.id) AS times_ordered
               FROM products p JOIN categories c ON c.id = p.category_id
               WHERE $whereSql ORDER BY $orderBy LIMIT $perPage OFFSET $offset", $params)->fetchAll();
$back = 'admin/products.php' . (($qs = http_build_query(array_filter($filters + ['page' => $page > 1 ? $page : '']))) ? '?' . $qs : '');

admin_start('Products', 'products.php', '<a href="' . e(url('admin/product-edit.php')) . '" class="btn btn-primary btn-sm">' . icon('plus', 'w-4 h-4') . ' New product</a>');
?>
<form method="get" class="flex flex-wrap items-end gap-3" data-auto-submit role="search">
    <div class="field min-w-[220px] flex-1">
        <label class="label" for="q">Search</label>
        <input class="input" type="search" id="q" name="q" value="<?= e($filters['q']) ?>" placeholder="Name, code or slug">
    </div>
    <div class="field">
        <label class="label" for="category">Category</label>
        <select class="select" id="category" name="category"><option value="">All categories</option><?= options_html(array_column($categories, 'name', 'slug'), $filters['category']) ?></select>
    </div>
    <div class="field">
        <label class="label" for="status">Status</label>
        <select class="select" id="status" name="status"><?= options_html(['' => 'Any status', 'active' => 'Active', 'draft' => 'Draft', 'archived' => 'Archived'], $filters['status']) ?></select>
    </div>
    <div class="field">
        <label class="label" for="sort">Sort</label>
        <select class="select" id="sort" name="sort"><?= options_html(['newest' => 'Newest', 'name' => 'Name A–Z', 'price' => 'Price', 'sales' => 'Best selling'], $filters['sort']) ?></select>
    </div>
    <button class="btn btn-secondary" type="submit"><?= icon('filter', 'w-4 h-4') ?> Filter</button>
</form>

<p class="mt-5 text-sm text-ink-dim"><?= $total ?> product<?= $total === 1 ? '' : 's' ?></p>

<?php if (!$products): ?>
    <div class="empty-state mt-3">
        <?= icon('grid', 'w-8 h-8 text-ink-faint') ?>
        <h2>No products found</h2>
        <p>Try other filters, or add a new product.</p>
        <a href="<?= e(url('admin/product-edit.php')) ?>" class="btn btn-primary mt-2"><?= icon('plus', 'w-4 h-4') ?> New product</a>
    </div>
<?php else: ?>
    <div class="table-wrap mt-3">
        <table class="table table-cards">
            <thead>
                <tr><th scope="col">Product</th><th scope="col">Category</th><th scope="col" class="num">Price</th><th scope="col" class="num">Sold</th><th scope="col">Status</th><th scope="col">Featured</th><th scope="col"><span class="sr-only">Actions</span></th></tr>
            </thead>
            <tbody>
                <?php foreach ($products as $p): ?>
                    <tr>
                        <td class="cell-main">
                            <div class="flex items-center gap-3">
                                <img src="<?= e(product_image_url($p)) ?>" alt="" width="64" height="48" class="h-12 w-16 shrink-0 rounded-lg object-cover" loading="lazy">
                                <div class="min-w-0">
                                    <a href="<?= e(url('admin/product-edit.php?id=' . (int)$p['id'])) ?>" class="font-medium text-white hover:text-y2k-light"><?= e($p['name']) ?></a>
                                    <p class="text-xs text-ink-faint"><?= e($p['sku']) ?> · <?= e($p['slug']) ?></p>
                                </div>
                            </div>
                        </td>
                        <td data-label="Category"><span class="inline-flex items-center gap-2"><span class="cat-dot cat-<?= e($p['category_slug']) ?>" aria-hidden="true"></span><?= e($p['category_name']) ?></span></td>
                        <td data-label="Price" class="num text-white"><?= e(money($p['price'])) ?></td>
                        <td data-label="Sold" class="num"><?= (int)$p['sold'] ?></td>
                        <td data-label="Status"><?= status_badge($p['status']) ?></td>
                        <td data-label="Featured">
                            <form method="post">
                                <?= csrf_field() ?>
                                <input type="hidden" name="action" value="feature"><input type="hidden" name="id" value="<?= (int)$p['id'] ?>"><input type="hidden" name="redirect" value="<?= e($back) ?>">
                                <button type="submit" class="btn btn-ghost btn-icon btn-sm <?= $p['is_featured'] ? 'text-[#ffc857]' : 'text-ink-faint' ?>" aria-pressed="<?= $p['is_featured'] ? 'true' : 'false' ?>" aria-label="<?= $p['is_featured'] ? 'Remove ' . e($p['name']) . ' from featured' : 'Feature ' . e($p['name']) ?>"><?= icon('star', 'w-4 h-4') ?></button>
                            </form>
                        </td>
                        <td data-label="Actions">
                            <div class="flex items-center justify-end gap-1">
                                <a href="<?= e(url('admin/product-edit.php?id=' . (int)$p['id'])) ?>" class="btn btn-ghost btn-icon btn-sm" aria-label="Edit <?= e($p['name']) ?>"><?= icon('edit', 'w-4 h-4') ?></a>
                                <?php if ($p['status'] === 'active'): ?>
                                    <a href="<?= e(url('product.php?slug=' . urlencode($p['slug']))) ?>" class="btn btn-ghost btn-icon btn-sm" target="_blank" rel="noopener" aria-label="View <?= e($p['name']) ?> in the store"><?= icon('external', 'w-4 h-4') ?></a>
                                <?php endif; ?>
                                <form method="post" data-confirm="<?= (int)$p['times_ordered'] > 0 ? e($p['name']) . ' has orders, so it will be archived (hidden from the store) instead of deleted.' : 'Delete ' . e($p['name']) . ' permanently? This can\'t be undone.' ?>" data-confirm-label="<?= (int)$p['times_ordered'] > 0 ? 'Archive' : 'Delete' ?>">
                                    <?= csrf_field() ?>
                                    <input type="hidden" name="action" value="delete"><input type="hidden" name="id" value="<?= (int)$p['id'] ?>"><input type="hidden" name="redirect" value="<?= e($back) ?>">
                                    <button type="submit" class="btn btn-ghost btn-icon btn-sm text-danger" aria-label="<?= (int)$p['times_ordered'] > 0 ? 'Archive' : 'Delete' ?> <?= e($p['name']) ?>"><?= icon((int)$p['times_ordered'] > 0 ? 'package' : 'trash', 'w-4 h-4') ?></button>
                                </form>
                            </div>
                        </td>
                    </tr>
                <?php endforeach; ?>
            </tbody>
        </table>
    </div>
    <div class="mt-6"><?= pagination_html($page, $pages, 'admin/products.php', $filters, 'Product pages') ?></div>
<?php endif; ?>
<?php admin_end(); ?>
