<?php
/**
 * POST /api/auth/reset-password
 * Nhận { email, otp, newPassword } -> xác thực OTP 6 số và đổi mật khẩu mới
 */

$input = getJsonInput();
$email = trim($input['email'] ?? '');
$otp = trim($input['otp'] ?? '');
$newPassword = (string)($input['newPassword'] ?? '');

if ($email === '' || !filter_var($email, FILTER_VALIDATE_EMAIL)) {
    jsonError('Vui lòng nhập email hợp lệ.', 400);
}

if (!preg_match('/^\d{6}$/', $otp)) {
    jsonError('Mã OTP phải gồm đúng 6 chữ số.', 400);
}

if (strlen($newPassword) < 6) {
    jsonError('Mật khẩu mới phải có ít nhất 6 ký tự.', 400);
}

$userModel = new User();
$result = $userModel->resetPasswordWithOtp($email, $otp, $newPassword);

if (!$result['success']) {
    jsonError($result['message'], 400);
}

jsonSuccess(null, $result['message']);
