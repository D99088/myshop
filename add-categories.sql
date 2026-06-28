-- Run this SQL in phpMyAdmin to add more categories

INSERT INTO categories (name, slug, description, status) VALUES 
('Home & Kitchen', 'home-kitchen', 'Home and kitchen appliances, cookware, and decor', 'active'),
('TVs & Appliances', 'tv-appliances', 'Television sets and home appliances', 'active'),
('Grocery', 'grocery', 'Daily groceries and essentials', 'active')
ON DUPLICATE KEY UPDATE name = VALUES(name);

-- Update existing category names if needed
UPDATE categories SET name = 'Electronics' WHERE slug = 'electronics';
UPDATE categories SET name = 'Home & Furniture' WHERE slug = 'home-furniture';
