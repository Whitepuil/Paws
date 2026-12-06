<?php
/**
 * ============================================================================
 * CẢNH BÁO: XÓA FILE NÀY HOẶC TẮT DEBUG_PROXY SAU KHI KIỂM TRA XONG!
 * ============================================================================
 * Trang chẩn đoán tạm để kiểm tra IP thật & cờ Secure sau Netlify Reverse Proxy.
 * Chỉ hoạt động khi biến môi trường DEBUG_PROXY=true. Mặc định trả 404.
 * TUYỆT ĐỐI KHÔNG in token, cookie, mật khẩu hay biến môi trường nhạy cảm.
 */

if (strtolower(trim((string)(getenv('DEBUG_PROXY') ?: ''))) !== 'true') {
    http_response_code(404);
    header('Content-Type: text/plain; charset=utf-8');
    echo '404 Not Found';
    exit;
}

require_once __DIR__ . '/config/config.php';

header('Content-Type: application/json; charset=utf-8');
header('Cache-Control: no-cache, no-store, must-revalidate');

echo json_encode([
    'warning'                 => 'XÓA FILE NÀY HOẶC TẮT DEBUG_PROXY SAU KHI KIỂM TRA XONG',
    'get_client_ip'           => get_client_ip(),
    'REMOTE_ADDR'             => $_SERVER['REMOTE_ADDR'] ?? null,
    'X-Forwarded-For'         => $_SERVER['HTTP_X_FORWARDED_FOR'] ?? null,
    'X-Forwarded-Proto'       => $_SERVER['HTTP_X_FORWARDED_PROTO'] ?? null,
    'COOKIE_SECURE_mode'      => COOKIE_SECURE,
    'cookie_secure_evaluated' => isHttpsRequest(),
], JSON_UNESCAPED_UNICODE | JSON_PRETTY_PRINT);
