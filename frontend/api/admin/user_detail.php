<?php
/**
 * GET /api/admin/users/:id (Admin only)
 * Xem chi tiết 1 khách hàng: thông tin cá nhân, thống kê, lịch sử đơn hàng.
 * Chỉ VIEW - không có chức năng sửa/xóa, đúng yêu cầu nghiệp vụ.
 */

verifyAdminToken();

$userId = (int)($_GET['id'] ?? 0);

if ($userId <= 0) {
    jsonError('userId không hợp lệ.', 400);
}

$userModel = new User();
$detail = $userModel->getCustomerDetail($userId);

if (!$detail) {
    jsonError('Không tìm thấy khách hàng.', 404);
}

jsonSuccess($detail);
