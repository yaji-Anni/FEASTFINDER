-- COMPLETE FEASTFINDER DB SETUP
-- Run in phpMyAdmin: restaurant DB

-- 1. Core tables (from setup_db.sql)
-- Assume already run

-- 2. Orders & Cart
SOURCE orders_db.sql;

-- 3. Admin extensions
SOURCE admin_setup_db.sql;

-- 4. Menu enhancements
SOURCE admin_menu_schema.sql;

-- 5. Sample data
INSERT INTO menu_items (food_name, price, description, image_url, quantity) VALUES 
('Grilled Chicken', 4500, 'Fresh grilled chicken with spices', 'default.jpg', 50),
('Jollof Rice', 3500, 'Spicy Cameroon jollof', 'default.jpg', 100),
('Fried Plantains', 1500, 'Crispy fried plantains', 'default.jpg', 75);

-- Test vendors
INSERT INTO vendors (name, phone, email, location) VALUES 
('Test Vendor', '670123456', 'test@vendor.com', 'Yaounde');

SELECT 'Setup complete! Login → menu.php → admin/menu.php → orders.php' as status;

