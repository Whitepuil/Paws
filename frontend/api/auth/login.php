<?php
/**
 * POST /api/auth/login
 * Nhận { username, password } (hỗ trợ username hoặc email)
 * Có rate-limit theo identifier (5 lần/15 phút) và theo IP (20 lần/15 phút) TRƯỚC khi kiểm tra mật khẩu.
 */

$input = getJsonInput();

$username = trim($input['username'] ?? $input['identifier'] ?? '');
$password = trim($input['password'] ?? '');

if ($username === '' || $password === '') {
    jsonError('Vui lòng nhập tên đăng nhập/email và mật khẩu.', 400);
}

// Chặn TRƯỚC khi kiểm tra mật khẩu nếu vượt ngưỡng rate-limit
$limit = checkRateLimit($username, 'login', 5, 20, 900);
if ($limit['blocked']) {
    header('Retry-After: ' . (int)$limit['retryAfter']);
    jsonResponse([
        'success' => false,
        'message' => $limit['message'],
        'data'    => ['retryAfter' => (int)$limit['retryAfter']],
    ], 429);
}

$userModel = new User();
$result = $userModel->login($username, $password);

if (!$result['success']) {
    recordRateLimitAttempt($username, 'login');
    jsonError($result['message'], 401);
}

// Đăng nhập thành công -> xóa các dòng thất bại của identifier này
clearRateLimitAttempts($username, 'login');
if (!empty($result['user']['username'])) {
    clearRateLimitAttempts($result['user']['username'], 'login');
}
if (!empty($result['user']['email'])) {
    clearRateLimitAttempts($result['user']['email'], 'login');
}

setAuthCookie($result['token']);

jsonSuccess([
    'user' => $result['user'],
], 'Đăng nhập thành công.');
