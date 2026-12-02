<?php
/**
 * TIỆN ÍCH: Tạo password hash bcrypt chính xác cho môi trường PHP hiện tại.
 * Cách dùng:
 *   1. Truy cập: http://localhost/reset_admin_password.php?password=admin123
 *   2. Copy hash trả về, UPDATE vào DB: 
 *      UPDATE User SET passwordHash = '<hash>' WHERE username = 'admin';
 *   3. XÓA FILE NÀY sau khi dùng xong (vì lý do an toàn).
 */

header('Content-Type: text/plain; charset=utf-8');

$password = $_GET['password'] ?? null;

if (!$password) {
    echo "Vui lòng truyền tham số ?password=...\n";
    echo "Ví dụ: reset_admin_password.php?password=admin123\n";
    exit;
}

$hash = password_hash($password, PASSWORD_BCRYPT);

echo "Password gốc: $password\n";
echo "Bcrypt hash : $hash\n\n";
echo "Câu lệnh SQL để cập nhật:\n";
echo "UPDATE User SET passwordHash = '$hash' WHERE username = 'admin';\n\n";
echo "⚠️  LƯU Ý: Hãy xóa file reset_admin_password.php này sau khi sử dụng!\n";
