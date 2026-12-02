<?php
require_once __DIR__ . '/config/config.php';
require_once __DIR__ . '/includes/models/Product.php';

// Theo workflow 4.2: GET /api/products?inStock=true -> chỉ lấy sản phẩm còn hàng, public
$search = trim($_GET['search'] ?? '');
$productModel = new Product();
$products = $productModel->getAll(true, $search !== '' ? $search : null);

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
<title>Paws &amp; Petals - Sản phẩm</title>
<script src="https://cdn.tailwindcss.com?plugins=forms,container-queries"></script>
<link href="https://fonts.googleapis.com/css2?family=Material+Symbols+Outlined:wght,FILL@100..700,0..1&amp;display=swap" rel="stylesheet">
<link href="https://fonts.googleapis.com/css2?family=Inter:wght@400;500;600;700&amp;display=swap" rel="stylesheet">
<script id="tailwind-config">
        tailwind.config = {
            darkMode: "class",
            theme: { extend: {
                "colors": {
                    "surface-container-low": "#fbf2ed","on-tertiary-fixed-variant": "#474742","surface-container-lowest": "#ffffff",
                    "on-surface-variant": "#54433c","surface-container-high": "#efe6e2","on-error-container": "#93000a",
                    "on-primary-fixed-variant": "#77320f","surface-variant": "#e9e1dc","secondary-container": "#f0e0cc",
                    "secondary-fixed-dim": "#d3c4b1","background": "#fff8f5","surface-container": "#f5ece7",
                    "secondary-fixed": "#f0e0cc","outline-variant": "#dac1b8","on-background": "#1e1b18",
                    "surface-dim": "#e1d8d4","secondary": "#675d4d","error": "#ba1a1a","tertiary": "#5c5b56",
                    "on-tertiary": "#ffffff","on-secondary": "#ffffff","inverse-primary": "#ffb596",
                    "on-secondary-fixed-variant": "#4f4537","primary-fixed-dim": "#ffb596","primary-container": "#af5d37",
                    "primary-fixed": "#ffdbcd","on-secondary-fixed": "#221a0e","tertiary-container": "#74736e",
                    "inverse-on-surface": "#f8efea","inverse-surface": "#34302c","on-tertiary-container": "#fdfaf3",
                    "surface-tint": "#954925","on-surface": "#1e1b18","tertiary-fixed": "#e5e2db",
                    "on-primary-fixed": "#360f00","surface": "#fff8f5","surface-bright": "#fff8f5","outline": "#87736b",
                    "on-secondary-container": "#6e6353","on-error": "#ffffff","on-tertiary-fixed": "#1c1c18",
                    "on-primary": "#ffffff","surface-container-highest": "#e9e1dc","tertiary-fixed-dim": "#c9c6c0",
                    "primary": "#904521","on-primary-container": "#fff9f8","error-container": "#ffdad6"
                },
                "borderRadius": {"DEFAULT": "0.25rem","lg": "0.5rem","xl": "0.75rem","full": "9999px"},
                "spacing": {"margin-mobile": "16px","container-max": "1280px","unit": "8px","margin-desktop": "40px","gutter": "24px"},
                "fontFamily": {"headline-xl": ["Inter"],"headline-lg": ["Inter"],"label-sm": ["Inter"],"headline-xl-mobile": ["Inter"],"body-sm": ["Inter"],"label-md": ["Inter"],"body-md": ["Inter"],"headline-md": ["Inter"],"body-lg": ["Inter"],"headline-lg-mobile": ["Inter"]},
                "fontSize": {
                    "headline-xl": ["48px", { "lineHeight": "56px", "letterSpacing": "-0.02em", "fontWeight": "700" }],
                    "headline-lg": ["32px", { "lineHeight": "40px", "letterSpacing": "-0.01em", "fontWeight": "600" }],
                    "label-sm": ["12px", { "lineHeight": "14px", "letterSpacing": "0.02em", "fontWeight": "500" }],
                    "headline-xl-mobile": ["32px", { "lineHeight": "40px", "letterSpacing": "-0.02em", "fontWeight": "700" }],
                    "body-sm": ["14px", { "lineHeight": "20px", "fontWeight": "400" }],
                    "label-md": ["14px", { "lineHeight": "16px", "letterSpacing": "0.01em", "fontWeight": "600" }],
                    "body-md": ["16px", { "lineHeight": "24px", "fontWeight": "400" }],
                    "headline-md": ["24px", { "lineHeight": "32px", "fontWeight": "600" }],
                    "body-lg": ["18px", { "lineHeight": "28px", "fontWeight": "400" }],
                    "headline-lg-mobile": ["24px", { "lineHeight": "32px", "letterSpacing": "-0.01em", "fontWeight": "600" }]
                }
            }}
        }
    </script>
<style>body { font-family: 'Inter', sans-serif; }</style>
</head>
<body class="bg-surface text-on-surface antialiased min-h-screen flex flex-col">

<?php include __DIR__ . '/includes/partials/header.php'; ?>

<main class="flex-grow">
<section class="max-w-container-max mx-auto px-margin-mobile md:px-margin-desktop mt-8 mb-16">
<div class="relative rounded-[24px] overflow-hidden bg-surface-container-high h-[400px] md:h-[500px] flex items-center shadow-sm">
<div class="absolute inset-0 bg-black/60 z-10"></div>
<img alt="Golden retriever" class="absolute inset-0 w-full h-full object-cover z-0" src="/uploads/bgr.jpg">
<div class="relative z-20 p-8 md:p-16 max-w-2xl">
<h1 class="font-headline-xl-mobile md:font-headline-xl text-headline-xl-mobile md:text-headline-xl text-surface-bright mb-4">Hệ thống các sản phẩm thú cưng</h1>
<p class="font-body-lg text-body-lg text-surface-bright/90 mb-8">Sản phẩm tốt nhất cho người bạn bốn chân.</p>
</div>
</div>
</section>

<section class="max-w-container-max mx-auto px-margin-mobile md:px-margin-desktop mb-24">
<h2 class="font-headline-lg-mobile md:font-headline-lg text-headline-lg-mobile md:text-headline-lg text-on-surface mb-8">
    <?= $search !== '' ? 'Kết quả tìm kiếm: "' . htmlspecialchars($search) . '"' : 'Sản phẩm nổi bật' ?>
</h2>

<?php if (empty($products)): ?>
<p class="text-on-surface-variant font-body-md text-body-md">Không tìm thấy sản phẩm nào còn hàng.</p>
<?php else: ?>
<div class="grid grid-cols-1 sm:grid-cols-2 lg:grid-cols-4 gap-gutter">
<?php foreach ($products as $p): ?>
<div class="bg-surface-container-lowest rounded-xl shadow-[0_2px_8px_rgba(84,67,60,0.04)] overflow-hidden hover:-translate-y-1 hover:shadow-md transition-all duration-300 flex flex-col border border-outline-variant/30">
<a href="/product-detail.php?id=<?= (int)$p['productId'] ?>" class="relative aspect-square overflow-hidden bg-surface-container block">
<img alt="<?= htmlspecialchars($p['name']) ?>" class="w-full h-full object-cover" src="<?= htmlspecialchars($p['imageUrl'] ?: 'https://placehold.co/400x400?text=No+Image') ?>">
</a>
<div class="p-6 flex flex-col flex-grow">
<span class="text-on-surface-variant font-body-sm text-body-sm mb-1"><?= htmlspecialchars($p['category']) ?></span>
<a href="/product-detail.php?id=<?= (int)$p['productId'] ?>">
<h3 class="font-headline-md text-headline-md text-on-surface mb-2 leading-tight hover:text-primary transition-colors"><?= htmlspecialchars($p['name']) ?></h3>
</a>
<p class="font-label-md text-label-md text-primary mt-auto mb-4"><?= priceVnd($p['price']) ?></p>
<button onclick="addToCart(<?= (int)$p['productId'] ?>)" class="w-full py-2 border border-primary text-primary font-label-md text-label-md rounded hover:bg-primary hover:text-on-primary transition-colors">
    Thêm vào giỏ
</button>
</div>
</div>
<?php endforeach; ?>
</div>
<?php endif; ?>
</section>
</main>

<?php include __DIR__ . '/includes/partials/footer.php'; ?>

<script src="/assets/js/app.js"></script>
<script>
    async function addToCart(productId) {
        if (!Auth.isLoggedIn()) {
            showToast('Vui lòng đăng nhập để thêm vào giỏ hàng.', 'error');
            setTimeout(() => window.location.href = '/auth.php', 800);
            return;
        }

        const res = await apiRequest('/cart/items', {
            method: 'POST',
            body: JSON.stringify({ productId, quantity: 1 }),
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