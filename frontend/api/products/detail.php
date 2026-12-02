<?php
/**
 * GET /api/products/:id - public
 */

$id = (int)($_GET['id'] ?? 0);

$productModel = new Product();
$product = $productModel->getDetails($id);

if (!$product) {
    jsonError('Sản phẩm không tồn tại.', 404);
}

jsonSuccess($product);
