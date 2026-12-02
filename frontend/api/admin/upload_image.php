<?php
/**
 * POST /api/admin/upload-image (Admin only)
 * Upload ảnh sản phẩm, trả về URL để lưu vào Product.imageUrl
 */

require_once __DIR__ . '/../../config/config.php';

verifyAdminToken();

if (!isset($_FILES['image'])) {
    jsonError('Vui lòng chọn file ảnh.', 400);
}

$file = $_FILES['image'];

if ($file['error'] !== UPLOAD_ERR_OK) {
    jsonError('Lỗi khi tải file lên.', 400);
}

$allowedTypes = ['image/jpeg', 'image/png', 'image/webp', 'image/gif'];
$finfo = finfo_open(FILEINFO_MIME_TYPE);
$mimeType = finfo_file($finfo, $file['tmp_name']);
finfo_close($finfo);

if (!in_array($mimeType, $allowedTypes)) {
    jsonError('Chỉ hỗ trợ ảnh JPG, PNG, WEBP, GIF.', 400);
}

if ($file['size'] > 2 * 1024 * 1024) {
    jsonError('Kích thước ảnh tối đa 2MB.', 400);
}

if (!is_dir(UPLOAD_DIR)) {
    mkdir(UPLOAD_DIR, 0755, true);
}

$ext = pathinfo($file['name'], PATHINFO_EXTENSION);
$fileName = 'product_' . time() . '_' . bin2hex(random_bytes(4)) . '.' . $ext;
$destination = UPLOAD_DIR . $fileName;

if (!move_uploaded_file($file['tmp_name'], $destination)) {
    jsonError('Không thể lưu file.', 500);
}

jsonSuccess(['imageUrl' => UPLOAD_URL . $fileName], 'Tải ảnh lên thành công.');
