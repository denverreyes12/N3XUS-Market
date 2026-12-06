<?php
/**
 * Minimal, self-contained error page (500 / 503 / 403).
 * It must work even when the database is down, so it doesn't use the normal layout.
 * Variables it can receive: $errorTitle, $errorMessage, $errorDetail (dev only).
 */
$errorTitle = $errorTitle ?? 'Something went wrong';
$errorMessage = $errorMessage ?? 'An unexpected error happened. Please go back and try again.';
$home = defined('BASE_URL') ? BASE_URL : '/';
$css = defined('BASE_URL') ? BASE_URL . 'assets/css/app.css' : '';
?><!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title><?= htmlspecialchars($errorTitle, ENT_QUOTES, 'UTF-8') ?> · <?= defined('APP_NAME') ? APP_NAME : 'Store' ?></title>
    <meta name="robots" content="noindex">
    <?php if ($css): ?><link rel="stylesheet" href="<?= htmlspecialchars($css, ENT_QUOTES, 'UTF-8') ?>"><?php endif; ?>
    <style>body{background:#05070c;color:#f2f4f9;font-family:system-ui,sans-serif;min-height:100vh;display:grid;place-items:center;margin:0;padding:24px}</style>
</head>
<body>
<main class="max-w-lg text-center" style="max-width:32rem;text-align:center">
    <p style="font-size:14px;letter-spacing:.2em;color:#8bb0ff;text-transform:uppercase"><?= (int)http_response_code() ?> error</p>
    <h1 style="font-size:32px;margin:12px 0"><?= htmlspecialchars($errorTitle, ENT_QUOTES, 'UTF-8') ?></h1>
    <p style="color:#aab2c5;line-height:1.6"><?= htmlspecialchars($errorMessage, ENT_QUOTES, 'UTF-8') ?></p>
    <?php if (!empty($errorDetail)): ?>
        <pre style="text-align:left;white-space:pre-wrap;background:#0d1220;border:1px solid #2a3350;border-radius:8px;padding:12px;margin-top:16px;font-size:13px;color:#ffb4b4">Developer detail (hidden in production): <?= htmlspecialchars($errorDetail, ENT_QUOTES, 'UTF-8') ?></pre>
    <?php endif; ?>
    <p style="margin-top:24px"><a href="<?= htmlspecialchars($home, ENT_QUOTES, 'UTF-8') ?>" style="color:#8bb0ff">Back to the homepage</a></p>
</main>
</body>
</html>
