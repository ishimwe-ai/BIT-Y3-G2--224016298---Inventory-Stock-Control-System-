CREATE DATABASE IF NOT EXISTS inventory_stock_control
    CHARACTER SET utf8mb4
    COLLATE utf8mb4_unicode_ci;

USE inventory_stock_control;

CREATE TABLE IF NOT EXISTS users (
    user_id INT UNSIGNED NOT NULL AUTO_INCREMENT,
    username VARCHAR(100) NOT NULL,
    email VARCHAR(255) NOT NULL,
    password_hash VARCHAR(255) NOT NULL,
    role VARCHAR(50) NOT NULL DEFAULT 'staff',
    created_at TIMESTAMP NOT NULL DEFAULT CURRENT_TIMESTAMP,
    PRIMARY KEY (user_id),
    UNIQUE KEY uq_users_username (username),
    UNIQUE KEY uq_users_email (email)
) ENGINE = InnoDB;

CREATE TABLE IF NOT EXISTS suppliers (
    supplier_id INT UNSIGNED NOT NULL AUTO_INCREMENT,
    name VARCHAR(255) NOT NULL,
    contact_person VARCHAR(255) NULL,
    phone VARCHAR(50) NULL,
    email VARCHAR(255) NULL,
    PRIMARY KEY (supplier_id)
) ENGINE = InnoDB;

CREATE TABLE IF NOT EXISTS products (
    product_id INT UNSIGNED NOT NULL AUTO_INCREMENT,
    sku VARCHAR(100) NOT NULL,
    name VARCHAR(255) NOT NULL,
    category VARCHAR(100) NULL,
    unit_price DECIMAL(12, 2) NOT NULL,
    reorder_level INT UNSIGNED NOT NULL DEFAULT 0,
    PRIMARY KEY (product_id),
    UNIQUE KEY uq_products_sku (sku),
    CONSTRAINT chk_products_unit_price CHECK (unit_price >= 0)
) ENGINE = InnoDB;

CREATE TABLE IF NOT EXISTS stock_movements (
    movement_id INT UNSIGNED NOT NULL AUTO_INCREMENT,
    product_id INT UNSIGNED NOT NULL,
    type ENUM('in', 'out') NOT NULL,
    quantity INT UNSIGNED NOT NULL,
    movement_date DATETIME NOT NULL DEFAULT CURRENT_TIMESTAMP,
    supplier_id INT UNSIGNED NULL,
    PRIMARY KEY (movement_id),
    CONSTRAINT fk_stock_movements_product
        FOREIGN KEY (product_id) REFERENCES products (product_id)
        ON UPDATE CASCADE ON DELETE RESTRICT,
    CONSTRAINT fk_stock_movements_supplier
        FOREIGN KEY (supplier_id) REFERENCES suppliers (supplier_id)
        ON UPDATE CASCADE ON DELETE SET NULL,
    CONSTRAINT chk_stock_movements_quantity CHECK (quantity > 0)
) ENGINE = InnoDB;

CREATE OR REPLACE VIEW stock_levels AS
SELECT
    p.product_id,
    p.sku,
    p.name,
    p.category,
    p.unit_price,
    p.reorder_level,
    COALESCE(SUM(CASE WHEN sm.type = 'in' THEN sm.quantity ELSE 0 END), 0)
        - COALESCE(SUM(CASE WHEN sm.type = 'out' THEN sm.quantity ELSE 0 END), 0)
        AS current_stock
FROM products AS p
LEFT JOIN stock_movements AS sm ON sm.product_id = p.product_id
GROUP BY
    p.product_id,
    p.sku,
    p.name,
    p.category,
    p.unit_price,
    p.reorder_level;

CREATE OR REPLACE VIEW low_stock_alerts AS
SELECT
    product_id,
    sku,
    name,
    category,
    current_stock,
    reorder_level
FROM stock_levels
WHERE current_stock <= reorder_level;
