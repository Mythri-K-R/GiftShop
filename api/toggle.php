<?php
header('Content-Type: application/json');
require_once __DIR__ . '/../includes/init.php';
requireAdmin();

$data = json_decode(file_get_contents('php://input'), true);
$type   = $data['type'] ?? ($_POST['type'] ?? '');
$id     = (int)($data['id'] ?? ($_POST['id'] ?? 0));
$active = isset($data['active']) ? (int)(bool)$data['active'] : (int)isset($_POST['active']);

if (!$id || !$type) { echo json_encode(['ok'=>false,'error'=>'Missing params']); exit; }

$allowed = [
    'product'            => ['table'=>'products',    'col'=>'is_active'],
    'product_trending'   => ['table'=>'products',    'col'=>'is_trending'],
    'product_bestseller' => ['table'=>'products',    'col'=>'is_best_seller'],
    'product_new'        => ['table'=>'products',    'col'=>'is_new_arrival'],
    'category'           => ['table'=>'categories',  'col'=>'is_active'],
    'banner'             => ['table'=>'banners',     'col'=>'is_active'],
    'review'             => ['table'=>'reviews',     'col'=>'is_active'],
];

if (!isset($allowed[$type])) { echo json_encode(['ok'=>false,'error'=>'Unknown type']); exit; }

$t = $allowed[$type];
dbExec("UPDATE {$t['table']} SET {$t['col']} = ? WHERE id = ?", [$active, $id]);
logActivity("toggle_{$type}", $t['table'], $id, ($active ? 'Activated' : 'Deactivated') . " ID $id");
echo json_encode(['ok'=>true]);
