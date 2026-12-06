<?php
require_once __DIR__ . '/../config/config.php';
$currentUser = getCurrentUser();
if ($currentUser && ($currentUser['role'] ?? '') === 'admin') {
    header('Location: /admin/dashboard.php');
    exit;
}
?>
<!DOCTYPE html>
<html lang="vi">
<head>
<?php include __DIR__ . '/../includes/partials/favicon.php'; ?>
<meta charset="utf-8">
<meta content="width=device-width, initial-scale=1.0" name="viewport">
<title>Đăng nhập Admin | Paws &amp; Petals</title>
<link rel="stylesheet" href="<?= htmlspecialchars(asset_url('/assets/css/tailwind.css')) ?>"/>
<link href="https://fonts.googleapis.com/css2?family=Be+Vietnam+Pro:wght@400;500;600;700;800&amp;display=swap" rel="stylesheet">
<link href="https://fonts.googleapis.com/css2?family=Material+Symbols+Outlined:wght,FILL@100..700,0..1&amp;display=swap" rel="stylesheet">
<style>
    body { font-family: 'Be Vietnam Pro', sans-serif; background: linear-gradient(135deg, #111827 0%, #1f2937 100%); }
    .material-symbols-outlined { vertical-align: middle; }
    .error-text { color: #fca5a5; font-size: 13px; margin-top: 8px; display: none; }
</style>
</head>
<body class="min-h-screen flex items-center justify-center px-4">
<div class="w-full max-w-md">
<div class="bg-gray-900 rounded-2xl shadow-2xl p-10 border border-gray-800">
<div class="flex flex-col items-center mb-8">
<div class="w-16 h-16 rounded-2xl bg-blue-600/20 flex items-center justify-center mb-4 border border-blue-600/30">
<span class="material-symbols-outlined text-blue-500" style="font-size: 32px;">admin_panel_settings</span>
</div>
<h1 class="text-2xl font-bold text-white">Paws &amp; Petals Admin</h1>
<p class="text-gray-400 text-sm mt-1">Đăng nhập để quản trị hệ thống</p>
</div>

<form id="admin-login-form" class="space-y-5">
<div>
<label class="block text-sm font-medium text-gray-300 mb-2">Tên đăng nhập</label>
<input id="admin-username" type="text" required class="w-full h-12 px-4 rounded-xl bg-gray-800 border border-gray-700 text-white focus:outline-none focus:ring-2 focus:ring-blue-500 placeholder:text-gray-500" placeholder="admin">
</div>
<div>
<label class="block text-sm font-medium text-gray-300 mb-2">Mật khẩu</label>
<input id="admin-password" type="password" required class="w-full h-12 px-4 rounded-xl bg-gray-800 border border-gray-700 text-white focus:outline-none focus:ring-2 focus:ring-blue-500 placeholder:text-gray-500" placeholder="••••••••">
</div>
<p class="error-text" id="admin-login-error"></p>
<button type="submit" id="admin-login-btn" class="w-full h-12 bg-blue-600 hover:bg-blue-700 text-white rounded-xl font-semibold transition-all active:scale-95">
    Đăng nhập
</button>
</form>

<p class="text-center text-gray-500 text-xs mt-8">
    <a href="/products.php" class="hover:text-gray-300 transition-colors">← Quay lại trang khách hàng</a>
</p>
</div>
</div>

<script src="<?= htmlspecialchars(asset_url('/assets/js/app.js')) ?>"></script>
<script>
    document.getElementById('admin-login-form').addEventListener('submit', async (e) => {
        e.preventDefault();
        const btn = document.getElementById('admin-login-btn');
        const errorEl = document.getElementById('admin-login-error');
        errorEl.style.display = 'none';

        const username = document.getElementById('admin-username').value.trim();
        const password = document.getElementById('admin-password').value;

        btn.disabled = true;
        btn.textContent = 'Đang đăng nhập...';

        const res = await apiRequest('/auth/login', {
            method: 'POST',
            body: JSON.stringify({ username, password }),
        });

        btn.disabled = false;
        btn.textContent = 'Đăng nhập';

        if (!res.success) {
            errorEl.textContent = res.message || 'Đăng nhập thất bại.';
            errorEl.style.display = 'block';
            const pwInput = document.getElementById('admin-password');
            if (pwInput) {
                pwInput.value = '';
                pwInput.focus();
            }
            return;
        }

        if (res.data.user.role !== 'admin') {
            await fetch('/api/auth/logout', {
                method: 'POST',
                credentials: 'same-origin',
                headers: { 'X-Requested-With': 'fetch' },
            }).catch(() => {});
            errorEl.textContent = 'Tài khoản này không có quyền Admin.';
            errorEl.style.display = 'block';
            return;
        }

        window.location.href = '/admin/dashboard.php';
    });
</script>
</body>
</html>
