<?php
/**
 * One-time setup script. Imports database.sql into MySQL.
 * Visit http://localhost:8000/setup.php once, then delete this file.
 */
define('SETUP_MODE', true);

$host    = 'localhost';
$port    = '3307';
$dbname  = 'giftshop';
$user    = 'root';
$pass    = '';
$sqlFile = __DIR__ . '/database.sql';

header('Content-Type: text/html; charset=utf-8');
?><!DOCTYPE html>
<html lang="en">
<head>
<meta charset="UTF-8">
<title>Ratna Graphix — Setup</title>
<link rel="stylesheet" href="/assets/vendor/bootstrap/css/bootstrap.min.css?v=2">
<style>
body{background:#F3F4F6;display:flex;align-items:center;justify-content:center;min-height:100vh}
.card{border-radius:16px;box-shadow:0 4px 32px rgba(0,0,0,.08);max-width:600px;width:100%}
.log{background:#1E293B;color:#94A3B8;font-family:monospace;font-size:.82rem;border-radius:8px;padding:1rem;max-height:320px;overflow-y:auto}
.log .ok{color:#34D399}.log .err{color:#F87171}.log .info{color:#60A5FA}
</style>
</head>
<body>
<div class="card p-4">
  <h4 class="mb-1" style="font-weight:700">Ratna Graphix Setup</h4>
  <p class="text-muted mb-3" style="font-size:.88rem">This will create the <strong><?= htmlspecialchars($dbname) ?></strong> database and import all tables and demo data.</p>

<?php
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $log = [];
    try {
        // Connect without database selected first
        $pdo = new PDO("mysql:host=$host;port=$port;charset=utf8mb4", $user, $pass, [
            PDO::ATTR_ERRMODE => PDO::ERRMODE_EXCEPTION,
        ]);
        $log[] = '<span class="ok">✓ Connected to MySQL</span>';

        // Create DB if not exists
        $pdo->exec("CREATE DATABASE IF NOT EXISTS `$dbname` CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci");
        $log[] = '<span class="ok">✓ Database "' . htmlspecialchars($dbname) . '" ready</span>';
        $pdo->exec("USE `$dbname`");

        // Read and split SQL
        if (!file_exists($sqlFile)) throw new RuntimeException('database.sql not found at ' . $sqlFile);
        $sql = file_get_contents($sqlFile);
        // Split on semicolons not inside strings (simple split — works for generated SQL)
        $statements = array_filter(array_map('trim', explode(";\n", $sql)));
        $count = 0;
        foreach ($statements as $stmt) {
            if (empty($stmt)) continue;
            // Strip leading/inline comment lines; skip chunk if nothing remains
            $lines = explode("\n", $stmt);
            $sqlLines = array_filter($lines, fn($l) => !preg_match('/^\s*--/', $l));
            $cleanStmt = trim(implode("\n", $sqlLines));
            if (empty($cleanStmt)) continue;
            $pdo->exec($cleanStmt);
            $count++;
        }
        $log[] = '<span class="ok">✓ Executed ' . $count . ' SQL statements</span>';
        $log[] = '<span class="ok">✓ Setup complete!</span>';
        $log[] = '<span class="info">→ Admin login: admin@ratnagraphix.com / Ratna@2026</span>';
        $log[] = '<span class="info">→ Delete this file (setup.php) after setup.</span>';
    } catch (Throwable $e) {
        $log[] = '<span class="err">✗ Error: ' . htmlspecialchars($e->getMessage()) . '</span>';
    }
    echo '<div class="log mb-3">' . implode('<br>', $log) . '</div>';
    echo '<a href="index.php" class="btn btn-sm rounded-pill" style="background:linear-gradient(135deg,#FF4DA6,#7C3AED);color:#fff">Visit Site →</a>';
    echo '<a href="admin/" class="btn btn-sm rounded-pill ms-2" style="background:linear-gradient(135deg,#7C3AED,#2563EB);color:#fff">Admin Panel →</a>';
} else {
    // Check prerequisites
    $checks = [];
    $checks[] = ['PHP ' . PHP_VERSION, version_compare(PHP_VERSION,'8.0','>=')];
    $checks[] = ['PDO MySQL', extension_loaded('pdo_mysql')];
    $checks[] = ['GD (image upload)', extension_loaded('gd')];
    $checks[] = ['database.sql exists', file_exists($sqlFile)];
    $checks[] = ['uploads/ writable', is_writable(__DIR__ . '/uploads') || !is_dir(__DIR__ . '/uploads')];
    echo '<ul class="list-group mb-3">';
    foreach ($checks as [$label,$pass]) {
        $icon = $pass ? '✓' : '✗';
        $cls  = $pass ? 'success' : 'danger';
        echo "<li class=\"list-group-item d-flex justify-content-between align-items-center py-2\"><span style=\"font-size:.88rem\">$label</span><span class=\"badge bg-$cls\">$icon</span></li>";
    }
    echo '</ul>';
    echo '<form method="post"><button class="btn w-100 rounded-pill" style="background:linear-gradient(135deg,#FF4DA6,#7C3AED);color:#fff;font-weight:600">Run Setup</button></form>';
}
?>
</div>
</body>
</html>

