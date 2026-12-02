<?php
/**
 * DELETE /api/cart/items/:cartItemId (User) -> xóa 1 sản phẩm khỏi giỏ
 */

$payload = verifyToken();
$userId = (int)$payload['userId'];

$cartItemId = (int)($_GET['cartItemId'] ?? 0);

if ($cartItemId <= 0) {
    jsonError('cartItemId không hợp lệ.', 400);
}

$cartModel = new Cart();
$result = $cartModel->removeItem($userId, $cartItemId);

jsonSuccess($result['cart'], 'Đã xóa sản phẩm khỏi giỏ hàng.');
