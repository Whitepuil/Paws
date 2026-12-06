<?php
/**
 * POST /api/auth/logout
 * Xóa HttpOnly Cookie xác thực
 */

clearAuthCookie();

jsonSuccess(null, 'Đăng xuất thành công.');
