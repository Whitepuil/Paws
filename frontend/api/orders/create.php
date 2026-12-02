<?php
/**
 * POST /api/orders (User) - checkout trong 1 DB transaction
 * nhận { shippingAddress, customerPhone } + Bearer Token
 */

$payload = verifyToken();
$userId = (int)$payload['userId'];

$input = getJsonInput();
$shippingAddress = trim($input['shippingAddress'] ?? '');
$customerPhone = trim($input['customerPhone'] ?? '');

if ($shippingAddress === '' || $customerPhone === '') {
    jsonError('Vui lòng nhập đầy đủ địa chỉ giao hàng và số điện thoại.', 400);
}

$orderModel = new Order();
$result = $orderModel->createOrder($userId, $shippingAddress, $customerPhone);

if (!$result['success']) {
    jsonError($result['message'], $result['code'] ?? 400);
}

jsonSuccess([
    'orderId' => $result['orderId'],
    'totalAmount' => $result['totalAmount'],
], 'Đặt hàng thành công', 201);
