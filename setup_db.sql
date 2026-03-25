-- ==========================================================
-- FEASTFINDER MASTER DATABASE SCRIPT
-- ==========================================================

-- 1. Create and Use the Database
CREATE DATABASE IF NOT EXISTS restaurant;
USE restaurant;

-- 2. Users Table (Core information for customers)
CREATE TABLE IF NOT EXISTS users (
    id INT(11) AUTO_INCREMENT PRIMARY KEY,
    name VARCHAR(100) NOT NULL,
    address TEXT NOT NULL,
    phone VARCHAR(20) NOT NULL,
    email VARCHAR(100) NOT NULL UNIQUE,
    password VARCHAR(255) NOT NULL,
    role ENUM('customer', 'admin') DEFAULT 'customer',
    created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP
);

-- 3. Menu Items Table (The food catalog)
CREATE TABLE IF NOT EXISTS menu_items (
    id INT AUTO_INCREMENT PRIMARY KEY,
    name VARCHAR(100) NOT NULL,
    category VARCHAR(50) NOT NULL,
    price DECIMAL(10,2) NOT NULL,
    description TEXT,
    image_url VARCHAR(255) DEFAULT 'default.jpg'
);

-- 4. Cart Table (Temporary storage before checkout)
CREATE TABLE IF NOT EXISTS cart (
    id INT AUTO_INCREMENT PRIMARY KEY,
    user_id INT NOT NULL,
    menu_item_id INT NOT NULL,
    quantity INT DEFAULT 1,
    FOREIGN KEY (user_id) REFERENCES users(id) ON DELETE CASCADE,
    FOREIGN KEY (menu_item_id) REFERENCES menu_items(id) ON DELETE CASCADE
);

-- 5. Orders Table (Records successful purchases)
CREATE TABLE IF NOT EXISTS orders (
    id INT AUTO_INCREMENT PRIMARY KEY,
    user_id INT NOT NULL,
    total_price DECIMAL(10,2) NOT NULL,
    delivery_address TEXT NOT NULL,
    status ENUM('Pending', 'Preparing', 'On the Way', 'Delivered', 'Cancelled') DEFAULT 'Pending',
    order_date TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
    FOREIGN KEY (user_id) REFERENCES users(id) ON DELETE CASCADE
);

-- 6. Order Items Table (Detailed list of what was in each order)
CREATE TABLE IF NOT EXISTS order_items (
    id INT AUTO_INCREMENT PRIMARY KEY,
    order_id INT NOT NULL,
    menu_item_id INT NOT NULL,
    quantity INT NOT NULL,
    price_at_time DECIMAL(10,2) NOT NULL,
    FOREIGN KEY (order_id) REFERENCES orders(id) ON DELETE CASCADE,
    FOREIGN KEY (menu_item_id) REFERENCES menu_items(id)
);

-- ==========================================================
-- SAMPLE DATA (To test your project immediately)
-- ==========================================================

-- Add some food
INSERT INTO menu_items (name, category, price, description, image_url) VALUES 
('Classic Cheeseburger', 'Burgers', 12.99, 'Juicy beef patty with melted cheddar', 'burger.jpg'),
('Pepperoni Feast', 'Pizza', 15.50, 'Loaded with spicy pepperoni and cheese', 'pizza.jpg'),
('Greek Salad', 'Salads', 9.00, 'Fresh cucumbers, olives, and feta cheese', 'salad.jpg'),
('Traditional Achu', 'Local', 10.50, 'Yellow soup with assorted meat', 'achu.jpg'),
('Roasted Fish', 'Local', 14.00, 'Spicy roasted fish with miondo', 'fish.jpg');

-- Add an Admin account (Password is 'admin123' - but use password_hash in PHP later)
-- Note: Manually inserting this for testing; real users will use your signup form.
INSERT INTO users (name, address, phone, email, password, role) VALUES 
('Admin Anni', 'HND Campus', '670000000', 'admin@feastfinder.com', 'admin123', 'admin');
