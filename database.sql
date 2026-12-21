
CREATE DATABASE IF NOT EXISTS pokhara_cafe CHARACTER SET utf8mb4;
USE pokhara_cafe;
CREATE TABLE IF NOT EXISTS categories(id INT AUTO_INCREMENT PRIMARY KEY,name VARCHAR(120) UNIQUE NOT NULL,sort_order INT DEFAULT 0);
CREATE TABLE IF NOT EXISTS menu_items(id INT AUTO_INCREMENT PRIMARY KEY,category_id INT NOT NULL,name VARCHAR(160) NOT NULL,description TEXT,price DECIMAL(10,2) NOT NULL,is_available TINYINT DEFAULT 1,is_featured TINYINT DEFAULT 0,created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP,FOREIGN KEY(category_id) REFERENCES categories(id) ON DELETE CASCADE);
CREATE TABLE IF NOT EXISTS reservations(id INT AUTO_INCREMENT PRIMARY KEY,reference VARCHAR(20) UNIQUE NOT NULL,name VARCHAR(120) NOT NULL,phone VARCHAR(30) NOT NULL,email VARCHAR(160),guests INT NOT NULL,reserve_date DATE NOT NULL,reserve_time TIME NOT NULL,note TEXT,status ENUM('pending','confirmed','cancelled') DEFAULT 'pending',created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP);
CREATE TABLE IF NOT EXISTS feedback(id INT AUTO_INCREMENT PRIMARY KEY,name VARCHAR(120) NOT NULL,email VARCHAR(160),message TEXT NOT NULL,is_read TINYINT DEFAULT 0,created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP);
CREATE TABLE IF NOT EXISTS gallery(id INT AUTO_INCREMENT PRIMARY KEY,title VARCHAR(160),image_path VARCHAR(255) NOT NULL,sort_order INT DEFAULT 0);
CREATE TABLE IF NOT EXISTS settings(setting_key VARCHAR(80) PRIMARY KEY,setting_value TEXT);
CREATE TABLE IF NOT EXISTS admin_users(id INT AUTO_INCREMENT PRIMARY KEY,username VARCHAR(80) UNIQUE NOT NULL,password_hash VARCHAR(255) NOT NULL);
INSERT IGNORE INTO categories(name,sort_order) VALUES
('Hot Coffee',1),('Cold Coffee',2),('Espresso Collection',3),('Tea and Special Drinks',4),
('Milkshakes and Refreshments',5),('Bakery and Desserts',6),('Snacks',7),('Main Course and Meals',8);
INSERT INTO menu_items(category_id,name,description,price,is_featured)
SELECT id,'Cappuccino','Espresso, steamed milk and velvet foam.',280,1 FROM categories WHERE name='Hot Coffee';
INSERT INTO menu_items(category_id,name,description,price,is_featured)
SELECT id,'Cold Brew','Slow-steeped 18 hours, served chilled.',320,1 FROM categories WHERE name='Cold Coffee';
INSERT INTO menu_items(category_id,name,description,price)
SELECT id,'Butter Croissant','Flaky, baked fresh every morning.',220 FROM categories WHERE name='Bakery and Desserts';
INSERT INTO settings(setting_key,setting_value) VALUES
('cafe_name','Pokhara Cafe'),('address','Lakeside Road, Ward 6, Pokhara 33700, Nepal'),
('hours','Daily: 7:00 AM - 10:00 PM'),('email','hello@pokharacafe.com')
ON DUPLICATE KEY UPDATE setting_value=VALUES(setting_value);
-- Create admin (replace hash): INSERT INTO admin_users(username,password_hash) VALUES('admin','PASTE_PASSWORD_HASH_HERE');
