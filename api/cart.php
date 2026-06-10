<?php
header('Content-Type: application/json');
require_once __DIR__ . '/../includes/init.php';

$data = json_decode(file_get_contents('php://input'), true) ?? [];
$action = $data['action'] ?? ($_POST['action'] ?? '');

// Log WhatsApp cart order
if ($action === 'whatsapp_order') {
    $name    = sanitizeInput($data['name'] ?? '');
    $phone   = sanitizeInput($data['phone'] ?? '');
    $address = sanitizeInput($data['address'] ?? '');
    $remarks = sanitizeInput($data['remarks'] ?? '');
    $items   = $data['items'] ?? [];
    $total   = (float)($data['total'] ?? 0);

    if ($name && $phone && !empty($items)) {
        dbInsert(
            "INSERT INTO whatsapp_requests (name, phone, product_name, type, quantity, remarks)
             VALUES (?, ?, ?, 'cart', ?, ?)",
            [$name, $phone, 'Cart Order (' . count($items) . ' items)', count($items), $address . ($remarks ? ' | ' . $remarks : '')]
        );
        echo json_encode(['ok'=>true]);
        exit;
    }
    echo json_encode(['ok'=>false,'error'=>'Missing fields']);
    exit;
}

// Log single product WhatsApp enquiry
if ($action === 'enquiry') {
    $productId   = (int)($data['product_id'] ?? 0);
    $productName = sanitizeInput($data['product_name'] ?? '');
    $qty         = (int)($data['qty'] ?? 1);
    $phone       = sanitizeInput($data['phone'] ?? '');
    $name        = sanitizeInput($data['name'] ?? '');
    if ($productName) {
        dbInsert(
            "INSERT INTO whatsapp_requests (name, phone, product_name, type, quantity)
             VALUES (?, ?, ?, 'enquiry', ?)",
            [$name ?: 'Unknown', $phone ?: '', $productName, $qty]
        );
    }
    if ($productId) incrementProductView($productId);
    echo json_encode(['ok'=>true]);
    exit;
}

echo json_encode(['ok'=>false,'error'=>'Unknown action']);
