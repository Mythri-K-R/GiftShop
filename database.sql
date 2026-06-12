-- ============================================================
-- Ratna Graphix Gift Shop — MySQL Database Schema
-- ============================================================
SET NAMES utf8mb4;
SET time_zone = '+00:00';

CREATE DATABASE IF NOT EXISTS `giftshop` CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci;
USE `giftshop`;

-- ============================================================
-- TABLE: admins
-- ============================================================
CREATE TABLE IF NOT EXISTS `admins` (
  `id`         INT UNSIGNED AUTO_INCREMENT PRIMARY KEY,
  `name`       VARCHAR(100) NOT NULL,
  `email`      VARCHAR(150) NOT NULL UNIQUE,
  `password`   VARCHAR(255) NOT NULL,
  `role`       ENUM('super_admin','admin') DEFAULT 'admin',
  `avatar`     VARCHAR(255) DEFAULT NULL,
  `last_login` DATETIME DEFAULT NULL,
  `is_active`  TINYINT(1) DEFAULT 1,
  `created_at` TIMESTAMP DEFAULT CURRENT_TIMESTAMP
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4;

INSERT IGNORE INTO `admins` (`name`,`email`,`password`,`role`) VALUES
('Ratna Admin','admin@ratnagraphix.com','$2y$12$LKS6pJAE.HlX2vzZ9lVB4.3QwNbA1mQSBVr5XvJPW5K6YNLzr1pIi','super_admin');
-- Password: Ratna@2026

-- ============================================================
-- TABLE: settings
-- ============================================================
CREATE TABLE IF NOT EXISTS `settings` (
  `id`          INT UNSIGNED AUTO_INCREMENT PRIMARY KEY,
  `setting_key` VARCHAR(100) NOT NULL UNIQUE,
  `setting_val` TEXT DEFAULT NULL,
  `updated_at`  TIMESTAMP DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4;

INSERT IGNORE INTO `settings` (`setting_key`,`setting_val`) VALUES
('shop_name','Ratna Graphix'),
('shop_tagline','Your Premium Gift Destination'),
('shop_email','ratnagraphix@gmail.com'),
('shop_phone','+91 98765 43210'),
('shop_whatsapp','919876543210'),
('shop_address','Shop No. 12, Gift Street, Bangalore, Karnataka - 560001'),
('shop_logo','assets/img/logo.svg'),
('shop_favicon','assets/img/favicon.ico'),
('instagram_url','https://instagram.com/ratnagraphix'),
('facebook_url','https://facebook.com/ratnagraphix'),
('youtube_url','https://youtube.com/@ratnagraphix'),
('google_analytics',''),
('meta_title','Ratna Graphix — Premium Customized Gifts'),
('meta_description','Browse our exclusive collection of personalized gifts, photo mugs, frames, keychains, LED lamps, and more. Same day preparation available.'),
('catalogue_cover_image',''),
('hero_overlay_color','rgba(124,58,237,0.55)');

-- ============================================================
-- TABLE: categories
-- ============================================================
CREATE TABLE IF NOT EXISTS `categories` (
  `id`            INT UNSIGNED AUTO_INCREMENT PRIMARY KEY,
  `name`          VARCHAR(150) NOT NULL,
  `slug`          VARCHAR(160) NOT NULL UNIQUE,
  `description`   TEXT DEFAULT NULL,
  `image`         VARCHAR(255) DEFAULT NULL,
  `icon`          VARCHAR(100) DEFAULT NULL,
  `color`         VARCHAR(20) DEFAULT '#7C3AED',
  `display_order` INT DEFAULT 0,
  `is_active`     TINYINT(1) DEFAULT 1,
  `created_at`    TIMESTAMP DEFAULT CURRENT_TIMESTAMP
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4;

INSERT IGNORE INTO `categories` (`name`,`slug`,`description`,`image`,`icon`,`color`,`display_order`) VALUES
('Photo Mugs','photo-mugs','Customize your favorite memories on premium quality mugs. Perfect for gifting on birthdays, anniversaries, and festivals.','assets/img/Mugs pictures/0KrJ7yYpm_cNyf5yJOQMFmYlSC6E7YA-zwRmi_A7_YN-UKDCf8RkYZRtPPgCqlxqEfkhdaVi3jX33-b5YrCg6egRS1Ywtji837z-q9oXRjJQRzucGlexPqEVi6WfwvKkr0JEnBMwMr1HuCTr8JXGvYzhXxlr-rIc9nzZwKVo9ItqS5dC5bL4uroTQa7v-vec.jpg','bi-cup-hot','#FF4DA6',1),
('Photo Frames','photo-frames','Beautiful personalized frames for your treasured memories. Available in wooden, acrylic, and metal finishes.','assets/img/frame pictures/-N6V7KKcL-o4Wd1x-x6PctFFQdsz3OCvCWJgchvUww8O_LfRIl2YPTUO3o3KDNju9y7RItsLHEuSPGECIHNwbgTmp877IMWm6jNDSyBtsNzWhfCDVYDew19ZKWupuSov5qkYNklpGaQUJemo42cIGSKcHCg4eb-KZ6JQKuksErGQfwzkbeP7JgQXNlKOnwsh.jpg','bi-image','#7C3AED',2),
('Keychains','keychains','Pocket-sized personalized keychains with photos, names, and custom text. Great return gifts.','assets/img/key chains/kc1.jpg','bi-key','#2563EB',3),
('LED Lamps','led-lamps','Stunning LED night lamps with custom designs. Creates a beautiful warm glow in any room.','https://images.unsplash.com/photo-1558618666-fcd25c85cd64?w=400&h=400&fit=crop','bi-lightbulb','#F59E0B',4),
('Printed T-Shirts','printed-t-shirts','High-quality custom printed t-shirts with your photos, names, and artwork. Ideal for events and gifts.','https://images.unsplash.com/photo-1521572163474-6864f9cf17ab?w=400&h=400&fit=crop','bi-bag','#10B981',5),
('Cushions','cushions','Soft printed cushions with personalized photos and messages. Perfect home decor gifts.','https://images.unsplash.com/photo-1584100936595-c0654b55a2e2?w=400&h=400&fit=crop','bi-house-heart','#EF4444',6),
('Water Bottles','water-bottles','Personalized stainless steel and plastic water bottles with custom prints. Stay hydrated in style.','https://images.unsplash.com/photo-1602143407151-7111542de6e8?w=400&h=400&fit=crop','bi-droplet','#06B6D4',7),
('Corporate Gifts','corporate-gifts','Premium branded corporate gifting solutions for businesses. Bulk orders with custom branding.','https://images.unsplash.com/photo-1549465220-1a8b9238cd48?w=400&h=400&fit=crop','bi-briefcase','#8B5CF6',8),
('Wooden Gifts','wooden-gifts','Elegant engraved wooden gifts including name boards, photo tiles, and desk organizers.','https://images.unsplash.com/photo-1524484485831-a92ffc0de03f?w=400&h=400&fit=crop','bi-tree','#92400E',9),
('Festival Gifts','festival-gifts','Special gift sets for Diwali, Christmas, Eid, and all major festivals. Beautifully packaged.','https://images.unsplash.com/photo-1543362906-acfc16c67564?w=400&h=400&fit=crop','bi-star','#D97706',10),
('Birthday Gifts','birthday-gifts','Make every birthday unforgettable with our exclusive personalized birthday gift collection.','https://images.unsplash.com/photo-1558636508-e0db3814bd1d?w=400&h=400&fit=crop','bi-balloon','#EC4899',11),
('Wedding Gifts','wedding-gifts','Commemorate the most special day with elegant personalized wedding gifts and sets.','https://images.unsplash.com/photo-1519741497674-611481863552?w=400&h=400&fit=crop','bi-heart','#BE185D',12),
('Photo Calendars','photo-calendars','Custom photo calendars to cherish memories all year long. Available in desk and wall formats.','https://images.unsplash.com/photo-1506784693919-ef06d93c28d2?w=400&h=400&fit=crop','bi-calendar','#0EA5E9',13),
('Trophies & Awards','trophies-awards','Custom trophies, plaques, and awards for sports events, corporate recognition, and achievements.','https://images.unsplash.com/photo-1567427018141-0584cfcbf1b8?w=400&h=400&fit=crop','bi-trophy','#CA8A04',14),
('Photo Canvas','photo-canvas','Large format canvas prints to transform your photos into gallery-quality artwork.','https://images.unsplash.com/photo-1513519245088-0e12902e5a38?w=400&h=400&fit=crop','bi-easel','#7C3AED',15),
('Exam Boards','exam-boards','Personalized wooden exam boards.','assets/img/exam board/ep1.jpg','bi-clipboard','#10B981',16),
('School Labels','school-labels','Custom printed school labels for kids.','assets/img/school labels/sl1.jpg','bi-tags','#F59E0B',17);

-- ============================================================
-- TABLE: products
-- ============================================================
CREATE TABLE IF NOT EXISTS `products` (
  `id`              INT UNSIGNED AUTO_INCREMENT PRIMARY KEY,
  `category_id`     INT UNSIGNED NOT NULL,
  `name`            VARCHAR(200) NOT NULL,
  `slug`            VARCHAR(210) NOT NULL UNIQUE,
  `code`            VARCHAR(50) NOT NULL UNIQUE,
  `price`           DECIMAL(10,2) NOT NULL DEFAULT 0.00,
  `compare_price`   DECIMAL(10,2) DEFAULT NULL,
  `description`     TEXT DEFAULT NULL,
  `features`        TEXT DEFAULT NULL,
  `material`        VARCHAR(200) DEFAULT NULL,
  `dimensions`      VARCHAR(200) DEFAULT NULL,
  `weight`          VARCHAR(100) DEFAULT NULL,
  `colors`          TEXT DEFAULT NULL,
  `sizes`           TEXT DEFAULT NULL,
  `tags`            TEXT DEFAULT NULL,
  `stock_qty`       INT DEFAULT 100,
  `is_trending`     TINYINT(1) DEFAULT 0,
  `is_best_seller`  TINYINT(1) DEFAULT 0,
  `is_featured`     TINYINT(1) DEFAULT 0,
  `is_new_arrival`  TINYINT(1) DEFAULT 1,
  `is_recommended`  TINYINT(1) DEFAULT 0,
  `is_festival`     TINYINT(1) DEFAULT 0,
  `is_corporate`    TINYINT(1) DEFAULT 0,
  `is_customizable` TINYINT(1) DEFAULT 1,
  `is_active`       TINYINT(1) DEFAULT 1,
  `view_count`      INT DEFAULT 0,
  `thumbnail`       VARCHAR(255) DEFAULT NULL,
  `meta_title`      VARCHAR(200) DEFAULT NULL,
  `meta_desc`       TEXT DEFAULT NULL,
  `created_at`      TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
  `updated_at`      TIMESTAMP DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP,
  FOREIGN KEY (`category_id`) REFERENCES `categories`(`id`) ON DELETE CASCADE
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4;

-- Products for Photo Mugs (category_id=1)
INSERT IGNORE INTO `products` (`category_id`,`name`,`slug`,`code`,`price`,`compare_price`,`description`,`features`,`material`,`dimensions`,`colors`,`tags`,`is_trending`,`is_best_seller`,`is_featured`,`is_new_arrival`,`is_customizable`,`thumbnail`) VALUES
(1,'Magic Color Changing Mug','magic-color-changing-mug','MUG-001',399.00,599.00,'Experience the magic! This mug changes its design when filled with hot liquid. Perfect for gifting loved ones with a surprise reveal.','Color changes with heat|11oz ceramic mug|Microwave safe|Dishwasher safe|Custom photo/text','Ceramic','Height: 9.5cm, Diameter: 8cm','White/Black','mug,magic,color changing,photo,gift',1,1,1,0,1,'https://images.unsplash.com/photo-1514228742587-6b1558fcca3d?w=400&h=400&fit=crop'),
(1,'Classic White Photo Mug','classic-white-photo-mug','MUG-002',249.00,399.00,'Premium quality white ceramic mug with your favorite photo or custom design. A timeless gift for any occasion.','11oz ceramic|Full wraparound print|Dishwasher safe|Food safe inks|Same day preparation','Ceramic','Height: 9.5cm, Diameter: 8cm','White','mug,white,photo,classic,gift',0,1,0,0,1,'assets/img/Mugs pictures/6e720qzIDZJoEYaNA_naaHPvcqsW1bT0jLPMacivSMCnZPv54S3fBJe3DGyWL-3hFac5ZtVZrhpwRG19sEOTVr3giaBPSfIBApWWHb5NDv0w96f8R7f38IHHfk__WUtkL4de2jVbt95VitfUQYK4zr-tuGsvDHnENyrpuYVJKr-WCVUXZMyhUaJae0gZF_DP.jpg'),
(1,'Couple Mug Set','couple-mug-set','MUG-003',699.00,999.00,'Beautiful matching mug set for couples. Comes in a premium gift box with customized names and a special message.','Set of 2 mugs|Gift box included|Custom names & message|Anniversary special|Premium finish','Ceramic','Height: 9.5cm, Diameter: 8cm','White/Black,Red/Pink','mug,couple,set,anniversary,love',1,1,1,0,1,'assets/img/Mugs pictures/7R9T8eyTQPxEU0T7ItD7x56BqpzqoheYEMs25Gc2aljdxCCOP_VCd5pMn8y3RxM8MiwUnxIJ8vPhhei8J0dxj-PLg_GmdFGHLzTKvetm_FC_9l36eM2HoRKcIPRz_WM-VW3qkVKZfWI2WH06KwEX_hysFVzOdtoBOuEbTxwkOTMyLkc3Gidkgn-wHEPZYvcj.jpg'),
(1,'Black Inner Photo Mug','black-inner-photo-mug','MUG-004',349.00,499.00,'Stylish mug with a black interior coating and your custom design on the outside. A premium look for everyday use.','Black interior|11oz capacity|Premium coating|UV print quality','Ceramic','Height: 9.5cm, Diameter: 8cm','Black Inside','mug,black,photo,premium,stylish',0,0,0,1,1,'assets/img/Mugs pictures/AIlT1JRP9Q06qTtt1QqYO-yAoSu4YKr2rd2jTMEBy7Pn0y4gIQY3hZ3vuPrY4cq3uuRQaLfHvM8Q_tDtX4F3Ev-JxkKwfcFaiRVZfZin2L1_gYmbQ2nwqguePSZZZYQAwK7n3k1ELipJZ4iKPj5q_wCZbjIAXuczK7RoujlvRPFpnXwiyKne8sL3nhwDOmm2.jpg'),
(1,'Corporate Name Mug','corporate-name-mug','MUG-005',299.00,449.00,'Perfect for corporate gifting. Add your company logo, employee name, and a personalized message.','Company logo print|Employee name|Custom message|Bulk order discounts available|Premium quality','Ceramic','Height: 9.5cm, Diameter: 8cm','White','mug,corporate,name,office,logo',0,0,0,0,1,'assets/img/Mugs pictures/AbK5u8Mc0BAxwW2ycCn0vJ-sN5XxP-XmIH_Taf6YDZ9Vf0TSLYtRcbz2eVlBFI_-eev39wbK54OvBGN2HHsEXAtQrpXy5Q6s9_BqYmf2Pf0BPeNPEuuEtE6uf0yrXOHgGlBgnIFdCdCUoSIgM6d-qn0904_smB3Ml-_5L_TM8O4I_LOTe5WctvfwowyENCz6.jpg');

-- Products for Photo Frames (category_id=2)
INSERT IGNORE INTO `products` (`category_id`,`name`,`slug`,`code`,`price`,`compare_price`,`description`,`features`,`material`,`dimensions`,`colors`,`tags`,`is_trending`,`is_best_seller`,`is_featured`,`is_new_arrival`,`is_customizable`,`thumbnail`) VALUES
(2,'Collage Photo Frame','collage-photo-frame','FRM-001',549.00,799.00,'Beautiful collage frame to display multiple cherished memories. Available in 6, 9, and 12 photo formats.','Multiple photo slots|Acrylic glass front|Wall mount ready|Custom text option|Gift box packing','Wood + Acrylic','12x16 inches, 6-12 photo slots',NULL,'frame,collage,photo,wall,memory',1,1,1,0,1,'https://images.unsplash.com/photo-1513519245088-0e12902e5a38?w=400&h=400&fit=crop'),
(2,'Digital LED Photo Frame','digital-led-photo-frame','FRM-002',1299.00,1799.00,'Modern digital photo frame with LED lighting and USB connectivity. Display a slideshow of your memories.','LED lighting|USB/SD card support|Slideshow mode|Remote control|Multiple display modes','Plastic + LED','"10-inch IPS display"',NULL,'frame,digital,LED,slideshow,smart',1,0,1,1,0,'assets/img/frame pictures/3G_w3VBmW5Pzo5RkPDoBDiaQx1hhh7lXZa5k8bMBxErYZkUEXbcVaQSuXqBBVVUZ-dyRH6_3Gui8JJW6QENyF7xu3MEuOcbeoucOHPSTB3881KRjDdBhGirV76VByAXbmaCEBuNofvw4Ms6nkluLEMEGmrJDTa3SLe6C-x21SrLcwuBIvA-b3F5goNTB6lHa.jpg'),
(2,'Wooden Rustic Frame','wooden-rustic-frame','FRM-003',449.00,649.00,'Charming rustic wooden frame with a warm, natural finish. Engraved with custom text for a personal touch.','Solid wood|Laser engraved|Hanging + standing options|Multiple sizes|Natural finish','Solid Wood','4x6, 5x7, 8x10 inches','Natural Wood,Walnut,Mahogany','frame,wood,rustic,engraved,natural',0,1,0,0,1,'assets/img/frame pictures/7aR2mGFe51EXunXnKOMvdAaEgwKUqII8Wbld4hphGIzAcSE5Z1xAhNDlXflevwlk6ap7DbkGNuK2RaQsAAlCB9GZx0H3tLHwcjcHGGqBxnSTDtKI7ED211euN7aLo2MPDMCeO3gfH5nii7YEUnQW2-KnpmR7--3lJOiDFp1d52GRzTIXwdszDCMOwAR-BRWq.jpg'),
(2,'Acrylic Block Frame','acrylic-block-frame','FRM-004',699.00,999.00,'Premium acrylic block that floats your photo with crystal clarity. No frame edges — just pure image.','Crystal clear acrylic|UV printed|Desktop standing|Modern minimalist design|Various sizes','Acrylic','4x6, 5x7, 6x8 inches','Crystal Clear','frame,acrylic,block,modern,minimalist',0,0,1,1,1,'assets/img/frame pictures/8A0qVLVlA5VIXyoVQQFOni45JxN8p5l3QsV-SdY37jq3I-s7hI-CMfpFPI7x7y1KkcqD5Je4jj2MjajXMaxzLpB_zxCuKEtibaZMP9Zunapxn-lH1w6LKB5kILLWBdK2i8XAvPJxbvLzYBaPsskTzGYRfjuk4kFzKIcHbrNlYKvRU_n5aW3yOqaj-6y8KJUJ.jpg'),
(2,'Anniversary Photo Frame','anniversary-photo-frame','FRM-005',599.00,849.00,'Specially designed anniversary frame with romantic themes, couple names, and wedding date.','Couple names engraved|Wedding date|Gold metallic finish|Velvet backing|Gift box included','Metal + Wood','8x10 inches','Gold,Silver,Rose Gold','frame,anniversary,couple,wedding,romantic',1,0,1,0,1,'assets/img/frame pictures/8cJpgOHFIlekHY5ScfVKyFOUUyy95Kj-dOJT8nC7Nm3jYqbdiuaqDpbxGgjMVOCaBasz5sNHH98PDcFCT0h_8z2G5jliDaXwlOsTE1mswZ30RJdric9W_PEPfxTc_Hx9aZO6l4nWVb2QA_3wk960mJcL32XOEeTS6DHPjvfhTb5Nv2ZEKEFXh1ufI2nr-udG.jpg');

-- Products for Keychains (category_id=3)
INSERT IGNORE INTO `products` (`category_id`,`name`,`slug`,`code`,`price`,`compare_price`,`description`,`features`,`material`,`dimensions`,`colors`,`tags`,`is_trending`,`is_best_seller`,`is_featured`,`is_new_arrival`,`is_customizable`,`thumbnail`) VALUES
(3,'Photo Acrylic Keychain','photo-acrylic-keychain','KEY-001',149.00,249.00,'Custom photo keychain in premium acrylic. Crystal clear with UV-printed images. Perfect return gift.','UV printed photo|Premium acrylic|Metal ring|Scratch resistant|Any shape available','Acrylic + Metal','5x4 cm approx',NULL,'keychain,photo,acrylic,return gift,custom',1,1,1,0,1,'https://images.unsplash.com/photo-1558618666-fcd25c85cd64?w=400&h=400&fit=crop'),
(3,'Wooden Name Keychain','wooden-name-keychain','KEY-002',99.00,179.00,'Laser engraved wooden keychain with your name or initials. Eco-friendly and stylish.','Laser engraved|Natural wood|Custom name/text|Eco-friendly|Natural finish','Wood + Metal','6x3 cm approx','Natural,Dark Wood','keychain,wood,name,laser,eco',0,1,0,0,1,'assets/img/key chains/kc2.jpg'),
(3,'Metal Custom Keychain','metal-custom-keychain','KEY-003',199.00,299.00,'Premium stainless steel keychain with custom engraving. Durable, rust-free, and elegant.','Stainless steel|Laser engraved|Anti-rust coating|Various shapes|Custom text/logo','Stainless Steel','5x4 cm approx','Silver,Gold,Black','keychain,metal,steel,custom,premium',0,0,1,1,1,'assets/img/key chains/kc3.jpg'),
(3,'Heart Shaped Keychain Pair','heart-shaped-keychain-pair','KEY-004',299.00,449.00,'Matching heart-shaped keychain pair for couples. Two halves that fit together perfectly.','Matching pair|Heart shape|Custom names|Gift packaged|Silver finish','Zinc Alloy','4x4 cm each','Silver,Gold','keychain,heart,couple,pair,love',1,0,1,0,1,'assets/img/key chains/kc4.jpg');

-- Products for LED Lamps (category_id=4)
INSERT IGNORE INTO `products` (`category_id`,`name`,`slug`,`code`,`price`,`compare_price`,`description`,`features`,`material`,`dimensions`,`colors`,`tags`,`is_trending`,`is_best_seller`,`is_featured`,`is_new_arrival`,`is_customizable`,`thumbnail`) VALUES
(4,'3D Illusion LED Lamp','3d-illusion-led-lamp','LED-001',799.00,1199.00,'Stunning 3D illusion LED night lamp with custom design. Creates a breathtaking optical illusion effect.','3D illusion effect|7 color RGB|Touch control|USB powered|Custom design etched','Acrylic + ABS Base','15cm x 15cm x 3cm','16 RGB Colors','led,lamp,3d,illusion,nightlight',1,1,1,0,1,'assets/img/led photo frmes/lp1.jpg'),
(4,'Photo Engraved Crystal Lamp','photo-engraved-crystal-lamp','LED-002',1299.00,1799.00,'Premium crystal LED lamp with your photo laser-engraved inside. A truly magical gift.','Photo inside crystal|Multi-color LED base|Remote control|Wooden base|Gift box','Crystal + Wood Base','8x8x12 cm','16 RGB Colors','led,crystal,photo,lamp,engraved',1,0,1,1,1,'assets/img/led photo frmes/lp2.jpg'),
(4,'Name LED Lamp','name-led-lamp','LED-003',599.00,899.00,'Custom name LED neon-style lamp perfect for room decor and gifting. Any name or short text.','Custom name/text|Warm white LED|USB powered|Wall mountable|Acrylic cut','Acrylic + LED','Custom size','Warm White,RGB','led,name,neon,lamp,decor',0,1,0,0,1,'assets/img/led photo frmes/lp3.jpg');

-- Products for T-Shirts (category_id=5)
INSERT IGNORE INTO `products` (`category_id`,`name`,`slug`,`code`,`price`,`compare_price`,`description`,`features`,`material`,`dimensions`,`colors`,`sizes`,`tags`,`is_trending`,`is_best_seller`,`is_featured`,`is_new_arrival`,`is_customizable`,`thumbnail`) VALUES
(5,'Custom Photo T-Shirt','custom-photo-t-shirt','TSH-001',499.00,799.00,'High quality 100% cotton T-shirt with your custom photo or design. Vibrant colors that last.','100% cotton|Sublimation print|Vibrant colors|Wash resistant|Any design','Cotton','Standard t-shirt','White,Black,Grey,Navy,Red,Yellow','XS,S,M,L,XL,XXL,XXXL','tshirt,photo,custom,cotton,print',1,1,1,0,1,'https://images.unsplash.com/photo-1521572163474-6864f9cf17ab?w=400&h=400&fit=crop'),
(5,'Couple T-Shirt Set','couple-t-shirt-set','TSH-002',999.00,1499.00,'Matching couple T-shirt set with customized couple designs. Perfect for anniversaries and date nights.','Set of 2|Custom couple design|Premium cotton|Color coordinated|Gift packing','Premium Cotton','Standard t-shirt','White/Black,Red/Pink,Blue/Pink','S,M,L,XL,XXL','tshirt,couple,set,matching,love',1,0,1,0,1,'https://images.unsplash.com/photo-1503342452485-86b5a2e66b3e?w=400&h=400&fit=crop'),
(5,'Family T-Shirt Set','family-t-shirt-set','TSH-003',1999.00,2999.00,'Customized family T-shirt set. Include every family member with custom names and a family design.','Custom family design|All sizes available|Name on each shirt|Premium quality|Group discounts','Premium Cotton','Standard t-shirt','White,Sky Blue,Yellow','All sizes','tshirt,family,set,custom,group',0,0,1,1,1,'https://images.unsplash.com/photo-1529636562136-ab39a6cf3f6b?w=400&h=400&fit=crop'),
(5,'Corporate Event T-Shirt','corporate-event-t-shirt','TSH-004',349.00,549.00,'Bulk order corporate event T-shirts with company logo and event branding. Discounts on bulk orders.','Company logo|Event branding|Multiple colors|Bulk discounts|Fast delivery','Cotton-Polyester','Standard t-shirt','White,Black,Navy,Grey','S,M,L,XL,XXL','tshirt,corporate,event,logo,bulk',0,1,0,0,1,'https://images.unsplash.com/photo-1562157873-818bc0726f68?w=400&h=400&fit=crop');

-- Products for Cushions (category_id=6)
INSERT IGNORE INTO `products` (`category_id`,`name`,`slug`,`code`,`price`,`compare_price`,`description`,`features`,`material`,`dimensions`,`colors`,`tags`,`is_trending`,`is_best_seller`,`is_featured`,`is_new_arrival`,`is_customizable`,`thumbnail`) VALUES
(6,'Custom Photo Cushion','custom-photo-cushion','CSH-001',599.00,899.00,'Soft cushion with your favorite photo printed on it. Perfect for gifting and home decor.','HD photo print|Super soft filling|12x12 inch|Removable cover|Vibrant colors','Polyester Cover, PP Cotton Fill','12x12 inches (30x30 cm)',NULL,'cushion,photo,soft,home,decor',1,1,1,0,1,'https://images.unsplash.com/photo-1584100936595-c0654b55a2e2?w=400&h=400&fit=crop'),
(6,'Satin Finish Cushion','satin-finish-cushion','CSH-002',699.00,999.00,'Luxurious satin finish photo cushion with a premium gloss look. A touch of luxury in every gift.','Satin fabric|Glossy finish|Premium filling|14x14 inch|Zipper cover','Satin + PP Cotton','14x14 inches (36x36 cm)','Various','cushion,satin,luxury,photo,premium',0,0,1,1,1,'https://images.unsplash.com/photo-1555041469-a586c61ea9bc?w=400&h=400&fit=crop'),
(6,'Heart Shaped Cushion','heart-shaped-cushion','CSH-003',499.00,749.00,'Adorable heart-shaped cushion with custom photo. The ultimate romantic gift.','Heart shape|Custom photo|Soft filling|Various sizes|Gift packing','Polyester + PP Cotton','30x30 cm approx','Pink,Red,White','cushion,heart,love,romantic,photo',1,0,1,0,1,'https://images.unsplash.com/photo-1584100936595-c0654b55a2e2?w=400&h=400&fit=crop');

-- Products for Water Bottles (category_id=7)
INSERT IGNORE INTO `products` (`category_id`,`name`,`slug`,`code`,`price`,`compare_price`,`description`,`features`,`material`,`dimensions`,`colors`,`sizes`,`tags`,`is_trending`,`is_best_seller`,`is_featured`,`is_new_arrival`,`is_customizable`,`thumbnail`) VALUES
(7,'Stainless Steel Sipper Bottle','stainless-steel-sipper-bottle','BTL-001',699.00,999.00,'Premium double-wall stainless steel sipper bottle with custom name and design. Keeps drinks cold for 24 hours.','Double wall insulated|24hr cold/12hr hot|BPA free|Leak proof|Custom print','Stainless Steel','750ml / 500ml','Silver,Black,Rose Gold,Blue','500ml,750ml,1L','bottle,sipper,stainless,insulated,custom',1,1,1,0,1,'https://images.unsplash.com/photo-1602143407151-7111542de6e8?w=400&h=400&fit=crop'),
(7,'Plastic Sports Bottle','plastic-sports-bottle','BTL-002',349.00,549.00,'Lightweight, BPA-free sports water bottle with custom photo and text. Perfect for gym and outdoor use.','BPA free plastic|Leak proof|Sports cap|Custom full print|Various colors','BPA-Free Plastic','750ml',NULL,'500ml,750ml,1L','bottle,sports,plastic,gym,custom',0,1,0,0,1,'https://images.unsplash.com/photo-1571019614242-c5c5dee9f50b?w=400&h=400&fit=crop');

-- Products for Corporate Gifts (category_id=8)
INSERT IGNORE INTO `products` (`category_id`,`name`,`slug`,`code`,`price`,`compare_price`,`description`,`features`,`material`,`dimensions`,`colors`,`tags`,`is_trending`,`is_best_seller`,`is_featured`,`is_new_arrival`,`is_customizable`,`is_corporate`,`thumbnail`) VALUES
(8,'Corporate Gift Hamper','corporate-gift-hamper','CRP-001',1999.00,2999.00,'Premium corporate gift hamper including branded mug, keychain, notepad, pen, and chocolate box. Custom branding available.','5-in-1 hamper|Custom branding|Gift box included|Bulk discounts|Premium packaging','Mixed','Hamper Box',NULL,'corporate,hamper,gift set,branded,bulk',1,1,1,0,1,1,'https://images.unsplash.com/photo-1549465220-1a8b9238cd48?w=400&h=400&fit=crop'),
(8,'Branded Pen Stand','branded-pen-stand','CRP-002',599.00,899.00,'Elegant pen stand with company logo and employee name. Premium desk accessory for corporate gifting.','Company logo|Employee name|Multiple compartments|Premium material|Desk ready','Metal + Acrylic','15x10x8 cm','Black,Silver,Gold','corporate,pen stand,desk,branded,office',0,1,0,0,1,1,'https://images.unsplash.com/photo-1544816155-12df9643f363?w=400&h=400&fit=crop'),
(8,'Custom Mouse Pad','custom-mouse-pad','CRP-003',299.00,449.00,'Large format custom mouse pad with company branding or personal design. Non-slip rubber base.','Company branding|Non-slip base|Stitched edges|HD print|Multiple sizes','Cloth + Rubber','320x270mm, 400x300mm',NULL,'mousepad,corporate,custom,desk,branding',0,0,0,1,1,1,'https://images.unsplash.com/photo-1527864550417-7fd91fc51a46?w=400&h=400&fit=crop');

-- Products for Wooden Gifts (category_id=9)
INSERT IGNORE INTO `products` (`category_id`,`name`,`slug`,`code`,`price`,`compare_price`,`description`,`features`,`material`,`dimensions`,`colors`,`tags`,`is_trending`,`is_best_seller`,`is_featured`,`is_new_arrival`,`is_customizable`,`thumbnail`) VALUES
(9,'Wooden Name Board','wooden-name-board','WOD-001',799.00,1199.00,'Beautiful laser-engraved wooden name board for home or office. A timeless and elegant gift.','Laser engraved|Custom name/text|Wall mountable|Premium wood|Natural varnish','Solid Teak Wood','40x20 cm approx','Natural,Dark Brown','wooden,nameplate,board,engraved,home',1,1,1,0,1,'https://images.unsplash.com/photo-1558618666-fcd25c85cd64?w=400&h=400&fit=crop'),
(9,'Photo Wooden Tile','photo-wooden-tile','WOD-002',499.00,749.00,'Natural wood tile with your photo or design printed on it. A unique rustic display for any space.','Natural wood|UV printed|Freestanding|Wall mountable|Multiple sizes','Natural Wood','15x15cm, 20x20cm, 30x30cm','Natural,Walnut','wooden,tile,photo,rustic,decor',0,1,0,0,1,'https://images.unsplash.com/photo-1508700115892-45ecd05ae2ad?w=400&h=400&fit=crop'),
(9,'Wooden Desk Organizer','wooden-desk-organizer','WOD-003',999.00,1499.00,'Custom wooden desk organizer with compartments, company logo or personal message. An elegant office gift.','Custom engraving|Multiple compartments|Pen holder|Card holder|Phone stand','Premium Wood','25x15x12 cm','Natural,Dark Wood','wooden,desk,organizer,office,custom',0,0,1,1,1,'https://images.unsplash.com/photo-1518455027359-f3f8164ba6bd?w=400&h=400&fit=crop');

-- Products for Festival Gifts (category_id=10)
INSERT IGNORE INTO `products` (`category_id`,`name`,`slug`,`code`,`price`,`compare_price`,`description`,`features`,`material`,`dimensions`,`colors`,`tags`,`is_trending`,`is_best_seller`,`is_featured`,`is_new_arrival`,`is_customizable`,`is_festival`,`thumbnail`) VALUES
(10,'Diwali Gift Box','diwali-gift-box','FES-001',1499.00,1999.00,'Premium Diwali gift set with customized items, sweets, and festive packaging. Spread the festive joy!','Festive packaging|Customized items|Sweets included|Gift message card|Multiple set options','Mixed','Gift Box',NULL,'diwali,festival,gift,set,festive',1,1,1,0,1,1,'https://images.unsplash.com/photo-1543362906-acfc16c67564?w=400&h=400&fit=crop'),
(10,'Raksha Bandhan Special Set','raksha-bandhan-special-set','FES-002',899.00,1299.00,'Beautiful Raksha Bandhan gift set including customized mug, photo frame, and sweets hamper for siblings.','Brother-Sister design|Photo printed items|Chocolate box|Personalized card|Gift wrapped','Mixed','Gift Box',NULL,'rakhi,festival,sibling,brother,sister',1,0,1,1,1,1,'https://images.unsplash.com/photo-1560781290-7dc94c0f8f4f?w=400&h=400&fit=crop'),
(10,'Christmas Gift Hamper','christmas-gift-hamper','FES-003',1299.00,1799.00,'Festive Christmas gift hamper with customized ornaments, photo gifts, and holiday goodies.','Christmas theme|Custom ornaments|Photo items|Holiday packaging|Gift card','Mixed','Gift Box',NULL,'christmas,holiday,festival,gift,hamper',0,1,0,0,1,1,'https://images.unsplash.com/photo-1512909006721-3d6018887383?w=400&h=400&fit=crop');

-- Products for Birthday Gifts (category_id=11)
INSERT IGNORE INTO `products` (`category_id`,`name`,`slug`,`code`,`price`,`compare_price`,`description`,`features`,`material`,`dimensions`,`colors`,`tags`,`is_trending`,`is_best_seller`,`is_featured`,`is_new_arrival`,`is_customizable`,`thumbnail`) VALUES
(11,'Birthday Surprise Box','birthday-surprise-box','BDY-001',1299.00,1799.00,'Complete birthday surprise gift box with customized items, balloon, candles, and birthday message.','Photo items included|Birthday balloon|Birthday candles|Custom message|Premium box','Mixed','Gift Box',NULL,'birthday,surprise,box,gift,celebration',1,1,1,0,1,'https://images.unsplash.com/photo-1558636508-e0db3814bd1d?w=400&h=400&fit=crop'),
(11,'Birthday Photo Mug','birthday-photo-mug','BDY-002',349.00,549.00,'Special birthday mug with the celebrant\'s photo, birthday wishes, and a personalized message.','Birthday design|Photo printed|Gold accents|Gift box|Personalized message','Ceramic','Standard mug size',NULL,'birthday,mug,photo,celebration,gift',0,1,0,0,1,'https://images.unsplash.com/photo-1614486207096-af01e4e5dd42?w=400&h=400&fit=crop'),
(11,'Age Number LED Lamp','age-number-led-lamp','BDY-003',699.00,999.00,'LED number lamp shaped like the birthday age. A fun and unique birthday gift for all ages.','Age-shaped LED|Color changing|USB powered|Custom name|Gift box','Acrylic + LED','Custom Size','Multi-color','birthday,LED,number,lamp,age',1,0,1,1,1,'https://images.unsplash.com/photo-1558618666-fcd25c85cd64?w=400&h=400&fit=crop');

-- Products for Wedding Gifts (category_id=12)
INSERT IGNORE INTO `products` (`category_id`,`name`,`slug`,`code`,`price`,`compare_price`,`description`,`features`,`material`,`dimensions`,`colors`,`tags`,`is_trending`,`is_best_seller`,`is_featured`,`is_new_arrival`,`is_customizable`,`thumbnail`) VALUES
(12,'Wedding Couple Frame Set','wedding-couple-frame-set','WED-001',1499.00,1999.00,'Elegant wedding frame set with a large couple photo, wedding vows, and names. Gold metallic finish.','Large couple photo|Wedding vows text|Gold metallic frame|Wedding date|Gift box','Metal + Wood','30x40 cm','Gold','wedding,couple,frame,photo,marriage',1,1,1,0,1,'https://images.unsplash.com/photo-1519741497674-611481863552?w=400&h=400&fit=crop'),
(12,'Honeymoon Memory Book','honeymoon-memory-book','WED-002',1999.00,2799.00,'Premium custom photo book capturing honeymoon or pre-wedding shoot memories. Hardcover with 40+ pages.','Hardcover|40+ pages|Custom layout|Premium paper|Gift wrapped','Premium Paper + Hardcover','30x21 cm (A4 landscape)','White,Cream','wedding,photo book,honeymoon,memories,album',0,1,0,1,1,'https://images.unsplash.com/photo-1507003211169-0a1dd7228f2d?w=400&h=400&fit=crop');

-- Products for Photo Calendars (category_id=13)
INSERT IGNORE INTO `products` (`category_id`,`name`,`slug`,`code`,`price`,`compare_price`,`description`,`features`,`material`,`dimensions`,`colors`,`tags`,`is_trending`,`is_best_seller`,`is_featured`,`is_new_arrival`,`is_customizable`,`thumbnail`) VALUES
(13,'Wall Photo Calendar 2026','wall-photo-calendar-2026','CAL-001',599.00,899.00,'Beautiful 12-month wall calendar with a different family photo each month. Premium paper quality.','12 months|12 photos|Premium glossy paper|Wall hanging|A3 size','Glossy Photo Paper','A3 (30x42 cm)','White','calendar,wall,photo,2026,family',1,1,1,1,1,'https://images.unsplash.com/photo-1506784693919-ef06d93c28d2?w=400&h=400&fit=crop'),
(13,'Desk Calendar with Stand','desk-calendar-with-stand','CAL-002',399.00,599.00,'Compact desk calendar with custom photos and a premium standing base. Fits any desk or shelf.','12 photos|Stand included|A5 size|Spiral binding|Custom dates','Photo Paper + Cardstock','A5 (15x21 cm)','White','calendar,desk,photo,compact,stand',0,0,1,0,1,'https://images.unsplash.com/photo-1506784693919-ef06d93c28d2?w=400&h=400&fit=crop');

-- Products for Trophies (category_id=14)
INSERT IGNORE INTO `products` (`category_id`,`name`,`slug`,`code`,`price`,`compare_price`,`description`,`features`,`material`,`dimensions`,`colors`,`tags`,`is_trending`,`is_best_seller`,`is_featured`,`is_new_arrival`,`is_customizable`,`thumbnail`) VALUES
(14,'Crystal Awards Trophy','crystal-awards-trophy','TRP-001',1299.00,1799.00,'Premium crystal glass trophy for awards, events, and recognition. Custom engraved with name and message.','Premium crystal|Laser engraved|Custom text|Gift box|Multiple sizes','Crystal Glass','15cm / 20cm / 25cm','Crystal Clear','trophy,crystal,award,recognition,event',0,1,1,0,1,'https://images.unsplash.com/photo-1567427018141-0584cfcbf1b8?w=400&h=400&fit=crop'),
(14,'Metal Recognition Plaque','metal-recognition-plaque','TRP-002',899.00,1299.00,'Elegant metal plaque on wooden base for corporate and academic recognition. Laser engraved.','Metal plate|Wooden base|Laser engraved|Custom text|Wall mountable','Metal + Wood','20x15 cm','Gold,Silver','plaque,metal,wooden,recognition,award',0,0,1,1,1,'https://images.unsplash.com/photo-1568667256549-094345857637?w=400&h=400&fit=crop');

-- Products for Photo Canvas (category_id=15)
INSERT IGNORE INTO `products` (`category_id`,`name`,`slug`,`code`,`price`,`compare_price`,`description`,`features`,`material`,`dimensions`,`colors`,`tags`,`is_trending`,`is_best_seller`,`is_featured`,`is_new_arrival`,`is_customizable`,`thumbnail`) VALUES
(15,'Single Canvas Print','single-canvas-print','CVS-001',899.00,1299.00,'Transform your favorite photo into stunning gallery-quality canvas wall art. Multiple sizes available.','Gallery quality|Thick wooden frame|Ready to hang|UV resistant ink|Multiple sizes','Canvas + Wood Frame','12x18, 16x20, 20x24, 24x36 inches',NULL,'canvas,print,wall art,photo,gallery',1,1,1,0,1,'https://images.unsplash.com/photo-1513519245088-0e12902e5a38?w=400&h=400&fit=crop'),
(15,'Split Canvas Set','split-canvas-set','CVS-002',1999.00,2799.00,'Striking 3 or 5 panel split canvas that creates a panoramic gallery wall display.','3 or 5 panels|Panoramic effect|Matching set|Wooden frames|Ready to hang','Canvas + Wood Frames','Custom split sizes',NULL,'canvas,split,panel,gallery,wall art',1,0,1,1,1,'https://images.unsplash.com/photo-1501084817091-a4f3d1d19e07?w=400&h=400&fit=crop');

-- Products for Exam Boards (category_id=16)
INSERT IGNORE INTO `products` (`category_id`,`name`,`slug`,`code`,`price`,`compare_price`,`description`,`features`,`material`,`dimensions`,`colors`,`tags`,`is_trending`,`is_best_seller`,`is_featured`,`is_new_arrival`,`is_customizable`,`thumbnail`) VALUES
(16,'Personalized Exam Board','personalized-exam-board','EXM-001',299.00,499.00,'Custom printed wooden exam board.','Custom print|Durable wood','Wood','Standard',NULL,'exam,board',1,1,1,1,1,'assets/img/exam board/ep1.jpg');

-- Products for School Labels (category_id=17)
INSERT IGNORE INTO `products` (`category_id`,`name`,`slug`,`code`,`price`,`compare_price`,`description`,`features`,`material`,`dimensions`,`colors`,`tags`,`is_trending`,`is_best_seller`,`is_featured`,`is_new_arrival`,`is_customizable`,`thumbnail`) VALUES
(17,'Custom School Labels','custom-school-labels','LBL-001',149.00,299.00,'Waterproof custom name labels.','Waterproof|Tear resistant','Vinyl','Multiple',NULL,'school,label',1,1,1,1,1,'assets/img/school labels/sl1.jpg');


-- ============================================================
-- TABLE: product_images
-- ============================================================
CREATE TABLE IF NOT EXISTS `product_images` (
  `id`         INT UNSIGNED AUTO_INCREMENT PRIMARY KEY,
  `product_id` INT UNSIGNED NOT NULL,
  `image_url`  VARCHAR(255) NOT NULL,
  `alt_text`   VARCHAR(200) DEFAULT NULL,
  `sort_order` INT DEFAULT 0,
  `is_primary` TINYINT(1) DEFAULT 0,
  FOREIGN KEY (`product_id`) REFERENCES `products`(`id`) ON DELETE CASCADE
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4;

-- Insert additional images for a few products
INSERT IGNORE INTO `product_images` (`product_id`,`image_url`,`alt_text`,`sort_order`,`is_primary`) VALUES
(1,'https://images.unsplash.com/photo-1514228742587-6b1558fcca3d?w=800&h=800&fit=crop','Magic Mug Hot',0,1),
(1,'https://images.unsplash.com/photo-1481671703460-040cb8a2d909?w=800&h=800&fit=crop','Magic Mug Cold',1,0),
(1,'https://images.unsplash.com/photo-1571091718767-18b5b1457add?w=800&h=800&fit=crop','Magic Mug Side',2,0),
(6,'https://images.unsplash.com/photo-1513519245088-0e12902e5a38?w=800&h=800&fit=crop','Photo Frame Front',0,1),
(6,'https://images.unsplash.com/photo-1517705008128-361805f42e86?w=800&h=800&fit=crop','Photo Frame Side',1,0),
(11,'https://images.unsplash.com/photo-1558618666-fcd25c85cd64?w=800&h=800&fit=crop','Keychain Photo',0,1),
(11,'https://images.unsplash.com/photo-1571068316344-75bc76f77890?w=800&h=800&fit=crop','Keychain Back',1,0);

-- ============================================================
-- TABLE: banners
-- ============================================================
CREATE TABLE IF NOT EXISTS `banners` (
  `id`           INT UNSIGNED AUTO_INCREMENT PRIMARY KEY,
  `title`        VARCHAR(200) NOT NULL,
  `subtitle`     VARCHAR(300) DEFAULT NULL,
  `image`        VARCHAR(255) NOT NULL,
  `button_text`  VARCHAR(100) DEFAULT 'Shop Now',
  `button_link`  VARCHAR(255) DEFAULT '#',
  `overlay_color` VARCHAR(30) DEFAULT 'rgba(124,58,237,0.5)',
  `text_color`   VARCHAR(20) DEFAULT '#FFFFFF',
  `display_order` INT DEFAULT 0,
  `is_active`    TINYINT(1) DEFAULT 1,
  `start_date`   DATE DEFAULT NULL,
  `end_date`     DATE DEFAULT NULL,
  `created_at`   TIMESTAMP DEFAULT CURRENT_TIMESTAMP
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4;

INSERT IGNORE INTO `banners` (`title`,`subtitle`,`image`,`button_text`,`button_link`,`overlay_color`,`display_order`) VALUES
('Personalized Birthday Gifts','Make every birthday unforgettable with custom gifts','https://images.unsplash.com/photo-1558636508-e0db3814bd1d?w=1400&h=600&fit=crop','Explore Gifts','categories.php?id=11','rgba(255,77,166,0.5)',1),
('Wedding Season Collection','Celebrate love with our exclusive wedding gift sets','https://images.unsplash.com/photo-1519741497674-611481863552?w=1400&h=600&fit=crop','Shop Wedding Gifts','categories.php?id=12','rgba(124,58,237,0.5)',2),
('Corporate Gifting Solutions','Premium branded gifts for your business needs','https://images.unsplash.com/photo-1549465220-1a8b9238cd48?w=1400&h=600&fit=crop','View Corporate Gifts','categories.php?id=8','rgba(37,99,235,0.5)',3),
('Festival Special Offers','Diwali, Christmas & more — celebrate with style','https://images.unsplash.com/photo-1543362906-acfc16c67564?w=1400&h=600&fit=crop','Festival Collection','categories.php?id=10','rgba(217,119,6,0.5)',4),
('Customize Your Gift','Add a personal touch to every gift you give','https://images.unsplash.com/photo-1513519245088-0e12902e5a38?w=1400&h=600&fit=crop','Start Customizing','products.php','rgba(255,77,166,0.55)',5),
('New Arrivals 2026','Fresh designs & new products just arrived!','https://images.unsplash.com/photo-1490481651871-ab68de25d43d?w=1400&h=600&fit=crop','Shop New Arrivals','products.php?filter=new','rgba(124,58,237,0.5)',6),
('Bulk Order Discounts','Get special discounts on bulk & corporate orders','https://images.unsplash.com/photo-1512909006721-3d6018887383?w=1400&h=600&fit=crop','Get Quote on WhatsApp','#whatsapp','rgba(16,185,129,0.5)',7),
('Premium Quality Guaranteed','All products made with love & premium materials','https://images.unsplash.com/photo-1572635196237-14b3f281503f?w=1400&h=600&fit=crop','Our Products','products.php','rgba(37,99,235,0.5)',8);

-- ============================================================
-- TABLE: reviews
-- ============================================================
CREATE TABLE IF NOT EXISTS `reviews` (
  `id`         INT UNSIGNED AUTO_INCREMENT PRIMARY KEY,
  `name`       VARCHAR(100) NOT NULL,
  `avatar`     VARCHAR(255) DEFAULT NULL,
  `rating`     TINYINT DEFAULT 5,
  `review`     TEXT NOT NULL,
  `product`    VARCHAR(200) DEFAULT NULL,
  `location`   VARCHAR(100) DEFAULT NULL,
  `is_active`  TINYINT(1) DEFAULT 1,
  `sort_order` INT DEFAULT 0,
  `created_at` TIMESTAMP DEFAULT CURRENT_TIMESTAMP
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4;

INSERT IGNORE INTO `reviews` (`name`,`rating`,`review`,`product`,`location`,`sort_order`) VALUES
('Priya Sharma',5,'Absolutely loved the magic mug! It was a perfect birthday gift for my husband. The color changing effect was amazing and he was so surprised. Quality is excellent!','Magic Color Changing Mug','Bangalore, Karnataka',1),
('Rahul Verma',5,'Ordered 50 corporate gift hampers for our company annual day. The branding was perfect and delivery was on time. Will definitely order again!','Corporate Gift Hamper','Hyderabad, Telangana',2),
('Sunita Patel',5,'The wooden name board looks absolutely stunning on our front door. The engraving quality is superb and the wood finish is premium. Very happy with the purchase.','Wooden Name Board','Chennai, Tamil Nadu',3),
('Amit Kumar',5,'Got the anniversary frame set for my parents 25th anniversary. They were moved to tears! Beautiful craftsmanship and the gold finish looks so elegant.','Anniversary Photo Frame','Mumbai, Maharashtra',4),
('Meera Krishnan',5,'Quick delivery, excellent packaging, and the product quality exceeded my expectations. The photo cushion is so soft and the print quality is crystal clear!','Custom Photo Cushion','Kochi, Kerala',5),
('Vikram Singh',5,'The 3D illusion LED lamp is absolutely mind-blowing! Great gift for my sister who loves unique things. The 7-color RGB effect is stunning.','3D Illusion LED Lamp','Delhi, NCR',6),
('Lakshmi Reddy',4,'Good quality products at reasonable prices. The custom T-shirts for our college reunion were a big hit. Print stayed vibrant after multiple washes.','Custom Photo T-Shirt','Vizag, Andhra Pradesh',7),
('Arjun Nair',5,'Best gift shop I have come across! The Diwali gift boxes were beautifully packaged and everyone appreciated the personal touch. Thank you Ratna Graphix!','Diwali Gift Box','Thiruvananthapuram, Kerala',8),
('Deepa Agarwal',5,'Ordered canvas prints for my living room and they look absolutely gorgeous! Delivery was fast and packaging was very secure. Highly recommended!','Single Canvas Print','Pune, Maharashtra',9),
('Suresh Babu',4,'The crystal trophy I ordered for our sports event was stunning. The engraving quality was sharp and clear. Team members loved it. Will order again for next event.','Crystal Awards Trophy','Coimbatore, Tamil Nadu',10),
('Kavya Menon',5,'Same day preparation saved my life! Forgot my mom\'s birthday and they delivered a beautiful mug with her photo within hours. Lifesavers! Amazing service!','Classic White Photo Mug','Bangalore, Karnataka',11),
('Raj Malhotra',5,'The wedding couple frame set was absolutely perfect for our wedding anniversary gift. My wife was so happy to see it. Excellent quality and on-time delivery.','Wedding Couple Frame Set','Gurgaon, Haryana',12),
('Anjali Desai',5,'The photo keychains were perfect return gifts for our family function. Everyone loved them! Ordered 75 pieces and they were all consistent quality.','Photo Acrylic Keychain','Surat, Gujarat',13),
('Karthik Rajan',5,'The birthday surprise box concept is unique and loved by everyone! My friend had tears of joy. Perfect combination of items. Will keep coming back!','Birthday Surprise Box','Madurai, Tamil Nadu',14),
('Pooja Sharma',5,'The couple T-shirt set was absolutely adorable! Perfect for our first anniversary trip. Print quality is excellent and the fabric is very comfortable.','Couple T-Shirt Set','Jaipur, Rajasthan',15),
('Naveen Kumar',4,'Got the wall calendar made with family photos. The photo quality is excellent and the layout looks very professional. Great way to display memories throughout the year.','Wall Photo Calendar 2026','Mysore, Karnataka',16),
('Sneha Pillai',5,'Excellent products and service! The acrylic keychains I ordered as wedding return gifts were beautifully done. Very happy with the quality and fast delivery.','Photo Acrylic Keychain','Trivandrum, Kerala',17),
('Manish Gupta',5,'The LED name lamp for our daughter\'s room is so beautiful! She absolutely loves it. The glow is perfect and the quality looks premium. Worth every penny!','Name LED Lamp','Lucknow, Uttar Pradesh',18),
('Divya Nambiar',5,'Placed a bulk order for corporate Diwali gifts. Everything was perfect — from packaging to product quality. Our employees were very impressed. Highly recommend!','Diwali Gift Box','Kochi, Kerala',19),
('Arun Prasad',5,'Photo canvas prints are absolutely stunning! The colors are vibrant and the canvas quality is premium. My family photos now look like professional wall art!','Single Canvas Print','Chennai, Tamil Nadu',20);

-- ============================================================
-- TABLE: cart
-- ============================================================
CREATE TABLE IF NOT EXISTS `cart` (
  `id`            INT UNSIGNED AUTO_INCREMENT PRIMARY KEY,
  `session_id`    VARCHAR(100) NOT NULL,
  `product_id`    INT UNSIGNED NOT NULL,
  `quantity`      INT DEFAULT 1,
  `custom_text`   TEXT DEFAULT NULL,
  `created_at`    TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
  `updated_at`    TIMESTAMP DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP,
  FOREIGN KEY (`product_id`) REFERENCES `products`(`id`) ON DELETE CASCADE,
  INDEX(`session_id`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4;

-- ============================================================
-- TABLE: wishlist
-- ============================================================
CREATE TABLE IF NOT EXISTS `wishlist` (
  `id`         INT UNSIGNED AUTO_INCREMENT PRIMARY KEY,
  `session_id` VARCHAR(100) NOT NULL,
  `product_id` INT UNSIGNED NOT NULL,
  `created_at` TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
  UNIQUE KEY `uniq_session_product` (`session_id`,`product_id`),
  FOREIGN KEY (`product_id`) REFERENCES `products`(`id`) ON DELETE CASCADE
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4;

-- ============================================================
-- TABLE: inquiries
-- ============================================================
CREATE TABLE IF NOT EXISTS `inquiries` (
  `id`         INT UNSIGNED AUTO_INCREMENT PRIMARY KEY,
  `name`       VARCHAR(100) NOT NULL,
  `email`      VARCHAR(150) DEFAULT NULL,
  `phone`      VARCHAR(20) DEFAULT NULL,
  `subject`    VARCHAR(200) DEFAULT NULL,
  `message`    TEXT NOT NULL,
  `status`     ENUM('new','read','replied','closed') DEFAULT 'new',
  `admin_note` TEXT DEFAULT NULL,
  `ip_address` VARCHAR(45) DEFAULT NULL,
  `created_at` TIMESTAMP DEFAULT CURRENT_TIMESTAMP
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4;

-- ============================================================
-- TABLE: whatsapp_requests
-- ============================================================
CREATE TABLE IF NOT EXISTS `whatsapp_requests` (
  `id`          INT UNSIGNED AUTO_INCREMENT PRIMARY KEY,
  `name`        VARCHAR(100) DEFAULT NULL,
  `phone`       VARCHAR(20) DEFAULT NULL,
  `address`     TEXT DEFAULT NULL,
  `product_id`  INT UNSIGNED DEFAULT NULL,
  `product_name` VARCHAR(200) DEFAULT NULL,
  `product_code` VARCHAR(50) DEFAULT NULL,
  `quantity`    INT DEFAULT 1,
  `remarks`     TEXT DEFAULT NULL,
  `type`        ENUM('product','cart','catalogue') DEFAULT 'product',
  `cart_data`   JSON DEFAULT NULL,
  `ip_address`  VARCHAR(45) DEFAULT NULL,
  `created_at`  TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
  FOREIGN KEY (`product_id`) REFERENCES `products`(`id`) ON DELETE SET NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4;

-- ============================================================
-- TABLE: catalogue_downloads
-- ============================================================
CREATE TABLE IF NOT EXISTS `catalogue_downloads` (
  `id`         INT UNSIGNED AUTO_INCREMENT PRIMARY KEY,
  `name`       VARCHAR(100) DEFAULT NULL,
  `phone`      VARCHAR(20) DEFAULT NULL,
  `ip_address` VARCHAR(45) DEFAULT NULL,
  `filters`    VARCHAR(255) DEFAULT NULL,
  `created_at` TIMESTAMP DEFAULT CURRENT_TIMESTAMP
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4;

-- ============================================================
-- TABLE: product_views
-- ============================================================
CREATE TABLE IF NOT EXISTS `product_views` (
  `id`         INT UNSIGNED AUTO_INCREMENT PRIMARY KEY,
  `product_id` INT UNSIGNED NOT NULL,
  `session_id` VARCHAR(100) DEFAULT NULL,
  `ip_address` VARCHAR(45) DEFAULT NULL,
  `created_at` TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
  INDEX(`product_id`),
  FOREIGN KEY (`product_id`) REFERENCES `products`(`id`) ON DELETE CASCADE
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4;

-- ============================================================
-- TABLE: activity_logs
-- ============================================================
CREATE TABLE IF NOT EXISTS `activity_logs` (
  `id`         INT UNSIGNED AUTO_INCREMENT PRIMARY KEY,
  `admin_id`   INT UNSIGNED DEFAULT NULL,
  `action`     VARCHAR(200) NOT NULL,
  `module`     VARCHAR(100) DEFAULT NULL,
  `target_id`  INT UNSIGNED DEFAULT NULL,
  `details`    TEXT DEFAULT NULL,
  `ip_address` VARCHAR(45) DEFAULT NULL,
  `created_at` TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
  FOREIGN KEY (`admin_id`) REFERENCES `admins`(`id`) ON DELETE SET NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4;

-- ============================================================
-- Final summary view helper
-- ============================================================
CREATE OR REPLACE VIEW `v_products_with_category` AS
SELECT
  p.*,
  c.name AS category_name,
  c.slug AS category_slug,
  c.color AS category_color,
  c.icon AS category_icon
FROM `products` p
JOIN `categories` c ON p.category_id = c.id
WHERE p.is_active = 1 AND c.is_active = 1;
