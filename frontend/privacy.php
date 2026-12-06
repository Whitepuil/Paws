<?php require_once __DIR__ . '/config/config.php'; ?>
<!DOCTYPE html>
<html lang="vi">
<head>
<?php include __DIR__ . '/includes/partials/favicon.php'; ?>
<meta charset="utf-8"/>
<meta content="width=device-width, initial-scale=1.0" name="viewport"/>
<title>Chính sách bảo mật | Paws &amp; Petals</title>
<script src="https://cdn.tailwindcss.com?plugins=forms,container-queries"></script>
<link href="https://fonts.googleapis.com/css2?family=Be+Vietnam+Pro:wght@400;500;600;700;800&amp;display=swap" rel="stylesheet"/>
<link href="https://fonts.googleapis.com/css2?family=Material+Symbols+Outlined:wght,FILL@100..700,0..1&amp;display=swap" rel="stylesheet"/>
<script id="tailwind-config">
    tailwind.config = {
        darkMode: "class",
        theme: {
            extend: {
                "colors": {
                    "surface-container-low": "#fbf2ed", "on-tertiary-fixed-variant": "#474742", "surface-container-lowest": "#ffffff",
                    "on-surface-variant": "#54433c", "surface-container-high": "#efe6e2", "on-error-container": "#93000a",
                    "surface-variant": "#e9e1dc", "background": "#fff8f5", "surface-container": "#f5ece7",
                    "outline-variant": "#dac1b8", "on-background": "#1e1b18", "secondary": "#675d4d",
                    "error": "#ba1a1a", "on-error": "#ffffff", "primary": "#904521", "primary-container": "#af5d37",
                    "on-primary": "#ffffff", "on-surface": "#1e1b18", "surface": "#fff8f5", "outline": "#87736b"
                },
                "spacing": {"margin-mobile": "16px", "container-max": "1280px", "margin-desktop": "40px", "gutter": "24px"}
            }
        }
    }
</script>
<style>body { font-family: 'Be Vietnam Pro', sans-serif; }</style>
</head>
<body class="bg-surface text-on-surface antialiased min-h-screen flex flex-col">

<?php include __DIR__ . '/includes/partials/header.php'; ?>

<main class="flex-grow max-w-4xl w-full mx-auto px-4 md:px-10 py-12">
    <div class="mb-8">
        <a href="/auth.php" class="inline-flex items-center gap-1.5 text-sm font-medium text-primary hover:underline mb-4">
            <span class="material-symbols-outlined text-[18px]">arrow_back</span> Quay lại
        </a>
        <h1 class="text-3xl md:text-4xl font-bold text-on-surface mb-2">Chính sách bảo mật</h1>
        <p class="text-sm text-secondary">Cập nhật lần cuối: 2026 • Cam kết bảo vệ dữ liệu khách hàng tại Paws &amp; Petals</p>
    </div>

    <div class="bg-surface-container-lowest rounded-2xl border border-outline-variant/40 shadow-sm p-6 md:p-10 space-y-8 text-sm md:text-base leading-relaxed text-on-surface-variant">
        <section>
            <h2 class="text-lg font-bold text-on-surface mb-2">1. Thông tin chúng tôi thu thập</h2>
            <p>Khi bạn sử dụng <strong>Paws &amp; Petals</strong>, chúng tôi chỉ thu thập các thông tin cần thiết để cung cấp dịch vụ:</p>
            <ul class="list-disc pl-5 mt-2 space-y-1.5">
                <li><strong>Thông tin tài khoản</strong>: họ tên, tên đăng nhập, địa chỉ email (hoặc thông tin định danh cơ bản khi đăng nhập bằng Google).</li>
                <li><strong>Thông tin đơn hàng</strong>: địa chỉ giao hàng, số điện thoại người nhận và lịch sử mua sắm.</li>
            </ul>
        </section>

        <section>
            <h2 class="text-lg font-bold text-on-surface mb-2">2. Mục đích sử dụng thông tin</h2>
            <ul class="list-disc pl-5 space-y-1.5">
                <li>Xác thực đăng nhập, gửi email xác nhận tài khoản Google và gửi mã OTP khôi phục mật khẩu.</li>
                <li>Xử lý đơn hàng, giao nhận và hỗ trợ yêu cầu hủy/đổi trả.</li>
                <li>Cải thiện chất lượng sản phẩm và trải nghiệm mua sắm.</li>
            </ul>
        </section>

        <section>
            <h2 class="text-lg font-bold text-on-surface mb-2">3. Bảo mật dữ liệu</h2>
            <ul class="list-disc pl-5 space-y-1.5">
                <li>Mật khẩu và mã OTP đặt lại mật khẩu đều được mã hóa một chiều bằng thuật toán <code>bcrypt</code> trước khi lưu trữ.</li>
                <li>Mã OTP có thời hạn 5 phút và giới hạn tối đa 5 lần nhập sai để phòng chống dò mã.</li>
                <li>Mọi kết nối truy cập website đều được mã hóa qua giao thức <strong>HTTPS</strong>.</li>
            </ul>
        </section>

        <section>
            <h2 class="text-lg font-bold text-on-surface mb-2">4. Chia sẻ thông tin với bên thứ ba</h2>
            <p>Paws &amp; Petals <strong>không bán hoặc cho thuê</strong> thông tin cá nhân của bạn. Dữ liệu chỉ được chia sẻ khi thực sự cần thiết cho việc giao hàng hoặc theo yêu cầu của cơ quan pháp luật có thẩm quyền.</p>
        </section>

        <section>
            <h2 class="text-lg font-bold text-on-surface mb-2">5. Quyền của bạn</h2>
            <p>Bạn có quyền xem lại lịch sử đơn hàng, đổi mật khẩu bất cứ lúc nào và yêu cầu hỗ trợ chỉnh sửa hoặc xóa thông tin cá nhân. Xem thêm <a href="/terms.php" class="text-primary font-medium hover:underline">Điều khoản dịch vụ</a>.</p>
        </section>
    </div>
</main>

<?php include __DIR__ . '/includes/partials/footer.php'; ?>

<script src="/assets/js/app.js"></script>
</body>
</html>
