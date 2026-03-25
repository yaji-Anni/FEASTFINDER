-- UPDATE menu table for vendors
USE restaurant;

-- DROP old menu_items if exists (backup first)
DROP TABLE IF EXISTS menu_items;

-- New menu table with vendor_id
CREATE TABLE menu (
  id INT AUTO_INCREMENT PRIMARY KEY,
  vendor_id INT NOT NULL,
  name VARCHAR(100) NOT NULL,
  price DECIMAL(10,2) NOT NULL,
  image VARCHAR(255) DEFAULT 'default.jpg',
  description TEXT,
  status ENUM('active', 'inactive') DEFAULT 'active',
  created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
  FOREIGN KEY (vendor_id) REFERENCES vendors(id) ON DELETE CASCADE
);

-- Sample data
INSERT INTO menu (vendor_id, name, price, image, description, status) VALUES
(1, 'Grilled Chicken', 4500, 'default.jpg', 'Fresh grilled with spices', 'active'),
(1, 'Jollof Rice', 3500, 'default.jpg', 'Spicy Cameroon jollof', 'active');

SELECT 'Menu table ready! Vendors → Menu linked.' as status;

