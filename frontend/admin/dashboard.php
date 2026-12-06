<?php
require_once __DIR__ . '/../config/config.php';

$db = getDbConnection();

// Thống kê thực từ DB
$totalRevenue    = $db->query("SELECT COALESCE(SUM(totalAmount),0) as v FROM `Order` WHERE status != 'Cancelled'")->fetch()['v'];
$totalCustomers  = $db->query("SELECT COUNT(*) as v FROM User WHERE role = 'user'")->fetch()['v'];
$totalOrders     = $db->query("SELECT COUNT(*) as v FROM `Order`")->fetch()['v'];
$processingOrders= $db->query("SELECT COUNT(*) as v FROM `Order` WHERE status = 'Processing'")->fetch()['v'];
$completedOrders = $db->query("SELECT COUNT(*) as v FROM `Order` WHERE status = 'Completed'")->fetch()['v'];
$cancelledOrders = $db->query("SELECT COUNT(*) as v FROM `Order` WHERE status = 'Cancelled'")->fetch()['v'];
$lowStockCount   = $db->query("SELECT COUNT(*) as v FROM Product WHERE stockQuantity <= 5")->fetch()['v'];

$recentOrders = $db->query(
    "SELECT o.orderId, o.totalAmount, o.status, o.orderDate, u.fullName
     FROM `Order` o JOIN User u ON o.userId = u.userId
     ORDER BY o.orderDate DESC LIMIT 5"
)->fetchAll();

function statusBadgeHtml($status) {
    $map = [
        'Processing' => ['Đang xử lý', 'bg-yellow-100 text-yellow-700'],
        'Completed'  => ['Hoàn thành',  'bg-green-100 text-green-700'],
        'Cancelled'  => ['Đã hủy',      'bg-red-100 text-red-700'],
    ];
    [$label, $cls] = $map[$status] ?? [$status, 'bg-gray-100 text-gray-700'];
    return "<span class=\"px-3 py-1 rounded-full text-xs font-bold $cls\">$label</span>";
}
?>
<!DOCTYPE html>
<html class="light" lang="vi">
<head>
<meta charset="utf-8">
<meta content="width=device-width, initial-scale=1.0" name="viewport">
<title>Tổng quan | Paws &amp; Petals Admin</title>
<?php include __DIR__ . '/../includes/partials/favicon.php'; ?>
<script src="https://cdn.tailwindcss.com?plugins=forms,container-queries"></script>
<link href="https://fonts.googleapis.com/css2?family=Be+Vietnam+Pro:wght@400;500;600;700;800&display=swap" rel="stylesheet">
<link href="https://fonts.googleapis.com/css2?family=Material+Symbols+Outlined:wght,FILL@100..700,0..1&display=swap" rel="stylesheet">
<script id="tailwind-config">
tailwind.config = { darkMode:"class", theme:{ extend:{
    "colors":{
        "primary":"#904521","primary-container":"#af5d37","background":"#fff8f5","surface":"#fff8f5",
        "on-surface":"#1e1b18","surface-container":"#f5ece7","outline-variant":"#dac1b8",
        "admin-blue":"#2563eb","admin-blue-dark":"#1d4ed8"
    },
    "borderRadius":{"DEFAULT":"0.25rem","lg":"0.5rem","xl":"0.75rem","2xl":"1rem","full":"9999px"},
    "spacing":{"margin-desktop":"40px","gutter":"24px","container-max":"1280px"}
}}}
</script>
<style>
    body { font-family:'Be Vietnam Pro',sans-serif; background-color:#f9fafb; }
    .material-symbols-outlined { font-variation-settings:'FILL' 0,'wght' 400,'GRAD' 0,'opsz' 24; vertical-align:middle; }
    .admin-card { background:#fff; border:1px solid rgba(229,231,235,0.5); box-shadow:0 4px 6px -1px rgba(0,0,0,0.05); }
    .clickable-card { cursor:pointer; transition:all 0.2s; }
    .clickable-card:hover { transform:translateY(-2px); box-shadow:0 8px 20px -4px rgba(0,0,0,0.1); }
    .modal-backdrop { background:rgba(0,0,0,0.45); backdrop-filter:blur(2px); }
    .status-dot { width:8px; height:8px; border-radius:50%; display:inline-block; margin-right:6px; }
</style>
</head>
<body class="flex min-h-screen text-on-surface">

<?php $activeMenu = 'dashboard'; include __DIR__ . '/partials/sidebar.php'; ?>

<main class="flex-1 flex flex-col min-w-0">
<!-- Header -->
<header class="bg-white shadow-sm px-10 py-6 flex justify-between items-center sticky top-0 z-40">
    <h1 class="text-xl font-bold text-gray-900">Tổng quan hệ thống</h1>
    <div class="flex items-center gap-4">
        <span class="text-sm text-gray-400"><?= date('d/m/Y H:i') ?></span>
        <div class="h-6 w-px bg-gray-200"></div>
        <p class="text-sm font-semibold text-gray-700">Xin chào, <span class="js-admin-username text-admin-blue">Admin</span></p>
    </div>
</header>

<div class="p-10 space-y-10 max-w-7xl mx-auto w-full">

    <!-- Stat Cards -->
    <section class="grid grid-cols-1 gap-6 md:grid-cols-2 lg:grid-cols-4">

        <!-- Revenue -->
        <div class="admin-card rounded-2xl p-6 flex flex-col">
            <div class="w-12 h-12 rounded-xl bg-green-50 flex items-center justify-center mb-4">
                <span class="material-symbols-outlined text-green-600 text-2xl">payments</span>
            </div>
            <p class="text-gray-500 text-sm font-medium">Total Revenue</p>
            <h3 class="text-2xl font-bold text-gray-900 mt-1"><?= number_format($totalRevenue, 0, ',', '.') ?>đ</h3>
            <p class="text-xs text-gray-400 mt-2">Từ đơn không bị huỷ</p>
        </div>

        <!-- Customers -->
        <div class="admin-card rounded-2xl p-6 flex flex-col">
            <div class="w-12 h-12 rounded-xl bg-purple-50 flex items-center justify-center mb-4">
                <span class="material-symbols-outlined text-purple-600 text-2xl">group</span>
            </div>
            <p class="text-gray-500 text-sm font-medium">Total Customers</p>
            <h3 class="text-2xl font-bold text-gray-900 mt-1"><?= number_format($totalCustomers) ?></h3>
            <p class="text-xs text-gray-400 mt-2">Tài khoản đã đăng ký</p>
        </div>

        <!-- Total Orders - CLICKABLE -->
        <div class="admin-card clickable-card rounded-2xl p-6 flex flex-col border-2 border-transparent hover:border-admin-blue"
             onclick="openOrdersModal('')"
             title="Click để xem tất cả đơn hàng">
            <div class="w-12 h-12 rounded-xl bg-blue-50 flex items-center justify-center mb-4">
                <span class="material-symbols-outlined text-admin-blue text-2xl">shopping_bag</span>
            </div>
            <p class="text-gray-500 text-sm font-medium flex items-center gap-2">
                Total Orders
                <span class="material-symbols-outlined text-admin-blue text-[16px]">open_in_new</span>
            </p>
            <h3 class="text-2xl font-bold text-gray-900 mt-1"><?= number_format($totalOrders) ?></h3>
            <!-- Mini breakdown -->
            <div class="mt-3 space-y-1">
                <div class="flex justify-between text-xs cursor-pointer hover:text-yellow-600 transition-colors"
                     onclick="event.stopPropagation(); openOrdersModal('Processing')">
                    <span><span class="status-dot bg-yellow-400"></span>Đang xử lý</span>
                    <span class="font-bold text-yellow-600"><?= $processingOrders ?></span>
                </div>
                <div class="flex justify-between text-xs cursor-pointer hover:text-green-600 transition-colors"
                     onclick="event.stopPropagation(); openOrdersModal('Completed')">
                    <span><span class="status-dot bg-green-400"></span>Hoàn thành</span>
                    <span class="font-bold text-green-600"><?= $completedOrders ?></span>
                </div>
                <div class="flex justify-between text-xs cursor-pointer hover:text-red-600 transition-colors"
                     onclick="event.stopPropagation(); openOrdersModal('Cancelled')">
                    <span><span class="status-dot bg-red-400"></span>Đã huỷ</span>
                    <span class="font-bold text-red-600"><?= $cancelledOrders ?></span>
                </div>
            </div>
        </div>

        <!-- Stock Alert -->
        <div class="admin-card rounded-2xl p-6 flex flex-col">
            <div class="flex items-start justify-between mb-4">
                <div class="w-12 h-12 rounded-xl bg-red-50 flex items-center justify-center">
                    <span class="material-symbols-outlined text-red-600 text-2xl">warning</span>
                </div>
                <?php if ($lowStockCount > 0): ?>
                <span class="text-xs font-bold text-red-700 bg-red-100 px-2 py-1 rounded-lg"><?= $lowStockCount ?> Low</span>
                <?php endif; ?>
            </div>
            <p class="text-gray-500 text-sm font-medium">Stock Alerts</p>
            <h3 class="text-2xl font-bold text-gray-900 mt-1"><?= $lowStockCount ?> Items</h3>
            <p class="text-xs text-gray-400 mt-2">Tồn kho ≤ 5 sản phẩm</p>
        </div>
    </section>

    <!-- Recent Orders Table -->
    <section class="admin-card rounded-2xl overflow-hidden">
        <div class="px-6 py-5 border-b border-gray-100 flex justify-between items-center">
            <h2 class="text-lg font-bold text-gray-900">Đơn hàng mới nhất</h2>
            <a href="/admin/orders.php" class="text-sm text-admin-blue font-semibold hover:underline flex items-center gap-1">
                Xem tất cả <span class="material-symbols-outlined text-[16px]">arrow_forward</span>
            </a>
        </div>
        <div class="overflow-x-auto">
            <table class="w-full text-left">
                <thead>
                    <tr class="bg-gray-50 border-b border-gray-100">
                        <th class="px-6 py-4 text-[11px] font-semibold text-gray-500 uppercase tracking-wider">Mã đơn hàng</th>
                        <th class="px-6 py-4 text-[11px] font-semibold text-gray-500 uppercase tracking-wider">Khách hàng</th>
                        <th class="px-6 py-4 text-[11px] font-semibold text-gray-500 uppercase tracking-wider">Ngày đặt</th>
                        <th class="px-6 py-4 text-[11px] font-semibold text-gray-500 uppercase tracking-wider">Tổng cộng</th>
                        <th class="px-6 py-4 text-[11px] font-semibold text-gray-500 uppercase tracking-wider">Trạng thái</th>
                    </tr>
                </thead>
                <tbody class="divide-y divide-gray-50">
                    <?php if (empty($recentOrders)): ?>
                    <tr><td colspan="5" class="px-6 py-8 text-center text-gray-400">Chưa có đơn hàng nào.</td></tr>
                    <?php else: foreach ($recentOrders as $o): ?>
                    <tr class="hover:bg-gray-50 transition-colors cursor-pointer"
                        onclick="window.location.href='/admin/orders.php'">
                        <td class="px-6 py-4 font-bold text-gray-900 text-sm">#PAWS-<?= str_pad($o['orderId'], 6, '0', STR_PAD_LEFT) ?></td>
                        <td class="px-6 py-4 text-gray-600 text-sm"><?= htmlspecialchars($o['fullName']) ?></td>
                        <td class="px-6 py-4 text-gray-500 text-sm"><?= date('d/m/Y H:i', strtotime($o['orderDate']) + 7*3600) ?></td>
                        <td class="px-6 py-4 font-semibold text-gray-900 text-sm"><?= number_format($o['totalAmount'], 0, ',', '.') ?>đ</td>
                        <td class="px-6 py-4"><?= statusBadgeHtml($o['status']) ?></td>
                    </tr>
                    <?php endforeach; endif; ?>
                </tbody>
            </table>
        </div>
    </section>

    <!-- Quick Actions -->
    <section class="grid grid-cols-1 md:grid-cols-3 gap-6">
        <a href="/admin/orders.php" class="admin-card clickable-card rounded-2xl p-6 flex items-center gap-4 no-underline">
            <div class="w-12 h-12 rounded-xl bg-blue-50 flex items-center justify-center flex-shrink-0">
                <span class="material-symbols-outlined text-admin-blue">shopping_bag</span>
            </div>
            <div>
                <p class="font-bold text-gray-900">Quản lý đơn hàng</p>
                <p class="text-sm text-gray-500 mt-0.5">Duyệt, hoàn thành, huỷ đơn</p>
            </div>
            <span class="material-symbols-outlined text-gray-300 ml-auto">chevron_right</span>
        </a>
        <a href="/admin/products.php" class="admin-card clickable-card rounded-2xl p-6 flex items-center gap-4 no-underline">
            <div class="w-12 h-12 rounded-xl bg-orange-50 flex items-center justify-center flex-shrink-0">
                <span class="material-symbols-outlined text-orange-600">inventory_2</span>
            </div>
            <div>
                <p class="font-bold text-gray-900">Quản lý sản phẩm</p>
                <p class="text-sm text-gray-500 mt-0.5">Thêm, sửa, xoá sản phẩm</p>
            </div>
            <span class="material-symbols-outlined text-gray-300 ml-auto">chevron_right</span>
        </a>
        <a href="/admin/cancel_requests.php" class="admin-card clickable-card rounded-2xl p-6 flex items-center gap-4 no-underline">
            <div class="w-12 h-12 rounded-xl bg-red-50 flex items-center justify-center flex-shrink-0">
                <span class="material-symbols-outlined text-red-600">cancel</span>
            </div>
            <div>
                <p class="font-bold text-gray-900">Yêu cầu huỷ đơn</p>
                <p class="text-sm text-gray-500 mt-0.5">
                    <?php
                    $pendingCancel = $db->query("SELECT COUNT(*) as v FROM CancelRequest WHERE status='pending'")->fetch()['v'];
                    echo $pendingCancel > 0
                        ? "<span class='text-red-600 font-bold'>$pendingCancel yêu cầu chờ duyệt</span>"
                        : 'Không có yêu cầu mới';
                    ?>
                </p>
            </div>
            <span class="material-symbols-outlined text-gray-300 ml-auto">chevron_right</span>
        </a>
    </section>
</div>
</main>

<!-- Modal Orders theo trạng thái -->
<div id="orders-modal" class="fixed inset-0 z-50 hidden flex items-center justify-center p-4">
    <div class="modal-backdrop absolute inset-0" onclick="closeOrdersModal()"></div>
    <div class="relative bg-white rounded-2xl shadow-2xl w-full max-w-4xl max-h-[88vh] overflow-y-auto z-10">

        <!-- Header modal -->
        <div class="sticky top-0 bg-white px-8 py-5 border-b border-gray-100 flex items-center justify-between z-10">
            <div class="flex items-center gap-4">
                <h3 class="text-lg font-bold text-gray-900" id="modal-orders-title">Danh sách đơn hàng</h3>
                <!-- Tabs lọc trong modal -->
                <div class="flex gap-2" id="modal-tabs">
                    <button onclick="modalFilterStatus('')"          id="mtab-all"        class="mtab active-mtab px-3 py-1.5 rounded-lg text-xs font-semibold border transition-all bg-admin-blue text-white border-admin-blue">Tất cả</button>
                    <button onclick="modalFilterStatus('Processing')" id="mtab-processing" class="mtab px-3 py-1.5 rounded-lg text-xs font-semibold border border-gray-200 text-gray-600 hover:bg-gray-50">Đang xử lý</button>
                    <button onclick="modalFilterStatus('Completed')"  id="mtab-completed"  class="mtab px-3 py-1.5 rounded-lg text-xs font-semibold border border-gray-200 text-gray-600 hover:bg-gray-50">Hoàn thành</button>
                    <button onclick="modalFilterStatus('Cancelled')"  id="mtab-cancelled"  class="mtab px-3 py-1.5 rounded-lg text-xs font-semibold border border-gray-200 text-gray-600 hover:bg-gray-50">Đã huỷ</button>
                </div>
            </div>
            <div class="flex items-center gap-3">
                <a href="/admin/orders.php" class="text-sm text-admin-blue font-semibold hover:underline">Xem đầy đủ →</a>
                <button onclick="closeOrdersModal()" class="text-gray-400 hover:text-gray-600">
                    <span class="material-symbols-outlined">close</span>
                </button>
            </div>
        </div>

        <!-- Body modal -->
        <div class="p-6">
            <div id="modal-orders-loading" class="text-center py-10 text-gray-400">Đang tải...</div>
            <div id="modal-orders-list" class="hidden space-y-3"></div>
        </div>
    </div>
</div>

<script src="/assets/js/app.js"></script>
<script src="/assets/js/admin.js?v=20261203"></script>
<script>
let modalAllOrders = [];
let modalCurrentStatus = '';

// ── Badge trạng thái ──────────────────────────────────────
function modalStatusBadge(status, cancelStatus) {
    if (cancelStatus === 'pending') {
        return `<span class="px-2 py-0.5 rounded-full text-[11px] font-bold bg-orange-100 text-orange-700">Chờ duyệt huỷ</span>`;
    }
    const map = {
        Processing: ['Đang xử lý', 'bg-yellow-100 text-yellow-700'],
        Completed:  ['Hoàn thành',  'bg-green-100 text-green-700'],
        Cancelled:  ['Đã huỷ',      'bg-red-100 text-red-700'],
    };
    const [label, cls] = map[status] || [status, 'bg-gray-100 text-gray-700'];
    return `<span class="px-2 py-0.5 rounded-full text-[11px] font-bold ${cls}">${label}</span>`;
}

// ── Render danh sách đơn trong modal ─────────────────────
function renderModalOrders(orders) {
    const list = document.getElementById('modal-orders-list');
    const loading = document.getElementById('modal-orders-loading');

    loading.classList.add('hidden');
    list.classList.remove('hidden');

    if (orders.length === 0) {
        list.innerHTML = '<p class="text-center text-gray-400 py-10">Không có đơn hàng nào.</p>';
        return;
    }

    list.innerHTML = orders.map(o => `
        <div class="border border-gray-100 rounded-xl p-5 hover:border-gray-200 hover:shadow-sm transition-all">
            <div class="flex flex-wrap justify-between items-start gap-3 mb-3">
                <div class="flex items-center gap-3">
                    <p class="font-bold text-gray-900">#PAWS-${String(o.orderId).padStart(6,'0')}</p>
                    ${modalStatusBadge(o.status, o.cancelStatus)}
                </div>
                <p class="font-bold text-primary">${formatCurrency(o.totalAmount)}</p>
            </div>
            <div class="grid grid-cols-2 md:grid-cols-3 gap-2 text-sm text-gray-600 mb-4">
                <div>
                    <span class="text-gray-400 text-xs">Khách hàng</span>
                    <p class="font-medium text-gray-900">${o.fullName}</p>
                </div>
                <div>
                    <span class="text-gray-400 text-xs">SĐT</span>
                    <p class="font-medium text-gray-900">${o.customerPhone}</p>
                </div>
                <div>
                    <span class="text-gray-400 text-xs">Ngày đặt</span>
                    <p class="font-medium text-gray-900">${formatDateTime(o.orderDate)}</p>
                </div>
                <div class="col-span-2 md:col-span-3">
                    <span class="text-gray-400 text-xs">Địa chỉ</span>
                    <p class="font-medium text-gray-900 truncate">${o.shippingAddress}</p>
                </div>
            </div>
            ${o.status === 'Processing' ? `
            <div class="flex gap-3 pt-3 border-t border-gray-100">
                <button onclick="quickUpdateStatus(${o.orderId}, 'Cancelled')"
                    class="flex-1 py-2 bg-red-50 text-red-600 rounded-xl text-xs font-bold hover:bg-red-600 hover:text-white transition-all border border-red-200">
                    <span class="material-symbols-outlined text-[14px] align-middle">cancel</span> Huỷ đơn
                </button>
                <button onclick="quickUpdateStatus(${o.orderId}, 'Completed')"
                    class="flex-1 py-2 bg-green-50 text-green-600 rounded-xl text-xs font-bold hover:bg-green-600 hover:text-white transition-all border border-green-200">
                    <span class="material-symbols-outlined text-[14px] align-middle">check_circle</span> Duyệt hoàn thành
                </button>
            </div>` : ''}
        </div>
    `).join('');
}

// ── Lọc tab trong modal ───────────────────────────────────
function modalFilterStatus(status) {
    modalCurrentStatus = status;

    document.querySelectorAll('.mtab').forEach(btn => {
        btn.className = 'mtab px-3 py-1.5 rounded-lg text-xs font-semibold border border-gray-200 text-gray-600 hover:bg-gray-50 transition-all';
    });
    const tabMap = { '': 'mtab-all', 'Processing': 'mtab-processing', 'Completed': 'mtab-completed', 'Cancelled': 'mtab-cancelled' };
    const activeBtn = document.getElementById(tabMap[status]);
    if (activeBtn) activeBtn.className = 'mtab active-mtab px-3 py-1.5 rounded-lg text-xs font-semibold border transition-all bg-admin-blue text-white border-admin-blue';

    const filtered = status === '' ? modalAllOrders : modalAllOrders.filter(o => o.status === status);
    renderModalOrders(filtered);
}

// ── Mở modal đơn hàng ────────────────────────────────────
async function openOrdersModal(status) {
    document.getElementById('orders-modal').classList.remove('hidden');
    document.body.style.overflow = 'hidden';
    document.getElementById('modal-orders-loading').classList.remove('hidden');
    document.getElementById('modal-orders-list').classList.add('hidden');
    document.getElementById('modal-orders-list').innerHTML = '';

    const res = await apiRequest('/admin/orders');
    if (!res.success) {
        document.getElementById('modal-orders-loading').textContent = 'Không thể tải đơn hàng.';
        return;
    }

    modalAllOrders = res.data;
    modalFilterStatus(status); // Áp dụng tab được click
}

let modalOrdersChanged = false;

function closeOrdersModal() {
    document.getElementById('orders-modal').classList.add('hidden');
    document.body.style.overflow = '';
    if (modalOrdersChanged) {
        modalOrdersChanged = false;
        window.location.reload();
    }
}

// ── Duyệt đơn hàng ngay trong modal ──────────────────────
async function quickUpdateStatus(orderId, newStatus) {
    const code = `#PAWS-${String(orderId).padStart(6,'0')}`;
    const isCancel = newStatus === 'Cancelled';
    const ok = typeof showAdminConfirm === 'function'
        ? await showAdminConfirm({
            title: isCancel ? `Huỷ đơn hàng ${code}` : `Duyệt đơn hàng ${code}`,
            message: isCancel
                ? `Bạn có chắc muốn huỷ đơn hàng <strong>${code}</strong>? Số lượng tồn kho của các sản phẩm sẽ được hoàn lại.`
                : `Xác nhận chuyển đơn hàng <strong>${code}</strong> sang trạng thái <strong>Hoàn thành</strong>?`,
            confirmText: isCancel ? 'Xác nhận huỷ' : 'Duyệt hoàn thành',
            cancelText: 'Đóng',
            variant: isCancel ? 'danger' : 'primary',
        })
        : confirm(`Xác nhận ${isCancel ? 'huỷ' : 'hoàn thành'} đơn hàng ${code}?`);
    if (!ok) return;

    const res = await apiRequest(`/admin/orders/${orderId}/status`, {
        method: 'POST',
        body: JSON.stringify({ status: newStatus }),
    });

    if (!res.success) {
        showToast(res.message || 'Cập nhật thất bại.', 'error');
        return;
    }

    modalOrdersChanged = true;
    showToast(res.message, 'success');

    // Reload lại danh sách trong modal
    const resReload = await apiRequest('/admin/orders');
    if (resReload.success) {
        modalAllOrders = resReload.data;
        modalFilterStatus(modalCurrentStatus);
    }
}

document.addEventListener('keydown', e => { if (e.key === 'Escape') closeOrdersModal(); });
</script>
</body>
</html>
