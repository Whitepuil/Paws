<?php require_once __DIR__ . '/config/config.php'; ?>
<!DOCTYPE html>
<html lang="vi">
<head>
<?php include __DIR__ . '/includes/partials/favicon.php'; ?>
<meta charset="utf-8"/>
<meta content="width=device-width, initial-scale=1.0" name="viewport"/>
<title>Điều khoản dịch vụ | Paws &amp; Petals</title>
<link rel="stylesheet" href="<?= htmlspecialchars(asset_url('/assets/css/tailwind.css')) ?>"/>
<link href="https://fonts.googleapis.com/css2?family=Be+Vietnam+Pro:wght@400;500;600;700;800&amp;display=swap" rel="stylesheet"/>
<link href="https://fonts.googleapis.com/css2?family=Material+Symbols+Outlined:wght,FILL@100..700,0..1&amp;display=swap" rel="stylesheet"/>
<style>body { font-family: 'Be Vietnam Pro', sans-serif; }</style>
</head>
<body class="bg-surface text-on-surface antialiased min-h-screen flex flex-col">

<?php include __DIR__ . '/includes/partials/header.php'; ?>

<main class="flex-grow max-w-4xl w-full mx-auto px-4 md:px-10 py-12">
    <div class="mb-8">
        <a href="/auth.php" class="inline-flex items-center gap-1.5 text-sm font-medium text-primary hover:underline mb-4">
            <span class="material-symbols-outlined text-[18px]">arrow_back</span> Quay lại
        </a>
        <h1 class="text-3xl md:text-4xl font-bold text-on-surface mb-2">Điều khoản dịch vụ</h1>
        <p class="text-sm text-secondary">Cập nhật lần cuối: 2026 • Áp dụng cho website Paws &amp; Petals</p>
    </div>

    <div class="bg-surface-container-lowest rounded-2xl border border-outline-variant/40 shadow-sm p-6 md:p-10 space-y-8 text-sm md:text-base leading-relaxed text-on-surface-variant">
        <section>
            <h2 class="text-lg font-bold text-on-surface mb-2">1. Chấp nhận điều khoản</h2>
            <p>Khi truy cập, đăng ký tài khoản hoặc đặt hàng tại <strong>Paws &amp; Petals</strong>, bạn xác nhận đã đọc, hiểu và đồng ý tuân thủ các điều khoản dịch vụ được nêu trong tài liệu này.</p>
        </section>

        <section>
            <h2 class="text-lg font-bold text-on-surface mb-2">2. Tài khoản người dùng</h2>
            <ul class="list-disc pl-5 space-y-1.5">
                <li>Bạn chịu trách nhiệm cung cấp thông tin chính xác (họ tên, email, địa chỉ nhận hàng và số điện thoại) khi đăng ký và đặt hàng.</li>
                <li>Bạn có trách nhiệm bảo mật mật khẩu, mã OTP và không chia sẻ tài khoản cho bên thứ ba.</li>
                <li>Paws &amp; Petals có quyền tạm khóa hoặc từ chối phục vụ các tài khoản có dấu hiệu gian lận hoặc lạm dụng hệ thống.</li>
            </ul>
        </section>

        <section>
            <h2 class="text-lg font-bold text-on-surface mb-2">3. Đặt hàng, giá cả &amp; thanh toán</h2>
            <ul class="list-disc pl-5 space-y-1.5">
                <li>Giá sản phẩm được niêm yết bằng Việt Nam Đồng (VNĐ) và khóa tại thời điểm bạn xác nhận đặt hàng.</li>
                <li>Hiện tại hệ thống hỗ trợ hình thức <strong>Thanh toán khi nhận hàng (COD)</strong>.</li>
                <li>Đơn hàng có thể gửi yêu cầu hủy khi đang ở trạng thái <em>Đang xử lý</em>; khi quản trị viên duyệt hủy, tồn kho sẽ được hoàn lại tự động.</li>
            </ul>
        </section>

        <section>
            <h2 class="text-lg font-bold text-on-surface mb-2">4. Giao hàng &amp; đổi trả</h2>
            <p>Thời gian giao hàng dự kiến từ 2–3 ngày làm việc tùy khu vực. Sản phẩm còn nguyên tem, bao bì và chưa qua sử dụng được hỗ trợ đổi trả trong vòng <strong>7 ngày</strong> kể từ ngày nhận hàng nếu phát sinh lỗi từ nhà sản xuất hoặc vận chuyển.</p>
        </section>

        <section>
            <h2 class="text-lg font-bold text-on-surface mb-2">5. Liên hệ hỗ trợ</h2>
            <p>Nếu bạn có câu hỏi liên quan đến điều khoản dịch vụ hoặc đơn hàng, vui lòng liên hệ đội ngũ chăm sóc khách hàng của <strong>Paws &amp; Petals</strong> hoặc tham khảo thêm <a href="/privacy.php" class="text-primary font-medium hover:underline">Chính sách bảo mật</a>.</p>
        </section>
    </div>
</main>

<?php include __DIR__ . '/includes/partials/footer.php'; ?>

<script src="<?= htmlspecialchars(asset_url('/assets/js/app.js')) ?>"></script>
</body>
</html>
