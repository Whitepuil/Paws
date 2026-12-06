-- Migration 001: Tạo bảng login_attempts để rate-limit đăng nhập và gửi OTP
-- Chạy an toàn nhiều lần (IF NOT EXISTS)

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
