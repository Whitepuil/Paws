<?php
/**
 * Cấu hình chung của ứng dụng Paws & Petals
 */

error_reporting(E_ALL);
ini_set('display_errors', '0');
ini_set('log_errors', '1');
ini_set('error_log', __DIR__ . '/../php_errors.log');

// Đặt timezone PHP = giờ VN (UTC+7)
// Quan trọng: phải set TRƯỚC khi kết nối DB để PDO dùng đúng timezone
date_default_timezone_set('Asia/Ho_Chi_Minh');

define('APP_NAME', 'Paws & Petals');
define('APP_ENV', strtolower(trim((string)(getenv('APP_ENV') ?: 'local'))));
define('AUTH_COOKIE_NAME', 'paws_auth');
define('COOKIE_SECURE', getenv('COOKIE_SECURE') ?: 'auto'); // 'true' | 'false' | 'auto'

$envJwtSecret = trim((string)(getenv('JWT_SECRET') ?: ''));
if (APP_ENV === 'production') {
    if ($envJwtSecret === '' || strlen($envJwtSecret) < 32) {
        http_response_code(500);
        header('Content-Type: application/json; charset=utf-8');
        die(json_encode([
            'success' => false,
            'message' => 'Lỗi cấu hình server: JWT_SECRET chưa được đặt hoặc ngắn hơn 32 ký tự ở môi trường production.',
        ], JSON_UNESCAPED_UNICODE));
    }
    define('JWT_SECRET', $envJwtSecret);
} else {
    define('JWT_SECRET', $envJwtSecret !== '' ? $envJwtSecret : 'paws_super_secret_key_2026_change_me');
}
define('JWT_EXPIRE', 60 * 60 * 24);
define('GOOGLE_CLIENT_ID', getenv('GOOGLE_CLIENT_ID') ?: '765710440163-qj78hj4jtlkfq30j6si88i7psblsv9sa.apps.googleusercontent.com');
define('APP_URL', rtrim(getenv('APP_URL') ?: 'https://khuaai.netlify.app', '/'));
define('SMTP_HOST', getenv('SMTP_HOST') ?: 'smtp.gmail.com');
define('SMTP_PORT', (int)(getenv('SMTP_PORT') ?: 587));
define('SMTP_USER', getenv('SMTP_USER') ?: '');
define('SMTP_PASS', getenv('SMTP_PASS') ?: '');
define('SMTP_FROM_NAME', getenv('SMTP_FROM_NAME') ?: 'Paws & Petals');
define('UPLOAD_DIR', __DIR__ . '/../uploads/');
define('UPLOAD_URL', '/uploads/');
define('BASE_URL', '/');

require_once __DIR__ . '/database.php';
require_once __DIR__ . '/../includes/jwt.php';
require_once __DIR__ . '/../includes/response.php';
require_once __DIR__ . '/../includes/assets.php';
require_once __DIR__ . '/../includes/auth_middleware.php';
require_once __DIR__ . '/../includes/rate_limiter.php';