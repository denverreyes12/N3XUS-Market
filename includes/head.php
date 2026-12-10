<?php
/**
 * head.php — the ONE place that prints <!DOCTYPE html>, <head> and opens <body>.
 *
 * Set these before including (all optional):
 *   $pageTitle        "Products"            → "Products · N3XUS Market"
 *   $pageDescription  meta description for search engines / link previews
 *   $bodyClass        extra classes for <body>
 *   $noIndex          true for private pages (account, admin, checkout)
 */
$pageTitle = $pageTitle ?? APP_NAME;
$fullTitle = $pageTitle === APP_NAME ? APP_NAME . ' — Creative assets marketplace' : $pageTitle . ' · ' . APP_NAME;
$pageDescription = $pageDescription ?? 'Presets, templates, overlays, sound effects, mockups and graphics for designers, video editors and content creators.';
?><!DOCTYPE html>
<html lang="en" class="no-js" data-theme="light">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1, viewport-fit=cover">
    <title><?= e($fullTitle) ?></title>
    <meta name="description" content="<?= e($pageDescription) ?>">
    <meta name="csrf-token" content="<?= e(csrf_token()) ?>">
    <meta name="theme-color" content="#cfeeff">
    <meta name="color-scheme" content="dark light">
    <script>
        /* Apply the saved theme before the page paints (no flash). Light is the default look. */
        (function () {
            var t = null;
            try { t = localStorage.getItem('n3-theme'); } catch (e) {}
            if (t !== 'light' && t !== 'dark') t = 'light';
            document.documentElement.setAttribute('data-theme', t);
            if (t === 'dark') document.querySelector('meta[name="theme-color"]').setAttribute('content', '#030e22');
        })();
    </script>
    <?php if (!empty($noIndex)): ?><meta name="robots" content="noindex, nofollow"><?php endif; ?>
    <meta property="og:title" content="<?= e($fullTitle) ?>">
    <meta property="og:description" content="<?= e($pageDescription) ?>">
    <meta property="og:type" content="website">
<?php if (!empty($pageImage)): ?>    <meta property="og:image" content="<?= e($pageImage) ?>">
<?php endif; ?>
    <link rel="icon" href="<?= e(asset('assets/img/favicon.svg')) ?>" type="image/svg+xml">
    <link rel="preload" href="<?= e(url('assets/fonts/planet-kosmos.woff')) ?>" as="font" type="font/woff" crossorigin>
    <link rel="stylesheet" href="<?= e(asset('assets/css/app.css')) ?>">
    <script>document.documentElement.classList.replace('no-js', 'js');</script>
</head>
<body class="<?= e($bodyClass ?? '') ?>" data-base-url="<?= e(BASE_URL) ?>" data-logged-in="<?= is_logged_in() ? '1' : '0' ?>">
<a class="skip-link" href="#main">Skip to main content</a>
