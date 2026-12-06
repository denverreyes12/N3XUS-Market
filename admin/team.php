<?php
/**
 * Admin → Team: the "Meet the Team" cards on the About page.
 * Add / edit (?edit=N) / delete members and upload photos (uploads/team/).
 * Seeded members point to assets/img/team/memberN.jpg; until those files exist
 * the About page shows initials.
 */
require dirname(__DIR__) . '/includes/bootstrap.php';
$admin = require_admin();
require __DIR__ . '/includes/admin.php';

$editId = input_int('edit');
$editing = $editId ? q('SELECT * FROM team_members WHERE id = ?', [$editId])->fetch() : null;
$errors = [];
$old = $editing ?: ['name' => '', 'role' => '', 'bio' => '', 'photo' => null, 'sort_order' => (int)q('SELECT COALESCE(MAX(sort_order), 0) + 1 FROM team_members')->fetchColumn()];

if (is_post()) {
    csrf_verify('admin/team.php');
    $id = input_int('id');
    $member = $id ? q('SELECT * FROM team_members WHERE id = ?', [$id])->fetch() : null;

    if (input('action') === 'delete') {
        if ($member) {
            q('DELETE FROM team_members WHERE id = ?', [$id]);
            delete_upload($member['photo']);
            log_activity('delete', 'team', $id, $member['name']);
            flash('success', $member['name'] . ' was removed from the team page.');
        }
        redirect('admin/team.php');
    }
    if (input('action') === 'remove_photo' && $member) {
        delete_upload($member['photo']);
        q('UPDATE team_members SET photo = NULL WHERE id = ?', [$id]);
        log_activity('update', 'team', $id, $member['name'] . ' (photo removed)');
        flash('success', 'Photo removed. Initials are shown instead.');
        redirect('admin/team.php?edit=' . $id);
    }

    foreach (['name', 'role', 'bio', 'sort_order'] as $k) {
        $old[$k] = input($k);
    }
    $old['photo'] = $member['photo'] ?? null;
    $errors = validate($old, [
        'name'       => 'required|name|max:100',
        'role'       => 'required|min:2|max:100',
        'bio'        => 'max:255',
        'sort_order' => 'required|integer|between:0,999',
    ], ['bio' => 'Contribution', 'sort_order' => 'Order']);
    $photo = null;
    if (!$errors) {
        [$photo, $photoError] = store_uploaded_image('photo', 'team');
        if ($photoError) {
            $errors['photo'] = $photoError;
        }
    }
    if (!$errors) {
        if ($member) {
            q('UPDATE team_members SET name = ?, role = ?, bio = ?, sort_order = ?' . ($photo ? ', photo = ?' : '') . ' WHERE id = ?',
                array_merge([$old['name'], $old['role'], $old['bio'] ?: null, (int)$old['sort_order']], $photo ? [$photo] : [], [$id]));
            if ($photo) {
                delete_upload($member['photo']);
            }
            log_activity('update', 'team', $id, $old['name']);
            flash('success', $old['name'] . ' saved.');
        } else {
            q('INSERT INTO team_members (name, role, bio, photo, sort_order) VALUES (?, ?, ?, ?, ?)', [$old['name'], $old['role'], $old['bio'] ?: null, $photo, (int)$old['sort_order']]);
            log_activity('create', 'team', (int)db()->lastInsertId(), $old['name']);
            flash('success', $old['name'] . ' added to the team.');
        }
        redirect('admin/team.php');
    }
    $editId = $id;
}

$members = q('SELECT * FROM team_members ORDER BY sort_order, id')->fetchAll();

admin_start('Team', 'team.php', '<a href="' . e(url('about.php#team')) . '" class="btn btn-secondary btn-sm" target="_blank" rel="noopener">' . icon('external', 'w-4 h-4') . ' View About page</a>');
?>
<div class="grid grid-cols-1 gap-6 xl:grid-cols-[minmax(0,1fr)_380px] xl:items-start">
    <div>
        <?php if (!$members): ?>
            <div class="empty-state"><?= icon('users', 'w-8 h-8 text-ink-faint') ?><h2>No team members</h2><p>Add the group members with the form.</p></div>
        <?php else: ?>
            <ul class="grid grid-cols-1 gap-3 sm:grid-cols-2">
                <?php foreach ($members as $m): $photoUrl = team_photo_url($m['photo']); ?>
                    <li class="panel flex gap-4 p-4<?= $editId === (int)$m['id'] ? ' border-y2k-light' : '' ?>">
                        <?php if ($photoUrl): ?>
                            <img src="<?= e($photoUrl) ?>" alt="" width="64" height="64" class="h-16 w-16 shrink-0 rounded-xl object-cover">
                        <?php else: ?>
                            <span class="avatar h-16 w-16 shrink-0 rounded-xl text-lg" aria-hidden="true"><?= e(initials($m['name'])) ?></span>
                        <?php endif; ?>
                        <div class="min-w-0 flex-1">
                            <p class="font-medium text-white"><?= e($m['name']) ?></p>
                            <p class="text-sm text-y2k-light"><?= e($m['role']) ?></p>
                            <p class="mt-1 line-clamp-2 text-xs text-ink-faint"><?= e($m['bio'] ?? '') ?></p>
                            <?php if ($m['photo'] && !$photoUrl): ?><p class="mt-1 text-xs text-warning">Photo file missing: <?= e(basename($m['photo'])) ?></p><?php endif; ?>
                        </div>
                        <div class="flex flex-col gap-1">
                            <a class="btn btn-ghost btn-icon btn-sm" href="<?= e(url('admin/team.php?edit=' . (int)$m['id'])) ?>" aria-label="Edit <?= e($m['name']) ?>"><?= icon('edit', 'w-4 h-4') ?></a>
                            <form method="post" data-confirm="Remove <?= e($m['name']) ?> from the team page?" data-confirm-label="Remove">
                                <?= csrf_field() ?><input type="hidden" name="action" value="delete"><input type="hidden" name="id" value="<?= (int)$m['id'] ?>">
                                <button type="submit" class="btn btn-ghost btn-icon btn-sm text-danger" aria-label="Remove <?= e($m['name']) ?>"><?= icon('trash', 'w-4 h-4') ?></button>
                            </form>
                        </div>
                    </li>
                <?php endforeach; ?>
            </ul>
        <?php endif; ?>
    </div>

    <form method="post" enctype="multipart/form-data" action="<?= e(url('admin/team.php' . ($editId ? '?edit=' . $editId : ''))) ?>" class="panel panel-pad space-y-5 xl:sticky xl:top-24" novalidate>
        <?= csrf_field() ?>
        <input type="hidden" name="action" value="save">
        <input type="hidden" name="id" value="<?= (int)$editId ?>">
        <div class="flex items-center justify-between">
            <h2 class="font-semibold text-white"><?= $editId ? 'Edit member' : 'Add a member' ?></h2>
            <?php if ($editId): ?><a href="<?= e(url('admin/team.php')) ?>" class="link text-sm">Cancel</a><?php endif; ?>
        </div>
        <div class="field">
            <label class="label" for="name">Full name</label>
            <input class="input" id="name" name="name" value="<?= old($old, 'name') ?>" required maxlength="100"<?= field_aria($errors, 'name') ?>>
            <?= field_error($errors, 'name') ?>
        </div>
        <div class="field">
            <label class="label" for="role">Role</label>
            <input class="input" id="role" name="role" value="<?= old($old, 'role') ?>" required maxlength="100" placeholder="e.g. Backend Developer"<?= field_aria($errors, 'role') ?>>
            <?= field_error($errors, 'role') ?>
        </div>
        <div class="field">
            <label class="label" for="bio">Contribution</label>
            <textarea class="textarea" id="bio" name="bio" rows="3" maxlength="255" data-counter="bio-count"<?= field_aria($errors, 'bio') ?>><?= old($old, 'bio') ?></textarea>
            <div class="flex justify-between gap-3"><?= field_error($errors, 'bio') ?: '<p class="help">One line about what they built.</p>' ?><p class="help" id="bio-count"></p></div>
        </div>
        <div class="field">
            <label class="label" for="photo">Photo</label>
            <img id="photo-preview" src="<?= e(team_photo_url($old['photo'] ?? null) ?? '') ?>" alt="" width="96" height="96" class="mb-2 h-24 w-24 rounded-xl object-cover"<?= team_photo_url($old['photo'] ?? null) ? '' : ' hidden' ?>>
            <input class="input file:mr-3 file:rounded-lg file:border-0 file:bg-white/10 file:px-3 file:py-1.5 file:text-sm file:text-white" type="file" id="photo" name="photo" accept="image/jpeg,image/png,image/webp" data-preview="photo-preview" data-max-bytes="<?= MAX_IMAGE_BYTES ?>"<?= field_aria($errors, 'photo') ?>>
            <p class="help">Square JPG/PNG/WebP, at least 400×400, up to <?= e(format_bytes(MAX_IMAGE_BYTES)) ?>.</p>
            <?= field_error($errors, 'photo') ?>
        </div>
        <div class="field">
            <label class="label" for="sort_order">Order</label>
            <input class="input" type="number" id="sort_order" name="sort_order" value="<?= old($old, 'sort_order') ?>" min="0" max="999"<?= field_aria($errors, 'sort_order') ?>>
            <?= field_error($errors, 'sort_order') ?>
        </div>
        <button type="submit" class="btn btn-primary btn-block"><?= $editId ? 'Save member' : 'Add member' ?></button>
    </form>
    <?php if ($editing && $editing['photo'] && str_starts_with($editing['photo'], 'uploads/')): ?>
        <form method="post" class="xl:col-start-2 -mt-3" data-confirm="Remove this photo?" data-confirm-label="Remove photo">
            <?= csrf_field() ?><input type="hidden" name="action" value="remove_photo"><input type="hidden" name="id" value="<?= (int)$editId ?>">
            <button type="submit" class="btn btn-ghost btn-sm text-danger"><?= icon('trash', 'w-4 h-4') ?> Remove uploaded photo</button>
        </form>
    <?php endif; ?>
</div>
<?php admin_end(); ?>
