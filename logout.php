<?php
/**
 * Logout. Only accepts POST with a valid CSRF token, so another site can't log
 * people out with a hidden image or link. A plain GET just goes home.
 */
require __DIR__ . '/includes/bootstrap.php';

if (!is_post()) {
    redirect('index.php');
}
csrf_verify('index.php');

$wasAdmin = is_admin();
logout_user();
flash('success', 'You have been logged out.');
redirect($wasAdmin ? 'admin/login.php' : 'index.php');
