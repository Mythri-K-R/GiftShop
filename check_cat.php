<?php
$sqlite = new PDO('sqlite:' . __DIR__ . '/database.sqlite');
$mysql = new PDO('mysql:host=localhost;port=3307;dbname=giftshop;charset=utf8mb4', 'root', '');

$sql = "SELECT id, name FROM categories";

echo "--- SQLite Categories ---\n";
foreach($sqlite->query($sql) as $row) echo $row['id'].": ".$row['name']."\n";

echo "\n--- MySQL Categories ---\n";
foreach($mysql->query($sql) as $row) echo $row['id'].": ".$row['name']."\n";
