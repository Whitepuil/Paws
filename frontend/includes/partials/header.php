<?php
/**
 * Partial: Header / Navbar dùng chung cho trang khách hàng
 * Tự động highlight tab đúng theo trang hiện tại dựa vào $_SERVER['PHP_SELF']
 */

// Xác định trang hiện tại để highlight menu đúng
$currentPage = basename($_SERVER['PHP_SELF'] ?? '');
$isShop    = in_array($currentPage, ['products.php', 'product-detail.php', 'index.php']);
$isOrders  = in_array($currentPage, ['orders.php', 'order-success.php']);

$navActiveClass   = 'text-primary font-bold border-b-2 border-primary pb-1 text-[16px] leading-[24px]';
$navInactiveClass = 'text-on-surface-variant hover:text-primary transition-colors duration-200 text-[16px] leading-[24px]';
?>
<header class="sticky top-0 w-full z-50 bg-background/80 backdrop-blur-md transition-all duration-300 ease-in-out">
<div class="flex justify-between items-center h-20 px-4 md:px-10 max-w-[1280px] mx-auto">
<a class="text-[24px] leading-[32px] font-bold text-primary flex items-center gap-2" href="/products.php">
<span class="material-symbols-outlined" style="font-variation-settings: 'FILL' 1;">pets</span>
                Paws &amp; Petals
            </a>
<div class="hidden md:flex flex-1 max-w-md mx-8">
<div class="relative w-full">
<span class="material-symbols-outlined absolute left-3 top-1/2 -translate-y-1/2 text-on-surface-variant">search</span>
<input id="navbar-search" class="w-full pl-10 pr-4 py-2 bg-surface-container rounded-full border border-outline-variant focus:outline-none focus:border-primary focus:ring-1 focus:ring-primary transition-colors text-[14px] leading-[20px] text-on-surface placeholder:text-on-surface-variant" placeholder="Tìm kiếm sản phẩm..." type="text">
</div>
</div>
<nav class="hidden md:flex items-center gap-6">
<ul class="flex items-center gap-6">
<li><a class="<?= $isShop ? $navActiveClass : $navInactiveClass ?>" href="/products.php">Shop</a></li>
<li><a class="<?= $isOrders ? $navActiveClass : $navInactiveClass ?>" href="/orders.php">Đơn hàng</a></li>
</ul>
</nav>
<div class="flex items-center gap-4">
<a class="js-guest-only hidden md:flex items-center gap-2 text-primary hover:text-primary-container transition-colors text-[14px] leading-[16px] font-semibold tracking-[0.01em]" href="/auth.php">
<span class="material-symbols-outlined">account_circle</span><span>Đăng nhập</span>
</a>
<a class="js-user-only hidden md:flex items-center gap-2 text-primary hover:text-primary-container transition-colors text-[14px] leading-[16px] font-semibold tracking-[0.01em] cursor-pointer" onclick="Auth.logout()">
<span class="material-symbols-outlined">account_circle</span><span class="js-username">Người dùng</span>
</a>
<a href="/cart.php" class="relative text-primary hover:text-primary-container transition-colors p-2">
<span class="material-symbols-outlined">shopping_cart</span>
<span class="js-cart-count absolute top-0 right-0 bg-error text-on-error rounded-full w-4 h-4 flex items-center justify-center text-[10px] font-bold" style="display:none;">0</span>
</a>
</div>
</div>
</header>