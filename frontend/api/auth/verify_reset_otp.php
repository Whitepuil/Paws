<?php
/**
 * POST /api/auth/verify-reset-otp
 * Nhận { username, otp } -> xác thực mã OTP 6 số (Bước 2) trước khi sang bước nhập mật khẩu mới
 */

$input = getJsonInput();
$username = trim($input['username'] ?? $input['identifier'] ?? '');
$otp = trim($input['otp'] ?? '');

if ($username === '') {
    jsonError('Thiếu tên tài khoản hoặc email.', 400);
}

if (!preg_match('/^\d{6}$/', $otp)) {
    jsonError('Mã OTP phải gồm đúng 6 chữ số.', 400);
}

$userModel = new User();
$result = $userModel->verifyPasswordResetOtp($username, $otp);

if (!$result['success']) {
    jsonError($result['message'], 400);
}

jsonSuccess(null, 'Mã OTP hợp lệ.');
