<?php
require_once 'db.php';

$mugs = [
    'https://images.unsplash.com/photo-1514228742587-6b1558fcca3d?auto=format&fit=crop&w=400&q=80',
    'https://images.unsplash.com/photo-1509042239860-f550ce710b93?auto=format&fit=crop&w=400&q=80',
    'https://images.unsplash.com/photo-1542385151-efd9000785a0?auto=format&fit=crop&w=400&q=80',
    'https://images.unsplash.com/photo-1497935586351-b67a49e012bf?auto=format&fit=crop&w=400&q=80',
    'https://images.unsplash.com/photo-1556679343-c7306c1976bc?auto=format&fit=crop&w=400&q=80'
];

$frames = [
    'https://images.unsplash.com/photo-1513519245088-0e12902e5a38?auto=format&fit=crop&w=400&q=80',
    'https://images.unsplash.com/photo-1580130281320-0ef0754f2bf7?auto=format&fit=crop&w=400&q=80',
    'https://images.unsplash.com/photo-1582555172866-f73bb12a2ab3?auto=format&fit=crop&w=400&q=80',
    'https://images.unsplash.com/photo-1487088678257-3a541e6e3922?auto=format&fit=crop&w=400&q=80',
    'https://images.unsplash.com/photo-1572949645841-094f3a9c4c94?auto=format&fit=crop&w=400&q=80',
    'https://images.unsplash.com/photo-1513519245088-0e12902e5a38?auto=format&fit=crop&w=400&q=80'
];

$stmt = $pdo->query("
    SELECT p.id 
    FROM products p
    JOIN categories c ON p.category_id = c.id
    WHERE c.name = 'Mugs'
    ORDER BY p.id
");
$mugs_ids = $stmt->fetchAll(PDO::FETCH_COLUMN);
foreach ($mugs_ids as $i => $id) {
    if (isset($mugs[$i])) {
        $pdo->exec("UPDATE products SET image_url = '".$mugs[$i]."' WHERE id = $id");
    }
}

$stmt = $pdo->query("
    SELECT p.id 
    FROM products p
    JOIN categories c ON p.category_id = c.id
    WHERE c.name = 'Frames'
    ORDER BY p.id
");
$frames_ids = $stmt->fetchAll(PDO::FETCH_COLUMN);
foreach ($frames_ids as $i => $id) {
    if (isset($frames[$i])) {
        $pdo->exec("UPDATE products SET image_url = '".$frames[$i]."' WHERE id = $id");
    }
}
echo "Updated images successfully.\n";
