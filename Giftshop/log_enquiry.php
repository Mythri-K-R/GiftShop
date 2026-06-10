<?php
require_once __DIR__ . '/db.php';

header('Content-Type: application/json');

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $product_name = $_POST['product_name'] ?? '';
    $message = $_POST['message'] ?? '';
    $phone = $_POST['phone'] ?? '';

    if (!empty($product_name)) {
        try {
            $stmt = $pdo->prepare("INSERT INTO enquiries (product_name, customer_message, customer_phone, status) VALUES (?, ?, ?, 'Pending')");
            $stmt->execute([$product_name, $message, $phone]);
            echo json_encode(['success' => true]);
            exit;
        } catch (PDOException $e) {
            echo json_encode(['success' => false, 'error' => $e->getMessage()]);
            exit;
        }
    }
}

echo json_encode(['success' => false, 'error' => 'Invalid parameters']);
exit;
