<?php
/**
 * Helper tạo URL cho tài nguyên tĩnh nội bộ kèm tham số phiên bản ?v=<filemtime>
 * để chống cache cũ khi cập nhật CSS/JS.
 *
 * Hoạt động đồng nhất ở cả trang gốc (/products.php) lẫn thư mục con (/admin/*)
 * nhờ tính đường dẫn gốc từ dirname(__DIR__) (= thư mục frontend/).
 */

function asset_url(string $path): string
{
    static $mtimeCache = [];

    // Bỏ query string cũ nếu có và chuẩn hóa dấu /
    $cleanPath = (string)parse_url($path, PHP_URL_PATH);
    $normalized = '/' . ltrim($cleanPath, '/');

    if (!array_key_exists($normalized, $mtimeCache)) {
        $docRoot = dirname(__DIR__); // .../frontend
        $fullPath = $docRoot . $normalized;
        if (is_file($fullPath)) {
            $mtime = @filemtime($fullPath);
            $mtimeCache[$normalized] = ($mtime !== false) ? (int)$mtime : null;
        } else {
            $mtimeCache[$normalized] = null;
        }
    }

    if ($mtimeCache[$normalized] !== null) {
        return $normalized . '?v=' . $mtimeCache[$normalized];
    }

    return $normalized;
}
