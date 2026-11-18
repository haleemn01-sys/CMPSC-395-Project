-- OPTIONAL: Run this ONLY ONCE after database/schema.sql.
-- It adds sample records for testing the six tables.
USE campus_cafe;

INSERT INTO staff (username, staff_name, password_hash) VALUES
('admin', 'Cafe Manager', '$2y$10$92IXUNpkjO0rOQ5byMi.Ye4oKoEa3Ro9llC/.og/at2uheWG/igi');

INSERT INTO customers (customer_name, email, phone) VALUES
('Alex Jordan', 'alex.jordan@example.com', '555-0101'),
('Taylor Lee', 'taylor.lee@example.com', '555-0102'),
('Morgan Patel', 'morgan.patel@example.com', '555-0103'),
('Jamie Chen', 'jamie.chen@example.com', '555-0104'),
('Riley Brooks', 'riley.brooks@example.com', '555-0105');

INSERT INTO menu_items (item_name, category, price, is_available) VALUES
('Iced Latte', 'Coffee', 4.50, TRUE),
('Plain Bagel', 'Bakery', 2.75, TRUE),
('Breakfast Sandwich', 'Food', 6.25, TRUE),
('Hot Chocolate', 'Drinks', 3.50, TRUE),
('Cold Brew', 'Coffee', 4.25, TRUE),
('Blueberry Muffin', 'Bakery', 3.00, TRUE),
('Turkey Panini', 'Food', 7.50, TRUE),
('Lemonade', 'Drinks', 2.75, TRUE),
('Mocha', 'Coffee', 5.00, TRUE),
('Chocolate Croissant', 'Bakery', 3.25, TRUE);

INSERT INTO cafe_orders (customer_id, order_status) VALUES
(1, 'Completed'),
(2, 'Preparing'),
(3, 'Completed'),
(4, 'Completed'),
(5, 'Pending'),
(1, 'Completed'),
(3, 'Cancelled');

INSERT INTO order_items (order_id, menu_item_id, quantity, unit_price) VALUES
(1, 1, 2, 4.50),
(1, 2, 1, 2.75),
(2, 3, 1, 6.25),
(2, 4, 1, 3.50),
(3, 5, 2, 4.25),
(3, 6, 1, 3.00),
(4, 7, 1, 7.50),
(4, 1, 1, 4.50),
(5, 8, 2, 2.75),
(6, 9, 1, 5.00),
(6, 10, 2, 3.25),
(7, 3, 1, 6.25);

INSERT INTO payments (order_id, payment_method, amount, payment_status) VALUES
(1, 'Card', 11.75, 'Paid'),
(3, 'Meal Plan', 11.50, 'Paid'),
(4, 'Cash', 12.00, 'Paid'),
(7, 'Card', 6.25, 'Cancelled');
