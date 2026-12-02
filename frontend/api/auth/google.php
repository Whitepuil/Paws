<?php
/**
 * POST /api/auth/google
 * Nhận { credential } (Google ID Token từ Google Identity Services)
 * Xác thực token trực tiếp với Google, kiểm tra aud / iss / exp / email_verified
 */

$input = getJsonInput();
$credential = trim($input['credential'] ?? '');

if ($credential === '') {
    jsonError('Thiếu mã xác thực Google.', 400);
}

$verifyUrl = 'https://oauth2.googleapis.com/tokeninfo?id_token=' . urlencode($credential);
$rawResponse = false;
$httpCode = 0;

if (function_exists('curl_init')) {
    $ch = curl_init($verifyUrl);
    curl_setopt_array($ch, [
        CURLOPT_RETURNTRANSFER => true,
        CURLOPT_TIMEOUT => 10,
        CURLOPT_SSL_VERIFYPEER => true,
    ]);
    $rawResponse = curl_exec($ch);
    $httpCode = (int)curl_getinfo($ch, CURLINFO_HTTP_CODE);
    curl_close($ch);
} else {
    $context = stream_context_create(['http' => ['timeout' => 10, 'ignore_errors' => true]]);
    $rawResponse = @file_get_contents($verifyUrl, false, $context);
    if ($rawResponse !== false && isset($http_response_header[0]) && preg_match('/\s(\d{3})\s/', $http_response_header[0], $m)) {
        $httpCode = (int)$m[1];
    }
}

if ($rawResponse === false || $httpCode !== 200) {
    jsonError('Không thể xác thực tài khoản Google.', 401);
}

$payload = json_decode($rawResponse, true);
if (!is_array($payload)) {
    jsonError('Phản hồi từ Google không hợp lệ.', 401);
}

$aud = $payload['aud'] ?? '';
$iss = $payload['iss'] ?? '';
$exp = (int)($payload['exp'] ?? 0);
$emailVerified = ($payload['email_verified'] ?? '') === 'true' || ($payload['email_verified'] ?? false) === true;
$googleId = trim($payload['sub'] ?? '');
$email = trim($payload['email'] ?? '');
$fullName = trim($payload['name'] ?? '');

if ($aud !== GOOGLE_CLIENT_ID) {
    jsonError('Google Client ID không khớp.', 401);
}

if (!in_array($iss, ['https://accounts.google.com', 'accounts.google.com'], true)) {
    jsonError('Nguồn cấp token Google không hợp lệ.', 401);
}

if ($exp <= time()) {
    jsonError('Phiên đăng nhập Google đã hết hạn.', 401);
}

if (!$emailVerified || $googleId === '' || $email === '') {
    jsonError('Email Google chưa được xác minh.', 401);
}

$userModel = new User();
$result = $userModel->loginWithGoogle($googleId, $email, $fullName);

if (!$result['success']) {
    jsonError($result['message'], 500);
}

jsonSuccess([
    'token' => $result['token'],
    'user' => $result['user'],
], 'Đăng nhập Google thành công.');
