<?php
/**
 * SQLite Database Initializer for Ratna Graphix Gift Shop
 * Run once to create all tables and seed data in SQLite
 */

$dbFile = __DIR__ . '/database.sqlite';
echo "<pre style='font-family:monospace;font-size:13px;padding:20px'>";
echo "=== Ratna Graphix SQLite Setup ===\n\n";

try {
    $pdo = new PDO('sqlite:' . $dbFile);
    $pdo->setAttribute(PDO::ATTR_ERRMODE, PDO::ERRMODE_EXCEPTION);
    $pdo->exec('PRAGMA journal_mode=WAL;');
    $pdo->exec('PRAGMA foreign_keys=OFF;'); // OFF during drop/recreate

    // Drop all existing tables to ensure clean schema
    $drops = ['activity_logs','product_views','catalogue_downloads','whatsapp_requests',
              'inquiries','wishlist','cart','reviews','banners','product_images',
              'gallery_items','products','categories','remember_tokens','users',
              'admin_users','admins','settings'];
    foreach ($drops as $t) {
        $pdo->exec("DROP TABLE IF EXISTS $t");
    }
    echo "✓ Dropped all old tables (clean slate)\n";

    $pdo->exec('PRAGMA foreign_keys=ON;');

    // ── settings ─────────────────────────────────────────────────
    $pdo->exec("CREATE TABLE IF NOT EXISTS settings (
        id          INTEGER PRIMARY KEY AUTOINCREMENT,
        setting_key TEXT NOT NULL UNIQUE,
        setting_val TEXT DEFAULT NULL,
        updated_at  DATETIME DEFAULT CURRENT_TIMESTAMP
    )");
    echo "✓ Table: settings\n";

    $settings = [
        ['shop_name','Ratna Graphix'],
        ['shop_tagline','Your Premium Gift Destination'],
        ['shop_email','ratnagraphix@gmail.com'],
        ['shop_phone','+91 98765 43210'],
        ['shop_whatsapp','919876543210'],
        ['shop_address','Shop No. 12, Gift Street, Bangalore, Karnataka - 560001'],
        ['shop_logo','assets/img/logo.svg'],
        ['shop_favicon','assets/img/favicon.ico'],
        ['instagram_url','https://instagram.com/ratnagraphix'],
        ['facebook_url','https://facebook.com/ratnagraphix'],
        ['youtube_url','https://youtube.com/@ratnagraphix'],
        ['google_analytics',''],
        ['meta_title','Ratna Graphix — Premium Customized Gifts'],
        ['meta_description','Browse our exclusive collection of personalized gifts, photo mugs, frames, keychains, LED lamps, and more. Same day preparation available.'],
        ['catalogue_cover_image',''],
        ['hero_overlay_color','rgba(124,58,237,0.55)'],
    ];
    $s = $pdo->prepare("INSERT OR IGNORE INTO settings (setting_key, setting_val) VALUES (?,?)");
    foreach ($settings as $row) $s->execute($row);
    echo "✓ Seeded: settings (" . count($settings) . " rows)\n";

    // ── admins ────────────────────────────────────────────────────
    $pdo->exec("CREATE TABLE IF NOT EXISTS admins (
        id         INTEGER PRIMARY KEY AUTOINCREMENT,
        name       TEXT NOT NULL,
        email      TEXT NOT NULL UNIQUE,
        password   TEXT NOT NULL,
        role       TEXT DEFAULT 'admin',
        avatar     TEXT DEFAULT NULL,
        last_login DATETIME DEFAULT NULL,
        is_active  INTEGER DEFAULT 1,
        created_at DATETIME DEFAULT CURRENT_TIMESTAMP
    )");
    echo "✓ Table: admins\n";
    $hash = password_hash('Ratna@2026', PASSWORD_DEFAULT);
    $pdo->prepare("INSERT OR IGNORE INTO admins (name,email,password,role) VALUES (?,?,?,?)")
        ->execute(['Ratna Admin','admin@ratnagraphix.com',$hash,'super_admin']);
    echo "✓ Seeded: admins (admin@ratnagraphix.com / Ratna@2026)\n";

    // ── admin_users (alias used by db.php) ────────────────────────
    $pdo->exec("CREATE TABLE IF NOT EXISTS admin_users (
        id            INTEGER PRIMARY KEY AUTOINCREMENT,
        username      TEXT UNIQUE NOT NULL,
        password_hash TEXT NOT NULL
    )");
    $pdo->prepare("INSERT OR IGNORE INTO admin_users (username, password_hash) VALUES (?,?)")
        ->execute(['admin', $hash]);
    echo "✓ Table: admin_users\n";

    // ── users ─────────────────────────────────────────────────────
    $pdo->exec("CREATE TABLE IF NOT EXISTS users (
        id           INTEGER PRIMARY KEY AUTOINCREMENT,
        username     TEXT UNIQUE NOT NULL,
        email        TEXT UNIQUE NOT NULL,
        password     TEXT NOT NULL,
        created_at   DATETIME DEFAULT CURRENT_TIMESTAMP,
        reset_token  TEXT DEFAULT NULL,
        reset_expires DATETIME DEFAULT NULL
    )");
    echo "✓ Table: users\n";

    // ── remember_tokens ───────────────────────────────────────────
    $pdo->exec("CREATE TABLE IF NOT EXISTS remember_tokens (
        id         INTEGER PRIMARY KEY AUTOINCREMENT,
        user_id    INTEGER NOT NULL,
        token      TEXT NOT NULL,
        expires_at DATETIME NOT NULL,
        FOREIGN KEY (user_id) REFERENCES users(id) ON DELETE CASCADE
    )");
    echo "✓ Table: remember_tokens\n";

    // ── categories ────────────────────────────────────────────────
    $pdo->exec("CREATE TABLE IF NOT EXISTS categories (
        id            INTEGER PRIMARY KEY AUTOINCREMENT,
        name          TEXT NOT NULL,
        slug          TEXT NOT NULL UNIQUE,
        description   TEXT DEFAULT NULL,
        image         TEXT DEFAULT NULL,
        icon          TEXT DEFAULT NULL,
        color         TEXT DEFAULT '#7C3AED',
        display_order INTEGER DEFAULT 0,
        is_active     INTEGER DEFAULT 1,
        product_count INTEGER DEFAULT 0,
        created_at    DATETIME DEFAULT CURRENT_TIMESTAMP
    )");
    echo "✓ Table: categories\n";

    $cats = [
        ['Photo Mugs','photo-mugs','Customize your favorite memories on premium quality mugs.','https://images.unsplash.com/photo-1514228742587-6b1558fcca3d?w=400&h=400&fit=crop','bi-cup-hot','#FF4DA6',1],
        ['Photo Frames','photo-frames','Beautiful personalized frames for your treasured memories.','https://images.unsplash.com/photo-1513519245088-0e12902e5a38?w=400&h=400&fit=crop','bi-image','#7C3AED',2],
        ['Keychains','keychains','Pocket-sized personalized keychains. Great return gifts.','https://images.unsplash.com/photo-1558618666-fcd25c85cd64?w=400&h=400&fit=crop','bi-key','#2563EB',3],
        ['LED Lamps','led-lamps','Stunning LED night lamps with custom designs.','https://images.unsplash.com/photo-1578662996442-48f60103fc96?w=400&h=400&fit=crop','bi-lightbulb','#F59E0B',4],
        ['Printed T-Shirts','printed-t-shirts','High-quality custom printed t-shirts.','https://images.unsplash.com/photo-1521572163474-6864f9cf17ab?w=400&h=400&fit=crop','bi-bag','#10B981',5],
        ['Cushions','cushions','Soft printed cushions with personalized photos.','https://images.unsplash.com/photo-1584100936595-c0654b55a2e2?w=400&h=400&fit=crop','bi-house-heart','#EF4444',6],
        ['Water Bottles','water-bottles','Personalized stainless steel and plastic water bottles.','https://images.unsplash.com/photo-1602143407151-7111542de6e8?w=400&h=400&fit=crop','bi-droplet','#06B6D4',7],
        ['Corporate Gifts','corporate-gifts','Premium branded corporate gifting solutions.','https://images.unsplash.com/photo-1549465220-1a8b9238cd48?w=400&h=400&fit=crop','bi-briefcase','#8B5CF6',8],
        ['Wooden Gifts','wooden-gifts','Elegant engraved wooden gifts.','https://images.unsplash.com/photo-1524484485831-a92ffc0de03f?w=400&h=400&fit=crop','bi-tree','#92400E',9],
        ['Festival Gifts','festival-gifts','Special gift sets for all major festivals.','https://images.unsplash.com/photo-1543362906-acfc16c67564?w=400&h=400&fit=crop','bi-star','#D97706',10],
        ['Birthday Gifts','birthday-gifts','Make every birthday unforgettable.','https://images.unsplash.com/photo-1558636508-e0db3814bd1d?w=400&h=400&fit=crop','bi-balloon','#EC4899',11],
        ['Wedding Gifts','wedding-gifts','Elegant personalized wedding gifts.','https://images.unsplash.com/photo-1519741497674-611481863552?w=400&h=400&fit=crop','bi-heart','#BE185D',12],
        ['Photo Calendars','photo-calendars','Custom photo calendars.','https://images.unsplash.com/photo-1506784693919-ef06d93c28d2?w=400&h=400&fit=crop','bi-calendar','#0EA5E9',13],
        ['Trophies & Awards','trophies-awards','Custom trophies and awards.','https://images.unsplash.com/photo-1567427018141-0584cfcbf1b8?w=400&h=400&fit=crop','bi-trophy','#CA8A04',14],
        ['Photo Canvas','photo-canvas','Large format canvas prints.','https://images.unsplash.com/photo-1513519245088-0e12902e5a38?w=400&h=400&fit=crop','bi-easel','#7C3AED',15],
        ['Exam Boards','exam-boards','Personalized wooden exam boards.','assets/img/exam board/ep1.jpg','bi-clipboard','#10B981',16],
        ['School Labels','school-labels','Custom printed school labels for kids.','assets/img/school labels/sl1.jpg','bi-tags','#F59E0B',17],
    ];
    $sc = $pdo->prepare("INSERT OR IGNORE INTO categories (name,slug,description,image,icon,color,display_order) VALUES (?,?,?,?,?,?,?)");
    foreach ($cats as $c) $sc->execute($c);
    echo "✓ Seeded: categories (" . count($cats) . " rows)\n";

    // ── products ──────────────────────────────────────────────────
    $pdo->exec("CREATE TABLE IF NOT EXISTS products (
        id              INTEGER PRIMARY KEY AUTOINCREMENT,
        category_id     INTEGER NOT NULL,
        name            TEXT NOT NULL,
        slug            TEXT NOT NULL UNIQUE,
        code            TEXT NOT NULL UNIQUE,
        price           REAL NOT NULL DEFAULT 0,
        compare_price   REAL DEFAULT NULL,
        description     TEXT DEFAULT NULL,
        features        TEXT DEFAULT NULL,
        material        TEXT DEFAULT NULL,
        dimensions      TEXT DEFAULT NULL,
        weight          TEXT DEFAULT NULL,
        colors          TEXT DEFAULT NULL,
        sizes           TEXT DEFAULT NULL,
        tags            TEXT DEFAULT NULL,
        stock_qty       INTEGER DEFAULT 100,
        is_trending     INTEGER DEFAULT 0,
        is_best_seller  INTEGER DEFAULT 0,
        is_featured     INTEGER DEFAULT 0,
        is_new_arrival  INTEGER DEFAULT 1,
        is_recommended  INTEGER DEFAULT 0,
        is_festival     INTEGER DEFAULT 0,
        is_corporate    INTEGER DEFAULT 0,
        is_customizable INTEGER DEFAULT 1,
        is_active       INTEGER DEFAULT 1,
        view_count      INTEGER DEFAULT 0,
        thumbnail       TEXT DEFAULT NULL,
        meta_title      TEXT DEFAULT NULL,
        meta_desc       TEXT DEFAULT NULL,
        created_at      DATETIME DEFAULT CURRENT_TIMESTAMP,
        updated_at      DATETIME DEFAULT CURRENT_TIMESTAMP,
        FOREIGN KEY (category_id) REFERENCES categories(id) ON DELETE CASCADE
    )");
    echo "✓ Table: products\n";

    // Get category IDs
    $getCatId = function($slug) use ($pdo) {
        return $pdo->query("SELECT id FROM categories WHERE slug='$slug'")->fetchColumn();
    };

    $getImg = function($folder, $index = 0) {
        $files = glob(__DIR__ . '/assets/img/' . $folder . '/*.jpg');
        if (empty($files)) return 'https://images.unsplash.com/photo-1514228742587-6b1558fcca3d?w=400&h=400&fit=crop';
        return 'assets/img/' . $folder . '/' . basename($files[$index % count($files)]);
    };

    $products = [
        [$getCatId('photo-mugs'),'Magic Color Changing Mug','magic-color-changing-mug','MUG-001',399,599,'Experience the magic! Changes color with hot liquid.','Color changes with heat|11oz ceramic|Microwave safe','Ceramic','9.5cm x 8cm','White/Black','mug,magic,color',1,1,1,0,1,$getImg('Mugs pictures', 0)],
        [$getCatId('photo-mugs'),'Classic White Photo Mug','classic-white-photo-mug','MUG-002',249,399,'Premium white ceramic mug with your favorite photo.','11oz ceramic|Dishwasher safe|Food safe inks','Ceramic','9.5cm x 8cm','White','mug,white,photo',0,1,0,0,1,$getImg('Mugs pictures', 1)],
        [$getCatId('photo-mugs'),'Couple Mug Set','couple-mug-set','MUG-003',699,999,'Beautiful matching mug set for couples.','Set of 2 mugs|Gift box|Custom names','Ceramic','9.5cm x 8cm','White/Black','mug,couple',1,1,1,0,1,$getImg('Mugs pictures', 2)],
        [$getCatId('photo-mugs'),'Black Inner Photo Mug','black-inner-photo-mug','MUG-004',349,499,'Stylish mug with a black interior and custom design.','Black interior|11oz|Premium coating','Ceramic','9.5cm x 8cm','Black Inside','mug,black',0,0,0,1,1,$getImg('Mugs pictures', 3)],
        [$getCatId('photo-mugs'),'Corporate Name Mug','corporate-name-mug','MUG-005',299,449,'Perfect for corporate gifting with company logo.','Company logo|Employee name|Bulk discounts','Ceramic','9.5cm x 8cm','White','mug,corporate',0,0,0,0,1,$getImg('Mugs pictures', 4)],
        [$getCatId('photo-frames'),'Collage Photo Frame','collage-photo-frame','FRM-001',549,799,'Display multiple cherished memories.','Multiple photo slots|Acrylic glass|Wall mount','Wood + Acrylic','12x16 inches',null,'frame,collage',1,1,1,0,1,$getImg('frame pictures', 0)],
        [$getCatId('photo-frames'),'Wooden Rustic Frame','wooden-rustic-frame','FRM-003',449,649,'Charming rustic wooden frame laser engraved.','Solid wood|Laser engraved|Multiple sizes','Solid Wood','4x6 to 8x10','Natural Wood','frame,wood',0,1,0,0,1,$getImg('frame pictures', 1)],
        [$getCatId('photo-frames'),'Anniversary Photo Frame','anniversary-photo-frame','FRM-005',599,849,'Anniversary frame with couple names and wedding date.','Couple names|Wedding date|Gold finish','Metal + Wood','8x10 inches','Gold','frame,anniversary',1,0,1,0,1,$getImg('frame pictures', 2)],
        [$getCatId('keychains'),'Photo Acrylic Keychain','photo-acrylic-keychain','KEY-001',149,249,'Custom photo keychain in premium acrylic.','UV printed|Metal ring|Scratch resistant','Acrylic + Metal','5x4 cm',null,'keychain,photo',1,1,1,0,1,$getImg('key chains', 0)],
        [$getCatId('keychains'),'Wooden Name Keychain','wooden-name-keychain','KEY-002',99,179,'Laser engraved wooden keychain with your name.','Laser engraved|Custom name|Eco-friendly','Wood + Metal','6x3 cm','Natural','keychain,wood',0,1,0,0,1,$getImg('key chains', 1)],
        [$getCatId('led-lamps'),'3D Illusion LED Lamp','3d-illusion-led-lamp','LED-001',799,1199,'Stunning 3D illusion LED night lamp with custom design.','3D illusion|7 color RGB|Touch control|USB powered','Acrylic + ABS','15x15x3 cm','16 RGB Colors','led,lamp,3d',1,1,1,0,1,$getImg('led photo frmes', 0)],
        [$getCatId('led-lamps'),'Name LED Lamp','name-led-lamp','LED-003',599,899,'Custom name LED neon-style lamp for room decor.','Custom name|Warm white LED|Wall mountable','Acrylic + LED','Custom','Warm White','led,name',0,1,0,0,1,$getImg('led photo frmes', 1)],
        [$getCatId('printed-t-shirts'),'Custom Photo T-Shirt','custom-photo-t-shirt','TSH-001',499,799,'High quality cotton T-shirt with custom photo.','100% cotton|Vibrant colors|Wash resistant','Cotton','Standard','White,Black,Grey','tshirt,photo',1,1,1,0,1,'https://images.unsplash.com/photo-1521572163474-6864f9cf17ab?w=400&h=400&fit=crop'],
        [$getCatId('cushions'),'Custom Photo Cushion','custom-photo-cushion','CSH-001',599,899,'Soft cushion with your favorite photo.','HD photo print|Super soft|12x12 inch','Polyester','30x30 cm',null,'cushion,photo',1,1,1,0,1,'https://images.unsplash.com/photo-1584100936595-c0654b55a2e2?w=400&h=400&fit=crop'],
        [$getCatId('water-bottles'),'Stainless Steel Sipper','stainless-steel-sipper-bottle','BTL-001',699,999,'Double-wall stainless steel sipper with custom print.','24hr cold|BPA free|Leak proof','Stainless Steel','750ml','Silver,Black','bottle,sipper',1,1,1,0,1,'https://images.unsplash.com/photo-1602143407151-7111542de6e8?w=400&h=400&fit=crop'],
        [$getCatId('corporate-gifts'),'Corporate Gift Hamper','corporate-gift-hamper','CRP-001',1999,2999,'Premium corporate gift hamper with branding.','5-in-1 hamper|Custom branding|Bulk discounts','Mixed','Hamper Box',null,'corporate,hamper',1,1,1,0,1,'https://images.unsplash.com/photo-1549465220-1a8b9238cd48?w=400&h=400&fit=crop'],
        [$getCatId('wooden-gifts'),'Wooden Name Board','wooden-name-board','WOD-001',799,1199,'Laser-engraved wooden name board for home or office.','Laser engraved|Custom name|Wall mountable','Solid Teak','40x20 cm','Natural','wooden,nameplate',1,1,1,0,1,'https://images.unsplash.com/photo-1558618666-fcd25c85cd64?w=400&h=400&fit=crop'],
        [$getCatId('festival-gifts'),'Diwali Gift Box','diwali-gift-box','FES-001',1499,1999,'Premium Diwali gift set with customized items.','Festive packaging|Customized items|Sweets','Mixed','Gift Box',null,'diwali,festival',1,1,1,0,1,'https://images.unsplash.com/photo-1543362906-acfc16c67564?w=400&h=400&fit=crop'],
        [$getCatId('birthday-gifts'),'Birthday Surprise Box','birthday-surprise-box','BDY-001',1299,1799,'Complete birthday surprise gift box.','Photo items|Balloon|Candles|Custom message','Mixed','Gift Box',null,'birthday,surprise',1,1,1,0,1,'https://images.unsplash.com/photo-1558636508-e0db3814bd1d?w=400&h=400&fit=crop'],
        [$getCatId('wedding-gifts'),'Wedding Couple Frame Set','wedding-couple-frame-set','WED-001',1499,1999,'Elegant wedding frame set with couple photo.','Couple photo|Wedding vows|Gold metallic frame','Metal + Wood','30x40 cm','Gold','wedding,couple',1,1,1,0,1,'https://images.unsplash.com/photo-1519741497674-611481863552?w=400&h=400&fit=crop'],
        [$getCatId('photo-calendars'),'Wall Photo Calendar 2026','wall-photo-calendar-2026','CAL-001',599,899,'12-month wall calendar with family photos.','12 months|12 photos|Premium glossy paper','Glossy Paper','A3',null,'calendar,wall',1,1,1,1,1,'https://images.unsplash.com/photo-1506784693919-ef06d93c28d2?w=400&h=400&fit=crop'],
        [$getCatId('trophies-awards'),'Crystal Awards Trophy','crystal-awards-trophy','TRP-001',1299,1799,'Premium crystal glass trophy with custom engraving.','Premium crystal|Laser engraved|Gift box','Crystal Glass','15-25 cm',null,'trophy,crystal',0,1,1,0,1,'https://images.unsplash.com/photo-1567427018141-0584cfcbf1b8?w=400&h=400&fit=crop'],
        [$getCatId('photo-canvas'),'Single Canvas Print','single-canvas-print','CVS-001',899,1299,'Transform your photo into gallery-quality canvas wall art.','Gallery quality|Thick wooden frame|Ready to hang','Canvas + Wood','12x18 to 24x36 inches',null,'canvas,print',1,1,1,0,1,'https://images.unsplash.com/photo-1513519245088-0e12902e5a38?w=400&h=400&fit=crop'],
        [$getCatId('exam-boards'),'Personalized Exam Board','personalized-exam-board','EXM-001',299,499,'Custom printed wooden exam board.','Custom print|Durable wood','Wood','Standard',null,'exam,board',1,1,1,1,1,$getImg('exam board', 0)],
        [$getCatId('school-labels'),'Custom School Labels','custom-school-labels','LBL-001',149,299,'Waterproof custom name labels.','Waterproof|Tear resistant','Vinyl','Multiple',null,'school,label',1,1,1,1,1,$getImg('school labels', 0)],
    ];

    $sp = $pdo->prepare("INSERT OR IGNORE INTO products 
        (category_id,name,slug,code,price,compare_price,description,features,material,dimensions,colors,tags,is_trending,is_best_seller,is_featured,is_new_arrival,is_customizable,thumbnail) 
        VALUES (?,?,?,?,?,?,?,?,?,?,?,?,?,?,?,?,?,?)");
    foreach ($products as $p) $sp->execute($p);
    echo "✓ Seeded: products (" . count($products) . " rows)\n";

    // Update category product counts
    $pdo->exec("UPDATE categories SET product_count = (SELECT COUNT(*) FROM products WHERE products.category_id = categories.id AND products.is_active = 1)");
    echo "✓ Updated: category product counts\n";

    // ── product_images ────────────────────────────────────────────
    $pdo->exec("CREATE TABLE IF NOT EXISTS product_images (
        id         INTEGER PRIMARY KEY AUTOINCREMENT,
        product_id INTEGER NOT NULL,
        image_url  TEXT NOT NULL,
        alt_text   TEXT DEFAULT NULL,
        sort_order INTEGER DEFAULT 0,
        is_primary INTEGER DEFAULT 0,
        FOREIGN KEY (product_id) REFERENCES products(id) ON DELETE CASCADE
    )");
    echo "✓ Table: product_images\n";

    // ── banners ───────────────────────────────────────────────────
    $pdo->exec("CREATE TABLE IF NOT EXISTS banners (
        id            INTEGER PRIMARY KEY AUTOINCREMENT,
        title         TEXT NOT NULL,
        subtitle      TEXT DEFAULT NULL,
        image         TEXT NOT NULL,
        button_text   TEXT DEFAULT 'Shop Now',
        button_link   TEXT DEFAULT '#',
        overlay_color TEXT DEFAULT 'rgba(124,58,237,0.5)',
        text_color    TEXT DEFAULT '#FFFFFF',
        display_order INTEGER DEFAULT 0,
        is_active     INTEGER DEFAULT 1,
        start_date    TEXT DEFAULT NULL,
        end_date      TEXT DEFAULT NULL,
        created_at    DATETIME DEFAULT CURRENT_TIMESTAMP
    )");
    echo "✓ Table: banners\n";

    $banners = [
        ['Personalized Birthday Gifts','Make every birthday unforgettable','https://images.unsplash.com/photo-1558636508-e0db3814bd1d?w=1400&h=600&fit=crop','Explore Gifts','categories.php?id=11','rgba(255,77,166,0.5)',1],
        ['Wedding Season Collection','Celebrate love with exclusive wedding gift sets','https://images.unsplash.com/photo-1519741497674-611481863552?w=1400&h=600&fit=crop','Shop Wedding Gifts','categories.php?id=12','rgba(124,58,237,0.5)',2],
        ['Corporate Gifting Solutions','Premium branded gifts for your business needs','https://images.unsplash.com/photo-1549465220-1a8b9238cd48?w=1400&h=600&fit=crop','View Corporate Gifts','categories.php?id=8','rgba(37,99,235,0.5)',3],
        ['Festival Special Offers','Diwali, Christmas & more — celebrate with style','https://images.unsplash.com/photo-1543362906-acfc16c67564?w=1400&h=600&fit=crop','Festival Collection','categories.php?id=10','rgba(217,119,6,0.5)',4],
        ['New Arrivals 2026','Fresh designs & new products just arrived!','https://images.unsplash.com/photo-1490481651871-ab68de25d43d?w=1400&h=600&fit=crop','Shop New Arrivals','products.php?filter=new','rgba(124,58,237,0.5)',5],
    ];
    $sb = $pdo->prepare("INSERT OR IGNORE INTO banners (title,subtitle,image,button_text,button_link,overlay_color,display_order) VALUES (?,?,?,?,?,?,?)");
    foreach ($banners as $b) $sb->execute($b);
    echo "✓ Seeded: banners (" . count($banners) . " rows)\n";

    // ── reviews ───────────────────────────────────────────────────
    $pdo->exec("CREATE TABLE IF NOT EXISTS reviews (
        id         INTEGER PRIMARY KEY AUTOINCREMENT,
        name       TEXT NOT NULL,
        avatar     TEXT DEFAULT NULL,
        rating     INTEGER DEFAULT 5,
        review     TEXT NOT NULL,
        product    TEXT DEFAULT NULL,
        location   TEXT DEFAULT NULL,
        is_active  INTEGER DEFAULT 1,
        sort_order INTEGER DEFAULT 0,
        created_at DATETIME DEFAULT CURRENT_TIMESTAMP
    )");
    echo "✓ Table: reviews\n";

    $reviews = [
        ['Priya Sharma',5,'Absolutely loved the magic mug! Perfect birthday gift for my husband. The color changing effect was amazing!','Magic Color Changing Mug','Bangalore, Karnataka',1],
        ['Rahul Verma',5,'Ordered 50 corporate gift hampers. Branding was perfect and delivery was on time. Will order again!','Corporate Gift Hamper','Hyderabad, Telangana',2],
        ['Sunita Patel',5,'The wooden name board looks stunning on our front door. Engraving quality is superb!','Wooden Name Board','Chennai, Tamil Nadu',3],
        ['Amit Kumar',5,'Got the anniversary frame for my parents 25th anniversary. They were moved to tears! Beautiful!','Anniversary Photo Frame','Mumbai, Maharashtra',4],
        ['Meera Krishnan',5,'Quick delivery, excellent packaging. Photo cushion is so soft, print quality is crystal clear!','Custom Photo Cushion','Kochi, Kerala',5],
        ['Vikram Singh',5,'The 3D illusion LED lamp is absolutely mind-blowing! The 7-color RGB effect is stunning.','3D Illusion LED Lamp','Delhi, NCR',6],
        ['Kavya Menon',5,'Same day preparation saved my life! Forgot birthday and they delivered within hours. Amazing!','Classic White Photo Mug','Bangalore, Karnataka',7],
        ['Arjun Nair',5,'Best gift shop I have found! Diwali gift boxes were beautifully packaged. Highly recommend!','Diwali Gift Box','Thiruvananthapuram, Kerala',8],
    ];
    $sr = $pdo->prepare("INSERT OR IGNORE INTO reviews (name,rating,review,product,location,sort_order) VALUES (?,?,?,?,?,?)");
    foreach ($reviews as $r) $sr->execute($r);
    echo "✓ Seeded: reviews (" . count($reviews) . " rows)\n";

    // ── cart ──────────────────────────────────────────────────────
    $pdo->exec("CREATE TABLE IF NOT EXISTS cart (
        id          INTEGER PRIMARY KEY AUTOINCREMENT,
        session_id  TEXT NOT NULL,
        product_id  INTEGER NOT NULL,
        quantity    INTEGER DEFAULT 1,
        custom_text TEXT DEFAULT NULL,
        created_at  DATETIME DEFAULT CURRENT_TIMESTAMP,
        updated_at  DATETIME DEFAULT CURRENT_TIMESTAMP,
        FOREIGN KEY (product_id) REFERENCES products(id) ON DELETE CASCADE
    )");
    echo "✓ Table: cart\n";

    // ── wishlist ──────────────────────────────────────────────────
    $pdo->exec("CREATE TABLE IF NOT EXISTS wishlist (
        id         INTEGER PRIMARY KEY AUTOINCREMENT,
        session_id TEXT NOT NULL,
        product_id INTEGER NOT NULL,
        created_at DATETIME DEFAULT CURRENT_TIMESTAMP,
        UNIQUE(session_id, product_id),
        FOREIGN KEY (product_id) REFERENCES products(id) ON DELETE CASCADE
    )");
    echo "✓ Table: wishlist\n";

    // ── inquiries ─────────────────────────────────────────────────
    $pdo->exec("CREATE TABLE IF NOT EXISTS inquiries (
        id         INTEGER PRIMARY KEY AUTOINCREMENT,
        name       TEXT NOT NULL,
        email      TEXT DEFAULT NULL,
        phone      TEXT DEFAULT NULL,
        subject    TEXT DEFAULT NULL,
        message    TEXT NOT NULL,
        status     TEXT DEFAULT 'new',
        admin_note TEXT DEFAULT NULL,
        ip_address TEXT DEFAULT NULL,
        created_at DATETIME DEFAULT CURRENT_TIMESTAMP
    )");
    echo "✓ Table: inquiries\n";

    // ── whatsapp_requests ─────────────────────────────────────────
    $pdo->exec("CREATE TABLE IF NOT EXISTS whatsapp_requests (
        id           INTEGER PRIMARY KEY AUTOINCREMENT,
        name         TEXT DEFAULT NULL,
        phone        TEXT DEFAULT NULL,
        address      TEXT DEFAULT NULL,
        product_id   INTEGER DEFAULT NULL,
        product_name TEXT DEFAULT NULL,
        product_code TEXT DEFAULT NULL,
        quantity     INTEGER DEFAULT 1,
        remarks      TEXT DEFAULT NULL,
        type         TEXT DEFAULT 'product',
        cart_data    TEXT DEFAULT NULL,
        ip_address   TEXT DEFAULT NULL,
        created_at   DATETIME DEFAULT CURRENT_TIMESTAMP
    )");
    echo "✓ Table: whatsapp_requests\n";

    // ── catalogue_downloads ───────────────────────────────────────
    $pdo->exec("CREATE TABLE IF NOT EXISTS catalogue_downloads (
        id         INTEGER PRIMARY KEY AUTOINCREMENT,
        name       TEXT DEFAULT NULL,
        phone      TEXT DEFAULT NULL,
        ip_address TEXT DEFAULT NULL,
        filters    TEXT DEFAULT NULL,
        created_at DATETIME DEFAULT CURRENT_TIMESTAMP
    )");
    echo "✓ Table: catalogue_downloads\n";

    // ── product_views ─────────────────────────────────────────────
    $pdo->exec("CREATE TABLE IF NOT EXISTS product_views (
        id         INTEGER PRIMARY KEY AUTOINCREMENT,
        product_id INTEGER NOT NULL,
        session_id TEXT DEFAULT NULL,
        ip_address TEXT DEFAULT NULL,
        created_at DATETIME DEFAULT CURRENT_TIMESTAMP,
        FOREIGN KEY (product_id) REFERENCES products(id) ON DELETE CASCADE
    )");
    echo "✓ Table: product_views\n";

    // ── activity_logs ─────────────────────────────────────────────
    $pdo->exec("CREATE TABLE IF NOT EXISTS activity_logs (
        id         INTEGER PRIMARY KEY AUTOINCREMENT,
        admin_id   INTEGER DEFAULT NULL,
        action     TEXT NOT NULL,
        module     TEXT DEFAULT NULL,
        target_id  INTEGER DEFAULT NULL,
        details    TEXT DEFAULT NULL,
        ip_address TEXT DEFAULT NULL,
        created_at DATETIME DEFAULT CURRENT_TIMESTAMP
    )");
    echo "✓ Table: activity_logs\n";

    // ── gallery_items ─────────────────────────────────────────────
    $pdo->exec("CREATE TABLE IF NOT EXISTS gallery_items (
        id         INTEGER PRIMARY KEY AUTOINCREMENT,
        product_id INTEGER,
        image_url  TEXT NOT NULL,
        created_at DATETIME DEFAULT CURRENT_TIMESTAMP,
        FOREIGN KEY (product_id) REFERENCES products(id) ON DELETE CASCADE
    )");
    echo "✓ Table: gallery_items\n";

    echo "\n=== ✅ Setup Complete! ===\n";
    echo "All tables created and seeded successfully.\n\n";
    echo '<a href="/" style="background:#7C3AED;color:#fff;padding:10px 20px;border-radius:8px;text-decoration:none;font-weight:bold">→ Go to Homepage</a>';

} catch (PDOException $e) {
    echo "\n❌ ERROR: " . $e->getMessage() . "\n";
}
echo "</pre>";
