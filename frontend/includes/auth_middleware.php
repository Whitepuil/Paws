<?php
/**
 * Middleware verifyToken / verifyAdminToken
 * Theo petshop_workflow.md mục Auth Service
 */

/**
 * verifyToken: kiểm tra token hợp lệ (user thường hoặc admin đều qua được)
 * Trả về payload (userId, role) nếu hợp lệ, nếu không -> trả lỗi 401 và dừng script.
 */
function verifyToken(): array
{
    $token = getBearerToken();

    if (!$token) {
        jsonError('Vui lòng đăng nhập để tiếp tục (thiếu token).', 401);
    }

    $payload = JWT::decode($token);

    if (!$payload) {
        jsonError('Token không hợp lệ hoặc đã hết hạn.', 401);
    }

    return $payload; // ['userId' => ..., 'role' => ..., 'iat' => ..., 'exp' => ...]
}

/**
 * verifyAdminToken: decode JWT -> kiểm tra role === "admin" -> từ chối 403 nếu không hợp lệ
 */
function verifyAdminToken(): array
{
    $payload = verifyToken();

    if (!isset($payload['role']) || $payload['role'] !== 'admin') {
        jsonError('Bạn không có quyền truy cập (chỉ Admin).', 403);
    }

    return $payload;
}
