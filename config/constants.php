<?php
// Site URL — change for production
define('SITE_URL', 'http://localhost:8000');
define('SITE_ROOT', dirname(__DIR__));

// Upload directories
define('UPLOAD_DIR',   SITE_ROOT . '/uploads/');
define('PRODUCT_UPLOADS', UPLOAD_DIR . 'products/');
define('CATEGORY_UPLOADS', UPLOAD_DIR . 'categories/');
define('BANNER_UPLOADS', UPLOAD_DIR . 'banners/');

// Max upload size: 5MB
define('MAX_UPLOAD_SIZE', 5 * 1024 * 1024);
define('ALLOWED_IMAGE_TYPES', ['image/jpeg', 'image/png', 'image/webp', 'image/gif']);

// Admin session key
define('ADMIN_SESSION_KEY', 'ratna_admin');

// Pagination defaults
define('PRODUCTS_PER_PAGE', 24);
define('ADMIN_PER_PAGE', 20);

// App version
define('APP_VERSION', '2.0.0');
