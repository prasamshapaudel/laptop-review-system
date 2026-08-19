CREATE DATABASE IF NOT EXISTS laptop_review_db;
USE laptop_review_db;

CREATE TABLE IF NOT EXISTS users (
    id INT AUTO_INCREMENT PRIMARY KEY,
    username VARCHAR(50) NOT NULL UNIQUE,
    email VARCHAR(100) NOT NULL UNIQUE,
    password VARCHAR(255) NOT NULL,
    role ENUM('user', 'admin') DEFAULT 'user',
    created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP
);

CREATE TABLE IF NOT EXISTS laptops (
    id INT AUTO_INCREMENT PRIMARY KEY,
    brand VARCHAR(50) NOT NULL,
    model VARCHAR(100) NOT NULL,
    specs TEXT NOT NULL,
    created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP
);

CREATE TABLE IF NOT EXISTS reviews (
    id INT AUTO_INCREMENT PRIMARY KEY,
    laptop_id INT NOT NULL,
    user_id INT NOT NULL,
    rating INT NOT NULL CHECK (rating BETWEEN 1 AND 5),
    review_text TEXT NOT NULL,
    created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
    FOREIGN KEY (laptop_id) REFERENCES laptops(id) ON DELETE CASCADE,
    FOREIGN KEY (user_id) REFERENCES users(id) ON DELETE CASCADE
);

-- Seed defaults to prevent clean installations from looking blank
TRUNCATE TABLE users;

INSERT INTO users (username, email, password, role) VALUES 
('admin_root', 'admin@test.com', 'prasamshu', 'admin'),
('test_user', 'user@review.com', 'user123', 'user');

INSERT INTO laptops (brand, model, specs, image_path) VALUES 
('Dell', 'XPS 13 9315', 'RAM: 16GB LPDDR5, Storage: 512GB NVMe SSD. Ultra-portable sleek framework with dynamic 13.4" FHD InfinityEdge display platform.', 'https://images.unsplash.com/photo-1618424181497-157f25b6ddd5?auto=format&fit=crop&w=500&q=80'),

('Apple', 'MacBook Air M3', 'RAM: 8GB Unified Memory, Storage: 256GB SSD. Liquid Retina 13.6" display profile featuring highly-efficient, fanless system operations.', 'https://images.unsplash.com/photo-1611186871348-b1ce696e52c9?auto=format&fit=crop&w=500&q=80'),

('Lenovo', 'ThinkPad X1 Carbon Gen 11', 'RAM: 32GB LPDDR5, Storage: 1TB NVMe SSD. Professional flagship performance build leveraging lightweight carbon-fiber materials.', 'https://images.unsplash.com/photo-1660888065097-f58c73406f9d?auto=format&fit=crop&w=500&q=80'),

('Microsoft', 'Surface Laptop 5', 'RAM: 16GB LPDDR5x, Storage: 512GB SSD. Premium hardware setup optimized for high-speed multitasking and responsive PixelSense touch panel inputs.', 'https://images.unsplash.com/photo-1625014020991-580126780a8f?auto=format&fit=crop&w=500&q=80'),

('HP', 'Envy x360 15', 'RAM: 16GB DDR4, Storage: 512GB SSD. Flexible 2-in-1 layout complete with clear audio tuning, precise stylus pen support, and vibrant canvas.', 'https://images.unsplash.com/photo-1589561084283-930aa7b1ce50?auto=format&fit=crop&w=500&q=80'),

('Asus', 'Zenbook 14 OLED', 'RAM: 16GB LPDDR5, Storage: 1TB NVMe SSD. Exceptionally striking 2.8K OLED screen with comprehensive DCI-P3 professional grade accuracy panels.', 'https://images.unsplash.com/photo-1611078489935-0cb964de46d6?auto=format&fit=crop&w=500&q=80'),

('Acer', 'Swift 3', 'RAM: 8GB LPDDR4X, Storage: 512GB NVMe SSD. Ultra-lightweight aluminum chassis with a 14" Full HD display and long-lasting battery life.', 'https://images.unsplash.com/photo-1611078489935-0cb964de46d6?auto=format&fit=crop&w=500&q=80'),

('Razer', 'Blade 15 Advanced', 'RAM: 32GB DDR4, Storage: 1TB NVMe SSD. High-performance gaming laptop with a 15.6" QHD display and customizable RGB lighting.', 'https://images.unsplash.com/photo-1611078489935-0cb964de46d6?auto=format&fit=crop&w=500&q=80'), ON DUPLICATE KEY UPDATE id=id;