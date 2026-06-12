<?php
require_once 'config/database.php';

$getImg = function($folder, $index = 0) {
    $path = __DIR__ . '/assets/img/' . $folder;
    $files = glob($path . '/*.{jpg,jpeg,png,webp}', GLOB_BRACE);
    if (empty($files)) return 'placeholder.jpg';
    return 'assets/img/' . $folder . '/' . basename($files[$index % count($files)]);
};

// ── 5 parent categories ──────────────────────────────────────────────────────
$parents = [
 ['Gift Items',                        'gift-items',                      'Personalized gift items for every occasion',                   'bi-gift',           '#FF4DA6', 'assets/img/logo.svg', null, 1],
 ['Photo Frames & Personalized Gifts', 'photo-frames-personalized-gifts', 'Photo frames and personalized gifts for every memory',         'bi-images',         '#7C3AED', 'assets/img/logo.svg', null, 2],
 ['School & Corporate Items',          'school-corporate-items',          'Quality items for schools and corporate organisations',        'bi-briefcase-fill', '#2563EB', 'assets/img/logo.svg', null, 3],
 ['Accessories',                       'accessories',                     'Practical accessories and add-ons',                           'bi-bag',            '#10B981', 'assets/img/logo.svg', null, 4],
 ['Laser & CNC Work',                  'laser-cnc-work',                  'Precision laser cutting and CNC engraving services',          'bi-tools',          '#EF4444', 'assets/img/logo.svg', null, 5],
];

// ── 19 sub-categories ────────────────────────────────────────────────────────
$children = [
 // Under Gift Items (0)
 ['ID Cards',               'id-cards',               'Custom ID cards for schools, offices and events',             'bi-person-badge', '#7C3AED', $getImg('school labels', 0), 0, 1],
 ['Badges',                 'badges',                 'Custom badges for events, schools and corporate',             'bi-award',        '#2563EB', $getImg('school labels', 1), 0, 2],
 ['Photo Frames',           'photo-frames',           'Personalized photo frames in various sizes and materials',    'bi-image',        '#10B981', $getImg('frame pictures', 0), 0, 3],
 ['Mugs',                   'mugs',                   'Custom printed mugs — perfect for gifting',                   'bi-cup-hot',      '#F59E0B', $getImg('Mugs pictures', 0), 0, 4],
 ['Stamps',                 'stamps',                 'Custom rubber and self-inking stamps',                        'bi-pen-fill',     '#EF4444', $getImg('exam board', 0), 0, 5],
 ['House Name Plates',      'house-name-plates',      'Elegant personalized name plates for homes',                 'bi-house-fill',   '#06B6D4', $getImg('led photo frmes', 0), 0, 6],
 ['Table Top Name Plates',  'table-top-name-plates',  'Professional table name plates for offices and desks',       'bi-layout-text-window', '#8B5CF6', $getImg('exam board', 1), 0, 7],
 ['School Name Plates',     'school-name-plates',     'Custom name plates for schools and classrooms',              'bi-building',     '#EC4899', $getImg('school labels', 2), 0, 8],

 // Under Photo Frames & Personalized Gifts (1)
 ['Acrylic Photo Frames',           'acrylic-photo-frames',           'Premium acrylic photo frames',                               'bi-image-fill',     '#7C3AED', $getImg('frame pictures', 1), 1, 1],
 ['Foam Photo Frames',              'foam-photo-frames',              'Lightweight decorative foam photo frames',                   'bi-card-image',     '#2563EB', $getImg('frame pictures', 2),  1, 2],
 ['Caricature Gifts',               'caricature-gifts',               'Custom caricature art on mugs, frames and more',             'bi-brush-fill',     '#10B981', $getImg('frame pictures', 3), 1, 3],
 ['Acrylic Mementos (Personalized)','acrylic-mementos-personalized',  'Personalized acrylic mementos and keepsakes',                'bi-trophy',         '#F59E0B', $getImg('led photo frmes', 1), 1, 4],
 ['LED Photo Frames',               'led-photo-frames',               'Glowing LED illuminated photo frames',                       'bi-lightbulb-fill', '#EF4444', $getImg('led photo frmes', 2), 1, 5],

 // Under School & Corporate Items (2)
 ['School Labels',              'school-labels',              'Custom printed labels for school stationery',              'bi-tag-fill',       '#8B5CF6', $getImg('school labels', 3), 2, 1],
 ['Exam Boards',                'exam-boards',                'Durable exam boards for students',                         'bi-clipboard-fill', '#EC4899', $getImg('exam board', 2), 2, 2],
 ['Logo LED Boards / LED Rounds','logo-led-boards-led-rounds','Custom LED logo boards and round LED displays',            'bi-stars',          '#FF4DA6', $getImg('led photo frmes', 3), 2, 3],

 // Under Accessories (3)
 ['Key Chains','key-chains','Personalized keychains with photos and names','bi-key-fill','#2563EB',$getImg('key chains', 0), 3, 1],

 // Under Laser & CNC Work (4)
 ['Laser Works','laser-works','Custom laser engraving and cutting on various materials','bi-lightning','#F59E0B',$getImg('exam board', 3), 4, 1],
 ['CNC Names',  'cnc-names', 'CNC routed name boards and signage',                     'bi-type',      '#7C3AED',$getImg('frame pictures', 4), 4, 2],
];

// ── Products ─────────────────────────────────────────────────────────────────
$products = [
 [0,'PVC Photo ID Card','pvc-photo-id-card','IDC-001',50,80,'Full-colour PVC ID card with photo, name and barcode/QR.',$getImg('school labels', 0),0,1,0,1,1],
 [0,'Laminated ID Card','laminated-id-card','IDC-002',35,60,'Durable laminated ID card, single or double-side print.',$getImg('school labels', 1),0,0,0,1,1],
 [0,'ID Card + Holder + Lanyard Set','id-card-holder-lanyard','IDC-003',120,180,'Complete ID card package: printed card, hard holder, custom lanyard.',$getImg('school labels', 2),1,1,1,1,1],

 [1,'Customized Name Badge','customized-name-badge','BADGE-001',80,120,'Pin or clip-back name badge. Ideal for events and offices.',$getImg('key chains', 0),0,1,0,1,1],
 [1,'Pin-back Event Badge','pin-back-event-badge','BADGE-002',60,100,'Custom printed pin-back badge — round, oval or rectangular.',$getImg('key chains', 1),0,0,0,1,1],
 [1,'Metal Engraved Name Badge','metal-engraved-name-badge','BADGE-003',150,200,'Premium engraved metal badge with magnetic or pin back.',$getImg('key chains', 2),0,0,1,1,1],

 [2,'4x6 Personalized Wooden Frame','4x6-wooden-photo-frame','FRAME-001',299,449,'Classic 4x6 wooden frame with engraved name or message.',$getImg('frame pictures', 0),1,1,1,1,1],
 [2,'5x7 Collage Photo Frame','5x7-collage-photo-frame','FRAME-002',399,599,'5x7 collage frame — holds up to 4 photos plus custom text.',$getImg('frame pictures', 1),0,1,0,1,1],
 [2,'A4 Personalized Photo Frame','a4-personalized-photo-frame','FRAME-003',499,699,'Large A4 premium frame with personalized text. Multiple finishes.',$getImg('frame pictures', 2),1,0,1,1,1],

 [3,'Ceramic Photo Mug 11oz','ceramic-photo-mug-11oz','MUG-001',299,449,'High-quality 11oz ceramic mug with your photo or design. Dishwasher safe.',$getImg('Mugs pictures', 0),1,1,1,1,1],
 [3,'Magic Color Changing Mug','magic-color-changing-mug','MUG-002',399,549,'Heat-sensitive mug that reveals your photo when filled with hot liquid.',$getImg('Mugs pictures', 1),1,1,1,1,1],
 [3,'Heart Handle Photo Mug','heart-handle-photo-mug','MUG-003',349,499,'Charming heart-handle mug with custom photo print.',$getImg('Mugs pictures', 2),0,1,0,1,1],

 [4,'Self-Inking Custom Stamp','self-inking-custom-stamp','STAMP-001',299,499,'Self-inking stamp with logo, signature or address. 10,000+ impressions.',$getImg('exam board', 0),0,1,1,1,1],
 [4,'Pre-Inked Office Stamp','pre-inked-office-stamp','STAMP-002',349,499,'Crystal-clear pre-inked stamp. Available in blue, red and black.',$getImg('exam board', 1),0,0,0,1,1],
 [4,'Flash Rubber Stamp','flash-rubber-stamp','STAMP-003',199,299,'Affordable flash rubber stamp for addresses and logos.',$getImg('exam board', 2),0,0,0,1,1],

 [5,'Acrylic LED House Name Plate','acrylic-led-house-name-plate','HNP-001',799,1199,'Illuminated acrylic house name plate with LED backlight. Weather-resistant.',$getImg('led photo frmes', 0),1,1,1,1,1],
 [5,'Wooden Engraved Name Plate','wooden-engraved-name-plate','HNP-002',599,899,'Laser-engraved wooden house name plate with natural finish.',$getImg('led photo frmes', 1),0,1,0,1,1],
 [5,'Marble Finish Name Plate','marble-finish-name-plate','HNP-003',999,1499,'Elegant marble-finish acrylic name plate for home entrances.',$getImg('led photo frmes', 2),1,0,1,1,1],

 [6,'Acrylic Table Name Plate','acrylic-table-name-plate','TNP-001',399,599,'Double-sided acrylic table name plate. Ideal for offices.',$getImg('exam board', 0),0,1,1,1,1],
 [6,'Metal Table Name Plate','metal-table-name-plate','TNP-002',499,699,'Brushed stainless steel table name plate. Professional finish.',$getImg('exam board', 1),0,0,0,1,1],
 [6,'Double-Sided Desk Name Plate','double-sided-desk-name-plate','TNP-003',549,799,'Triangular double-sided desk plate, visible from all angles.',$getImg('exam board', 2),0,0,0,1,1],

 [7,'Classroom Door Name Plate','classroom-door-name-plate','SNP-001',199,299,'Classroom name plate with grade, section and teacher name.',$getImg('school labels', 0),0,1,0,1,1],
 [7,'Teacher Name Plate','teacher-name-plate','SNP-002',249,349,'Personalised teacher name plate for desk or wall.',$getImg('school labels', 1),0,0,0,1,1],

 [8,'Clear Acrylic A4 Photo Frame','clear-acrylic-a4-photo-frame','APF-001',349,499,'Sleek edge-to-edge clear acrylic A4 frame. Minimalist.',$getImg('frame pictures', 0),0,1,1,1,1],
 [8,'Floating Acrylic Photo Frame','floating-acrylic-photo-frame','APF-002',449,649,'Photo appears to hover in mid-air. A truly premium gift.',$getImg('frame pictures', 1),1,1,1,1,1],

 [9,'Decorative Foam Photo Frame','decorative-foam-photo-frame','FPF-001',149,249,'Lightweight decorative foam frame for bedroom walls.',$getImg('frame pictures', 2),0,0,0,1,1],
 [9,'Kids Foam Photo Frame','kids-foam-photo-frame','FPF-002',99,179,'Fun colourful kids foam frame for school or playroom.',$getImg('frame pictures', 3),0,0,0,1,1],

 [10,'Caricature Printed Mug','caricature-printed-mug','CAR-001',399,549,'Send your photo — get a custom caricature on a ceramic mug.',$getImg('Mugs pictures', 0),1,1,1,1,1],
 [10,'Caricature Photo Frame','caricature-photo-frame','CAR-002',499,699,'Personalized caricature printed and framed. One-of-a-kind gift.',$getImg('frame pictures', 4),1,0,1,1,1],

 [11,'Custom Acrylic Award','custom-acrylic-award','MEM-001',699,999,'Crystal-clear acrylic award with custom engraving.',$getImg('led photo frmes', 0),0,1,1,1,1],
 [11,'Personalized Crystal Memento','personalized-crystal-memento','MEM-002',849,1199,'Crystal-look acrylic memento with photo laser-engraved inside.',$getImg('led photo frmes', 1),1,1,1,1,1],

 [12,'Glowing LED Photo Frame','glowing-led-photo-frame','LED-001',799,1199,'Warm-glow LED backlit photo frame for magical ambience.',$getImg('led photo frmes', 2),1,1,1,1,1],
 [12,'RGB LED Illuminated Frame','rgb-led-illuminated-frame','LED-002',999,1499,'Multi-color RGB LED frame with remote — 16 colors and effects.',$getImg('led photo frmes', 3),1,1,1,1,1],

 [13,'Book Name Label Sheet (30 pcs)','book-name-label-sheet-30pcs','SL-001',99,149,'30 custom-printed waterproof book name labels.',$getImg('school labels', 2),0,1,0,1,1],
 [13,'Stationery Label Set','stationery-label-set','SL-002',149,199,'Complete set — book, bottle, bag and tiffin box labels.',$getImg('school labels', 3),1,1,1,1,1],

 [14,'Wooden Exam Writing Board','wooden-exam-writing-board','EB-001',149,249,'Sturdy wooden exam board with smooth surface.',$getImg('exam board', 0),0,1,0,1,1],
 [14,'Premium Exam Board with Clip','premium-exam-board-with-clip','EB-002',199,299,'Premium board with metal clip and rubber grip.',$getImg('exam board', 1),0,0,1,1,1],

 [15,'Custom LED Logo Board','custom-led-logo-board','LLB-001',1499,1999,'Eye-catching LED logo board for shops and events.',$getImg('led photo frmes', 4),1,1,1,1,1],
 [15,'Round LED Name Board','round-led-name-board','LLB-002',999,1499,'Circular LED board with custom name or logo cutout.',$getImg('led photo frmes', 5),1,0,1,1,1],

 [16,'Photo Keychain (Acrylic)','photo-keychain-acrylic','KC-001',149,249,'Clear acrylic keychain with your photo and custom text.',$getImg('key chains', 0),1,1,1,1,1],
 [16,'Metal Name Keychain','metal-name-keychain','KC-002',199,299,'Engraved stainless steel keychain with custom name.',$getImg('key chains', 1),1,1,1,1,1],
 [16,'Double-Side Photo Keychain','double-side-photo-keychain','KC-003',199,299,'Two different photos, one on each side.',$getImg('key chains', 2),0,0,0,1,1],

 [17,'Laser Cut Wooden Name Sign','laser-cut-wooden-name-sign','LW-001',449,649,'Custom laser-cut wooden name sign for home decor.',$getImg('exam board', 2),1,1,1,1,1],
 [17,'Laser Photo Engraving on Wood','laser-photo-engraving-wood','LW-002',599,849,'Your photo laser-engraved onto natural wood.',$getImg('exam board', 3),1,0,1,1,1],

 [18,'3D CNC Router Name Board','3d-cnc-router-name-board','CNC-001',799,1199,'3D relief CNC-routed name board in MDF or wood.',$getImg('frame pictures', 0),1,1,1,1,1],
 [18,'CNC Cut Acrylic Letters','cnc-cut-acrylic-letters','CNC-002',599,899,'Individual CNC-cut acrylic letters — any font, any colour.',$getImg('frame pictures', 1),0,1,0,1,1],
];

// Perform Sync to MySQL directly
try {
    $pdo = new PDO('mysql:host=localhost;port=3307;dbname=giftshop;charset=utf8mb4', 'root', '');
    $pdo->setAttribute(PDO::ATTR_ERRMODE, PDO::ERRMODE_EXCEPTION);

    $pdo->exec('SET FOREIGN_KEY_CHECKS=0');
    $pdo->exec('TRUNCATE TABLE products');
    $pdo->exec('TRUNCATE TABLE categories');
    $pdo->exec('SET FOREIGN_KEY_CHECKS=1');

    // Add parent_id if missing
    $cols = $pdo->query("SHOW COLUMNS FROM categories LIKE 'parent_id'")->fetchAll();
    if (empty($cols)) {
        $pdo->exec('ALTER TABLE categories ADD COLUMN parent_id INT UNSIGNED DEFAULT NULL AFTER id');
    }

    $catStmt = $pdo->prepare('INSERT INTO categories (name,slug,description,icon,color,image,parent_id,display_order,is_active) VALUES (?,?,?,?,?,?,?,?,1)');
    $parentIds = [];
    foreach ($parents as $c) {
        $catStmt->execute([$c[0],$c[1],$c[2],$c[3],$c[4],$c[5],$c[6],$c[7]]);
        $parentIds[] = (int)$pdo->lastInsertId();
    }

    $childIds = [];
    foreach ($children as $c) {
        $catStmt->execute([$c[0],$c[1],$c[2],$c[3],$c[4],$c[5],$parentIds[$c[6]],$c[7]]);
        $childIds[] = (int)$pdo->lastInsertId();
    }

    $prodStmt = $pdo->prepare('INSERT INTO products (category_id,name,slug,code,price,compare_price,description,thumbnail,is_trending,is_best_seller,is_featured,is_new_arrival,is_customizable,is_active,stock_qty) VALUES (?,?,?,?,?,?,?,?,?,?,?,?,?,1,100)');
    foreach ($products as $p) {
        $catId = $childIds[$p[0]];
        $prodStmt->execute([$catId,$p[1],$p[2],$p[3],$p[4],$p[5],$p[6],$p[7],$p[8],$p[9],$p[10],$p[11],$p[12]]);
    }

    // Now write it to SQLite too!
    $sqlite = new PDO('sqlite:' . __DIR__ . '/database.sqlite');
    $sqlite->setAttribute(PDO::ATTR_ERRMODE, PDO::ERRMODE_EXCEPTION);
    $sqlite->exec('PRAGMA foreign_keys=OFF;');
    $sqlite->exec('DELETE FROM products; DELETE FROM categories;');
    $sqlite->exec("DELETE FROM sqlite_sequence WHERE name IN ('categories','products')");
    try { $sqlite->exec('ALTER TABLE categories ADD COLUMN parent_id INTEGER DEFAULT NULL'); } catch (Exception $e) {}
    
    $catStmtSqlite = $sqlite->prepare('INSERT INTO categories (id,name,slug,description,icon,color,image,parent_id,display_order,is_active) VALUES (?,?,?,?,?,?,?,?,?,1)');
    
    // Copy directly from MySQL to SQLite to maintain same IDs
    $allCats = $pdo->query("SELECT * FROM categories")->fetchAll(PDO::FETCH_ASSOC);
    foreach ($allCats as $c) {
        $catStmtSqlite->execute([$c['id'],$c['name'],$c['slug'],$c['description'],$c['icon'],$c['color'],$c['image'],$c['parent_id'],$c['display_order']]);
    }

    $prodStmtSqlite = $sqlite->prepare('INSERT INTO products (id,category_id,name,slug,code,price,compare_price,description,thumbnail,is_trending,is_best_seller,is_featured,is_new_arrival,is_customizable,is_active,stock_qty) VALUES (?,?,?,?,?,?,?,?,?,?,?,?,?,?,?,?)');
    $allProds = $pdo->query("SELECT * FROM products")->fetchAll(PDO::FETCH_ASSOC);
    foreach ($allProds as $p) {
        $prodStmtSqlite->execute([$p['id'],$p['category_id'],$p['name'],$p['slug'],$p['code'],$p['price'],$p['compare_price'],$p['description'],$p['thumbnail'],$p['is_trending'],$p['is_best_seller'],$p['is_featured'],$p['is_new_arrival'],$p['is_customizable'],$p['is_active'],$p['stock_qty']]);
    }

    $sqlite->exec('PRAGMA foreign_keys=ON;');

    echo "Successfully migrated all categories and products with local images to both MySQL and SQLite!\n";

} catch (Exception $e) {
    echo "❌ Migration Failed: " . $e->getMessage() . "\n";
}
