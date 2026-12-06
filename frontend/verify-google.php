<?php
require_once __DIR__ . '/config/config.php';
require_once __DIR__ . '/includes/models/User.php';

$token = trim($_GET['token'] ?? '');
$userModel = new User();
$result = $userModel->verifyGoogleToken($token);
if (!empty($result['success']) && !empty($result['token'])) {
    setAuthCookie($result['token']);
}
?>
<!DOCTYPE html>
<html lang="vi">
<head>
<?php include __DIR__ . '/includes/partials/favicon.php'; ?>
<meta charset="utf-8"/>
<meta content="width=device-width, initial-scale=1.0" name="viewport"/>
<title>Xác nhận tài khoản - Paws &amp; Petals</title>
<link rel="stylesheet" href="<?= htmlspecialchars(asset_url('/assets/css/tailwind.css')) ?>"/>
<link href="https://fonts.googleapis.com/css2?family=Be+Vietnam+Pro:wght@400;500;600;700;800&amp;display=swap" rel="stylesheet"/>
</head>
<body class="min-h-screen bg-[#faf6f2] flex items-center justify-center p-6 font-['Be_Vietnam_Pro',sans-serif]">
<div class="max-w-md w-full bg-white rounded-2xl shadow-lg border border-[#e7ded6] p-8 text-center">
<?php if ($result['success']): ?>
    <div class="w-14 h-14 mx-auto mb-4 rounded-full bg-green-100 text-green-700 flex items-center justify-center text-2xl font-bold">✓</div>
    <h1 class="text-xl font-bold text-[#2b211c] mb-2">Xác nhận thành công!</h1>
    <p class="text-sm text-[#6b5b52] mb-6">Tài khoản của bạn đã được kích hoạt. Đang chuyển bạn vào cửa hàng...</p>
    <a href="/products.php" class="inline-block px-6 py-3 rounded-xl bg-[#8b4513] text-white text-sm font-semibold hover:opacity-90">Vào Shop ngay</a>
<?php else: ?>
    <div class="w-14 h-14 mx-auto mb-4 rounded-full bg-red-100 text-red-700 flex items-center justify-center text-2xl font-bold">!</div>
    <h1 class="text-xl font-bold text-[#2b211c] mb-2">Xác nhận không thành công</h1>
    <p class="text-sm text-red-600 mb-6"><?= htmlspecialchars($result['message']) ?></p>
    <a href="/auth.php" class="inline-block px-6 py-3 rounded-xl bg-[#8b4513] text-white text-sm font-semibold hover:opacity-90">Quay lại trang đăng nhập</a>
<?php endif; ?>
</div>
<script src="<?= htmlspecialchars(asset_url('/assets/js/app.js')) ?>"></script>
<?php if ($result['success']): ?>
<script>
    setTimeout(() => {
        window.location.href = '/products.php';
    }, 1000);
</script>
<?php endif; ?>
</body>
</html>
