/**
 * app.js - Helper chung cho toàn bộ Frontend Paws & Petals
 * Quản lý JWT token (localStorage), gọi API, cập nhật giao diện theo trạng thái đăng nhập
 */

const API_BASE = '/api';

// ============================================================
// AUTH - Quản lý JWT token trong localStorage
// ============================================================
const Auth = {
    getToken() {
        return localStorage.getItem('paws_token');
    },
    setToken(token) {
        localStorage.setItem('paws_token', token);
    },
    getUser() {
        const raw = localStorage.getItem('paws_user');
        return raw ? JSON.parse(raw) : null;
    },
    setUser(user) {
        localStorage.setItem('paws_user', JSON.stringify(user));
    },
    isLoggedIn() {
        return !!this.getToken();
    },
    isAdmin() {
        const user = this.getUser();
        return user && user.role === 'admin';
    },
    logout() {
        localStorage.removeItem('paws_token');
        localStorage.removeItem('paws_user');
        window.location.href = '/auth.php';
    },
};

// ============================================================
// API REQUEST - Gọi API chung, tự đính kèm Bearer Token
// Gửi token cả qua header VÀ query string (?token=) để đảm bảo
// hoạt động trên mọi cấu hình Apache/PHP (một số server Windows
// không tự forward header Authorization tới PHP).
// ============================================================
async function apiRequest(endpoint, options = {}) {
    const headers = { 'Content-Type': 'application/json', ...(options.headers || {}) };
    const token = Auth.getToken();
    if (token) headers['Authorization'] = `Bearer ${token}`;

    let url = `${API_BASE}${endpoint}`;
    if (token) {
        url += (url.includes('?') ? '&' : '?') + `token=${encodeURIComponent(token)}`;
    }

    const res = await fetch(url, { ...options, headers });
    const data = await res.json().catch(() => ({ success: false, message: 'Lỗi phản hồi từ server.' }));

    if (res.status === 401 && token && !endpoint.startsWith('/auth/')) {
        Auth.logout();
    }

    return { ok: res.ok, status: res.status, ...data };
}

// ============================================================
// TOAST - Thông báo nổi (thay alert())
// ============================================================
function showToast(message, type = 'success') {
    let container = document.getElementById('toast-container');
    if (!container) {
        container = document.createElement('div');
        container.id = 'toast-container';
        container.style.cssText = 'position:fixed;top:90px;right:20px;z-index:9999;display:flex;flex-direction:column;gap:8px;';
        document.body.appendChild(container);
    }

    const toast = document.createElement('div');
    toast.textContent = message;
    const bg = type === 'success' ? '#16a34a' : (type === 'error' ? '#ba1a1a' : '#904521');
    toast.style.cssText = `padding:14px 20px;border-radius:12px;color:#fff;font-weight:600;font-size:14px;
        box-shadow:0 8px 20px rgba(0,0,0,0.15);background:${bg};min-width:240px;
        transition:opacity 0.3s ease,transform 0.3s ease;opacity:0;transform:translateX(20px);`;

    container.appendChild(toast);
    requestAnimationFrame(() => {
        toast.style.opacity = '1';
        toast.style.transform = 'translateX(0)';
    });

    setTimeout(() => {
        toast.style.opacity = '0';
        setTimeout(() => toast.remove(), 300);
    }, 3000);
}

// ============================================================
// NAVBAR - Cập nhật số lượng giỏ hàng + tên user
// ============================================================
async function refreshNavbar() {
    const cartBadges = document.querySelectorAll('.js-cart-count');
    const userNameEls = document.querySelectorAll('.js-username');
    const guestLinks = document.querySelectorAll('.js-guest-only');
    const userLinks = document.querySelectorAll('.js-user-only');

    if (!Auth.isLoggedIn()) {
        cartBadges.forEach(el => el.style.display = 'none');
        guestLinks.forEach(el => el.style.display = '');
        userLinks.forEach(el => el.style.display = 'none');
        return;
    }

    guestLinks.forEach(el => el.style.display = 'none');
    userLinks.forEach(el => el.style.display = '');

    const user = Auth.getUser();
    if (user) {
        userNameEls.forEach(el => el.textContent = user.fullName || user.username);
    }

    const res = await apiRequest('/cart');
    if (res.success) {
        const count = res.data.items.reduce((sum, item) => sum + item.quantity, 0);
        cartBadges.forEach(el => {
            el.textContent = count;
            el.style.display = count > 0 ? '' : 'none';
        });
    }
}

// ============================================================
// FORMAT CURRENCY
// ============================================================
function formatCurrency(value) {
    return new Intl.NumberFormat('vi-VN').format(Math.round(value)) + 'đ';
}

// ============================================================
// FORMAT DATETIME
//
// MySQL lưu UTC (giờ quốc tế, không có timezone offset).
// Ví dụ DB lưu: "2026-07-10 08:00:06" → thực ra là 15:00:06 VN
//
// JS Date() hiểu chuỗi "2026-07-10T08:00:06Z" là UTC
// → tự convert sang giờ trình duyệt (VN = UTC+7)
// → hiển thị đúng: 15:00:06
// ============================================================
function formatDateTime(mysqlDatetime) {
    if (!mysqlDatetime) return '';
    // Thêm "Z" = đánh dấu UTC, JS tự convert sang giờ địa phương
    const iso = mysqlDatetime.replace(' ', 'T') + 'Z';
    return new Date(iso).toLocaleString('vi-VN', {
        day:    '2-digit',
        month:  '2-digit',
        year:   'numeric',
        hour:   '2-digit',
        minute: '2-digit',
        second: '2-digit',
        hour12: false,
    });
}

// ============================================================
// NAVBAR SEARCH - Tìm kiếm từ mọi trang
// ============================================================
function setupNavbarSearch() {
    const searchInput = document.getElementById('navbar-search');
    if (!searchInput) return;

    searchInput.addEventListener('keypress', (e) => {
        if (e.key === 'Enter') {
            const term = e.target.value.trim();
            window.location.href = '/products.php' + (term ? `?search=${encodeURIComponent(term)}` : '');
        }
    });
}

// ============================================================
// KHỞI CHẠY KHI DOM SẴN SÀNG
// ============================================================
document.addEventListener('DOMContentLoaded', () => {
    refreshNavbar();
    setupNavbarSearch();
});