<?php
/**
 * csrf.php — protection against Cross-Site Request Forgery.
 *
 * Every form includes a secret token (csrf_field()). When the form is submitted we
 * compare it with the copy stored in the session. A malicious site can't read the
 * token, so it can't forge a valid request on behalf of a logged-in user.
 *
 * JavaScript sends the same token in the "X-CSRF-Token" header (read from <meta name="csrf-token">).
 */

function csrf_token(): string
{
    if (empty($_SESSION['csrf_token'])) {
        $_SESSION['csrf_token'] = bin2hex(random_bytes(32));
    }
    return $_SESSION['csrf_token'];
}

/** Hidden input to paste inside every <form method="post">. */
function csrf_field(): string
{
    return '<input type="hidden" name="csrf_token" value="' . e(csrf_token()) . '">';
}

/** True when the request carries the correct token (form field or header). */
function csrf_valid(): bool
{
    $sent = $_POST['csrf_token'] ?? ($_SERVER['HTTP_X_CSRF_TOKEN'] ?? '');
    return is_string($sent) && $sent !== '' && hash_equals(csrf_token(), $sent);
}

/**
 * Stop the request if the token is missing/wrong.
 * Pages get a flash message + redirect back; APIs get a JSON 419 error.
 */
function csrf_verify(string $backTo = 'index.php'): void
{
    if (csrf_valid()) {
        return;
    }
    if (is_api_request() || is_ajax()) {
        json_response(false, 'Your session expired. Refresh the page and try again.', null, 419);
    }
    flash('error', 'Your session expired. Please try again.');
    redirect($backTo);
}
