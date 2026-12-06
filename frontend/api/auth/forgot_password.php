<?php
/**
 * POST /api/auth/forgot-password
 * Nhận { username } -> sinh OTP 6 số (hiệu lực 5 phút, cooldown 3 phút),
 * gửi Gmail SMTP nếu tài khoản tồn tại, trả về email đã che dạng *****12345@gmail.com.
 */

require_once __DIR__ . '/../../includes/mailer.php';

$input = getJsonInput();
$username = trim($input['username'] ?? $input['identifier'] ?? '');

if ($username === '') {
    jsonError('Vui lòng nhập tên đăng nhập hoặc email.', 400);
}

// Rate-limit chống spam OTP (5 lần/15 phút theo identifier, 20 lần/15 phút theo IP)
$limit = checkRateLimit($username, 'otp', 5, 20, 900);
if ($limit['blocked']) {
    header('Retry-After: ' . (int)$limit['retryAfter']);
    jsonResponse([
        'success' => false,
        'message' => $limit['message'],
        'data'    => ['retryAfter' => (int)$limit['retryAfter']],
    ], 429);
}

recordRateLimitAttempt($username, 'otp');

$userModel = new User();
$result = $userModel->createPasswordResetOtpByUsername($username);

if (!$result['success']) {
    if (!empty($result['cooldown'])) {
        jsonResponse([
            'success' => false,
            'message' => $result['message'],
            'data' => ['cooldownRemaining' => (int)($result['cooldownRemaining'] ?? 180)],
        ], 429);
    }
    jsonError($result['message'], 400);
}

if (!empty($result['shouldSend'])) {
    $safeName = htmlspecialchars($result['fullName'], ENT_QUOTES, 'UTF-8');
    $safeUsername = htmlspecialchars($result['username'] ?? $username, ENT_QUOTES, 'UTF-8');
    $otp = htmlspecialchars($result['otp'], ENT_QUOTES, 'UTF-8');

    $htmlBody = <<<HTML
<!DOCTYPE html>
<html lang="vi">
<body style="font-family: Arial, sans-serif; background:#f7f2ed; padding:24px; color:#2b211c;">
  <div style="max-width:520px; margin:0 auto; background:#ffffff; border-radius:16px; padding:32px; border:1px solid #e7ded6;">
    <h2 style="margin-top:0; color:#8b4513;">Paws &amp; Petals — Mã OTP đặt lại mật khẩu</h2>
    <p>Xin chào <strong>{$safeName}</strong>,</p>
    <p>Bạn vừa yêu cầu đặt lại mật khẩu cho tài khoản <strong>{$safeUsername}</strong>. Vui lòng nhập mã OTP 6 số bên dưới:</p>
    <div style="text-align:center; margin:24px 0;">
      <span style="display:inline-block; font-size:32px; letter-spacing:8px; font-weight:bold; color:#8b4513; background:#fbf2ed; padding:14px 28px; border-radius:12px; border:1px dashed #904521;">
        {$otp}
      </span>
    </div>
    <p style="font-size:13px; color:#6b5b52;">Mã OTP có hiệu lực trong <strong>5 phút</strong> (tối đa 5 lần nhập sai). Nếu bạn không yêu cầu đổi mật khẩu, hãy bỏ qua email này.</p>
  </div>
</body>
</html>
HTML;

    $mailRes = sendSmtpMail(
        $result['email'],
        $result['fullName'],
        'Mã OTP đặt lại mật khẩu - Paws & Petals',
        $htmlBody
    );

    if (!$mailRes['success']) {
        jsonError('Không thể gửi email OTP: ' . $mailRes['message'], 500);
    }
}

jsonSuccess([
    'maskedEmail' => $result['maskedEmail'],
    'cooldownSeconds' => $result['cooldownSeconds'],
], 'Đã gửi mã OTP 6 số.');
