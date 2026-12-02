<?php
/**
 * GET /api/orders (User) - lịch sử đơn hàng
 */

$payload = verifyToken();
$userId = (int)$payload['userId'];

$orderModel = new Order();
$orders = $orderModel->getOrdersByUser($userId);

jsonSuccess($orders);
