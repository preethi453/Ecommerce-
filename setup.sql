-- ============================================================
-- ShopNow  –  Database Setup
-- Run this in phpMyAdmin → SQL tab, or via MySQL CLI:
--   mysql -u root -p < setup.sql
-- ============================================================

CREATE DATABASE IF NOT EXISTS ecommerce
  CHARACTER SET utf8mb4
  COLLATE utf8mb4_unicode_ci;

USE ecommerce;

-- ── Users ─────────────────────────────────────────────────
CREATE TABLE IF NOT EXISTS users (
  id         INT AUTO_INCREMENT PRIMARY KEY,
  username   VARCHAR(80)  NOT NULL UNIQUE,
  password   VARCHAR(255) NOT NULL,
  created_at TIMESTAMP    DEFAULT CURRENT_TIMESTAMP
) ENGINE=InnoDB;

-- ── Products ───────────────────────────────────────────────
CREATE TABLE IF NOT EXISTS products (
  id          INT AUTO_INCREMENT PRIMARY KEY,
  name        VARCHAR(120) NOT NULL,
  description TEXT,
  price       DECIMAL(10,2) NOT NULL DEFAULT 0.00,
  stock       INT           NOT NULL DEFAULT 100,
  created_at  TIMESTAMP     DEFAULT CURRENT_TIMESTAMP
) ENGINE=InnoDB;

-- ── Sample products ────────────────────────────────────────
INSERT INTO products (name, description, price, stock) VALUES
  ('Wireless Noise-Cancelling Headphones', 'Premium audio with 30-hour battery life', 79.99,  50),
  ('Mechanical Gaming Keyboard',           'RGB backlit, tactile switches',           59.99,  30),
  ('USB-C Hub 7-in-1',                    'HDMI, USB 3.0, SD card, fast charging',   39.99,  80),
  ('Ergonomic Mouse',                      'Silent clicks, 6 DPI levels',            34.99,  60),
  ('27" 4K Monitor',                       'IPS panel, 144 Hz, HDR support',         299.99,  15),
  ('Laptop Stand Aluminium',               'Adjustable, foldable, MacBook compatible', 29.99, 100),
  ('Webcam 1080p',                         'Built-in mic, plug-and-play USB',         49.99,  40),
  ('Smart LED Desk Lamp',                  'Touch control, USB charging port',        24.99,  70),
  ('Portable SSD 1TB',                     'USB 3.2, up to 1050 MB/s read speed',    89.99,  25),
  ('Wireless Charger Pad',                 '15W fast charge, Qi compatible',          19.99, 120);

-- ── (Optional) Orders table for future checkout ───────────
CREATE TABLE IF NOT EXISTS orders (
  id         INT AUTO_INCREMENT PRIMARY KEY,
  user_id    INT            NOT NULL,
  total      DECIMAL(10,2) NOT NULL,
  status     ENUM('pending','paid','shipped','delivered') DEFAULT 'pending',
  created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
  FOREIGN KEY (user_id) REFERENCES users(id)
) ENGINE=InnoDB;
