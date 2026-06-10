<?php
require_once 'db.php';
require_once 'includes/auth.php';
logoutUser($pdo);
header('Location: index.php');
exit;
?>
