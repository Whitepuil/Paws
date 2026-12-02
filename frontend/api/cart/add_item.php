<?php
/**
 * POST /api/cart/items (User)
 * nhận { productId, quantity } + Bearer Token
 */

$payload = verifyToken();
$userId = (int)$payload['userId'];

$input = getJsonInput();
$productId = (int)($input['productId'] ?? 0);
$quantity = (int)($input['quantity'] ?? 1);

if ($productId <= 0) {
    jsonError('productId không hợp lệ.', 400);
}

if ($quantity <= 0) {
    jsonError('Số lượng phải lớn hơn 0.', 400);
}

$cartModel = new Cart();
$result = $cartModel->addItem($userId, $productId, $quantity);

if (!$result['success']) {
    jsonError($result['message'], 400);
}

jsonSuccess($result['cart'], 'Đã thêm sản phẩm vào giỏ hàng.', 201);
