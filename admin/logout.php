<?php
require_once __DIR__ . '/../includes/init.php';
adminLogout();
redirect(SITE_URL . '/admin/login.php');
