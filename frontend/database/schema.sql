-- ============================================
-- Paws & Petals Database Schema
-- ============================================

SET NAMES utf8mb4;

CREATE DATABASE IF NOT EXISTS paws_db CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci;
USE paws_db;

-- Bảng User
CREATE TABLE IF NOT EXISTS User (
    userId INT AUTO_INCREMENT PRIMARY KEY,
    username VARCHAR(50) NOT NULL UNIQUE,
    passwordHash VARCHAR(255) NULL,
    googleId VARCHAR(100) NULL UNIQUE,
    email VARCHAR(100) NOT NULL UNIQUE,
    fullName VARCHAR(100) NOT NULL,
    role ENUM('admin', 'user') NOT NULL DEFAULT 'user',
    isVerified TINYINT(1) NOT NULL DEFAULT 1,
    verifyToken VARCHAR(64) NULL,
    verifyExpiresAt DATETIME NULL,
    resetOtpHash VARCHAR(255) NULL,
    resetOtpExpiresAt DATETIME NULL,
    resetOtpAttempts INT NOT NULL DEFAULT 0,
    createdAt DATETIME DEFAULT CURRENT_TIMESTAMP
) ENGINE=InnoDB;

-- Bảng Product
CREATE TABLE IF NOT EXISTS Product (
    productId INT AUTO_INCREMENT PRIMARY KEY,
    name VARCHAR(150) NOT NULL,
    description TEXT,
    price DECIMAL(12,0) NOT NULL DEFAULT 0,
    stockQuantity INT NOT NULL DEFAULT 0,
    category VARCHAR(50),
    imageUrl VARCHAR(255),
    createdAt DATETIME DEFAULT CURRENT_TIMESTAMP
) ENGINE=InnoDB;

-- Bảng Cart (1 user - 1 cart)
CREATE TABLE IF NOT EXISTS Cart (
    cartId INT AUTO_INCREMENT PRIMARY KEY,
    userId INT NOT NULL UNIQUE,
    totalPrice DECIMAL(12,0) NOT NULL DEFAULT 0,
    FOREIGN KEY (userId) REFERENCES User(userId) ON DELETE CASCADE
) ENGINE=InnoDB;

-- Bảng CartItem
CREATE TABLE IF NOT EXISTS CartItem (
    cartItemId INT AUTO_INCREMENT PRIMARY KEY,
    cartId INT NOT NULL,
    productId INT NOT NULL,
    quantity INT NOT NULL DEFAULT 1,
    subTotal DECIMAL(12,0) NOT NULL DEFAULT 0,
    FOREIGN KEY (cartId) REFERENCES Cart(cartId) ON DELETE CASCADE,
    FOREIGN KEY (productId) REFERENCES Product(productId) ON DELETE CASCADE,
    UNIQUE KEY unique_cart_product (cartId, productId)
) ENGINE=InnoDB;

-- Bảng Order
CREATE TABLE IF NOT EXISTS `Order` (
    orderId INT AUTO_INCREMENT PRIMARY KEY,
    userId INT NOT NULL,
    orderDate DATETIME DEFAULT CURRENT_TIMESTAMP,
    totalAmount DECIMAL(12,0) NOT NULL DEFAULT 0,
    status ENUM('Processing', 'Completed', 'Cancelled') NOT NULL DEFAULT 'Processing',
    cancelStatus ENUM('none', 'pending', 'approved', 'rejected') NOT NULL DEFAULT 'none',
    cancelNote TEXT NULL,
    shippingAddress VARCHAR(255) NOT NULL,
    customerPhone VARCHAR(20) NOT NULL,
    FOREIGN KEY (userId) REFERENCES User(userId) ON DELETE CASCADE
) ENGINE=InnoDB;

-- Bảng CancelRequest
CREATE TABLE IF NOT EXISTS CancelRequest (
    requestId INT AUTO_INCREMENT PRIMARY KEY,
    orderId INT NOT NULL UNIQUE,
    userId INT NOT NULL,
    reason TEXT NOT NULL,
    status ENUM('pending', 'approved', 'rejected') NOT NULL DEFAULT 'pending',
    adminNote TEXT NULL,
    reviewedBy INT NULL,
    requestedAt DATETIME DEFAULT CURRENT_TIMESTAMP,
    reviewedAt DATETIME NULL,
    FOREIGN KEY (orderId) REFERENCES `Order`(orderId) ON DELETE CASCADE,
    FOREIGN KEY (userId) REFERENCES User(userId) ON DELETE CASCADE,
    FOREIGN KEY (reviewedBy) REFERENCES User(userId) ON DELETE SET NULL
) ENGINE=InnoDB;

-- Bảng OrderItem
CREATE TABLE IF NOT EXISTS OrderItem (
    orderItemId INT AUTO_INCREMENT PRIMARY KEY,
    orderId INT NOT NULL,
    productId INT NOT NULL,
    quantity INT NOT NULL,
    priceAtPurchase DECIMAL(12,0) NOT NULL,
    FOREIGN KEY (orderId) REFERENCES `Order`(orderId) ON DELETE CASCADE,
    FOREIGN KEY (productId) REFERENCES Product(productId)
) ENGINE=InnoDB;

-- Bảng login_attempts (rate-limit đăng nhập & gửi OTP)
CREATE TABLE IF NOT EXISTS login_attempts (
    id         BIGINT UNSIGNED AUTO_INCREMENT PRIMARY KEY,
    ip         VARCHAR(45)  NOT NULL,
    identifier VARCHAR(150) NOT NULL,
    action     VARCHAR(20)  NOT NULL DEFAULT 'login',
    created_at DATETIME     NOT NULL DEFAULT CURRENT_TIMESTAMP,
    INDEX idx_login_attempts_action_identifier_time (action, identifier, created_at),
    INDEX idx_login_attempts_action_ip_time (action, ip, created_at),
    INDEX idx_login_attempts_created_at (created_at)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- ============================================
-- Dữ liệu mẫu
-- ============================================

-- Admin mặc định: username=admin / password=admin123
INSERT IGNORE INTO User (username, passwordHash, email, fullName, role) VALUES
('admin', '$2y$10$vgKMEVC0ht3sBp48XCnbdu00GsTzYBCHlJDxBTzWNEPBgAIvJUSiC', 'admin@pawspetals.vn', 'Admin Châu', 'admin'),
('user1', '$2y$10$klSKx6yJd8R1uzbVKbO9.eeKu0lEvguSCZSa1JPcFpvApZxryDtiO', 'user1@pawspetals.vn', 'Khách Hàng Mẫu', 'user');

INSERT IGNORE INTO Product (name, description, price, stockQuantity, category, imageUrl) VALUES
('Royal Canin Maxi Puppy', 'Thức ăn khô cao cấp cho chó con giống lớn, giúp phát triển toàn diện.', 1250000, 45, 'Thức ăn khô', '/uploads/product-1.png'),
('Vòng cổ Da Thủ Công', 'Vòng cổ da thủ công cao cấp, phụ kiện sang trọng cho thú cưng.', 450000, 3, 'Phụ kiện', '/uploads/product-2.png'),
('Máy lọc nước Petkit', 'Máy lọc nước tự động cho thú cưng, thiết kế hiện đại tối giản.', 890000, 12, 'Đồ dùng điện', '/uploads/product-3.png'),
('Artisan Ceramic Bowl', 'Bát sứ thủ công cao cấp cho thú cưng, chống lật, an toàn.', 850000, 30, 'Phụ kiện', '/uploads/product-4.png'),
('Hạt Dinh Dưỡng Cao Cấp', 'Thức ăn hạt dinh dưỡng cao cấp cho mọi giống chó mèo.', 450000, 60, 'Thức ăn', '/uploads/product-5.png'),
('Bộ Bát Sứ Tối Giản', 'Bộ bát sứ thiết kế tối giản hiện đại.', 320000, 25, 'Phụ kiện', '/uploads/product-6.png'),
('Vòng Cổ Da Sang Trọng', 'Vòng cổ và dây dắt da cao cấp, phụ kiện boutique.', 580000, 18, 'Phụ kiện', '/uploads/product-7.png'),
('Set Đồ Chơi Organic', 'Đồ chơi hữu cơ an toàn cho mèo, chất liệu tự nhiên.', 210000, 40, 'Đồ chơi', '/uploads/product-8.png'),
('Trụ Cào Móng Gỗ', 'Trụ cào móng gỗ thiết kế nội thất hiện đại cho mèo.', 890000, 15, 'Nội thất', '/uploads/product-9.png');
