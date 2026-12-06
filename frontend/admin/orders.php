<!DOCTYPE html>
<html class="light" lang="vi">
<head>
<meta charset="utf-8">
<meta content="width=device-width, initial-scale=1.0" name="viewport">
<title>Quản lý Đơn hàng | Paws &amp; Petals Admin</title>
<?php include __DIR__ . '/../includes/partials/favicon.php'; ?>
<script src="https://cdn.tailwindcss.com?plugins=forms,container-queries"></script>
<link href="https://fonts.googleapis.com/css2?family=Be+Vietnam+Pro:wght@400;500;600;700;800&display=swap" rel="stylesheet">
<link href="https://fonts.googleapis.com/css2?family=Material+Symbols+Outlined:wght,FILL@100..700,0..1&display=swap" rel="stylesheet">
<script id="tailwind-config">
tailwind.config = { darkMode:"class", theme:{ extend:{
    "colors":{
        "primary":"#904521","primary-container":"#af5d37","background":"#fff8f5","surface":"#fff8f5",
        "on-surface":"#1e1b18","on-surface-variant":"#54433c","surface-container":"#f5ece7",
        "outline-variant":"#dac1b8","error":"#ba1a1a","admin-blue":"#2563eb","admin-blue-dark":"#1d4ed8"
    },
    "borderRadius":{"DEFAULT":"0.25rem","lg":"0.5rem","xl":"0.75rem","2xl":"1rem","full":"9999px"}
}}}
</script>
<style>
    body { font-family:'Be Vietnam Pro',sans-serif; background:#f9fafb; }
    .material-symbols-outlined { font-variation-settings:'FILL' 0,'wght' 400,'GRAD' 0,'opsz' 24; }
    .nav-item-active { background-color:#2563eb; color:white; border-radius:0.75rem; }
    .modal-backdrop { background:rgba(0,0,0,0.45); backdrop-filter:blur(2px); }
</style>
</head>
<body class="flex min-h-screen text-on-surface">

<?php $activeMenu = 'orders'; include __DIR__ . '/partials/sidebar.php'; ?>

<main class="flex-1 flex flex-col min-w-0">
<!-- Top Bar -->
<header class="bg-white shadow-sm px-8 py-5 flex justify-between items-center sticky top-0 z-40">
    <h1 class="text-xl font-bold text-gray-900">Quản lý Đơn hàng</h1>
    <div class="flex items-center gap-3">
        <p class="text-xs font-semibold text-gray-900">Xin chào, <span class="js-admin-username">Admin</span></p>
    </div>
</header>

<div class="p-8 max-w-7xl mx-auto w-full">

    <!-- Thống kê nhanh -->
    <div class="grid grid-cols-2 md:grid-cols-4 gap-4 mb-6" id="stats-row">
        <div onclick="filterByStatus('')" class="stat-card bg-white rounded-2xl p-5 border border-gray-100 shadow-sm cursor-pointer hover:border-admin-blue transition-all">
            <p class="text-2xl font-bold text-gray-900" id="stat-all">—</p>
            <p class="text-sm text-gray-500 mt-1">Tất cả</p>
        </div>
        <div onclick="filterByStatus('Processing')" class="stat-card bg-white rounded-2xl p-5 border border-gray-100 shadow-sm cursor-pointer hover:border-yellow-400 transition-all">
            <p class="text-2xl font-bold text-yellow-600" id="stat-processing">—</p>
            <p class="text-sm text-gray-500 mt-1">Đang xử lý</p>
        </div>
        <div onclick="filterByStatus('Completed')" class="stat-card bg-white rounded-2xl p-5 border border-gray-100 shadow-sm cursor-pointer hover:border-green-400 transition-all">
            <p class="text-2xl font-bold text-green-600" id="stat-completed">—</p>
            <p class="text-sm text-gray-500 mt-1">Hoàn thành</p>
        </div>
        <div onclick="filterByStatus('Cancelled')" class="stat-card bg-white rounded-2xl p-5 border border-gray-100 shadow-sm cursor-pointer hover:border-red-400 transition-all">
            <p class="text-2xl font-bold text-red-600" id="stat-cancelled">—</p>
            <p class="text-sm text-gray-500 mt-1">Đã huỷ</p>
        </div>
    </div>

    <!-- Thanh công cụ -->
    <div class="flex flex-wrap gap-3 mb-6 items-center justify-between">
        <!-- Tabs lọc -->
        <div class="flex gap-2 flex-wrap">
            <button onclick="filterByStatus('')"          id="tab-all"        class="tab-btn active-tab px-4 py-2 rounded-xl text-sm font-semibold border transition-all">Tất cả</button>
            <button onclick="filterByStatus('Processing')" id="tab-processing" class="tab-btn px-4 py-2 rounded-xl text-sm font-semibold border border-gray-200 text-gray-600 hover:bg-gray-50 transition-all">Đang xử lý</button>
            <button onclick="filterByStatus('Completed')"  id="tab-completed"  class="tab-btn px-4 py-2 rounded-xl text-sm font-semibold border border-gray-200 text-gray-600 hover:bg-gray-50 transition-all">Hoàn thành</button>
            <button onclick="filterByStatus('Cancelled')"  id="tab-cancelled"  class="tab-btn px-4 py-2 rounded-xl text-sm font-semibold border border-gray-200 text-gray-600 hover:bg-gray-50 transition-all">Đã huỷ</button>
        </div>
        <!-- Tìm kiếm -->
        <div class="relative">
            <span class="material-symbols-outlined absolute left-3 top-1/2 -translate-y-1/2 text-gray-400 text-lg">search</span>
            <input id="search-input" type="text" placeholder="Tìm theo tên, SĐT, mã đơn..."
                class="pl-10 pr-4 py-2 bg-white border border-gray-200 rounded-xl text-sm focus:ring-2 focus:ring-admin-blue focus:border-transparent outline-none w-72">
        </div>
    </div>

    <!-- Bảng đơn hàng -->
    <div class="bg-white rounded-2xl shadow-sm border border-gray-100 overflow-hidden">
        <table class="w-full text-left">
            <thead>
                <tr class="bg-gray-50 border-b border-gray-100">
                    <th class="px-6 py-4 text-[11px] font-semibold text-gray-500 uppercase tracking-wider">Mã đơn</th>
                    <th class="px-6 py-4 text-[11px] font-semibold text-gray-500 uppercase tracking-wider">Khách hàng</th>
                    <th class="px-6 py-4 text-[11px] font-semibold text-gray-500 uppercase tracking-wider">Ngày đặt</th>
                    <th class="px-6 py-4 text-[11px] font-semibold text-gray-500 uppercase tracking-wider">Sản phẩm</th>
                    <th class="px-6 py-4 text-[11px] font-semibold text-gray-500 uppercase tracking-wider">Tổng tiền</th>
                    <th class="px-6 py-4 text-[11px] font-semibold text-gray-500 uppercase tracking-wider">Trạng thái</th>
                    <th class="px-6 py-4 text-[11px] font-semibold text-gray-500 uppercase tracking-wider text-right">Thao tác</th>
                </tr>
            </thead>
            <tbody id="orders-tbody" class="divide-y divide-gray-50">
                <tr><td colspan="7" class="px-6 py-10 text-center text-gray-400">Đang tải...</td></tr>
            </tbody>
        </table>
        <div id="table-footer" class="px-6 py-4 bg-gray-50 border-t border-gray-100 text-sm text-gray-500"></div>
    </div>
</div>
</main>

<!-- Modal chi tiết + duyệt đơn hàng -->
<div id="order-modal" class="fixed inset-0 z-50 hidden flex items-center justify-center p-4">
    <div class="modal-backdrop absolute inset-0" onclick="closeOrderModal()"></div>
    <div class="relative bg-white rounded-2xl shadow-2xl w-full max-w-2xl max-h-[88vh] overflow-y-auto z-10">

        <div class="sticky top-0 bg-white px-8 py-5 border-b border-gray-100 flex items-center justify-between z-10">
            <h3 class="text-lg font-bold text-gray-900" id="modal-title">Chi tiết đơn hàng</h3>
            <button onclick="closeOrderModal()" class="text-gray-400 hover:text-gray-600">
                <span class="material-symbols-outlined">close</span>
            </button>
        </div>

        <div id="modal-content" class="p-8">
            <p class="text-center text-gray-400 py-10">Đang tải...</p>
        </div>
    </div>
</div>

<script src="/assets/js/app.js"></script>
<script src="/assets/js/admin.js?v=20261203"></script>
<script>
let allOrders = [];
let currentStatus = '';
let searchTerm = '';

// ── Badge trạng thái ────────────────────────────────────────
function statusBadge(status, cancelStatus) {
    if (cancelStatus === 'pending') {
        return `<span class="px-2.5 py-1 rounded-full text-xs font-bold bg-orange-100 text-orange-700">Chờ duyệt huỷ</span>`;
    }
    const map = {
        Processing: ['Đang xử lý', 'bg-yellow-100 text-yellow-700'],
        Completed:  ['Hoàn thành',  'bg-green-100 text-green-700'],
        Cancelled:  ['Đã huỷ',      'bg-red-100 text-red-700'],
    };
    const [label, cls] = map[status] || [status, 'bg-gray-100 text-gray-700'];
    return `<span class="px-2.5 py-1 rounded-full text-xs font-bold ${cls}">${label}</span>`;
}

// ── Render bảng ────────────────────────────────────────────
function renderTable(orders) {
    const tbody = document.getElementById('orders-tbody');
    const footer = document.getElementById('table-footer');

    if (orders.length === 0) {
        tbody.innerHTML = '<tr><td colspan="7" class="px-6 py-10 text-center text-gray-400">Không có đơn hàng nào.</td></tr>';
        footer.textContent = '';
        return;
    }

    tbody.innerHTML = orders.map(o => `
        <tr class="hover:bg-gray-50/50 transition-colors cursor-pointer" onclick="openOrderModal(${o.orderId})">
            <td class="px-6 py-4">
                <p class="font-bold text-gray-900 text-sm">#PAWS-${String(o.orderId).padStart(6,'0')}</p>
                <p class="text-xs text-gray-400 mt-0.5">ID: ${o.orderId}</p>
            </td>
            <td class="px-6 py-4">
                <p class="font-semibold text-sm text-gray-900">${o.fullName}</p>
                <p class="text-xs text-gray-400">${o.customerPhone}</p>
            </td>
            <td class="px-6 py-4 text-sm text-gray-600">${formatDateTime(o.orderDate)}</td>
            <td class="px-6 py-4 text-sm text-gray-600">${o.totalQty} sản phẩm (${o.itemCount} loại)</td>
            <td class="px-6 py-4 font-bold text-sm text-gray-900">${formatCurrency(o.totalAmount)}</td>
            <td class="px-6 py-4">${statusBadge(o.status, o.cancelStatus)}</td>
            <td class="px-6 py-4 text-right" onclick="event.stopPropagation()">
                ${o.status === 'Processing' ? `
                <div class="flex gap-2 justify-end">
                    <button onclick="updateStatus(${o.orderId}, 'Completed')"
                        class="px-3 py-1.5 bg-green-600 text-white rounded-lg text-xs font-semibold hover:bg-green-700 transition-all active:scale-95">
                        <span class="material-symbols-outlined text-[14px] align-middle">check_circle</span> Duyệt
                    </button>
                    <button onclick="updateStatus(${o.orderId}, 'Cancelled')"
                        class="px-3 py-1.5 bg-red-600 text-white rounded-lg text-xs font-semibold hover:bg-red-700 transition-all active:scale-95">
                        <span class="material-symbols-outlined text-[14px] align-middle">cancel</span> Huỷ
                    </button>
                </div>` : `<span class="text-xs text-gray-400">Đã xử lý</span>`}
            </td>
        </tr>
    `).join('');

    footer.textContent = `Hiển thị ${orders.length} đơn hàng`;
}

// ── Cập nhật thống kê ──────────────────────────────────────
function updateStats(orders) {
    document.getElementById('stat-all').textContent        = orders.length;
    document.getElementById('stat-processing').textContent = orders.filter(o => o.status === 'Processing').length;
    document.getElementById('stat-completed').textContent  = orders.filter(o => o.status === 'Completed').length;
    document.getElementById('stat-cancelled').textContent  = orders.filter(o => o.status === 'Cancelled').length;
}

// ── Lọc + tìm kiếm ─────────────────────────────────────────
function applyFilter() {
    let filtered = allOrders;

    if (currentStatus !== '') {
        filtered = filtered.filter(o => o.status === currentStatus);
    }

    if (searchTerm !== '') {
        const t = searchTerm.toLowerCase();
        filtered = filtered.filter(o =>
            o.fullName.toLowerCase().includes(t) ||
            o.email.toLowerCase().includes(t) ||
            o.customerPhone.includes(t) ||
            String(o.orderId).includes(t)
        );
    }

    renderTable(filtered);
}

function filterByStatus(status) {
    currentStatus = status;

    // Cập nhật tab active
    document.querySelectorAll('.tab-btn').forEach(btn => {
        btn.className = 'tab-btn px-4 py-2 rounded-xl text-sm font-semibold border border-gray-200 text-gray-600 hover:bg-gray-50 transition-all';
    });
    const tabMap = { '': 'tab-all', 'Processing': 'tab-processing', 'Completed': 'tab-completed', 'Cancelled': 'tab-cancelled' };
    const activeBtn = document.getElementById(tabMap[status]);
    if (activeBtn) activeBtn.className = 'tab-btn active-tab px-4 py-2 rounded-xl text-sm font-semibold border transition-all bg-admin-blue text-white border-admin-blue';

    applyFilter();
}

document.getElementById('search-input').addEventListener('input', e => {
    searchTerm = e.target.value.trim();
    applyFilter();
});

// ── Tải danh sách đơn hàng ─────────────────────────────────
async function loadOrders() {
    const res = await apiRequest('/admin/orders');
    if (!res.success) {
        showToast(res.message || 'Không thể tải đơn hàng.', 'error');
        return;
    }
    allOrders = res.data;
    updateStats(allOrders);
    applyFilter();
}

// ── Cập nhật trạng thái đơn hàng ──────────────────────────
async function updateStatus(orderId, newStatus) {
    const code = `#PAWS-${String(orderId).padStart(6,'0')}`;
    const isCancel = newStatus === 'Cancelled';
    const ok = await showAdminConfirm({
        title: isCancel ? `Huỷ đơn hàng ${code}` : `Duyệt đơn hàng ${code}`,
        message: isCancel
            ? `Bạn có chắc muốn huỷ đơn hàng <strong>${code}</strong>? Số lượng tồn kho của các sản phẩm sẽ được hoàn lại.`
            : `Xác nhận chuyển đơn hàng <strong>${code}</strong> sang trạng thái <strong>Hoàn thành</strong>?`,
        confirmText: isCancel ? 'Xác nhận huỷ' : 'Duyệt hoàn thành',
        cancelText: 'Đóng',
        variant: isCancel ? 'danger' : 'primary',
    });

    if (!ok) return;

    const res = await apiRequest(`/admin/orders/${orderId}/status`, {
        method: 'POST',
        body: JSON.stringify({ status: newStatus }),
    });

    if (!res.success) {
        showToast(res.message || 'Cập nhật thất bại.', 'error');
        return;
    }

    showToast(res.message, 'success');
    closeOrderModal();
    loadOrders(); // Reload lại danh sách
}

// ── Modal chi tiết đơn hàng ────────────────────────────────
async function openOrderModal(orderId) {
    document.getElementById('order-modal').classList.remove('hidden');
    document.body.style.overflow = 'hidden';
    document.getElementById('modal-title').textContent = `Chi tiết đơn hàng #PAWS-${String(orderId).padStart(6,'0')}`;
    document.getElementById('modal-content').innerHTML = '<p class="text-center text-gray-400 py-10">Đang tải...</p>';

    // Tìm order trong allOrders
    const order = allOrders.find(o => o.orderId === orderId);
    if (!order) return;

    // Lấy chi tiết sản phẩm trong đơn
    const res = await apiRequest(`/orders/${orderId}`);

    let itemsHtml = '<p class="text-gray-400 text-sm">Không thể tải sản phẩm.</p>';
    if (res.success && res.data.items) {
        itemsHtml = res.data.items.map(item => `
            <div class="flex items-center gap-4 py-3 border-b border-gray-50 last:border-0">
                <img src="${item.imageUrl || 'https://placehold.co/60x60?text=No+Image'}"
                     class="w-12 h-12 rounded-lg object-cover bg-gray-50 flex-shrink-0" alt="${item.name}">
                <div class="flex-1 min-w-0">
                    <p class="font-medium text-sm text-gray-900 truncate">${item.name}</p>
                    <p class="text-xs text-gray-400 mt-0.5">x${item.quantity} · ${formatCurrency(item.priceAtPurchase)}</p>
                </div>
                <p class="font-bold text-sm text-gray-900 flex-shrink-0">${formatCurrency(item.priceAtPurchase * item.quantity)}</p>
            </div>
        `).join('');
    }

    const actionBtns = order.status === 'Processing' ? `
        <div class="flex gap-3 mt-6">
            <button onclick="updateStatus(${orderId}, 'Cancelled')"
                class="flex-1 py-3 bg-red-600 text-white rounded-xl text-sm font-bold hover:bg-red-700 transition-all active:scale-95 flex items-center justify-center gap-2">
                <span class="material-symbols-outlined text-[18px]">cancel</span> Huỷ đơn hàng
            </button>
            <button onclick="updateStatus(${orderId}, 'Completed')"
                class="flex-1 py-3 bg-green-600 text-white rounded-xl text-sm font-bold hover:bg-green-700 transition-all active:scale-95 flex items-center justify-center gap-2">
                <span class="material-symbols-outlined text-[18px]">check_circle</span> Duyệt hoàn thành
            </button>
        </div>` : '';

    document.getElementById('modal-content').innerHTML = `
        <!-- Thông tin khách hàng -->
        <div class="bg-gray-50 rounded-xl p-4 mb-6 grid grid-cols-2 gap-3 text-sm">
            <div>
                <p class="text-gray-400 text-xs mb-1">Khách hàng</p>
                <p class="font-semibold text-gray-900">${order.fullName}</p>
                <p class="text-gray-500">${order.email}</p>
            </div>
            <div>
                <p class="text-gray-400 text-xs mb-1">Liên hệ</p>
                <p class="font-semibold text-gray-900">${order.customerPhone}</p>
            </div>
            <div class="col-span-2">
                <p class="text-gray-400 text-xs mb-1">Địa chỉ giao hàng</p>
                <p class="font-semibold text-gray-900">${order.shippingAddress}</p>
            </div>
            <div>
                <p class="text-gray-400 text-xs mb-1">Ngày đặt hàng</p>
                <p class="font-semibold text-gray-900">${formatDateTime(order.orderDate)}</p>
            </div>
            <div>
                <p class="text-gray-400 text-xs mb-1">Trạng thái</p>
                ${statusBadge(order.status, order.cancelStatus)}
            </div>
        </div>

        <!-- Danh sách sản phẩm -->
        <h4 class="font-bold text-gray-900 mb-3">Sản phẩm trong đơn</h4>
        <div class="mb-6">${itemsHtml}</div>

        <!-- Tổng tiền -->
        <div class="flex justify-between items-center py-4 px-4 bg-primary/5 rounded-xl">
            <span class="font-bold text-gray-900">Tổng thanh toán</span>
            <span class="font-bold text-xl text-primary">${formatCurrency(order.totalAmount)}</span>
        </div>

        ${actionBtns}
    `;
}

function closeOrderModal() {
    document.getElementById('order-modal').classList.add('hidden');
    document.body.style.overflow = '';
}

document.addEventListener('keydown', e => { if (e.key === 'Escape') closeOrderModal(); });

// Khởi chạy
filterByStatus('Processing'); // Mặc định hiện tab "Đang xử lý"
loadOrders();
</script>
</body>
</html>
