USE inventory_stock_control;

INSERT INTO users (username, email, password_hash, role) VALUES
('Admin', 'admin@inventory.local', '$2y$10$jz3IOq.mI9HGK7XGE5x1zePR4oQwULRhlcAOryJSjUriq.WPXYwei', 'admin'),
('Staff', 'staff@inventory.local', '$2y$10$DXHVW7jZJ.iUHNXzzRlMieY9ldpbUSrA7pHN9gWKsC241iA6LOEgO', 'staff');

INSERT INTO suppliers (name, contact_person, phone, email) VALUES
('Kigali Office Supply', 'Alice Mukamana', '+250 788 111 222', 'alice@kigalioffice.rw'),
('Rwanda Tech Distributors', 'Eric Niyonzima', '+250 788 333 444', 'eric@rttech.rw'),
('Umucyo Packaging', 'Claire Uwase', '+250 788 555 666', 'sales@umucyo.rw');

INSERT INTO products (sku, name, category, unit_price, reorder_level) VALUES
('PPR-001', 'A4 Printer Paper', 'Stationery', 12500.00, 20),
('PEN-101', 'Blue Ballpoint Pen', 'Stationery', 800.00, 50),
('USB-220', 'USB Flash Drive 64GB', 'Technology', 15000.00, 10),
('TON-440', 'Laser Printer Toner', 'Technology', 62000.00, 5),
('BOX-300', 'Corrugated Storage Box', 'Packaging', 3500.00, 15);

INSERT INTO stock_movements (product_id, type, quantity, movement_date, supplier_id) VALUES
(1, 'in', 100, '2026-11-20 09:30:00', 1),
(1, 'out', 35, '2026-11-21 14:10:00', NULL),
(2, 'in', 200, '2026-11-20 10:15:00', 1),
(2, 'out', 165, '2026-11-22 11:20:00', NULL),
(3, 'in', 40, '2026-11-19 08:45:00', 2),
(3, 'out', 34, '2026-11-23 13:05:00', NULL),
(4, 'in', 12, '2026-11-18 09:00:00', 2),
(4, 'out', 9, '2026-11-22 16:30:00', NULL),
(5, 'in', 30, '2026-11-21 07:50:00', 3),
(5, 'out', 28, '2026-11-23 10:20:00', NULL);
