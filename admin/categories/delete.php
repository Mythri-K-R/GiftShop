<?php
require_once __DIR__ . '/../../includes/init.php';
requireAdmin();
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    verifyCsrf();
    $id = (int)($_POST['id']??0);
    if ($id) {
        $cat = dbRow("SELECT name FROM categories WHERE id = ?", [$id]);
        dbExec("UPDATE categories SET is_active = 0 WHERE id = ?", [$id]);
        logActivity('delete_category','categories',$id,'Deactivated: ' . ($cat['name']??''));
        flash('success','Category deleted.');
    }
}
redirect(SITE_URL.'/admin/categories/index.php');
