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

/**
 * Custom confirmation modal (thay thế window.confirm mặc định của trình duyệt)
 */
function showAdminConfirm({ title = 'Xác nhận thao tác', message = '', confirmText = 'Xác nhận', cancelText = 'Quay lại', variant = 'primary' } = {}) {
    return new Promise((resolve) => {
        const existing = document.getElementById('admin-confirm-modal');
        if (existing) existing.remove();

        const isDanger = variant === 'danger';
        const iconBg = isDanger ? 'bg-red-100 text-red-600' : 'bg-emerald-100 text-emerald-700';
        const iconName = isDanger ? 'warning' : 'check_circle';
        const confirmBtnClass = isDanger
            ? 'bg-red-600 hover:bg-red-700 text-white'
            : 'bg-emerald-600 hover:bg-emerald-700 text-white';

        const modal = document.createElement('div');
        modal.id = 'admin-confirm-modal';
        modal.className = 'fixed inset-0 z-[70] flex items-center justify-center p-4 bg-black/50 backdrop-blur-[2px]';
        modal.innerHTML = `
            <div class="bg-white rounded-2xl shadow-2xl max-w-md w-full p-6 border border-gray-100 animate-fade-in">
                <div class="flex items-start gap-4">
                    <div class="w-11 h-11 rounded-full ${iconBg} flex items-center justify-center shrink-0">
                        <span class="material-symbols-outlined">${iconName}</span>
                    </div>
                    <div class="flex-1">
                        <h3 class="text-lg font-bold text-gray-900">${title}</h3>
                        <p class="text-sm text-gray-600 mt-1.5 leading-relaxed">${message}</p>
                    </div>
                </div>
                <div class="flex justify-end gap-3 mt-6">
                    <button type="button" id="admin-confirm-cancel" class="px-4 py-2.5 rounded-xl border border-gray-200 text-sm font-semibold text-gray-600 hover:bg-gray-50 transition-colors">${cancelText}</button>
                    <button type="button" id="admin-confirm-ok" class="px-5 py-2.5 rounded-xl text-sm font-semibold ${confirmBtnClass} transition-colors shadow-sm">${confirmText}</button>
                </div>
            </div>
        `;

        const cleanup = (result) => {
            document.removeEventListener('keydown', onKey);
            modal.remove();
            resolve(result);
        };
        const onKey = (e) => { if (e.key === 'Escape') cleanup(false); };

        modal.addEventListener('click', (e) => { if (e.target === modal) cleanup(false); });
        modal.querySelector('#admin-confirm-cancel').addEventListener('click', () => cleanup(false));
        modal.querySelector('#admin-confirm-ok').addEventListener('click', () => cleanup(true));
        document.addEventListener('keydown', onKey);

        document.body.appendChild(modal);
        modal.querySelector('#admin-confirm-ok').focus();
    });
}
