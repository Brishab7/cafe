-- Pokhara Cafe database schema will be added here.
-- pokhara-cafe/database.sql
CREATE DATABASE IF NOT EXISTS pokhara_cafe
  CHARACTER SET utf8mb4
  COLLATE utf8mb4_unicode_ci;

USE pokhara_cafe;

-- 1. Admin Users
CREATE TABLE admin_users (
    id INT UNSIGNED AUTO_INCREMENT PRIMARY KEY,
    username VARCHAR(60) NOT NULL UNIQUE,
    email VARCHAR(120) NOT NULL UNIQUE,
    password_hash VARCHAR(255) NOT NULL,
    role ENUM('owner', 'staff') NOT NULL DEFAULT 'staff',
    login_attempts TINYINT UNSIGNED NOT NULL DEFAULT 0,
    locked_until DATETIME NULL,
    created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP
) ENGINE=InnoDB;

-- 2. Menu Categories
CREATE TABLE menu_categories (
    id INT UNSIGNED AUTO_INCREMENT PRIMARY KEY,
    name VARCHAR(100) NOT NULL,
    slug VARCHAR(120) NOT NULL UNIQUE,
    display_order INT NOT NULL DEFAULT 0,
    created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
    INDEX idx_order (display_order)
) ENGINE=InnoDB;

-- 3. Menu Products
CREATE TABLE menu_products (
    id INT UNSIGNED AUTO_INCREMENT PRIMARY KEY,
    category_id INT UNSIGNED NOT NULL,
    name VARCHAR(150) NOT NULL,
    slug VARCHAR(170) NOT NULL UNIQUE,
    description TEXT NOT NULL,
    price_npr DECIMAL(10, 2) NOT NULL,
    image_path VARCHAR(255) NULL,
    is_available TINYINT(1) NOT NULL DEFAULT 1,
    is_featured TINYINT(1) NOT NULL DEFAULT 0,
    view_count INT UNSIGNED NOT NULL DEFAULT 0,
    created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
    updated_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP,
    CONSTRAINT fk_product_category FOREIGN KEY (category_id)
        REFERENCES menu_categories(id) ON DELETE RESTRICT ON UPDATE CASCADE,
    INDEX idx_category (category_id),
    INDEX idx_featured (is_featured),
    INDEX idx_available (is_available)
) ENGINE=InnoDB;

-- 4. Table Reservations
CREATE TABLE reservations (
    id INT UNSIGNED AUTO_INCREMENT PRIMARY KEY,
    reference_code VARCHAR(20) NOT NULL UNIQUE,
    customer_name VARCHAR(120) NOT NULL,
    phone VARCHAR(30) NOT NULL,
    reservation_date DATE NOT NULL,
    reservation_time TIME NOT NULL,
    guests TINYINT UNSIGNED NOT NULL,
    special_requests TEXT NULL,
    status ENUM('pending', 'confirmed', 'rejected', 'cancelled') NOT NULL DEFAULT 'pending',
    created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
    updated_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP,
    INDEX idx_date_status (reservation_date, status),
    INDEX idx_slot (reservation_date, reservation_time, status)
) ENGINE=InnoDB;

-- 5. Customer Messages
CREATE TABLE customer_messages (
    id INT UNSIGNED AUTO_INCREMENT PRIMARY KEY,
    name VARCHAR(120) NOT NULL,
    email VARCHAR(120) NOT NULL,
    phone VARCHAR(30) NULL,
    subject VARCHAR(150) NOT NULL,
    message TEXT NOT NULL,
    is_read TINYINT(1) NOT NULL DEFAULT 0,
    created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
    INDEX idx_read (is_read)
) ENGINE=InnoDB;

-- 6. Customer Feedback / Testimonials
CREATE TABLE customer_feedback (
    id INT UNSIGNED AUTO_INCREMENT PRIMARY KEY,
    customer_name VARCHAR(120) NOT NULL,
    rating TINYINT UNSIGNED NOT NULL CHECK (rating BETWEEN 1 AND 5),
    comment TEXT NOT NULL,
    is_approved TINYINT(1) NOT NULL DEFAULT 0,
    created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
    INDEX idx_approved (is_approved)
) ENGINE=InnoDB;

-- 7. Gallery Images
CREATE TABLE gallery_images (
    id INT UNSIGNED AUTO_INCREMENT PRIMARY KEY,
    title VARCHAR(150) NOT NULL,
    category ENUM('interior', 'coffee', 'food', 'moments') NOT NULL DEFAULT 'interior',
    image_path VARCHAR(255) NOT NULL,
    display_order INT NOT NULL DEFAULT 0,
    created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
    INDEX idx_gallery_cat (category, display_order)
) ENGINE=InnoDB;

-- 8. Website Settings
CREATE TABLE site_settings (
    setting_key VARCHAR(80) PRIMARY KEY,
    setting_value TEXT NOT NULL,
    updated_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP
) ENGINE=InnoDB;

-- 9. Visitor & Product Analytics
CREATE TABLE page_views (
    id BIGINT UNSIGNED AUTO_INCREMENT PRIMARY KEY,
    page_path VARCHAR(150) NOT NULL,
    product_id INT UNSIGNED NULL,
    visitor_hash CHAR(64) NOT NULL,
    viewed_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
    CONSTRAINT fk_view_product FOREIGN KEY (product_id)
        REFERENCES menu_products(id) ON DELETE SET NULL,
    INDEX idx_page_date (page_path, viewed_at),
    INDEX idx_visitor_date (visitor_hash, viewed_at)
) ENGINE=InnoDB;

-- Seed Mandatory Menu Categories
INSERT INTO menu_categories (name, slug, display_order) VALUES
('Hot Coffee', 'hot-coffee', 1),
('Cold Coffee', 'cold-coffee', 2),
('Espresso Collection', 'espresso-collection', 3),
('Tea and Special Drinks', 'tea-and-special-drinks', 4),
('Milkshakes and Refreshments', 'milkshakes-and-refreshments', 5),
('Bakery and Desserts', 'bakery-and-desserts', 6),
('Snacks', 'snacks', 7),
('Main Course and Meals', 'main-course-and-meals', 8);

-- Seed Default Website Settings
INSERT INTO site_settings (setting_key, setting_value) VALUES
('cafe_name', 'POKHARA CAFE'),
('logo_path', ''),
('address', 'Lakeside Road, Ward 6, Pokhara 33700, Nepal'),
('phone', '+977 9800000000'),
('whatsapp', '9779800000000'),
('email', 'hello@pokharacafe.com'),
('opening_hours', 'Daily: 7:00 AM – 10:00 PM'),
('instagram_url', 'https://instagram.com/pokharacafe'),
('facebook_url', 'https://facebook.com/pokharacafe'),
('maps_embed_url', 'https://www.google.com/maps/embed?pb=!1m18!1m12!1m3!1d3515.7020420000003!2d83.9570!3d28.2096!2m3!1f0!2f0!3f0!3m2!1i1024!2i768!4f13.1!3m3!1m2!1s0x3995951e9cb06035%3A0x8670a033b4104675!2sLakeside%2C%20Pokhara!5e0!3m2!1sen!2snp!4v1700000000000'),
('maps_directions_url', 'https://maps.google.com/?q=Lakeside+Pokhara+Nepal'),
('homepage_intro', 'Nestled in the serene heart of Pokhara, Pokhara Cafe is a minimalist white-themed sanctuary built around specialty Himalayan coffee, artisanal bakery, and unhurried conversation.'),
('max_guests_per_slot', '24');