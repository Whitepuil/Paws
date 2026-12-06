<?php require_once __DIR__ . '/config/config.php'; ?>
<!DOCTYPE html>
<html lang="vi">
<head>
<meta charset="utf-8">
<meta content="width=device-width, initial-scale=1.0" name="viewport">
<title>Lịch sử đơn hàng | Paws &amp; Petals</title>
<?php include __DIR__ . '/includes/partials/favicon.php'; ?>
<script src="https://cdn.tailwindcss.com?plugins=forms,container-queries"></script>
<link href="https://fonts.googleapis.com/css2?family=Be+Vietnam+Pro:wght@400;500;600;700;800&display=swap" rel="stylesheet">
<link href="https://fonts.googleapis.com/css2?family=Material+Symbols+Outlined:wght,FILL@100..700,0..1&display=swap" rel="stylesheet">
<script id="tailwind-config">
tailwind.config = { darkMode:"class", theme:{ extend:{
    "colors":{
        "primary":"#904521","primary-container":"#af5d37","background":"#fff8f5","surface":"#fff8f5",
        "on-surface":"#1e1b18","on-surface-variant":"#54433c","surface-container":"#f5ece7",
        "surface-container-low":"#fbf2ed","outline-variant":"#dac1b8","error":"#ba1a1a","on-error":"#ffffff"
    }
}}}
</script>
<style>
    body { font-family:'Be Vietnam Pro',sans-serif; }
    .material-symbols-outlined { font-variation-settings:'FILL' 0,'wght' 400,'GRAD' 0,'opsz' 24; }
    /* Modal backdrop */
    .modal-backdrop { background: rgba(0,0,0,0.45); backdrop-filter: blur(2px); }
</style>
</head>
<body class="bg-[#f9fafb] text-on-surface min-h-screen flex flex-col">

<?php include __DIR__ . '/includes/partials/header.php'; ?>

<main class="flex-grow max-w-5xl mx-auto px-4 py-12 w-full">
<h1 class="text-3xl font-bold text-on-background mb-10">Lịch sử đơn hàng</h1>

<div id="orders-loading" class="text-center py-20 text-gray-400">Đang tải đơn hàng...</div>
<div id="orders-empty" class="hidden text-center py-20">
    <span class="material-symbols-outlined text-6xl text-gray-300">receipt_long</span>
    <p class="text-gray-500 mt-4 mb-6">Bạn chưa có đơn hàng nào.</p>
    <a href="/products.php" class="inline-block px-6 py-3 bg-primary text-white rounded-xl font-semibold hover:bg-primary-container transition-all">Mua sắm ngay</a>
</div>
<div id="orders-list" class="space-y-6"></div>
</main>

<!-- Modal gửi yêu cầu huỷ -->
<div id="cancel-modal" class="fixed inset-0 z-50 hidden flex items-center justify-center p-4">
    <div class="modal-backdrop absolute inset-0" onclick="closeCancelModal()"></div>
    <div class="relative bg-white rounded-2xl shadow-2xl w-full max-w-md p-8 z-10">
        <div class="flex items-center gap-3 mb-6">
            <div class="w-10 h-10 rounded-full bg-red-100 flex items-center justify-center">
                <span class="material-symbols-outlined text-red-600">cancel</span>
            </div>
            <h3 class="text-lg font-bold text-gray-900">Yêu cầu huỷ đơn hàng</h3>
        </div>
        <p class="text-sm text-gray-500 mb-2">Mã đơn hàng: <span id="modal-order-id" class="font-bold text-gray-800"></span></p>
        <p class="text-sm text-gray-500 mb-4">Vui lòng cho chúng tôi biết lý do bạn muốn huỷ đơn hàng này.</p>
        <textarea id="cancel-reason"
            class="w-full border border-gray-200 rounded-xl p-3 text-sm focus:outline-none focus:ring-2 focus:ring-red-400 resize-none"
            rows="4"
            placeholder="Nhập lý do huỷ đơn hàng... (tối đa 500 ký tự)"
            maxlength="500"></textarea>
        <p id="cancel-char-count" class="text-xs text-gray-400 text-right mt-1">0 / 500</p>
        <p id="cancel-error" class="text-red-600 text-sm mt-2 hidden"></p>
        <div class="flex gap-3 mt-6">
            <button onclick="closeCancelModal()" class="flex-1 py-3 border border-gray-200 rounded-xl text-sm font-semibold text-gray-600 hover:bg-gray-50 transition-all">Không, giữ đơn hàng</button>
            <button onclick="submitCancelRequest()" id="cancel-submit-btn"
                class="flex-1 py-3 bg-red-600 text-white rounded-xl text-sm font-semibold hover:bg-red-700 transition-all active:scale-95">
                Gửi yêu cầu huỷ
            </button>
        </div>
    </div>
</div>

<?php include __DIR__ . '/includes/partials/footer.php'; ?>

<script src="/assets/js/app.js"></script>
<script>
if (!Auth.isLoggedIn()) {
    window.location.href = '/auth.php';
}

let pendingCancelOrderId = null;

// ── Badge trạng thái đơn hàng ──────────────────────────────
function orderStatusBadge(status, cancelStatus) {
    if (cancelStatus === 'pending') {
        return `<span class="px-3 py-1 rounded-full text-xs font-bold bg-orange-100 text-orange-700">
                    <span class="material-symbols-outlined text-[12px] align-middle">hourglass_empty</span>
                    Chờ xét duyệt huỷ
                </span>`;
    }
    if (status === 'Cancelled') {
        return `<span class="px-3 py-1 rounded-full text-xs font-bold bg-red-100 text-red-700">Đã huỷ</span>`;
    }
    const map = {
        Processing: ['Đang xử lý', 'bg-yellow-100 text-yellow-700'],
        Completed:  ['Hoàn thành',  'bg-green-100 text-green-700'],
    };
    const [label, cls] = map[status] || [status, 'bg-gray-100 text-gray-700'];
    return `<span class="px-3 py-1 rounded-full text-xs font-bold ${cls}">${label}</span>`;
}

// ── Ghi chú huỷ đơn (hiển thị cho user) ───────────────────
function cancelNoteHtml(cancelStatus, cancelNote) {
    if (cancelStatus === 'pending') {
        return `<div class="mt-3 flex items-start gap-2 bg-orange-50 border border-orange-200 rounded-xl px-4 py-3 text-sm text-orange-700">
                    <span class="material-symbols-outlined text-[18px] mt-0.5">info</span>
                    <span>Yêu cầu huỷ đơn đang chờ Admin xem xét.</span>
                </div>`;
    }
    if (cancelStatus === 'rejected' && cancelNote) {
        return `<div class="mt-3 flex items-start gap-2 bg-red-50 border border-red-200 rounded-xl px-4 py-3 text-sm text-red-700">
                    <span class="material-symbols-outlined text-[18px] mt-0.5">do_not_disturb</span>
                    <div>
                        <p class="font-semibold mb-0.5">Yêu cầu huỷ bị từ chối</p>
                        <p class="text-red-600">Ghi chú từ Admin: <span class="italic">${cancelNote}</span></p>
                    </div>
                </div>`;
    }
    return '';
}

// ── Nút huỷ đơn ────────────────────────────────────────────
function cancelButtonHtml(order) {
    // Không cho huỷ nếu đã huỷ, đã hoàn thành, hoặc đang chờ duyệt huỷ
    if (order.status === 'Cancelled' || order.status === 'Completed') return '';
    if (order.cancelStatus === 'pending') return '';
    if (order.cancelStatus === 'approved') return '';

    return `<button onclick="openCancelModal(${order.orderId})"
                class="flex items-center gap-1 px-4 py-2 border border-red-300 text-red-600 rounded-xl text-sm font-semibold hover:bg-red-50 transition-all">
                <span class="material-symbols-outlined text-[16px]">cancel</span>
                Yêu cầu huỷ đơn
            </button>`;
}

// ── Render 1 đơn hàng ─────────────────────────────────────
function renderOrder(order) {
    const itemsHtml = order.items.map(item => `
        <div class="flex items-center gap-4 py-3 border-b border-gray-50 last:border-0">
            <img src="${item.imageUrl || 'https://placehold.co/60x60?text=No+Image'}"
                 class="w-12 h-12 rounded-lg object-cover bg-gray-50 flex-shrink-0" alt="${item.name}">
            <div class="flex-1 min-w-0">
                <p class="font-medium text-sm text-on-surface truncate">${item.name}</p>
                <p class="text-xs text-gray-400 mt-0.5">x${item.quantity} · ${formatCurrency(item.priceAtPurchase)}</p>
            </div>
            <p class="text-sm font-semibold text-gray-700 flex-shrink-0">${formatCurrency(item.priceAtPurchase * item.quantity)}</p>
        </div>
    `).join('');

    return `
    <div class="bg-white rounded-2xl shadow-sm border border-gray-100 overflow-hidden">
        <!-- Header đơn hàng -->
        <div class="flex flex-wrap justify-between items-center gap-3 px-6 py-4 bg-gray-50 border-b border-gray-100">
            <div class="flex items-center gap-4">
                <div>
                    <p class="font-bold text-gray-900">#PAWS-${String(order.orderId).padStart(6,'0')}</p>
                    <p class="text-xs text-gray-400 mt-0.5">${formatDateTime(order.orderDate)}</p>
                </div>
                ${orderStatusBadge(order.status, order.cancelStatus)}
            </div>
            <p class="font-bold text-primary text-lg">${formatCurrency(order.totalAmount)}</p>
        </div>

        <!-- Danh sách sản phẩm -->
        <div class="px-6 py-4">${itemsHtml}</div>

        <!-- Footer: địa chỉ + nút huỷ -->
        <div class="px-6 py-4 border-t border-gray-100 flex flex-col sm:flex-row sm:items-center justify-between gap-3">
            <div class="text-sm text-gray-500 flex items-start gap-1.5">
                <span class="material-symbols-outlined text-[16px] mt-0.5 flex-shrink-0">location_on</span>
                <span>${order.shippingAddress}</span>
            </div>
            ${cancelButtonHtml(order)}
        </div>

        <!-- Thông báo trạng thái huỷ -->
        ${cancelNoteHtml(order.cancelStatus, order.cancelNote)
            ? `<div class="px-6 pb-4">${cancelNoteHtml(order.cancelStatus, order.cancelNote)}</div>`
            : ''}
    </div>`;
}

// ── Tải danh sách đơn hàng ────────────────────────────────
async function loadOrders() {
    const res = await apiRequest('/orders');
    document.getElementById('orders-loading').classList.add('hidden');

    if (!res.success) {
        showToast(res.message || 'Không thể tải đơn hàng.', 'error');
        return;
    }

    if (res.data.length === 0) {
        document.getElementById('orders-empty').classList.remove('hidden');
        return;
    }

    document.getElementById('orders-list').innerHTML = res.data.map(renderOrder).join('');
}

// ── Modal huỷ đơn ─────────────────────────────────────────
function openCancelModal(orderId) {
    pendingCancelOrderId = orderId;
    document.getElementById('modal-order-id').textContent = '#PAWS-' + String(orderId).padStart(6, '0');
    document.getElementById('cancel-reason').value = '';
    document.getElementById('cancel-char-count').textContent = '0 / 500';
    document.getElementById('cancel-error').classList.add('hidden');
    document.getElementById('cancel-modal').classList.remove('hidden');
    document.body.style.overflow = 'hidden';
    setTimeout(() => document.getElementById('cancel-reason').focus(), 100);
}

function closeCancelModal() {
    pendingCancelOrderId = null;
    document.getElementById('cancel-modal').classList.add('hidden');
    document.body.style.overflow = '';
}

// Đếm ký tự textarea
document.getElementById('cancel-reason').addEventListener('input', function() {
    document.getElementById('cancel-char-count').textContent = `${this.value.length} / 500`;
});

async function submitCancelRequest() {
    const reason = document.getElementById('cancel-reason').value.trim();
    const errorEl = document.getElementById('cancel-error');
    errorEl.classList.add('hidden');

    if (!reason) {
        errorEl.textContent = 'Vui lòng nhập lý do huỷ đơn hàng.';
        errorEl.classList.remove('hidden');
        return;
    }

    const btn = document.getElementById('cancel-submit-btn');
    btn.disabled = true;
    btn.textContent = 'Đang gửi...';

    const res = await apiRequest(`/orders/${pendingCancelOrderId}/cancel-request`, {
        method: 'POST',
        body: JSON.stringify({ reason }),
    });

    btn.disabled = false;
    btn.textContent = 'Gửi yêu cầu huỷ';

    if (!res.success) {
        errorEl.textContent = res.message || 'Có lỗi xảy ra.';
        errorEl.classList.remove('hidden');
        return;
    }

    showToast(res.message || 'Đã gửi yêu cầu huỷ thành công!');
    closeCancelModal();
    loadOrders(); // Tải lại để cập nhật trạng thái
}

// Đóng modal khi bấm ESC
document.addEventListener('keydown', (e) => {
    if (e.key === 'Escape') closeCancelModal();
});

loadOrders();
</script>
</body>
</html>