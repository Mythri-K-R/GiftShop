<?php
require_once __DIR__ . '/../../includes/init.php';
requireAdmin();
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    verifyCsrf();
    $id = (int)($_POST['id']??0);
    if ($id) { dbExec("DELETE FROM banners WHERE id = ?", [$id]); flash('success','Banner deleted.'); }
}
redirect(SITE_URL.'/admin/banners/index.php');
