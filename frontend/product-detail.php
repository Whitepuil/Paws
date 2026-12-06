<?php
require_once __DIR__ . '/config/config.php';
require_once __DIR__ . '/includes/models/Product.php';

$productId = (int)($_GET['id'] ?? 0);
$productModel = new Product();
$product = $productModel->getDetails($productId);

if (!$product) {
    http_response_code(404);
    echo "Sản phẩm không tồn tại.";
    exit;
}

function priceVnd($value) {
    return number_format($value, 0, ',', '.') . 'đ';
}
?>
<!DOCTYPE html>
<html lang="vi">
<head>
<?php include __DIR__ . '/includes/partials/favicon.php'; ?>
<meta charset="utf-8">
<meta content="width=device-width, initial-scale=1.0" name="viewport">
<title><?= htmlspecialchars($product['name']) ?> - Paws &amp; Petals</title>
<script src="https://cdn.tailwindcss.com?plugins=forms,container-queries"></script>
<link href="https://fonts.googleapis.com/css2?family=Material+Symbols+Outlined:wght,FILL@100..700,0..1&amp;display=swap" rel="stylesheet">
<link href="https://fonts.googleapis.com/css2?family=Be+Vietnam+Pro:wght@400;500;600;700;800&amp;display=swap" rel="stylesheet">
<script id="tailwind-config">
        tailwind.config = { darkMode: "class", theme: { extend: {
            "colors": {
                "on-tertiary-fixed-variant": "#474742","on-error-container": "#93000a","outline": "#87736b",
                "tertiary-container": "#74736e","primary": "#904521","tertiary-fixed": "#e5e2db","on-error": "#ffffff",
                "secondary-fixed-dim": "#d3c4b1","secondary-fixed": "#f0e0cc","error": "#ba1a1a","primary-container": "#af5d37",
                "on-primary-fixed-variant": "#77320f","surface-container-low": "#fbf2ed","outline-variant": "#dac1b8",
                "background": "#fff8f5","surface-container-highest": "#e9e1dc","on-tertiary": "#ffffff","tertiary": "#5c5b56",
                "on-tertiary-container": "#fdfaf3","on-secondary": "#ffffff","on-primary-container": "#fff9f8",
                "inverse-primary": "#ffb596","on-surface": "#1e1b18","surface-container": "#f5ece7","on-primary-fixed": "#360f00",
                "on-secondary-fixed": "#221a0e","on-background": "#1e1b18","surface-tint": "#954925",
                "surface-container-high": "#efe6e2","on-tertiary-fixed": "#1c1c18","surface-dim": "#e1d8d4",
                "secondary-container": "#f0e0cc","surface-bright": "#fff8f5","on-surface-variant": "#54433c",
                "tertiary-fixed-dim": "#c9c6c0","error-container": "#ffdad6","surface-container-lowest": "#ffffff",
                "secondary": "#675d4d","surface-variant": "#e9e1dc","surface": "#fff8f5","on-primary": "#ffffff",
                "inverse-surface": "#34302c","primary-fixed": "#ffdbcd","on-secondary-fixed-variant": "#4f4537",
                "on-secondary-container": "#6e6353","inverse-on-surface": "#f8efea","primary-fixed-dim": "#ffb596"
            },
            "borderRadius": {"DEFAULT": "0.25rem","lg": "0.5rem","xl": "0.75rem","full": "9999px"},
            "fontFamily": {"headline-lg": ["Be Vietnam Pro"],"body-lg": ["Be Vietnam Pro"],"label-md": ["Be Vietnam Pro"],"body-md": ["Be Vietnam Pro"],"headline-xl-mobile": ["Be Vietnam Pro"],"headline-xl": ["Be Vietnam Pro"],"headline-lg-mobile": ["Be Vietnam Pro"],"label-sm": ["Be Vietnam Pro"],"headline-md": ["Be Vietnam Pro"],"body-sm": ["Be Vietnam Pro"]},
            "fontSize": {
                "headline-lg": ["32px", { "lineHeight": "40px", "letterSpacing": "-0.01em", "fontWeight": "600" }],
                "body-lg": ["18px", { "lineHeight": "28px", "fontWeight": "400" }],
                "label-md": ["14px", { "lineHeight": "16px", "letterSpacing": "0.01em", "fontWeight": "600" }],
                "body-md": ["16px", { "lineHeight": "24px", "fontWeight": "400" }],
                "headline-xl-mobile": ["32px", { "lineHeight": "40px", "letterSpacing": "-0.02em", "fontWeight": "700" }],
                "headline-xl": ["48px", { "lineHeight": "56px", "letterSpacing": "-0.02em", "fontWeight": "700" }],
                "headline-lg-mobile": ["24px", { "lineHeight": "32px", "letterSpacing": "-0.01em", "fontWeight": "600" }],
                "label-sm": ["12px", { "lineHeight": "14px", "letterSpacing": "0.02em", "fontWeight": "500" }],
                "headline-md": ["24px", { "lineHeight": "32px", "fontWeight": "600" }],
                "body-sm": ["14px", { "lineHeight": "20px", "fontWeight": "400" }]
            }
        }}}
    </script>
<style>body { font-family: 'Be Vietnam Pro', sans-serif; }</style>
</head>
<body class="bg-background text-on-background font-body-md min-h-screen flex flex-col">

<?php include __DIR__ . '/includes/partials/header.php'; ?>

<main class="flex-grow w-full max-w-container-max mx-auto px-margin-mobile md:px-margin-desktop py-8 md:py-12">
<nav class="mb-8 font-body-sm text-body-sm text-on-surface-variant flex items-center space-x-2">
<a class="hover:text-primary transition-colors" href="/products.php">Trang chủ</a>
<span class="material-symbols-outlined text-[16px]">chevron_right</span>
<span class="text-on-surface"><?= htmlspecialchars($product['name']) ?></span>
</nav>

<div class="grid grid-cols-1 lg:grid-cols-12 gap-8 md:gap-16">
<div class="lg:col-span-7 space-y-6">
<div class="aspect-square md:aspect-[4/3] rounded-[24px] overflow-hidden bg-surface-container-low shadow-[0_4px_24px_rgba(144,69,33,0.04)] relative">
<img alt="<?= htmlspecialchars($product['name']) ?>" class="w-full h-full object-cover" src="<?= htmlspecialchars($product['imageUrl'] ?: 'https://placehold.co/600x600?text=No+Image') ?>">
</div>
</div>

<div class="lg:col-span-5 flex flex-col pt-2 md:pt-8">
<div class="mb-4">
<span class="inline-block px-3 py-1 bg-surface-container-high text-on-surface-variant font-label-sm text-label-sm rounded-full mb-4"><?= htmlspecialchars($product['category']) ?></span>
<h1 class="font-headline-lg-mobile md:font-headline-lg text-headline-lg-mobile md:text-headline-lg text-on-surface mb-3"><?= htmlspecialchars($product['name']) ?></h1>
</div>
<div class="mb-6">
<div class="font-headline-lg text-headline-lg text-primary mb-2">₫<?= number_format($product['price'], 0, ',', '.') ?></div>
<div class="font-body-sm text-body-sm text-on-surface-variant flex items-center gap-2">
<span>Trạng thái:</span>
<?php if ($product['stockQuantity'] > 0): ?>
<span class="font-medium text-[#2E7D32] flex items-center gap-1"><span class="w-2 h-2 rounded-full bg-[#2E7D32]"></span> Còn hàng (<?= (int)$product['stockQuantity'] ?>)</span>
<?php else: ?>
<span class="font-medium text-error flex items-center gap-1"><span class="w-2 h-2 rounded-full bg-error"></span> Hết hàng</span>
<?php endif; ?>
</div>
</div>
<div class="mb-8 font-body-md text-body-md text-on-surface-variant leading-relaxed">
<p><?= nl2br(htmlspecialchars($product['description'])) ?></p>
</div>

<div class="flex flex-col sm:flex-row gap-4 mb-8">
<div class="flex items-center justify-between bg-surface-container-high rounded-full px-2 py-1 sm:w-32 h-14 border border-outline-variant">
<button onclick="changeQty(-1)" class="w-10 h-10 flex items-center justify-center text-on-surface hover:text-primary transition-colors rounded-full hover:bg-surface-container-highest"><span class="material-symbols-outlined">remove</span></button>
<span id="qty-display" class="font-label-md text-label-md text-on-surface w-8 text-center">1</span>
<button id="qty-plus-btn" onclick="changeQty(1)" class="w-10 h-10 flex items-center justify-center text-on-surface hover:text-primary transition-colors rounded-full hover:bg-surface-container-highest disabled:opacity-40 disabled:cursor-not-allowed"><span class="material-symbols-outlined">add</span></button>
</div>
<button onclick="addToCartDetail(<?= (int)$product['productId'] ?>)" <?= $product['stockQuantity'] <= 0 ? 'disabled' : '' ?> class="flex-1 h-14 bg-primary text-white rounded-full font-label-md text-label-md flex items-center justify-center gap-2 hover:bg-primary-container transition-all shadow-[0_4px_12px_rgba(144,69,33,0.2)] hover:shadow-[0_6px_16px_rgba(144,69,33,0.3)] hover:-translate-y-0.5 disabled:opacity-50 disabled:cursor-not-allowed">
<span class="material-symbols-outlined">shopping_cart</span> Thêm vào giỏ hàng
</button>
</div>

<div class="grid grid-cols-1 sm:grid-cols-3 gap-4 pt-6 border-t border-outline-variant/30">
<div class="flex items-center gap-3">
<div class="w-10 h-10 rounded-full bg-surface-container-high flex items-center justify-center text-primary"><span class="material-symbols-outlined">local_shipping</span></div>
<span class="font-label-sm text-label-sm text-on-surface-variant">Giao hàng<br>hỏa tốc</span>
</div>
<div class="flex items-center gap-3">
<div class="w-10 h-10 rounded-full bg-surface-container-high flex items-center justify-center text-primary"><span class="material-symbols-outlined">published_with_changes</span></div>
<span class="font-label-sm text-label-sm text-on-surface-variant">Đổi trả<br>7 ngày</span>
</div>
<div class="flex items-center gap-3">
<div class="w-10 h-10 rounded-full bg-surface-container-high flex items-center justify-center text-primary"><span class="material-symbols-outlined">verified</span></div>
<span class="font-label-sm text-label-sm text-on-surface-variant">Cam kết<br>chính hãng</span>
</div>
</div>
</div>
</div>
</main>

<?php include __DIR__ . '/includes/partials/footer.php'; ?>

<script src="/assets/js/app.js"></script>
<script>
    let qty = 1;
    const maxStock = <?= (int)$product['stockQuantity'] ?>;
    function updateQtyButtons() {
        const plusBtn = document.getElementById('qty-plus-btn');
        if (plusBtn) plusBtn.disabled = (maxStock <= 0 || qty >= maxStock);
    }
    function changeQty(delta) {
        if (maxStock <= 0) return;
        const next = qty + delta;
        if (next > maxStock) {
            qty = maxStock;
            showToast(`Chỉ còn tối đa ${maxStock} sản phẩm trong kho.`, 'error');
        } else {
            qty = Math.max(1, next);
        }
        document.getElementById('qty-display').textContent = qty;
        updateQtyButtons();
    }
    updateQtyButtons();

    async function addToCartDetail(productId) {
        if (!Auth.isLoggedIn()) {
            showToast('Vui lòng đăng nhập để thêm vào giỏ hàng.', 'error');
            setTimeout(() => window.location.href = '/auth.php', 800);
            return;
        }

        const res = await apiRequest('/cart/items', {
            method: 'POST',
            body: JSON.stringify({ productId, quantity: qty }),
        });

        if (!res.success) {
            showToast(res.message || 'Có lỗi xảy ra.', 'error');
            return;
        }

        showToast('Đã thêm sản phẩm vào giỏ hàng!');
        refreshNavbar();
    }
</script>
</body>
</html>
