/**
 * app.js - Helper chung cho toàn bộ Frontend Paws & Petals
 * Xác thực bằng HttpOnly Cookie (server-side) + chống CSRF bằng header X-Requested-With: fetch.
 * Không lưu hay đọc bất kỳ token nào trong localStorage.
 */

const API_BASE = '/api';

// ============================================================
// AUTH - Đọc trạng thái user từ server (window.__PAWS_USER__), không dùng localStorage
// ============================================================
const Auth = {
    getUser() {
        return window.__PAWS_USER__ || null;
    },
    isLoggedIn() {
        return !!this.getUser();
    },
    isAdmin() {
        const user = this.getUser();
        return !!(user && user.role === 'admin');
    },
    async logout(redirectTo = '/auth.php') {
        try {
            await fetch(`${API_BASE}/auth/logout`, {
                method: 'POST',
                credentials: 'same-origin',
                headers: { 'X-Requested-With': 'fetch' },
            });
        } catch (e) {
            // Bỏ qua lỗi mạng khi đăng xuất
        }
        window.__PAWS_USER__ = null;
        window.location.href = redirectTo;
    },
};

// ============================================================
// API REQUEST - Gửi HttpOnly Cookie tự động (credentials: 'same-origin')
// kèm header chống CSRF (X-Requested-With: fetch)
// ============================================================
async function apiRequest(endpoint, options = {}) {
    const headers = {
        'Content-Type': 'application/json',
        'X-Requested-With': 'fetch',
        ...(options.headers || {}),
    };

    const url = `${API_BASE}${endpoint}`;
    const res = await fetch(url, {
        ...options,
        credentials: 'same-origin',
        headers,
    });
    const data = await res.json().catch(() => ({ success: false, message: 'Lỗi phản hồi từ server.' }));

    if (res.status === 401 && Auth.isLoggedIn() && !endpoint.startsWith('/auth/')) {
        const isAdminPath = window.location.pathname.startsWith('/admin/');
        window.__PAWS_USER__ = null;
        window.location.href = isAdminPath ? '/admin/login.php' : '/auth.php';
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
    return new Intl.NumberFormat('vi-VN').format(Math.round(Number(value) || 0)) + 'đ';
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
// NAVBAR SEARCH - Tìm kiếm từ mọi trang (Desktop + Mobile)
// ============================================================
function setupNavbarSearch() {
    ['navbar-search', 'mobile-navbar-search'].forEach((id) => {
        const searchInput = document.getElementById(id);
        if (!searchInput) return;

        searchInput.addEventListener('keypress', (e) => {
            if (e.key === 'Enter') {
                const term = e.target.value.trim();
                window.location.href = '/products.php' + (term ? `?search=${encodeURIComponent(term)}` : '');
            }
        });
    });
}

// ============================================================
// MOBILE MENU TOGGLE
// ============================================================
function setupMobileMenu() {
    const btn = document.getElementById('mobile-menu-btn');
    const panel = document.getElementById('mobile-nav-panel');
    const icon = document.getElementById('mobile-menu-icon');
    if (!btn || !panel) return;

    btn.addEventListener('click', () => {
        const isOpen = !panel.classList.contains('hidden');
        panel.classList.toggle('hidden', isOpen);
        btn.setAttribute('aria-expanded', String(!isOpen));
        if (icon) icon.textContent = isOpen ? 'menu' : 'close';
    });
}

// ============================================================
// MINI CART DRAWER - Giỏ hàng trượt bên phải
// ============================================================
const MiniCart = {
    async open() {
        const backdrop = document.getElementById('mini-cart-backdrop');
        const drawer = document.getElementById('mini-cart-drawer');
        if (!backdrop || !drawer) {
            window.location.href = '/cart.php';
            return;
        }

        backdrop.classList.remove('hidden');
        requestAnimationFrame(() => {
            backdrop.classList.remove('opacity-0');
            drawer.classList.remove('translate-x-full');
        });
        document.body.style.overflow = 'hidden';

        await this.load();
    },

    close() {
        const backdrop = document.getElementById('mini-cart-backdrop');
        const drawer = document.getElementById('mini-cart-drawer');
        if (!backdrop || !drawer) return;

        backdrop.classList.add('opacity-0');
        drawer.classList.add('translate-x-full');
        setTimeout(() => backdrop.classList.add('hidden'), 300);
        document.body.style.overflow = '';
    },

    async load() {
        const body = document.getElementById('mini-cart-body');
        const footer = document.getElementById('mini-cart-footer');
        const totalEl = document.getElementById('mini-cart-total');
        if (!body) return;

        if (!Auth.isLoggedIn()) {
            footer && footer.classList.add('hidden');
            body.innerHTML = `
                <div class="text-center py-14 space-y-4">
                    <div class="w-16 h-16 mx-auto rounded-full bg-surface-container flex items-center justify-center text-primary">
                        <span class="material-symbols-outlined text-3xl">shopping_bag</span>
                    </div>
                    <p class="text-sm text-on-surface-variant">Đăng nhập để xem và lưu giỏ hàng của bạn.</p>
                    <a href="/auth.php" class="inline-block px-6 py-2.5 rounded-xl bg-primary text-on-primary text-sm font-semibold hover:bg-primary-container transition-colors">
                        Đăng nhập ngay
                    </a>
                </div>`;
            return;
        }

        body.innerHTML = '<p class="text-center text-sm text-on-surface-variant py-12">Đang tải giỏ hàng...</p>';
        const res = await apiRequest('/cart');
        if (!res.success) {
            footer && footer.classList.add('hidden');
            body.innerHTML = `<p class="text-center text-sm text-error py-12">${res.message || 'Không thể tải giỏ hàng.'}</p>`;
            return;
        }

        const items = (res.data && res.data.items) ? res.data.items : [];
        if (items.length === 0) {
            footer && footer.classList.add('hidden');
            body.innerHTML = `
                <div class="text-center py-14 space-y-4">
                    <div class="w-16 h-16 mx-auto rounded-full bg-surface-container flex items-center justify-center text-on-surface-variant">
                        <span class="material-symbols-outlined text-3xl">shopping_cart</span>
                    </div>
                    <p class="text-sm text-on-surface-variant">Giỏ hàng của bạn đang trống.</p>
                    <button type="button" onclick="MiniCart.close()" class="inline-block px-5 py-2.5 rounded-xl border border-primary text-primary text-sm font-semibold hover:bg-primary hover:text-on-primary transition-colors">
                        Tiếp tục mua sắm
                    </button>
                </div>`;
            return;
        }

        const total = items.reduce((sum, it) => sum + (Number(it.price) * Number(it.quantity)), 0);
        if (totalEl) totalEl.textContent = formatCurrency(total);
        footer && footer.classList.remove('hidden');

        body.innerHTML = items.map((item) => `
            <div class="flex gap-3.5 p-3 rounded-xl bg-surface-container-low/70 border border-outline-variant/25">
                <a href="/product-detail.php?id=${item.productId}" class="w-18 h-18 w-[72px] h-[72px] rounded-lg overflow-hidden bg-surface-container shrink-0">
                    <img src="${item.imageUrl || 'https://placehold.co/120x120?text=No+Image'}" alt="${item.name}" class="w-full h-full object-cover" loading="lazy">
                </a>
                <div class="flex-1 min-w-0 flex flex-col justify-between">
                    <div class="flex items-start justify-between gap-2">
                        <a href="/product-detail.php?id=${item.productId}" class="text-sm font-semibold text-on-surface hover:text-primary line-clamp-2 leading-snug">${item.name}</a>
                        <button type="button" onclick="MiniCart.removeItem(${item.cartItemId})" title="Xóa" class="text-on-surface-variant hover:text-error transition-colors shrink-0">
                            <span class="material-symbols-outlined text-[18px]">delete_outline</span>
                        </button>
                    </div>
                    <div class="flex items-center justify-between mt-2">
                        <span class="text-sm font-bold text-primary">${formatCurrency(item.price)}</span>
                        <div class="flex items-center gap-1.5 bg-surface-container-lowest rounded-lg border border-outline-variant/40 px-1 py-0.5">
                            <button type="button" onclick="MiniCart.updateQty(${item.cartItemId}, ${item.quantity - 1})" class="w-6 h-6 flex items-center justify-center text-on-surface hover:text-primary font-bold">−</button>
                            <span class="text-xs font-bold w-5 text-center">${item.quantity}</span>
                            <button type="button" onclick="MiniCart.updateQty(${item.cartItemId}, ${item.quantity + 1})" class="w-6 h-6 flex items-center justify-center text-on-surface hover:text-primary font-bold">+</button>
                        </div>
                    </div>
                </div>
            </div>
        `).join('');
    },

    async updateQty(cartItemId, newQty) {
        if (newQty <= 0) {
            return this.removeItem(cartItemId);
        }
        const res = await apiRequest(`/cart/items/${cartItemId}`, {
            method: 'PUT',
            body: JSON.stringify({ quantity: newQty }),
        });
        if (!res.success) {
            showToast(res.message || 'Không thể cập nhật số lượng.', 'error');
            return;
        }
        await Promise.all([this.load(), refreshNavbar()]);
    },

    async removeItem(cartItemId) {
        const res = await apiRequest(`/cart/items/${cartItemId}`, { method: 'DELETE' });
        if (!res.success) {
            showToast(res.message || 'Không thể xóa sản phẩm.', 'error');
            return;
        }
        await Promise.all([this.load(), refreshNavbar()]);
    },
};

document.addEventListener('keydown', (e) => {
    if (e.key === 'Escape') MiniCart.close();
});

// ============================================================
// KHỞI CHẠY KHI DOM SẴN SÀNG
// ============================================================
document.addEventListener('DOMContentLoaded', () => {
    refreshNavbar();
    setupNavbarSearch();
    setupMobileMenu();
});