<?php
/**
 * DELETE /api/products/:id (Admin only)
 */

verifyAdminToken();

$id = (int)($_GET['id'] ?? 0);

$productModel = new Product();
$product = $productModel->getDetails($id);

if (!$product) {
    jsonError('Sản phẩm không tồn tại.', 404);
}

$productModel->deleteProduct($id);

jsonSuccess(null, 'Xóa sản phẩm thành công.');
