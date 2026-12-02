<?php
/**
 * POST /api/admin/cancel-requests/:id/review (Admin only)
 * Admin duyệt hoặc từ chối yêu cầu huỷ đơn hàng
 * Body: { action: 'approved'|'rejected', adminNote: '...' }
 */

require_once __DIR__ . '/../../includes/models/CancelRequest.php';

$payload   = verifyAdminToken();
$adminId   = (int)$payload['userId'];
$requestId = (int)($_GET['id'] ?? 0);

if ($requestId <= 0) {
    jsonError('requestId không hợp lệ.', 400);
}

$input     = getJsonInput();
$action    = trim($input['action'] ?? '');
$adminNote = trim($input['adminNote'] ?? '');

if (!in_array($action, ['approved', 'rejected'])) {
    jsonError('action phải là "approved" hoặc "rejected".', 400);
}

if ($action === 'rejected' && $adminNote === '') {
    jsonError('Vui lòng nhập ghi chú lý do từ chối để gửi cho khách hàng.', 400);
}

$model  = new CancelRequest();
$result = $model->reviewRequest($adminId, $requestId, $action, $adminNote);

if (!$result['success']) {
    jsonError($result['message'], 400);
}

jsonSuccess(null, $result['message']);
