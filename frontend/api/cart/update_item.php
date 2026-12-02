<?php
/**
 * PUT /api/cart/items/:cartItemId (User) - cập nhật số lượng 1 item trong giỏ
 * nhận { quantity }
 */

$payload = verifyToken();
$userId = (int)$payload['userId'];

$cartItemId = (int)($_GET['cartItemId'] ?? 0);
$input = getJsonInput();
$quantity = (int)($input['quantity'] ?? 0);

if ($cartItemId <= 0) {
    jsonError('cartItemId không hợp lệ.', 400);
}

$cartModel = new Cart();
$result = $cartModel->updateItemQuantity($userId, $cartItemId, $quantity);

if (!$result['success']) {
    jsonError($result['message'], 400);
}

jsonSuccess($result['cart'], 'Đã cập nhật giỏ hàng.');
