CREATE DATABASE IF NOT EXISTS oldmoney_store CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci;
USE oldmoney_store;

CREATE TABLE IF NOT EXISTS admins (
 id INT UNSIGNED AUTO_INCREMENT PRIMARY KEY,
 name VARCHAR(120) NOT NULL,
 email VARCHAR(190) NOT NULL UNIQUE,
 password_hash VARCHAR(255) NOT NULL,
 created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP
) ENGINE=InnoDB;

CREATE TABLE IF NOT EXISTS products (
 id INT UNSIGNED AUTO_INCREMENT PRIMARY KEY,
 name VARCHAR(180) NOT NULL,
 category ENUM('Clothing','Shoes','Watches','Perfumes') NOT NULL,
 description TEXT,
 price DECIMAL(10,2) NOT NULL,
 stock INT NOT NULL DEFAULT 0,
 image VARCHAR(500),
 featured TINYINT(1) NOT NULL DEFAULT 0,
 active TINYINT(1) NOT NULL DEFAULT 1,
 created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
 INDEX(category), INDEX(active)
) ENGINE=InnoDB;

CREATE TABLE IF NOT EXISTS orders (
 id INT UNSIGNED AUTO_INCREMENT PRIMARY KEY,
 order_number VARCHAR(40) NOT NULL UNIQUE,
 customer_name VARCHAR(120) NOT NULL,
 email VARCHAR(190) NOT NULL,
 phone VARCHAR(30) NOT NULL,
 address VARCHAR(255) NOT NULL,
 city VARCHAR(100) NOT NULL,
 postal_code VARCHAR(20),
 note VARCHAR(500),
 payment_method ENUM('cash_on_delivery','bank_transfer') NOT NULL,
 total DECIMAL(10,2) NOT NULL,
 status ENUM('pending','processing','shipped','completed','cancelled') NOT NULL DEFAULT 'pending',
 cancelled_at DATETIME NULL,
 created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
 INDEX(email), INDEX(status)
) ENGINE=InnoDB;

CREATE TABLE IF NOT EXISTS order_items (
 id INT UNSIGNED AUTO_INCREMENT PRIMARY KEY,
 order_id INT UNSIGNED NOT NULL,
 product_id INT UNSIGNED NULL,
 product_name VARCHAR(180) NOT NULL,
 unit_price DECIMAL(10,2) NOT NULL,
 quantity INT NOT NULL,
 line_total DECIMAL(10,2) NOT NULL,
 CONSTRAINT fk_order_items_order FOREIGN KEY(order_id) REFERENCES orders(id) ON DELETE CASCADE,
 CONSTRAINT fk_order_items_product FOREIGN KEY(product_id) REFERENCES products(id) ON DELETE SET NULL
) ENGINE=InnoDB;

INSERT INTO products(name,category,description,price,stock,image,featured) VALUES
('The Riviera Knit Polo','Clothing','A refined cotton knit polo with a relaxed silhouette and considered finishing.',69.00,18,'https://images.unsplash.com/photo-1627225924765-552d49cf47ad?w=900&q=85',1),
('The Everyday Oxford','Clothing','Crisp cotton, clean lines and a timeless fit for everyday wear.',59.00,25,'https://images.unsplash.com/photo-1598033129183-c4f50c736f10?w=900&q=85',1),
('The Atelier Leather Sneaker','Shoes','Minimal leather sneakers designed to work with almost everything.',99.00,14,'https://images.unsplash.com/photo-1549298916-b41d501d3772?w=900&q=85',1),
('The Heritage Timepiece','Watches','A classic dial and understated case make this a forever accessory.',189.00,8,'https://images.unsplash.com/photo-1524592094714-0f0654e20314?w=900&q=85',1),
('No. 04 Eau de Parfum','Perfumes','A warm, balanced fragrance with woody notes and a quiet signature.',79.00,20,'https://images.unsplash.com/photo-1594035910387-fea47794261f?w=900&q=85',1),
('The Wool Overcoat','Clothing','A tailored outer layer with a clean profile and soft hand feel.',229.00,6,'https://images.unsplash.com/photo-1539533018447-63fcce2678e3?w=900&q=85',0),
('Suede Weekend Loafer','Shoes','An easy slip-on silhouette in a rich suede finish.',115.00,11,'https://images.unsplash.com/photo-1531310197839-ccf54634509e?w=900&q=85',0),
('The Minimalist Watch','Watches','A pared-back everyday watch with a versatile, elegant profile.',149.00,9,'https://images.unsplash.com/photo-1523275335684-37898b6baf30?w=900&q=85',0);
