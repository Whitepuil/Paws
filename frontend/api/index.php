<?php
/**
 * API Router - /api/index.php
 * Điều hướng request REST API - Paws & Petals
 */

require_once __DIR__ . '/../config/config.php';
require_once __DIR__ . '/../includes/models/User.php';
require_once __DIR__ . '/../includes/models/Product.php';
require_once __DIR__ . '/../includes/models/Cart.php';
require_once __DIR__ . '/../includes/models/Order.php';

if ($_SERVER['REQUEST_METHOD'] === 'OPTIONS') {
    http_response_code(204);
    exit;
}

// Chống CSRF cho mọi request thay đổi dữ liệu (POST/PUT/PATCH/DELETE)
verifyCsrfHeader();

// Lấy path sau /api/
$requestUri = parse_url($_SERVER['REQUEST_URI'], PHP_URL_PATH);
$basePath = '/api/';
$path = substr($requestUri, strpos($requestUri, $basePath) + strlen($basePath));
$path = trim($path, '/');
$segments = $path === '' ? [] : explode('/', $path);
$method = $_SERVER['REQUEST_METHOD'];
$resource = $segments[0] ?? '';

try {
    // ===================== AUTH =====================
    // POST /api/auth/register
    if ($resource === 'auth' && ($segments[1] ?? '') === 'register' && $method === 'POST') {
        require __DIR__ . '/auth/register.php';
        exit;
    }
    // POST /api/auth/login
    if ($resource === 'auth' && ($segments[1] ?? '') === 'login' && $method === 'POST') {
        require __DIR__ . '/auth/login.php';
        exit;
    }
    // POST /api/auth/logout
    if ($resource === 'auth' && ($segments[1] ?? '') === 'logout' && $method === 'POST') {
        require __DIR__ . '/auth/logout.php';
        exit;
    }
    // POST /api/auth/google
    if ($resource === 'auth' && ($segments[1] ?? '') === 'google' && $method === 'POST') {
        require __DIR__ . '/auth/google.php';
        exit;
    }
    // POST /api/auth/forgot-password
    if ($resource === 'auth' && ($segments[1] ?? '') === 'forgot-password' && $method === 'POST') {
        require __DIR__ . '/auth/forgot_password.php';
        exit;
    }
    // POST /api/auth/verify-reset-otp
    if ($resource === 'auth' && ($segments[1] ?? '') === 'verify-reset-otp' && $method === 'POST') {
        require __DIR__ . '/auth/verify_reset_otp.php';
        exit;
    }
    // POST /api/auth/reset-password
    if ($resource === 'auth' && ($segments[1] ?? '') === 'reset-password' && $method === 'POST') {
        require __DIR__ . '/auth/reset_password.php';
        exit;
    }

    // ===================== PRODUCTS =====================
    // GET /api/products | GET /api/products/:id
    if ($resource === 'products') {
        if ($method === 'GET' && !isset($segments[1])) {
            require __DIR__ . '/products/list.php';
            exit;
        }
        if ($method === 'GET' && isset($segments[1])) {
            $_GET['id'] = $segments[1];
            require __DIR__ . '/products/detail.php';
            exit;
        }
        if ($method === 'POST' && !isset($segments[1])) {
            require __DIR__ . '/products/create.php';
            exit;
        }
        if ($method === 'PUT' && isset($segments[1])) {
            $_GET['id'] = $segments[1];
            require __DIR__ . '/products/update.php';
            exit;
        }
        if ($method === 'DELETE' && isset($segments[1])) {
            $_GET['id'] = $segments[1];
            require __DIR__ . '/products/delete.php';
            exit;
        }
    }

    // ===================== CART =====================
    if ($resource === 'cart') {
        if ($method === 'GET' && !isset($segments[1])) {
            require __DIR__ . '/cart/get.php';
            exit;
        }
        if ($method === 'POST' && ($segments[1] ?? '') === 'items') {
            require __DIR__ . '/cart/add_item.php';
            exit;
        }
        if ($method === 'PUT' && ($segments[1] ?? '') === 'items' && isset($segments[2])) {
            $_GET['cartItemId'] = $segments[2];
            require __DIR__ . '/cart/update_item.php';
            exit;
        }
        if ($method === 'DELETE' && ($segments[1] ?? '') === 'items' && isset($segments[2])) {
            $_GET['cartItemId'] = $segments[2];
            require __DIR__ . '/cart/remove_item.php';
            exit;
        }
    }

    // ===================== ORDERS =====================
    if ($resource === 'orders') {
        if ($method === 'POST' && !isset($segments[1])) {
            require __DIR__ . '/orders/create.php';
            exit;
        }
        if ($method === 'GET' && !isset($segments[1])) {
            require __DIR__ . '/orders/list.php';
            exit;
        }
        if ($method === 'GET' && isset($segments[1]) && !isset($segments[2])) {
            $_GET['id'] = $segments[1];
            require __DIR__ . '/orders/detail.php';
            exit;
        }
        // POST /api/orders/:id/cancel-request - User gửi yêu cầu huỷ
        if ($method === 'POST' && isset($segments[1]) && ($segments[2] ?? '') === 'cancel-request') {
            $_GET['id'] = $segments[1];
            require __DIR__ . '/orders/cancel_request.php';
            exit;
        }
    }

    // ===================== ADMIN =====================
    // GET /api/admin/users - danh sách khách hàng
    if ($resource === 'admin' && ($segments[1] ?? '') === 'users' && !isset($segments[2]) && $method === 'GET') {
        require __DIR__ . '/admin/users.php';
        exit;
    }
    // GET /api/admin/users/:id - chi tiết 1 khách hàng
    if ($resource === 'admin' && ($segments[1] ?? '') === 'users' && isset($segments[2]) && $method === 'GET') {
        $_GET['id'] = $segments[2];
        require __DIR__ . '/admin/user_detail.php';
        exit;
    }
    if ($resource === 'admin' && ($segments[1] ?? '') === 'upload-image' && $method === 'POST') {
        require __DIR__ . '/admin/upload_image.php';
        exit;
    }
    // GET /api/admin/cancel-requests - Admin xem danh sách yêu cầu huỷ
    if ($resource === 'admin' && ($segments[1] ?? '') === 'cancel-requests' && $method === 'GET') {
        require __DIR__ . '/admin/cancel_requests.php';
        exit;
    }
    // POST /api/admin/cancel-requests/:id/review - Admin duyệt/từ chối yêu cầu huỷ
    if ($resource === 'admin' && ($segments[1] ?? '') === 'cancel-requests'
        && isset($segments[2]) && ($segments[3] ?? '') === 'review' && $method === 'POST') {
        $_GET['id'] = $segments[2];
        require __DIR__ . '/admin/review_cancel.php';
        exit;
    }
    // GET /api/admin/orders - Admin xem tất cả đơn hàng
if ($resource === 'admin' && ($segments[1] ?? '') === 'orders'
    && !isset($segments[2]) && $method === 'GET') {
    require __DIR__ . '/admin/orders.php';
    exit;
}

// POST /api/admin/orders/:id/status - Admin duyệt đơn hàng
if ($resource === 'admin' && ($segments[1] ?? '') === 'orders'
    && isset($segments[2]) && ($segments[3] ?? '') === 'status' && $method === 'POST') {
    $_GET['id'] = $segments[2];
    require __DIR__ . '/admin/update_order_status.php';
    exit;
}

    jsonError('Endpoint không tồn tại.', 404);
} catch (Throwable $e) {
    jsonError('Lỗi hệ thống: ' . $e->getMessage(), 500);
}
