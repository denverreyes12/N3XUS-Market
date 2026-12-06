<?php
/**
 * bootstrap.php — the FIRST file every page loads.
 *
 * It does five things, in this order:
 *   1. Loads settings (config/app.php + the secret config/config.php)
 *   2. Configures error handling (show errors locally, log them in production)
 *   3. Works out BASE_URL so links work in a subfolder AND at a domain root
 *   4. Starts a hardened session (httponly, SameSite, idle timeout)
 *   5. Loads the helper libraries (escaping, CSRF, validation, auth, cart…)
 *
 * Pages must do all redirects BEFORE printing any HTML, so no output buffering
 * tricks are needed ("headers already sent" can't happen).
 */

declare(strict_types=1);

define('APP_ROOT', dirname(__DIR__));

// ---------------------------------------------------------------------------
// 1. Settings
// ---------------------------------------------------------------------------
require APP_ROOT . '/config/app.php';

$configFile = APP_ROOT . '/config/config.php';
if (!is_file($configFile)) {
    http_response_code(500);
    exit('Setup needed: copy config/config.sample.php to config/config.php and fill in your database details.');
}
$CONFIG = require $configFile;

define('APP_ENV', $CONFIG['app_env'] ?? 'production');
define('IS_DEV', APP_ENV === 'development');

// ---------------------------------------------------------------------------
// 2. Errors: visible while developing, hidden + logged in production
// ---------------------------------------------------------------------------
error_reporting(E_ALL);
ini_set('display_errors', IS_DEV ? '1' : '0');
ini_set('log_errors', '1');
ini_set('error_log', APP_ROOT . '/storage/logs/php-error.log');

date_default_timezone_set('Asia/Manila');
mb_internal_encoding('UTF-8');

// ---------------------------------------------------------------------------
// 3. BASE_URL — the URL path of the project folder, always ending in "/".
//    Example: "/Final-Project/" on XAMPP, "/" on InfinityFree.
// ---------------------------------------------------------------------------
function detect_base_url(): string
{
    $script   = realpath($_SERVER['SCRIPT_FILENAME'] ?? '') ?: '';
    $root     = realpath(APP_ROOT) ?: APP_ROOT;
    $script   = str_replace('\\', '/', $script);
    $root     = str_replace('\\', '/', $root);
    $relative = ltrim(substr($script, strlen($root)), '/');          // e.g. "admin/orders.php"
    $name     = str_replace('\\', '/', $_SERVER['SCRIPT_NAME'] ?? '/'); // e.g. "/Final-Project/admin/orders.php"

    if ($relative !== '' && str_ends_with($name, $relative)) {
        $base = substr($name, 0, -strlen($relative));
    } else {
        $base = '/';
    }
    $trimmed = trim($base, '/');
    return $trimmed === '' ? '/' : '/' . $trimmed . '/';
}

$base = trim((string)($CONFIG['base_url'] ?? ''));
define('BASE_URL', $base !== '' ? rtrim($base, '/') . '/' : detect_base_url());
define('IS_HTTPS', (!empty($_SERVER['HTTPS']) && $_SERVER['HTTPS'] !== 'off')
    || (($_SERVER['HTTP_X_FORWARDED_PROTO'] ?? '') === 'https'));

// ---------------------------------------------------------------------------
// Basic security headers (cheap protection against clickjacking & MIME sniffing)
// ---------------------------------------------------------------------------
if (!headers_sent()) {
    header('X-Content-Type-Options: nosniff');
    header('X-Frame-Options: SAMEORIGIN');
    header('Referrer-Policy: strict-origin-when-cross-origin');
}

// ---------------------------------------------------------------------------
// 4. Session
// ---------------------------------------------------------------------------
if (session_status() === PHP_SESSION_NONE) {
    session_name(SESSION_NAME);
    session_set_cookie_params([
        'lifetime' => 0,          // cookie disappears when the browser closes
        'path'     => BASE_URL,
        'secure'   => IS_HTTPS,   // only sent over HTTPS when the site uses HTTPS
        'httponly' => true,       // JavaScript cannot read the session cookie
        'samesite' => 'Lax',      // blocks most cross-site request forgery
    ]);
    ini_set('session.use_strict_mode', '1');
    ini_set('session.use_only_cookies', '1');
    session_start();
}

// ---------------------------------------------------------------------------
// 5. Libraries
// ---------------------------------------------------------------------------
require APP_ROOT . '/includes/db.php';
require APP_ROOT . '/includes/helpers.php';
require APP_ROOT . '/includes/flash.php';
require APP_ROOT . '/includes/csrf.php';
require APP_ROOT . '/includes/validation.php';
require APP_ROOT . '/includes/auth.php';
require APP_ROOT . '/includes/catalog.php';
require APP_ROOT . '/includes/cart.php';

// Friendly error page for anything unexpected (details go to the log, not the visitor)
set_exception_handler(function (Throwable $e): void {
    error_log('[' . date('c') . '] ' . get_class($e) . ': ' . $e->getMessage() . ' in ' . $e->getFile() . ':' . $e->getLine());
    if (!headers_sent()) {
        http_response_code(500);
    }
    if (is_api_request()) {
        if (!headers_sent()) {
            header('Content-Type: application/json; charset=utf-8');
        }
        echo json_encode(['success' => false, 'message' => 'Something went wrong on our side. Please try again.', 'data' => null]);
        exit;
    }
    $errorDetail = IS_DEV ? $e->getMessage() . ' (' . basename($e->getFile()) . ':' . $e->getLine() . ')' : null;
    require APP_ROOT . '/includes/error-page.php';
    exit;
});

// Idle timeout + keep the logged-in user fresh (role/status changes apply immediately)
enforce_session_timeout();
