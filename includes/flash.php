<?php
/**
 * flash.php — one-time messages shown after a redirect ("Saved!", "Wrong password", …).
 *
 * flash('success', 'Profile updated.');   // before redirect()
 * Messages are printed (escaped) by includes/header.php on the next page, then deleted.
 */

function flash(string $type, string $message): void
{
    $allowed = ['success', 'error', 'info', 'warning'];
    $_SESSION['flash'][] = [
        'type'    => in_array($type, $allowed, true) ? $type : 'info',
        'message' => $message,
    ];
}

/** Returns and clears all pending flash messages. */
function take_flashes(): array
{
    $messages = $_SESSION['flash'] ?? [];
    unset($_SESSION['flash']);
    return $messages;
}
