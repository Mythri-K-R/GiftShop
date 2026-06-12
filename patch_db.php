<?php
$sqlFile = __DIR__ . '/database.sql';
$sql = file_get_contents($sqlFile);

$getImg = function($folder, $index = 0) {
    $files = glob(__DIR__ . '/assets/img/' . $folder . '/*.jpg');
    if (empty($files)) return 'placeholder.jpg';
    return 'assets/img/' . $folder . '/' . basename($files[$index % count($files)]);
};

// 1. Add Categories
$catFind = "('Photo Canvas','photo-canvas','Large format canvas prints to transform your photos into gallery-quality artwork.','https://images.unsplash.com/photo-1513519245088-0e12902e5a38?w=400&h=400&fit=crop','bi-easel','#7C3AED',15);";
$catReplace = "('Photo Canvas','photo-canvas','Large format canvas prints to transform your photos into gallery-quality artwork.','https://images.unsplash.com/photo-1513519245088-0e12902e5a38?w=400&h=400&fit=crop','bi-easel','#7C3AED',15),\n" .
"('Exam Boards','exam-boards','Personalized wooden exam boards.','assets/img/exam board/ep1.jpg','bi-clipboard','#10B981',16),\n" .
"('School Labels','school-labels','Custom printed school labels for kids.','assets/img/school labels/sl1.jpg','bi-tags','#F59E0B',17);";

if (strpos($sql, "('Exam Boards'") === false) {
    $sql = str_replace($catFind, $catReplace, $sql);
}

// 2. Add Products
$prodFind = "(15,'Split Canvas Set','split-canvas-set','CVS-002',1999.00,2799.00,'Striking 3 or 5 panel split canvas that creates a panoramic gallery wall display.','3 or 5 panels|Panoramic effect|Matching set|Wooden frames|Ready to hang','Canvas + Wood Frames','Custom split sizes',NULL,'canvas,split,panel,gallery,wall art',1,0,1,1,1,'https://images.unsplash.com/photo-1501084817091-a4f3d1d19e07?w=400&h=400&fit=crop');";

$prodReplace = $prodFind . "\n\n" .
"-- Products for Exam Boards (category_id=16)\n" .
"INSERT IGNORE INTO `products` (`category_id`,`name`,`slug`,`code`,`price`,`compare_price`,`description`,`features`,`material`,`dimensions`,`colors`,`tags`,`is_trending`,`is_best_seller`,`is_featured`,`is_new_arrival`,`is_customizable`,`thumbnail`) VALUES\n" .
"(16,'Personalized Exam Board','personalized-exam-board','EXM-001',299.00,499.00,'Custom printed wooden exam board.','Custom print|Durable wood','Wood','Standard',NULL,'exam,board',1,1,1,1,1,'" . $getImg('exam board', 0) . "');\n\n" .
"-- Products for School Labels (category_id=17)\n" .
"INSERT IGNORE INTO `products` (`category_id`,`name`,`slug`,`code`,`price`,`compare_price`,`description`,`features`,`material`,`dimensions`,`colors`,`tags`,`is_trending`,`is_best_seller`,`is_featured`,`is_new_arrival`,`is_customizable`,`thumbnail`) VALUES\n" .
"(17,'Custom School Labels','custom-school-labels','LBL-001',149.00,299.00,'Waterproof custom name labels.','Waterproof|Tear resistant','Vinyl','Multiple',NULL,'school,label',1,1,1,1,1,'" . $getImg('school labels', 0) . "');\n";

if (strpos($sql, "'EXM-001'") === false) {
    $sql = str_replace($prodFind, $prodReplace, $sql);
}

// 3. Replace MUG URLs
$sql = preg_replace("/'https:\/\/images\.unsplash\.com\/photo-1514228742587-6b1558fcca3d\?w=400&h=400&fit=crop'/", "'" . $getImg('Mugs pictures', 0) . "'", $sql, 1);
$sql = preg_replace("/'https:\/\/images\.unsplash\.com\/photo-1481671703460-040cb8a2d909\?w=400&h=400&fit=crop'/", "'" . $getImg('Mugs pictures', 1) . "'", $sql, 1);
$sql = preg_replace("/'https:\/\/images\.unsplash\.com\/photo-1571091718767-18b5b1457add\?w=400&h=400&fit=crop'/", "'" . $getImg('Mugs pictures', 2) . "'", $sql, 1);
$sql = preg_replace("/'https:\/\/images\.unsplash\.com\/photo-1509042239860-f550ce710b93\?w=400&h=400&fit=crop'/", "'" . $getImg('Mugs pictures', 3) . "'", $sql, 1);
$sql = preg_replace("/'https:\/\/images\.unsplash\.com\/photo-1544785349-c4a5301826fd\?w=400&h=400&fit=crop'/", "'" . $getImg('Mugs pictures', 4) . "'", $sql, 1);

// Replace Frames
$sql = preg_replace("/'https:\/\/images\.unsplash\.com\/photo-1513519245088-0e12902e5a38\?w=400&h=400&fit=crop'/", "'" . $getImg('frame pictures', 0) . "'", $sql, 1);
$sql = preg_replace("/'https:\/\/images\.unsplash\.com\/photo-1586348943529-beaae6c28db9\?w=400&h=400&fit=crop'/", "'" . $getImg('frame pictures', 1) . "'", $sql, 1);
$sql = preg_replace("/'https:\/\/images\.unsplash\.com\/photo-1517705008128-361805f42e86\?w=400&h=400&fit=crop'/", "'" . $getImg('frame pictures', 2) . "'", $sql, 1);
$sql = preg_replace("/'https:\/\/images\.unsplash\.com\/photo-1528360983277-13d401cdc186\?w=400&h=400&fit=crop'/", "'" . $getImg('frame pictures', 3) . "'", $sql, 1);
$sql = preg_replace("/'https:\/\/images\.unsplash\.com\/photo-1522673607200-164d1b6ce486\?w=400&h=400&fit=crop'/", "'" . $getImg('frame pictures', 4) . "'", $sql, 1);

// Replace Keychains
$sql = preg_replace("/'https:\/\/images\.unsplash\.com\/photo-1558618666-fcd25c85cd64\?w=400&h=400&fit=crop'/", "'" . $getImg('key chains', 0) . "'", $sql, 1);
$sql = preg_replace("/'https:\/\/images\.unsplash\.com\/photo-1571068316344-75bc76f77890\?w=400&h=400&fit=crop'/", "'" . $getImg('key chains', 1) . "'", $sql, 1);
$sql = preg_replace("/'https:\/\/images\.unsplash\.com\/photo-1584305574647-0cc949a2bb9f\?w=400&h=400&fit=crop'/", "'" . $getImg('key chains', 2) . "'", $sql, 1);
$sql = preg_replace("/'https:\/\/images\.unsplash\.com\/photo-1585771724684-38269d6639fd\?w=400&h=400&fit=crop'/", "'" . $getImg('key chains', 3) . "'", $sql, 1);

// Replace LED Lamps
$sql = preg_replace("/'https:\/\/images\.unsplash\.com\/photo-1578662996442-48f60103fc96\?w=400&h=400&fit=crop'/", "'" . $getImg('led photo frmes', 0) . "'", $sql, 1);
$sql = preg_replace("/'https:\/\/images\.unsplash\.com\/photo-1513475382585-d06e58bcb0e0\?w=400&h=400&fit=crop'/", "'" . $getImg('led photo frmes', 1) . "'", $sql, 1);
$sql = preg_replace("/'https:\/\/images\.unsplash\.com\/photo-1493612276216-ee3925520721\?w=400&h=400&fit=crop'/", "'" . $getImg('led photo frmes', 2) . "'", $sql, 1);

file_put_contents($sqlFile, $sql);
echo "SQL file patched successfully.\n";

// Also run SQLite setup just to be safe
require_once __DIR__ . '/setup-sqlite.php';
echo "SQLite setup updated.\n";
