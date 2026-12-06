<?php
/**
 * POST /api/admin/upload-image (Admin only)
 * Upload ảnh sản phẩm, tự động resize (tối đa 1200px) & nén sang WebP, trả về URL lưu vào Product.imageUrl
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

$allowedMimeToExt = [
    'image/jpeg' => 'jpg',
    'image/png'  => 'png',
    'image/webp' => 'webp',
    'image/gif'  => 'gif',
];

$finfo = finfo_open(FILEINFO_MIME_TYPE);
$mimeType = finfo_file($finfo, $file['tmp_name']);
finfo_close($finfo);

if (!isset($allowedMimeToExt[$mimeType])) {
    jsonError('Chỉ hỗ trợ ảnh JPG, PNG, WEBP, GIF.', 400);
}

if ($file['size'] > 10 * 1024 * 1024) {
    jsonError('Kích thước ảnh gốc tối đa 10MB.', 400);
}

if (!is_dir(UPLOAD_DIR)) {
    mkdir(UPLOAD_DIR, 0755, true);
}

$baseName = 'product_' . time() . '_' . bin2hex(random_bytes(4));

/**
 * Tự động tối ưu ảnh bằng GD: giới hạn kích thước tối đa 1200x1200 và lưu dạng WebP (chất lượng 82).
 * Nếu GD không khả dụng trên môi trường cục bộ, fallback về lưu file gốc.
 */
$optimized = false;
$fileName = $baseName . '.webp';
$destination = UPLOAD_DIR . $fileName;

if (function_exists('imagewebp') && function_exists('imagecreatetruecolor')) {
    $srcImg = null;
    switch ($mimeType) {
        case 'image/jpeg':
            if (function_exists('imagecreatefromjpeg')) $srcImg = @imagecreatefromjpeg($file['tmp_name']);
            break;
        case 'image/png':
            if (function_exists('imagecreatefrompng')) $srcImg = @imagecreatefrompng($file['tmp_name']);
            break;
        case 'image/webp':
            if (function_exists('imagecreatefromwebp')) $srcImg = @imagecreatefromwebp($file['tmp_name']);
            break;
        case 'image/gif':
            if (function_exists('imagecreatefromgif')) $srcImg = @imagecreatefromgif($file['tmp_name']);
            break;
    }

    if ($srcImg !== false && $srcImg !== null) {
        $origW = imagesx($srcImg);
        $origH = imagesy($srcImg);
        $maxDim = 1200;

        if ($origW > $maxDim || $origH > $maxDim) {
            $ratio = min($maxDim / $origW, $maxDim / $origH);
            $newW = max(1, (int)round($origW * $ratio));
            $newH = max(1, (int)round($origH * $ratio));
        } else {
            $newW = $origW;
            $newH = $origH;
        }

        $dstImg = imagecreatetruecolor($newW, $newH);
        imagealphablending($dstImg, false);
        imagesavealpha($dstImg, true);
        $transparent = imagecolorallocatealpha($dstImg, 255, 255, 255, 127);
        imagefilledrectangle($dstImg, 0, 0, $newW, $newH, $transparent);

        imagecopyresampled($dstImg, $srcImg, 0, 0, 0, 0, $newW, $newH, $origW, $origH);

        if (@imagewebp($dstImg, $destination, 82)) {
            $optimized = true;
        }

        imagedestroy($dstImg);
        imagedestroy($srcImg);
    }
}

if (!$optimized) {
    $fileName = $baseName . '.' . $allowedMimeToExt[$mimeType];
    $destination = UPLOAD_DIR . $fileName;
    if (!move_uploaded_file($file['tmp_name'], $destination)) {
        jsonError('Không thể lưu file.', 500);
    }
}

jsonSuccess([
    'imageUrl'  => UPLOAD_URL . $fileName,
    'optimized' => $optimized,
], 'Tải ảnh lên thành công.');
