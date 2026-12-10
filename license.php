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
        <p class="mt-3 text-ink-dim">One license covers every pack in the store. Last updated <?= e(date('F Y')) ?>.</p>

        <div class="mt-10 grid grid-cols-1 gap-4 sm:grid-cols-2">
            <section class="panel panel-pad" aria-labelledby="can-title">
                <h2 id="can-title" class="flex items-center gap-2 font-semibold text-success"><?= icon('check-circle', 'w-5 h-5') ?> Allowed</h2>
                <ul class="mt-3 space-y-2 text-sm text-ink-dim">
                    <li>Use the files in your own projects, personal or commercial</li>
                    <li>Use them in jobs you do for paying clients</li>
                    <li>Put them in videos, streams and posts that earn money</li>
                    <li>Change, recolor, trim and mix them with your own work</li>
                    <li>Reuse them in as many projects as you want, with no expiry</li>
                </ul>
            </section>
            <section class="panel panel-pad" aria-labelledby="cant-title">
                <h2 id="cant-title" class="flex items-center gap-2 font-semibold text-danger"><?= icon('x', 'w-5 h-5') ?> Not allowed</h2>
                <ul class="mt-3 space-y-2 text-sm text-ink-dim">
                    <li>Selling, sharing or giving away the original files</li>
                    <li>Posting them on any other stock or asset website</li>
                    <li>Bundling them into templates or packs that you sell</li>
                    <li>Presenting the original assets as something you made</li>
                    <li>Using them for anything unlawful, hateful or deceptive</li>
                </ul>
            </section>
        </div>

        <div class="prose-n3 mt-12 max-w-none">
            <h2>1. Who gets the license</h2>
            <p>Buying a pack gives you (one person, or one student organization account) a <strong>non-exclusive and non-transferable license</strong> to use its files. You can't pass the license on to someone else. The copyright stays with the creators.</p>

            <h2>2. What you can make with it</h2>
            <p>The assets can go into an <strong>end product</strong>, meaning a finished piece that adds your own work to the asset: a design, a video, an edited photo, a website, a social post or something you print. You're free to publish or sell that end product.</p>

            <h2>3. Working with a team</h2>
            <p>Everyone on your team who opens or edits the source files needs a copy of their own. Sharing the finished export, like the final video or image, with teammates or clients is always okay.</p>

            <h2>4. Fonts, music and other people's content</h2>
            <p>A few templates point to free fonts or sounds that we don't include. Those belong to their own creators and follow their own licenses, which you'll find in the pack's README.</p>

            <h2>5. Refunds</h2>
            <p>Since a digital file can't be returned, refunds only apply if a file is broken or clearly isn't what we described. <a href="<?= e(url('contact.php')) ?>">Contact support</a> within 7 days and we'll replace it or refund you.</p>

            <h2>6. About this being a school project</h2>
            <p><?= e(APP_NAME) ?> was built by <?= e(APP_TEAM) ?> for <?= e(APP_COURSE) ?>. Payments are only simulated, so no real money is charged, and the files in the store are placeholders.</p>
        </div>
    </div>
</main>
<?php require __DIR__ . '/includes/footer.php'; ?>
