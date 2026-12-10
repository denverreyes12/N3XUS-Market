<?php
/**
 * Old admin login address. Admins now sign in on the shared login page (login.php),
 * so this file only forwards there (bookmarks and old links keep working).
 */
require dirname(__DIR__) . '/includes/bootstrap.php';

redirect(is_admin() ? 'admin/index.php' : 'login.php?redirect=' . urlencode('admin/index.php'));
