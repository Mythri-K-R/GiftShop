<?php
// Sync SQLite to MySQL intelligently
try {
    $sqlite = new PDO('sqlite:' . __DIR__ . '/database.sqlite');
    $sqlite->setAttribute(PDO::ATTR_ERRMODE, PDO::ERRMODE_EXCEPTION);

    $mysql = new PDO('mysql:host=localhost;port=3307;dbname=giftshop;charset=utf8mb4', 'root', '');
    $mysql->setAttribute(PDO::ATTR_ERRMODE, PDO::ERRMODE_EXCEPTION);

    $tables = ['categories', 'products'];

    $mysql->exec('SET FOREIGN_KEY_CHECKS = 0');

    foreach ($tables as $table) {
        $mysql->exec("TRUNCATE TABLE $table");
        
        $rows = $sqlite->query("SELECT * FROM $table")->fetchAll(PDO::FETCH_ASSOC);
        if (empty($rows)) continue;

        // Get columns available in MySQL for this table
        $mysqlColsStmt = $mysql->query("SHOW COLUMNS FROM $table");
        $mysqlCols = $mysqlColsStmt->fetchAll(PDO::FETCH_COLUMN);
        
        // Find intersection of columns
        $commonCols = array_intersect(array_keys($rows[0]), $mysqlCols);
        
        $colNames = implode(', ', $commonCols);
        $placeholders = implode(', ', array_fill(0, count($commonCols), '?'));

        $stmt = $mysql->prepare("INSERT INTO $table ($colNames) VALUES ($placeholders)");

        foreach ($rows as $row) {
            $insertData = [];
            foreach ($commonCols as $col) {
                $insertData[] = $row[$col];
            }
            $stmt->execute($insertData);
        }

        echo "Synced " . count($rows) . " rows for table: $table\n";
    }

    $mysql->exec('SET FOREIGN_KEY_CHECKS = 1');
    echo "Sync complete!\n";

} catch (Exception $e) {
    die("Error: " . $e->getMessage() . "\n");
}
