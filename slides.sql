-- Slides Table
CREATE TABLE IF NOT EXISTS slides (
    id INT PRIMARY KEY AUTO_INCREMENT,
    title VARCHAR(200) NOT NULL,
    subtitle VARCHAR(255),
    link VARCHAR(255),
    image VARCHAR(255),
    background_color VARCHAR(20) DEFAULT '#2874f0',
    sort_order INT DEFAULT 0,
    status ENUM('active', 'inactive') DEFAULT 'active',
    created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP
) ENGINE=InnoDB;

-- Insert sample slides
INSERT INTO slides (title, subtitle, link, image, background_color, sort_order, status) VALUES
('Big Sale on Electronics', 'Up to 40% Off on Top Brands', 'products.php?category=electronics', '', 'linear-gradient(135deg, #2874f0, #1a5cd4)', 1, 'active'),
('Mobile Fest', 'Latest Smartphones at Best Prices', 'products.php?category=mobiles', '', 'linear-gradient(135deg, #ff9f00, #ff6d00)', 2, 'active'),
('Fashion Sale', 'Up to 70% Off on Fashion', 'products.php?category=fashion', '', 'linear-gradient(135deg, #26c485, #1db154)', 3, 'active');
