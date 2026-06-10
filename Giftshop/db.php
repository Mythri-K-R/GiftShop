<?php
if (session_status() === PHP_SESSION_NONE) { session_start(); }

// Auto-login via remember_me cookie
if (empty($_SESSION['user_id']) && !empty($_COOKIE['remember_me'])) {
    $_SESSION['_pending_remember_token'] = $_COOKIE['remember_me'];
}

// Database Configuration for MySQL
define('DB_HOST', 'localhost');
define('DB_USER', 'root');
define('DB_PASS', '');
define('DB_NAME', 'giftshop_db');

$use_mysql = false;
$pdo = null;

try {
    // Attempt to connect to MySQL and check/create database
    $pdo = new PDO("mysql:host=" . DB_HOST, DB_USER, DB_PASS);
    $pdo->setAttribute(PDO::ATTR_ERRMODE, PDO::ERRMODE_EXCEPTION);
    $pdo->exec("CREATE DATABASE IF NOT EXISTS `" . DB_NAME . "` CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci");
    
    // Connect to target database
    $pdo = new PDO("mysql:host=" . DB_HOST . ";dbname=" . DB_NAME . ";charset=utf8mb4", DB_USER, DB_PASS);
    $pdo->setAttribute(PDO::ATTR_ERRMODE, PDO::ERRMODE_EXCEPTION);
    $use_mysql = true;
} catch (PDOException $e) {
    // Fallback to local SQLite database
    $db_file = __DIR__ . '/database.sqlite';
    try {
        $pdo = new PDO("sqlite:" . $db_file);
        $pdo->setAttribute(PDO::ATTR_ERRMODE, PDO::ERRMODE_EXCEPTION);
    } catch (PDOException $se) {
        die("Database connection failed completely: " . $se->getMessage());
    }
}

// Ensure Upload Directory exists
$upload_dir = __DIR__ . '/assets/img/uploads';
if (!file_exists($upload_dir)) {
    mkdir($upload_dir, 0777, true);
}

// Helper to check database engine
$is_sqlite = ($pdo->getAttribute(PDO::ATTR_DRIVER_NAME) === 'sqlite');

// Non-destructive alterations to extend products and categories tables dynamically
$alterations = [
    "products" => [
        "is_trending" => "INTEGER DEFAULT 0",
        "is_new_arrival" => "INTEGER DEFAULT 0",
        "is_customisable" => "INTEGER DEFAULT 0",
        "customisation_type" => "TEXT",
        "emotional_tagline" => "TEXT",
        "stock_quantity" => "INTEGER DEFAULT 10",
        "stock_status" => "TEXT DEFAULT 'In Stock'",
        "saved_count" => "INTEGER DEFAULT 0",
        "is_hidden" => "INTEGER DEFAULT 0",
        "is_best_seller" => "INTEGER DEFAULT 0",
        "is_featured" => "INTEGER DEFAULT 0",
        "view_count" => "INTEGER DEFAULT 0"
    ],
    "categories" => [
        "tagline" => "TEXT",
        "image_url" => "TEXT"
    ]
];

foreach ($alterations as $table => $columns) {
    foreach ($columns as $column => $type) {
        try {
            // Check if column exists by attempting to query it
            $pdo->query("SELECT $column FROM $table LIMIT 1");
        } catch (PDOException $e) {
            // Column does not exist, add it
            try {
                $pdo->exec("ALTER TABLE $table ADD COLUMN $column $type");
            } catch (PDOException $ex) {
                // Ignore if it fails (e.g. column already exists)
            }
        }
    }
}

// Initialize Relational Schema
try {
    if ($is_sqlite) {
        // SQLite Tables
        $pdo->exec("
            CREATE TABLE IF NOT EXISTS categories (
                id INTEGER PRIMARY KEY AUTOINCREMENT,
                name TEXT UNIQUE NOT NULL,
                slug TEXT UNIQUE NOT NULL,
                tagline TEXT,
                image_url TEXT
            )
        ");
        $pdo->exec("
            CREATE TABLE IF NOT EXISTS products (
                id INTEGER PRIMARY KEY AUTOINCREMENT,
                title TEXT NOT NULL,
                description TEXT,
                price REAL NOT NULL,
                category_id INTEGER,
                rating INTEGER DEFAULT 5,
                image_url TEXT,
                tags TEXT,
                is_trending INTEGER DEFAULT 0,
                is_new_arrival INTEGER DEFAULT 0,
                is_customisable INTEGER DEFAULT 0,
                customisation_type TEXT,
                emotional_tagline TEXT,
                stock_quantity INTEGER DEFAULT 10,
                stock_status TEXT DEFAULT 'In Stock',
                saved_count INTEGER DEFAULT 0,
                created_at DATETIME DEFAULT CURRENT_TIMESTAMP,
                updated_at DATETIME DEFAULT CURRENT_TIMESTAMP,
                FOREIGN KEY(category_id) REFERENCES categories(id) ON DELETE SET NULL
            )
        ");
        $pdo->exec("
            CREATE TABLE IF NOT EXISTS gallery_items (
                id INTEGER PRIMARY KEY AUTOINCREMENT,
                product_id INTEGER,
                image_path TEXT NOT NULL,
                caption TEXT,
                created_at DATETIME DEFAULT CURRENT_TIMESTAMP,
                FOREIGN KEY(product_id) REFERENCES products(id) ON DELETE CASCADE
            )
        ");
        $pdo->exec("
            CREATE TABLE IF NOT EXISTS admin_users (
                id INTEGER PRIMARY KEY AUTOINCREMENT,
                username TEXT UNIQUE NOT NULL,
                password_hash TEXT NOT NULL
            )
        ");
        $pdo->exec("
            CREATE TABLE IF NOT EXISTS enquiries (
                id INTEGER PRIMARY KEY AUTOINCREMENT,
                product_name TEXT NOT NULL,
                customer_message TEXT,
                customer_phone TEXT,
                created_at DATETIME DEFAULT CURRENT_TIMESTAMP,
                status TEXT DEFAULT 'Pending'
            )
        ");
        $pdo->exec("
            CREATE TABLE IF NOT EXISTS settings (
                id INTEGER PRIMARY KEY AUTOINCREMENT,
                key TEXT UNIQUE NOT NULL,
                value TEXT
            )
        ");
        $pdo->exec("
            CREATE TABLE IF NOT EXISTS banners (
                id INTEGER PRIMARY KEY AUTOINCREMENT,
                title TEXT NOT NULL,
                subtitle TEXT,
                image_url TEXT NOT NULL,
                link_url TEXT,
                badge_text TEXT,
                is_active INTEGER DEFAULT 1,
                sort_order INTEGER DEFAULT 0,
                created_at DATETIME DEFAULT CURRENT_TIMESTAMP
            )
        ");
        $pdo->exec("
            CREATE TABLE IF NOT EXISTS customers (
                id INTEGER PRIMARY KEY AUTOINCREMENT,
                phone TEXT UNIQUE NOT NULL,
                name TEXT,
                is_blocked INTEGER DEFAULT 0,
                notes TEXT,
                first_seen DATETIME DEFAULT CURRENT_TIMESTAMP
            )
        ");
        $pdo->exec("
            CREATE TABLE IF NOT EXISTS users (
                id INTEGER PRIMARY KEY AUTOINCREMENT,
                username TEXT UNIQUE NOT NULL,
                email TEXT UNIQUE NOT NULL,
                password TEXT NOT NULL,
                remember_token TEXT,
                reset_token TEXT,
                reset_token_expiry DATETIME,
                created_at DATETIME DEFAULT CURRENT_TIMESTAMP
            )
        ");
    } else {
        // MySQL Tables
        $pdo->exec("
            CREATE TABLE IF NOT EXISTS categories (
                id INT AUTO_INCREMENT PRIMARY KEY,
                name VARCHAR(100) UNIQUE NOT NULL,
                slug VARCHAR(100) UNIQUE NOT NULL,
                tagline VARCHAR(255),
                image_url TEXT
            ) ENGINE=InnoDB
        ");
        $pdo->exec("
            CREATE TABLE IF NOT EXISTS products (
                id INT AUTO_INCREMENT PRIMARY KEY,
                title VARCHAR(255) NOT NULL,
                description TEXT,
                price DECIMAL(10, 2) NOT NULL,
                category_id INT,
                rating INT DEFAULT 5,
                image_url TEXT,
                tags TEXT,
                is_trending INT DEFAULT 0,
                is_new_arrival INT DEFAULT 0,
                is_customisable INT DEFAULT 0,
                customisation_type VARCHAR(100),
                emotional_tagline VARCHAR(255),
                stock_quantity INT DEFAULT 10,
                stock_status VARCHAR(50) DEFAULT 'In Stock',
                saved_count INT DEFAULT 0,
                created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
                updated_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP,
                FOREIGN KEY (category_id) REFERENCES categories(id) ON DELETE SET NULL
            ) ENGINE=InnoDB
        ");
        $pdo->exec("
            CREATE TABLE IF NOT EXISTS gallery_items (
                id INT AUTO_INCREMENT PRIMARY KEY,
                product_id INT,
                image_path TEXT NOT NULL,
                caption VARCHAR(255),
                created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
                FOREIGN KEY (product_id) REFERENCES products(id) ON DELETE CASCADE
            ) ENGINE=InnoDB
        ");
        $pdo->exec("
            CREATE TABLE IF NOT EXISTS admin_users (
                id INT AUTO_INCREMENT PRIMARY KEY,
                username VARCHAR(50) UNIQUE NOT NULL,
                password_hash VARCHAR(255) NOT NULL
            ) ENGINE=InnoDB
        ");
        $pdo->exec("
            CREATE TABLE IF NOT EXISTS enquiries (
                id INT AUTO_INCREMENT PRIMARY KEY,
                product_name VARCHAR(255) NOT NULL,
                customer_message TEXT,
                customer_phone VARCHAR(50),
                created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
                status VARCHAR(50) DEFAULT 'Pending'
            ) ENGINE=InnoDB
        ");
        $pdo->exec("
            CREATE TABLE IF NOT EXISTS settings (
                id INT AUTO_INCREMENT PRIMARY KEY,
                `key` VARCHAR(100) UNIQUE NOT NULL,
                `value` TEXT
            ) ENGINE=InnoDB
        ");
        $pdo->exec("
            CREATE TABLE IF NOT EXISTS banners (
                id INT AUTO_INCREMENT PRIMARY KEY,
                title VARCHAR(255) NOT NULL,
                subtitle VARCHAR(255),
                image_url TEXT NOT NULL,
                link_url VARCHAR(255),
                badge_text VARCHAR(100),
                is_active INT DEFAULT 1,
                sort_order INT DEFAULT 0,
                created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP
            ) ENGINE=InnoDB
        ");
        $pdo->exec("
            CREATE TABLE IF NOT EXISTS customers (
                id INT AUTO_INCREMENT PRIMARY KEY,
                phone VARCHAR(50) UNIQUE NOT NULL,
                name VARCHAR(100),
                is_blocked INT DEFAULT 0,
                notes TEXT,
                first_seen TIMESTAMP DEFAULT CURRENT_TIMESTAMP
            ) ENGINE=InnoDB
        ");
        $pdo->exec("
            CREATE TABLE IF NOT EXISTS users (
                id INT AUTO_INCREMENT PRIMARY KEY,
                username VARCHAR(50) UNIQUE NOT NULL,
                email VARCHAR(100) UNIQUE NOT NULL,
                password VARCHAR(255) NOT NULL,
                remember_token VARCHAR(64),
                reset_token VARCHAR(64),
                reset_token_expiry DATETIME,
                created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP
            ) ENGINE=InnoDB
        ");
    }

    // Seed default settings
    $stmt = $pdo->query("SELECT COUNT(*) FROM settings");
    if ($stmt->fetchColumn() == 0) {
        $default_settings = [
            'website_name' => 'Ratna Graphix',
            'whatsapp_number' => '+917892845383',
            'instagram_link' => 'https://instagram.com/ratnagraphix',
            'logo_path' => 'assets/img/logo.png',
            'footer_text' => '© 2026 Ratna Graphix. All Rights Reserved.'
        ];
        $insert_setting = $pdo->prepare("INSERT INTO settings (`key`, `value`) VALUES (?, ?)");
        foreach ($default_settings as $k => $v) {
            $insert_setting->execute([$k, $v]);
        }
    } else {
        // Always keep the WhatsApp number current
        $pdo->prepare("UPDATE settings SET value = ? WHERE `key` = 'whatsapp_number'")->execute(['+917892845383']);
    }

    // Seed / ensure all categories exist
    $all_categories = [
        ['name' => 'Mugs',             'slug' => 'mugs',             'tagline' => 'Start your day with a smile.',                    'image_url' => 'assets/img/product_mug.png'],
        ['name' => 'Frames',           'slug' => 'frames',           'tagline' => 'Preserve your precious memories.',                 'image_url' => 'assets/img/product_frame.png'],
        ['name' => 'School Suppliers', 'slug' => 'school-suppliers', 'tagline' => 'Custom stationery & supplies for school.',         'image_url' => 'https://images.unsplash.com/photo-1503676260728-1c00da094a0b?auto=format&fit=crop&w=400&q=80'],
        ['name' => 'T-Shirts',         'slug' => 't-shirts',         'tagline' => 'Wear your style, print your story.',              'image_url' => 'https://images.unsplash.com/photo-1521572163474-6864f9cf17ab?auto=format&fit=crop&w=400&q=80'],
        ['name' => 'Name Labels',      'slug' => 'name-labels',      'tagline' => 'Personalised labels for everything you own.',      'image_url' => 'https://images.unsplash.com/photo-1586769852836-bc069f19e1b6?auto=format&fit=crop&w=400&q=80'],
        ['name' => 'Dolls',            'slug' => 'dolls',            'tagline' => 'Custom dolls & soft toys — uniquely yours.',       'image_url' => 'https://images.unsplash.com/photo-1558618666-fcd25c85cd64?auto=format&fit=crop&w=400&q=80'],
        ['name' => 'Vases',            'slug' => 'vases',            'tagline' => 'Elegant printed vases for every corner.',         'image_url' => 'https://images.unsplash.com/photo-1490312278390-ab64016e0aa9?auto=format&fit=crop&w=400&q=80'],
        ['name' => 'Clocks',           'slug' => 'clocks',           'tagline' => 'Time your memories on a custom wall clock.',      'image_url' => 'https://images.unsplash.com/photo-1501139083538-0139583c060f?auto=format&fit=crop&w=400&q=80'],
        ['name' => 'Key Chain',        'slug' => 'key-chain',        'tagline' => 'Carry a memory everywhere you go.',               'image_url' => 'https://images.unsplash.com/photo-1582560475093-ba66accbc095?auto=format&fit=crop&w=400&q=80'],
    ];
    $cat_insert_sql = $is_sqlite
        ? "INSERT OR IGNORE INTO categories (name, slug, tagline, image_url) VALUES (?, ?, ?, ?)"
        : "INSERT IGNORE INTO categories (name, slug, tagline, image_url) VALUES (?, ?, ?, ?)";
    $insert_cat = $pdo->prepare($cat_insert_sql);
    foreach ($all_categories as $cat) {
        try {
            $insert_cat->execute([$cat['name'], $cat['slug'], $cat['tagline'], $cat['image_url']]);
        } catch (PDOException $e) { /* ignore */ }
    }
    // Fill in missing taglines / images for pre-existing rows
    $pdo->exec("UPDATE categories SET tagline = 'Start your day with a smile.', image_url = 'assets/img/product_mug.png' WHERE slug = 'mugs' AND (tagline IS NULL OR tagline = '')");
    $pdo->exec("UPDATE categories SET tagline = 'Preserve your precious memories.', image_url = 'assets/img/product_frame.png' WHERE slug = 'frames' AND (tagline IS NULL OR tagline = '')");

    // Seed Default Admin (username: 'admin', password: 'admin123')
    $stmt = $pdo->query("SELECT COUNT(*) FROM admin_users");
    if ($stmt->fetchColumn() == 0) {
        $hash = password_hash('admin123', PASSWORD_DEFAULT);
        $insert_admin = $pdo->prepare("INSERT INTO admin_users (username, password_hash) VALUES (?, ?)");
        $insert_admin->execute(['admin', $hash]);
    } else {
        // Ensure default admin password is set to 'admin123'
        $hash = password_hash('admin123', PASSWORD_DEFAULT);
        $update_admin = $pdo->prepare("UPDATE admin_users SET password_hash = ? WHERE username = ?");
        $update_admin->execute([$hash, 'admin']);
    }

    // Seed Default Products
    $stmt = $pdo->query("SELECT COUNT(*) FROM products");
    if ($stmt->fetchColumn() == 0) {
        // Fetch seeded category IDs
        $cat_ids = [];
        $stmt_cats = $pdo->query("SELECT id, name FROM categories");
        while ($row = $stmt_cats->fetch(PDO::FETCH_ASSOC)) {
            $cat_ids[$row['name']] = $row['id'];
        }

        $mugs_id = $cat_ids['Mugs'] ?? null;
        $frames_id = $cat_ids['Frames'] ?? null;

        $default_products = [
            // Mugs
            [
                'title' => 'Custom Photo Mug',
                'description' => 'Classic white ceramic mug with your customized photo. High durability printing.',
                'price' => 249.00,
                'category_id' => $mugs_id,
                'rating' => 5,
                'image_url' => 'https://images.unsplash.com/photo-1514228742587-6b1558fcca3d?auto=format&fit=crop&w=400&q=80',
                'tags' => 'mug,custom,photo,gift,under-500'
            ],
            [
                'title' => 'Magic Color Changing Mug',
                'description' => 'Changes color when hot liquid is poured inside. Matte black surface finish.',
                'price' => 399.00,
                'category_id' => $mugs_id,
                'rating' => 4,
                'image_url' => 'https://images.unsplash.com/photo-1577744318728-406c11b0e0ea?auto=format&fit=crop&w=400&q=80',
                'tags' => 'mug,magic,magic-mug,gift,under-500,birthday'
            ],
            [
                'title' => 'Personalized Name Mug',
                'description' => 'Sleek design with your custom name elegantly printed on high quality porcelain.',
                'price' => 299.00,
                'category_id' => $mugs_id,
                'rating' => 5,
                'image_url' => 'https://images.unsplash.com/photo-1509042239860-f550ce710b93?auto=format&fit=crop&w=400&q=80',
                'tags' => 'mug,name,custom,gift,under-500'
            ],
            [
                'title' => 'Couple Matching Mugs (Set of 2)',
                'description' => 'Perfect for couples. Beautiful matching designs with customized names.',
                'price' => 549.00,
                'category_id' => $mugs_id,
                'rating' => 5,
                'image_url' => 'https://images.unsplash.com/photo-1517086822157-2b0358bb03b1?auto=format&fit=crop&w=400&q=80',
                'tags' => 'mug,couple,set,gift,love,anniversary'
            ],
            [
                'title' => 'Frosted Glass Mug',
                'description' => 'Premium frosted glass finish for an aesthetic translucent look.',
                'price' => 349.00,
                'category_id' => $mugs_id,
                'rating' => 4,
                'image_url' => 'https://images.unsplash.com/photo-1481833761820-0509d3217039?auto=format&fit=crop&w=400&q=80',
                'tags' => 'mug,glass,frosted,gift,under-500'
            ],
            // Frames
            [
                'title' => 'Customized A3 Frame (12x18)',
                'description' => 'Large premium wall frame. Heavy duty frame border with custom photo collage.',
                'price' => 799.00,
                'category_id' => $frames_id,
                'rating' => 5,
                'image_url' => 'https://images.unsplash.com/photo-1513519245088-0e12902e5a38?auto=format&fit=crop&w=400&q=80',
                'tags' => 'frame,a3,photo,collage,wall-frame,gift'
            ],
            [
                'title' => 'Customized A4 Frame (8.2x11.5)',
                'description' => 'Standard photo frame. Made of durable synthetic wood and clear acrylic glass.',
                'price' => 499.00,
                'category_id' => $frames_id,
                'rating' => 4,
                'image_url' => 'https://images.unsplash.com/photo-1544816155-12df9643f363?auto=format&fit=crop&w=400&q=80',
                'tags' => 'frame,a4,photo,gift,under-500,office'
            ],
            [
                'title' => 'Customized A5 Frame (6x8)',
                'description' => 'Perfect size for study tables, offices, and side desks. Stands vertically or horizontally.',
                'price' => 299.00,
                'category_id' => $frames_id,
                'rating' => 5,
                'image_url' => 'https://images.unsplash.com/photo-1578308316109-f62660d5b54a?auto=format&fit=crop&w=400&q=80',
                'tags' => 'frame,a5,photo,desk,gift,under-500'
            ],
            [
                'title' => 'Standard Frame (5x7)',
                'description' => 'Classic 5x7 inch tabletop photo frame with high transparency glass protector.',
                'price' => 249.00,
                'category_id' => $frames_id,
                'rating' => 4,
                'image_url' => 'https://images.unsplash.com/photo-1582555172866-f73bb12a2ab3?auto=format&fit=crop&w=400&q=80',
                'tags' => 'frame,standard,table,gift,under-500'
            ],
            [
                'title' => 'Portrait Frame (8x10)',
                'description' => 'Beautiful 8x10 portrait frame with textured wood finish.',
                'price' => 399.00,
                'category_id' => $frames_id,
                'rating' => 5,
                'image_url' => 'https://images.unsplash.com/photo-1487088678257-3a541e6e3922?auto=format&fit=crop&w=400&q=80',
                'tags' => 'frame,portrait,gift,under-500'
            ],
            [
                'title' => 'Square Frame (4x4)',
                'description' => 'Cute 4x4 square frame designed for Instagram prints or polaroid cards.',
                'price' => 199.00,
                'category_id' => $frames_id,
                'rating' => 5,
                'image_url' => 'https://images.unsplash.com/photo-1600868153406-03c0022718e4?auto=format&fit=crop&w=400&q=80',
                'tags' => 'frame,square,mini,gift,under-500'
            ]
        ];

        $insert_prod = $pdo->prepare("INSERT INTO products (title, description, price, category_id, rating, image_url, tags) VALUES (?, ?, ?, ?, ?, ?, ?)");
        foreach ($default_products as $prod) {
            $insert_prod->execute([
                $prod['title'],
                $prod['description'],
                $prod['price'],
                $prod['category_id'],
                $prod['rating'],
                $prod['image_url'],
                $prod['tags']
            ]);
            
            // Also sync as gallery items initially
            $prod_id = $pdo->lastInsertId();
            $insert_gallery = $pdo->prepare("INSERT INTO gallery_items (product_id, image_path, caption) VALUES (?, ?, ?)");
            $insert_gallery->execute([$prod_id, $prod['image_url'], $prod['title']]);
        }
    }
} catch (PDOException $e) {
    die("Database initialization error: " . $e->getMessage());
}
?>
