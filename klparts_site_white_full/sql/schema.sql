-- Create DB: CREATE DATABASE klparts_site CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci;
DROP TABLE IF EXISTS stock_alerts; DROP TABLE IF EXISTS promotion_items; DROP TABLE IF EXISTS promotions;
DROP TABLE IF EXISTS order_items; DROP TABLE IF EXISTS orders; DROP TABLE IF EXISTS cart_items; DROP TABLE IF EXISTS carts;
DROP TABLE IF EXISTS favorites; DROP TABLE IF EXISTS products; DROP TABLE IF EXISTS categories; DROP TABLE IF EXISTS users;

CREATE TABLE users(
  id INT AUTO_INCREMENT PRIMARY KEY,
  name VARCHAR(120) NOT NULL,
  email VARCHAR(160) UNIQUE NOT NULL,
  password_hash VARCHAR(255) NOT NULL,
  role ENUM('admin','customer') NOT NULL DEFAULT 'customer',
  phone VARCHAR(32),
  created_at DATETIME NOT NULL DEFAULT CURRENT_TIMESTAMP
);

CREATE TABLE categories(
  id INT AUTO_INCREMENT PRIMARY KEY,
  name VARCHAR(80) NOT NULL,
  slug VARCHAR(80) UNIQUE
);

CREATE TABLE products(
  id INT AUTO_INCREMENT PRIMARY KEY,
  sku VARCHAR(40) UNIQUE NOT NULL,
  name VARCHAR(180) NOT NULL,
  description TEXT,
  brand VARCHAR(80),
  price DECIMAL(10,2) NOT NULL,
  stock INT NOT NULL DEFAULT 0,
  category_id INT NULL,
  image_url VARCHAR(255),
  sales_count INT NOT NULL DEFAULT 0,
  created_at DATETIME NOT NULL DEFAULT CURRENT_TIMESTAMP,
  FOREIGN KEY (category_id) REFERENCES categories(id) ON DELETE SET NULL
);

CREATE TABLE carts(
  id INT AUTO_INCREMENT PRIMARY KEY,
  user_id INT NULL,
  status ENUM('open','checked_out') NOT NULL DEFAULT 'open',
  created_at DATETIME NOT NULL,
  updated_at DATETIME NOT NULL
);

CREATE TABLE cart_items(
  id INT AUTO_INCREMENT PRIMARY KEY,
  cart_id INT NOT NULL,
  product_id INT NOT NULL,
  qty INT NOT NULL,
  FOREIGN KEY (cart_id) REFERENCES carts(id) ON DELETE CASCADE,
  FOREIGN KEY (product_id) REFERENCES products(id) ON DELETE RESTRICT
);

CREATE TABLE orders(
  id INT AUTO_INCREMENT PRIMARY KEY,
  user_id INT NULL,
  order_code VARCHAR(40) UNIQUE NOT NULL,
  customer_name VARCHAR(160) NOT NULL,
  customer_email VARCHAR(160) NOT NULL,
  customer_phone VARCHAR(32),
  customer_doc VARCHAR(20),
  shipping_address TEXT,
  payment_method VARCHAR(40),
  status VARCHAR(32) NOT NULL DEFAULT 'pending',
  total DECIMAL(10,2) NOT NULL,
  discount_total DECIMAL(10,2) NOT NULL DEFAULT 0,
  payment_code3 CHAR(3) NULL,
  created_at DATETIME NOT NULL DEFAULT CURRENT_TIMESTAMP,
  FOREIGN KEY (user_id) REFERENCES users(id) ON DELETE SET NULL
);

CREATE TABLE order_items(
  id INT AUTO_INCREMENT PRIMARY KEY,
  order_id INT NOT NULL,
  product_id INT NOT NULL,
  sku VARCHAR(40) NOT NULL,
  name VARCHAR(180) NOT NULL,
  price DECIMAL(10,2) NOT NULL,
  quantity INT NOT NULL,
  FOREIGN KEY (order_id) REFERENCES orders(id) ON DELETE CASCADE,
  FOREIGN KEY (product_id) REFERENCES products(id) ON DELETE RESTRICT
);

CREATE TABLE promotions(
  id INT AUTO_INCREMENT PRIMARY KEY,
  name VARCHAR(160) NOT NULL,
  description TEXT,
  image_url VARCHAR(255),
  discount_percent DECIMAL(5,2) NOT NULL DEFAULT 0,
  is_active TINYINT(1) NOT NULL DEFAULT 1,
  created_at DATETIME NOT NULL DEFAULT CURRENT_TIMESTAMP
);

CREATE TABLE promotion_items(
  id INT AUTO_INCREMENT PRIMARY KEY,
  promotion_id INT NOT NULL,
  product_id INT NOT NULL,
  qty INT NOT NULL,
  FOREIGN KEY (promotion_id) REFERENCES promotions(id) ON DELETE CASCADE,
  FOREIGN KEY (product_id) REFERENCES products(id) ON DELETE RESTRICT
);

CREATE TABLE stock_alerts(
  id INT AUTO_INCREMENT PRIMARY KEY,
  product_id INT NOT NULL,
  is_read TINYINT(1) NOT NULL DEFAULT 0,
  created_at DATETIME NOT NULL DEFAULT CURRENT_TIMESTAMP,
  FOREIGN KEY (product_id) REFERENCES products(id) ON DELETE CASCADE
);

CREATE TABLE order_returns(
  id INT AUTO_INCREMENT PRIMARY KEY,
  order_id INT NOT NULL,
  user_id INT NULL,
  reason TEXT,
  status ENUM('pending','approved','rejected') NOT NULL DEFAULT 'pending',
  requested_at DATETIME NOT NULL DEFAULT CURRENT_TIMESTAMP,
  resolved_at DATETIME NULL,
  FOREIGN KEY (order_id) REFERENCES orders(id) ON DELETE CASCADE,
  FOREIGN KEY (user_id) REFERENCES users(id) ON DELETE SET NULL
);

INSERT INTO users(name,email,password_hash,role,phone) VALUES
('Admin','admin@klparts.local','$2y$10$F5tY/8xjWj7x5gZqXbzS9OoE7sD6vVdD22u6mXJ3n3l8f5bF6fG5W','admin','999999999');

INSERT INTO categories(name,slug) VALUES ('Pernos','pernos'),('Fajas','fajas'),('Luces','luces'),('Accesorios','accesorios');

INSERT INTO products (sku,name,description,brand,price,stock,category_id,image_url) VALUES
('PERNO-10','Perno M10 x 30','Perno de acero templado para aplicaciones generales.','KLP', 2.50, 9, 1, NULL),
('FAJA-A1','Faja A1','Correa tipo A1 de alta duración.','Gates', 12.90, 60, 2, NULL),
('LUZ-LED12','Luz LED 12V','Luz LED universal 12V.','Philips', 8.00, 80, 3, NULL),
('ACE-ESPEJO','Espejo lateral universal','Accesorio universal compatible con varios modelos.','Genérico', 35.00, 20, 4, NULL);

INSERT INTO promotions(name,description,image_url,discount_percent,is_active) VALUES
('Combo Faja + Perno','Faja A1 (x1) + Perno M10 (x4)','',10,1),
('Pack 3 Luces LED','Luz LED 12V (x3)','',5,1),
('Accesorios taller','Espejo universal (x1) + Perno M10 (x2)','',8,1);

INSERT INTO promotion_items(promotion_id,product_id,qty) VALUES
(1, (SELECT id FROM products WHERE sku='FAJA-A1'), 1),
(1, (SELECT id FROM products WHERE sku='PERNO-10'), 4),
(2, (SELECT id FROM products WHERE sku='LUZ-LED12'), 3),
(3, (SELECT id FROM products WHERE sku='ACE-ESPEJO'), 1),
(3, (SELECT id FROM products WHERE sku='PERNO-10'), 2);
