<?php
/**
 * Partial: Header / Navbar dùng chung cho trang khách hàng (Desktop + Mobile + Mini Cart Drawer)
 * Chỉ dùng class Tailwind chuẩn để hiển thị đồng nhất 100% trên mọi trang.
 */

$currentPage = basename($_SERVER['PHP_SELF'] ?? '');
$isShop      = in_array($currentPage, ['products.php', 'product-detail.php', 'index.php']);
$isOrders    = in_array($currentPage, ['orders.php', 'order-success.php']);
$currentUser = function_exists('getCurrentUser') ? getCurrentUser() : null;
$displayName = $currentUser ? ($currentUser['fullName'] ?: $currentUser['username']) : 'Người dùng';

$navActiveClass   = 'text-primary font-semibold relative py-1 after:content-[""] after:absolute after:left-0 after:right-0 after:-bottom-0.5 after:h-0.5 after:rounded-full after:bg-primary text-sm';
$navInactiveClass = 'text-on-surface-variant hover:text-primary font-medium py-1 transition-colors duration-200 text-sm';
?>
<script>window.__PAWS_USER__ = <?= json_encode($currentUser, JSON_UNESCAPED_UNICODE) ?>;</script>
<header class="sticky top-0 w-full z-40 bg-background/90 backdrop-blur-md border-b border-outline-variant/25">
<div class="max-w-7xl mx-auto px-4 md:px-10 h-[72px] flex items-center justify-between gap-4 md:gap-6">
    <!-- Left: Logo + Nav -->
    <div class="flex items-center gap-6 lg:gap-8 shrink-0">
        <a class="text-lg md:text-xl font-bold text-primary flex items-center gap-2 shrink-0" href="/products.php">
            <span class="w-8 h-8 rounded-xl bg-primary/10 flex items-center justify-center">
                <span class="material-symbols-outlined text-primary text-[20px]" style="font-variation-settings: 'FILL' 1;">pets</span>
            </span>
            <span class="tracking-tight">Paws &amp; Petals</span>
        </a>

        <nav class="hidden md:flex items-center">
            <ul class="flex items-center gap-6">
                <li><a class="<?= $isShop ? $navActiveClass : $navInactiveClass ?>" href="/products.php">Cửa hàng</a></li>
                <li><a class="<?= $isOrders ? $navActiveClass : $navInactiveClass ?>" href="/orders.php">Đơn hàng</a></li>
            </ul>
        </nav>
    </div>

    <!-- Center: Search Desktop -->
    <div class="hidden md:flex flex-1 max-w-md">
        <div class="relative w-full">
            <span class="material-symbols-outlined absolute left-3.5 top-1/2 -translate-y-1/2 text-on-surface-variant text-[19px]">search</span>
            <input id="navbar-search" class="w-full pl-10 pr-4 py-2 bg-surface-container/80 rounded-full border border-outline-variant/60 focus:outline-none focus:border-primary focus:ring-2 focus:ring-primary/15 transition-all text-sm text-on-surface placeholder:text-on-surface-variant/75" placeholder="Tìm kiếm thức ăn, phụ kiện, đồ chơi..." type="text">
        </div>
    </div>

    <!-- Right: Actions -->
    <div class="flex items-center gap-2 md:gap-3 shrink-0">
        <!-- Auth Desktop (render trực tiếp từ HttpOnly Cookie) -->
        <a class="js-guest-only <?= $currentUser ? 'hidden' : 'hidden md:inline-flex' ?> items-center gap-1.5 px-4 py-2 rounded-full border border-primary/30 text-primary hover:bg-primary hover:text-on-primary transition-all text-sm font-medium" href="/auth.php">
            <span class="material-symbols-outlined text-[18px]">account_circle</span>
            <span>Đăng nhập</span>
        </a>
        <div class="js-user-only <?= $currentUser ? 'hidden md:flex' : 'hidden' ?> items-center gap-1.5">
            <span class="inline-flex items-center gap-1.5 px-3 py-1.5 rounded-full bg-surface-container text-on-surface text-sm font-medium">
                <span class="material-symbols-outlined text-primary text-[18px]">account_circle</span>
                <span class="js-username max-w-[120px] truncate"><?= htmlspecialchars($displayName) ?></span>
            </span>
            <button type="button" onclick="Auth.logout()" title="Đăng xuất" class="p-2 rounded-full text-on-surface-variant hover:text-error hover:bg-error/10 transition-colors">
                <span class="material-symbols-outlined text-[20px]">logout</span>
            </button>
        </div>

        <!-- Cart Button -->
        <button type="button" onclick="MiniCart.open()" aria-label="Mở giỏ hàng" class="relative text-primary hover:bg-primary/10 transition-colors p-2 rounded-full">
            <span class="material-symbols-outlined text-[22px]">shopping_cart</span>
            <span class="js-cart-count absolute top-0 right-0 bg-error text-on-error rounded-full min-w-[18px] h-[18px] px-1 flex items-center justify-center text-[10px] font-bold shadow-sm" style="display:none;">0</span>
        </button>

        <!-- Mobile Menu Button -->
        <button type="button" id="mobile-menu-btn" aria-label="Mở menu" aria-expanded="false" class="md:hidden p-2 rounded-full text-on-surface hover:bg-surface-container transition-colors">
            <span class="material-symbols-outlined" id="mobile-menu-icon">menu</span>
        </button>
    </div>
</div>

<!-- Mobile Drawer Panel -->
<div id="mobile-nav-panel" class="md:hidden hidden border-t border-outline-variant/25 bg-background/95 backdrop-blur-md px-4 pt-3 pb-5 space-y-4 shadow-lg">
    <div class="relative w-full">
        <span class="material-symbols-outlined absolute left-3.5 top-1/2 -translate-y-1/2 text-on-surface-variant text-[19px]">search</span>
        <input id="mobile-navbar-search" class="w-full pl-10 pr-4 py-2 bg-surface-container rounded-full border border-outline-variant/60 focus:outline-none focus:border-primary text-sm text-on-surface placeholder:text-on-surface-variant/75" placeholder="Tìm kiếm sản phẩm..." type="text">
    </div>
    <nav class="flex flex-col gap-1">
        <a href="/products.php" class="flex items-center gap-3 px-3.5 py-2.5 rounded-xl text-sm <?= $isShop ? 'bg-primary/10 text-primary font-semibold' : 'text-on-surface font-medium hover:bg-surface-container' ?>">
            <span class="material-symbols-outlined text-[20px]">storefront</span>
            <span>Cửa hàng</span>
        </a>
        <a href="/orders.php" class="flex items-center gap-3 px-3.5 py-2.5 rounded-xl text-sm <?= $isOrders ? 'bg-primary/10 text-primary font-semibold' : 'text-on-surface font-medium hover:bg-surface-container' ?>">
            <span class="material-symbols-outlined text-[20px]">receipt_long</span>
            <span>Đơn hàng</span>
        </a>
        <a href="/cart.php" class="flex items-center gap-3 px-3.5 py-2.5 rounded-xl text-sm font-medium text-on-surface hover:bg-surface-container">
            <span class="material-symbols-outlined text-[20px]">shopping_cart</span>
            <span>Giỏ hàng</span>
        </a>
    </nav>
    <div class="pt-3 border-t border-outline-variant/25">
        <a href="/auth.php" class="js-guest-only <?= $currentUser ? 'hidden' : 'flex' ?> items-center justify-center gap-2 w-full py-2.5 rounded-xl bg-primary text-on-primary font-semibold text-sm shadow-sm">
            <span class="material-symbols-outlined text-[18px]">login</span>
            <span>Đăng nhập / Đăng ký</span>
        </a>
        <div class="js-user-only <?= $currentUser ? 'flex' : 'hidden' ?> items-center justify-between gap-3 px-2">
            <div class="flex items-center gap-2 min-w-0">
                <span class="material-symbols-outlined text-primary text-[20px]">account_circle</span>
                <span class="js-username text-sm font-medium text-on-surface truncate"><?= htmlspecialchars($displayName) ?></span>
            </div>
            <button type="button" onclick="Auth.logout()" class="px-3.5 py-1.5 rounded-lg border border-error/30 text-error text-xs font-semibold hover:bg-error hover:text-white transition-colors">
                Đăng xuất
            </button>
        </div>
    </div>
</div>
</header>

<!-- Mini Cart Drawer -->
<div id="mini-cart-backdrop" onclick="MiniCart.close()" class="fixed inset-0 z-50 bg-black/40 backdrop-blur-[2px] hidden opacity-0 transition-opacity duration-300"></div>
<aside id="mini-cart-drawer" aria-label="Giỏ hàng nhanh" class="fixed top-0 right-0 z-50 h-full w-full max-w-md bg-surface-container-lowest shadow-2xl border-l border-outline-variant/30 flex flex-col translate-x-full transition-transform duration-300 ease-out">
    <div class="flex items-center justify-between px-6 py-5 border-b border-outline-variant/25 bg-surface-container-low">
        <div class="flex items-center gap-2.5">
            <span class="material-symbols-outlined text-primary">shopping_bag</span>
            <h2 class="text-base font-bold text-on-surface">Giỏ hàng của bạn</h2>
        </div>
        <button type="button" onclick="MiniCart.close()" aria-label="Đóng giỏ hàng" class="p-1.5 rounded-full text-on-surface-variant hover:bg-surface-container transition-colors">
            <span class="material-symbols-outlined">close</span>
        </button>
    </div>

    <div id="mini-cart-body" class="flex-1 overflow-y-auto p-6 space-y-4">
        <p class="text-center text-sm text-on-surface-variant py-12">Đang tải giỏ hàng...</p>
    </div>

    <div id="mini-cart-footer" class="hidden border-t border-outline-variant/25 p-6 bg-surface-container-low space-y-4">
        <div class="flex items-center justify-between">
            <span class="text-sm font-medium text-on-surface-variant">Tạm tính</span>
            <span id="mini-cart-total" class="text-lg font-bold text-primary">0đ</span>
        </div>
        <div class="grid grid-cols-2 gap-3">
            <a href="/cart.php" class="py-2.5 px-4 rounded-xl border border-primary text-primary text-center text-sm font-semibold hover:bg-primary/5 transition-colors">
                Xem giỏ hàng
            </a>
            <a href="/checkout.php" class="py-2.5 px-4 rounded-xl bg-primary text-on-primary text-center text-sm font-semibold hover:bg-primary-container transition-colors shadow-sm">
                Thanh toán
            </a>
        </div>
    </div>
</aside>
