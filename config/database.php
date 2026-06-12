<?php
// ── Database Configuration ───────────────────────────────
// MySQL settings (used when XAMPP / MySQL is running)
define('DB_HOST',    'localhost');
define('DB_PORT',    '3307');
define('DB_NAME',    'giftshop');
define('DB_USER',    'root');
define('DB_PASS',    '');
define('DB_CHARSET', 'utf8mb4');

// SQLite fallback path (used when MySQL is not available)
define('DB_SQLITE_FILE', dirname(__DIR__) . '/database.sqlite');

// PDO singleton — tries MySQL first, falls back to SQLite
function db(): PDO {
    static $pdo = null;
    if ($pdo === null) {
        // 1. Try MySQL
        try {
            $dsn = 'mysql:host=' . DB_HOST . ';port=' . DB_PORT
                 . ';dbname=' . DB_NAME . ';charset=' . DB_CHARSET;
            $pdo = new PDO($dsn, DB_USER, DB_PASS, [
                PDO::ATTR_ERRMODE            => PDO::ERRMODE_EXCEPTION,
                PDO::ATTR_DEFAULT_FETCH_MODE => PDO::FETCH_ASSOC,
                PDO::ATTR_EMULATE_PREPARES   => false,
                PDO::ATTR_PERSISTENT         => false,
            ]);
            return $pdo;
        } catch (PDOException $e) {
            // MySQL unavailable — fall through to SQLite
        }

        // 2. Fall back to SQLite
        try {
            $pdo = new PDO('sqlite:' . DB_SQLITE_FILE, null, null, [
                PDO::ATTR_ERRMODE            => PDO::ERRMODE_EXCEPTION,
                PDO::ATTR_DEFAULT_FETCH_MODE => PDO::FETCH_ASSOC,
            ]);
            // Enable WAL mode and foreign keys for SQLite
            $pdo->exec('PRAGMA journal_mode=WAL');
            $pdo->exec('PRAGMA foreign_keys=ON');
        } catch (PDOException $e2) {
            http_response_code(500);
            die('<div style="font-family:sans-serif;padding:2rem;background:#fee2e2;border:1px solid #ef4444;margin:2rem;border-radius:8px">
                <h2 style="color:#dc2626">Database Error</h2>
                <p>Could not connect to MySQL <em>or</em> open the SQLite database.</p>
                <p><strong>SQLite error:</strong> ' . htmlspecialchars($e2->getMessage()) . '</p>
                <p>Make sure <code>database.sqlite</code> exists in the project root and is readable.</p>
            </div>');
        }
    }
    return $pdo;
}

// ── Detect active driver (useful for driver-specific SQL) ──
function dbDriver(): string {
    return db()->getAttribute(PDO::ATTR_DRIVER_NAME); // 'mysql' or 'sqlite'
}


// Helper: fetch single row
function dbRow(string $sql, array $params = []): ?array {
    $stmt = db()->prepare($sql);
    $stmt->execute($params);
    $row = $stmt->fetch();
    return $row ?: null;
}

// Helper: fetch all rows
function dbRows(string $sql, array $params = []): array {
    $stmt = db()->prepare($sql);
    $stmt->execute($params);
    return $stmt->fetchAll();
}

// Helper: execute and return affected rows
function dbExec(string $sql, array $params = []): int {
    $stmt = db()->prepare($sql);
    $stmt->execute($params);
    return $stmt->rowCount();
}

// Helper: insert and return last insert id
function dbInsert(string $sql, array $params = []): int {
    $stmt = db()->prepare($sql);
    $stmt->execute($params);
    return (int) db()->lastInsertId();
}

// Helper: get setting value
function getSetting(string $key, string $default = ''): string {
    static $cache = [];
    if (!isset($cache[$key])) {
        $row = dbRow('SELECT setting_val FROM settings WHERE setting_key = ?', [$key]);
        $cache[$key] = $row ? (string) $row['setting_val'] : $default;
    }
    return $cache[$key];
}
