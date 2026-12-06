<?php
/**
 * Admin → Categories: add, edit (?edit=N), delete.
 * A category that still has products can't be deleted (FK ON DELETE RESTRICT);
 * move or delete those products first.
 */
require dirname(__DIR__) . '/includes/bootstrap.php';
$admin = require_admin();
require __DIR__ . '/includes/admin.php';

$editId = input_int('edit');
$editing = $editId ? q('SELECT * FROM categories WHERE id = ?', [$editId])->fetch() : null;
$errors = [];
$old = $editing ?: ['name' => '', 'slug' => '', 'description' => '', 'sort_order' => (int)q('SELECT COALESCE(MAX(sort_order), 0) + 1 FROM categories')->fetchColumn()];

if (is_post()) {
    csrf_verify('admin/categories.php');
    $action = input('action');

    if ($action === 'delete') {
        $cat = q('SELECT c.*, (SELECT COUNT(*) FROM products p WHERE p.category_id = c.id) AS n FROM categories c WHERE c.id = ?', [input_int('id')])->fetch();
        if (!$cat) {
            flash('error', 'Category not found.');
        } elseif ((int)$cat['n'] > 0) {
            flash('error', 'Can\'t delete "' . $cat['name'] . '": it still has ' . $cat['n'] . ' product' . ((int)$cat['n'] === 1 ? '' : 's') . '. Move them to another category first.');
        } else {
            q('DELETE FROM categories WHERE id = ?', [$cat['id']]);
            log_activity('delete', 'category', (int)$cat['id'], $cat['name']);
            flash('success', 'Category "' . $cat['name'] . '" deleted.');
        }
        redirect('admin/categories.php');
    }

    $id = input_int('id');
    foreach (['name', 'slug', 'description', 'sort_order'] as $k) {
        $old[$k] = input($k);
    }
    $old['slug'] = slugify($old['slug'] !== '' ? $old['slug'] : $old['name']);
    $errors = validate($old, [
        'name'        => 'required|min:2|max:60',
        'slug'        => 'required|slug|max:60',
        'description' => 'max:255',
        'sort_order'  => 'required|integer|between:0,999',
    ], ['sort_order' => 'Order']);
    if (empty($errors['slug']) && q('SELECT 1 FROM categories WHERE slug = ? AND id <> ?', [$old['slug'], $id])->fetchColumn()) {
        $errors['slug'] = 'Another category already uses this slug.';
    }
    if (empty($errors['name']) && q('SELECT 1 FROM categories WHERE name = ? AND id <> ?', [$old['name'], $id])->fetchColumn()) {
        $errors['name'] = 'Another category already has this name.';
    }
    if (!$errors) {
        if ($id) {
            q('UPDATE categories SET name = ?, slug = ?, description = ?, sort_order = ? WHERE id = ?', [$old['name'], $old['slug'], $old['description'] ?: null, (int)$old['sort_order'], $id]);
            log_activity('update', 'category', $id, $old['name']);
            flash('success', 'Category "' . $old['name'] . '" saved.');
        } else {
            q('INSERT INTO categories (name, slug, description, sort_order) VALUES (?, ?, ?, ?)', [$old['name'], $old['slug'], $old['description'] ?: null, (int)$old['sort_order']]);
            log_activity('create', 'category', (int)db()->lastInsertId(), $old['name']);
            flash('success', 'Category "' . $old['name'] . '" added.');
        }
        redirect('admin/categories.php');
    }
    $editId = $id;
}

$categories = q('SELECT c.*, COUNT(p.id) AS total, COALESCE(SUM(p.status = \'active\'), 0) AS active
                 FROM categories c LEFT JOIN products p ON p.category_id = c.id
                 GROUP BY c.id ORDER BY c.sort_order, c.name')->fetchAll();

admin_start('Categories', 'categories.php');
?>
<div class="grid grid-cols-1 gap-6 xl:grid-cols-[minmax(0,1fr)_380px] xl:items-start">
    <div class="table-wrap">
        <table class="table table-cards">
            <thead><tr><th scope="col">Category</th><th scope="col">Slug</th><th scope="col" class="num">Products</th><th scope="col" class="num">Order</th><th scope="col"><span class="sr-only">Actions</span></th></tr></thead>
            <tbody>
                <?php foreach ($categories as $c): ?>
                    <tr<?= $editId === (int)$c['id'] ? ' class="bg-y2k-blue/10"' : '' ?>>
                        <td class="cell-main">
                            <p class="flex items-center gap-2 font-medium text-white"><span class="cat-dot cat-<?= e($c['slug']) ?>" aria-hidden="true"></span><?= e($c['name']) ?></p>
                            <p class="mt-0.5 line-clamp-1 text-xs text-ink-faint"><?= e($c['description'] ?? '') ?></p>
                        </td>
                        <td data-label="Slug" class="font-mono text-xs"><?= e($c['slug']) ?></td>
                        <td data-label="Products" class="num"><a class="link" href="<?= e(url('admin/products.php?category=' . urlencode($c['slug']))) ?>"><?= (int)$c['active'] ?> active</a><?= (int)$c['total'] > (int)$c['active'] ? ' <span class="text-ink-faint">/ ' . (int)$c['total'] . '</span>' : '' ?></td>
                        <td data-label="Order" class="num"><?= (int)$c['sort_order'] ?></td>
                        <td data-label="Actions">
                            <div class="flex justify-end gap-1">
                                <a class="btn btn-ghost btn-icon btn-sm" href="<?= e(url('admin/categories.php?edit=' . (int)$c['id'])) ?>" aria-label="Edit <?= e($c['name']) ?>"><?= icon('edit', 'w-4 h-4') ?></a>
                                <form method="post" data-confirm="Delete the category &quot;<?= e($c['name']) ?>&quot;?" data-confirm-label="Delete">
                                    <?= csrf_field() ?><input type="hidden" name="action" value="delete"><input type="hidden" name="id" value="<?= (int)$c['id'] ?>">
                                    <button type="submit" class="btn btn-ghost btn-icon btn-sm text-danger" aria-label="Delete <?= e($c['name']) ?>"<?= (int)$c['total'] > 0 ? ' title="Has products: can\'t be deleted"' : '' ?>><?= icon('trash', 'w-4 h-4') ?></button>
                                </form>
                            </div>
                        </td>
                    </tr>
                <?php endforeach; ?>
            </tbody>
        </table>
    </div>

    <form method="post" action="<?= e(url('admin/categories.php' . ($editId ? '?edit=' . $editId : ''))) ?>" class="panel panel-pad space-y-5 xl:sticky xl:top-24" novalidate>
        <?= csrf_field() ?>
        <input type="hidden" name="action" value="save">
        <input type="hidden" name="id" value="<?= (int)$editId ?>">
        <div class="flex items-center justify-between">
            <h2 class="font-semibold text-white"><?= $editId ? 'Edit category' : 'Add a category' ?></h2>
            <?php if ($editId): ?><a href="<?= e(url('admin/categories.php')) ?>" class="link text-sm">Cancel</a><?php endif; ?>
        </div>
        <div class="field">
            <label class="label" for="name">Name</label>
            <input class="input" id="name" name="name" value="<?= old($old, 'name') ?>" required maxlength="60" data-slug-source<?= field_aria($errors, 'name') ?>>
            <?= field_error($errors, 'name') ?>
        </div>
        <div class="field">
            <label class="label" for="slug">Slug</label>
            <input class="input font-mono text-sm" id="slug" name="slug" value="<?= old($old, 'slug') ?>" maxlength="60" data-slug-target<?= field_aria($errors, 'slug') ?>>
            <p class="help">Used in links: products.php?category=<span class="text-ink">slug</span></p>
            <?= field_error($errors, 'slug') ?>
        </div>
        <div class="field">
            <label class="label" for="description">Description</label>
            <textarea class="textarea" id="description" name="description" rows="3" maxlength="255"<?= field_aria($errors, 'description') ?>><?= old($old, 'description') ?></textarea>
            <?= field_error($errors, 'description') ?>
        </div>
        <div class="field">
            <label class="label" for="sort_order">Order</label>
            <input class="input" type="number" id="sort_order" name="sort_order" value="<?= old($old, 'sort_order') ?>" min="0" max="999"<?= field_aria($errors, 'sort_order') ?>>
            <p class="help">Lower numbers show first.</p>
            <?= field_error($errors, 'sort_order') ?>
        </div>
        <button type="submit" class="btn btn-primary btn-block"><?= $editId ? 'Save category' : 'Add category' ?></button>
    </form>
</div>
<?php admin_end(); ?>
