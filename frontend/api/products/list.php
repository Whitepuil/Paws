<?php
/**
 * GET /api/products?inStock=true&search=...
 * Public, không cần xác thực.
 */

$inStock = isset($_GET['inStock']) && $_GET['inStock'] === 'true';
$search = $_GET['search'] ?? null;

$productModel = new Product();
$products = $productModel->getAll($inStock, $search);

jsonSuccess($products, '', 200);
