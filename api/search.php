<?php
header('Content-Type: application/json');
require_once __DIR__ . '/../includes/init.php';

$q = trim($_GET['q'] ?? '');
if (mb_strlen($q) < 2) { echo json_encode([]); exit; }

$like = '%' . $q . '%';
$results = dbRows(
    "SELECT p.id, p.name, p.slug, p.price, p.discount_percent, p.image, c.name AS category_name
     FROM products p
     LEFT JOIN categories c ON c.id = p.category_id
     WHERE p.is_active = 1 AND (p.name LIKE ? OR p.product_code LIKE ? OR p.description LIKE ? OR c.name LIKE ?)
     ORDER BY p.is_trending DESC, p.is_bestseller DESC, p.name ASC
     LIMIT 8",
    [$like, $like, $like, $like]
);

$out = [];
foreach ($results as $r) {
    $sp = $r['discount_percent'] > 0 ? round($r['price'] * (1 - $r['discount_percent']/100)) : null;
    $out[] = [
        'id'       => $r['id'],
        'name'     => $r['name'],
        'slug'     => $r['slug'],
        'price'    => (float)$r['price'],
        'sale'     => $sp,
        'image'    => $r['image'] ?: 'https://images.unsplash.com/photo-1513885535751-8b9238bd345a?w=120&q=80',
        'category' => $r['category_name'] ?? '',
        'url'      => 'product.php?slug=' . urlencode($r['slug']),
    ];
}
echo json_encode($out);
