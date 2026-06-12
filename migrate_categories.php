<?php
require_once 'config/database.php';

// ── 5 parent categories ──────────────────────────────────────────────────────
// [name, slug, description, icon, color, image, parent_id, display_order]
$parents = [
 ['Gift Items',                        'gift-items',                      'Personalized gift items for every occasion',                   'bi-gift',           '#FF4DA6', 'https://images.unsplash.com/photo-1546548729-375ff057ec22?w=600&h=400&fit=crop&q=80', null, 1],
 ['Photo Frames & Personalized Gifts', 'photo-frames-personalized-gifts', 'Photo frames and personalized gifts for every memory',         'bi-images',         '#7C3AED', 'https://images.unsplash.com/photo-1513519245088-0e12902e5a38?w=600&h=400&fit=crop&q=80', null, 2],
 ['School & Corporate Items',          'school-corporate-items',          'Quality items for schools and corporate organisations',        'bi-briefcase-fill', '#2563EB', 'https://images.unsplash.com/photo-1549465220-1a8b9238cd48?w=600&h=400&fit=crop&q=80', null, 3],
 ['Accessories',                       'accessories',                     'Practical accessories and add-ons',                           'bi-bag',            '#10B981', 'https://images.unsplash.com/photo-1769142726489-6f40b1c575c5?w=600&h=400&fit=crop&q=80', null, 4],
 ['Laser & CNC Work',                  'laser-cnc-work',                  'Precision laser cutting and CNC engraving services',          'bi-tools',          '#EF4444', 'https://images.unsplash.com/photo-1615286922420-c6b348ffbd62?w=600&h=400&fit=crop&q=80', null, 5],
];

// ── 19 sub-categories (parent_id resolved after parent insert) ───────────────
// [name, slug, description, icon, color, image, parent_key(0-4), display_order]
$children = [
 // Under Gift Items (parent_key=0)
 ['ID Cards',               'id-cards',               'Custom ID cards for schools, offices and events',             'bi-person-badge', '#7C3AED', 'https://images.unsplash.com/photo-1671376354112-6de3d08b97af?w=600&h=400&fit=crop&q=80', 0, 1],
 ['Badges',                 'badges',                 'Custom badges for events, schools and corporate',             'bi-award',        '#2563EB', 'https://images.unsplash.com/photo-1677828140163-2ae7029a6d77?w=600&h=400&fit=crop&q=80', 0, 2],
 ['Photo Frames',           'photo-frames',           'Personalized photo frames in various sizes and materials',    'bi-image',        '#10B981', 'https://images.unsplash.com/photo-1513519245088-0e12902e5a38?w=600&h=400&fit=crop&q=80', 0, 3],
 ['Mugs',                   'mugs',                   'Custom printed mugs — perfect for gifting',                   'bi-cup-hot',      '#F59E0B', 'https://images.unsplash.com/photo-1514228742587-6b1558fcca3d?w=600&h=400&fit=crop&q=80', 0, 4],
 ['Stamps',                 'stamps',                 'Custom rubber and self-inking stamps',                        'bi-pen-fill',     '#EF4444', 'https://images.unsplash.com/photo-1562330094-4a3730591558?w=600&h=400&fit=crop&q=80', 0, 5],
 ['House Name Plates',      'house-name-plates',      'Elegant personalized name plates for homes',                 'bi-house-fill',   '#06B6D4', 'https://images.unsplash.com/photo-1760067538168-40174404f261?w=600&h=400&fit=crop&q=80', 0, 6],
 ['Table Top Name Plates',  'table-top-name-plates',  'Professional table name plates for offices and desks',       'bi-layout-text-window', '#8B5CF6', 'https://images.unsplash.com/photo-1671376354578-3bbc3d0d66d7?w=600&h=400&fit=crop&q=80', 0, 7],
 ['School Name Plates',     'school-name-plates',     'Custom name plates for schools and classrooms',              'bi-building',     '#EC4899', 'https://images.unsplash.com/photo-1760067538168-40174404f261?w=600&h=400&fit=crop&q=80&crop=left', 0, 8],

 // Under Photo Frames & Personalized Gifts (parent_key=1)
 ['Acrylic Photo Frames',           'acrylic-photo-frames',           'Premium acrylic photo frames',                               'bi-image-fill',     '#7C3AED', 'https://images.unsplash.com/photo-1513519245088-0e12902e5a38?w=600&h=400&fit=crop&q=80&crop=entropy', 1, 1],
 ['Foam Photo Frames',              'foam-photo-frames',              'Lightweight decorative foam photo frames',                   'bi-card-image',     '#2563EB', 'https://images.unsplash.com/photo-1546548729-375ff057ec22?w=600&h=400&fit=crop&q=80&crop=right',  1, 2],
 ['Caricature Gifts',               'caricature-gifts',               'Custom caricature art on mugs, frames and more',             'bi-brush-fill',     '#10B981', 'https://images.unsplash.com/photo-1763994679306-8f94ffdcf3f2?w=600&h=400&fit=crop&q=80', 1, 3],
 ['Acrylic Mementos (Personalized)','acrylic-mementos-personalized',  'Personalized acrylic mementos and keepsakes',                'bi-trophy',         '#F59E0B', 'https://images.unsplash.com/photo-1567427018141-0584cfcbf1b8?w=600&h=400&fit=crop&q=80', 1, 4],
 ['LED Photo Frames',               'led-photo-frames',               'Glowing LED illuminated photo frames',                       'bi-lightbulb-fill', '#EF4444', 'https://images.unsplash.com/photo-1535079085034-f44d7e20545e?w=600&h=400&fit=crop&q=80', 1, 5],

 // Under School & Corporate Items (parent_key=2)
 ['School Labels',              'school-labels',              'Custom printed labels for school stationery',              'bi-tag-fill',       '#8B5CF6', 'https://images.unsplash.com/photo-1671376354578-3bbc3d0d66d7?w=600&h=400&fit=crop&q=80&crop=left', 2, 1],
 ['Exam Boards',                'exam-boards',                'Durable exam boards for students',                         'bi-clipboard-fill', '#EC4899', 'https://images.unsplash.com/photo-1506784693919-ef06d93c28d2?w=600&h=400&fit=crop&q=80', 2, 2],
 ['Logo LED Boards / LED Rounds','logo-led-boards-led-rounds','Custom LED logo boards and round LED displays',            'bi-stars',          '#FF4DA6', 'https://images.unsplash.com/photo-1573804633927-bfcbcd909acd?w=600&h=400&fit=crop&q=80', 2, 3],

 // Under Accessories (parent_key=3)
 ['Key Chains','key-chains','Personalized keychains with photos and names','bi-key-fill','#2563EB','https://images.unsplash.com/photo-1727154085760-134cc942246e?w=600&h=400&fit=crop&q=80', 3, 1],

 // Under Laser & CNC Work (parent_key=4)
 ['Laser Works','laser-works','Custom laser engraving and cutting on various materials','bi-lightning','#F59E0B','https://images.unsplash.com/photo-1615286922420-c6b348ffbd62?w=600&h=400&fit=crop&q=80&crop=left', 4, 1],
 ['CNC Names',  'cnc-names', 'CNC routed name boards and signage',                     'bi-type',      '#7C3AED','https://images.unsplash.com/photo-1524484485831-a92ffc0de03f?w=600&h=400&fit=crop&q=80', 4, 2],
];

// ── Products [child_key(0-18), name, slug, code, price, compare, desc, thumb, trending, bestseller, featured, new, custom] ─
$products = [
 // ID Cards (child 0)
 [0,'PVC Photo ID Card','pvc-photo-id-card','IDC-001',50,80,'Full-colour PVC ID card with photo, name and barcode/QR.','https://images.unsplash.com/photo-1671376354112-6de3d08b97af?w=400&h=400&fit=crop',0,1,0,1,1],
 [0,'Laminated ID Card','laminated-id-card','IDC-002',35,60,'Durable laminated ID card, single or double-side print.','https://images.unsplash.com/photo-1671376354112-6de3d08b97af?w=400&h=400&fit=crop&crop=left',0,0,0,1,1],
 [0,'ID Card + Holder + Lanyard Set','id-card-holder-lanyard','IDC-003',120,180,'Complete ID card package: printed card, hard holder, custom lanyard.','https://images.unsplash.com/photo-1769142726489-6f40b1c575c5?w=400&h=400&fit=crop',1,1,1,1,1],

 // Badges (child 1)
 [1,'Customized Name Badge','customized-name-badge','BADGE-001',80,120,'Pin or clip-back name badge. Ideal for events and offices.','https://images.unsplash.com/photo-1677828140163-2ae7029a6d77?w=400&h=400&fit=crop',0,1,0,1,1],
 [1,'Pin-back Event Badge','pin-back-event-badge','BADGE-002',60,100,'Custom printed pin-back badge — round, oval or rectangular.','https://images.unsplash.com/photo-1677828140163-2ae7029a6d77?w=400&h=400&fit=crop&crop=right',0,0,0,1,1],
 [1,'Metal Engraved Name Badge','metal-engraved-name-badge','BADGE-003',150,200,'Premium engraved metal badge with magnetic or pin back.','https://images.unsplash.com/photo-1677828140163-2ae7029a6d77?w=400&h=400&fit=crop&crop=entropy',0,0,1,1,1],

 // Photo Frames (child 2)
 [2,'4x6 Personalized Wooden Frame','4x6-wooden-photo-frame','FRAME-001',299,449,'Classic 4x6 wooden frame with engraved name or message.','https://images.unsplash.com/photo-1513519245088-0e12902e5a38?w=400&h=400&fit=crop',1,1,1,1,1],
 [2,'5x7 Collage Photo Frame','5x7-collage-photo-frame','FRAME-002',399,599,'5x7 collage frame — holds up to 4 photos plus custom text.','https://images.unsplash.com/photo-1513519245088-0e12902e5a38?w=400&h=400&fit=crop&crop=right',0,1,0,1,1],
 [2,'A4 Personalized Photo Frame','a4-personalized-photo-frame','FRAME-003',499,699,'Large A4 premium frame with personalized text. Multiple finishes.','https://images.unsplash.com/photo-1513519245088-0e12902e5a38?w=400&h=400&fit=crop&crop=entropy',1,0,1,1,1],

 // Mugs (child 3)
 [3,'Ceramic Photo Mug 11oz','ceramic-photo-mug-11oz','MUG-001',299,449,'High-quality 11oz ceramic mug with your photo or design. Dishwasher safe.','https://images.unsplash.com/photo-1514228742587-6b1558fcca3d?w=400&h=400&fit=crop',1,1,1,1,1],
 [3,'Magic Color Changing Mug','magic-color-changing-mug','MUG-002',399,549,'Heat-sensitive mug that reveals your photo when filled with hot liquid.','https://images.unsplash.com/photo-1546548729-375ff057ec22?w=400&h=400&fit=crop',1,1,1,1,1],
 [3,'Heart Handle Photo Mug','heart-handle-photo-mug','MUG-003',349,499,'Charming heart-handle mug with custom photo print.','https://images.unsplash.com/photo-1514228742587-6b1558fcca3d?w=400&h=400&fit=crop&crop=left',0,1,0,1,1],

 // Stamps (child 4)
 [4,'Self-Inking Custom Stamp','self-inking-custom-stamp','STAMP-001',299,499,'Self-inking stamp with logo, signature or address. 10,000+ impressions.','https://images.unsplash.com/photo-1562330094-4a3730591558?w=400&h=400&fit=crop',0,1,1,1,1],
 [4,'Pre-Inked Office Stamp','pre-inked-office-stamp','STAMP-002',349,499,'Crystal-clear pre-inked stamp. Available in blue, red and black.','https://images.unsplash.com/photo-1562330094-4a3730591558?w=400&h=400&fit=crop&crop=right',0,0,0,1,1],
 [4,'Flash Rubber Stamp','flash-rubber-stamp','STAMP-003',199,299,'Affordable flash rubber stamp for addresses and logos.','https://images.unsplash.com/photo-1562330094-4a3730591558?w=400&h=400&fit=crop&crop=entropy',0,0,0,1,1],

 // House Name Plates (child 5)
 [5,'Acrylic LED House Name Plate','acrylic-led-house-name-plate','HNP-001',799,1199,'Illuminated acrylic house name plate with LED backlight. Weather-resistant.','https://images.unsplash.com/photo-1760067538168-40174404f261?w=400&h=400&fit=crop',1,1,1,1,1],
 [5,'Wooden Engraved Name Plate','wooden-engraved-name-plate','HNP-002',599,899,'Laser-engraved wooden house name plate with natural finish.','https://images.unsplash.com/photo-1524484485831-a92ffc0de03f?w=400&h=400&fit=crop',0,1,0,1,1],
 [5,'Marble Finish Name Plate','marble-finish-name-plate','HNP-003',999,1499,'Elegant marble-finish acrylic name plate for home entrances.','https://images.unsplash.com/photo-1760067538168-40174404f261?w=400&h=400&fit=crop&crop=entropy',1,0,1,1,1],

 // Table Top Name Plates (child 6)
 [6,'Acrylic Table Name Plate','acrylic-table-name-plate','TNP-001',399,599,'Double-sided acrylic table name plate. Ideal for offices.','https://images.unsplash.com/photo-1671376354578-3bbc3d0d66d7?w=400&h=400&fit=crop',0,1,1,1,1],
 [6,'Metal Table Name Plate','metal-table-name-plate','TNP-002',499,699,'Brushed stainless steel table name plate. Professional finish.','https://images.unsplash.com/photo-1671376354578-3bbc3d0d66d7?w=400&h=400&fit=crop&crop=right',0,0,0,1,1],
 [6,'Double-Sided Desk Name Plate','double-sided-desk-name-plate','TNP-003',549,799,'Triangular double-sided desk plate, visible from all angles.','https://images.unsplash.com/photo-1671376354578-3bbc3d0d66d7?w=400&h=400&fit=crop&crop=entropy',0,0,0,1,1],

 // School Name Plates (child 7)
 [7,'Classroom Door Name Plate','classroom-door-name-plate','SNP-001',199,299,'Classroom name plate with grade, section and teacher name.','https://images.unsplash.com/photo-1760067538168-40174404f261?w=400&h=400&fit=crop&crop=left',0,1,0,1,1],
 [7,'Teacher Name Plate','teacher-name-plate','SNP-002',249,349,'Personalised teacher name plate for desk or wall.','https://images.unsplash.com/photo-1760067538168-40174404f261?w=400&h=400&fit=crop&crop=right',0,0,0,1,1],

 // Acrylic Photo Frames (child 8)
 [8,'Clear Acrylic A4 Photo Frame','clear-acrylic-a4-photo-frame','APF-001',349,499,'Sleek edge-to-edge clear acrylic A4 frame. Minimalist.','https://images.unsplash.com/photo-1513519245088-0e12902e5a38?w=400&h=400&fit=crop&crop=left',0,1,1,1,1],
 [8,'Floating Acrylic Photo Frame','floating-acrylic-photo-frame','APF-002',449,649,'Photo appears to hover in mid-air. A truly premium gift.','https://images.unsplash.com/photo-1513519245088-0e12902e5a38?w=400&h=400&fit=crop&crop=right',1,1,1,1,1],

 // Foam Photo Frames (child 9)
 [9,'Decorative Foam Photo Frame','decorative-foam-photo-frame','FPF-001',149,249,'Lightweight decorative foam frame for bedroom walls.','https://images.unsplash.com/photo-1546548729-375ff057ec22?w=400&h=400&fit=crop&crop=left',0,0,0,1,1],
 [9,'Kids Foam Photo Frame','kids-foam-photo-frame','FPF-002',99,179,'Fun colourful kids foam frame for school or playroom.','https://images.unsplash.com/photo-1546548729-375ff057ec22?w=400&h=400&fit=crop&crop=entropy',0,0,0,1,1],

 // Caricature Gifts (child 10)
 [10,'Caricature Printed Mug','caricature-printed-mug','CAR-001',399,549,'Send your photo — get a custom caricature on a ceramic mug.','https://images.unsplash.com/photo-1763994679306-8f94ffdcf3f2?w=400&h=400&fit=crop',1,1,1,1,1],
 [10,'Caricature Photo Frame','caricature-photo-frame','CAR-002',499,699,'Personalized caricature printed and framed. One-of-a-kind gift.','https://images.unsplash.com/photo-1763994679306-8f94ffdcf3f2?w=400&h=400&fit=crop&crop=right',1,0,1,1,1],

 // Acrylic Mementos (child 11)
 [11,'Custom Acrylic Award','custom-acrylic-award','MEM-001',699,999,'Crystal-clear acrylic award with custom engraving.','https://images.unsplash.com/photo-1567427018141-0584cfcbf1b8?w=400&h=400&fit=crop',0,1,1,1,1],
 [11,'Personalized Crystal Memento','personalized-crystal-memento','MEM-002',849,1199,'Crystal-look acrylic memento with photo laser-engraved inside.','https://images.unsplash.com/photo-1527871369852-eb58cb2b54e2?w=400&h=400&fit=crop',1,1,1,1,1],

 // LED Photo Frames (child 12)
 [12,'Glowing LED Photo Frame','glowing-led-photo-frame','LED-001',799,1199,'Warm-glow LED backlit photo frame for magical ambience.','https://images.unsplash.com/photo-1535079085034-f44d7e20545e?w=400&h=400&fit=crop',1,1,1,1,1],
 [12,'RGB LED Illuminated Frame','rgb-led-illuminated-frame','LED-002',999,1499,'Multi-color RGB LED frame with remote — 16 colors and effects.','https://images.unsplash.com/photo-1573804633927-bfcbcd909acd?w=400&h=400&fit=crop',1,1,1,1,1],

 // School Labels (child 13)
 [13,'Book Name Label Sheet (30 pcs)','book-name-label-sheet-30pcs','SL-001',99,149,'30 custom-printed waterproof book name labels.','https://images.unsplash.com/photo-1671376354578-3bbc3d0d66d7?w=400&h=400&fit=crop&crop=left',0,1,0,1,1],
 [13,'Stationery Label Set','stationery-label-set','SL-002',149,199,'Complete set — book, bottle, bag and tiffin box labels.','https://images.unsplash.com/photo-1671376354578-3bbc3d0d66d7?w=400&h=400&fit=crop&crop=right',1,1,1,1,1],

 // Exam Boards (child 14)
 [14,'Wooden Exam Writing Board','wooden-exam-writing-board','EB-001',149,249,'Sturdy wooden exam board with smooth surface.','https://images.unsplash.com/photo-1506784693919-ef06d93c28d2?w=400&h=400&fit=crop',0,1,0,1,1],
 [14,'Premium Exam Board with Clip','premium-exam-board-with-clip','EB-002',199,299,'Premium board with metal clip and rubber grip.','https://images.unsplash.com/photo-1506784693919-ef06d93c28d2?w=400&h=400&fit=crop&crop=right',0,0,1,1,1],

 // Logo LED Boards (child 15)
 [15,'Custom LED Logo Board','custom-led-logo-board','LLB-001',1499,1999,'Eye-catching LED logo board for shops and events.','https://images.unsplash.com/photo-1573804633927-bfcbcd909acd?w=400&h=400&fit=crop',1,1,1,1,1],
 [15,'Round LED Name Board','round-led-name-board','LLB-002',999,1499,'Circular LED board with custom name or logo cutout.','https://images.unsplash.com/photo-1535079085034-f44d7e20545e?w=400&h=400&fit=crop&crop=right',1,0,1,1,1],

 // Key Chains (child 16)
 [16,'Photo Keychain (Acrylic)','photo-keychain-acrylic','KC-001',149,249,'Clear acrylic keychain with your photo and custom text.','https://images.unsplash.com/photo-1727154085760-134cc942246e?w=400&h=400&fit=crop',1,1,1,1,1],
 [16,'Metal Name Keychain','metal-name-keychain','KC-002',199,299,'Engraved stainless steel keychain with custom name.','https://images.unsplash.com/photo-1558618666-fcd25c85cd64?w=400&h=400&fit=crop',1,1,1,1,1],
 [16,'Double-Side Photo Keychain','double-side-photo-keychain','KC-003',199,299,'Two different photos, one on each side.','https://images.unsplash.com/photo-1727154085760-134cc942246e?w=400&h=400&fit=crop&crop=right',0,0,0,1,1],

 // Laser Works (child 17)
 [17,'Laser Cut Wooden Name Sign','laser-cut-wooden-name-sign','LW-001',449,649,'Custom laser-cut wooden name sign for home decor.','https://images.unsplash.com/photo-1615286922420-c6b348ffbd62?w=400&h=400&fit=crop',1,1,1,1,1],
 [17,'Laser Photo Engraving on Wood','laser-photo-engraving-wood','LW-002',599,849,'Your photo laser-engraved onto natural wood.','https://images.unsplash.com/photo-1524484485831-a92ffc0de03f?w=400&h=400&fit=crop',1,0,1,1,1],

 // CNC Names (child 18)
 [18,'3D CNC Router Name Board','3d-cnc-router-name-board','CNC-001',799,1199,'3D relief CNC-routed name board in MDF or wood.','https://images.unsplash.com/photo-1524484485831-a92ffc0de03f?w=400&h=400&fit=crop&crop=right',1,1,1,1,1],
 [18,'CNC Cut Acrylic Letters','cnc-cut-acrylic-letters','CNC-002',599,899,'Individual CNC-cut acrylic letters — any font, any colour.','https://images.unsplash.com/photo-1615286922420-c6b348ffbd62?w=400&h=400&fit=crop&crop=right',0,1,0,1,1],
];

try {
    $pdo = db();
    $driver = dbDriver();
    $pdo->beginTransaction();

    // ── 1. Clear existing data ────────────────────────────────────────────────
    if ($driver === 'mysql') {
        $pdo->exec('SET FOREIGN_KEY_CHECKS=0');
        $pdo->exec('TRUNCATE TABLE products');
        $pdo->exec('TRUNCATE TABLE categories');
        $pdo->exec('SET FOREIGN_KEY_CHECKS=1');
        // Add parent_id column if not exists
        $cols = $pdo->query("SHOW COLUMNS FROM categories LIKE 'parent_id'")->fetchAll();
        if (empty($cols)) {
            $pdo->exec('ALTER TABLE categories ADD COLUMN parent_id INT UNSIGNED DEFAULT NULL AFTER id');
        }
    } else {
        $pdo->exec('DELETE FROM products');
        $pdo->exec('DELETE FROM categories');
        $pdo->exec("DELETE FROM sqlite_sequence WHERE name IN ('categories','products')");
        // Add parent_id column for SQLite if not exists
        try { $pdo->exec('ALTER TABLE categories ADD COLUMN parent_id INTEGER DEFAULT NULL'); } catch (\Throwable $e) { /* already exists */ }
    }

    // ── 2. Insert parent categories ──────────────────────────────────────────
    $catStmt = $pdo->prepare(
        'INSERT INTO categories (name,slug,description,icon,color,image,parent_id,display_order,is_active) VALUES (?,?,?,?,?,?,?,?,1)'
    );
    $parentIds = [];
    foreach ($parents as $c) {
        $catStmt->execute([$c[0],$c[1],$c[2],$c[3],$c[4],$c[5],$c[6],$c[7]]);
        $parentIds[] = (int)$pdo->lastInsertId();
    }

    // ── 3. Insert sub-categories ─────────────────────────────────────────────
    $childIds = [];
    foreach ($children as $c) {
        $catStmt->execute([$c[0],$c[1],$c[2],$c[3],$c[4],$c[5],$parentIds[$c[6]],$c[7]]);
        $childIds[] = (int)$pdo->lastInsertId();
    }

    // ── 4. Insert products ───────────────────────────────────────────────────
    $prodStmt = $pdo->prepare(
        'INSERT INTO products (category_id,name,slug,code,price,compare_price,description,thumbnail,
         is_trending,is_best_seller,is_featured,is_new_arrival,is_customizable,is_active,stock_qty)
         VALUES (?,?,?,?,?,?,?,?,?,?,?,?,?,1,100)'
    );
    foreach ($products as $p) {
        $catId = $childIds[$p[0]];
        $prodStmt->execute([$catId,$p[1],$p[2],$p[3],$p[4],$p[5],$p[6],$p[7],$p[8],$p[9],$p[10],$p[11],$p[12]]);
    }

    $pdo->commit();

    echo '<div style="font-family:sans-serif;padding:2rem;max-width:640px;margin:2rem auto;background:#f0fdf4;border:1px solid #bbf7d0;border-radius:12px">
        <h2 style="color:#16a34a;margin-top:0">✅ Migration Complete</h2>
        <p><strong>' . count($parents) . ' parent categories</strong>, <strong>' . count($children) . ' sub-categories</strong>, <strong>' . count($products) . ' products</strong> inserted into <strong>' . $driver . '</strong>.</p>
        <p style="font-size:.9rem;color:#555">Parent category IDs: ' . implode(', ', $parentIds) . '<br>Sub-category IDs: ' . implode(', ', $childIds) . '</p>
        <div style="margin-top:1.5rem;display:flex;gap:.75rem;flex-wrap:wrap">
          <a href="index.php" style="background:#7C3AED;color:#fff;padding:.5rem 1.25rem;border-radius:50px;text-decoration:none;font-weight:600">🏠 Home</a>
          <a href="categories.php" style="background:#FF4DA6;color:#fff;padding:.5rem 1.25rem;border-radius:50px;text-decoration:none;font-weight:600">📂 Categories</a>
          <a href="products.php" style="background:#2563EB;color:#fff;padding:.5rem 1.25rem;border-radius:50px;text-decoration:none;font-weight:600">🛍 Products</a>
        </div>
    </div>';
    unlink(__FILE__);

} catch (Exception $e) {
    if (isset($pdo) && $pdo->inTransaction()) $pdo->rollBack();
    echo '<div style="font-family:sans-serif;padding:2rem;background:#fef2f2;border:1px solid #fca5a5;border-radius:12px;margin:2rem auto;max-width:640px">
        <h2 style="color:#dc2626;margin-top:0">❌ Migration Failed</h2>
        <p>' . htmlspecialchars($e->getMessage()) . '</p>
    </div>';
}
