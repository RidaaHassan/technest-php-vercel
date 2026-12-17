CREATE TABLE IF NOT EXISTS admins (
    id SERIAL PRIMARY KEY,
    username VARCHAR(100) UNIQUE NOT NULL,
    password_hash TEXT NOT NULL
);

CREATE TABLE IF NOT EXISTS products (
    id SERIAL PRIMARY KEY,
    name VARCHAR(255) NOT NULL,
    price NUMERIC(10, 2) NOT NULL DEFAULT 0.00,
    description TEXT,
    image TEXT,
    created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP
);

-- Default admin login: username = admin, password = password
INSERT INTO admins (username, password_hash)
VALUES ('admin', '$2y$10$92IXUNpkjO0rOQ5byMi.Ye4oKoEa3Ro9llC/.og/at2.uheWG/igi')
ON CONFLICT (username) DO NOTHING;

-- 6 Default Tech Products (using your provided image URLs)
INSERT INTO products (name, price, description, image) VALUES
('TechNest Pro Wireless Headphones', 149.99, 'Active noise-cancelling over-ear wireless headphones with 40-hour battery life and studio-grade audio.', 'https://encrypted-tbn0.gstatic.com/images?q=tbn:ANd9GcTgV0aSV9RYyo-uwHzQFkO8Bf0HcQ5P8hrJiqe1x7visw&s=10'),
('TechNest Ultra Smartwatch', 199.00, 'AMOLED fitness & health smartwatch with heart-rate tracking, GPS, and 7-day battery performance.', 'https://encrypted-tbn0.gstatic.com/images?q=tbn:ANd9GcSfOJCA8eDepkv77XnSA8__-pH-jcpoihpdZ-G2rZV3hgjVCapDhUXu8GYP&s=10'),
('TechNest Mechanical Keyboard', 89.50, 'Compact RGB mechanical keyboard with tactile switches, aluminum frame, and USB-C connectivity.', 'https://encrypted-tbn0.gstatic.com/images?q=tbn:ANd9GcSkOD87zo3Jl8UKVAGUZE8aWS2fnugxk8RWiqmowpiwMAST49JVG0Wv2FkW&s=10'),
('TechNest Precision Gaming Mouse', 59.99, 'Ultra-lightweight wireless ergonomic mouse with 26,000 DPI optical sensor and programmable buttons.', 'https://encrypted-tbn0.gstatic.com/images?q=tbn:ANd9GcSEiuKiaCsnyyLxE0cC9SPIZrv1hDn4Q89rngL8AMkP8ejwekkf-rOpG5M&s=10'),
('TechNest Portable Bluetooth Speaker', 74.00, '360-degree immersive sound speaker with IPX7 waterproofing and deep bass boost.', 'https://encrypted-tbn0.gstatic.com/images?q=tbn:ANd9GcS5KK9tCXOxvnNRdJ5_fK0fej6Gry9wrKS0L5ZjEGLJoA&s'),
('TechNest 4K Action Camera', 249.00, 'Ultra-HD 4K 60fps stabilized action camera built for travel, vlogging, and outdoor adventures.', 'https://encrypted-tbn0.gstatic.com/images?q=tbn:ANd9GcSPFGY9wJsRVRFxI0KjNPrjR6D-yqJgM5x5Kjog7y_hPK0FmICypdZ4s0-l&s=10');
