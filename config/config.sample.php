<?php
/**
 * SAMPLE configuration — copy this file to config/config.php and fill in real values.
 *
 *   Local (XAMPP):  host "localhost", user "root", empty password.
 *   InfinityFree:   copy the values shown in Control Panel → MySQL Databases
 *                   (host looks like sqlXXX.infinityfree.com, DB name like if0_12345678_n3xus).
 *
 * config/config.php is listed in .gitignore so real passwords never reach GitHub.
 */

return [
    // 'development' shows PHP errors on screen; 'production' hides them and logs them instead.
    'app_env' => 'development',

    // Leave empty to auto-detect (works in a subfolder like /Final-Project/ and at a domain root).
    // If auto-detect ever fails on your host, set it explicitly, e.g. '/' or '/Final-Project/'.
    'base_url' => '',

    'db' => [
        'host'    => 'localhost',
        'port'    => 3306,
        'name'    => 'n3xus_db',
        'user'    => 'root',
        'pass'    => '',
        'charset' => 'utf8mb4',
    ],
];
