<?php
/**
 * Custom "page not found" page. .htaccess sends every unknown URL here.
 */
require_once __DIR__ . '/includes/bootstrap.php'; // require_once: other pages include this file for their own 404s
http_response_code(404);

$pageTitle = 'Page not found';
$noIndex = true;
require __DIR__ . '/includes/head.php';
require __DIR__ . '/includes/header.php';
?>
<main id="main" class="container-site flex flex-1 flex-col items-center justify-center py-40 text-center">
    <p class="font-tech text-sm tracking-[0.3em] text-y2k-light">Error 404</p>
    <h1 class="display mt-4 text-5xl text-white sm:text-7xl">Lost signal.</h1>
    <p class="mt-5 max-w-md text-ink-dim">The page you're looking for doesn't exist or was moved. Check the address, or jump back to the store.</p>
    <form action="<?= e(url('products.php')) ?>" method="get" role="search" class="mt-8 flex w-full max-w-md gap-2">
        <label for="nf-search" class="sr-only">Search products</label>
        <input id="nf-search" type="search" name="q" maxlength="80" class="input" placeholder="Search the catalogue">
        <button type="submit" class="btn btn-primary">Search</button>
    </form>
    <div class="mt-6 flex flex-wrap justify-center gap-3">
        <a href="<?= e(url('index.php')) ?>" class="btn btn-secondary"><?= icon('home', 'w-4 h-4') ?> Homepage</a>
        <a href="<?= e(url('contact.php')) ?>" class="btn btn-ghost">Report a broken link</a>
    </div>
</main>
<?php require __DIR__ . '/includes/footer.php'; ?>
