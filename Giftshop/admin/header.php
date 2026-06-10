<?php
if (session_status() === PHP_SESSION_NONE) {
    session_start();
}

// Security Check
if (!isset($_SESSION['admin_logged_in']) || $_SESSION['admin_logged_in'] !== true) {
    header("Location: index.php");
    exit;
}

require_once __DIR__ . '/../db.php';

// Flash messages
$success = '';
$error = '';
if (isset($_SESSION['success_msg'])) {
    $success = $_SESSION['success_msg'];
    unset($_SESSION['success_msg']);
}
if (isset($_SESSION['error_msg'])) {
    $error = $_SESSION['error_msg'];
    unset($_SESSION['error_msg']);
}

// Helper to determine active menu items based on filename
$current_page = basename($_SERVER['PHP_SELF']);
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Ratna Graphix | Admin Panel</title>
    <!-- Google Fonts Outfit -->
    <link href="https://fonts.googleapis.com/css2?family=Outfit:wght@300;400;500;600;700;800&display=swap" rel="stylesheet">
    <!-- Font Awesome -->
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css">
    <!-- Admin Custom CSS -->
    <link rel="stylesheet" href="../assets/css/admin.css">
</head>
<body class="admin-dashboard-body">

<div class="admin-container">
    <!-- Sidebar Navigation -->
    <aside class="admin-sidebar">
        <div class="admin-sidebar-logo">
            <i class="fas fa-magic"></i> Ratna Graphix
        </div>
        <ul class="admin-sidebar-menu">
            <li class="<?= $current_page === 'dashboard.php' ? 'active' : '' ?>">
                <a href="dashboard.php"><i class="fas fa-chart-pie"></i> Dashboard</a>
            </li>
            <li class="<?= $current_page === 'products.php' ? 'active' : '' ?>">
                <a href="products.php"><i class="fas fa-boxes"></i> Products</a>
            </li>
            <li class="<?= $current_page === 'add-product.php' ? 'active' : '' ?>">
                <a href="add-product.php"><i class="fas fa-plus-circle"></i> Add Product</a>
            </li>
            <li class="<?= $current_page === 'trending.php' ? 'active' : '' ?>">
                <a href="trending.php"><i class="fas fa-fire"></i> Trending Marks</a>
            </li>
            <li class="<?= $current_page === 'categories.php' ? 'active' : '' ?>">
                <a href="categories.php"><i class="fas fa-tags"></i> Categories</a>
            </li>
            <li class="<?= $current_page === 'banners.php' ? 'active' : '' ?>">
                <a href="banners.php"><i class="fas fa-image"></i> Banners</a>
            </li>
            <li class="<?= $current_page === 'gallery.php' ? 'active' : '' ?>">
                <a href="gallery.php"><i class="fas fa-images"></i> Gallery</a>
            </li>
            <li class="<?= $current_page === 'catalogue.php' ? 'active' : '' ?>">
                <a href="catalogue.php"><i class="fas fa-file-pdf"></i> Catalogue PDF</a>
            </li>
            <li class="<?= $current_page === 'enquiries.php' ? 'active' : '' ?>">
                <a href="enquiries.php"><i class="fab fa-whatsapp"></i> Enquiries</a>
            </li>
            <li class="<?= $current_page === 'users.php' ? 'active' : '' ?>">
                <a href="users.php"><i class="fas fa-users"></i> Customers</a>
            </li>
            <li class="<?= $current_page === 'settings.php' ? 'active' : '' ?>">
                <a href="settings.php"><i class="fas fa-sliders-h"></i> Settings</a>
            </li>
            <li style="margin-top: 2rem;">
                <a href="logout.php" style="color: var(--admin-secondary);"><i class="fas fa-sign-out-alt"></i> Logout</a>
            </li>
        </ul>
    </aside>

    <!-- Main Section -->
    <main class="admin-main">
        <!-- Top Header Profile Section -->
        <header class="admin-header">
            <div class="admin-page-title">
                <?php if ($current_page === 'dashboard.php'): ?>
                    <h1>Dashboard Overview</h1>
                    <p>Welcome back, <?= htmlspecialchars($_SESSION['admin_username'] ?? 'Admin') ?>.</p>
                <?php elseif ($current_page === 'products.php'): ?>
                    <h1>Inventory Management</h1>
                    <p>View and manage your custom products list.</p>
                <?php elseif ($current_page === 'add-product.php'): ?>
                    <h1>Add Store Product</h1>
                    <p>Upload a new custom product to the store database.</p>
                <?php elseif ($current_page === 'edit-product.php'): ?>
                    <h1>Edit Product Details</h1>
                    <p>Modify existing product characteristics and metadata.</p>
                <?php elseif ($current_page === 'categories.php'): ?>
                    <h1>Categories Manager</h1>
                    <p>Add, edit, or remove product categories.</p>
                <?php elseif ($current_page === 'gallery.php'): ?>
                    <h1>Gallery Showcase</h1>
                    <p>Organize and remove homepage showcase files.</p>
                <?php elseif ($current_page === 'catalogue.php'): ?>
                    <h1>Catalogue & QR Manager</h1>
                    <p>Regenerate A4 landscape grids and download QR assets.</p>
                <?php elseif ($current_page === 'trending.php'): ?>
                    <h1>Trending &amp; Label Manager</h1>
                    <p>Mark products as Trending, Best Seller, New Arrival or Featured.</p>
                <?php elseif ($current_page === 'banners.php'): ?>
                    <h1>Homepage Banner Manager</h1>
                    <p>Upload festival banners and seasonal promotion slides.</p>
                <?php elseif ($current_page === 'users.php'): ?>
                    <h1>Customer Management</h1>
                    <p>View enquiry contacts and manage blocked customers.</p>
                <?php elseif ($current_page === 'enquiries.php'): ?>
                    <h1>WhatsApp Checkout Requests</h1>
                    <p>Review customer purchase intent listings.</p>
                <?php elseif ($current_page === 'settings.php'): ?>
                    <h1>Branding & Core Settings</h1>
                    <p>Adjust site metadata, contact phone, logo, and footers.</p>
                <?php endif; ?>
            </div>
            
            <div style="display: flex; gap: 1rem; align-items: center;">
                <a href="../index.php" target="_blank" class="admin-btn admin-btn-secondary" style="padding: 0.5rem 1rem; font-size: 0.85rem;"><i class="fas fa-external-link-alt"></i> View Store</a>
                <div class="admin-user-profile">
                    <i class="fas fa-user-shield"></i>
                    <span style="font-size: 0.9rem; font-weight: 600;"><?= htmlspecialchars($_SESSION['admin_username'] ?? 'Admin') ?></span>
                </div>
            </div>
        </header>

        <!-- Flash alerts output -->
        <?php if ($success): ?>
            <div class="admin-alert admin-alert-success" id="admin-flash-alert">
                <i class="fas fa-check-circle"></i>
                <span><?= htmlspecialchars($success) ?></span>
            </div>
        <?php endif; ?>

        <?php if ($error): ?>
            <div class="admin-alert admin-alert-danger" id="admin-flash-alert">
                <i class="fas fa-exclamation-triangle"></i>
                <span><?= htmlspecialchars($error) ?></span>
            </div>
        <?php endif; ?>
