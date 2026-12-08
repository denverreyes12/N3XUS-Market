<?php
/**
 * Application settings that are SAFE to commit (no passwords here).
 *
 * To rename the store everywhere, change APP_NAME / APP_SHORT_NAME below.
 * Secrets (database login) live in config/config.php, which is NOT committed.
 */


define('APP_NAME', 'N3XUS Market');      // full brand name, used in titles, footer, emails
define('APP_SHORT_NAME', 'N3XUS');       // short logo text in the navbar
define('APP_TAGLINE', 'Creative assets for designers, editors and creators.');
define('APP_TEAM', 'Group 1');            // our group name (shown in the footer)
define('APP_COURSE', 'BSIT 3-2, Web Development');

define('STORE_CURRENCY_SYMBOL', '₱');
define('ORDER_PREFIX', 'N3');             // order numbers look like N3-2026-000123

// Security settings
define('SESSION_NAME', 'n3xus_session');
define('SESSION_IDLE_TIMEOUT', 30 * 60);  // log out after 30 minutes without activity
define('LOGIN_MAX_ATTEMPTS', 5);          // failed logins allowed...
define('LOGIN_LOCK_MINUTES', 15);         // ...per email + IP inside this window
define('RESET_TOKEN_MINUTES', 30);        // self-service reset link lifetime
define('ADMIN_RESET_TOKEN_HOURS', 24);    // admin-generated reset code lifetime

// Upload limits (InfinityFree caps single files at 10 MB)
define('MAX_IMAGE_BYTES', 2 * 1024 * 1024);      // 2 MB product/team images
define('MAX_PRODUCT_FILE_BYTES', 8 * 1024 * 1024); // 8 MB downloadable ZIP

// Pagination
define('PRODUCTS_PER_PAGE', 12);
define('ADMIN_PER_PAGE', 15);
