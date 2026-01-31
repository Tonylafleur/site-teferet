-- Teferet Cosmétiques Database Schema
-- UTF-8 encoded for multilingual support

-- Users table
CREATE TABLE IF NOT EXISTS users (
    id INT PRIMARY KEY AUTO_INCREMENT,
    name VARCHAR(255) NOT NULL,
    email VARCHAR(255) UNIQUE NOT NULL,
    password VARCHAR(255) NOT NULL,
    phone VARCHAR(20),
    address TEXT,
    city VARCHAR(100),
    postal_code VARCHAR(20),
    country VARCHAR(100),
    is_admin BOOLEAN DEFAULT FALSE,
    role ENUM('user', 'admin', 'moderator') DEFAULT 'user',
    is_active BOOLEAN DEFAULT TRUE,
    email_verified_at TIMESTAMP NULL,
    created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
    updated_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP,
    INDEX idx_email (email),
    INDEX idx_is_admin (is_admin)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- Categories table
CREATE TABLE IF NOT EXISTS categories (
    id INT PRIMARY KEY AUTO_INCREMENT,
    name VARCHAR(255) NOT NULL UNIQUE,
    slug VARCHAR(255) UNIQUE,
    description TEXT,
    is_featured BOOLEAN DEFAULT FALSE,
    is_active BOOLEAN DEFAULT TRUE,
    created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
    updated_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP,
    INDEX idx_is_featured (is_featured),
    INDEX idx_is_active (is_active)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- Products table
CREATE TABLE IF NOT EXISTS products (
    id INT PRIMARY KEY AUTO_INCREMENT,
    name VARCHAR(255) NOT NULL,
    slug VARCHAR(255) UNIQUE,
    description TEXT,
    price DECIMAL(10, 2) NOT NULL,
    currency VARCHAR(10) DEFAULT 'FCFA',
    category_id INT,
    essence VARCHAR(255),
    weight VARCHAR(100),
    stock INT DEFAULT 0,
    is_featured BOOLEAN DEFAULT FALSE,
    is_active BOOLEAN DEFAULT TRUE,
    image VARCHAR(255),
    created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
    updated_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP,
    FOREIGN KEY (category_id) REFERENCES categories(id) ON DELETE SET NULL,
    INDEX idx_category_id (category_id),
    INDEX idx_is_featured (is_featured),
    INDEX idx_is_active (is_active),
    INDEX idx_price (price)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- Cart table
CREATE TABLE IF NOT EXISTS cart (
    id INT PRIMARY KEY AUTO_INCREMENT,
    user_id INT,
    product_id INT NOT NULL,
    quantity INT DEFAULT 1,
    price DECIMAL(10, 2),
    created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
    updated_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP,
    FOREIGN KEY (user_id) REFERENCES users(id) ON DELETE CASCADE,
    FOREIGN KEY (product_id) REFERENCES products(id) ON DELETE CASCADE,
    INDEX idx_user_id (user_id),
    INDEX idx_product_id (product_id)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- Orders table
CREATE TABLE IF NOT EXISTS orders (
    id INT PRIMARY KEY AUTO_INCREMENT,
    order_number VARCHAR(100) UNIQUE NOT NULL,
    user_id INT,
    total_amount DECIMAL(10, 2) NOT NULL,
    currency VARCHAR(10) DEFAULT 'FCFA',
    status ENUM('pending', 'processing', 'shipped', 'delivered', 'cancelled') DEFAULT 'pending',
    payment_method VARCHAR(100),
    payment_status ENUM('unpaid', 'paid', 'refunded') DEFAULT 'unpaid',
    shipping_address TEXT,
    shipping_city VARCHAR(100),
    shipping_postal_code VARCHAR(20),
    shipping_country VARCHAR(100),
    notes TEXT,
    created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
    updated_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP,
    FOREIGN KEY (user_id) REFERENCES users(id) ON DELETE SET NULL,
    INDEX idx_user_id (user_id),
    INDEX idx_status (status),
    INDEX idx_payment_status (payment_status),
    INDEX idx_order_number (order_number)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- Order Items table
CREATE TABLE IF NOT EXISTS order_items (
    id INT PRIMARY KEY AUTO_INCREMENT,
    order_id INT NOT NULL,
    product_id INT NOT NULL,
    quantity INT DEFAULT 1,
    price DECIMAL(10, 2) NOT NULL,
    created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
    FOREIGN KEY (order_id) REFERENCES orders(id) ON DELETE CASCADE,
    FOREIGN KEY (product_id) REFERENCES products(id) ON DELETE RESTRICT,
    INDEX idx_order_id (order_id),
    INDEX idx_product_id (product_id)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- Sample data: Categories
INSERT INTO categories (name, slug, description, is_featured, is_active) VALUES
('Savons Naturels', 'savons-naturels', 'Savons artisanaux fabriqués à partir d\'essences naturelles africaines', TRUE, TRUE),
('Huiles Essentielles', 'huiles-essentielles', 'Huiles pures et concentrées d\'Afrique', FALSE, TRUE),
('Crèmes et Lotions', 'cremes-lotions', 'Crèmes hydratantes et lotions naturelles', TRUE, TRUE),
('Beurres Naturels', 'beurres-naturels', 'Beurres purs pour la peau', FALSE, TRUE),
('Shampoings Naturels', 'shampoings-naturels', 'Shampoings sans produits chimiques', FALSE, TRUE),
('Accessoires', 'accessoires', 'Accessoires de soin et de beauté', FALSE, TRUE);

-- Sample data: Products
INSERT INTO products (name, slug, description, price, currency, category_id, essence, weight, stock, is_featured, is_active, image) VALUES
('Savon au Ndole', 'savon-ndole', 'Savon riche en beurre de karité pour une peau douce et hydratée', 2500, 'FCFA', 1, 'Karité', '100g', 50, TRUE, TRUE, 'savon-karite.jpg'),
('Savon à l\'orange', 'savon-orange', 'Savon au cacao avec notes de vanille', 3000, 'FCFA', 1, 'Cacao', '120g', 40, TRUE, TRUE, 'savon-cacao.jpg'),
('Savon au Céléri', 'savon-celeri', 'Savon à l\'huile d\'argan marocaine', 3500, 'FCFA', 1, 'Argan', '90g', 35, FALSE, TRUE, 'savon-argan.jpg'),
('Savon Moringa Détox', 'savon-moringa-detox', 'Savon détoxifiant à base de moringa', 2800, 'FCFA', 1, 'Moringa', '110g', 45, FALSE, TRUE, 'savon-moringa.jpg'),
('Huile Noix de Coco', 'huile-noix-coco', 'Huile de coco vierge pressée à froid', 5000, 'FCFA', 2, 'Coco', '250ml', 30, TRUE, TRUE, 'huile-coco.jpg'),
('Crème Visage Karité', 'creme-visage-karite', 'Crème hydratante pour le visage avec beurre de karité', 4500, 'FCFA', 3, 'Karité', '50ml', 25, TRUE, TRUE, 'creme-visage.jpg'),
('Lotion Corps Complète', 'lotion-corps-complete', 'Lotion nourrissante pour tout le corps', 3500, 'FCFA', 3, 'Multi-essences', '200ml', 40, FALSE, TRUE, 'lotion-corps.jpg'),
('Beurre Cacao Pur', 'beurre-cacao-pur', 'Beurre de cacao pour la peau', 4000, 'FCFA', 4, 'Cacao', '100g', 20, FALSE, TRUE, 'beurre-cacao.jpg'),
('Shampoing Neem', 'shampoing-neem', 'Shampoing naturel à base de neem', 3200, 'FCFA', 5, 'Neem', '250ml', 35, FALSE, TRUE, 'shampoing-neem.jpg'),
('Savon Baobab', 'savon-baobab', 'Savon enrichi en pulpe de baobab', 2600, 'FCFA', 1, 'Baobab', '95g', 50, FALSE, TRUE, 'savon-baobab.jpg');

-- Sample data: Admin user (password: admin321 - hashed with bcrypt in production)
INSERT INTO users (name, email, password, is_admin, role, is_active) VALUES
('Administrator', 'admin@teferetcosmetics.com', '$2y$10$N9qo8uLOickgx2ZMRZoMyeIjZAgcg7b3XeKeUxWdeS86E36jGZH2C', TRUE, 'admin', TRUE);
