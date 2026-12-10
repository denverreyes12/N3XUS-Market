<?php
/**
 * About N3XUS Market + Meet the Team.
 * Team cards come from the team_members table (edit them in Admin → Team).
 * Photos: assets/img/team/memberN.jpg (or uploaded in admin); initials are shown until a photo exists.
 */
require __DIR__ . '/includes/bootstrap.php';

$team = q('SELECT * FROM team_members ORDER BY sort_order, id')->fetchAll();
$facts = q("SELECT (SELECT COUNT(*) FROM products WHERE status = 'active') AS products,
                   (SELECT COUNT(*) FROM categories) AS categories,
                   (SELECT COUNT(*) FROM users WHERE role = 'customer') AS customers")->fetch();

$tools = [
    'photoshop'     => ['Photoshop', 'Poster and social templates'],
    'illustrator'   => ['Illustrator', 'Vector graphics and icons'],
    'premiere'      => ['Premiere Pro', 'Transitions and editing packs'],
    'after-effects' => ['After Effects', 'Overlays and motion'],
    'figma'         => ['Figma', 'UI design and wireframes'],
    'canva'         => ['Canva', 'Beginner-friendly templates'],
    'vs-code'       => ['VS Code', 'Writing the PHP, CSS and JS'],
    'mysql'         => ['MySQL', 'Products, orders and accounts'],
];
$pillars = [
    ['image', 'Design', 'Visuals that say a lot with a little: Photoshop templates, vector graphics and mockups that are ready to use right away.'],
    ['film', 'Edit', 'Rhythmic, cinematic video: Lightroom presets, VHS overlays, Premiere transitions and sound effects that make edits feel finished.'],
    ['layout', 'Build', 'A fast, secure web store to deliver it all: accounts, checkout, verified downloads and an admin panel to run it.'],
];

$pageTitle = 'About';
$pageDescription = APP_NAME . ' is a group project by ' . APP_TEAM . ' (' . APP_COURSE . '): an affordable digital asset store for student creators.';
require __DIR__ . '/includes/head.php';
require __DIR__ . '/includes/header.php';
?>
<main id="main" class="flex-1 pb-20 pt-28 lg:pt-32">
    <section class="container-site" aria-labelledby="about-title">
        <div class="max-w-3xl">
            <h1 id="about-title" class="display text-4xl text-white sm:text-6xl">About <?= e(APP_SHORT_NAME) ?></h1>
            <p class="mt-5 text-lg leading-relaxed text-ink-dim"><?= e(APP_NAME) ?> is a digital marketplace for presets, templates, overlays, sound effects, mockups and graphics, priced for students and freelancers. <br><strong class="font-medium text-white"><?= e(APP_TEAM) ?></strong> - <strong class="font-medium text-white"><?= e(APP_COURSE) ?></strong>.</p>
        </div>
        <dl class="mt-10 grid max-w-3xl grid-cols-3 gap-3">
            <div class="panel px-4 py-4 sm:px-5"><dt class="text-sm text-ink-dim">Packs</dt><dd class="mt-1 text-2xl font-semibold text-white sm:text-3xl"><?= (int)$facts['products'] ?></dd></div>
            <div class="panel px-4 py-4 sm:px-5"><dt class="text-sm text-ink-dim">Categories</dt><dd class="mt-1 text-2xl font-semibold text-white sm:text-3xl"><?= (int)$facts['categories'] ?></dd></div>
            <div class="panel px-4 py-4 sm:px-5"><dt class="text-sm text-ink-dim">Customers</dt><dd class="mt-1 text-2xl font-semibold text-white sm:text-3xl"><?= (int)$facts['customers'] ?></dd></div>
        </dl>
    </section>

    <section class="container-site mt-20 grid grid-cols-1 gap-4 lg:grid-cols-3" aria-label="Why we built it">
        <article class="panel panel-pad reveal">
            <h2 class="flex items-center gap-2 text-lg font-semibold text-white"><?= icon('alert', 'w-5 h-5 text-y2k-magenta') ?> The problem</h2>
            <p class="mt-3 text-sm leading-relaxed text-ink-dim">Good creative assets are usually priced for agencies, sold in dollars and spread across many sites. Students making org pubmats, school films or their first client work often end up with low-quality freebies or pirated files.</p>
        </article>
        <article class="panel panel-pad reveal">
            <h2 class="flex items-center gap-2 text-lg font-semibold text-white"><?= icon('sparkle', 'w-5 h-5 text-y2k-light') ?> Our mission</h2>
            <p class="mt-3 text-sm leading-relaxed text-ink-dim">One local store with affordable, ready-to-use packs priced in pesos, a clear license, and a simple way to pay with GCash, Maya, card or bank transfer. Once your payment is verified, your downloads are always waiting in your account.</p>
        </article>
        <article class="panel panel-pad reveal">
            <h2 class="flex items-center gap-2 text-lg font-semibold text-white"><?= icon('users', 'w-5 h-5 text-success') ?> Who it's for</h2>
            <ul class="mt-3 space-y-1.5 text-sm text-ink-dim">
                <li>Student designers and video editors</li>
                <li>Org officers making pubmats and event content</li>
                <li>Freelancers and small content creators</li>
                <li>Anyone learning Photoshop, Premiere or Lightroom</li>
            </ul>
        </article>
    </section>

    <section class="container-site mt-20" aria-labelledby="pillars-title">
        <h2 id="pillars-title" class="display text-3xl text-white sm:text-4xl">What we do</h2>
        <div class="mt-8 grid grid-cols-1 gap-4 md:grid-cols-3">
            <?php foreach ($pillars as [$ico, $title, $text]): ?>
                <article class="panel panel-pad reveal">
                    <h3 class="flex items-center gap-3 font-tech text-xl tracking-[0.08em] text-white"><?= icon($ico, 'w-5 h-5 text-y2k-light') ?><?= e(strtoupper($title)) ?></h3>
                    <p class="mt-2 text-sm leading-relaxed text-ink-dim"><?= e($text) ?></p>
                </article>
            <?php endforeach; ?>
        </div>
    </section>

    <section id="team" class="container-site mt-24 scroll-mt-28" aria-labelledby="team-title">
        <div class="flex flex-wrap items-end justify-between gap-4">
            <div>
                <h2 id="team-title" class="display text-3xl text-white sm:text-4xl">Meet the team</h2>
                <p class="mt-2 text-ink-dim"><?= e(APP_TEAM) ?> · <?= e(APP_COURSE) ?></p>
            </div>
        </div>
        <?php if (!$team): ?>
            <p class="mt-8 text-ink-dim">Team details are coming soon.</p>
        <?php else: ?>
            <!-- 3D pop-out team cards: the cut-out photo stands in a glossy "Aero" frame and
                 breaks out of its top edge; the card tilts toward the pointer (assets/js/app.js). -->
            <ul class="team-grid mt-14">
                <?php foreach ($team as $i => $m):
                    $photo = team_photo_url($m['photo']);
                    $cutout = team_cutout_url($m['photo']);
                    $tone = ['sky', 'aqua', 'leaf'][$i % 3]; ?>
                    <li class="team-card reveal" data-tilt style="--i:<?= (int)$i ?>">
                        <div class="team-tilt">
                            <div class="team-stage<?= $cutout ? '' : ' is-flat' ?>">
                                <div class="team-frame team-frame-<?= $tone ?>" aria-hidden="true"><span class="team-gloss"></span><span class="team-bubbles"></span></div>
                                <?php if ($cutout): ?>
                                    <div class="team-cutout-clip"><img class="team-cutout" src="<?= e($cutout) ?>" alt="Photo of <?= e($m['name']) ?>" width="720" height="720" loading="lazy" decoding="async"></div>
                                <?php elseif ($photo): ?>
                                    <img class="team-photo" src="<?= e($photo) ?>" alt="Photo of <?= e($m['name']) ?>" width="600" height="600" loading="lazy" decoding="async">
                                <?php else: ?>
                                    <div class="team-photo team-initials" role="img" aria-label="<?= e($m['name']) ?> (photo coming soon)"><span aria-hidden="true"><?= e(initials($m['name'])) ?></span></div>
                                <?php endif; ?>
                            </div>
                            <div class="team-plate">
                                <h3 class="team-name"><?= e($m['name']) ?></h3>
                                <p class="team-role"><?= e($m['role']) ?></p>
                                <?php if ($m['bio']): ?><p class="team-bio"><?= e($m['bio']) ?></p><?php endif; ?>
                            </div>
                        </div>
                    </li>
                <?php endforeach; ?>
            </ul>
        <?php endif; ?>
    </section>

    <section class="container-site mt-24" aria-labelledby="tools-title">
        <h2 id="tools-title" class="display text-3xl text-white sm:text-4xl">Tools we use</h2>
        <p class="mt-2 max-w-2xl text-ink-dim">The packs are made with industry-standard creative apps. The store is plain PHP 8, MySQL, Tailwind CSS and vanilla JavaScript, so it runs on free shared hosting.</p>
        <ul class="mt-8 grid grid-cols-2 gap-3 sm:grid-cols-4">
            <?php foreach ($tools as $file => [$name, $use]): ?>
                <li class="panel flex items-center gap-3 p-4 reveal">
                    <img src="<?= e(asset('assets/img/tools/' . $file . '.webp')) ?>" alt="" width="40" height="40" class="h-10 w-10 shrink-0 object-contain" loading="lazy">
                    <div class="min-w-0">
                        <p class="font-medium text-white"><?= e($name) ?></p>
                        <p class="text-xs text-ink-faint"><?= e($use) ?></p>
                    </div>
                </li>
            <?php endforeach; ?>
        </ul>
    </section>

    <section class="container-site mt-24">
        <div class="panel panel-pad flex flex-col items-start justify-between gap-5 sm:flex-row sm:items-center">
            <div>
                <h2 class="text-xl font-semibold text-white">Ready to make something?</h2>
                <p class="mt-1 text-sm text-ink-dim">Browse <?= (int)$facts['products'] ?> packs, or ask us anything.</p>
            </div>
            <div class="flex flex-wrap gap-3">
                <a href="<?= e(url('products.php')) ?>" class="btn btn-primary">Browse products <?= icon('arrow-right', 'w-4 h-4') ?></a>
                <a href="<?= e(url('contact.php')) ?>" class="btn btn-secondary">Contact us</a>
            </div>
        </div>
    </section>
</main>
<?php require __DIR__ . '/includes/footer.php'; ?>
