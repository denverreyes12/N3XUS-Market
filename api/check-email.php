<?php
/**
 * GET api/check-email.php?email=…  →  {"success":true,"data":{"available":bool}}
 * Used by the live check on the registration form. The register page checks again
 * on submit, so this is only a convenience. Throttled per session (30 checks / 10 min)
 * to make scraping the user list impractical.
 */
require dirname(__DIR__) . '/includes/bootstrap.php';

if ($_SERVER['REQUEST_METHOD'] !== 'GET') {
    json_response(false, 'Method not allowed.', null, 405);
}

$now = time();
$log = array_filter($_SESSION['email_checks'] ?? [], fn($t) => $t > $now - 600);
if (count($log) >= 30) {
    json_response(false, 'Too many checks. Please wait a few minutes.', null, 429);
}
$log[] = $now;
$_SESSION['email_checks'] = array_values($log);

$email = mb_strtolower(trim((string)($_GET['email'] ?? '')));
if ($email === '' || mb_strlen($email) > 150 || !filter_var($email, FILTER_VALIDATE_EMAIL)) {
    json_response(false, 'Enter a valid email address.', null, 422);
}

$taken = (bool)q('SELECT 1 FROM users WHERE email = ?', [$email])->fetchColumn();
json_response(true, $taken ? 'Email already registered.' : 'Email is available.', ['available' => !$taken]);
