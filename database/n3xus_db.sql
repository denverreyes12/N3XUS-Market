-- ============================================================================
-- N3XUS Market — full database export (schema + demo data)
-- Generated 2026-12-10 18:56 by tools/build_sql.php
--
-- HOW TO IMPORT
--   phpMyAdmin → select your (empty) database on the left → Import → choose this file → Go.
--   Local XAMPP: create a database named n3xus_db first (utf8mb4_unicode_ci).
--   InfinityFree: the host creates the database for you (e.g. if0_12345678_n3xus); just select it.
--
-- There is intentionally NO 'CREATE DATABASE' / 'USE' line, because free hosts
-- don't allow it. If you want one locally, run this first:
--   CREATE DATABASE n3xus_db CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci;
--   USE n3xus_db;
--
-- DEMO ACCOUNTS (fake data only)
--   Admin     admin@n3xus.test     / Admin@12345
--   Customer  customer@n3xus.test  / Customer@12345   (security answer: pixel)
--   Other demo buyers use the password Demo@12345
-- ============================================================================

-- ============================================================================
-- N3XUS Market — database schema (MySQL 5.7+/MariaDB 10.3+, InnoDB, utf8mb4)
--
-- This file is the hand-written STRUCTURE only. The importable file with demo
-- data is database/n3xus_db.sql (built by tools/build_sql.php).
--
-- Tables are dropped child-first and created parent-first so foreign keys work.
-- ============================================================================

SET NAMES utf8mb4;
SET FOREIGN_KEY_CHECKS = 0;

DROP TABLE IF EXISTS activity_logs;
DROP TABLE IF EXISTS login_attempts;
DROP TABLE IF EXISTS password_resets;
DROP TABLE IF EXISTS inquiries;
DROP TABLE IF EXISTS wishlists;
DROP TABLE IF EXISTS review_votes;
DROP TABLE IF EXISTS reviews;
DROP TABLE IF EXISTS order_items;
DROP TABLE IF EXISTS orders;
DROP TABLE IF EXISTS cart_items;
DROP TABLE IF EXISTS products;
DROP TABLE IF EXISTS categories;
DROP TABLE IF EXISTS team_members;
DROP TABLE IF EXISTS settings;
DROP TABLE IF EXISTS users;

SET FOREIGN_KEY_CHECKS = 1;

-- ----------------------------------------------------------------------------
-- users: customers AND admins (role column). Passwords are bcrypt hashes.
-- ----------------------------------------------------------------------------
CREATE TABLE users (
  id                    INT UNSIGNED NOT NULL AUTO_INCREMENT,
  first_name            VARCHAR(50)  NOT NULL,
  last_name             VARCHAR(50)  NOT NULL,
  email                 VARCHAR(150) NOT NULL,
  password_hash         VARCHAR(255) NOT NULL,
  role                  ENUM('customer','admin') NOT NULL DEFAULT 'customer',
  status                ENUM('active','suspended') NOT NULL DEFAULT 'active',
  security_question     VARCHAR(150) NULL,
  security_answer_hash  VARCHAR(255) NULL,
  created_at            DATETIME NOT NULL DEFAULT CURRENT_TIMESTAMP,
  updated_at            DATETIME NOT NULL DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP,
  last_login_at         DATETIME NULL,
  PRIMARY KEY (id),
  UNIQUE KEY uq_users_email (email),
  KEY idx_users_role_status (role, status)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- ----------------------------------------------------------------------------
-- categories: graphics, presets, templates, video, audio, mockups
-- ----------------------------------------------------------------------------
CREATE TABLE categories (
  id           INT UNSIGNED NOT NULL AUTO_INCREMENT,
  name         VARCHAR(60)  NOT NULL,
  slug         VARCHAR(60)  NOT NULL,
  description  VARCHAR(255) NULL,
  sort_order   INT NOT NULL DEFAULT 0,
  created_at   DATETIME NOT NULL DEFAULT CURRENT_TIMESTAMP,
  PRIMARY KEY (id),
  UNIQUE KEY uq_categories_slug (slug)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- ----------------------------------------------------------------------------
-- products: the catalogue. Prices are ALWAYS read from here (never from the browser).
-- ON DELETE RESTRICT: a category that still has products cannot be deleted.
-- ----------------------------------------------------------------------------
CREATE TABLE products (
  id               INT UNSIGNED NOT NULL AUTO_INCREMENT,
  sku              VARCHAR(20)  NOT NULL,
  category_id      INT UNSIGNED NOT NULL,
  name             VARCHAR(120) NOT NULL,
  slug             VARCHAR(140) NOT NULL,
  short_desc       VARCHAR(255) NOT NULL,
  description      TEXT NOT NULL,
  whats_included   TEXT NULL,                 -- one item per line
  price            DECIMAL(10,2) NOT NULL,
  image            VARCHAR(255) NULL,         -- path relative to the site root
  file_path        VARCHAR(255) NULL,         -- file name inside storage/downloads/
  file_size        INT UNSIGNED NOT NULL DEFAULT 0,
  software_req     VARCHAR(255) NULL,
  is_featured      TINYINT(1) NOT NULL DEFAULT 0,
  status           ENUM('active','draft','archived') NOT NULL DEFAULT 'active',
  downloads_count  INT UNSIGNED NOT NULL DEFAULT 0,
  created_at       DATETIME NOT NULL DEFAULT CURRENT_TIMESTAMP,
  updated_at       DATETIME NOT NULL DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP,
  PRIMARY KEY (id),
  UNIQUE KEY uq_products_slug (slug),
  UNIQUE KEY uq_products_sku (sku),
  KEY idx_products_status_featured (status, is_featured),
  KEY idx_products_category (category_id),
  CONSTRAINT fk_products_category FOREIGN KEY (category_id) REFERENCES categories (id)
    ON UPDATE CASCADE ON DELETE RESTRICT,
  CONSTRAINT chk_products_price CHECK (price >= 0)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- ----------------------------------------------------------------------------
-- cart_items: saved carts of logged-in users (guests use the PHP session).
-- Digital goods → no quantity; UNIQUE stops the same product twice.
-- ----------------------------------------------------------------------------
CREATE TABLE cart_items (
  id          INT UNSIGNED NOT NULL AUTO_INCREMENT,
  user_id     INT UNSIGNED NOT NULL,
  product_id  INT UNSIGNED NOT NULL,
  added_at    DATETIME NOT NULL DEFAULT CURRENT_TIMESTAMP,
  PRIMARY KEY (id),
  UNIQUE KEY uq_cart_user_product (user_id, product_id),
  CONSTRAINT fk_cart_user    FOREIGN KEY (user_id)    REFERENCES users (id)    ON DELETE CASCADE,
  CONSTRAINT fk_cart_product FOREIGN KEY (product_id) REFERENCES products (id) ON DELETE CASCADE
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- ----------------------------------------------------------------------------
-- orders: one row per checkout. Users with orders cannot be deleted (RESTRICT).
-- ----------------------------------------------------------------------------
CREATE TABLE orders (
  id              INT UNSIGNED NOT NULL AUTO_INCREMENT,
  order_no        VARCHAR(30)  NOT NULL,
  user_id         INT UNSIGNED NOT NULL,
  subtotal        DECIMAL(10,2) NOT NULL,
  discount        DECIMAL(10,2) NOT NULL DEFAULT 0.00,
  total           DECIMAL(10,2) NOT NULL,
  payment_method  ENUM('gcash','maya','card','bank') NOT NULL,
  payment_ref     VARCHAR(60)  NOT NULL,
  payer_name      VARCHAR(100) NULL,          -- name on the sending GCash/Maya/bank account
  payer_account   VARCHAR(40)  NULL,          -- sender's mobile or account number (as typed)
  amount_paid     DECIMAL(10,2) NULL,         -- amount the customer says they sent
  receipt_path    VARCHAR(255) NULL,          -- screenshot in storage/payment-receipts/ (private)
  verified_at     DATETIME     NULL,          -- when an admin confirmed the payment
  status          ENUM('pending','paid','completed','cancelled','refunded') NOT NULL DEFAULT 'pending',
  admin_note      VARCHAR(500) NULL,
  created_at      DATETIME NOT NULL DEFAULT CURRENT_TIMESTAMP,
  updated_at      DATETIME NOT NULL DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP,
  PRIMARY KEY (id),
  UNIQUE KEY uq_orders_order_no (order_no),
  KEY idx_orders_user (user_id),
  KEY idx_orders_status_created (status, created_at),
  CONSTRAINT fk_orders_user FOREIGN KEY (user_id) REFERENCES users (id) ON DELETE RESTRICT
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- ----------------------------------------------------------------------------
-- order_items: what was bought. Name + price are SNAPSHOTS, so later price
-- changes never alter old orders. Products in orders can't be deleted (RESTRICT),
-- the admin archives them instead.
-- ----------------------------------------------------------------------------
CREATE TABLE order_items (
  id            INT UNSIGNED NOT NULL AUTO_INCREMENT,
  order_id      INT UNSIGNED NOT NULL,
  product_id    INT UNSIGNED NOT NULL,
  product_name  VARCHAR(120) NOT NULL,
  unit_price    DECIMAL(10,2) NOT NULL,
  downloaded_at DATETIME NULL DEFAULT NULL,
  PRIMARY KEY (id),
  UNIQUE KEY uq_order_items_order_product (order_id, product_id),
  KEY idx_order_items_product (product_id),
  CONSTRAINT fk_items_order   FOREIGN KEY (order_id)   REFERENCES orders (id)   ON DELETE CASCADE,
  CONSTRAINT fk_items_product FOREIGN KEY (product_id) REFERENCES products (id) ON DELETE RESTRICT
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- ----------------------------------------------------------------------------
-- reviews: one per (product, user); only buyers can post (checked in PHP).
-- ----------------------------------------------------------------------------
CREATE TABLE reviews (
  id          INT UNSIGNED NOT NULL AUTO_INCREMENT,
  product_id  INT UNSIGNED NOT NULL,
  user_id     INT UNSIGNED NOT NULL,
  rating      TINYINT UNSIGNED NOT NULL,
  comment     VARCHAR(1000) NOT NULL,
  status      ENUM('visible','hidden') NOT NULL DEFAULT 'visible',
  created_at  DATETIME NOT NULL DEFAULT CURRENT_TIMESTAMP,
  updated_at  DATETIME NOT NULL DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP,
  PRIMARY KEY (id),
  UNIQUE KEY uq_reviews_product_user (product_id, user_id),
  KEY idx_reviews_user (user_id),
  CONSTRAINT fk_reviews_product FOREIGN KEY (product_id) REFERENCES products (id) ON DELETE CASCADE,
  CONSTRAINT fk_reviews_user    FOREIGN KEY (user_id)    REFERENCES users (id)    ON DELETE CASCADE,
  CONSTRAINT chk_reviews_rating CHECK (rating BETWEEN 1 AND 5)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;


-- ----------------------------------------------------------------------------
-- review_votes: one helpful/not-helpful vote per user per review.
-- ----------------------------------------------------------------------------
CREATE TABLE review_votes (
  id          INT UNSIGNED NOT NULL AUTO_INCREMENT,
  review_id   INT UNSIGNED NOT NULL,
  user_id     INT UNSIGNED NOT NULL,
  vote        ENUM('helpful','not_helpful') NOT NULL,
  created_at  DATETIME NOT NULL DEFAULT CURRENT_TIMESTAMP,
  updated_at  DATETIME NOT NULL DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP,
  PRIMARY KEY (id),
  UNIQUE KEY uq_review_votes_review_user (review_id, user_id),
  KEY idx_review_votes_user (user_id),
  CONSTRAINT fk_review_votes_review FOREIGN KEY (review_id)
    REFERENCES reviews (id) ON DELETE CASCADE,
  CONSTRAINT fk_review_votes_user FOREIGN KEY (user_id)
    REFERENCES users (id) ON DELETE CASCADE
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- ----------------------------------------------------------------------------
-- wishlists: many-to-many between users and products (composite primary key).
-- ----------------------------------------------------------------------------
CREATE TABLE wishlists (
  user_id     INT UNSIGNED NOT NULL,
  product_id  INT UNSIGNED NOT NULL,
  added_at    DATETIME NOT NULL DEFAULT CURRENT_TIMESTAMP,
  PRIMARY KEY (user_id, product_id),
  KEY idx_wishlists_product (product_id),
  CONSTRAINT fk_wishlists_user    FOREIGN KEY (user_id)    REFERENCES users (id)    ON DELETE CASCADE,
  CONSTRAINT fk_wishlists_product FOREIGN KEY (product_id) REFERENCES products (id) ON DELETE CASCADE
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- ----------------------------------------------------------------------------
-- inquiries: contact/support messages. user_id is NULL for guests.
-- ----------------------------------------------------------------------------
CREATE TABLE inquiries (
  id           INT UNSIGNED NOT NULL AUTO_INCREMENT,
  user_id      INT UNSIGNED NULL,
  name         VARCHAR(100) NOT NULL,
  email        VARCHAR(150) NOT NULL,
  order_no     VARCHAR(30)  NULL,
  subject      VARCHAR(150) NOT NULL,
  message      TEXT NOT NULL,
  status       ENUM('new','read','resolved') NOT NULL DEFAULT 'new',
  admin_reply  TEXT NULL,
  replied_at   DATETIME NULL,
  created_at   DATETIME NOT NULL DEFAULT CURRENT_TIMESTAMP,
  PRIMARY KEY (id),
  KEY idx_inquiries_status (status),
  KEY idx_inquiries_user (user_id),
  CONSTRAINT fk_inquiries_user FOREIGN KEY (user_id) REFERENCES users (id) ON DELETE SET NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- ----------------------------------------------------------------------------
-- password_resets: one-time reset tokens. Only the SHA-256 HASH is stored.
-- ----------------------------------------------------------------------------
CREATE TABLE password_resets (
  id          INT UNSIGNED NOT NULL AUTO_INCREMENT,
  user_id     INT UNSIGNED NOT NULL,
  token_hash  CHAR(64) NOT NULL,
  created_by  ENUM('self','admin') NOT NULL DEFAULT 'self',
  expires_at  DATETIME NOT NULL,
  used_at     DATETIME NULL,
  created_at  DATETIME NOT NULL DEFAULT CURRENT_TIMESTAMP,
  PRIMARY KEY (id),
  UNIQUE KEY uq_password_resets_token (token_hash),
  KEY idx_password_resets_user (user_id),
  CONSTRAINT fk_resets_user FOREIGN KEY (user_id) REFERENCES users (id) ON DELETE CASCADE
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- ----------------------------------------------------------------------------
-- login_attempts: failed logins, used for rate limiting (5 per 15 min).
-- Not linked to users on purpose: attempts for non-existent emails count too.
-- ----------------------------------------------------------------------------
CREATE TABLE login_attempts (
  id            INT UNSIGNED NOT NULL AUTO_INCREMENT,
  email         VARCHAR(150) NOT NULL,
  ip            VARCHAR(45)  NOT NULL,
  attempted_at  DATETIME NOT NULL DEFAULT CURRENT_TIMESTAMP,
  PRIMARY KEY (id),
  KEY idx_login_attempts_lookup (email, ip, attempted_at),
  KEY idx_login_attempts_ip (ip, attempted_at)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- ----------------------------------------------------------------------------
-- activity_logs: admin audit trail (who changed what, when).
-- ----------------------------------------------------------------------------
CREATE TABLE activity_logs (
  id          INT UNSIGNED NOT NULL AUTO_INCREMENT,
  admin_id    INT UNSIGNED NOT NULL,
  action      VARCHAR(40)  NOT NULL,
  entity      VARCHAR(40)  NOT NULL,
  entity_id   INT UNSIGNED NULL,
  details     VARCHAR(500) NULL,
  created_at  DATETIME NOT NULL DEFAULT CURRENT_TIMESTAMP,
  PRIMARY KEY (id),
  KEY idx_activity_created (created_at),
  CONSTRAINT fk_activity_admin FOREIGN KEY (admin_id) REFERENCES users (id) ON DELETE CASCADE
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- ----------------------------------------------------------------------------
-- team_members: feeds the "Meet the Team" section on the About page.
-- ----------------------------------------------------------------------------
CREATE TABLE team_members (
  id          INT UNSIGNED NOT NULL AUTO_INCREMENT,
  name        VARCHAR(100) NOT NULL,
  role        VARCHAR(100) NOT NULL,
  bio         VARCHAR(255) NULL,
  photo       VARCHAR(255) NULL,   -- path relative to the site root
  sort_order  INT NOT NULL DEFAULT 0,
  created_at  DATETIME NOT NULL DEFAULT CURRENT_TIMESTAMP,
  PRIMARY KEY (id)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- ----------------------------------------------------------------------------
-- settings: small key/value store edited from Admin → Settings.
-- ----------------------------------------------------------------------------
CREATE TABLE settings (
  setting_key    VARCHAR(60)  NOT NULL,
  setting_value  VARCHAR(500) NOT NULL DEFAULT '',
  updated_at     DATETIME NOT NULL DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP,
  PRIMARY KEY (setting_key)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- ============================================================================
-- DEMO DATA
-- ============================================================================
SET FOREIGN_KEY_CHECKS = 0;

INSERT INTO users (id, first_name, last_name, email, password_hash, role, status, security_question, security_answer_hash, created_at, last_login_at) VALUES
(1, 'Admin', 'Account', 'admin@n3xus.test', '$2y$10$Y0em4/Ti8l67Jt0MWoZNWOMnxV3FTG/tn8Ajk2PxcMCaf2vHCqI7i', 'admin', 'active', 'What was the name of your first pet?', '$2y$10$Ct8jQErjrYyHCae7oUHJpeS86.k5ijkeaFJLkC0yNaUyQMHThk6SK', NOW() - INTERVAL 288000 MINUTE, NOW() - INTERVAL 1440 MINUTE),
(2, 'Casey', 'Lim', 'customer@n3xus.test', '$2y$10$/YfIqLpjZLTfPG0u8OK5.eti5T.AF4anO3Ycua2TIQcWbHIi3lpz.', 'customer', 'active', 'What was the name of your first pet?', '$2y$10$CsY6X.L6mgQlhR3lz7CnROOhPH69a8nNrUdlk7EGmc84ysB/KJFTe', NOW() - INTERVAL 129600 MINUTE, NOW() - INTERVAL 1440 MINUTE),
(3, 'Alex', 'Santos', 'alex.santos@n3xus.test', '$2y$10$iVMgyQntkgREzLveDXk2e.LFYD5IpTqkYOotTrk0B.P1NLPDgqPa.', 'customer', 'active', NULL, NULL, NOW() - INTERVAL 115200 MINUTE, NOW() - INTERVAL 38400 MINUTE),
(4, 'Bea', 'Villanueva', 'bea.villanueva@n3xus.test', '$2y$10$E7dtL7WWL2HrPvoo5XuTyOfgni45E21IOjLundtZ/dfyKrMi9DvZS', 'customer', 'active', NULL, NULL, NOW() - INTERVAL 103680 MINUTE, NOW() - INTERVAL 34560 MINUTE),
(5, 'Carlo', 'Mendoza', 'carlo.mendoza@n3xus.test', '$2y$10$ySVMkXScjUnG3TmaaSz1y.q167khC3Us6G1HfTX17kLGFhgUXPExu', 'customer', 'active', NULL, NULL, NOW() - INTERVAL 92160 MINUTE, NOW() - INTERVAL 30720 MINUTE),
(6, 'Dani', 'Aquino', 'dani.aquino@n3xus.test', '$2y$10$u2qt.Al4Vyf/2Dao/BwZE.Qa/Oc2rDYP043yHaOHi2z7fkZmSs99S', 'customer', 'active', NULL, NULL, NOW() - INTERVAL 79200 MINUTE, NOW() - INTERVAL 26400 MINUTE),
(7, 'Eli', 'Navarro', 'eli.navarro@n3xus.test', '$2y$10$L/javYbnDXmHWdalNhtNne0j1VZGGRcQi1AsSpmnt6G5zvtHwVhXu', 'customer', 'active', NULL, NULL, NOW() - INTERVAL 59040 MINUTE, NOW() - INTERVAL 19680 MINUTE),
(8, 'Faye', 'Bautista', 'faye.bautista@n3xus.test', '$2y$10$gpsiYEe8I50FUvbZzPqjpera0euk4.bjaD9PVNoqPgXHk.1YiTqlu', 'customer', 'active', NULL, NULL, NOW() - INTERVAL 36000 MINUTE, NOW() - INTERVAL 12000 MINUTE);

INSERT INTO categories (id, name, slug, description, sort_order, created_at) VALUES
(1, 'Graphics', 'graphics', 'Posters, textures, icons, stickers and type effects.', 1, NOW() - INTERVAL 302400 MINUTE),
(2, 'Presets', 'presets', 'Lightroom presets and LUTs for photo and video colour.', 2, NOW() - INTERVAL 302400 MINUTE),
(3, 'Templates', 'templates', 'Editable social, print, resume and brand templates.', 3, NOW() - INTERVAL 302400 MINUTE),
(4, 'Video', 'video', 'Transitions, overlays, titles and motion graphics.', 4, NOW() - INTERVAL 302400 MINUTE),
(5, 'Audio', 'audio', 'Royalty-free sound effects and background music.', 5, NOW() - INTERVAL 302400 MINUTE),
(6, 'Mockups', 'mockups', 'Smart-object device and apparel mockups.', 6, NOW() - INTERVAL 302400 MINUTE);

INSERT INTO products (id, sku, category_id, name, slug, short_desc, description, whats_included, price, image, file_path, file_size, software_req, is_featured, status, downloads_count, created_at) VALUES
(1, 'N3-001', 1, 'Y2K Poster Pack', 'y2k-poster-pack', '10 editable Photoshop poster templates inspired by early-2000s digital aesthetics.', '10 editable Photoshop poster templates inspired by early-2000s digital aesthetics. Chrome type, grid systems and glossy UI fragments are already composed, so you only swap the text and photos. Every layer is named and grouped for quick edits.', '10 layered PSD posters (A3, 300 DPI)
Editable typography layers
Bonus chrome texture pack
Font links + quick-start guide', 199.00, 'assets/products/y2k-poster-pack.jpg', 'y2k-poster-pack.zip', 271581184, 'Adobe Photoshop CC 2020 or newer', 1, 'active', 412, NOW() - INTERVAL 230400 MINUTE),
(2, 'N3-002', 2, 'Midnight Blue Presets', 'midnight-blue-presets', 'Lightroom presets for a moody, cinematic, deep-blue night look.', 'Professional Lightroom presets that give your photos a moody, cinematic, deep-blue atmosphere. Built for night photography, city lights and neon signage. Each preset protects skin tones while pushing shadows into rich navy.', '12 presets (.XMP desktop)
12 presets (.DNG mobile)
Install guide for desktop + mobile
Before/after sample RAW file', 129.00, 'assets/products/midnight-blue-presets-1200.jpg', 'midnight-blue-presets.zip', 20971520, 'Adobe Lightroom Classic, Lightroom CC or Lightroom Mobile (free)', 1, 'active', 538, NOW() - INTERVAL 216000 MINUTE),
(3, 'N3-003', 1, 'Cyber Social Pack', 'cyber-social-pack', 'Complete social media kit with futuristic cyber layouts — 15 feed posts and 15 stories.', 'A complete social media kit featuring futuristic cyber layouts. It includes 15 feed posts and 15 story templates that share one visual system, so your grid looks consistent. Swap colours from a single adjustment layer.', '15 feed post PSDs (1080×1350)
15 story PSDs (1080×1920)
Global colour adjustment layer
Free font list', 149.00, 'assets/products/cyber-social-pack.jpg', 'cyber-social-pack.zip', 269484032, 'Adobe Photoshop CC 2019 or newer', 0, 'active', 267, NOW() - INTERVAL 201600 MINUTE),
(4, 'N3-004', 2, 'Film Grain Pack', 'film-grain-pack', 'Authentic 35mm and 16mm film grain overlays for a raw, vintage texture.', 'Authentic 35mm and 16mm film grain overlays that give digital designs and photos a raw, vintage texture. Scanned from real film stock at high resolution. Use them as overlays in any photo editor that supports blend modes.', '24 grain overlays (PNG/JPG, 6K)
Soft, medium and heavy intensities
Blend-mode cheat sheet', 99.00, 'assets/products/film-grain-pack.jpg', 'film-grain-pack.zip', 10485760, 'Any editor with blend modes (Photoshop, Lightroom, Photopea, Affinity)', 0, 'active', 351, NOW() - INTERVAL 194400 MINUTE),
(5, 'N3-005', 4, 'Premiere Transitions', 'premiere-transitions', 'Drag-and-drop Premiere Pro transitions: glitches, light leaks and seamless zooms.', 'Drag-and-drop Premiere Pro transitions including glitches, light leaks and seamless zooms for dynamic edits. Every transition is an adjustment-layer preset, so it works on any footage resolution. Timing can be stretched without breaking the effect.', '40 transition presets (.prfpset)
10 sound whooshes to match
Video install tutorial', 149.00, 'assets/products/premiere-transitions.jpg', 'premiere-transitions.zip', 938475520, 'Adobe Premiere Pro CC 2021 or newer', 1, 'active', 489, NOW() - INTERVAL 187200 MINUTE),
(6, 'N3-006', 3, 'IG Story Templates', 'ig-story-templates', 'Minimal yet futuristic Instagram story layouts — 20 editable PSDs.', 'Minimal yet futuristic Instagram story layouts, optimised for mobile engagement. 20 editable PSD files cover announcements, quotes, countdowns and product drops. Safe zones keep text clear of the Instagram interface.', '20 story PSDs (1080×1920)
Safe-zone guides
Matching highlight-cover icons', 129.00, 'assets/products/ig-story-templates.jpg', 'ig-story-templates.zip', 434110464, 'Adobe Photoshop CC 2019 or newer', 0, 'active', 302, NOW() - INTERVAL 172800 MINUTE),
(7, 'N3-007', 4, 'VHS Overlays', 'vhs-overlays', '4K VHS static, tracking glitches and date-stamp overlays for a 90s camcorder feel.', 'Authentic 4K VHS static, tracking glitches and date-time overlays that give your footage a nostalgic 90s camcorder feel. Drop them above your clip and set the blend mode to Screen. Works in any editor that supports blend modes.', '30 overlay clips (MP4, 4K)
Editable date-stamp title
Blend-mode guide', 99.00, 'assets/products/vhs-overlays.jpg', 'vhs-overlays.zip', 1817182208, 'Premiere Pro, DaVinci Resolve, Final Cut Pro, CapCut PC or After Effects', 0, 'active', 274, NOW() - INTERVAL 165600 MINUTE),
(8, 'N3-008', 3, 'Event Poster Templates', 'event-poster-templates', 'Gig and event poster templates with bold type setups and metallic textures.', 'Gig and event poster templates with bold typography setups, grid systems and metallic textures, ready for your event details. Designed for print and social at the same time. Each poster has a matching square and story version.', '8 poster PSDs (A3 + 1080×1350 + 1080×1920)
Metallic texture pack
Print-ready export settings', 199.00, 'assets/products/event-poster-templates.jpg', 'event-poster-templates.zip', 432013312, 'Adobe Photoshop CC 2020 or newer', 0, 'active', 198, NOW() - INTERVAL 158400 MINUTE),
(9, 'N3-009', 1, 'Creator Icon Pack', 'creator-icon-pack', '50+ minimal, tech-inspired vector icons in SVG and PNG.', 'More than 50 minimal, tech-inspired vector icons for UI design, websites and app interfaces. Drawn on a 24px grid with a consistent stroke, so they sit well together. Recolour them in any vector app.', '56 icons (SVG, PNG, AI)
24px grid, 1.5px stroke
Figma component library', 79.00, 'assets/products/creator-icon-pack.jpg', 'creator-icon-pack.zip', 263192576, 'Any vector editor (Illustrator, Figma, Inkscape) or use the PNGs directly', 0, 'active', 623, NOW() - INTERVAL 151200 MINUTE),
(10, 'N3-010', 1, 'Cyber Gradients', 'cyber-gradients', '25 high-resolution abstract mesh gradients for backgrounds.', '25 high-resolution abstract mesh gradients, perfect as backgrounds for branding, web design and presentations. Each one is exported at 6K and also as an editable vector mesh. The palette leans electric blue, cyan and violet.', '25 gradients (JPG, 6000×4000)
Editable AI mesh files
Phone + desktop wallpaper crops', 99.00, 'assets/products/cyber-gradients.jpg', 'cyber-gradients.zip', 262144000, 'Any image viewer; Adobe Illustrator for the editable mesh files', 0, 'active', 377, NOW() - INTERVAL 144000 MINUTE),
(11, 'N3-011', 1, 'Neon Glitch Text Effects', 'neon-glitch-text-effects', '12 layered PSD text effects with chromatic glitch, neon glow and scanlines.', 'Twelve layered Photoshop text effects with chromatic glitch, neon glow and CRT scanlines. Double-click the smart object, type your word, save — the effect rebuilds itself. Great for thumbnails, posters and event titles.', '12 PSD text effects
Smart-object editing
Matching glitch brush set
Help guide (PDF)', 129.00, 'assets/products/neon-glitch-text-effects.jpg', 'neon-glitch-text-effects.zip', 261095424, 'Adobe Photoshop CC 2020 or newer', 1, 'active', 296, NOW() - INTERVAL 86400 MINUTE),
(12, 'N3-012', 1, 'Halftone Texture Kit', 'halftone-texture-kit', '30 high-res halftone, dot and print textures (PNG, 6000px).', 'Thirty high-resolution halftone, dot and print textures for posters and album art. Every texture is a transparent PNG, so you can drop it over any colour. Includes coarse newspaper dots, fine screen-print patterns and torn edges.', '30 transparent PNG textures (6000px)
Light and dark versions
Photoshop pattern file (.PAT)', 99.00, 'assets/products/halftone-texture-kit.jpg', 'halftone-texture-kit.zip', 260046848, 'Any editor that supports PNG layers (Photoshop, Procreate, Canva, Photopea)', 0, 'active', 154, NOW() - INTERVAL 83520 MINUTE),
(13, 'N3-013', 1, 'Chrome Type 3D Pack', 'chrome-type-3d-pack', '15 Y2K chrome and liquid-metal 3D text styles for Photoshop.', 'Fifteen Y2K chrome and liquid-metal 3D text styles for Photoshop. Reflections, bevels and highlights are baked into layer styles, so they render fast on any laptop. Mix them with the Y2K Poster Pack for a full early-2000s look.', '15 PSD text styles
ASL layer-style file
6 bonus chrome backgrounds', 179.00, 'assets/products/chrome-type-3d-pack.jpg', 'chrome-type-3d-pack.zip', 258998272, 'Adobe Photoshop CC 2019 or newer', 0, 'active', 211, NOW() - INTERVAL 79200 MINUTE),
(14, 'N3-014', 1, 'Sticker & Badge Pack', 'sticker-badge-pack', '80 streetwear-style vector stickers, badges and labels (SVG, AI, PNG).', 'Eighty streetwear-style vector stickers, badges and labels. Use them on merch mockups, social posts or printed sticker sheets. Every element is a clean vector, so it scales to any size without blurring.', '80 vector stickers (SVG, AI, EPS)
Transparent PNGs (2000px)
Print-ready sticker sheet layout', 69.00, 'assets/products/sticker-badge-pack.jpg', 'sticker-badge-pack.zip', 257949696, 'Any vector app (Illustrator, Figma, Inkscape) or Canva via PNG', 0, 'active', 488, NOW() - INTERVAL 74880 MINUTE),
(15, 'N3-015', 2, 'Moody Manila Presets', 'moody-manila-presets', '10 Lightroom presets (mobile + desktop) for night-city and street photography.', 'Ten Lightroom presets made for night-city and street photography — think wet roads, jeepney lights and neon signs. They lift shadows gently and add teal-orange contrast without crushing detail. Mobile and desktop versions included.', '10 presets (.XMP desktop)
10 presets (.DNG mobile)
Install guide
Sample RAW photos to practise on', 149.00, 'assets/products/moody-manila-presets.jpg', 'moody-manila-presets.zip', 11534336, 'Adobe Lightroom Classic, Lightroom CC or Lightroom Mobile (free)', 1, 'active', 702, NOW() - INTERVAL 72000 MINUTE),
(16, 'N3-016', 2, 'Golden Hour Presets', 'golden-hour-presets', '8 warm, film-inspired Lightroom presets for portraits and travel.', 'Eight warm, film-inspired Lightroom presets for portraits and travel photos. They add soft golden tones while keeping skin natural. Each preset has a "lite" version for photos that are already warm.', '8 presets + 8 lite versions (.XMP)
Mobile DNG versions
Install guide', 129.00, 'assets/products/golden-hour-presets.jpg', 'golden-hour-presets.zip', 6291456, 'Adobe Lightroom Classic, Lightroom CC or Lightroom Mobile (free)', 0, 'active', 344, NOW() - INTERVAL 69120 MINUTE),
(17, 'N3-017', 2, 'Analog Film LUTs', 'analog-film-luts', '15 .CUBE LUTs emulating classic film stocks for Premiere, Resolve and CapCut PC.', 'Fifteen .CUBE LUTs that emulate classic film stocks for video. Apply them as a creative look after your basic colour correction. Tested on footage from phones, mirrorless cameras and drones.', '15 LUTs (.CUBE, 33-point)
Log and Rec.709 versions
How-to-apply guide for each editor', 199.00, 'assets/products/analog-film-luts.jpg', 'analog-film-luts.zip', 30408704, 'Premiere Pro, DaVinci Resolve, Final Cut Pro or CapCut PC', 0, 'active', 265, NOW() - INTERVAL 66240 MINUTE),
(18, 'N3-018', 2, 'Kodachrome-Style Mobile Presets', 'kodachrome-style-mobile-presets', '6 DNG presets for Lightroom Mobile — one-tap retro colour.', 'Six DNG presets for Lightroom Mobile that give photos a one-tap retro colour look inspired by classic slide film. Import once and they stay in your presets panel. No desktop computer needed.', '6 mobile presets (.DNG)
Step-by-step phone install guide', 79.00, 'assets/products/kodachrome-style-mobile-presets.jpg', 'kodachrome-style-mobile-presets.zip', 25165824, 'Adobe Lightroom Mobile (free version works)', 0, 'active', 591, NOW() - INTERVAL 63360 MINUTE),
(19, 'N3-019', 3, 'YouTube Thumbnail Kit', 'youtube-thumbnail-kit', '20 editable PSD/Canva thumbnail templates built for high click-through.', 'Twenty editable thumbnail templates built for high click-through: big readable titles, strong contrast and clear focal points. Available as PSD and Canva links, so you can edit on desktop or phone. Includes a guide on what makes thumbnails get clicked.', '20 thumbnail PSDs (1280×720)
20 Canva template links
Thumbnail best-practices guide', 149.00, 'assets/products/youtube-thumbnail-kit.jpg', 'youtube-thumbnail-kit.zip', 420478976, 'Adobe Photoshop CC 2019 or newer, or a free Canva account', 1, 'active', 433, NOW() - INTERVAL 60480 MINUTE),
(20, 'N3-020', 3, 'Resume & Portfolio Templates', 'resume-portfolio-templates', '6 clean resume and portfolio layouts (Canva, Figma, DOCX) for students and creatives.', 'Six clean resume and portfolio layouts for students and creatives applying for internships or first jobs. Each design comes in Canva, Figma and Word formats. They are ATS-friendly: real text, no text-in-images.', '6 resume designs (Canva, Figma, DOCX)
3 one-page portfolio layouts
Cover letter template
Writing tips sheet', 129.00, 'assets/products/resume-portfolio-templates.jpg', 'resume-portfolio-templates.zip', 419430400, 'Canva (free), Figma (free) or Microsoft Word', 0, 'active', 512, NOW() - INTERVAL 57600 MINUTE),
(21, 'N3-021', 3, 'Org Pubmat Template Pack', 'org-pubmat-template-pack', '25 student-organization pubmat templates for Canva and PSD.', 'Twenty-five publication-material templates made for student organizations: announcements, events, congratulations posts and quote cards. Every template follows one style system, so your org page stays consistent all semester. Includes editable Canva and PSD versions.', '25 pubmat templates (Canva + PSD)
Square and story sizes
Org colour-swap guide
Caption writing checklist', 199.00, 'assets/products/org-pubmat-template-pack.jpg', 'org-pubmat-template-pack.zip', 418381824, 'Canva (free) or Adobe Photoshop CC 2019 or newer', 1, 'active', 655, NOW() - INTERVAL 54720 MINUTE),
(22, 'N3-022', 3, 'Brand Identity Starter Kit', 'brand-identity-starter-kit', 'Logo grid, colour palette, typography sheet and social kit templates in Figma.', 'A Figma starter kit for building a small brand identity: logo construction grid, colour palette sheet, typography scale and social media kit templates. Duplicate the file and fill in your brand. Ideal for freelancers presenting their first brand guide.', 'Figma file with 12 brand-guide pages
Logo grid + clear-space templates
Social media kit (6 templates)
Client presentation deck', 249.00, 'assets/products/brand-identity-starter-kit.jpg', 'brand-identity-starter-kit.zip', 417333248, 'Figma (free plan works)', 0, 'active', 187, NOW() - INTERVAL 51840 MINUTE),
(23, 'N3-023', 4, 'Lyric Video Templates', 'lyric-video-templates', '8 kinetic-typography lyric video templates for After Effects.', 'Eight kinetic-typography lyric video templates for After Effects. Paste your lyrics, set the beat markers and render. Each template has full-HD and vertical versions for Reels and TikTok.', '8 AEP templates (1080p + 9:16)
Beat-marker tutorial
Free font list', 199.00, 'assets/products/lyric-video-templates.jpg', 'lyric-video-templates.zip', 982515712, 'Adobe After Effects CC 2021 or newer (no plugins needed)', 0, 'active', 143, NOW() - INTERVAL 48960 MINUTE),
(24, 'N3-024', 4, 'Light Leaks & Lens Flares', 'light-leaks-lens-flares', '40 4K light leak, flare and dust overlays (MP4, screen blend mode).', 'Forty 4K light leak, lens flare and dust overlays shot on real lenses. Put them on top of your footage and set the blend mode to Screen or Add. They work in every editor, including mobile apps that support overlays.', '40 overlay clips (MP4, 4K)
Preview contact sheet
Blend-mode guide', 129.00, 'assets/products/light-leaks-lens-flares.jpg', 'light-leaks-lens-flares.zip', 1421869056, 'Any video editor with blend modes (Premiere, Resolve, Final Cut, CapCut)', 0, 'active', 298, NOW() - INTERVAL 46080 MINUTE),
(25, 'N3-025', 4, 'Smooth Zoom Transitions', 'smooth-zoom-transitions', '30 drag-and-drop zoom, spin and whip transitions for Premiere Pro and CapCut PC.', 'Thirty drag-and-drop zoom, spin and whip transitions for fast, energetic edits. Motion blur is built in, so cuts feel smooth even at 24fps. Includes both Premiere Pro presets and CapCut PC project files.', '30 transitions (Premiere presets)
CapCut PC project versions
Install tutorial', 149.00, 'assets/products/smooth-zoom-transitions.jpg', 'smooth-zoom-transitions.zip', 1861222400, 'Adobe Premiere Pro CC 2021 or newer, or CapCut PC', 0, 'active', 366, NOW() - INTERVAL 43200 MINUTE),
(26, 'N3-026', 4, 'Animated Lower Thirds', 'animated-lower-thirds', '20 minimal animated name/title bars (MOGRT for Premiere, AEP for After Effects).', 'Twenty minimal animated lower thirds for interviews, vlogs and school presentations. Edit names, colours and timing straight from the Essential Graphics panel. Clean design that stays readable on small phone screens.', '20 MOGRT files for Premiere Pro
20 AEP versions for After Effects
Customisation guide', 99.00, 'assets/products/animated-lower-thirds.jpg', 'animated-lower-thirds.zip', 727711744, 'Adobe Premiere Pro CC 2021+ or After Effects CC 2021+', 0, 'active', 241, NOW() - INTERVAL 40320 MINUTE),
(27, 'N3-027', 5, 'Cinematic SFX Bundle', 'cinematic-sfx-bundle', '150 royalty-free whooshes, hits, risers and glitch sounds (WAV, 48kHz).', 'One hundred fifty royalty-free sound effects for trailers, reels and transitions: whooshes, impacts, risers, glitches and UI clicks. Every file is mastered, trimmed and named by type. Use them in personal and commercial projects.', '150 sound effects (WAV, 48kHz/24-bit)
Organised by category
Royalty-free licence certificate', 179.00, 'assets/products/cinematic-sfx-bundle.jpg', 'cinematic-sfx-bundle.zip', 149946368, 'Any audio or video editor that imports WAV files', 1, 'active', 547, NOW() - INTERVAL 37440 MINUTE),
(28, 'N3-028', 5, 'Lo-Fi Beats for Creators', 'lo-fi-beats-for-creators', '10 royalty-free lo-fi tracks with loopable 30s cuts, for vlogs and reels.', 'Ten royalty-free lo-fi background tracks with loopable 30-second cuts for vlogs, study videos and reels. Each track comes as a full version and a shorter edit. Safe to use on YouTube, TikTok and Instagram.', '10 full tracks (WAV + MP3)
10 loopable 30s cuts
Licence certificate for monetised videos', 149.00, 'assets/products/lo-fi-beats-for-creators.jpg', 'lo-fi-beats-for-creators.zip', 85983232, 'Any audio or video editor that imports WAV/MP3 files', 0, 'active', 318, NOW() - INTERVAL 34560 MINUTE),
(29, 'N3-029', 6, 'Phone & Laptop Mockups', 'phone-laptop-mockups', '12 smart-object PSD mockups (phone, laptop, tablet) for app and web designs.', 'Twelve smart-object mockups for showing app and web designs on a phone, laptop or tablet. Paste your screenshot into the smart object and the perspective, reflections and shadows update automatically. Backgrounds are on separate layers.', '12 PSD mockups (5000px)
Smart-object screens
Separate shadow + background layers', 129.00, 'assets/products/phone-laptop-mockups.jpg', 'phone-laptop-mockups.zip', 472907776, 'Adobe Photoshop CC 2019 or newer (or Photopea, free)', 0, 'active', 276, NOW() - INTERVAL 31680 MINUTE),
(30, 'N3-030', 6, 'Streetwear Apparel Mockups', 'streetwear-apparel-mockups', '10 PSD t-shirt, hoodie and tote bag mockups with realistic folds and shadows.', 'Ten PSD mockups for t-shirts, hoodies and tote bags with realistic folds, shadows and fabric texture. Change the garment colour with one click and drop your print into the smart object. Perfect for merch drops and org shirts.', '10 PSD apparel mockups (4500px)
One-click colour change
Smart-object print areas', 179.00, 'assets/products/streetwear-apparel-mockups.jpg', 'streetwear-apparel-mockups.zip', 597688320, 'Adobe Photoshop CC 2019 or newer (or Photopea, free)', 0, 'active', 233, NOW() - INTERVAL 28800 MINUTE);

INSERT INTO orders (id, order_no, user_id, subtotal, discount, total, payment_method, payment_ref, amount_paid, verified_at, status, admin_note, created_at, updated_at) VALUES
(1, 'N3-2026-000001', 4, 398.00, 0.00, 398.00, 'bank', 'TRX510234800', 398.00, NOW() - INTERVAL 40680 MINUTE, 'completed', NULL, NOW() - INTERVAL 40824 MINUTE, NOW() - INTERVAL 40536 MINUTE),
(2, 'N3-2026-000002', 6, 258.00, 0.00, 258.00, 'gcash', '8729095162387', 258.00, NULL, 'pending', NULL, NOW() - INTERVAL 39744 MINUTE, NOW() - INTERVAL 39456 MINUTE),
(3, 'N3-2026-000003', 3, 248.00, 0.00, 248.00, 'bank', 'TRX816189220', 248.00, NOW() - INTERVAL 39038 MINUTE, 'completed', NULL, NOW() - INTERVAL 39182 MINUTE, NOW() - INTERVAL 38894 MINUTE),
(4, 'N3-2026-000004', 3, 407.00, 0.00, 407.00, 'bank', 'TRX261021083', 407.00, NOW() - INTERVAL 38534 MINUTE, 'completed', NULL, NOW() - INTERVAL 38678 MINUTE, NOW() - INTERVAL 38390 MINUTE),
(5, 'N3-2026-000005', 3, 347.00, 0.00, 347.00, 'maya', 'PDPPQU4VKUY7', 347.00, NULL, 'pending', NULL, NOW() - INTERVAL 38304 MINUTE, NOW() - INTERVAL 38016 MINUTE),
(6, 'N3-2026-000006', 8, 129.00, 0.00, 129.00, 'maya', 'R95KKBZBGG8K', 129.00, NULL, 'cancelled', 'We could not match this reference number to a received payment.', NOW() - INTERVAL 37771 MINUTE, NOW() - INTERVAL 37483 MINUTE),
(7, 'N3-2026-000007', 6, 248.00, 0.00, 248.00, 'bank', 'TRX972426244', 248.00, NOW() - INTERVAL 37094 MINUTE, 'completed', NULL, NOW() - INTERVAL 37238 MINUTE, NOW() - INTERVAL 36950 MINUTE),
(8, 'N3-2026-000008', 5, 577.00, 0.00, 577.00, 'bank', 'TRX739314154', 577.00, NULL, 'pending', NULL, NOW() - INTERVAL 35323 MINUTE, NOW() - INTERVAL 35035 MINUTE),
(9, 'N3-2026-000009', 8, 179.00, 0.00, 179.00, 'gcash', '1740340951381', 179.00, NOW() - INTERVAL 33725 MINUTE, 'completed', NULL, NOW() - INTERVAL 33869 MINUTE, NOW() - INTERVAL 33581 MINUTE),
(10, 'N3-2026-000010', 8, 149.00, 0.00, 149.00, 'gcash', '4228472367525', 149.00, NULL, 'pending', NULL, NOW() - INTERVAL 29635 MINUTE, NOW() - INTERVAL 29347 MINUTE),
(11, 'N3-2026-000011', 8, 199.00, 0.00, 199.00, 'bank', 'TRX942081905', 199.00, NOW() - INTERVAL 29059 MINUTE, 'completed', NULL, NOW() - INTERVAL 29203 MINUTE, NOW() - INTERVAL 28915 MINUTE),
(12, 'N3-2026-000012', 3, 99.00, 0.00, 99.00, 'maya', 'SXWLM348THQP', 99.00, NOW() - INTERVAL 29045 MINUTE, 'completed', NULL, NOW() - INTERVAL 29189 MINUTE, NOW() - INTERVAL 28901 MINUTE),
(13, 'N3-2026-000013', 4, 129.00, 0.00, 129.00, 'bank', 'TRX189904160', 129.00, NOW() - INTERVAL 25358 MINUTE, 'paid', NULL, NOW() - INTERVAL 25502 MINUTE, NOW() - INTERVAL 25214 MINUTE),
(14, 'N3-2026-000014', 3, 129.00, 0.00, 129.00, 'bank', 'TRX489523653', 129.00, NOW() - INTERVAL 24682 MINUTE, 'completed', NULL, NOW() - INTERVAL 24826 MINUTE, NOW() - INTERVAL 24538 MINUTE),
(15, 'N3-2026-000015', 4, 278.00, 0.00, 278.00, 'gcash', '4873918114556', 278.00, NOW() - INTERVAL 22162 MINUTE, 'completed', NULL, NOW() - INTERVAL 22306 MINUTE, NOW() - INTERVAL 22018 MINUTE),
(16, 'N3-2026-000016', 3, 457.00, 0.00, 457.00, 'maya', '5UVAQ28AV9JW', 457.00, NOW() - INTERVAL 19973 MINUTE, 'completed', NULL, NOW() - INTERVAL 20117 MINUTE, NOW() - INTERVAL 19829 MINUTE),
(17, 'N3-2026-000017', 5, 278.00, 0.00, 278.00, 'gcash', '8360460559098', 278.00, NOW() - INTERVAL 19483 MINUTE, 'paid', NULL, NOW() - INTERVAL 19627 MINUTE, NOW() - INTERVAL 19339 MINUTE),
(18, 'N3-2026-000018', 6, 457.00, 0.00, 457.00, 'maya', 'C4E525P8PQ2Y', 457.00, NOW() - INTERVAL 18014 MINUTE, 'paid', NULL, NOW() - INTERVAL 18158 MINUTE, NOW() - INTERVAL 17870 MINUTE),
(19, 'N3-2026-000019', 4, 337.00, 0.00, 337.00, 'bank', 'TRX106024238', 337.00, NOW() - INTERVAL 17669 MINUTE, 'completed', NULL, NOW() - INTERVAL 17813 MINUTE, NOW() - INTERVAL 17525 MINUTE),
(20, 'N3-2026-000020', 6, 248.00, 0.00, 248.00, 'bank', 'TRX214446993', 248.00, NOW() - INTERVAL 17194 MINUTE, 'completed', NULL, NOW() - INTERVAL 17338 MINUTE, NOW() - INTERVAL 17050 MINUTE),
(21, 'N3-2026-000021', 5, 129.00, 0.00, 129.00, 'bank', 'TRX626744107', 129.00, NOW() - INTERVAL 16373 MINUTE, 'completed', NULL, NOW() - INTERVAL 16517 MINUTE, NOW() - INTERVAL 16229 MINUTE),
(22, 'N3-2026-000022', 6, 99.00, 0.00, 99.00, 'gcash', '7794449075448', 99.00, NOW() - INTERVAL 15394 MINUTE, 'completed', NULL, NOW() - INTERVAL 15538 MINUTE, NOW() - INTERVAL 15250 MINUTE),
(23, 'N3-2026-000023', 6, 99.00, 0.00, 99.00, 'maya', '77ULB7XU6GA5', 99.00, NOW() - INTERVAL 15322 MINUTE, 'completed', NULL, NOW() - INTERVAL 15466 MINUTE, NOW() - INTERVAL 15178 MINUTE),
(24, 'N3-2026-000024', 7, 198.00, 0.00, 198.00, 'gcash', '5917768072362', 198.00, NOW() - INTERVAL 14270 MINUTE, 'completed', NULL, NOW() - INTERVAL 14414 MINUTE, NOW() - INTERVAL 14126 MINUTE),
(25, 'N3-2026-000025', 4, 278.00, 0.00, 278.00, 'gcash', '9745467093052', 278.00, NOW() - INTERVAL 14170 MINUTE, 'paid', NULL, NOW() - INTERVAL 14314 MINUTE, NOW() - INTERVAL 14026 MINUTE),
(26, 'N3-2026-000026', 6, 149.00, 0.00, 149.00, 'gcash', '1442840116030', 149.00, NOW() - INTERVAL 12470 MINUTE, 'completed', NULL, NOW() - INTERVAL 12614 MINUTE, NOW() - INTERVAL 12326 MINUTE),
(27, 'N3-2026-000027', 7, 199.00, 0.00, 199.00, 'bank', 'TRX866850385', 199.00, NOW() - INTERVAL 12082 MINUTE, 'completed', NULL, NOW() - INTERVAL 12226 MINUTE, NOW() - INTERVAL 11938 MINUTE),
(28, 'N3-2026-000028', 4, 99.00, 0.00, 99.00, 'maya', '9QQVLFV24HLB', 99.00, NOW() - INTERVAL 10958 MINUTE, 'completed', NULL, NOW() - INTERVAL 11102 MINUTE, NOW() - INTERVAL 10814 MINUTE),
(29, 'N3-2026-000029', 3, 328.00, 0.00, 328.00, 'gcash', '1854277044189', 328.00, NOW() - INTERVAL 10915 MINUTE, 'completed', NULL, NOW() - INTERVAL 11059 MINUTE, NOW() - INTERVAL 10771 MINUTE),
(30, 'N3-2026-000030', 8, 577.00, 0.00, 577.00, 'gcash', '7066950442689', 577.00, NOW() - INTERVAL 10138 MINUTE, 'paid', NULL, NOW() - INTERVAL 10282 MINUTE, NOW() - INTERVAL 9994 MINUTE),
(31, 'N3-2026-000031', 2, 278.00, 0.00, 278.00, 'gcash', '7600380386939', 278.00, NOW() - INTERVAL 8784 MINUTE, 'paid', NULL, NOW() - INTERVAL 8928 MINUTE, NOW() - INTERVAL 8640 MINUTE),
(32, 'N3-2026-000032', 6, 199.00, 0.00, 199.00, 'bank', 'TRX119822857', 199.00, NULL, 'pending', NULL, NOW() - INTERVAL 6062 MINUTE, NOW() - INTERVAL 5774 MINUTE),
(33, 'N3-2026-000033', 7, 308.00, 0.00, 308.00, 'maya', 'G79JW5DXAW8Z', 308.00, NOW() - INTERVAL 5242 MINUTE, 'completed', NULL, NOW() - INTERVAL 5386 MINUTE, NOW() - INTERVAL 5098 MINUTE),
(34, 'N3-2026-000034', 4, 129.00, 0.00, 129.00, 'bank', 'TRX789206981', 129.00, NULL, 'cancelled', 'We could not match this reference number to a received payment.', NOW() - INTERVAL 4795 MINUTE, NOW() - INTERVAL 4507 MINUTE),
(35, 'N3-2026-000035', 2, 149.00, 0.00, 149.00, 'maya', '432FLFB4DZAS', 149.00, NULL, 'pending', NULL, NOW() - INTERVAL 576 MINUTE, NOW() - INTERVAL 288 MINUTE),
(36, 'N3-2026-000036', 3, 199.00, 0.00, 199.00, 'gcash', '8283409287347', 199.00, NOW() - INTERVAL 0 MINUTE, 'completed', NULL, NOW() - INTERVAL 115 MINUTE, NOW() - INTERVAL 0 MINUTE);

INSERT INTO order_items (order_id, product_id, product_name, unit_price) VALUES
(1, 23, 'Lyric Video Templates', 199.00),
(1, 1, 'Y2K Poster Pack', 199.00),
(2, 9, 'Creator Icon Pack', 79.00),
(2, 27, 'Cinematic SFX Bundle', 179.00),
(3, 15, 'Moody Manila Presets', 149.00),
(3, 26, 'Animated Lower Thirds', 99.00),
(4, 6, 'IG Story Templates', 129.00),
(4, 18, 'Kodachrome-Style Mobile Presets', 79.00),
(4, 21, 'Org Pubmat Template Pack', 199.00),
(5, 25, 'Smooth Zoom Transitions', 149.00),
(5, 16, 'Golden Hour Presets', 129.00),
(5, 14, 'Sticker & Badge Pack', 69.00),
(6, 11, 'Neon Glitch Text Effects', 129.00),
(7, 30, 'Streetwear Apparel Mockups', 179.00),
(7, 14, 'Sticker & Badge Pack', 69.00),
(8, 21, 'Org Pubmat Template Pack', 199.00),
(8, 6, 'IG Story Templates', 129.00),
(8, 22, 'Brand Identity Starter Kit', 249.00),
(9, 30, 'Streetwear Apparel Mockups', 179.00),
(10, 15, 'Moody Manila Presets', 149.00),
(11, 23, 'Lyric Video Templates', 199.00),
(12, 10, 'Cyber Gradients', 99.00),
(13, 2, 'Midnight Blue Presets', 129.00),
(14, 24, 'Light Leaks & Lens Flares', 129.00),
(15, 19, 'YouTube Thumbnail Kit', 149.00),
(15, 29, 'Phone & Laptop Mockups', 129.00),
(16, 11, 'Neon Glitch Text Effects', 129.00),
(16, 27, 'Cinematic SFX Bundle', 179.00),
(16, 19, 'YouTube Thumbnail Kit', 149.00),
(17, 2, 'Midnight Blue Presets', 129.00),
(17, 3, 'Cyber Social Pack', 149.00),
(18, 17, 'Analog Film LUTs', 199.00),
(18, 24, 'Light Leaks & Lens Flares', 129.00),
(18, 20, 'Resume & Portfolio Templates', 129.00),
(19, 18, 'Kodachrome-Style Mobile Presets', 79.00),
(19, 13, 'Chrome Type 3D Pack', 179.00),
(19, 9, 'Creator Icon Pack', 79.00),
(20, 5, 'Premiere Transitions', 149.00),
(20, 12, 'Halftone Texture Kit', 99.00),
(21, 11, 'Neon Glitch Text Effects', 129.00),
(22, 26, 'Animated Lower Thirds', 99.00),
(23, 7, 'VHS Overlays', 99.00),
(24, 14, 'Sticker & Badge Pack', 69.00),
(24, 11, 'Neon Glitch Text Effects', 129.00),
(25, 15, 'Moody Manila Presets', 149.00),
(25, 6, 'IG Story Templates', 129.00),
(26, 15, 'Moody Manila Presets', 149.00),
(27, 8, 'Event Poster Templates', 199.00),
(28, 10, 'Cyber Gradients', 99.00),
(29, 13, 'Chrome Type 3D Pack', 179.00),
(29, 28, 'Lo-Fi Beats for Creators', 149.00),
(30, 22, 'Brand Identity Starter Kit', 249.00),
(30, 5, 'Premiere Transitions', 149.00),
(30, 13, 'Chrome Type 3D Pack', 179.00),
(31, 2, 'Midnight Blue Presets', 129.00),
(31, 15, 'Moody Manila Presets', 149.00),
(32, 1, 'Y2K Poster Pack', 199.00),
(33, 13, 'Chrome Type 3D Pack', 179.00),
(33, 29, 'Phone & Laptop Mockups', 129.00),
(34, 20, 'Resume & Portfolio Templates', 129.00),
(35, 19, 'YouTube Thumbnail Kit', 149.00),
(36, 1, 'Y2K Poster Pack', 199.00);

INSERT INTO reviews (product_id, user_id, rating, comment, status, created_at) VALUES
(23, 4, 5, 'Clean files and well organised layers. Highly recommend.', 'visible', NOW() - INTERVAL 28800 MINUTE),
(2, 4, 5, 'Worth every peso — saved me hours of work.', 'visible', NOW() - INTERVAL 21600 MINUTE),
(19, 4, 5, 'Exactly what I needed for my org page. Super easy to edit.', 'visible', NOW() - INTERVAL 18720 MINUTE),
(29, 4, 3, 'Decent, but I had to tweak a lot to fit my style.', 'visible', NOW() - INTERVAL 11520 MINUTE),
(9, 4, 4, 'Great pack. The install guide helped a lot.', 'visible', NOW() - INTERVAL 15840 MINUTE),
(15, 4, 5, 'Exactly what I needed for my org page. Super easy to edit.', 'visible', NOW() - INTERVAL 7200 MINUTE),
(15, 3, 5, 'Used this for a client project and they loved it.', 'visible', NOW() - INTERVAL 14400 MINUTE),
(26, 3, 5, 'Used this for a client project and they loved it.', 'visible', NOW() - INTERVAL 11520 MINUTE),
(18, 3, 5, 'Clean files and well organised layers. Highly recommend.', 'visible', NOW() - INTERVAL 20160 MINUTE),
(21, 3, 5, 'Worth every peso — saved me hours of work.', 'visible', NOW() - INTERVAL 24480 MINUTE),
(10, 3, 5, 'Clean files and well organised layers. Highly recommend.', 'visible', NOW() - INTERVAL 15840 MINUTE),
(24, 3, 5, 'Exactly what I needed for my org page. Super easy to edit.', 'visible', NOW() - INTERVAL 1440 MINUTE),
(27, 3, 5, 'Exactly what I needed for my org page. Super easy to edit.', 'visible', NOW() - INTERVAL 7200 MINUTE),
(19, 3, 4, 'Great pack. The install guide helped a lot.', 'visible', NOW() - INTERVAL 21600 MINUTE),
(13, 3, 4, 'Looks great on my photos, a couple of presets are a bit strong.', 'visible', NOW() - INTERVAL 21600 MINUTE),
(1, 3, 5, 'Worth every peso — saved me hours of work.', 'visible', NOW() - INTERVAL 17280 MINUTE),
(14, 6, 5, 'Clean files and well organised layers. Highly recommend.', 'visible', NOW() - INTERVAL 20160 MINUTE),
(20, 6, 5, 'Used this for a client project and they loved it.', 'visible', NOW() - INTERVAL 11520 MINUTE),
(5, 6, 5, 'Worth every peso — saved me hours of work.', 'visible', NOW() - INTERVAL 27360 MINUTE),
(15, 6, 4, 'Looks great on my photos, a couple of presets are a bit strong.', 'visible', NOW() - INTERVAL 7200 MINUTE),
(23, 8, 5, 'Exactly what I needed for my org page. Super easy to edit.', 'visible', NOW() - INTERVAL 20160 MINUTE),
(22, 8, 4, 'Great pack. The install guide helped a lot.', 'visible', NOW() - INTERVAL 1440 MINUTE),
(5, 8, 4, 'Really good quality, just wish there were a few more variations.', 'visible', NOW() - INTERVAL 12960 MINUTE),
(2, 5, 5, 'Clean files and well organised layers. Highly recommend.', 'visible', NOW() - INTERVAL 21600 MINUTE),
(3, 5, 4, 'Looks great on my photos, a couple of presets are a bit strong.', 'visible', NOW() - INTERVAL 25920 MINUTE),
(11, 5, 5, 'Clean files and well organised layers. Highly recommend.', 'visible', NOW() - INTERVAL 5760 MINUTE),
(14, 7, 5, 'Exactly what I needed for my org page. Super easy to edit.', 'visible', NOW() - INTERVAL 27360 MINUTE),
(8, 7, 3, 'Decent, but I had to tweak a lot to fit my style.', 'visible', NOW() - INTERVAL 5760 MINUTE),
(13, 7, 5, 'Worth every peso — saved me hours of work.', 'visible', NOW() - INTERVAL 12960 MINUTE),
(15, 2, 5, 'Worth every peso — saved me hours of work.', 'visible', NOW() - INTERVAL 24480 MINUTE),
(2, 2, 5, 'My night shots finally look the way I imagined. The mobile versions work great too.', 'visible', NOW() - INTERVAL 5760 MINUTE);

INSERT INTO wishlists (user_id, product_id, added_at) VALUES
(2, 21, NOW() - INTERVAL 4320 MINUTE),
(2, 27, NOW() - INTERVAL 2880 MINUTE),
(3, 13, NOW() - INTERVAL 12960 MINUTE);

INSERT INTO cart_items (user_id, product_id, added_at) VALUES
(2, 27, NOW() - INTERVAL 1440 MINUTE);

INSERT INTO inquiries (user_id, name, email, order_no, subject, message, status, admin_reply, replied_at, created_at) VALUES
(2, 'Casey Lim', 'customer@n3xus.test', 'N3-2026-000031', 'Where do I find my downloads?', 'Hi! I paid for my order but I am not sure where the files are. Thanks!', 'resolved', 'Hi Casey! Go to My Account → Orders, open your paid order and click Download next to each item. — N3XUS Support', NOW() - INTERVAL 6480 MINUTE, NOW() - INTERVAL 7200 MINUTE),
(NULL, 'Guest Visitor', 'guest.visitor@n3xus.test', NULL, 'Do you offer student discounts?', 'Hello, I am a student and I would like to buy the Org Pubmat pack for our organization. Is there a discount?', 'new', NULL, NULL, NOW() - INTERVAL 1440 MINUTE),
(5, 'Carlo Mendoza', 'carlo.mendoza@n3xus.test', NULL, 'Request: more audio packs', 'The Cinematic SFX Bundle is great. Any plans for a UI sound pack?', 'read', NULL, NULL, NOW() - INTERVAL 4320 MINUTE);

INSERT INTO team_members (name, role, bio, photo, sort_order) VALUES
('Denver Reyes', 'Project Lead & Front-End Developer', 'Leads the team and builds the storefront: the design system, page layouts, animations and the light and dark themes.', 'assets/img/team/member1.jpg', 10),
('Joshua Rei Cofreros', 'Back-End Developer', 'Builds the PHP behind checkout, payment-proof uploads, orders, secure downloads and the JSON APIs.', 'assets/img/team/member2.jpg', 20),
('Austin Calcita', 'Database Engineer', 'Designs the MySQL schema, table relationships and ERD, and prepares the product and sample data.', 'assets/img/team/member3.jpg', 30),
('Aira Peralta', 'Quality Assurance Lead', 'Plans and runs the test cases (security, validation, payments and mobile layouts) and tracks every bug to a fix.', 'assets/img/team/member4.jpg', 40),
('Allen Adrian Magluyan', 'Technical Writer', 'Writes the README, user guide, ERD notes and presentation script, and keeps the change log up to date.', 'assets/img/team/member5.jpg', 50),
('Isaiah Anduyan', 'Deployment & Release Engineer', 'Sets up the InfinityFree hosting, publishes each release and runs the post-launch checks.', 'assets/img/team/member6.jpg', 60);

INSERT INTO settings (setting_key, setting_value) VALUES
('support_email', 'support@n3xus.test'),
('announcement', 'Payments are verified by our team within 24 hours. Need help? Message support any time.'),
('pay_gcash_name', 'N3XUS Market'),
('pay_gcash_number', '0917 123 4567'),
('pay_maya_name', 'N3XUS Market'),
('pay_maya_number', '0917 123 4567'),
('pay_bank_name', 'BDO Unibank'),
('pay_bank_account_name', 'N3XUS Market'),
('pay_bank_account_number', '0012 3456 7890'),
('hero_tagline', 'Presets, templates, overlays, sound and graphics for designers, editors and creators — made affordable for students and freelancers.');

INSERT INTO activity_logs (admin_id, action, entity, entity_id, details, created_at) VALUES
(1, 'seed', 'system', NULL, 'Database imported', NOW() - INTERVAL 14 MINUTE);

SET FOREIGN_KEY_CHECKS = 1;
