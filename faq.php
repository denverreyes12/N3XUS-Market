<?php
/**
 * Frequently asked questions. Native <details> accordions: keyboard and screen-reader
 * friendly, no JavaScript needed.
 */
require __DIR__ . '/includes/bootstrap.php';

$faq = [
    'Buying & payment' => [
        ['How do I buy a pack?', 'Add packs to your cart, log in (or create a free account), choose a payment method at checkout and enter the reference number of your payment. Your order is created as "pending" until an admin verifies the payment.'],
        ['Is the payment real?', 'No. ' . APP_NAME . ' is a school project, so checkout is simulated and no money is charged. Type any reference in the format shown at checkout (for example 13 digits for GCash).'],
        ['Which payment methods are supported?', 'GCash, Maya, credit/debit card and bank transfer. Each one asks for its own reference format so admins can match payments quickly.'],
        ['Why is my order still pending?', 'An admin checks every payment reference by hand. This usually takes less than a day. Open the order in My orders and press "Check status" to refresh it.'],
        ['Can I buy the same pack twice?', 'No need. Once you own a pack it shows as "Owned" everywhere and you can download it again any time from My orders.'],
    ],
    'Downloads' => [
        ['Where are my downloads?', 'Go to Account → Orders & downloads, open a paid or completed order, and press Download next to each item. Files download as .zip archives.'],
        ['Can I download again later?', 'Yes. Your purchases stay in your account, so you can download them again whenever you need, on any device where you log in.'],
        ['The download says "unavailable". What now?', 'That means the file is being replaced or the order isn\'t verified yet. Contact support with your order number and we\'ll sort it out.'],
        ['Why can\'t I open a direct link to a file?', 'Files are stored outside the public folder and are only sent to the account that bought them. That keeps paid files from being shared by link.'],
    ],
    'Licenses & refunds' => [
        ['Can I use the assets in client work?', 'Yes. The standard license allows personal and commercial projects, including client work and monetised videos. You can\'t resell or redistribute the files themselves. See the full license.'],
        ['Do you give refunds?', 'Because downloads can\'t be "returned", refunds are only given for files that are broken or not as described. Contact support within 7 days with your order number.'],
        ['Can I share a pack with my classmates?', 'Each purchase is for one person. Classmates can buy their own copy. Packs are priced for students on purpose.'],
    ],
    'Account' => [
        ['I forgot my password.', 'Use "Forgot password" on the login page and answer your security question. If you don\'t remember the answer, contact support and an admin can give you a one-time reset code.'],
        ['Why was I logged out?', 'For your security you\'re logged out after 30 minutes without activity. Your cart is saved to your account, so nothing is lost.'],
        ['How do I change my email or password?', 'Go to Account → Profile to change your email, or Account → Password & security to change your password. Both ask for your current password first.'],
    ],
];

$pageTitle = 'FAQ';
$pageDescription = 'Answers about buying, downloads, payments, licenses and accounts on ' . APP_NAME . '.';
require __DIR__ . '/includes/head.php';
require __DIR__ . '/includes/header.php';
?>
<main id="main" class="container-site flex-1 pb-20 pt-28 lg:pt-32">
    <div class="mx-auto max-w-3xl">
        <h1 class="display text-4xl text-white sm:text-5xl">FAQ</h1>
        <p class="mt-3 text-ink-dim">Quick answers about buying, downloads and licenses. Can't find yours? <a class="link" href="<?= e(url('contact.php')) ?>">Ask support</a>.</p>

        <?php foreach ($faq as $section => $items): ?>
            <section class="mt-12" aria-labelledby="faq-<?= e(slugify($section)) ?>">
                <h2 id="faq-<?= e(slugify($section)) ?>" class="text-xl font-semibold text-white"><?= e($section) ?></h2>
                <div class="mt-4 divide-y divide-white/10 overflow-hidden rounded-2xl border border-line bg-panel/70">
                    <?php foreach ($items as [$q, $a]): ?>
                        <details class="group">
                            <summary class="flex cursor-pointer list-none items-center justify-between gap-4 px-5 py-4 text-left font-medium text-white transition-colors hover:bg-white/[0.03] [&::-webkit-details-marker]:hidden">
                                <?= e($q) ?>
                                <?= icon('chevron-down', 'w-5 h-5 shrink-0 text-ink-faint transition-transform group-open:rotate-180') ?>
                            </summary>
                            <p class="px-5 pb-5 text-sm leading-relaxed text-ink-dim"><?= e($a) ?></p>
                        </details>
                    <?php endforeach; ?>
                </div>
            </section>
        <?php endforeach; ?>

        <div class="panel panel-pad mt-12 flex flex-wrap items-center justify-between gap-4">
            <div>
                <h2 class="font-semibold text-white">Still stuck?</h2>
                <p class="mt-1 text-sm text-ink-dim">Send us a message. Include your order number if it's about a purchase.</p>
            </div>
            <a href="<?= e(url('contact.php')) ?>" class="btn btn-primary">Contact support</a>
        </div>
    </div>
</main>
<?php require __DIR__ . '/includes/footer.php'; ?>
