<?php
header('Content-Type: application/json');
require_once __DIR__ . '/../includes/init.php';

$data = json_decode(file_get_contents('php://input'), true) ?? [];
$name  = sanitizeInput($data['name'] ?? $_POST['name'] ?? '');
$phone = sanitizeInput($data['phone'] ?? $_POST['phone'] ?? '');

dbInsert(
    "INSERT INTO catalogue_downloads (name, phone, ip_address) VALUES (?, ?, ?)",
    [$name ?: 'Anonymous', $phone ?: '', $_SERVER['REMOTE_ADDR'] ?? '']
);
echo json_encode(['ok'=>true]);
