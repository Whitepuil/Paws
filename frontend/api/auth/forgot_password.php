<?php
/**
 * POST /api/auth/forgot-password
 * Nhận { email } -> sinh mã OTP 6 số (hiệu lực 10 phút) và gửi qua Gmail SMTP
 */

require_once __DIR__ . '/../../includes/mailer.php';

$input = getJsonInput();
$email = trim($input['email'] ?? '');

if ($email === '' || !filter_var($email, FILTER_VALIDATE_EMAIL)) {
    jsonError('Vui lòng nhập địa chỉ email hợp lệ.', 400);
}

$userModel = new User();
$result = $userModel->createPasswordResetOtp($email);

if (!$result['success']) {
    jsonError($result['message'], 404);
}

$safeName = htmlspecialchars($result['fullName'], ENT_QUOTES, 'UTF-8');
$otp = htmlspecialchars($result['otp'], ENT_QUOTES, 'UTF-8');

$htmlBody = <<<HTML
<!DOCTYPE html>
<html lang="vi">
<body style="font-family: Arial, sans-serif; background:#f7f2ed; padding:24px; color:#2b211c;">
  <div style="max-width:520px; margin:0 auto; background:#ffffff; border-radius:16px; padding:32px; border:1px solid #e7ded6;">
    <h2 style="margin-top:0; color:#8b4513;">Paws &amp; Petals — Mã OTP đặt lại mật khẩu</h2>
    <p>Xin chào <strong>{$safeName}</strong>,</p>
    <p>Bạn vừa yêu cầu đặt lại mật khẩu tài khoản. Vui lòng nhập mã OTP 6 số bên dưới vào trang đăng nhập:</p>
    <div style="text-align:center; margin:24px 0;">
      <span style="display:inline-block; font-size:32px; letter-spacing:8px; font-weight:bold; color:#8b4513; background:#fbf2ed; padding:14px 28px; border-radius:12px; border:1px dashed #904521;">
        {$otp}
      </span>
    </div>
    <p style="font-size:13px; color:#6b5b52;">Mã OTP có hiệu lực trong <strong>10 phút</strong> (tối đa 5 lần nhập sai). Nếu bạn không yêu cầu đổi mật khẩu, hãy bỏ qua email này.</p>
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

jsonSuccess(['email' => $result['email']], 'Đã gửi mã OTP 6 số về email của bạn (hiệu lực 10 phút).');
