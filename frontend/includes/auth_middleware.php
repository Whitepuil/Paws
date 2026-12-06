<?php
/**
 * Middleware xác thực bằng HttpOnly Cookie JWT & bảo vệ trang phía Server - Paws & Petals
 */

/**
 * Xác định request hiện tại có đang chạy qua HTTPS không.
 * Hỗ trợ chạy sau Reverse Proxy (Netlify -> EC2) qua X-Forwarded-Proto
 * và cho phép ghi đè bằng biến môi trường COOKIE_SECURE ('true' | 'false' | 'auto').
 */
function isHttpsRequest(): bool
{
    $mode = strtolower(trim((string)COOKIE_SECURE));
    if ($mode === 'true' || $mode === '1') {
        return true;
    }
    if ($mode === 'false' || $mode === '0') {
        return false;
    }

    if (!empty($_SERVER['HTTP_X_FORWARDED_PROTO'])) {
        $proto = strtolower(trim(explode(',', $_SERVER['HTTP_X_FORWARDED_PROTO'])[0]));
        if ($proto === 'https') {
            return true;
        }
    }

    if (!empty($_SERVER['HTTPS']) && strtolower((string)$_SERVER['HTTPS']) !== 'off') {
        return true;
    }

    if ((int)($_SERVER['SERVER_PORT'] ?? 0) === 443) {
        return true;
    }

    return false;
}

/**
 * Đặt JWT vào Cookie HttpOnly (JS không thể đọc được)
 */
function setAuthCookie(string $token): void
{
    setcookie(AUTH_COOKIE_NAME, $token, [
        'expires'  => time() + JWT_EXPIRE,
        'path'     => '/',
        'secure'   => isHttpsRequest(),
        'httponly' => true,
        'samesite' => 'Lax',
    ]);
    $_COOKIE[AUTH_COOKIE_NAME] = $token;
}

/**
 * Xóa Cookie xác thực khi đăng xuất (cùng path và flags)
 */
function clearAuthCookie(): void
{
    setcookie(AUTH_COOKIE_NAME, '', [
        'expires'  => time() - 3600,
        'path'     => '/',
        'secure'   => isHttpsRequest(),
        'httponly' => true,
        'samesite' => 'Lax',
    ]);
    unset($_COOKIE[AUTH_COOKIE_NAME]);
}

/**
 * Lấy JWT trực tiếp từ HttpOnly Cookie (không đọc từ Authorization header hay ?token=)
 */
function getAuthTokenFromCookie(): ?string
{
    $token = $_COOKIE[AUTH_COOKIE_NAME] ?? '';
    return is_string($token) && $token !== '' ? $token : null;
}

/**
 * Lấy thông tin user hiện tại ở phía server từ HttpOnly Cookie (cache theo request).
 * Trả về array an toàn [userId, username, email, fullName, role] hoặc null nếu chưa đăng nhập.
 */
function getCurrentUser(): ?array
{
    static $loaded = false;
    static $cachedUser = null;

    if ($loaded) {
        return $cachedUser;
    }
    $loaded = true;

    $token = getAuthTokenFromCookie();
    if (!$token) {
        return null;
    }

    $payload = JWT::decode($token);
    if (!$payload || empty($payload['userId'])) {
        return null;
    }

    try {
        $db = getDbConnection();
        $stmt = $db->prepare(
            "SELECT userId, username, email, fullName, role FROM User WHERE userId = ? LIMIT 1"
        );
        $stmt->execute([(int)$payload['userId']]);
        $row = $stmt->fetch();
        if ($row) {
            $row['userId'] = (int)$row['userId'];
            $cachedUser = $row;
        }
    } catch (Throwable $e) {
        $cachedUser = null;
    }

    return $cachedUser;
}

/**
 * Guard phía server cho trang yêu cầu đăng nhập (cart, checkout, orders, order-success)
 */
function requireAuthPage(): array
{
    $user = getCurrentUser();
    if (!$user) {
        header('Location: /auth.php');
        exit;
    }
    return $user;
}

/**
 * Guard phía server cho trang quản trị (/admin/*)
 */
function requireAdminPage(): array
{
    $user = getCurrentUser();
    if (!$user || ($user['role'] ?? '') !== 'admin') {
        header('Location: /admin/login.php');
        exit;
    }
    return $user;
}

/**
 * verifyToken: kiểm tra JWT trong HttpOnly Cookie cho API.
 * Trả về payload (userId, role) nếu hợp lệ, nếu không -> trả lỗi 401 và dừng script.
 */
function verifyToken(): array
{
    $token = getAuthTokenFromCookie();

    if (!$token) {
        jsonError('Vui lòng đăng nhập để tiếp tục.', 401);
    }

    $payload = JWT::decode($token);

    if (!$payload) {
        jsonError('Phiên đăng nhập không hợp lệ hoặc đã hết hạn.', 401);
    }

    return $payload; // ['userId' => ..., 'role' => ..., 'iat' => ..., 'exp' => ...]
}

/**
 * verifyAdminToken: decode JWT từ cookie -> kiểm tra role === "admin" -> từ chối 403 nếu không hợp lệ
 */
function verifyAdminToken(): array
{
    $payload = verifyToken();

    if (!isset($payload['role']) || $payload['role'] !== 'admin') {
        jsonError('Bạn không có quyền truy cập (chỉ Admin).', 403);
    }

    return $payload;
}

/**
 * Chống CSRF cho mọi request thay đổi dữ liệu (POST/PUT/PATCH/DELETE) vào /api/*
 * Yêu cầu custom header X-Requested-With: fetch (trình duyệt chặn cross-site form/simple request tự gắn header này).
 */
function verifyCsrfHeader(): void
{
    $method = strtoupper($_SERVER['REQUEST_METHOD'] ?? 'GET');
    if (!in_array($method, ['POST', 'PUT', 'PATCH', 'DELETE'], true)) {
        return;
    }

    $xrw = $_SERVER['HTTP_X_REQUESTED_WITH'] ?? '';
    if ($xrw === '' && function_exists('getallheaders')) {
        $headers = getallheaders();
        $xrw = $headers['X-Requested-With'] ?? $headers['x-requested-with'] ?? '';
    }

    if (strtolower(trim((string)$xrw)) !== 'fetch') {
        jsonError('Yêu cầu bị từ chối do thiếu header bảo vệ CSRF.', 403);
    }
}
