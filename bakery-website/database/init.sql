CREATE DATABASE IF NOT EXISTS bakery
  CHARACTER SET utf8mb4
  COLLATE utf8mb4_unicode_ci;

USE bakery;

CREATE TABLE IF NOT EXISTS products (
  id INT UNSIGNED AUTO_INCREMENT PRIMARY KEY,
  name VARCHAR(120) NOT NULL,
  description VARCHAR(255) NOT NULL,
  price DECIMAL(10,2) NOT NULL,
  emoji VARCHAR(16) DEFAULT '🍞',
  active TINYINT(1) NOT NULL DEFAULT 1,
  created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP
);

CREATE TABLE IF NOT EXISTS orders (
  id BIGINT UNSIGNED AUTO_INCREMENT PRIMARY KEY,
  customer_name VARCHAR(120) NOT NULL,
  phone VARCHAR(30) NOT NULL,
  product_id INT UNSIGNED NOT NULL,
  quantity INT UNSIGNED NOT NULL,
  unit_price DECIMAL(10,2) NOT NULL,
  total_price DECIMAL(10,2) NOT NULL,
  notes TEXT,
  status ENUM('new','confirmed','baking','ready','completed','cancelled') NOT NULL DEFAULT 'new',
  created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
  CONSTRAINT fk_orders_product FOREIGN KEY (product_id) REFERENCES products(id)
);

INSERT INTO products (name, description, price, emoji) VALUES
('Butter Croissant', 'Flaky, buttery layers baked golden every morning.', 90.00, '🥐'),
('Chocolate Cupcake', 'Soft chocolate sponge with a creamy frosting.', 75.00, '🧁'),
('Strawberry Cake Slice', 'Light vanilla sponge with strawberry cream.', 120.00, '🍰'),
('Sourdough Loaf', 'Slow-fermented loaf with a crisp crust.', 180.00, '🍞'),
('Cinnamon Roll', 'Soft roll with cinnamon sugar and a sweet glaze.', 95.00, '🥮');
