<?php
/**
 * GET /api/orders/:id (User) - chi tiết 1 đơn hàng (chỉ của chính user đó)
 */

$payload = verifyToken();
$userId = (int)$payload['userId'];
$orderId = (int)($_GET['id'] ?? 0);

$orderModel = new Order();
$order = $orderModel->getOrderById($orderId, $userId);

if (!$order) {
    jsonError('Đơn hàng không tồn tại.', 404);
}

jsonSuccess($order);
