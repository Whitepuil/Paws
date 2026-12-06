<?php
/**
 * POST /api/auth/google
 * Nhận { credential } (Google ID Token từ Google Identity Services)
 * - Nếu tài khoản đã xác nhận: trả về JWT đăng nhập ngay.
 * - Nếu tài khoản mới / chưa xác nhận: gửi email xác nhận qua Gmail SMTP, chờ user bấm đồng ý.
 */

require_once __DIR__ . '/../../includes/mailer.php';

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

if (($result['status'] ?? '') === 'pending_verification') {
    $confirmUrl = APP_URL . '/verify-google.php?token=' . urlencode($result['verifyToken']);
    $safeName = htmlspecialchars($result['fullName'], ENT_QUOTES, 'UTF-8');
    $safeUrl = htmlspecialchars($confirmUrl, ENT_QUOTES, 'UTF-8');

    $htmlBody = <<<HTML
<!DOCTYPE html>
<html lang="vi">
<body style="font-family: Arial, sans-serif; background:#f7f2ed; padding:24px; color:#2b211c;">
  <div style="max-width:520px; margin:0 auto; background:#ffffff; border-radius:16px; padding:32px; border:1px solid #e7ded6;">
    <h2 style="margin-top:0; color:#8b4513;">Paws &amp; Petals — Xác nhận đăng ký</h2>
    <p>Xin chào <strong>{$safeName}</strong>,</p>
    <p>Bạn vừa yêu cầu đăng ký tài khoản bằng Google tại <strong>Paws &amp; Petals</strong>. Vui lòng bấm nút bên dưới để đồng ý xác nhận và đăng nhập vào cửa hàng:</p>
    <p style="text-align:center; margin:28px 0;">
      <a href="{$safeUrl}" style="display:inline-block; background:#8b4513; color:#ffffff; text-decoration:none; padding:14px 28px; border-radius:10px; font-weight:bold;">
        Xác nhận &amp; Vào Shop
      </a>
    </p>
    <p style="font-size:13px; color:#6b5b52;">Liên kết này có hiệu lực trong <strong>15 phút</strong>. Nếu bạn không thực hiện yêu cầu này, hãy bỏ qua email này.</p>
  </div>
</body>
</html>
HTML;

    $mailRes = sendSmtpMail(
        $result['email'],
        $result['fullName'],
        'Xác nhận đăng ký tài khoản Paws & Petals',
        $htmlBody
    );

    if (!$mailRes['success']) {
        jsonError('Không thể gửi email xác nhận: ' . $mailRes['message'], 500);
    }

    jsonSuccess([
        'status' => 'pending_verification',
        'email' => $result['email'],
    ], 'Đã gửi email xác nhận. Vui lòng kiểm tra hộp thư để hoàn tất đăng ký.');
}

setAuthCookie($result['token']);

jsonSuccess([
    'status' => 'logged_in',
    'user' => $result['user'],
], 'Đăng nhập Google thành công.');
