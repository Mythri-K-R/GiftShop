<?php
require_once 'includes/init.php';

$pdo = db();
$pdo->exec("UPDATE banners SET image = 'assets/img/banners/banner1.jpg' WHERE id = 1");
$pdo->exec("UPDATE banners SET image = 'assets/img/banners/banner2.jpg' WHERE id = 2");
$pdo->exec("UPDATE banners SET image = 'assets/img/banners/banner3.jpg' WHERE id = 3");
$pdo->exec("UPDATE banners SET image = 'assets/img/banners/banner4.jpg' WHERE id = 4");
$pdo->exec("UPDATE banners SET image = 'assets/img/banners/banner5.jpg' WHERE id = 5");

echo "Banners updated successfully.";
?>
