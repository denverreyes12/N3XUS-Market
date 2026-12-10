<?php
/**
 * auth.php — login state, page guards and login rate limiting.
 *
 * Session keys we use:
 *   $_SESSION['user_id']        id of the logged-in user (the ONLY thing we trust about who you are)
 *   $_SESSION['last_activity']  timestamp, for the 30-minute idle timeout
 *
 * The user's role/status is re-read from the database on every request, so if an admin
 * suspends someone or removes their admin role it takes effect immediately.
 */

/** The logged-in user as an array, or null for guests. */
function current_user(bool $refresh = false): ?array
{
    static $user = false;
    if ($user !== false && !$refresh) {
        return $user;
    }
    $user = null;
    if (!empty($_SESSION['user_id'])) {
        $row = q('SELECT id, first_name, last_name, email, role, status, security_question, created_at, last_login_at
                  FROM users WHERE id = ?', [(int)$_SESSION['user_id']])->fetch();
        if ($row && $row['status'] === 'active') {
            $user = $row;
        } else {
            // Account deleted or suspended while logged in → end the session.
            logout_user();
            if ($row) {
                flash('error', 'Your account has been suspended. Please contact support.');
            }
        }
    }
    return $user;
}

function is_logged_in(): bool
{
    return current_user() !== null;
}

function is_admin(): bool
{
    $u = current_user();
    return $u !== null && $u['role'] === 'admin';
}

/** Logs out users who were idle for longer than SESSION_IDLE_TIMEOUT. */
function enforce_session_timeout(): void
{
    if (!empty($_SESSION['user_id'])) {
        $last = (int)($_SESSION['last_activity'] ?? 0);
        if ($last && time() - $last > SESSION_IDLE_TIMEOUT) {
            logout_user();
            flash('info', 'You were logged out after 30 minutes of inactivity. Please log in again.');
            return;
        }
    }
    $_SESSION['last_activity'] = time();
}

/** Call right after the password was verified. */
function login_user(array $user): void
{
    // New session ID on login = protection against session fixation attacks.
    session_regenerate_id(true);
    $_SESSION['user_id'] = (int)$user['id'];
    $_SESSION['last_activity'] = time();
    unset($_SESSION['csrf_token']); // fresh CSRF token for the new session

    q('UPDATE users SET last_login_at = NOW() WHERE id = ?', [$user['id']]);
    current_user(true);
    cart_merge_session_into_db((int)$user['id']); // keep what the guest put in the cart
}

/** Completely ends the session: data, cookie and server file. */
function logout_user(): void
{
    $_SESSION = [];
    if (ini_get('session.use_cookies')) {
        $p = session_get_cookie_params();
        setcookie(session_name(), '', [
            'expires' => time() - 42000, 'path' => $p['path'], 'domain' => $p['domain'],
            'secure' => $p['secure'], 'httponly' => $p['httponly'], 'samesite' => $p['samesite'] ?? 'Lax',
        ]);
    }
    session_destroy();
    // Start a clean, empty session so we can still show a flash message.
    session_start();
    session_regenerate_id(true);
}

/** Guard for customer pages: guests are sent to the login page and brought back afterwards. */
function require_login(): array
{
    $user = current_user();
    if ($user === null) {
        if (is_api_request() || is_ajax()) {
            json_response(false, 'Please log in first.', ['login_url' => url('login.php')], 401);
        }
        flash('info', 'Please log in to continue.');
        $back = safe_internal_path(substr($_SERVER['REQUEST_URI'] ?? '', strlen(BASE_URL)), 'account.php');
        redirect('login.php?redirect=' . urlencode($back));
    }
    return $user;
}

/**
 * Guard for EVERY admin page and admin API. Must be the first thing those files call.
 *   guest    → admin login page (or JSON 401)
 *   customer → 403 Forbidden page (or JSON 403)
 */
function require_admin(): array
{
    $user = current_user();
    if ($user === null) {
        if (is_api_request() || is_ajax()) {
            json_response(false, 'Admin login required.', null, 401);
        }
        flash('info', 'Please log in with an administrator account.');
        // Come back to the admin page that was asked for (only GET pages; a POST can't be replayed).
        $here = ltrim(substr($_SERVER['REQUEST_URI'] ?? '', strlen(BASE_URL)), '/');
        $back = is_post() || !str_starts_with($here, 'admin/') ? 'admin/index.php' : $here;
        redirect('login.php?redirect=' . urlencode($back));
    }
    if ($user['role'] !== 'admin') {
        if (is_api_request() || is_ajax()) {
            json_response(false, 'You do not have permission to do that.', null, 403);
        }
        http_response_code(403);
        $errorTitle = 'Access denied';
        $errorMessage = 'This area is for administrators only.';
        require APP_ROOT . '/includes/error-page.php';
        exit;
    }
    return $user;
}

// ---------------------------------------------------------------------------
// Login rate limiting: max LOGIN_MAX_ATTEMPTS failures per (email + IP) in
// LOGIN_LOCK_MINUTES, plus a looser per-IP cap against password spraying.
// ---------------------------------------------------------------------------

function login_is_locked(string $email): bool
{
    $window = LOGIN_LOCK_MINUTES;
    $byPair = (int)q("SELECT COUNT(*) FROM login_attempts
                      WHERE email = ? AND ip = ? AND attempted_at > (NOW() - INTERVAL $window MINUTE)",
                     [mb_strtolower($email), client_ip()])->fetchColumn();
    $byIp = (int)q("SELECT COUNT(*) FROM login_attempts
                    WHERE ip = ? AND attempted_at > (NOW() - INTERVAL $window MINUTE)", [client_ip()])->fetchColumn();
    return $byPair >= LOGIN_MAX_ATTEMPTS || $byIp >= LOGIN_MAX_ATTEMPTS * 6;
}

function record_failed_login(string $email): void
{
    q('INSERT INTO login_attempts (email, ip) VALUES (?, ?)', [mb_strtolower(mb_substr($email, 0, 150)), client_ip()]);
}

function clear_failed_logins(string $email): void
{
    q('DELETE FROM login_attempts WHERE email = ? AND ip = ?', [mb_strtolower($email), client_ip()]);
}

/**
 * Checks email + password. Returns ['user' => array|null, 'error' => string|null].
 * Used by both the customer login and the admin login.
 */
function attempt_login(string $email, string $password): array
{
    $email = mb_strtolower(trim($email));

    if (login_is_locked($email)) {
        return ['user' => null, 'error' => 'Too many failed attempts. Please wait ' . LOGIN_LOCK_MINUTES . ' minutes and try again.'];
    }

    $user = q('SELECT id, first_name, email, password_hash, role, status FROM users WHERE email = ?', [$email])->fetch();

    // Always run password_verify (even for unknown emails) so response time doesn't reveal which emails exist.
    $hash = $user['password_hash'] ?? '$2y$10$usesomesillystringfore7hnbRJHxXVLeakoG8K30oukPsA.ztMG';
    $ok = password_verify($password, $hash) && $user;

    if (!$ok) {
        record_failed_login($email);
        return ['user' => null, 'error' => 'Incorrect email or password.'];
    }
    if ($user['status'] !== 'active') {
        return ['user' => null, 'error' => 'This account is suspended. Please contact support.'];
    }

    clear_failed_logins($email);

    // Upgrade old hashes automatically if PHP's default algorithm gets stronger.
    if (password_needs_rehash($user['password_hash'], PASSWORD_DEFAULT)) {
        q('UPDATE users SET password_hash = ? WHERE id = ?', [password_hash($password, PASSWORD_DEFAULT), $user['id']]);
    }
    return ['user' => $user, 'error' => null];
}

// ---------------------------------------------------------------------------
// Password reset tokens (no email needed — see forgot-password.php)
// ---------------------------------------------------------------------------

/** Creates a one-time token, stores only its SHA-256 hash, returns the plain token. */
function create_reset_token(int $userId, int $minutesValid, string $createdBy = 'self'): string
{
    $token = bin2hex(random_bytes(24));
    // Old unused tokens for this user stop working.
    q('UPDATE password_resets SET used_at = NOW() WHERE user_id = ? AND used_at IS NULL', [$userId]);
    q('INSERT INTO password_resets (user_id, token_hash, created_by, expires_at) VALUES (?, ?, ?, NOW() + INTERVAL ' . (int)$minutesValid . ' MINUTE)',
        [$userId, hash('sha256', $token), $createdBy === 'admin' ? 'admin' : 'self']);
    return $token;
}

/** Returns the password_resets row for a valid (unused, unexpired) token, or null. */
function find_valid_reset(string $token): ?array
{
    if (!preg_match('/^[a-f0-9]{48}$/', $token)) {
        return null;
    }
    $row = q('SELECT pr.*, u.email, u.status FROM password_resets pr JOIN users u ON u.id = pr.user_id
              WHERE pr.token_hash = ? AND pr.used_at IS NULL AND pr.expires_at > NOW()', [hash('sha256', $token)])->fetch();
    return ($row && $row['status'] === 'active') ? $row : null;
}

/** Questions offered at registration for the email-free password reset. */
function security_questions(): array
{
    return [
        'What was the name of your first pet?',
        'What city were you born in?',
        'What was the name of your elementary school?',
        'What is your favourite movie?',
        'What was your childhood nickname?',
    ];
}

/** Answers are compared case-insensitively with extra spaces removed. */
function normalize_answer(string $answer): string
{
    return mb_strtolower(preg_replace('/\s+/', ' ', trim($answer)));
}

/** Where to send someone after logging in: a safe internal ?redirect= value, or their account. */
function after_login_path(string $requested, array $user): string
{
    $fallback = $user['role'] === 'admin' ? 'admin/index.php' : 'account.php';
    $path = safe_internal_path($requested, $fallback);
    // Never bounce back to auth pages.
    if (preg_match('~^(login|register|logout|forgot-password|reset-password)\.php~', $path)) {
        return $fallback;
    }
    // Only admins are sent into the admin panel.
    if (str_starts_with($path, 'admin/') && $user['role'] !== 'admin') {
        return $fallback;
    }
    return $path;
}
