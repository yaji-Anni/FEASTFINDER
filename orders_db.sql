-- Orders and Cart DB Schema
USE restaurant;

-- Orders table
CREATE TABLE IF NOT EXISTS orders (
  id INT AUTO_INCREMENT PRIMARY KEY,
  user_id INT NULL,
  user_name VARCHAR(100),
  phone VARCHAR(20),
  address TEXT,
  total DECIMAL(10,2) DEFAULT 0,
  status ENUM('pending', 'preparing', 'onway', 'delivered', 'cancelled') DEFAULT 'pending',
  order_date TIMESTAMP DEFAULT CURRENT_TIMESTAMP
);

-- Order Items (with quantity)
CREATE TABLE IF NOT EXISTS order_items (
  id INT AUTO_INCREMENT PRIMARY KEY,
  order_id INT,
  menu_item_id INT, -- from menu_items.id
  name VARCHAR(100),
  price DECIMAL(10,2),
  quantity INT DEFAULT 1,
  subtotal DECIMAL(10,2),
  FOREIGN KEY (order_id) REFERENCES orders(id) ON DELETE CASCADE
);

-- Indexes
CREATE INDEX idx_orders_user_status ON orders(user_id, status);
CREATE INDEX idx_order_items_order ON order_items(order_id);

-- Drop old menu_items orders if exists (was used as cart)
DROP TABLE IF EXISTS menu_items_orders; -- if existed

-- Note: Import after admin_setup_db.sql

