<?php require_once __DIR__ . '/config/config.php'; ?>
<!DOCTYPE html>
<html lang="vi">
<head>
<?php include __DIR__ . '/includes/partials/favicon.php'; ?>
<meta charset="utf-8">
<meta content="width=device-width, initial-scale=1.0" name="viewport">
<title>Đặt hàng thành công | Paws &amp; Petals</title>
<script src="https://cdn.tailwindcss.com?plugins=forms,container-queries"></script>
<link href="https://fonts.googleapis.com/css2?family=Be+Vietnam+Pro:wght@400;500;600;700;800&amp;display=swap" rel="stylesheet">
<link href="https://fonts.googleapis.com/css2?family=Material+Symbols+Outlined:wght,FILL@100..700,0..1&amp;display=swap" rel="stylesheet">
<script id="tailwind-config">
      tailwind.config = { darkMode: "class", theme: { extend: {
            "colors": {
                    "surface-container-highest": "#e9e1dc","on-tertiary-fixed-variant": "#474742","on-secondary-container": "#6e6353",
                    "background": "#fff8f5","secondary-fixed": "#f0e0cc","tertiary-container": "#74736e",
                    "on-tertiary-fixed": "#1c1c18","on-error-container": "#93000a","secondary-container": "#f0e0cc",
                    "secondary": "#675d4d","on-error": "#ffffff","on-secondary-fixed": "#221a0e","primary-fixed": "#ffdbcd",
                    "inverse-surface": "#34302c","on-background": "#1e1b18","on-tertiary": "#ffffff","surface": "#fff8f5",
                    "inverse-primary": "#ffb596","outline-variant": "#dac1b8","outline": "#87736b","error": "#ba1a1a",
                    "tertiary-fixed": "#e5e2db","on-primary": "#ffffff","on-primary-container": "#fff9f8",
                    "on-surface": "#1e1b18","on-surface-variant": "#54433c","surface-variant": "#e9e1dc",
                    "surface-dim": "#e1d8d4","surface-container-low": "#fbf2ed","surface-container-lowest": "#ffffff",
                    "on-secondary-fixed-variant": "#4f4537","primary": "#904521","surface-container": "#f5ece7",
                    "error-container": "#ffdad6","tertiary": "#5c5b56","on-tertiary-container": "#fdfaf3",
                    "tertiary-fixed-dim": "#c9c6c0","on-primary-fixed": "#360f00","primary-container": "#af5d37",
                    "secondary-fixed-dim": "#d3c4b1","on-primary-fixed-variant": "#77320f","surface-container-high": "#efe6e2",
                    "surface-bright": "#fff8f5","surface-tint": "#954925","primary-fixed-dim": "#ffb596",
                    "on-secondary": "#ffffff","inverse-on-surface": "#f8efea"
            },
            "borderRadius": {"DEFAULT": "0.25rem","lg": "0.5rem","xl": "0.75rem","2xl": "1rem","full": "9999px"}
      }}}
    </script>
<style>
        body { font-family: 'Be Vietnam Pro', sans-serif; }
        .material-symbols-outlined { font-variation-settings: 'FILL' 0, 'wght' 400, 'GRAD' 0, 'opsz' 24; }
        .success-bg-gradient { background: radial-gradient(circle at center, #f0fdf4 0%, #fff8f5 100%); }
    </style>
</head>
<body class="bg-surface text-on-surface min-h-screen flex flex-col">

<?php include __DIR__ . '/includes/partials/header.php'; ?>

<main class="flex-grow success-bg-gradient py-16 px-margin-mobile md:px-margin-desktop">
<div class="max-w-3xl mx-auto flex flex-col items-center">
<section class="text-center mb-12">
<div class="w-24 h-24 bg-green-100 rounded-full flex items-center justify-center mx-auto mb-6 transition-transform hover:scale-110 duration-500 shadow-sm">
<span class="material-symbols-outlined text-green-600 !text-5xl" style="font-variation-settings: 'wght' 600;">check_circle</span>
</div>
<h1 class="font-headline-lg text-headline-lg font-bold text-on-surface mb-4">Đặt hàng thành công!</h1>
<p class="text-on-surface-variant font-body-lg text-body-lg max-w-xl mx-auto">
    Cảm ơn bạn đã tin tưởng Paws &amp; Petals. Đơn hàng của bạn đang được xử lý và sẽ sớm được giao.
</p>
</section>

<div id="order-detail-card" class="w-full bg-surface-container-lowest rounded-2xl border border-surface-variant shadow-sm p-8 md:p-10 mb-10 transition-all hover:shadow-md">
<p class="text-center text-on-surface-variant">Đang tải thông tin đơn hàng...</p>
</div>

<div class="flex flex-col sm:flex-row items-center gap-4 w-full justify-center">
<a class="w-full sm:w-auto px-10 py-4 bg-primary text-on-primary font-label-md text-label-md rounded-xl shadow-md hover:bg-primary-container transition-all hover:-translate-y-1 active:scale-95 flex items-center justify-center gap-2" href="/products.php">
<span class="material-symbols-outlined !text-xl">shopping_bag</span>
    Tiếp tục mua sắm
</a>
<a href="/orders.php" class="w-full sm:w-auto px-10 py-4 bg-transparent border border-outline text-on-surface-variant font-label-md text-label-md rounded-xl hover:bg-surface-container transition-all flex items-center justify-center gap-2">
<span class="material-symbols-outlined !text-xl">visibility</span>
    Xem lịch sử đơn hàng
</a>
</div>

<div class="mt-12 flex items-center gap-3 text-on-surface-variant opacity-70">
<span class="material-symbols-outlined">local_shipping</span>
<p class="font-body-sm text-body-sm">Dự kiến giao hàng trong 2-3 ngày làm việc.</p>
</div>
</div>
</main>

<?php include __DIR__ . '/includes/partials/footer.php'; ?>

<script src="/assets/js/app.js"></script>
<script>
    if (!Auth.isLoggedIn()) {
        window.location.href = '/auth.php';
    }

    const orderId = new URLSearchParams(window.location.search).get('orderId');

    async function loadOrderDetail() {
        if (!orderId) {
            document.getElementById('order-detail-card').innerHTML = '<p class="text-center text-on-surface-variant">Không tìm thấy thông tin đơn hàng.</p>';
            return;
        }

        const res = await apiRequest(`/orders/${orderId}`);

        if (!res.success) {
            document.getElementById('order-detail-card').innerHTML = `<p class="text-center text-error">${res.message}</p>`;
            return;
        }

        const order = res.data;
        const statusLabel = order.status === 'Processing' ? 'Đang xử lý' : (order.status === 'Completed' ? 'Hoàn thành' : 'Đã hủy');

        document.getElementById('order-detail-card').innerHTML = `
            <h2 class="font-label-md text-label-md uppercase tracking-wider text-primary mb-6">Thông tin đơn hàng</h2>
            <div class="space-y-5">
                <div class="flex justify-between items-center py-2">
                    <span class="text-on-surface-variant font-body-md text-body-md">Mã đơn hàng</span>
                    <span class="font-bold text-on-surface font-label-md text-label-md bg-surface-container px-3 py-1 rounded-lg">#PAWS-${String(order.orderId).padStart(6, '0')}</span>
                </div>
                <div class="border-t border-surface-variant"></div>
                <div class="flex justify-between items-center py-2">
                    <span class="text-on-surface-variant font-body-md text-body-md">Ngày đặt hàng</span>
                    <span class="text-on-surface font-body-md text-body-md">${formatDateTime(order.orderDate)}</span>
                </div>
                <div class="border-t border-surface-variant"></div>
                <div class="flex justify-between items-center py-2">
                    <span class="text-on-surface-variant font-body-md text-body-md">Trạng thái</span>
                    <span class="text-on-surface font-body-md text-body-md">${statusLabel}</span>
                </div>
                <div class="border-t border-surface-variant"></div>
                <div class="flex justify-between items-center py-2">
                    <span class="text-on-surface-variant font-body-md text-body-md">Địa chỉ giao hàng</span>
                    <span class="text-on-surface font-body-md text-body-md text-right max-w-xs">${order.shippingAddress}</span>
                </div>
                <div class="border-t border-surface-variant"></div>
                <div class="flex justify-between items-center py-2">
                    <span class="text-on-surface-variant font-body-md text-body-md">Phương thức thanh toán</span>
                    <span class="text-on-surface font-body-md text-body-md">Thanh toán khi nhận hàng (COD)</span>
                </div>
                <div class="border-t border-surface-variant"></div>
                <div class="flex justify-between items-center py-4 bg-primary/5 -mx-8 md:-mx-10 px-8 md:px-10 mt-4">
                    <span class="text-on-surface font-bold font-body-lg text-body-lg">Tổng thanh toán</span>
                    <span class="text-primary font-bold text-3xl">${formatCurrency(order.totalAmount)}</span>
                </div>
            </div>
        `;
    }

    loadOrderDetail();
</script>
</body>
</html>