<?php
/**
 * Admin → Products → New / Edit (product-edit.php or product-edit.php?id=N).
 * Image: JPG/PNG/WebP up to MAX_IMAGE_BYTES → uploads/products/ (random file name).
 * File:  .zip up to MAX_PRODUCT_FILE_BYTES → storage/downloads/ (not web-accessible).
 */
require dirname(__DIR__) . '/includes/bootstrap.php';
$admin = require_admin();
require __DIR__ . '/includes/admin.php';

$id = input_int('id');
$product = $id ? q('SELECT p.*, c.slug AS category_slug FROM products p JOIN categories c ON c.id = p.category_id WHERE p.id = ?', [$id])->fetch() : null;
if ($id && !$product) {
    flash('error', 'Product not found.');
    redirect('admin/products.php');
}
$categories = category_list();
$isNew = !$product;

/** Next free product code: N3-031, N3-032 … */
function next_sku(): string
{
    $max = (int)q("SELECT MAX(CAST(SUBSTRING_INDEX(sku, '-', -1) AS UNSIGNED)) FROM products WHERE sku LIKE ?", [ORDER_PREFIX . '-%'])->fetchColumn();
    return ORDER_PREFIX . '-' . sprintf('%03d', $max + 1);
}

$old = $product ?: [
    'name' => '', 'slug' => '', 'sku' => next_sku(), 'category_id' => '', 'price' => '', 'short_desc' => '',
    'description' => '', 'whats_included' => '', 'software_req' => '', 'status' => 'draft', 'is_featured' => 0,
    'image' => null, 'file_path' => null, 'file_size' => 0,
];
$errors = [];

if (is_post()) {
    csrf_verify('admin/product-edit.php' . ($id ? '?id=' . $id : ''));
    foreach (['name', 'slug', 'sku', 'category_id', 'price', 'short_desc', 'description', 'whats_included', 'software_req', 'status'] as $k) {
        $old[$k] = input($k);
    }
    $old['slug'] = $old['slug'] !== '' ? slugify($old['slug']) : slugify($old['name']);
    $old['sku'] = strtoupper($old['sku']);
    $old['is_featured'] = !empty($_POST['is_featured']) ? 1 : 0;

    $errors = validate($old, [
        'name'           => 'required|min:3|max:120',
        'slug'           => 'required|slug|max:140',
        'sku'            => 'required|max:20|regex:/^[A-Z0-9]+-[0-9]{3,}$/',
        'category_id'    => 'required|in:' . implode(',', array_column($categories, 'id')),
        'price'          => 'required|numeric|between:0,99999',
        'short_desc'     => 'required|min:10|max:255',
        'description'    => 'required|min:20|max:5000',
        'whats_included' => 'max:2000',
        'software_req'   => 'max:255',
        'status'         => 'required|in:active,draft,archived',
    ], ['sku' => 'Product code', 'category_id' => 'Category', 'short_desc' => 'Short description', 'whats_included' => 'What\'s included', 'software_req' => 'Software']);
    if (!empty($errors['sku']) && str_contains($errors['sku'], 'format')) {
        $errors['sku'] = 'Use the format ' . ORDER_PREFIX . '-031.';
    }
    if (empty($errors['slug']) && q('SELECT 1 FROM products WHERE slug = ? AND id <> ?', [$old['slug'], $id])->fetchColumn()) {
        $errors['slug'] = 'Another product already uses this URL slug.';
    }
    if (empty($errors['sku']) && q('SELECT 1 FROM products WHERE sku = ? AND id <> ?', [$old['sku'], $id])->fetchColumn()) {
        $errors['sku'] = 'Another product already uses this code.';
    }
    if ($old['status'] === 'active' && empty($product['file_path']) && empty($_FILES['product_file']['name'])) {
        $errors['product_file'] = 'Upload the product .zip before making it active (customers need something to download).';
    }

    // Only move uploads into place once the text fields are valid.
    $newImage = $newFile = null;
    $newSize = 0;
    if (!$errors) {
        [$newImage, $imgError] = store_uploaded_image('image', 'products');
        if ($imgError) {
            $errors['image'] = $imgError;
        }
        [$newFile, $newSize, $fileError] = store_uploaded_zip('product_file', $old['slug']);
        if ($fileError) {
            $errors['product_file'] = $fileError;
        }
        if ($errors) { // undo the half-finished upload
            delete_upload($newImage);
            delete_product_file($newFile);
        }
    }

    if (!$errors) {
        $fields = [
            'category_id' => (int)$old['category_id'], 'sku' => $old['sku'], 'name' => $old['name'], 'slug' => $old['slug'],
            'short_desc' => $old['short_desc'], 'description' => $old['description'], 'whats_included' => $old['whats_included'] ?: null,
            'price' => round((float)$old['price'], 2), 'software_req' => $old['software_req'] ?: null,
            'is_featured' => $old['is_featured'], 'status' => $old['status'],
        ];
        if ($newImage) {
            $fields['image'] = $newImage;
        }
        if ($newFile) {
            $fields['file_path'] = $newFile;
            $fields['file_size'] = $newSize;
        }
        if ($isNew) {
            q('INSERT INTO products (' . implode(', ', array_keys($fields)) . ') VALUES (' . implode(', ', array_fill(0, count($fields), '?')) . ')', array_values($fields));
            $id = (int)db()->lastInsertId();
            log_activity('create', 'product', $id, $old['name']);
            flash('success', $old['name'] . ' was created.');
        } else {
            $set = implode(', ', array_map(fn($k) => "$k = ?", array_keys($fields)));
            q("UPDATE products SET $set WHERE id = ?", [...array_values($fields), $id]);
            if ($newImage) {
                delete_upload($product['image']);
            }
            if ($newFile && $product['file_path'] !== $newFile) {
                delete_product_file($product['file_path']);
            }
            log_activity('update', 'product', $id, $old['name'] . ($newImage ? ' (new image)' : '') . ($newFile ? ' (new file)' : ''));
            flash('success', 'Changes to ' . $old['name'] . ' were saved.');
        }
        redirect('admin/product-edit.php?id=' . $id);
    }
}

$preview = $product ? product_image_url($product) : null;
admin_start($isNew ? 'New product' : 'Edit product', 'products.php',
    $product && $product['status'] === 'active' ? '<a href="' . e(url('product.php?slug=' . urlencode($product['slug']))) . '" class="btn btn-secondary btn-sm" target="_blank" rel="noopener">' . icon('external', 'w-4 h-4') . ' View in store</a>' : '');
?>
<?= admin_back('products.php', 'All products') ?>

<form method="post" enctype="multipart/form-data" class="mt-4 grid grid-cols-1 gap-6 xl:grid-cols-[minmax(0,1fr)_340px]" novalidate>
    <?= csrf_field() ?>
    <?php if ($errors): ?>
        <div class="alert alert-error xl:col-span-2" role="alert"><?= icon('alert', 'w-5 h-5 shrink-0') ?><span>Please fix the <?= count($errors) === 1 ? 'field' : count($errors) . ' fields' ?> marked below. Uploaded files were not saved.</span></div>
    <?php endif; ?>

    <div class="space-y-6">
        <section class="panel panel-pad space-y-5">
            <h2 class="font-semibold text-white">Details</h2>
            <div class="field">
                <label class="label" for="name">Name</label>
                <input class="input" id="name" name="name" value="<?= old($old, 'name') ?>" required maxlength="120" data-slug-source<?= field_aria($errors, 'name') ?>>
                <?= field_error($errors, 'name') ?>
            </div>
            <div class="grid grid-cols-1 gap-5 sm:grid-cols-2">
                <div class="field">
                    <label class="label" for="slug">URL slug</label>
                    <input class="input font-mono text-sm" id="slug" name="slug" value="<?= old($old, 'slug') ?>" maxlength="140" data-slug-target<?= field_aria($errors, 'slug') ?>>
                    <p class="help">product.php?slug=<span class="text-ink">this-part</span>. Filled from the name if empty.</p>
                    <?= field_error($errors, 'slug') ?>
                </div>
                <div class="field">
                    <label class="label" for="sku">Product code</label>
                    <input class="input font-mono text-sm" id="sku" name="sku" value="<?= old($old, 'sku') ?>" required maxlength="20"<?= field_aria($errors, 'sku') ?>>
                    <?= field_error($errors, 'sku') ?>
                </div>
            </div>
            <div class="field">
                <label class="label" for="short_desc">Short description</label>
                <input class="input" id="short_desc" name="short_desc" value="<?= old($old, 'short_desc') ?>" required maxlength="255" data-counter="short-count"<?= field_aria($errors, 'short_desc') ?>>
                <div class="flex justify-between gap-3"><?= field_error($errors, 'short_desc') ?: '<p class="help">Shown on product cards.</p>' ?><p class="help" id="short-count"></p></div>
            </div>
            <div class="field">
                <label class="label" for="description">Full description</label>
                <textarea class="textarea" id="description" name="description" rows="7" required maxlength="5000"<?= field_aria($errors, 'description') ?>><?= old($old, 'description') ?></textarea>
                <?= field_error($errors, 'description') ?>
            </div>
            <div class="grid grid-cols-1 gap-5 sm:grid-cols-2">
                <div class="field">
                    <label class="label" for="whats_included">What's included</label>
                    <textarea class="textarea" id="whats_included" name="whats_included" rows="5" maxlength="2000"<?= field_aria($errors, 'whats_included') ?>><?= old($old, 'whats_included') ?></textarea>
                    <p class="help">One item per line.</p>
                    <?= field_error($errors, 'whats_included') ?>
                </div>
                <div class="field">
                    <label class="label" for="software_req">Works with</label>
                    <input class="input" id="software_req" name="software_req" value="<?= old($old, 'software_req') ?>" maxlength="255" placeholder="Photoshop CC 2020+, Canva"<?= field_aria($errors, 'software_req') ?>>
                    <?= field_error($errors, 'software_req') ?>
                </div>
            </div>
        </section>

        <section class="panel panel-pad space-y-5">
            <h2 class="font-semibold text-white">Files</h2>
            <div class="grid grid-cols-1 gap-6 sm:grid-cols-[200px_minmax(0,1fr)]">
                <img id="image-preview" src="<?= e($preview ?? '') ?>" alt="Current product image" width="400" height="300" class="aspect-[4/3] w-full rounded-xl border border-line object-cover"<?= $preview ? '' : ' hidden' ?>>
                <div class="field">
                    <label class="label" for="image">Preview image</label>
                    <input class="input file:mr-3 file:rounded-lg file:border-0 file:bg-white/10 file:px-3 file:py-1.5 file:text-sm file:text-white" type="file" id="image" name="image" accept="image/jpeg,image/png,image/webp" data-preview="image-preview" data-max-bytes="<?= MAX_IMAGE_BYTES ?>"<?= field_aria($errors, 'image') ?>>
                    <p class="help">JPG, PNG or WebP, up to <?= e(format_bytes(MAX_IMAGE_BYTES)) ?>. 4:3, about 1200×900 works best.<?= $product && !$product['image'] ? ' Currently using the generated placeholder.' : '' ?></p>
                    <?= field_error($errors, 'image') ?>
                </div>
            </div>
            <div class="field">
                <label class="label" for="product_file">Download file (.zip)</label>
                <input class="input file:mr-3 file:rounded-lg file:border-0 file:bg-white/10 file:px-3 file:py-1.5 file:text-sm file:text-white" type="file" id="product_file" name="product_file" accept=".zip,application/zip"<?= field_aria($errors, 'product_file') ?>>
                <p class="help">
                    Up to <?= e(format_bytes(MAX_PRODUCT_FILE_BYTES)) ?> (free hosting limit). Stored outside the public folder; only buyers can download it.
                    <?php if ($product && $product['file_path']): ?><br>Current file: <span class="font-mono text-ink"><?= e($product['file_path']) ?></span><?= is_file(APP_ROOT . '/storage/downloads/' . basename($product['file_path'])) ? '' : ' <span class="text-danger">(missing on server!)</span>' ?><?php endif; ?>
                </p>
                <?= field_error($errors, 'product_file') ?>
            </div>
        </section>
    </div>

    <aside class="space-y-6">
        <section class="panel panel-pad space-y-5">
            <h2 class="font-semibold text-white">Publishing</h2>
            <div class="field">
                <label class="label" for="status">Status</label>
                <select class="select" id="status" name="status"<?= field_aria($errors, 'status') ?>><?= options_html(['active' => 'Active (visible in store)', 'draft' => 'Draft (hidden)', 'archived' => 'Archived (hidden, kept for old orders)'], (string)$old['status']) ?></select>
                <?= field_error($errors, 'status') ?>
            </div>
            <div class="field">
                <label class="label" for="category_id">Category</label>
                <select class="select" id="category_id" name="category_id" required<?= field_aria($errors, 'category_id') ?>><option value="">Choose…</option><?= options_html(array_column($categories, 'name', 'id'), (string)$old['category_id']) ?></select>
                <?= field_error($errors, 'category_id') ?>
            </div>
            <div class="field">
                <label class="label" for="price">Price (<?= e(STORE_CURRENCY_SYMBOL) ?>)</label>
                <input class="input" type="number" id="price" name="price" value="<?= old($old, 'price') ?>" min="0" max="99999" step="0.01" required inputmode="decimal"<?= field_aria($errors, 'price') ?>>
                <?= field_error($errors, 'price') ?>
            </div>
            <label class="flex items-center gap-3 text-sm text-ink">
                <input type="checkbox" class="checkbox" name="is_featured" value="1"<?= $old['is_featured'] ? ' checked' : '' ?>> Show in "Featured packs" on the homepage
            </label>
            <button type="submit" class="btn btn-primary btn-block"><?= $isNew ? 'Create product' : 'Save changes' ?></button>
        </section>
        <?php if ($product): ?>
            <section class="panel panel-pad text-sm text-ink-dim">
                <dl class="space-y-2">
                    <div class="flex justify-between"><dt>Downloads</dt><dd class="text-white"><?= number_format((int)$product['downloads_count']) ?></dd></div>
                    <div class="flex justify-between"><dt>Created</dt><dd class="text-white"><?= e(format_date($product['created_at'])) ?></dd></div>
                    <div class="flex justify-between"><dt>Last updated</dt><dd class="text-white"><?= e(format_date($product['updated_at'], true)) ?></dd></div>
                </dl>
            </section>
        <?php endif; ?>
    </aside>
</form>
<?php admin_end(); ?>
