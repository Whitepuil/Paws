<?php
/**
 * GET /api/admin/users (Admin only)
 * Chỉ trả về users có role = "user". Middleware verifyAdminToken bắt buộc.
 */

verifyAdminToken();

$userModel = new User();
$customers = $userModel->getAllCustomers();

jsonSuccess($customers);
