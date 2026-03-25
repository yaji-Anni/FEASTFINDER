-- Fix 'total' column error - Add if missing
USE restaurant;

ALTER TABLE orders ADD COLUMN IF NOT EXISTS total DECIMAL(10,2) DEFAULT 0 AFTER address;

-- Ensure status enum matches
ALTER TABLE orders MODIFY COLUMN status ENUM('pending', 'preparing', 'onway', 'delivered', 'cancelled') DEFAULT 'pending';

-- Fix any existing orders
UPDATE orders SET total = (SELECT COALESCE(SUM(subtotal), 0) FROM order_items WHERE order_id = orders.id);

-- Run this after orders_db.sql import!

