<?php
/**
 * Standard license that applies to every pack sold on the store.
 */
require __DIR__ . '/includes/bootstrap.php';

$pageTitle = 'License';
$pageDescription = 'What you can and can\'t do with assets bought on ' . APP_NAME . '.';
require __DIR__ . '/includes/head.php';
require __DIR__ . '/includes/header.php';
?>
<main id="main" class="container-site flex-1 pb-20 pt-28 lg:pt-32">
    <div class="mx-auto max-w-3xl">
        <h1 class="display text-4xl text-white sm:text-5xl">License</h1>
        <p class="mt-3 text-ink-dim">One simple license for every pack. Last updated <?= e(date('F Y')) ?>.</p>

        <div class="mt-10 grid grid-cols-1 gap-4 sm:grid-cols-2">
            <section class="panel panel-pad" aria-labelledby="can-title">
                <h2 id="can-title" class="flex items-center gap-2 font-semibold text-success"><?= icon('check-circle', 'w-5 h-5') ?> You can</h2>
                <ul class="mt-3 space-y-2 text-sm text-ink-dim">
                    <li>Use the assets in personal and commercial projects</li>
                    <li>Use them in client work you get paid for</li>
                    <li>Use them in monetised videos, streams and social posts</li>
                    <li>Edit, recolour, cut and combine them with your own work</li>
                    <li>Use them in unlimited projects, forever</li>
                </ul>
            </section>
            <section class="panel panel-pad" aria-labelledby="cant-title">
                <h2 id="cant-title" class="flex items-center gap-2 font-semibold text-danger"><?= icon('x', 'w-5 h-5') ?> You can't</h2>
                <ul class="mt-3 space-y-2 text-sm text-ink-dim">
                    <li>Resell, share or give away the files themselves</li>
                    <li>Upload them to other stock or asset sites</li>
                    <li>Include them in templates or packs you sell</li>
                    <li>Claim the original assets as your own work</li>
                    <li>Use them in anything illegal, hateful or misleading</li>
                </ul>
            </section>
        </div>

        <div class="prose-n3 mt-12 max-w-none">
            <h2>1. Who this license is for</h2>
            <p>When you buy a pack, you (one person, or one student organisation account) get a <strong>non-exclusive, non-transferable license</strong> to use the files. The creators keep the copyright.</p>

            <h2>2. End products</h2>
            <p>You may use the assets inside an <strong>end product</strong>: a finished design, video, photo edit, website, social post or print piece where the asset is combined with your own work. You can sell or publish that end product.</p>

            <h2>3. Sharing within a team</h2>
            <p>If you work in a team, each person who opens or edits the source files needs their own copy. Sending the final exported video or image to teammates and clients is always fine.</p>

            <h2>4. Fonts, music and third-party content</h2>
            <p>Some templates mention free fonts or sounds that aren't included. Those follow their own licenses, which are linked in each pack's README.</p>

            <h2>5. Refunds</h2>
            <p>Digital files can't be returned. If a file is broken or clearly not as described, <a href="<?= e(url('contact.php')) ?>">contact support</a> within 7 days and we'll fix it or refund you.</p>

            <h2>6. School project notice</h2>
            <p><?= e(APP_NAME) ?> is a student project for <?= e(APP_COURSE) ?> by <?= e(APP_TEAM) ?>. Payments are simulated and no real money is charged. Demo files are placeholders.</p>
        </div>
    </div>
</main>
<?php require __DIR__ . '/includes/footer.php'; ?>
