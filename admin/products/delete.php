<?php
require_once __DIR__ . '/../../includes/init.php';
requireAdmin();
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    verifyCsrf();
    $id = (int)($_POST['id'] ?? 0);
    if ($id) {
        $product = dbRow("SELECT name FROM products WHERE id = ?", [$id]);
        dbExec("UPDATE products SET is_active = 0 WHERE id = ?", [$id]);
        logActivity('delete_product', 'products', $id, 'Deactivated product: ' . ($product['name']??''));
        flash('success', 'Product deleted successfully.');
    }
}
redirect(SITE_URL . '/admin/products/index.php');
