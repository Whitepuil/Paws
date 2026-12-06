<!DOCTYPE html>
<html class="light" lang="vi">
<head>
<meta charset="utf-8">
<meta content="width=device-width, initial-scale=1.0" name="viewport">
<title>Quản lý Khách hàng | Paws &amp; Petals Admin</title>
<?php include __DIR__ . '/../includes/partials/favicon.php'; ?>
<script src="https://cdn.tailwindcss.com?plugins=forms,container-queries"></script>
<link href="https://fonts.googleapis.com/css2?family=Be+Vietnam+Pro:wght@400;500;600;700;800&display=swap" rel="stylesheet">
<link href="https://fonts.googleapis.com/css2?family=Material+Symbols+Outlined:wght,FILL@100..700,0..1&display=swap" rel="stylesheet">
<script id="tailwind-config">
        tailwind.config = { darkMode: "class", theme: { extend: {
                    "colors": {
                        "outline": "#87736b","on-secondary-container": "#6e6353","on-error-container": "#93000a",
                        "surface-dim": "#e1d8d4","surface-container-lowest": "#ffffff","surface-container-low": "#fbf2ed",
                        "on-primary-fixed": "#360f00","on-tertiary-fixed-variant": "#474742","surface-bright": "#fff8f5",
                        "inverse-on-surface": "#f8efea","on-tertiary-container": "#fdfaf3","surface-container-high": "#efe6e2",
                        "on-surface-variant": "#54433c","background": "#fff8f5","outline-variant": "#dac1b8",
                        "surface-variant": "#e9e1dc","on-background": "#1e1b18","tertiary-fixed-dim": "#c9c6c0",
                        "surface-container": "#f5ece7","inverse-surface": "#34302c","error": "#ba1a1a",
                        "on-secondary-fixed-variant": "#4f4537","on-error": "#ffffff","surface": "#fff8f5",
                        "error-container": "#ffdad6","secondary-fixed": "#f0e0cc","tertiary-fixed": "#e5e2db",
                        "primary-container": "#af5d37","primary-fixed-dim": "#ffb596","secondary-fixed-dim": "#d3c4b1",
                        "surface-tint": "#954925","primary": "#904521","on-surface": "#1e1b18",
                        "on-primary-fixed-variant": "#77320f","surface-container-highest": "#e9e1dc",
                        "on-secondary": "#ffffff","inverse-primary": "#ffb596","secondary": "#675d4d",
                        "on-secondary-fixed": "#221a0e","on-primary-container": "#fff9f8","secondary-container": "#f0e0cc",
                        "on-tertiary-fixed": "#1c1c18","on-primary": "#ffffff","tertiary": "#5c5b56",
                        "tertiary-container": "#74736e","on-tertiary": "#ffffff","primary-fixed": "#ffdbcd",
                        "admin-blue": "#2563eb","admin-blue-dark": "#1d4ed8"
                    },
                    "borderRadius": {"DEFAULT": "0.25rem","lg": "0.5rem","xl": "0.75rem","2xl": "1rem","full": "9999px"},
                    "spacing": {"margin-desktop": "40px","gutter": "24px","container-max": "1280px","margin-mobile": "16px","unit": "8px"}
        }}}
    </script>
<style>
        body { font-family: 'Be Vietnam Pro', sans-serif; background-color: #f9fafb; }
        .nav-item-active { background-color: #2563eb; color: white; }
        .material-symbols-outlined { font-variation-settings: 'FILL' 0, 'wght' 400, 'GRAD' 0, 'opsz' 24; }
        .modal-backdrop { background: rgba(0,0,0,0.45); backdrop-filter: blur(2px); }
        .clickable-row { cursor: pointer; }
        .order-status-badge { display:inline-flex; align-items:center; gap:4px; padding:4px 10px; border-radius:999px; font-size:11px; font-weight:700; }
    </style>
</head>
<body class="flex min-h-screen text-on-surface">

<?php $activeMenu = 'customers'; include __DIR__ . '/partials/sidebar.php'; ?>

<main class="flex-1 flex flex-col min-w-0">
<header class="bg-white shadow-sm px-margin-desktop py-6 flex justify-between items-center sticky top-0 z-40">
<h1 class="font-headline-md text-headline-md text-gray-900">Danh sách Khách hàng</h1>
<div class="flex items-center gap-4">
<div class="h-8 w-[1px] bg-gray-200 mx-2"></div>
<div class="flex items-center gap-3">
<div class="text-right hidden sm:block">
<p class="font-label-md text-label-md text-gray-900 leading-none">Xin chào, <span class="js-admin-username">Admin</span></p>
<p class="text-xs text-gray-500 mt-1">Quản trị viên</p>
</div>
</div>
</div>
</header>

<div class="p-margin-desktop space-y-8 max-w-container-max mx-auto w-full">
<section class="flex flex-col md:flex-row justify-between items-start md:items-center gap-4">
<div>
<h3 class="text-gray-900 font-headline-lg text-headline-lg">Danh sách Khách hàng</h3>
<p class="text-gray-500 font-body-md text-body-md">Bấm vào 1 khách hàng để xem chi tiết và lịch sử mua hàng</p>
</div>
<div class="relative w-full md:w-80 group">
<span class="material-symbols-outlined absolute left-4 top-1/2 -translate-y-1/2 text-gray-400 group-focus-within:text-primary transition-colors">search</span>
<input id="search-input" class="w-full pl-12 pr-6 py-3 bg-white border-gray-200 border-2 rounded-full focus:ring-0 focus:border-primary transition-all font-body-md text-body-md placeholder:text-gray-400 shadow-sm" placeholder="Tìm kiếm khách hàng..." type="text">
</div>
</section>

<div class="bg-white rounded-2xl shadow-sm border border-gray-100 overflow-hidden flex flex-col">
<div class="overflow-x-auto">
<table class="w-full text-left border-collapse">
<thead class="bg-gray-50 border-b border-gray-100">
<tr>
<th class="px-6 py-4 font-label-md text-label-md text-gray-500 uppercase tracking-wider">Khách hàng</th>
<th class="px-6 py-4 font-label-md text-label-md text-gray-500 uppercase tracking-wider">Email</th>
<th class="px-6 py-4 font-label-md text-label-md text-gray-500 uppercase tracking-wider">Vai trò</th>
<th class="px-6 py-4 font-label-md text-label-md text-gray-500 uppercase tracking-wider">Ngày đăng ký</th>
<th class="px-6 py-4 font-label-md text-label-md text-gray-500 uppercase tracking-wider text-right">Thao tác</th>
</tr>
</thead>
<tbody class="divide-y divide-gray-50" id="users-table-body">
<tr><td colspan="5" class="px-6 py-10 text-center text-gray-400">Đang tải...</td></tr>
</tbody>
</table>
</div>
<div class="px-6 py-4 border-t border-gray-100 flex items-center justify-between" id="users-footer"></div>
</div>
</div>
</main>

<!-- Modal Chi tiết khách hàng -->
<div id="detail-modal" class="fixed inset-0 z-50 hidden flex items-center justify-center p-4">
    <div class="modal-backdrop absolute inset-0" onclick="closeDetailModal()"></div>
    <div class="relative bg-white rounded-2xl shadow-2xl w-full max-w-3xl max-h-[88vh] overflow-y-auto z-10">

        <!-- Header modal -->
        <div class="sticky top-0 bg-white px-8 py-6 border-b border-gray-100 flex items-center justify-between z-10">
            <h3 class="text-xl font-bold text-gray-900">Chi tiết khách hàng</h3>
            <button onclick="closeDetailModal()" class="text-gray-400 hover:text-gray-600 transition-colors">
                <span class="material-symbols-outlined">close</span>
            </button>
        </div>

        <div id="detail-content" class="p-8">
            <p class="text-center text-gray-400 py-10">Đang tải...</p>
        </div>
    </div>
</div>

<script src="/assets/js/app.js"></script>
<script src="/assets/js/admin.js"></script>
<script>
let allUsers = [];

function renderUsersTable(users) {
    const tbody = document.getElementById('users-table-body');

    if (users.length === 0) {
        tbody.innerHTML = '<tr><td colspan="5" class="px-6 py-10 text-center text-gray-400">Không có khách hàng nào.</td></tr>';
        return;
    }

    tbody.innerHTML = users.map(u => {
        const initial = (u.fullName || u.username || '?').charAt(0).toUpperCase();
        return `
        <tr class="hover:bg-slate-50/50 transition-colors group clickable-row" onclick="openDetailModal(${u.userId})">
            <td class="px-6 py-4">
                <div class="flex items-center gap-3">
                    <div class="w-10 h-10 rounded-full bg-blue-100 flex items-center justify-center text-blue-600 font-bold text-lg shadow-sm ring-2 ring-white">${initial}</div>
                    <div>
                        <p class="text-gray-900 font-label-md text-label-md font-bold group-hover:text-primary transition-colors">${u.fullName}</p>
                        <p class="text-gray-400 text-[12px]">ID: USER-${String(u.userId).padStart(4,'0')}</p>
                    </div>
                </div>
            </td>
            <td class="px-6 py-4 text-gray-500 font-body-sm text-body-sm">${u.email}</td>
            <td class="px-6 py-4">
                <span class="px-3 py-1 bg-gray-100 text-gray-600 rounded-full text-[12px] font-medium">Khách hàng</span>
            </td>
            <td class="px-6 py-4 text-gray-500 font-body-sm text-body-sm">${formatDateTime(u.createdAt)}</td>
            <td class="px-6 py-4 text-right">
                <button onclick="event.stopPropagation(); openDetailModal(${u.userId})" class="p-2 text-gray-400 hover:text-admin-blue transition-colors rounded-lg hover:bg-admin-blue/5">
                    <span class="material-symbols-outlined text-lg">visibility</span>
                </button>
            </td>
        </tr>`;
    }).join('');

    document.getElementById('users-footer').innerHTML = `
        <p class="text-gray-500 font-body-sm text-body-sm">Đang xem <span class="font-bold text-gray-900">${users.length}</span> khách hàng</p>
    `;
}

async function loadUsers() {
    const res = await apiRequest('/admin/users');
    if (!res.success) {
        showToast(res.message || 'Không thể tải danh sách khách hàng.', 'error');
        return;
    }
    allUsers = res.data;
    renderUsersTable(allUsers);
}

document.getElementById('search-input').addEventListener('input', (e) => {
    const term = e.target.value.toLowerCase();
    renderUsersTable(allUsers.filter(u =>
        u.fullName.toLowerCase().includes(term) ||
        u.email.toLowerCase().includes(term) ||
        u.username.toLowerCase().includes(term)
    ));
});

// ── Modal chi tiết khách hàng ──────────────────────────────
function orderStatusBadgeAdmin(status, cancelStatus) {
    if (cancelStatus === 'pending') {
        return `<span class="order-status-badge bg-orange-100 text-orange-700">Chờ duyệt huỷ</span>`;
    }
    const map = {
        Processing: ['Đang xử lý', 'bg-yellow-100 text-yellow-700'],
        Completed:  ['Hoàn thành',  'bg-green-100 text-green-700'],
        Cancelled:  ['Đã huỷ',      'bg-red-100 text-red-700'],
    };
    const [label, cls] = map[status] || [status, 'bg-gray-100 text-gray-700'];
    return `<span class="order-status-badge ${cls}">${label}</span>`;
}

function renderOrderHistoryItem(order) {
    const itemsPreview = order.items.slice(0, 2).map(i => i.name).join(', ');
    const moreCount = order.items.length > 2 ? ` +${order.items.length - 2} SP khác` : '';

    return `
    <div class="border border-gray-100 rounded-xl p-4 hover:border-gray-200 transition-colors">
        <div class="flex justify-between items-start gap-3 mb-2">
            <div>
                <p class="font-bold text-sm text-gray-900">#PAWS-${String(order.orderId).padStart(6,'0')}</p>
                <p class="text-xs text-gray-400 mt-0.5">${formatDateTime(order.orderDate)}</p>
            </div>
            ${orderStatusBadgeAdmin(order.status, order.cancelStatus)}
        </div>
        <p class="text-sm text-gray-600 mb-2">${itemsPreview}${moreCount}</p>
        ${order.cancelStatus === 'rejected' && order.cancelNote
            ? `<p class="text-xs text-red-500 italic mb-2">Đã từ chối huỷ - Ghi chú: ${order.cancelNote}</p>` : ''}
        <div class="flex justify-between items-center pt-2 border-t border-gray-50">
            <span class="text-xs text-gray-400">${order.shippingAddress}</span>
            <span class="font-bold text-primary">${formatCurrency(order.totalAmount)}</span>
        </div>
    </div>`;
}

async function openDetailModal(userId) {
    document.getElementById('detail-modal').classList.remove('hidden');
    document.body.style.overflow = 'hidden';
    document.getElementById('detail-content').innerHTML = '<p class="text-center text-gray-400 py-10">Đang tải...</p>';

    const res = await apiRequest(`/admin/users/${userId}`);

    if (!res.success) {
        document.getElementById('detail-content').innerHTML = `<p class="text-center text-red-500 py-10">${res.message}</p>`;
        return;
    }

    const { user, stats, orders } = res.data;
    const initial = (user.fullName || user.username || '?').charAt(0).toUpperCase();

    const ordersHtml = orders.length > 0
        ? orders.map(renderOrderHistoryItem).join('')
        : '<p class="text-center text-gray-400 py-6 text-sm">Khách hàng chưa có đơn hàng nào.</p>';

    document.getElementById('detail-content').innerHTML = `
        <!-- Thông tin cá nhân -->
        <div class="flex items-center gap-4 mb-6 pb-6 border-b border-gray-100">
            <div class="w-16 h-16 rounded-full bg-blue-100 flex items-center justify-center text-blue-600 font-bold text-2xl shadow-sm">${initial}</div>
            <div>
                <h4 class="text-lg font-bold text-gray-900">${user.fullName}</h4>
                <p class="text-sm text-gray-500">@${user.username} · ${user.email}</p>
                <p class="text-xs text-gray-400 mt-1">Tham gia ngày ${formatDateTime(user.createdAt)}</p>
            </div>
        </div>

        <!-- Thống kê tổng quan -->
        <div class="grid grid-cols-2 md:grid-cols-4 gap-3 mb-6">
            <div class="bg-blue-50 rounded-xl p-4 text-center">
                <p class="text-2xl font-bold text-blue-600">${stats.totalOrders}</p>
                <p class="text-xs text-gray-500 mt-1">Tổng đơn hàng</p>
            </div>
            <div class="bg-green-50 rounded-xl p-4 text-center">
                <p class="text-lg font-bold text-green-600">${formatCurrency(stats.totalSpent)}</p>
                <p class="text-xs text-gray-500 mt-1">Tổng chi tiêu</p>
            </div>
            <div class="bg-amber-50 rounded-xl p-4 text-center">
                <p class="text-2xl font-bold text-amber-600">${stats.processingOrders}</p>
                <p class="text-xs text-gray-500 mt-1">Đang xử lý</p>
            </div>
            <div class="bg-red-50 rounded-xl p-4 text-center">
                <p class="text-2xl font-bold text-red-600">${stats.cancelledOrders}</p>
                <p class="text-xs text-gray-500 mt-1">Đã huỷ</p>
            </div>
        </div>

        ${stats.currentCartItems > 0 ? `
        <div class="bg-purple-50 border border-purple-100 rounded-xl p-4 mb-6 flex items-center justify-between">
            <div class="flex items-center gap-2 text-purple-700">
                <span class="material-symbols-outlined text-[20px]">shopping_cart</span>
                <span class="text-sm font-medium">Giỏ hàng hiện tại: ${stats.currentCartItems} sản phẩm</span>
            </div>
            <span class="font-bold text-purple-700">${formatCurrency(stats.currentCartValue)}</span>
        </div>` : ''}

        <!-- Lịch sử đơn hàng -->
        <h5 class="font-bold text-gray-900 mb-3">Lịch sử mua hàng (${orders.length})</h5>
        <div class="space-y-3 max-h-96 overflow-y-auto pr-1">
            ${ordersHtml}
        </div>
    `;
}

function closeDetailModal() {
    document.getElementById('detail-modal').classList.add('hidden');
    document.body.style.overflow = '';
}

document.addEventListener('keydown', e => { if (e.key === 'Escape') closeDetailModal(); });

loadUsers();
</script>
</body>
</html>
