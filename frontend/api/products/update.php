<?php
/**
 * PUT /api/products/:id (Admin only)
 */

verifyAdminToken();

$id = (int)($_GET['id'] ?? 0);
$input = getJsonInput();

$productModel = new Product();
$product = $productModel->getDetails($id);

if (!$product) {
    jsonError('Sản phẩm không tồn tại.', 404);
}

if (isset($input['price']) && (!is_numeric($input['price']) || $input['price'] < 0)) {
    jsonError('Giá sản phẩm không hợp lệ.', 400);
}

if (isset($input['stockQuantity']) && (!is_numeric($input['stockQuantity']) || $input['stockQuantity'] < 0)) {
    jsonError('Số lượng tồn kho không hợp lệ.', 400);
}

$ok = $productModel->updateProduct($id, $input);

if (!$ok) {
    jsonError('Không có gì để cập nhật hoặc cập nhật thất bại.', 400);
}

jsonSuccess($productModel->getDetails($id), 'Cập nhật sản phẩm thành công.');
