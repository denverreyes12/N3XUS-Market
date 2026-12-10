<?php
/**
 * Frequently asked questions. Native <details> accordions: keyboard and screen-reader
 * friendly, no JavaScript needed.
 *
 * To add a question, add a ['Question', 'Answer'] pair to a group below. Answers are
 * plain text and are escaped by e() when printed, so don't put HTML in them.
 */
require __DIR__ . '/includes/bootstrap.php';

$faq = [
    'Ordering & payment' => [
        ['How do I order a pack?', 'Put the packs you want in your cart, then log in (or sign up, it\'s free). At checkout, send the total to our GCash, Maya or bank account shown on the page, then type in the reference number and upload a screenshot of your receipt.'],
        ['How do I pay?', 'Choose GCash, Maya or bank transfer at checkout. The page shows our account name and number and the exact amount to send. After paying, upload the screenshot so our team can match it to your order.'],
        ['Why do you need a screenshot?', 'The screenshot shows the reference number, amount and time of your payment, so we can confirm it quickly. It\'s stored privately and only our payment team can open it.'],
        ['My order says "pending". Is something wrong?', 'Nothing is wrong. Our team checks every payment by hand, usually within a few hours (always within 24). Open your order under My orders and click "Check status" to see if it has changed.'],
        ['Can I order a pack I already own?', 'You don\'t have to. Packs you\'ve bought are marked "Owned" across the store, and you can re-download them whenever you like from My orders.'],
    ],
    'Downloading your files' => [
        ['Where do I find my files?', 'Open Account → Orders & downloads, choose an order that is paid or completed, and click Download beside the pack. Each pack comes as a .zip file.'],
        ['Can I download a pack again?', 'Yes, as often as you need. Everything you bought stays in your account, so log in on any device and download it again.'],
        ['It says the download is "unavailable".', 'Either the order hasn\'t been verified yet, or we\'re swapping out the file. Send us a message through support with your order number and we\'ll look into it.'],
        ['Why doesn\'t a direct link to a file work?', 'We keep the packs in a private folder, and the site only hands a file to the account that paid for it. This stops a purchased pack from being passed around through a link.'],
    ],
    'License & refunds' => [
        ['Can I use these in paid or client projects?', 'Yes. The standard license covers personal and commercial work, client jobs and monetised videos included. The one rule: you can\'t resell or hand out the original files. Read the full license for details.'],
        ['Can I get a refund?', 'A download can\'t be sent back, so we only refund packs that are corrupted or different from their description. Message support within 7 days and include your order number.'],
        ['Can my friends and I split one pack?', 'Not really. A purchase covers one person, so each of you would need your own copy. The prices are kept low so that students can afford that.'],
    ],
    'Your account' => [
        ['I forgot my password. What now?', 'Click "Forgot password" on the login page and answer the security question you chose when you signed up. Can\'t remember it? Contact support and an admin can give you a one-time reset code.'],
        ['Why did the site log me out?', 'After 30 minutes of doing nothing, we log you out to keep your account safe. Your cart is saved to your account, so you won\'t lose it.'],
        ['How can I change my email or password?', 'Your email is under Account → Profile, and your password is under Account → Password & security. In both places you\'ll be asked for your current password first.'],
    ],
];

$pageTitle = 'FAQ';
$pageDescription = 'Answers about ordering, downloads, payments, licenses and accounts on ' . APP_NAME . '.';
require __DIR__ . '/includes/head.php';
require __DIR__ . '/includes/header.php';
?>
<main id="main" class="container-site flex-1 pb-20 pt-28 lg:pt-32">
    <div class="mx-auto max-w-3xl">
        <h1 class="display text-4xl text-white sm:text-5xl">FAQ</h1>
        <p class="mt-3 text-ink-dim">The things people ask us most about ordering, downloads and licenses. Don't see your question? <a class="link" href="<?= e(url('contact.php')) ?>">Send it to support</a>.</p>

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
                <h2 class="font-semibold text-white">Need a hand?</h2>
                <p class="mt-1 text-sm text-ink-dim">Write to us and mention your order number if your question is about a purchase.</p>
            </div>
            <a href="<?= e(url('contact.php')) ?>" class="btn btn-primary">Contact support</a>
        </div>
    </div>
</main>
<?php require __DIR__ . '/includes/footer.php'; ?>
