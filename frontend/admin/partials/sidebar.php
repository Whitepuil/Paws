<?php
/**
 * Partial: Sidebar Admin
 * Biến: $activeMenu = 'dashboard' | 'products' | 'customers' | 'orders' | 'cancel'
 */
$activeMenu = $activeMenu ?? '';
$currentAdminUser = function_exists('getCurrentUser') ? getCurrentUser() : null;
?>
<script>window.__PAWS_USER__ = <?= json_encode($currentAdminUser, JSON_UNESCAPED_UNICODE) ?>;</script>
<aside class="w-64 h-screen sticky top-0 bg-gray-900 text-white flex flex-col p-6 z-50">
<div class="mb-10 flex items-center gap-3">
<span class="material-symbols-outlined text-blue-400 text-3xl" style="font-variation-settings: 'FILL' 1;">pets</span>
<span class="font-extrabold tracking-tight text-lg">Paws &amp; Petals Admin</span>
</div>
<nav class="flex-1 space-y-2">
<a class="flex items-center gap-3 px-4 py-3 rounded-xl transition-all duration-200 <?= $activeMenu === 'dashboard' ? 'bg-blue-600 text-white' : 'text-gray-400 hover:text-white hover:bg-gray-800' ?>" href="/admin/dashboard.php">
<span class="material-symbols-outlined">dashboard</span>
<span class="text-sm font-semibold">Tổng quan</span>
</a>
<a class="flex items-center gap-3 px-4 py-3 rounded-xl transition-all duration-200 <?= $activeMenu === 'products' ? 'bg-blue-600 text-white' : 'text-gray-400 hover:text-white hover:bg-gray-800' ?>" href="/admin/products.php">
<span class="material-symbols-outlined">inventory_2</span>
<span class="text-sm font-semibold">Sản phẩm</span>
</a>
<a class="flex items-center gap-3 px-4 py-3 rounded-xl transition-all duration-200 <?= $activeMenu === 'orders' ? 'bg-blue-600 text-white' : 'text-gray-400 hover:text-white hover:bg-gray-800' ?>" href="/admin/orders.php">
<span class="material-symbols-outlined">shopping_bag</span>
<span class="text-sm font-semibold">Đơn hàng</span>
</a>
<a class="flex items-center gap-3 px-4 py-3 rounded-xl transition-all duration-200 <?= $activeMenu === 'customers' ? 'bg-blue-600 text-white' : 'text-gray-400 hover:text-white hover:bg-gray-800' ?>" href="/admin/users.php">
<span class="material-symbols-outlined">group</span>
<span class="text-sm font-semibold">Khách hàng</span>
</a>
<a class="flex items-center gap-3 px-4 py-3 rounded-xl transition-all duration-200 <?= $activeMenu === 'cancel' ? 'bg-blue-600 text-white' : 'text-gray-400 hover:text-white hover:bg-gray-800' ?>" href="/admin/cancel_requests.php">
<span class="material-symbols-outlined">cancel</span>
<span class="text-sm font-semibold">Yêu cầu huỷ đơn</span>
</a>
</nav>
<div class="mt-auto border-t border-gray-800 pt-6">
<button class="js-admin-logout flex items-center gap-3 px-4 py-3 text-gray-400 hover:text-red-400 w-full transition-all duration-200">
<span class="material-symbols-outlined">logout</span>
<span class="text-sm font-semibold">Đăng xuất</span>
</button>
</div>
</aside>
