<?php
// Database configuration
define('DB_TYPE', 'sqlite'); // 'sqlite' or 'mysql'
define('DB_HOST', 'localhost');
define('DB_NAME', 'giftshop');
define('DB_USER', 'root');
define('DB_PASS', '');
define('DB_FILE', __DIR__ . '/database.sqlite');

// Site configuration
define('SITE_URL', 'http://localhost:8000');
define('SITE_NAME', 'Ratna Graphix');

$pdo = null;

try {
    if (DB_TYPE === 'mysql') {
        $temp_pdo = new PDO("mysql:host=" . DB_HOST, DB_USER, DB_PASS);
        $temp_pdo->setAttribute(PDO::ATTR_ERRMODE, PDO::ERRMODE_EXCEPTION);
        $temp_pdo->exec("CREATE DATABASE IF NOT EXISTS `" . DB_NAME . "` CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci");
        $temp_pdo = null;
        $pdo = new PDO("mysql:host=" . DB_HOST . ";dbname=" . DB_NAME . ";charset=utf8mb4", DB_USER, DB_PASS);
    } else {
        $pdo = new PDO("sqlite:" . DB_FILE);
    }

    $pdo->setAttribute(PDO::ATTR_ERRMODE, PDO::ERRMODE_EXCEPTION);
    $pdo->setAttribute(PDO::ATTR_DEFAULT_FETCH_MODE, PDO::FETCH_ASSOC);

    if (DB_TYPE === 'mysql') {
        $pdo->exec("
            CREATE TABLE IF NOT EXISTS admin_users (
                id INT AUTO_INCREMENT PRIMARY KEY,
                username VARCHAR(100) UNIQUE NOT NULL,
                password_hash VARCHAR(255) NOT NULL
            ) ENGINE=InnoDB;
        ");
        $pdo->exec("
            CREATE TABLE IF NOT EXISTS users (
                id INT AUTO_INCREMENT PRIMARY KEY,
                username VARCHAR(100) UNIQUE NOT NULL,
                email VARCHAR(255) UNIQUE NOT NULL,
                password VARCHAR(255) NOT NULL,
                created_at DATETIME DEFAULT CURRENT_TIMESTAMP,
                reset_token VARCHAR(255) DEFAULT NULL,
                reset_expires DATETIME DEFAULT NULL
            ) ENGINE=InnoDB;
        ");
        $pdo->exec("
            CREATE TABLE IF NOT EXISTS remember_tokens (
                id INT AUTO_INCREMENT PRIMARY KEY,
                user_id INT NOT NULL,
                token VARCHAR(255) NOT NULL,
                expires_at DATETIME NOT NULL,
                FOREIGN KEY (user_id) REFERENCES users(id) ON DELETE CASCADE
            ) ENGINE=InnoDB;
        ");
        $pdo->exec("
            CREATE TABLE IF NOT EXISTS categories (
                id INT AUTO_INCREMENT PRIMARY KEY,
                name VARCHAR(100) UNIQUE NOT NULL
            ) ENGINE=InnoDB;
        ");
        $pdo->exec("
            CREATE TABLE IF NOT EXISTS products (
                id INT AUTO_INCREMENT PRIMARY KEY,
                title VARCHAR(255) NOT NULL,
                description TEXT,
                price DECIMAL(10,2) NOT NULL,
                category VARCHAR(100) NOT NULL,
                rating INT DEFAULT 5,
                image_url VARCHAR(255),
                created_at DATETIME DEFAULT CURRENT_TIMESTAMP,
                updated_at DATETIME DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP
            ) ENGINE=InnoDB;
        ");
        $pdo->exec("
            CREATE TABLE IF NOT EXISTS gallery_items (
                id INT AUTO_INCREMENT PRIMARY KEY,
                product_id INT,
                image_url VARCHAR(255) NOT NULL,
                created_at DATETIME DEFAULT CURRENT_TIMESTAMP,
                FOREIGN KEY (product_id) REFERENCES products(id) ON DELETE CASCADE
            ) ENGINE=InnoDB;
        ");
    } else {
        // SQLite Tables
        $pdo->exec("
            CREATE TABLE IF NOT EXISTS admin_users (
                id INTEGER PRIMARY KEY AUTOINCREMENT,
                username TEXT UNIQUE NOT NULL,
                password_hash TEXT NOT NULL
            )
        ");
        $pdo->exec("
            CREATE TABLE IF NOT EXISTS users (
                id INTEGER PRIMARY KEY AUTOINCREMENT,
                username TEXT UNIQUE NOT NULL,
                email TEXT UNIQUE NOT NULL,
                password TEXT NOT NULL,
                created_at DATETIME DEFAULT CURRENT_TIMESTAMP,
                reset_token TEXT DEFAULT NULL,
                reset_expires DATETIME DEFAULT NULL
            )
        ");
        $pdo->exec("
            CREATE TABLE IF NOT EXISTS remember_tokens (
                id INTEGER PRIMARY KEY AUTOINCREMENT,
                user_id INTEGER NOT NULL,
                token TEXT NOT NULL,
                expires_at DATETIME NOT NULL,
                FOREIGN KEY (user_id) REFERENCES users(id) ON DELETE CASCADE
            )
        ");
        $pdo->exec("
            CREATE TABLE IF NOT EXISTS categories (
                id INTEGER PRIMARY KEY AUTOINCREMENT,
                name TEXT UNIQUE NOT NULL
            )
        ");
        $pdo->exec("
            CREATE TABLE IF NOT EXISTS products (
                id INTEGER PRIMARY KEY AUTOINCREMENT,
                title TEXT NOT NULL,
                description TEXT,
                price REAL NOT NULL,
                category TEXT NOT NULL,
                rating INTEGER DEFAULT 5,
                image_url TEXT,
                created_at DATETIME DEFAULT CURRENT_TIMESTAMP,
                updated_at DATETIME DEFAULT CURRENT_TIMESTAMP
            )
        ");
        $pdo->exec("
            CREATE TABLE IF NOT EXISTS gallery_items (
                id INTEGER PRIMARY KEY AUTOINCREMENT,
                product_id INTEGER,
                image_url TEXT NOT NULL,
                created_at DATETIME DEFAULT CURRENT_TIMESTAMP,
                FOREIGN KEY (product_id) REFERENCES products(id) ON DELETE CASCADE
            )
        ");
    }

    // Seed Categories
    $cat_check = $pdo->query("SELECT COUNT(*) FROM categories")->fetchColumn();
    if ($cat_check == 0) {
        $stmt = $pdo->prepare("INSERT INTO categories (name) VALUES (?)");
        foreach (['Mugs', 'Frames', 'Others'] as $cat) {
            $stmt->execute([$cat]);
        }
    }

    // Seed default admin
    $admin_check = $pdo->query("SELECT COUNT(*) FROM admin_users")->fetchColumn();
    if ($admin_check == 0) {
        $hash = password_hash('Ratna@2026', PASSWORD_DEFAULT);
        $stmt = $pdo->prepare("INSERT INTO admin_users (username, password_hash) VALUES (?, ?)");
        $stmt->execute(['admin', $hash]);
    }

    // Seed default products
    $prod_check = $pdo->query("SELECT COUNT(*) FROM products")->fetchColumn();
    if ($prod_check == 0) {
        $default_products = [
            ['Custom Photo Mug', 'Classic white ceramic mug with your customized photo.', 249.00, 'Mugs', 5, 'https://images.unsplash.com/photo-1514228742587-6b1558fcca3d?auto=format&fit=crop&w=400&q=80'],
            ['Magic Color Changing Mug', 'Changes color when hot liquid is poured inside.', 399.00, 'Mugs', 4, 'https://images.unsplash.com/photo-1577744318728-406c11b0e0ea?auto=format&fit=crop&w=400&q=80'],
            ['Personalized Name Mug', 'Sleek design with your custom name elegantly printed.', 299.00, 'Mugs', 5, 'https://images.unsplash.com/photo-1509042239860-f550ce710b93?auto=format&fit=crop&w=400&q=80'],
            ['Couple Matching Mugs (Set of 2)', 'Perfect for couples. Beautiful matching designs.', 549.00, 'Mugs', 4, 'https://images.unsplash.com/photo-1517086822157-2b0358bb03b1?auto=format&fit=crop&w=400&q=80'],
            ['Frosted Glass Mug', 'Premium frosted glass finish for an aesthetic look.', 349.00, 'Mugs', 5, 'https://images.unsplash.com/photo-1481833761820-0509d3217039?auto=format&fit=crop&w=400&q=80'],
            ['Customized A3 Frame (12x18)', 'Large premium wall frame for memories.', 799.00, 'Frames', 5, 'https://images.unsplash.com/photo-1513519245088-0e12902e5a38?auto=format&fit=crop&w=400&q=80'],
            ['Customized A4 Frame (8.2x11.5)', 'Standard certificate or photo frame.', 499.00, 'Frames', 4, 'https://images.unsplash.com/photo-1544816155-12df9643f363?auto=format&fit=crop&w=400&q=80'],
            ['Customized A5 Frame (6x8)', 'Perfect for tables and office desks.', 299.00, 'Frames', 5, 'https://images.unsplash.com/photo-1578308316109-f62660d5b54a?auto=format&fit=crop&w=400&q=80'],
            ['Standard Frame (5x7)', 'Classic 5x7 inch photo frame.', 249.00, 'Frames', 4, 'https://images.unsplash.com/photo-1582555172866-f73bb12a2ab3?auto=format&fit=crop&w=400&q=80'],
            ['Portrait Frame (8x10)', 'Beautiful 8x10 portrait frame.', 399.00, 'Frames', 5, 'https://images.unsplash.com/photo-1487088678257-3a541e6e3922?auto=format&fit=crop&w=400&q=80'],
            ['Square Frame (4x4)', 'Cute 4x4 square frame for instagram prints.', 199.00, 'Frames', 4, 'https://images.unsplash.com/photo-1600868153406-03c0022718e4?auto=format&fit=crop&w=400&q=80'],
        ];

        $stmt = $pdo->prepare("INSERT INTO products (title, description, price, category, rating, image_url) VALUES (?, ?, ?, ?, ?, ?)");
        $stmt_gallery = $pdo->prepare("INSERT INTO gallery_items (product_id, image_url) VALUES (?, ?)");

        foreach ($default_products as $p_item) {
            $stmt->execute([$p_item[0], $p_item[1], $p_item[2], $p_item[3], $p_item[4], $p_item[5]]);
            $product_id = $pdo->lastInsertId();
            $stmt_gallery->execute([$product_id, $p_item[5]]);
        }
    }
} catch (PDOException $e) {
    die("Database connection/migration failed: " . $e->getMessage());
}
?>
