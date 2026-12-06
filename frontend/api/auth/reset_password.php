<?php
/**
 * POST /api/auth/reset-password
 * Nhận { username, otp, newPassword } -> xác thực lại OTP 6 số và đổi mật khẩu mới (Bước 3)
 */

$input = getJsonInput();
$username = trim($input['username'] ?? $input['identifier'] ?? '');
$otp = trim($input['otp'] ?? '');
$newPassword = (string)($input['newPassword'] ?? '');

if ($username === '') {
    jsonError('Thiếu tên tài khoản hoặc email.', 400);
}

if (!preg_match('/^\d{6}$/', $otp)) {
    jsonError('Mã OTP phải gồm đúng 6 chữ số.', 400);
}

if (strlen($newPassword) < 6) {
    jsonError('Mật khẩu mới phải có ít nhất 6 ký tự.', 400);
}

$userModel = new User();
$result = $userModel->resetPasswordWithOtp($username, $otp, $newPassword);

if (!$result['success']) {
    jsonError($result['message'], 400);
}

jsonSuccess(null, $result['message']);
