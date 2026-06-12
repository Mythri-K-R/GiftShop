<?php
require_once __DIR__ . '/config/database.php';

try {
    $mysql = new PDO('mysql:host=localhost;port=3307;dbname=giftshop;charset=utf8mb4', 'root', '');
    $mysql->setAttribute(PDO::ATTR_ERRMODE, PDO::ERRMODE_EXCEPTION);

    $sqlite = new PDO('sqlite:' . __DIR__ . '/database.sqlite');
    $sqlite->setAttribute(PDO::ATTR_ERRMODE, PDO::ERRMODE_EXCEPTION);

    // Empty product_images table in both DBs
    $mysql->exec('TRUNCATE TABLE product_images');
    $sqlite->exec('DELETE FROM product_images');

    // Folder mapping rules: matching product slug or category slug to a folder
    // We will get all products, find which folder applies, and then distribute images.
    $folderMapping = [
        'id-cards' => 'ID card',
        'badges' => 'ID card', // Badges fall under ID card folder? Or key chains. Let's use ID card
        'photo-frames' => 'frame pictures',
        'acrylic-photo-frames' => 'frame pictures',
        'foam-photo-frames' => 'frame pictures',
        'caricature-gifts' => 'frame pictures',
        'mugs' => 'Mugs pictures',
        'stamps' => 'Laser work', // let's use Laser work for stamps
        'house-name-plates' => 'LED Logo frames',
        'table-top-name-plates' => 'Laser work',
        'school-name-plates' => 'Laser work',
        'acrylic-mementos-personalized' => 'Laser work',
        'led-photo-frames' => 'led photo frmes',
        'school-labels' => 'school labels',
        'exam-boards' => 'exam board',
        'logo-led-boards-led-rounds' => 'LED Logo frames',
        'key-chains' => 'key chains',
        'laser-works' => 'Laser work',
        'cnc-names' => 'Laser work',
    ];

    $stmt = $mysql->query("
        SELECT p.id, p.name, p.slug as product_slug, c.slug as category_slug 
        FROM products p 
        JOIN categories c ON p.category_id = c.id
    ");
    $products = $stmt->fetchAll(PDO::FETCH_ASSOC);

    // Group products by assigned folder
    $productsByFolder = [];
    foreach ($products as $p) {
        $folder = null;
        if (isset($folderMapping[$p['category_slug']])) {
            $folder = $folderMapping[$p['category_slug']];
        } else {
            // fallback
            $folder = 'frame pictures'; 
        }
        $productsByFolder[$folder][] = $p;
    }

    $mysqlUpdateThumb = $mysql->prepare("UPDATE products SET thumbnail = ? WHERE id = ?");
    $sqliteUpdateThumb = $sqlite->prepare("UPDATE products SET thumbnail = ? WHERE id = ?");

    $mysqlInsertImg = $mysql->prepare("INSERT INTO product_images (product_id, image_url, sort_order) VALUES (?, ?, ?)");
    $sqliteInsertImg = $sqlite->prepare("INSERT INTO product_images (product_id, image_url, sort_order) VALUES (?, ?, ?)");

    $totalImagesUsed = 0;

    foreach ($productsByFolder as $folder => $prods) {
        $files = glob(__DIR__ . '/assets/img/' . $folder . '/*.{jpg,jpeg,png,webp}', GLOB_BRACE);
        if (empty($files) || empty($prods)) continue;

        // Distribute files evenly among products in this folder
        $numFiles = count($files);
        $numProds = count($prods);
        $filesPerProd = max(1, floor($numFiles / $numProds));
        
        $fileIndex = 0;
        foreach ($prods as $p) {
            // Give each product a subset of images
            $assignedFiles = [];
            for ($i = 0; $i < $filesPerProd; $i++) {
                if ($fileIndex < $numFiles) {
                    $assignedFiles[] = $files[$fileIndex++];
                }
            }
            
            // If it's the last product, give it any remaining files
            if ($p === end($prods) && $fileIndex < $numFiles) {
                while ($fileIndex < $numFiles) {
                    $assignedFiles[] = $files[$fileIndex++];
                }
            }

            if (empty($assignedFiles)) {
                // If we ran out of files somehow, just use the first file in the folder
                $assignedFiles[] = $files[0];
            }

            $sortOrder = 0;
            foreach ($assignedFiles as $idx => $filePath) {
                $relPath = 'assets/img/' . $folder . '/' . basename($filePath);
                
                if ($idx === 0) {
                    // First image goes to thumbnail
                    $mysqlUpdateThumb->execute([$relPath, $p['id']]);
                    $sqliteUpdateThumb->execute([$relPath, $p['id']]);
                }
                
                // All images (including thumbnail for gallery) go to product_images
                $mysqlInsertImg->execute([$p['id'], $relPath, $sortOrder]);
                $sqliteInsertImg->execute([$p['id'], $relPath, $sortOrder]);
                
                $sortOrder++;
                $totalImagesUsed++;
            }
        }
    }

    echo "Successfully distributed $totalImagesUsed images across " . count($products) . " products in both MySQL and SQLite!\n";

} catch (Exception $e) {
    die("Error: " . $e->getMessage() . "\n");
}
