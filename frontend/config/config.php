<?php
/**
 * Cấu hình chung của ứng dụng Petshop
 */

error_reporting(E_ALL);
ini_set('display_errors', '0');
ini_set('log_errors', '1');
ini_set('error_log', __DIR__ . '/../php_errors.log');

// Đặt timezone PHP = giờ VN (UTC+7)
// Quan trọng: phải set TRƯỚC khi kết nối DB để PDO dùng đúng timezone
date_default_timezone_set('Asia/Ho_Chi_Minh');

define('APP_NAME', 'Paws & Petals');
define('JWT_SECRET', 'petshop_super_secret_key_2026_change_me');
define('JWT_EXPIRE', 60 * 60 * 24);
define('GOOGLE_CLIENT_ID', getenv('GOOGLE_CLIENT_ID') ?: '765710440163-qj78hj4jtlkfq30j6si88i7psblsv9sa.apps.googleusercontent.com');
define('UPLOAD_DIR', __DIR__ . '/../uploads/');
define('UPLOAD_URL', '/uploads/');
define('BASE_URL', '/');

require_once __DIR__ . '/database.php';
require_once __DIR__ . '/../includes/jwt.php';
require_once __DIR__ . '/../includes/response.php';
require_once __DIR__ . '/../includes/auth_middleware.php';