<?php
/**
 * db.php — one shared PDO connection.
 *
 * Call db() anywhere to get the connection. It is created the first time it's needed.
 * Credentials come from config/config.php (never hardcoded here).
 *
 * Settings explained:
 *  - ERRMODE_EXCEPTION      : SQL errors throw exceptions (caught by our error page, then logged)
 *  - FETCH_ASSOC            : rows come back as ['column' => value] arrays
 *  - EMULATE_PREPARES=false : MySQL itself handles the placeholders = real prepared statements
 *  - charset utf8mb4        : full Unicode (₱, emoji, accented names)
 */

function db(): PDO
{
    static $pdo = null;
    if ($pdo instanceof PDO) {
        return $pdo;
    }

    global $CONFIG;
    $c = $CONFIG['db'];
    $dsn = sprintf(
        'mysql:host=%s;port=%d;dbname=%s;charset=%s',
        $c['host'],
        (int)($c['port'] ?? 3306),
        $c['name'],
        $c['charset'] ?? 'utf8mb4'
    );

    try {
        $pdo = new PDO($dsn, $c['user'], $c['pass'], [
            PDO::ATTR_ERRMODE            => PDO::ERRMODE_EXCEPTION,
            PDO::ATTR_DEFAULT_FETCH_MODE => PDO::FETCH_ASSOC,
            PDO::ATTR_EMULATE_PREPARES   => false,
        ]);
        // Use Manila time inside MySQL too, so NOW() matches PHP's date().
        $pdo->exec("SET time_zone = '+08:00'");
    } catch (PDOException $e) {
        // Log the real reason privately; show visitors a calm message.
        error_log('[' . date('c') . '] DB connection failed: ' . $e->getMessage());
        http_response_code(503);
        $errorTitle = 'Database unavailable';
        $errorMessage = 'We can\'t reach the database right now. Please try again in a minute.';
        $errorDetail = IS_DEV ? $e->getMessage() : null;
        require APP_ROOT . '/includes/error-page.php';
        exit;
    }
    return $pdo;
}

/** Small shortcut: run a prepared query and return the statement. */
function q(string $sql, array $params = []): PDOStatement
{
    $stmt = db()->prepare($sql);
    $stmt->execute($params);
    return $stmt;
}
