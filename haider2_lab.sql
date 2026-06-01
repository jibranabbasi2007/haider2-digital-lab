-- ==============================================
-- HAIDER-2 DIGITAL LAB — COMPLETE DATABASE SCHEMA
-- Import this file into phpMyAdmin or run via MySQL CLI:
--   mysql -u root -p < haider2_lab.sql
-- ==============================================

CREATE DATABASE IF NOT EXISTS `haider2_lab`
  CHARACTER SET utf8mb4
  COLLATE utf8mb4_unicode_ci;

USE `haider2_lab`;

-- ─────────────────────────────────────────────
-- TABLE: contact_messages
-- ─────────────────────────────────────────────
DROP TABLE IF EXISTS `contact_messages`;
CREATE TABLE `contact_messages` (
  `id`           INT UNSIGNED     NOT NULL AUTO_INCREMENT,
  `name`         VARCHAR(120)     NOT NULL,
  `phone`        VARCHAR(30)      NOT NULL,
  `email`        VARCHAR(180)         NULL DEFAULT NULL,
  `service`      VARCHAR(80)          NULL DEFAULT NULL,
  `message`      TEXT             NOT NULL,
  `submitted_at` DATETIME         NOT NULL DEFAULT CURRENT_TIMESTAMP,
  `status`       ENUM('new','read','replied') NOT NULL DEFAULT 'new',
  PRIMARY KEY (`id`),
  KEY `idx_status`       (`status`),
  KEY `idx_submitted_at` (`submitted_at`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- ─────────────────────────────────────────────
-- TABLE: bookings
-- ─────────────────────────────────────────────
DROP TABLE IF EXISTS `bookings`;
CREATE TABLE `bookings` (
  `id`               INT UNSIGNED  NOT NULL AUTO_INCREMENT,
  `booking_ref`      VARCHAR(20)   NOT NULL,
  `client_name`      VARCHAR(120)  NOT NULL,
  `client_phone`     VARCHAR(30)   NOT NULL,
  `client_email`     VARCHAR(180)      NULL DEFAULT NULL,
  `event_type`       VARCHAR(60)   NOT NULL,
  `event_date`       DATE          NOT NULL,
  `event_location`   VARCHAR(255)  NOT NULL,
  `services`         VARCHAR(120)  NOT NULL COMMENT 'comma-separated: photography,videography,drone,album',
  `package`          VARCHAR(60)       NULL DEFAULT NULL,
  `guest_count`      SMALLINT UNSIGNED NULL DEFAULT NULL,
  `special_requests` TEXT              NULL DEFAULT NULL,
  `referral_source`  VARCHAR(60)       NULL DEFAULT NULL,
  `submitted_at`     DATETIME      NOT NULL DEFAULT CURRENT_TIMESTAMP,
  `status`           ENUM('pending','confirmed','completed','cancelled') NOT NULL DEFAULT 'pending',
  `notes`            TEXT              NULL DEFAULT NULL COMMENT 'Internal staff notes',
  PRIMARY KEY (`id`),
  UNIQUE KEY `uq_booking_ref` (`booking_ref`),
  KEY `idx_event_date`  (`event_date`),
  KEY `idx_status`      (`status`),
  KEY `idx_client_phone`(`client_phone`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- ─────────────────────────────────────────────
-- TABLE: gallery_items (for future CMS use)
-- ─────────────────────────────────────────────
DROP TABLE IF EXISTS `gallery_items`;
CREATE TABLE `gallery_items` (
  `id`          INT UNSIGNED NOT NULL AUTO_INCREMENT,
  `title`       VARCHAR(200) NOT NULL,
  `category`    ENUM('nikah','baraat','mehndi','walima','couple','portrait','landscape','event') NOT NULL,
  `image_url`   VARCHAR(500) NOT NULL,
  `caption`     VARCHAR(300)     NULL DEFAULT NULL,
  `sort_order`  SMALLINT     NOT NULL DEFAULT 0,
  `is_featured` TINYINT(1)   NOT NULL DEFAULT 0,
  `created_at`  DATETIME     NOT NULL DEFAULT CURRENT_TIMESTAMP,
  PRIMARY KEY (`id`),
  KEY `idx_category`   (`category`),
  KEY `idx_featured`   (`is_featured`),
  KEY `idx_sort_order` (`sort_order`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- ─────────────────────────────────────────────
-- TABLE: testimonials
-- ─────────────────────────────────────────────
DROP TABLE IF EXISTS `testimonials`;
CREATE TABLE `testimonials` (
  `id`          INT UNSIGNED NOT NULL AUTO_INCREMENT,
  `client_name` VARCHAR(120) NOT NULL,
  `event_label` VARCHAR(120)     NULL DEFAULT NULL,
  `rating`      TINYINT      NOT NULL DEFAULT 5,
  `review_text` TEXT         NOT NULL,
  `is_featured` TINYINT(1)   NOT NULL DEFAULT 0,
  `created_at`  DATETIME     NOT NULL DEFAULT CURRENT_TIMESTAMP,
  PRIMARY KEY (`id`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- ─────────────────────────────────────────────
-- TABLE: services
-- ─────────────────────────────────────────────
DROP TABLE IF EXISTS `services`;
CREATE TABLE `services` (
  `id`            INT UNSIGNED  NOT NULL AUTO_INCREMENT,
  `slug`          VARCHAR(80)   NOT NULL,
  `title`         VARCHAR(120)  NOT NULL,
  `description`   TEXT          NOT NULL,
  `starting_price` DECIMAL(10,2)    NULL DEFAULT NULL,
  `icon`          VARCHAR(10)       NULL DEFAULT NULL,
  `sort_order`    SMALLINT      NOT NULL DEFAULT 0,
  `is_active`     TINYINT(1)    NOT NULL DEFAULT 1,
  PRIMARY KEY (`id`),
  UNIQUE KEY `uq_slug` (`slug`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- ─────────────────────────────────────────────
-- SEED DATA — Services
-- ─────────────────────────────────────────────
INSERT INTO `services` (`slug`, `title`, `description`, `starting_price`, `icon`, `sort_order`) VALUES
('wedding-photography', 'Wedding Photography', 'Full nikah-to-walima coverage by our expert team.', 50000.00, '📸', 1),
('digital-printing',   'Digital Lab Printing', 'High-resolution prints, canvas, passport photos.', 30.00,    '🖨️', 2),
('videography',        'Videography',          '4K cinematic wedding films, drone footage.',        40000.00, '🎥', 3),
('photo-albums',       'Photo Albums',         'Luxury flush-mount albums handcrafted to last.',   15000.00, '🗂️', 4),
('portraits',          'Portrait Sessions',    'Studio or outdoor sessions at iconic locations.',   5000.00,  '👤', 5),
('photo-restoration',  'Photo Restoration',    'Restore old/damaged photos, colorization.',         1000.00,  '🖼️', 6);

-- ─────────────────────────────────────────────
-- SEED DATA — Sample testimonials
-- ─────────────────────────────────────────────
INSERT INTO `testimonials` (`client_name`, `event_label`, `rating`, `review_text`, `is_featured`) VALUES
('Fatima & Ahmed',  'Wedding — Skardu 2024',      5, 'The wedding photos exceeded every expectation. They captured every emotional moment beautifully. The Shangrila backdrop looked like a dream!', 1),
('Zara Hussain',    'Album Printing — 2024',       5, 'Best digital lab in all of Gilgit-Baltistan. Print quality is incredible and the team is so professional. Our album is a masterpiece.', 1),
('Khalid Mir',      'Photo Restoration — 2023',    5, 'They restored my parents old wedding photos to absolute perfection. I cried when I saw the results. Truly special work.', 0),
('Amna & Waseem',   'Wedding — Hunza 2024',        5, 'Worth every rupee and more. The team traveled to Hunza and captured the most breathtaking wedding photos we have ever seen.', 0),
('Hassan Karim',    'Portrait Session — 2024',     5, 'Booked a family portrait session at Shangrila. The photos came out so beautifully. Fast delivery and very professional team.', 0);

-- ─────────────────────────────────────────────
-- SEED DATA — Sample gallery items
-- ─────────────────────────────────────────────
INSERT INTO `gallery_items` (`title`, `category`, `image_url`, `caption`, `sort_order`, `is_featured`) VALUES
('Nikah Ceremony Skardu',        'nikah',     'https://images.unsplash.com/photo-1602673221577-0b56d7ce446b?w=800&q=80', 'Sacred vows at a Skardu nikah',        1, 1),
('Baraat Grand Entry',           'baraat',    'https://images.unsplash.com/photo-1465495976277-4387d4b0b4c6?w=800&q=80', 'The groom arrives in style',           2, 1),
('Mehndi Night Celebration',     'mehndi',    'https://images.unsplash.com/photo-1511285560929-80b456fea0bc?w=800&q=80', 'Colorful henna night celebration',     3, 1),
('Walima Reception',             'walima',    'https://images.unsplash.com/photo-1478147427282-58a87a433b40?w=800&q=80', 'Grand walima reception setup',         4, 1),
('Couple at Shangrila',          'couple',    'https://images.unsplash.com/photo-1519741497674-611481863552?w=800&q=80', 'Couple portrait at Shangrila Resort',  5, 1),
('Deosai Plains Landscape',      'landscape', 'https://images.unsplash.com/photo-1519741497674-611481863552?w=800&q=80', 'Deosai Plains golden hour',            6, 0),
('Bridal Portrait',              'portrait',  'https://images.unsplash.com/photo-1583939003579-730e3918a45a?w=800&q=80', 'Stunning bridal portrait session',     7, 1),
('Wedding Rings Detail',         'nikah',     'https://images.unsplash.com/photo-1606800052052-a08af7148866?w=800&q=80', 'The rings, close up',                  8, 0);

-- ─────────────────────────────────────────────
-- SAMPLE BOOKING (for testing)
-- ─────────────────────────────────────────────
INSERT INTO `bookings` (`booking_ref`,`client_name`,`client_phone`,`client_email`,`event_type`,`event_date`,`event_location`,`services`,`package`,`guest_count`,`special_requests`,`referral_source`,`status`) VALUES
('H2DL-TEST1','Test Client','03001234567','test@example.com','wedding','2025-08-15','Shangrila Resort, Skardu','photography,videography,drone','premium',200,'Please include drone shots of the lake.','google','pending');

