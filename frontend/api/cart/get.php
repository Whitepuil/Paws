<?php
/**
 * GET /api/cart (User) - lấy toàn bộ giỏ hàng của user
 */

$payload = verifyToken();
$userId = (int)$payload['userId'];

$cartModel = new Cart();
$cart = $cartModel->getCartWithItems($userId);

jsonSuccess($cart);
