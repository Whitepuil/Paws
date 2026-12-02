/**
 * admin.js - Helper riêng cho trang Admin
 * Bảo vệ route: nếu chưa đăng nhập hoặc không phải admin -> redirect về /admin/login.php
 */

function guardAdminPage() {
    if (!Auth.isLoggedIn() || !Auth.isAdmin()) {
        window.location.href = '/admin/login.php';
        return false;
    }
    return true;
}

function setupAdminNavbar() {
    const user = Auth.getUser();
    document.querySelectorAll('.js-admin-username').forEach(el => {
        el.textContent = user ? (user.fullName || user.username) : 'Admin';
    });
    document.querySelectorAll('.js-admin-logout').forEach(el => {
        el.addEventListener('click', (e) => {
            e.preventDefault();
            Auth.logout();
            window.location.href = '/admin/login.php';
        });
    });
}

document.addEventListener('DOMContentLoaded', () => {
    if (guardAdminPage()) {
        setupAdminNavbar();
    }
});
