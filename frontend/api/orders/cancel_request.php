<?php
/**
 * POST /api/orders/:id/cancel-request (User)
 * User gửi yêu cầu huỷ đơn hàng kèm lý do
 */

require_once __DIR__ . '/../../includes/models/CancelRequest.php';

$payload = verifyToken();
$userId  = (int)$payload['userId'];
$orderId = (int)($_GET['id'] ?? 0);

if ($orderId <= 0) {
    jsonError('orderId không hợp lệ.', 400);
}

$input  = getJsonInput();
$reason = trim($input['reason'] ?? '');

if ($reason === '') {
    jsonError('Vui lòng nhập lý do huỷ đơn hàng.', 400);
}

if (mb_strlen($reason) > 500) {
    jsonError('Lý do huỷ không được vượt quá 500 ký tự.', 400);
}

$model  = new CancelRequest();
$result = $model->createRequest($userId, $orderId, $reason);

if (!$result['success']) {
    jsonError($result['message'], 400);
}

jsonSuccess(null, $result['message']);
