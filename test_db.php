<?php
require 'config/database.php';

// MySQL
try {
    $m = new PDO('mysql:host='.DB_HOST.';port='.DB_PORT.';dbname='.DB_NAME.';charset='.DB_CHARSET, DB_USER, DB_PASS, [PDO::ATTR_ERRMODE=>PDO::ERRMODE_EXCEPTION]);
    echo "MYSQL: OK — " . $m->query('SELECT VERSION()')->fetchColumn() . "\n";
} catch (PDOException $e) {
    echo "MYSQL: FAIL — " . $e->getMessage() . "\n";
}

// SQLite
$s = new PDO('sqlite:'.DB_SQLITE_FILE, null, null, [PDO::ATTR_ERRMODE=>PDO::ERRMODE_EXCEPTION]);
$tables = $s->query("SELECT name FROM sqlite_master WHERE type='table' ORDER BY name")->fetchAll(PDO::FETCH_COLUMN);
echo "SQLITE: OK — tables: " . implode(', ', $tables) . "\n";
echo "SQLITE: categories=" . $s->query('SELECT COUNT(*) FROM categories')->fetchColumn()
   . "  products=" . $s->query('SELECT COUNT(*) FROM products')->fetchColumn() . "\n";
$cols = $s->query('PRAGMA table_info(categories)')->fetchAll(PDO::FETCH_ASSOC);
echo "SQLITE: parent_id column = " . (in_array('parent_id', array_column($cols,'name')) ? 'YES (migration done)' : 'NO (migration needed)') . "\n";
echo "\nActive driver: " . dbDriver() . "\n";
