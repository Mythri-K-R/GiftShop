<?php
require_once __DIR__ . '/config/database.php';

try {
    $host = defined('DB_HOST') ? DB_HOST : 'localhost';
    $port = defined('DB_PORT') ? DB_PORT : '3307';
    $dbname = defined('DB_NAME') ? DB_NAME : 'giftshop';
    $user = defined('DB_USER') ? DB_USER : 'root';
    $pass = defined('DB_PASS') ? DB_PASS : '';

    $pdo = new PDO("mysql:host=$host;port=$port;dbname=$dbname;charset=utf8mb4", $user, $pass);
    $pdo->setAttribute(PDO::ATTR_ERRMODE, PDO::ERRMODE_EXCEPTION);

    echo "Connected to MySQL database successfully.\n";

    // Helper to get image
    $getImg = function($folder, $index = 0) {
        $path = __DIR__ . '/assets/img/' . $folder;
        $files = glob($path . '/*.{jpg,jpeg,png,webp}', GLOB_BRACE);
        if (empty($files)) return 'placeholder.jpg';
        return 'assets/img/' . $folder . '/' . basename($files[$index % count($files)]);
    };

    // Category mapping to local folders
    $folderMapping = [
        'mugs' => 'Mugs pictures',
        'photo mugs' => 'Mugs pictures',
        'photo frames' => 'frame pictures',
        'acrylic photo frames' => 'frame pictures',
        'foam photo frames' => 'frame pictures',
        'key chains' => 'key chains',
        'keychains' => 'key chains',
        'led photo frames' => 'led photo frmes',
        'logo led boards / led rounds' => 'led photo frmes',
        'exam boards' => 'exam board',
        'school labels' => 'school labels',
        // Fallbacks for general categories
        'id cards' => 'school labels', // just as fallback
        'badges' => 'key chains', 
        'stamps' => 'exam board',
        'house name plates' => 'led photo frmes',
        'table top name plates' => 'exam board',
        'school name plates' => 'school labels',
        'caricature gifts' => 'frame pictures',
        'acrylic mementos (personalized)' => 'led photo frmes',
        'laser works' => 'exam board',
        'cnc names' => 'frame pictures',
        'photo canvas' => 'frame pictures'
    ];

    $stmt = $pdo->query("
        SELECT p.id, p.name as product_name, c.name as category_name 
        FROM products p 
        LEFT JOIN categories c ON p.category_id = c.id
    ");
    $products = $stmt->fetchAll(PDO::FETCH_ASSOC);

    $updateStmt = $pdo->prepare("UPDATE products SET thumbnail = ? WHERE id = ?");

    // Keep track of index per folder to rotate images
    $folderIndices = [];

    $count = 0;
    foreach ($products as $p) {
        $catName = strtolower(trim($p['category_name'] ?? ''));
        $folder = null;
        
        // Find best matching folder
        foreach ($folderMapping as $key => $f) {
            if (strpos($catName, $key) !== false) {
                $folder = $f;
                break;
            }
        }
        
        // If no category match, try product name match
        if (!$folder) {
            $prodName = strtolower($p['product_name']);
            if (strpos($prodName, 'mug') !== false) $folder = 'Mugs pictures';
            elseif (strpos($prodName, 'frame') !== false) $folder = 'frame pictures';
            elseif (strpos($prodName, 'key') !== false) $folder = 'key chains';
            elseif (strpos($prodName, 'led') !== false) $folder = 'led photo frmes';
            elseif (strpos($prodName, 'board') !== false) $folder = 'exam board';
            elseif (strpos($prodName, 'label') !== false) $folder = 'school labels';
        }

        if ($folder) {
            if (!isset($folderIndices[$folder])) $folderIndices[$folder] = 0;
            
            $imagePath = $getImg($folder, $folderIndices[$folder]);
            $updateStmt->execute([$imagePath, $p['id']]);
            echo "Updated product '{$p['product_name']}' (Cat: $catName) -> $imagePath\n";
            
            $folderIndices[$folder]++;
            $count++;
        } else {
            echo "No matching folder for '{$p['product_name']}' (Cat: $catName). Skipping.\n";
        }
    }

    echo "Successfully updated $count products in MySQL.\n";

} catch (PDOException $e) {
    die("MySQL connection failed: " . $e->getMessage() . "\n");
}
