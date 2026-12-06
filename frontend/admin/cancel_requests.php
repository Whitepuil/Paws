<!DOCTYPE html>
<html class="light" lang="vi">
<head>
<meta charset="utf-8">
<meta content="width=device-width, initial-scale=1.0" name="viewport">
<title>Yêu cầu huỷ đơn | Paws &amp; Petals Admin</title>
<?php include __DIR__ . '/../includes/partials/favicon.php'; ?>
<script src="https://cdn.tailwindcss.com?plugins=forms,container-queries"></script>
<link href="https://fonts.googleapis.com/css2?family=Be+Vietnam+Pro:wght@400;500;600;700;800&display=swap" rel="stylesheet">
<link href="https://fonts.googleapis.com/css2?family=Material+Symbols+Outlined:wght,FILL@100..700,0..1&display=swap" rel="stylesheet">
<script id="tailwind-config">
tailwind.config = { darkMode:"class", theme:{ extend:{
    "colors":{
        "primary":"#904521","background":"#fff8f5","surface":"#fff8f5",
        "on-surface":"#1e1b18","on-surface-variant":"#54433c","surface-container":"#f5ece7",
        "admin-blue":"#2563eb","admin-blue-dark":"#1d4ed8","error":"#ba1a1a"
    }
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

<?php $activeMenu = 'cancel'; include __DIR__ . '/partials/sidebar.php'; ?>

<main class="flex-1 flex flex-col min-w-0">
<!-- Top Bar -->
<header class="bg-white shadow-sm px-8 py-5 flex justify-between items-center sticky top-0 z-40">
    <h1 class="text-xl font-bold text-gray-900">Yêu cầu huỷ đơn hàng</h1>
    <div class="flex items-center gap-3">
        <p class="text-xs font-semibold text-gray-900">Xin chào, <span class="js-admin-username">Admin</span></p>
    </div>
</header>

<div class="p-8 max-w-7xl mx-auto w-full">

    <!-- Tabs lọc trạng thái -->
    <div class="flex gap-2 mb-6 flex-wrap">
        <button onclick="loadRequests('')"   id="tab-all"      class="tab-btn px-4 py-2 rounded-xl text-sm font-semibold border transition-all bg-admin-blue text-white border-admin-blue">Tất cả</button>
        <button onclick="loadRequests('pending')"   id="tab-pending"  class="tab-btn px-4 py-2 rounded-xl text-sm font-semibold border border-gray-200 text-gray-600 hover:bg-gray-50 transition-all">Chờ duyệt</button>
        <button onclick="loadRequests('approved')"  id="tab-approved" class="tab-btn px-4 py-2 rounded-xl text-sm font-semibold border border-gray-200 text-gray-600 hover:bg-gray-50 transition-all">Đã duyệt huỷ</button>
        <button onclick="loadRequests('rejected')"  id="tab-rejected" class="tab-btn px-4 py-2 rounded-xl text-sm font-semibold border border-gray-200 text-gray-600 hover:bg-gray-50 transition-all">Đã từ chối</button>
    </div>

    <!-- Bảng danh sách -->
    <div class="bg-white rounded-2xl shadow-sm border border-gray-100 overflow-hidden">
        <table class="w-full text-left">
            <thead>
                <tr class="bg-gray-50 border-b border-gray-100">
                    <th class="px-6 py-4 text-[11px] font-semibold text-gray-500 uppercase tracking-wider">Mã đơn hàng</th>
                    <th class="px-6 py-4 text-[11px] font-semibold text-gray-500 uppercase tracking-wider">Khách hàng</th>
                    <th class="px-6 py-4 text-[11px] font-semibold text-gray-500 uppercase tracking-wider">Lý do huỷ</th>
                    <th class="px-6 py-4 text-[11px] font-semibold text-gray-500 uppercase tracking-wider">Tổng tiền</th>
                    <th class="px-6 py-4 text-[11px] font-semibold text-gray-500 uppercase tracking-wider">Ngày yêu cầu</th>
                    <th class="px-6 py-4 text-[11px] font-semibold text-gray-500 uppercase tracking-wider">Trạng thái</th>
                    <th class="px-6 py-4 text-[11px] font-semibold text-gray-500 uppercase tracking-wider text-right">Thao tác</th>
                </tr>
            </thead>
            <tbody id="requests-tbody" class="divide-y divide-gray-50">
                <tr><td colspan="7" class="px-6 py-10 text-center text-gray-400">Đang tải...</td></tr>
            </tbody>
        </table>
    </div>
</div>
</main>

<!-- Modal duyệt/từ chối -->
<div id="review-modal" class="fixed inset-0 z-50 hidden flex items-center justify-center p-4">
    <div class="modal-backdrop absolute inset-0" onclick="closeReviewModal()"></div>
    <div class="relative bg-white rounded-2xl shadow-2xl w-full max-w-lg p-8 z-10">
        <h3 class="text-lg font-bold text-gray-900 mb-2" id="review-modal-title">Xem xét yêu cầu huỷ</h3>

        <!-- Thông tin yêu cầu -->
        <div class="bg-gray-50 rounded-xl p-4 mb-6 space-y-2 text-sm">
            <div class="flex justify-between"><span class="text-gray-500">Mã đơn hàng:</span><span class="font-bold" id="rv-order-id"></span></div>
            <div class="flex justify-between"><span class="text-gray-500">Khách hàng:</span><span class="font-semibold" id="rv-customer"></span></div>
            <div class="flex justify-between"><span class="text-gray-500">Email:</span><span id="rv-email"></span></div>
            <div class="flex justify-between"><span class="text-gray-500">Tổng tiền:</span><span class="font-bold text-primary" id="rv-amount"></span></div>
            <div class="pt-2 border-t border-gray-200">
                <p class="text-gray-500 mb-1">Lý do huỷ của khách:</p>
                <p class="text-gray-800 italic" id="rv-reason"></p>
            </div>
        </div>

        <!-- Ghi chú admin (bắt buộc khi từ chối) -->
        <div id="admin-note-wrap">
            <label class="block text-sm font-semibold text-gray-700 mb-2">
                Ghi chú gửi khách hàng
                <span id="note-required" class="text-red-500 text-xs font-normal ml-1">(bắt buộc khi từ chối)</span>
            </label>
            <textarea id="admin-note"
                class="w-full border border-gray-200 rounded-xl p-3 text-sm focus:outline-none focus:ring-2 focus:ring-admin-blue resize-none"
                rows="3"
                placeholder="Nhập ghi chú cho khách hàng..."></textarea>
        </div>

        <p id="review-error" class="text-red-600 text-sm mt-3 hidden"></p>

        <div class="flex gap-3 mt-6">
            <button onclick="closeReviewModal()" class="flex-1 py-3 border border-gray-200 rounded-xl text-sm font-semibold text-gray-600 hover:bg-gray-50">Đóng</button>
            <button onclick="submitReview('rejected')" id="btn-reject"
                class="flex-1 py-3 bg-red-600 text-white rounded-xl text-sm font-semibold hover:bg-red-700 transition-all active:scale-95">
                Từ chối huỷ
            </button>
            <button onclick="submitReview('approved')" id="btn-approve"
                class="flex-1 py-3 bg-green-600 text-white rounded-xl text-sm font-semibold hover:bg-green-700 transition-all active:scale-95">
                Duyệt huỷ đơn
            </button>
        </div>
    </div>
</div>

<script src="/assets/js/app.js"></script>
<script src="/assets/js/admin.js"></script>
<script>
let currentRequestId = null;
let currentTab = '';

function setActiveTab(status) {
    currentTab = status;
    const map = { '': 'all', 'pending': 'pending', 'approved': 'approved', 'rejected': 'rejected' };
    document.querySelectorAll('.tab-btn').forEach(btn => {
        btn.className = 'tab-btn px-4 py-2 rounded-xl text-sm font-semibold border border-gray-200 text-gray-600 hover:bg-gray-50 transition-all';
    });
    const active = document.getElementById(`tab-${map[status]}`);
    if (active) active.className = 'tab-btn px-4 py-2 rounded-xl text-sm font-semibold border transition-all bg-admin-blue text-white border-admin-blue';
}

function statusBadge(status) {
    const map = {
        pending:  ['Chờ duyệt',    'bg-orange-100 text-orange-700'],
        approved: ['Đã duyệt huỷ', 'bg-green-100 text-green-700'],
        rejected: ['Đã từ chối',   'bg-red-100 text-red-700'],
    };
    const [label, cls] = map[status] || [status, 'bg-gray-100 text-gray-700'];
    return `<span class="px-2.5 py-1 rounded-full text-xs font-bold ${cls}">${label}</span>`;
}

async function loadRequests(status) {
    setActiveTab(status);
    const tbody = document.getElementById('requests-tbody');
    tbody.innerHTML = '<tr><td colspan="7" class="px-6 py-10 text-center text-gray-400">Đang tải...</td></tr>';

    const query = status ? `?status=${status}` : '';
    const res = await apiRequest(`/admin/cancel-requests${query}`);

    if (!res.success) {
        tbody.innerHTML = `<tr><td colspan="7" class="px-6 py-10 text-center text-red-400">${res.message}</td></tr>`;
        return;
    }

    if (res.data.length === 0) {
        tbody.innerHTML = '<tr><td colspan="7" class="px-6 py-10 text-center text-gray-400">Không có yêu cầu huỷ nào.</td></tr>';
        return;
    }

    tbody.innerHTML = res.data.map(r => `
        <tr class="hover:bg-gray-50/50 transition-colors">
            <td class="px-6 py-4">
                <p class="font-bold text-gray-900">#PAWS-${String(r.orderId).padStart(6,'0')}</p>
                <p class="text-xs text-gray-400">Request #${r.requestId}</p>
            </td>
            <td class="px-6 py-4">
                <p class="font-semibold text-sm text-gray-900">${r.userName}</p>
                <p class="text-xs text-gray-400">${r.userEmail}</p>
            </td>
            <td class="px-6 py-4 max-w-xs">
                <p class="text-sm text-gray-700 truncate" title="${r.reason}">${r.reason}</p>
                ${r.adminNote ? `<p class="text-xs text-gray-400 mt-1 truncate italic">Ghi chú Admin: ${r.adminNote}</p>` : ''}
            </td>
            <td class="px-6 py-4 font-semibold text-sm text-gray-900">${formatCurrency(r.totalAmount)}</td>
            <td class="px-6 py-4 text-sm text-gray-500">${formatDateTime(r.requestedAt)}</td>
            <td class="px-6 py-4">${statusBadge(r.status)}</td>
            <td class="px-6 py-4 text-right">
                ${r.status === 'pending'
                    ? `<button onclick='openReviewModal(${JSON.stringify(r)})'
                            class="px-4 py-2 bg-admin-blue text-white rounded-xl text-xs font-semibold hover:bg-admin-blue-dark transition-all">
                            Xem xét
                        </button>`
                    : `<span class="text-xs text-gray-400">Đã xử lý</span>`
                }
            </td>
        </tr>
    `).join('');
}

// ── Modal duyệt/từ chối ────────────────────────────────────
function openReviewModal(request) {
    currentRequestId = request.requestId;
    document.getElementById('rv-order-id').textContent  = '#PAWS-' + String(request.orderId).padStart(6,'0');
    document.getElementById('rv-customer').textContent  = request.userName;
    document.getElementById('rv-email').textContent     = request.userEmail;
    document.getElementById('rv-amount').textContent    = formatCurrency(request.totalAmount);
    document.getElementById('rv-reason').textContent    = request.reason;
    document.getElementById('admin-note').value         = '';
    document.getElementById('review-error').classList.add('hidden');
    document.getElementById('review-modal').classList.remove('hidden');
    document.body.style.overflow = 'hidden';
}

function closeReviewModal() {
    currentRequestId = null;
    document.getElementById('review-modal').classList.add('hidden');
    document.body.style.overflow = '';
}

async function submitReview(action) {
    const adminNote = document.getElementById('admin-note').value.trim();
    const errorEl   = document.getElementById('review-error');
    errorEl.classList.add('hidden');

    if (action === 'rejected' && !adminNote) {
        errorEl.textContent = 'Vui lòng nhập ghi chú lý do từ chối để gửi cho khách hàng.';
        errorEl.classList.remove('hidden');
        document.getElementById('admin-note').focus();
        return;
    }

    const btnId = action === 'approved' ? 'btn-approve' : 'btn-reject';
    const btn   = document.getElementById(btnId);
    btn.disabled = true;
    btn.textContent = 'Đang xử lý...';

    const res = await apiRequest(`/admin/cancel-requests/${currentRequestId}/review`, {
        method: 'POST',
        body: JSON.stringify({ action, adminNote }),
    });

    btn.disabled = false;
    btn.textContent = action === 'approved' ? 'Duyệt huỷ đơn' : 'Từ chối huỷ';

    if (!res.success) {
        errorEl.textContent = res.message || 'Có lỗi xảy ra.';
        errorEl.classList.remove('hidden');
        return;
    }

    showToast(res.message, 'success');
    closeReviewModal();
    loadRequests(currentTab);
}

document.addEventListener('keydown', e => { if (e.key === 'Escape') closeReviewModal(); });

// Tải danh sách "Chờ duyệt" mặc định khi vào trang
loadRequests('pending');
</script>
</body>
</html>