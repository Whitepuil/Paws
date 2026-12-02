<?php
/**
 * GET /api/admin/cancel-requests?status=pending|approved|rejected (Admin only)
 * Admin xem toàn bộ danh sách yêu cầu huỷ đơn hàng
 */

require_once __DIR__ . '/../../includes/models/CancelRequest.php';

verifyAdminToken();

$status = $_GET['status'] ?? '';
if (!in_array($status, ['', 'pending', 'approved', 'rejected'])) {
    $status = '';
}

$model    = new CancelRequest();
$requests = $model->getAllRequests($status);

jsonSuccess($requests);
