<?php
require_once __DIR__ . '/config/config.php';
require_once __DIR__ . '/includes/models/Product.php';

$search = trim($_GET['search'] ?? '');
$productModel = new Product();
$products = $productModel->getAll(true, $search !== '' ? $search : null);

// Tự động trích danh sách danh mục hiện có từ sản phẩm
$categories = [];
foreach ($products as $item) {
    $cat = trim($item['category'] ?? '');
    if ($cat !== '' && !in_array($cat, $categories, true)) {
        $categories[] = $cat;
    }
}
sort($categories);

function priceVnd($value) {
    return number_format($value, 0, ',', '.') . 'đ';
}
?>
<!DOCTYPE html>
<html lang="vi" class="scroll-smooth">
<head>
<?php include __DIR__ . '/includes/partials/favicon.php'; ?>
<meta charset="utf-8">
<meta content="width=device-width, initial-scale=1.0" name="viewport">
<title>Paws &amp; Petals - Cửa hàng sản phẩm thú cưng</title>
<script src="https://cdn.tailwindcss.com?plugins=forms,container-queries"></script>
<link href="https://fonts.googleapis.com/css2?family=Material+Symbols+Outlined:wght,FILL@100..700,0..1&amp;display=swap" rel="stylesheet">
<link href="https://fonts.googleapis.com/css2?family=Be+Vietnam+Pro:wght@400;500;600;700&amp;family=Playfair+Display:wght@600;700&amp;display=swap" rel="stylesheet">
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
            "borderRadius": {"DEFAULT": "0.25rem","lg": "0.5rem","xl": "0.75rem","2xl": "1rem","full": "9999px"},
            "spacing": {"margin-mobile": "16px","container-max": "1280px","unit": "8px","margin-desktop": "40px","gutter": "24px"},
            "fontFamily": {
                "display": ["Playfair Display", "Georgia", "serif"],
                "sans": ["Be Vietnam Pro", "sans-serif"]
            }
        }}
    }
</script>
<style>
    body { font-family: 'Be Vietnam Pro', sans-serif; }
    .font-serif-title { font-family: 'Playfair Display', Georgia, serif; }
    .cat-pill-active { background-color: #904521; color: #ffffff; border-color: #904521; box-shadow: 0 6px 16px -4px rgba(144,69,33,0.35); }
    .cat-pill-inactive { background-color: #ffffff; color: #54433c; border-color: #dac1b8; }
    .cat-pill-inactive:hover { border-color: #904521; color: #904521; background-color: #fbf2ed; }
</style>
</head>
<body class="bg-surface text-on-surface antialiased min-h-screen flex flex-col">

<?php include __DIR__ . '/includes/partials/header.php'; ?>

<main class="flex-grow">
    <!-- Hero Section -->
    <section class="max-w-container-max mx-auto px-margin-mobile md:px-margin-desktop mt-6 mb-10">
        <div class="relative rounded-[28px] overflow-hidden bg-[#2b1d15] min-h-[380px] md:min-h-[470px] flex items-center shadow-lg">
            <img alt="Paws &amp; Petals Boutique" class="absolute inset-0 w-full h-full object-cover object-center z-0" src="/uploads/bgr-hero.webp">
            <div class="absolute inset-0 bg-gradient-to-r from-[#1f140e]/90 via-[#1f140e]/60 to-[#1f140e]/15 z-10"></div>

            <div class="relative z-20 p-7 sm:p-10 md:p-16 max-w-2xl">
                <span class="inline-flex items-center gap-2 px-3.5 py-1.5 rounded-full bg-white/15 backdrop-blur-md border border-white/25 text-white text-xs font-semibold tracking-wide uppercase mb-5">
                    <span class="material-symbols-outlined text-[15px]" style="font-variation-settings: 'FILL' 1;">verified</span>
                    Paws &amp; Petals Boutique
                </span>
                <h1 class="font-serif-title text-3xl sm:text-4xl md:text-5xl font-bold text-white leading-tight mb-4">
                    Chăm sóc trọn vẹn cho người bạn bốn chân.
                </h1>
                <p class="text-sm sm:text-base md:text-lg text-white/85 leading-relaxed mb-7 max-w-xl">
                    Thức ăn dinh dưỡng chọn lọc, phụ kiện thủ công tinh tế và đồ chơi an toàn — tất cả trong một không gian mua sắm ấm áp.
                </p>
                <div class="flex flex-wrap items-center gap-3">
                    <a href="#shop-catalog" class="inline-flex items-center gap-2 px-6 py-3.5 rounded-xl bg-primary hover:bg-primary-container text-white font-semibold text-sm shadow-lg transition-all hover:-translate-y-0.5">
                        <span>Khám phá ngay</span>
                        <span class="material-symbols-outlined text-[18px]">arrow_downward</span>
                    </a>
                    <a href="/orders.php" class="inline-flex items-center gap-2 px-5 py-3.5 rounded-xl bg-white/15 hover:bg-white/25 backdrop-blur-md border border-white/25 text-white font-semibold text-sm transition-all">
                        <span class="material-symbols-outlined text-[18px]">local_shipping</span>
                        <span>Theo dõi đơn hàng</span>
                    </a>
                </div>
            </div>
        </div>
    </section>

    <!-- Trust Strip / Cam kết dịch vụ -->
    <section class="max-w-container-max mx-auto px-margin-mobile md:px-margin-desktop mb-14">
        <div class="grid grid-cols-2 lg:grid-cols-4 gap-3 md:gap-5">
            <div class="flex items-center gap-3.5 p-4 rounded-2xl bg-surface-container-lowest border border-outline-variant/35 shadow-sm">
                <div class="w-11 h-11 rounded-xl bg-primary/10 text-primary flex items-center justify-center shrink-0">
                    <span class="material-symbols-outlined">verified</span>
                </div>
                <div>
                    <p class="text-sm font-bold text-on-surface">100% Chính hãng</p>
                    <p class="text-xs text-on-surface-variant">Nguồn gốc rõ ràng</p>
                </div>
            </div>
            <div class="flex items-center gap-3.5 p-4 rounded-2xl bg-surface-container-lowest border border-outline-variant/35 shadow-sm">
                <div class="w-11 h-11 rounded-xl bg-primary/10 text-primary flex items-center justify-center shrink-0">
                    <span class="material-symbols-outlined">local_shipping</span>
                </div>
                <div>
                    <p class="text-sm font-bold text-on-surface">Giao hàng nhanh</p>
                    <p class="text-xs text-on-surface-variant">Dự kiến 2–3 ngày</p>
                </div>
            </div>
            <div class="flex items-center gap-3.5 p-4 rounded-2xl bg-surface-container-lowest border border-outline-variant/35 shadow-sm">
                <div class="w-11 h-11 rounded-xl bg-primary/10 text-primary flex items-center justify-center shrink-0">
                    <span class="material-symbols-outlined">published_with_changes</span>
                </div>
                <div>
                    <p class="text-sm font-bold text-on-surface">Đổi trả 7 ngày</p>
                    <p class="text-xs text-on-surface-variant">Hỗ trợ nhanh chóng</p>
                </div>
            </div>
            <div class="flex items-center gap-3.5 p-4 rounded-2xl bg-surface-container-lowest border border-outline-variant/35 shadow-sm">
                <div class="w-11 h-11 rounded-xl bg-primary/10 text-primary flex items-center justify-center shrink-0">
                    <span class="material-symbols-outlined">payments</span>
                </div>
                <div>
                    <p class="text-sm font-bold text-on-surface">Thanh toán COD</p>
                    <p class="text-xs text-on-surface-variant">Kiểm tra khi nhận</p>
                </div>
            </div>
        </div>
    </section>

    <!-- Catalog Section -->
    <section id="shop-catalog" class="max-w-container-max mx-auto px-margin-mobile md:px-margin-desktop mb-20 scroll-mt-24">
        <div class="flex flex-col md:flex-row md:items-end justify-between gap-4 mb-6">
            <div>
                <p class="text-xs font-semibold uppercase tracking-widest text-primary mb-1">Bộ sưu tập</p>
                <h2 class="font-serif-title text-2xl md:text-3xl font-bold text-on-surface">
                    <?= $search !== '' ? 'Kết quả tìm kiếm: "' . htmlspecialchars($search) . '"' : 'Sản phẩm nổi bật' ?>
                </h2>
            </div>

            <div class="flex flex-wrap items-center gap-3">
                <?php if ($search !== ''): ?>
                <a href="/products.php" class="inline-flex items-center gap-1.5 px-3.5 py-2 rounded-xl border border-outline-variant text-xs font-semibold text-on-surface-variant hover:border-primary hover:text-primary transition-colors">
                    <span class="material-symbols-outlined text-[16px]">close</span> Xóa từ khóa
                </a>
                <?php endif; ?>

                <div class="flex items-center gap-2">
                    <label for="sort-select" class="text-xs font-semibold text-on-surface-variant whitespace-nowrap">Sắp xếp:</label>
                    <select id="sort-select" class="rounded-xl border border-outline-variant bg-surface-container-lowest text-sm font-medium text-on-surface py-2 pl-3 pr-8 focus:border-primary focus:ring-primary/20">
                        <option value="default">Mới nhất</option>
                        <option value="price-asc">Giá: Thấp → Cao</option>
                        <option value="price-desc">Giá: Cao → Thấp</option>
                        <option value="name-asc">Tên: A → Z</option>
                    </select>
                </div>
            </div>
        </div>

        <!-- Category Pills -->
        <?php if (!empty($categories)): ?>
        <div class="flex items-center gap-2.5 overflow-x-auto pb-3 mb-6 no-scrollbar" id="category-pills">
            <button type="button" data-category="all" class="cat-pill cat-pill-active px-4 py-2 rounded-full border text-xs sm:text-sm font-semibold whitespace-nowrap transition-all">
                Tất cả (<?= count($products) ?>)
            </button>
            <?php foreach ($categories as $cat): ?>
            <button type="button" data-category="<?= htmlspecialchars($cat) ?>" class="cat-pill cat-pill-inactive px-4 py-2 rounded-full border text-xs sm:text-sm font-semibold whitespace-nowrap transition-all">
                <?= htmlspecialchars($cat) ?>
            </button>
            <?php endforeach; ?>
        </div>
        <?php endif; ?>

        <?php if (empty($products)): ?>
        <div class="text-center py-16 px-6 rounded-2xl bg-surface-container-lowest border border-outline-variant/35">
            <span class="material-symbols-outlined text-5xl text-outline mb-3">search_off</span>
            <p class="text-base font-semibold text-on-surface mb-1">Không tìm thấy sản phẩm phù hợp</p>
            <p class="text-sm text-on-surface-variant mb-5">Thử tìm với từ khóa khác hoặc xem toàn bộ cửa hàng.</p>
            <a href="/products.php" class="inline-flex items-center gap-2 px-5 py-2.5 rounded-xl bg-primary text-on-primary text-sm font-semibold hover:bg-primary-container transition-colors">
                Xem tất cả sản phẩm
            </a>
        </div>
        <?php else: ?>
        <p class="text-xs text-on-surface-variant mb-4" id="catalog-count">Hiển thị <?= count($products) ?> sản phẩm</p>

        <div id="product-grid" class="grid grid-cols-1 sm:grid-cols-2 lg:grid-cols-4 gap-5 md:gap-6">
            <?php foreach ($products as $index => $p):
                $stock = (int)$p['stockQuantity'];
                $isLowStock = $stock > 0 && $stock <= 5;
            ?>
            <article
                class="product-card group bg-surface-container-lowest rounded-2xl shadow-[0_2px_10px_rgba(84,67,60,0.05)] overflow-hidden hover:-translate-y-1.5 hover:shadow-xl transition-all duration-300 flex flex-col border border-outline-variant/30"
                data-category="<?= htmlspecialchars(trim($p['category'] ?? '')) ?>"
                data-price="<?= (float)$p['price'] ?>"
                data-name="<?= htmlspecialchars(mb_strtolower($p['name'], 'UTF-8')) ?>"
                data-order="<?= $index ?>"
            >
                <a href="/product-detail.php?id=<?= (int)$p['productId'] ?>" class="relative aspect-square overflow-hidden bg-surface-container block">
                    <img
                        alt="<?= htmlspecialchars($p['name']) ?>"
                        class="w-full h-full object-cover group-hover:scale-105 transition-transform duration-500"
                        src="<?= htmlspecialchars($p['imageUrl'] ?: 'https://placehold.co/400x400?text=No+Image') ?>"
                        loading="lazy"
                    >
                    <span class="absolute top-3 left-3 px-2.5 py-1 rounded-full bg-white/90 backdrop-blur-sm text-[11px] font-semibold text-on-surface-variant shadow-sm">
                        <?= htmlspecialchars($p['category']) ?>
                    </span>
                    <?php if ($isLowStock): ?>
                    <span class="absolute top-3 right-3 px-2.5 py-1 rounded-full bg-amber-500 text-white text-[11px] font-bold shadow-sm">
                        Sắp hết (còn <?= $stock ?>)
                    </span>
                    <?php endif; ?>
                </a>

                <div class="p-5 flex flex-col flex-grow">
                    <a href="/product-detail.php?id=<?= (int)$p['productId'] ?>" class="block mb-2">
                        <h3 class="text-base font-bold text-on-surface leading-snug group-hover:text-primary transition-colors line-clamp-2">
                            <?= htmlspecialchars($p['name']) ?>
                        </h3>
                    </a>
                    <?php if (!empty($p['description'])): ?>
                    <p class="text-xs text-on-surface-variant/85 line-clamp-2 mb-4 leading-relaxed">
                        <?= htmlspecialchars($p['description']) ?>
                    </p>
                    <?php endif; ?>

                    <div class="mt-auto pt-3 border-t border-outline-variant/25 flex items-center justify-between gap-2 mb-3.5">
                        <p class="text-lg font-bold text-primary"><?= priceVnd($p['price']) ?></p>
                        <span class="text-[11px] font-medium text-emerald-700 bg-emerald-50 px-2 py-0.5 rounded-full">
                            Còn <?= $stock ?>
                        </span>
                    </div>

                    <button
                        type="button"
                        onclick="addToCart(<?= (int)$p['productId'] ?>, this)"
                        class="w-full py-2.5 px-4 rounded-xl border border-primary/80 text-primary font-semibold text-sm hover:bg-primary hover:text-on-primary transition-all flex items-center justify-center gap-2 active:scale-[0.98]"
                    >
                        <span class="material-symbols-outlined text-[18px]">add_shopping_cart</span>
                        <span>Thêm vào giỏ</span>
                    </button>
                </div>
            </article>
            <?php endforeach; ?>
        </div>
        <?php endif; ?>
    </section>

    <!-- Brand Story / Highlights Banner -->
    <section class="max-w-container-max mx-auto px-margin-mobile md:px-margin-desktop mb-20">
        <div class="rounded-3xl bg-gradient-to-br from-surface-container-low to-secondary-container/50 border border-outline-variant/35 p-8 md:p-12 flex flex-col md:flex-row items-center justify-between gap-8">
            <div class="max-w-xl">
                <span class="text-xs font-bold uppercase tracking-widest text-primary">Tận tâm từ những điều nhỏ nhất</span>
                <h2 class="font-serif-title text-2xl md:text-3xl font-bold text-on-surface mt-2 mb-3">
                    Mỗi sản phẩm đều được chọn lọc kỹ cho sức khỏe thú cưng
                </h2>
                <p class="text-sm md:text-base text-on-surface-variant leading-relaxed">
                    Paws &amp; Petals chỉ phân phối thức ăn giàu dinh dưỡng, đồ chơi an toàn và phụ kiện bền bỉ — giúp bạn yên tâm đồng hành cùng thú cưng mỗi ngày.
                </p>
            </div>
            <div class="flex flex-col sm:flex-row gap-3 shrink-0">
                <a href="/auth.php?tab=register" class="js-guest-only px-6 py-3.5 rounded-xl bg-primary text-on-primary font-semibold text-sm text-center hover:bg-primary-container transition-colors shadow-sm">
                    Tạo tài khoản ngay
                </a>
                <a href="/terms.php" class="px-6 py-3.5 rounded-xl bg-surface-container-lowest border border-outline-variant text-on-surface font-semibold text-sm text-center hover:border-primary hover:text-primary transition-colors">
                    Chính sách mua hàng
                </a>
            </div>
        </div>
    </section>
</main>

<?php include __DIR__ . '/includes/partials/footer.php'; ?>

<script src="/assets/js/app.js?v=3"></script>
<script>
    // Lọc danh mục & Sắp xếp giá tức thì (không reload trang)
    (function setupCatalogControls() {
        const grid = document.getElementById('product-grid');
        const countEl = document.getElementById('catalog-count');
        const sortSelect = document.getElementById('sort-select');
        const pills = document.querySelectorAll('.cat-pill');
        if (!grid) return;

        let activeCategory = 'all';

        function applyFiltersAndSort() {
            const cards = Array.from(grid.querySelectorAll('.product-card'));
            const sortVal = sortSelect ? sortSelect.value : 'default';

            cards.sort((a, b) => {
                if (sortVal === 'price-asc') return Number(a.dataset.price) - Number(b.dataset.price);
                if (sortVal === 'price-desc') return Number(b.dataset.price) - Number(a.dataset.price);
                if (sortVal === 'name-asc') return (a.dataset.name || '').localeCompare(b.dataset.name || '', 'vi');
                return Number(a.dataset.order) - Number(b.dataset.order);
            });

            let visible = 0;
            cards.forEach((card) => {
                grid.appendChild(card);
                const match = activeCategory === 'all' || card.dataset.category === activeCategory;
                card.classList.toggle('hidden', !match);
                if (match) visible++;
            });

            if (countEl) {
                countEl.textContent = `Hiển thị ${visible} sản phẩm`;
            }
        }

        pills.forEach((pill) => {
            pill.addEventListener('click', () => {
                activeCategory = pill.dataset.category || 'all';
                pills.forEach((p) => {
                    const isActive = p === pill;
                    p.classList.toggle('cat-pill-active', isActive);
                    p.classList.toggle('cat-pill-inactive', !isActive);
                });
                applyFiltersAndSort();
            });
        });

        if (sortSelect) {
            sortSelect.addEventListener('change', applyFiltersAndSort);
        }
    })();

    async function addToCart(productId, btn) {
        if (!Auth.isLoggedIn()) {
            showToast('Vui lòng đăng nhập để thêm vào giỏ hàng.', 'error');
            setTimeout(() => window.location.href = '/auth.php', 800);
            return;
        }

        if (btn) btn.disabled = true;
        const res = await apiRequest('/cart/items', {
            method: 'POST',
            body: JSON.stringify({ productId, quantity: 1 }),
        });
        if (btn) btn.disabled = false;

        if (!res.success) {
            showToast(res.message || 'Có lỗi xảy ra.', 'error');
            return;
        }

        showToast('Đã thêm sản phẩm vào giỏ hàng!');
        refreshNavbar();
        MiniCart.open();
    }
</script>
</body>
</html>
