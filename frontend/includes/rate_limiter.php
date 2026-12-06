<?php
/**
 * Rate Limiter thuần PHP + MySQL (bảng login_attempts) cho Đăng nhập & Gửi OTP.
 *
 * Lưu ý kiến trúc:
 * - Server nằm sau Netlify Reverse Proxy nên REMOTE_ADDR thường là IP của proxy.
 * - Hàm get_client_ip() ưu tiên phần tử đầu tiên hợp lệ của X-Forwarded-For.
 * - Tuy nhiên, vì X-Forwarded-For có thể bị giả mạo nếu kẻ tấn công gọi thẳng vào EC2,
 *   giới hạn theo `identifier` (username/email chuẩn hóa chữ thường) là lớp bảo vệ CHÍNH,
 *   còn giới hạn theo `ip` là lớp bảo vệ bổ sung chống dò nhiều tài khoản cùng lúc.
 */

function get_client_ip(): string
{
    if (!empty($_SERVER['HTTP_X_FORWARDED_FOR'])) {
        $parts = explode(',', (string)$_SERVER['HTTP_X_FORWARDED_FOR']);
        $first = trim($parts[0]);
        if (filter_var($first, FILTER_VALIDATE_IP) !== false) {
            return $first;
        }
    }

    $remote = trim((string)($_SERVER['REMOTE_ADDR'] ?? ''));
    if (filter_var($remote, FILTER_VALIDATE_IP) !== false) {
        return $remote;
    }

    return '0.0.0.0';
}

function normalizeRateLimitIdentifier(string $identifier): string
{
    return mb_strtolower(trim($identifier), 'UTF-8');
}

function formatWaitDurationVi(int $seconds): string
{
    $seconds = max(1, $seconds);
    $mins = intdiv($seconds, 60);
    $secs = $seconds % 60;
    if ($mins > 0 && $secs > 0) {
        return "{$mins} phút {$secs} giây";
    }
    if ($mins > 0) {
        return "{$mins} phút";
    }
    return "{$secs} giây";
}

/**
 * Dọn dữ liệu cũ quá 24 giờ với xác suất 1% mỗi request (không cần cron job).
 */
function maybeCleanupOldLoginAttempts(PDO $db): void
{
    try {
        if (random_int(1, 100) === 1) {
            $db->exec("DELETE FROM login_attempts WHERE created_at < DATE_SUB(NOW(), INTERVAL 24 HOUR)");
        }
    } catch (Throwable $e) {
        // Không làm gián đoạn luồng chính nếu cleanup lỗi
    }
}

/**
 * Kiểm tra xem identifier hoặc IP đã vượt ngưỡng trong cửa sổ $windowSeconds (mặc định 15 phút) chưa.
 * Trả về ['blocked' => bool, 'retryAfter' => int, 'message' => string].
 */
function checkRateLimit(
    string $identifier,
    string $action = 'login',
    int $maxPerIdentifier = 5,
    int $maxPerIp = 20,
    int $windowSeconds = 900
): array {
    $db = getDbConnection();
    maybeCleanupOldLoginAttempts($db);

    $normId = normalizeRateLimitIdentifier($identifier);
    $ip = get_client_ip();

    // 1. Lớp bảo vệ chính: kiểm tra theo identifier
    $stmtId = $db->prepare(
        "SELECT COUNT(*) AS cnt,
                MAX(TIMESTAMPDIFF(SECOND, created_at, NOW())) AS max_age
         FROM login_attempts
         WHERE action = ? AND identifier = ?
           AND created_at >= DATE_SUB(NOW(), INTERVAL ? SECOND)"
    );
    $stmtId->execute([$action, $normId, $windowSeconds]);
    $rowId = $stmtId->fetch();

    if ($rowId && (int)$rowId['cnt'] >= $maxPerIdentifier) {
        $oldestAge = (int)($rowId['max_age'] ?? 0);
        $retryAfter = max(1, $windowSeconds - $oldestAge);
        $waitText = formatWaitDurationVi($retryAfter);
        return [
            'blocked'    => true,
            'retryAfter' => $retryAfter,
            'message'    => "Bạn đã thực hiện quá nhiều lần. Vui lòng thử lại sau {$waitText}.",
        ];
    }

    // 2. Lớp bảo vệ bổ sung: kiểm tra theo IP
    $stmtIp = $db->prepare(
        "SELECT COUNT(*) AS cnt,
                MAX(TIMESTAMPDIFF(SECOND, created_at, NOW())) AS max_age
         FROM login_attempts
         WHERE action = ? AND ip = ?
           AND created_at >= DATE_SUB(NOW(), INTERVAL ? SECOND)"
    );
    $stmtIp->execute([$action, $ip, $windowSeconds]);
    $rowIp = $stmtIp->fetch();

    if ($rowIp && (int)$rowIp['cnt'] >= $maxPerIp) {
        $oldestAge = (int)($rowIp['max_age'] ?? 0);
        $retryAfter = max(1, $windowSeconds - $oldestAge);
        $waitText = formatWaitDurationVi($retryAfter);
        return [
            'blocked'    => true,
            'retryAfter' => $retryAfter,
            'message'    => "Bạn đã thực hiện quá nhiều lần. Vui lòng thử lại sau {$waitText}.",
        ];
    }

    return ['blocked' => false, 'retryAfter' => 0, 'message' => ''];
}

/**
 * Ghi nhận 1 lần thử (đăng nhập thất bại hoặc gửi yêu cầu OTP)
 */
function recordRateLimitAttempt(string $identifier, string $action = 'login'): void
{
    $db = getDbConnection();
    $normId = normalizeRateLimitIdentifier($identifier);
    $ip = get_client_ip();

    $stmt = $db->prepare(
        "INSERT INTO login_attempts (ip, identifier, action, created_at) VALUES (?, ?, ?, NOW())"
    );
    $stmt->execute([$ip, $normId, $action]);
}

/**
 * Xóa toàn bộ các dòng thất bại của identifier khi đăng nhập thành công
 */
function clearRateLimitAttempts(string $identifier, string $action = 'login'): void
{
    $db = getDbConnection();
    $normId = normalizeRateLimitIdentifier($identifier);

    $stmt = $db->prepare("DELETE FROM login_attempts WHERE action = ? AND identifier = ?");
    $stmt->execute([$action, $normId]);
}
