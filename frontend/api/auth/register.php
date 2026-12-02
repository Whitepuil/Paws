<?php
/**
 * POST /api/auth/register
 * nhận { username, password, email, fullName }
 */

$input = getJsonInput();

$username = trim($input['username'] ?? '');
$password = trim($input['password'] ?? '');
$email = trim($input['email'] ?? '');
$fullName = trim($input['fullName'] ?? '');

if ($username === '' || $password === '' || $email === '' || $fullName === '') {
    jsonError('Vui lòng nhập đầy đủ thông tin (username, password, email, fullName).', 400);
}

if (strlen($password) < 6) {
    jsonError('Mật khẩu phải có ít nhất 6 ký tự.', 400);
}

if (!filter_var($email, FILTER_VALIDATE_EMAIL)) {
    jsonError('Email không hợp lệ.', 400);
}

$userModel = new User();
$result = $userModel->register($username, $password, $email, $fullName);

if (!$result['success']) {
    jsonError($result['message'], 409);
}

jsonSuccess(['userId' => $result['userId']], 'Đăng ký thành công.', 201);
