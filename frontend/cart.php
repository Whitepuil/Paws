<?php require_once __DIR__ . '/config/config.php'; requireAuthPage(); ?>
<!DOCTYPE html>
<html lang="vi">
<head>
<?php include __DIR__ . '/includes/partials/favicon.php'; ?>
<meta charset="utf-8">
<meta content="width=device-width, initial-scale=1.0" name="viewport">
<title>Giỏ hàng | Paws &amp; Petals</title>
<link rel="stylesheet" href="<?= htmlspecialchars(asset_url('/assets/css/tailwind.css')) ?>"/>
<link href="https://fonts.googleapis.com/css2?family=Be+Vietnam+Pro:wght@400;500;600;700;800&amp;display=swap" rel="stylesheet">
<link href="https://fonts.googleapis.com/css2?family=Material+Symbols+Outlined:wght,FILL@100..700,0..1&amp;display=swap" rel="stylesheet">
<style>
        body { font-family: 'Be Vietnam Pro', sans-serif; }
        .material-symbols-outlined { font-variation-settings: 'FILL' 0, 'wght' 400, 'GRAD' 0, 'opsz' 24; }
        .cart-item:last-child { border-bottom: none; }
        .shadow-sm-custom { box-shadow: 0 1px 3px 0 rgba(0, 0, 0, 0.04); }
    </style>
</head>
<body class="bg-[#f9fafb] text-on-surface min-h-screen flex flex-col">

<?php include __DIR__ . '/includes/partials/header.php'; ?>

<main class="flex-grow max-w-7xl mx-auto px-4 py-12 w-full">
<div class="mb-10">
<h1 class="text-3xl font-bold text-on-background flex items-baseline gap-3">
    Giỏ hàng của bạn
    <span id="cart-item-count" class="text-lg font-normal text-gray-400">0 sản phẩm</span>
</h1>
</div>

<div id="cart-loading" class="text-center py-20 text-gray-400">Đang tải giỏ hàng...</div>
<div id="cart-empty" class="hidden text-center py-20">
<span class="material-symbols-outlined text-6xl text-gray-300">shopping_cart</span>
<p class="text-gray-500 mt-4 mb-6">Giỏ hàng của bạn đang trống.</p>
<a href="/products.php" class="inline-block px-6 py-3 bg-primary text-white rounded-xl font-semibold hover:bg-primary-container transition-all">Tiếp tục mua sắm</a>
</div>

<div id="cart-content" class="hidden grid lg:grid-cols-12 gap-8">
<div class="lg:col-span-8">
<div class="bg-white rounded-2xl p-6 shadow-sm-custom border border-gray-100" id="cart-items-container">
</div>
</div>

<div class="lg:col-span-4">
<div class="sticky top-28 bg-white rounded-2xl p-8 shadow-sm-custom border border-gray-100">
<h2 class="text-xl font-bold text-on-background mb-8">Tóm tắt đơn hàng</h2>
<div class="space-y-4 mb-8">
<div class="flex justify-between text-on-surface-variant font-body-md">
<span>Tạm tính</span>
<span id="cart-subtotal">0đ</span>
</div>
<div class="flex justify-between text-on-surface-variant font-body-md">
<span>Phí vận chuyển</span>
<span class="text-green-600 font-medium">Miễn phí</span>
</div>
</div>
<div class="pt-6 border-t border-gray-100 mb-8">
<div class="flex justify-between items-center">
<span class="font-bold text-lg text-on-background">Tổng cộng</span>
<span id="cart-total" class="text-blue-600 font-extrabold text-2xl">0đ</span>
</div>
</div>
<button onclick="window.location.href='/checkout.php'" class="w-full bg-blue-600 text-white font-bold py-4 rounded-xl shadow-lg shadow-blue-200 hover:bg-blue-700 transition-all duration-300 transform hover:-translate-y-0.5 active:translate-y-0 mb-6">
    Tiến hành đặt hàng
</button>
<div class="text-center">
<a class="text-on-surface-variant hover:text-primary transition-colors text-sm font-semibold underline underline-offset-4" href="/products.php">Tiếp tục mua sắm</a>
</div>
<div class="mt-8 pt-8 border-t border-gray-50 flex items-center justify-center gap-4 text-gray-400">
<span class="material-symbols-outlined text-3xl">verified_user</span>
<p class="text-xs">Thanh toán an toàn &amp; bảo mật 100% (giả lập)</p>
</div>
</div>
</div>
</div>
</main>

<?php include __DIR__ . '/includes/partials/footer.php'; ?>

<script src="<?= htmlspecialchars(asset_url('/assets/js/app.js')) ?>"></script>
<script>
    if (!Auth.isLoggedIn()) {
        window.location.href = '/auth.php';
    }

    function renderCartItem(item) {
        const stock = Number(item.stockQuantity ?? 0);
        const overStock = item.quantity > stock;
        const atMax = item.quantity >= stock;
        return `
        <div class="cart-item flex flex-col sm:flex-row items-center gap-6 py-6 border-b border-gray-100" data-cart-item-id="${item.cartItemId}">
            <img alt="${item.name}" class="w-32 h-32 object-cover rounded-xl shrink-0 bg-gray-50" src="${item.imageUrl || 'https://placehold.co/200x200?text=No+Image'}">
            <div class="flex-grow w-full">
                <div class="flex justify-between items-start mb-2">
                    <h3 class="font-bold text-lg text-on-background">${item.name}</h3>
                    <button onclick="removeItem(${item.cartItemId})" class="text-gray-400 hover:text-error transition-colors">
                        <span class="material-symbols-outlined text-xl">delete</span>
                    </button>
                </div>
                <p class="text-gray-500 text-sm mb-1">${formatCurrency(item.price)} / sản phẩm</p>
                <p class="text-xs mb-3 ${overStock ? 'text-red-600 font-semibold' : 'text-gray-400'}">
                    ${overStock ? `Vượt quá tồn kho! Kho chỉ còn ${stock} sản phẩm — vui lòng giảm số lượng.` : `Còn ${stock} sản phẩm trong kho`}
                </p>
                <div class="flex justify-between items-center">
                    <div class="flex items-center bg-gray-50 rounded-full px-2 py-1">
                        <button onclick="changeQuantity(${item.cartItemId}, ${item.quantity - 1}, ${stock})" class="w-8 h-8 flex items-center justify-center hover:bg-gray-200 rounded-full transition-colors">-</button>
                        <span class="w-8 text-center font-semibold ${overStock ? 'text-red-600' : ''}">${item.quantity}</span>
                        <button onclick="changeQuantity(${item.cartItemId}, ${item.quantity + 1}, ${stock})" ${atMax ? 'disabled' : ''} class="w-8 h-8 flex items-center justify-center hover:bg-gray-200 rounded-full transition-colors disabled:opacity-35 disabled:cursor-not-allowed">+</button>
                    </div>
                    <span class="text-blue-600 font-bold text-xl">${formatCurrency(item.subTotal)}</span>
                </div>
            </div>
        </div>`;
    }

    async function loadCart() {
        const res = await apiRequest('/cart');
        document.getElementById('cart-loading').classList.add('hidden');

        if (!res.success) {
            showToast(res.message || 'Không thể tải giỏ hàng.', 'error');
            return;
        }

        const cart = res.data;
        document.getElementById('cart-item-count').textContent = `${cart.itemCount} sản phẩm`;

        if (cart.items.length === 0) {
            document.getElementById('cart-empty').classList.remove('hidden');
            document.getElementById('cart-content').classList.add('hidden');
            return;
        }

        document.getElementById('cart-content').classList.remove('hidden');
        document.getElementById('cart-empty').classList.add('hidden');

        document.getElementById('cart-items-container').innerHTML = cart.items.map(renderCartItem).join('');
        document.getElementById('cart-subtotal').textContent = formatCurrency(cart.totalPrice);
        document.getElementById('cart-total').textContent = formatCurrency(cart.totalPrice);

        const hasOverStock = cart.items.some(i => i.quantity > Number(i.stockQuantity ?? 0));
        const checkoutLink = document.querySelector('a[href="/checkout.php"]');
        if (checkoutLink) {
            if (hasOverStock) {
                checkoutLink.classList.add('opacity-50', 'pointer-events-none');
            } else {
                checkoutLink.classList.remove('opacity-50', 'pointer-events-none');
            }
        }
    }

    async function changeQuantity(cartItemId, newQty, maxStock) {
        if (newQty < 1) {
            return removeItem(cartItemId);
        }
        if (typeof maxStock === 'number' && newQty > maxStock) {
            showToast(`Chỉ còn tối đa ${maxStock} sản phẩm trong kho.`, 'error');
            return;
        }
        const res = await apiRequest(`/cart/items/${cartItemId}`, {
            method: 'PUT',
            body: JSON.stringify({ quantity: newQty }),
        });
        if (!res.success) {
            showToast(res.message || 'Có lỗi xảy ra.', 'error');
            return;
        }
        loadCart();
        refreshNavbar();
    }

    async function removeItem(cartItemId) {
        const res = await apiRequest(`/cart/items/${cartItemId}`, { method: 'DELETE' });
        if (!res.success) {
            showToast(res.message || 'Có lỗi xảy ra.', 'error');
            return;
        }
        showToast('Đã xóa sản phẩm khỏi giỏ hàng.');
        loadCart();
        refreshNavbar();
    }

    loadCart();
</script>
</body>
</html>
