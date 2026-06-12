<?php
try {
    $mysql = new PDO('mysql:host=localhost;port=3307;dbname=giftshop;charset=utf8mb4', 'root', '');
    $mysql->setAttribute(PDO::ATTR_ERRMODE, PDO::ERRMODE_EXCEPTION);

    $sqlite = new PDO('sqlite:' . __DIR__ . '/database.sqlite');
    $sqlite->setAttribute(PDO::ATTR_ERRMODE, PDO::ERRMODE_EXCEPTION);

    // Desired order of specific subcategory slugs
    $priority = [
        'mugs',
        'photo-frames',
        'house-name-plates',
        'led-photo-frames',
        'key-chains',
        'cnc-names'
    ];

    // Get all subcategories
    $cats = $mysql->query("SELECT id, slug FROM categories WHERE parent_id IS NOT NULL")->fetchAll(PDO::FETCH_ASSOC);

    $mysqlUpdate = $mysql->prepare("UPDATE categories SET display_order = ? WHERE id = ?");
    $sqliteUpdate = $sqlite->prepare("UPDATE categories SET display_order = ? WHERE id = ?");

    // Assign display orders
    // Priority items get 1 to N
    // Others get N + 1 onwards
    $otherIndex = count($priority) + 1;

    foreach ($cats as $cat) {
        $pos = array_search($cat['slug'], $priority);
        if ($pos !== false) {
            $order = $pos + 1;
        } else {
            $order = $otherIndex++;
        }

        $mysqlUpdate->execute([$order, $cat['id']]);
        $sqliteUpdate->execute([$order, $cat['id']]);
    }

    echo "Successfully updated category display order in both databases!\n";
} catch (Exception $e) {
    die("Error: " . $e->getMessage() . "\n");
}
