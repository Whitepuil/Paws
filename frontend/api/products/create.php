<?php
/**
 * POST /api/products (Admin only)
 * Middleware verifyAdminToken: decode JWT -> kiểm tra role === "admin" -> 403 nếu không hợp lệ.
 */

verifyAdminToken();

$input = getJsonInput();

$name = trim($input['name'] ?? '');
$price = $input['price'] ?? null;
$stockQuantity = $input['stockQuantity'] ?? null;

if ($name === '' || $price === null || $stockQuantity === null) {
    jsonError('Vui lòng nhập đầy đủ: name, price, stockQuantity.', 400);
}

if (!is_numeric($price) || $price < 0) {
    jsonError('Giá sản phẩm không hợp lệ.', 400);
}

if (!is_numeric($stockQuantity) || $stockQuantity < 0) {
    jsonError('Số lượng tồn kho không hợp lệ.', 400);
}

$productModel = new Product();
$productId = $productModel->createProduct([
    'name' => $name,
    'description' => $input['description'] ?? '',
    'price' => (int)round((float)$price),
    'stockQuantity' => (int)$stockQuantity,
    'category' => $input['category'] ?? '',
    'imageUrl' => $input['imageUrl'] ?? null,
]);

jsonSuccess(['productId' => $productId], 'Thêm sản phẩm thành công.', 201);
