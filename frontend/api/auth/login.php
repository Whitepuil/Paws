<?php
/**
 * POST /api/auth/login
 * nhận { username, password }
 * Nếu role === "admin" -> JWT payload { userId, role: "admin" }
 * Nếu role === "user"  -> JWT payload { userId, role: "user" }
 */

$input = getJsonInput();

$username = trim($input['username'] ?? '');
$password = trim($input['password'] ?? '');

if ($username === '' || $password === '') {
    jsonError('Vui lòng nhập tên đăng nhập và mật khẩu.', 400);
}

$userModel = new User();
$result = $userModel->login($username, $password);

if (!$result['success']) {
    jsonError($result['message'], 401);
}

jsonSuccess([
    'token' => $result['token'],
    'user' => $result['user'],
], 'Đăng nhập thành công.');
