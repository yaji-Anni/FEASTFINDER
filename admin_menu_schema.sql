-- Add image_url and qty to menu_items
USE restaurant;

ALTER TABLE menu_items ADD COLUMN IF NOT EXISTS image_url VARCHAR(255) DEFAULT 'default.jpg' AFTER description;
ALTER TABLE menu_items ADD COLUMN IF NOT EXISTS quantity INT DEFAULT 1 AFTER image_url;

-- Run after setup_db.sql

