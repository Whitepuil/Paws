<?php require_once __DIR__ . '/config/config.php'; ?>
<!DOCTYPE html>
<html lang="vi">
<head>
<?php include __DIR__ . '/includes/partials/favicon.php'; ?>
<meta charset="utf-8">
<meta content="width=device-width, initial-scale=1.0" name="viewport">
<title>Thanh toán an toàn | Paws &amp; Petals</title>
<script src="https://cdn.tailwindcss.com?plugins=forms,container-queries"></script>
<link href="https://fonts.googleapis.com/css2?family=Be+Vietnam+Pro:wght@400;500;600;700;800&amp;family=Material+Symbols+Outlined:wght,FILL@100..700,0..1&amp;display=swap" rel="stylesheet">
<script id="tailwind-config">
        tailwind.config = { darkMode: "class", theme: { extend: {
            "colors": {
                "surface-container": "#f5ece7","on-secondary-fixed": "#221a0e","primary": "#904521",
                "on-error-container": "#93000a","secondary": "#675d4d","surface-dim": "#e1d8d4",
                "on-primary-fixed": "#360f00","on-primary-fixed-variant": "#77320f","primary-container": "#af5d37",
                "outline-variant": "#dac1b8","tertiary-fixed": "#e5e2db","on-surface-variant": "#54433c",
                "surface-container-lowest": "#ffffff","secondary-fixed": "#f0e0cc","on-tertiary-container": "#fdfaf3",
                "on-secondary-container": "#6e6353","primary-fixed-dim": "#ffb596","inverse-primary": "#ffb596",
                "tertiary-container": "#74736e","inverse-on-surface": "#f8efea","on-secondary-fixed-variant": "#4f4537",
                "outline": "#87736b","tertiary-fixed-dim": "#c9c6c0","on-primary": "#ffffff","primary-fixed": "#ffdbcd",
                "on-primary-container": "#fff9f8","surface": "#fff8f5","on-tertiary-fixed": "#1c1c18",
                "background": "#fff8f5","surface-container-high": "#efe6e2","on-tertiary-fixed-variant": "#474742",
                "on-tertiary": "#ffffff","surface-container-low": "#fbf2ed","on-secondary": "#ffffff",
                "surface-variant": "#e9e1dc","surface-bright": "#fff8f5","on-surface": "#1e1b18","on-error": "#ffffff",
                "surface-tint": "#954925","secondary-fixed-dim": "#d3c4b1","error-container": "#ffdad6",
                "surface-container-highest": "#e9e1dc","error": "#ba1a1a","tertiary": "#5c5b56",
                "secondary-container": "#f0e0cc","on-background": "#1e1b18","inverse-surface": "#34302c"
            },
            "borderRadius": {"DEFAULT": "0.25rem","lg": "0.5rem","xl": "0.75rem","2xl": "1rem","full": "9999px"}
        }}}
    </script>
<style>
        body { font-family: 'Be Vietnam Pro', sans-serif; }
        .material-symbols-outlined { font-variation-settings: 'FILL' 0, 'wght' 400, 'GRAD' 0, 'opsz' 24; }
        .active-payment-card { border-color: #2563eb !important; background-color: #eff6ff !important; }
        .error-text { color: #ba1a1a; font-size: 13px; margin-top: 4px; display: none; }
        #checkout-form input:focus, #checkout-form select:focus { outline: none !important; border-color: #904521 !important; box-shadow: 0 0 0 3px rgba(144, 69, 33, 0.12) !important; --tw-ring-color: transparent !important; }
        .input-error, .input-error:focus { border-color: #dc2626 !important; box-shadow: 0 0 0 3px rgba(220, 38, 38, 0.14) !important; --tw-ring-color: transparent !important; }
        .field-error { color: #dc2626; font-size: 12px; margin-top: 5px; display: none; }
        select:disabled { background-color: #f3f4f6; cursor: not-allowed; color: #9ca3af; }
</style>
</head>
<body class="bg-gray-50 text-on-surface font-body-md">

<?php include __DIR__ . '/includes/partials/header.php'; ?>

<main class="max-w-7xl mx-auto px-4 py-12">
<h1 class="font-headline-lg text-headline-lg text-on-surface mb-10">Thanh toán an toàn</h1>
<div class="grid grid-cols-1 lg:grid-cols-[1fr_380px] gap-10">

<div class="space-y-8">
<section class="bg-white rounded-2xl shadow-sm p-8 border border-gray-100">
<div class="flex items-center gap-3 mb-8">
<span class="material-symbols-outlined text-primary" style="font-variation-settings: 'FILL' 1;">location_on</span>
<h2 class="text-xl font-bold text-on-surface">1. Thông tin người nhận</h2>
</div>
<form id="checkout-form" class="space-y-6" novalidate>
<div class="grid grid-cols-1 gap-6">
<div>
<label class="block text-label-md text-on-surface-variant mb-2">Họ và tên</label>
<input id="recipient-name" class="w-full border-gray-200 p-3 rounded-xl outline-none transition-all border" placeholder="Nhập đầy đủ họ và tên" type="text">
<p class="field-error" id="name-error">Vui lòng nhập họ và tên người nhận.</p>
</div>
</div>

<div class="grid grid-cols-1 md:grid-cols-2 gap-6">
<div>
<label class="block text-label-md text-on-surface-variant mb-2">
    Số điện thoại <span class="text-error text-xs font-normal">(bắt đầu 0, đủ 10 số)</span>
</label>
<input
    id="customer-phone"
    class="w-full border-gray-200 p-3 rounded-xl focus:ring-primary focus:border-primary outline-none transition-all border"
    placeholder="0912345678"
    type="tel"
    required
    pattern="0[0-9]{9}"
    maxlength="10"
    inputmode="numeric"
    title="Số điện thoại phải bắt đầu bằng 0 và đủ 10 chữ số">
<p class="field-error" id="phone-error">Số điện thoại phải bắt đầu bằng 0 và đủ 10 chữ số.</p>
</div>
<div>
<label class="block text-label-md text-on-surface-variant mb-2">
    Email <span class="text-gray-400 text-xs font-normal">(không bắt buộc)</span>
</label>
<input
    id="customer-email"
    class="w-full border-gray-200 p-3 rounded-xl focus:ring-primary focus:border-primary outline-none transition-all border"
    placeholder="abc@def.xyz"
    type="email"
    maxlength="100"
    title="Vui lòng nhập đúng định dạng email, ví dụ: abc@def.xyz">
<p class="field-error" id="email-error">Email không đúng định dạng (ví dụ: abc@def.xyz).</p>
</div>
</div>

<div>
<label class="block text-label-md text-on-surface-variant mb-2">Địa chỉ cụ thể</label>
<input id="address-detail" class="w-full border-gray-200 p-3 rounded-xl outline-none transition-all border" placeholder="Số nhà, tên đường, phường/xã..." type="text">
<p class="field-error" id="address-detail-error">Vui lòng nhập địa chỉ cụ thể.</p>
</div>

<div class="grid grid-cols-1 md:grid-cols-2 gap-6">
<div>
<label class="block text-label-md text-on-surface-variant mb-2">Tỉnh / Thành phố</label>
<select id="address-city" class="w-full border-gray-200 p-3 rounded-xl outline-none bg-white transition-all border" onchange="onProvinceChange()">
<option value="">-- Chọn Tỉnh / Thành phố --</option>
</select>
<p class="field-error" id="city-error">Vui lòng chọn Tỉnh / Thành phố.</p>
</div>
<div>
<label class="block text-label-md text-on-surface-variant mb-2">Quận / Huyện</label>
<select id="address-district" class="w-full border-gray-200 p-3 rounded-xl outline-none bg-white transition-all border" disabled>
<option value="">-- Chọn Tỉnh/TP trước --</option>
</select>
<p class="field-error" id="district-error">Vui lòng chọn Quận / Huyện.</p>
</div>
</div>

<p class="error-text" id="checkout-error"></p>
</form>
</section>

<section class="bg-white rounded-2xl shadow-sm p-8 border border-gray-100">
<div class="flex items-center gap-3 mb-8">
<span class="material-symbols-outlined text-primary" style="font-variation-settings: 'FILL' 1;">credit_card</span>
<h2 class="text-xl font-bold text-on-surface">2. Phương thức thanh toán</h2>
</div>
<div class="grid grid-cols-1 md:grid-cols-2 gap-4">
<label class="relative flex items-center p-4 border border-gray-200 rounded-xl cursor-pointer hover:border-blue-200 transition-all group active-payment-card" id="payment-cod">
<input checked class="w-4 h-4 text-blue-600 focus:ring-blue-500 border-gray-300" name="payment" type="radio">
<div class="ml-4 flex items-center gap-3">
<span class="material-symbols-outlined text-gray-500">payments</span>
<span class="font-medium text-on-surface">Thanh toán khi nhận hàng (COD)</span>
</div>
</label>
<label class="relative flex items-center p-4 border border-gray-200 rounded-xl opacity-50 cursor-not-allowed" id="payment-card">
<input class="w-4 h-4 text-blue-600 border-gray-300" name="payment" type="radio" disabled>
<div class="ml-4 flex items-center gap-3">
<span class="material-symbols-outlined text-gray-500">credit_card</span>
<span class="font-medium text-on-surface">Thẻ tín dụng (sắp ra mắt)</span>
</div>
</label>
</div>
</section>
</div>

<aside class="relative">
<div class="sticky top-24 space-y-6">
<div class="bg-white rounded-2xl shadow-sm border border-gray-100 p-8">
<div class="flex justify-between items-center mb-6">
<h2 class="text-lg font-bold text-on-surface">Đơn hàng của bạn</h2>
<a class="text-primary text-label-md font-bold hover:underline" href="/cart.php">Sửa</a>
</div>
<div id="checkout-items" class="space-y-4 mb-8">
<p class="text-gray-400 text-sm">Đang tải...</p>
</div>
<div class="border-t border-gray-100 pt-6 space-y-3">
<div class="flex justify-between text-body-md text-on-surface-variant">
<span>Tạm tính</span>
<span id="checkout-subtotal">0đ</span>
</div>
<div class="flex justify-between text-body-md text-on-surface-variant">
<span>Phí vận chuyển</span>
<span class="text-green-600 font-medium">Miễn phí</span>
</div>
<div class="flex justify-between pt-4 border-t border-gray-100 mt-2">
<span class="text-lg font-bold text-on-surface">Tổng cộng</span>
<span id="checkout-total" class="text-2xl font-bold text-blue-600">0đ</span>
</div>
</div>
<button id="confirm-order-btn" onclick="submitOrder()" class="w-full mt-8 bg-primary text-white rounded-xl py-4 font-bold flex items-center justify-center gap-2 hover:opacity-90 hover:-translate-y-1 hover:shadow-md transition-all active:scale-95">
<span class="material-symbols-outlined text-[20px]" style="font-variation-settings: 'FILL' 1;">lock</span>
    Xác nhận đặt hàng
</button>
<div class="mt-6 flex flex-col items-center gap-3">
<p class="text-[11px] text-on-surface-variant text-center leading-tight">
    Đây là quy trình thanh toán giả lập (COD).<br>Không có giao dịch tài chính thực sự.
</p>
</div>
</div>
</div>
</aside>
</div>
</main>

<?php include __DIR__ . '/includes/partials/footer.php'; ?>

<script src="/assets/js/app.js"></script>
<script>
if (!Auth.isLoggedIn()) {
    window.location.href = '/auth.php';
}

// ============================================================
// DỮ LIỆU 63 TỈNH THÀNH VÀ QUẬN/HUYỆN
// ============================================================
const PROVINCE_DATA = {
    "An Giang": ["Huyện An Phú","Huyện Châu Phú","Huyện Châu Thành","Huyện Chợ Mới","Huyện Phú Tân","Huyện Thoại Sơn","Huyện Tịnh Biên","Huyện Tri Tôn","TX. Tân Châu","TP. Long Xuyên","TP. Châu Đốc"],
    "Bà Rịa - Vũng Tàu": ["Huyện Châu Đức","Huyện Côn Đảo","Huyện Đất Đỏ","Huyện Long Điền","Huyện Tân Thành","Huyện Xuyên Mộc","TX. Phú Mỹ","TP. Bà Rịa","TP. Vũng Tàu"],
    "Bạc Liêu": ["Huyện Đông Hải","Huyện Hòa Bình","Huyện Hồng Dân","Huyện Phước Long","Huyện Vĩnh Lợi","TX. Giá Rai","TP. Bạc Liêu"],
    "Bắc Giang": ["Huyện Hiệp Hòa","Huyện Lạng Giang","Huyện Lục Nam","Huyện Lục Ngạn","Huyện Sơn Động","Huyện Tân Yên","Huyện Việt Yên","Huyện Yên Dũng","Huyện Yên Thế","TP. Bắc Giang"],
    "Bắc Kạn": ["Huyện Ba Bể","Huyện Bạch Thông","Huyện Chợ Đồn","Huyện Chợ Mới","Huyện Na Rì","Huyện Ngân Sơn","Huyện Pác Nặm","TP. Bắc Kạn"],
    "Bắc Ninh": ["Huyện Gia Bình","Huyện Lương Tài","Huyện Quế Võ","Huyện Tiên Du","Huyện Thuận Thành","Huyện Yên Phong","TX. Từ Sơn","TP. Bắc Ninh"],
    "Bến Tre": ["Huyện Ba Tri","Huyện Bình Đại","Huyện Châu Thành","Huyện Chợ Lách","Huyện Giồng Trôm","Huyện Mỏ Cày Bắc","Huyện Mỏ Cày Nam","Huyện Thạnh Phú","TP. Bến Tre"],
    "Bình Dương": ["Huyện Bắc Tân Uyên","Huyện Bàu Bàng","Huyện Dầu Tiếng","Huyện Phú Giáo","TX. Bến Cát","TX. Dĩ An","TX. Tân Uyên","TX. Thuận An","TP. Thủ Dầu Một","TP. Thủ Đức (Bình Dương)"],
    "Bình Định": ["Huyện An Lão","Huyện Hoài Ân","Huyện Hoài Nhơn","Huyện Phù Cát","Huyện Phù Mỹ","Huyện Tây Sơn","Huyện Tuy Phước","Huyện Vân Canh","Huyện Vĩnh Thạnh","TX. An Nhơn","TP. Quy Nhơn"],
    "Bình Phước": ["Huyện Bù Đăng","Huyện Bù Đốp","Huyện Bù Gia Mập","Huyện Chơn Thành","Huyện Đồng Phú","Huyện Hớn Quản","Huyện Lộc Ninh","Huyện Phú Riềng","TX. Bình Long","TX. Phước Long","TP. Đồng Xoài"],
    "Bình Thuận": ["Huyện Bắc Bình","Huyện Đức Linh","Huyện Hàm Tân","Huyện Hàm Thuận Bắc","Huyện Hàm Thuận Nam","Huyện Phú Quí","Huyện Tánh Linh","Huyện Tuy Phong","TX. La Gi","TP. Phan Thiết"],
    "Cà Mau": ["Huyện Cái Nước","Huyện Đầm Dơi","Huyện Năm Căn","Huyện Ngọc Hiển","Huyện Phú Tân","Huyện Thới Bình","Huyện Trần Văn Thời","Huyện U Minh","TP. Cà Mau"],
    "Cao Bằng": ["Huyện Bảo Lạc","Huyện Bảo Lâm","Huyện Hạ Lang","Huyện Hà Quảng","Huyện Hòa An","Huyện Nguyên Bình","Huyện Phục Hòa","Huyện Quảng Hòa","Huyện Thạch An","Huyện Thông Nông","Huyện Trùng Khánh","TP. Cao Bằng"],
    "Cần Thơ": ["Huyện Cờ Đỏ","Huyện Phong Điền","Huyện Thới Lai","Huyện Vĩnh Thạnh","Quận Bình Thủy","Quận Cái Răng","Quận Ninh Kiều","Quận Ô Môn","Quận Thốt Nốt"],
    "Đà Nẵng": ["Huyện Hòa Vang","Huyện Hoàng Sa","Quận Cẩm Lệ","Quận Hải Châu","Quận Liên Chiểu","Quận Ngũ Hành Sơn","Quận Sơn Trà","Quận Thanh Khê"],
    "Đắk Lắk": ["Huyện Buôn Đôn","Huyện Cư Kuin","Huyện Cư M'gar","Huyện Ea H'leo","Huyện Ea Kar","Huyện Ea Súp","Huyện Krông Ana","Huyện Krông Bông","Huyện Krông Búk","Huyện Krông Năng","Huyện Krông Pắc","Huyện Lắk","Huyện M'Đrắk","Huyện Phú Lộc (Đắk Lắk)","TX. Buôn Hồ","TP. Buôn Ma Thuột"],
    "Đắk Nông": ["Huyện Cư Jút","Huyện Đắk Glong","Huyện Đắk Mil","Huyện Đắk R'Lấp","Huyện Đắk Song","Huyện Krông Nô","Huyện Tuy Đức","TP. Gia Nghĩa"],
    "Điện Biên": ["Huyện Điện Biên","Huyện Điện Biên Đông","Huyện Mường Ảng","Huyện Mường Chà","Huyện Mường Nhé","Huyện Nậm Pồ","Huyện Tủa Chùa","Huyện Tuần Giáo","TX. Mường Lay","TP. Điện Biên Phủ"],
    "Đồng Nai": ["Huyện Cẩm Mỹ","Huyện Định Quán","Huyện Long Thành","Huyện Nhơn Trạch","Huyện Tân Phú","Huyện Thống Nhất","Huyện Trảng Bom","Huyện Vĩnh Cửu","Huyện Xuân Lộc","TX. Long Khánh","TP. Biên Hòa"],
    "Đồng Tháp": ["Huyện Cao Lãnh","Huyện Châu Thành","Huyện Hồng Ngự","Huyện Lai Vung","Huyện Lấp Vò","Huyện Tam Nông","Huyện Tân Hồng","Huyện Tháp Mười","Huyện Thanh Bình","TX. Hồng Ngự","TP. Cao Lãnh","TP. Sa Đéc"],
    "Gia Lai": ["Huyện Ayun Pa","Huyện Chư Păh","Huyện Chư Prông","Huyện Chư Pưh","Huyện Chư Sê","Huyện Đắk Đoa","Huyện Đắk Pơ","Huyện Đức Cơ","Huyện Ia Grai","Huyện Ia Pa","Huyện K'Bang","Huyện Kông Chro","Huyện Krông Pa","Huyện Mang Yang","Huyện Phú Thiện","TX. An Khê","TX. Ayun Pa","TP. Pleiku"],
    "Hà Giang": ["Huyện Bắc Mê","Huyện Bắc Quang","Huyện Đồng Văn","Huyện Hoàng Su Phì","Huyện Mèo Vạc","Huyện Quản Bạ","Huyện Quang Bình","Huyện Vị Xuyên","Huyện Xín Mần","Huyện Yên Minh","TP. Hà Giang"],
    "Hà Nam": ["Huyện Bình Lục","Huyện Duy Tiên","Huyện Kim Bảng","Huyện Lý Nhân","Huyện Thanh Liêm","TP. Phủ Lý"],
    "Hà Nội": ["Huyện Ba Vì","Huyện Chương Mỹ","Huyện Đan Phượng","Huyện Đông Anh","Huyện Gia Lâm","Huyện Hoài Đức","Huyện Mê Linh","Huyện Mỹ Đức","Huyện Phú Xuyên","Huyện Phúc Thọ","Huyện Quốc Oai","Huyện Sóc Sơn","Huyện Thạch Thất","Huyện Thanh Oai","Huyện Thanh Trì","Huyện Thường Tín","Huyện Ứng Hòa","Quận Ba Đình","Quận Bắc Từ Liêm","Quận Cầu Giấy","Quận Đống Đa","Quận Hà Đông","Quận Hai Bà Trưng","Quận Hoàn Kiếm","Quận Hoàng Mai","Quận Long Biên","Quận Nam Từ Liêm","Quận Tây Hồ","Quận Thanh Xuân","TX. Sơn Tây"],
    "Hà Tĩnh": ["Huyện Cẩm Xuyên","Huyện Can Lộc","Huyện Đức Thọ","Huyện Hương Khê","Huyện Hương Sơn","Huyện Kỳ Anh","Huyện Lộc Hà","Huyện Nghi Xuân","Huyện Thạch Hà","Huyện Vũ Quang","TX. Hồng Lĩnh","TX. Kỳ Anh","TP. Hà Tĩnh"],
    "Hải Dương": ["Huyện Bình Giang","Huyện Cẩm Giàng","Huyện Gia Lộc","Huyện Kim Thành","Huyện Kinh Môn","Huyện Nam Sách","Huyện Ninh Giang","Huyện Thanh Hà","Huyện Thanh Miện","Huyện Tứ Kỳ","TX. Kinh Môn","TP. Hải Dương"],
    "Hải Phòng": ["Huyện An Dương","Huyện An Lão","Huyện Bạch Long Vĩ","Huyện Cát Hải","Huyện Kiến Thụy","Huyện Thủy Nguyên","Huyện Tiên Lãng","Huyện Vĩnh Bảo","Quận Dương Kinh","Quận Đồ Sơn","Quận Hải An","Quận Hồng Bàng","Quận Kiến An","Quận Lê Chân","Quận Ngô Quyền"],
    "Hậu Giang": ["Huyện Châu Thành","Huyện Châu Thành A","Huyện Long Mỹ","Huyện Phụng Hiệp","TX. Long Mỹ","TX. Ngã Bảy","TP. Vị Thanh"],
    "Hòa Bình": ["Huyện Cao Phong","Huyện Đà Bắc","Huyện Kim Bôi","Huyện Kỳ Sơn","Huyện Lạc Sơn","Huyện Lạc Thủy","Huyện Lương Sơn","Huyện Mai Châu","Huyện Tân Lạc","Huyện Yên Thủy","TP. Hòa Bình"],
    "Hưng Yên": ["Huyện Ân Thi","Huyện Khoái Châu","Huyện Kim Động","Huyện Mỹ Hào","Huyện Phù Cừ","Huyện Tiên Lữ","Huyện Văn Giang","Huyện Văn Lâm","Huyện Yên Mỹ","TP. Hưng Yên"],
    "Khánh Hòa": ["Huyện Cam Lâm","Huyện Diên Khánh","Huyện Khánh Sơn","Huyện Khánh Vĩnh","Huyện Trường Sa","Huyện Vạn Ninh","TX. Cam Ranh","TP. Nha Trang"],
    "Kiên Giang": ["Huyện An Biên","Huyện An Minh","Huyện Châu Thành","Huyện Giang Thành","Huyện Giồng Riềng","Huyện Gò Quao","Huyện Hòn Đất","Huyện Kiên Hải","Huyện Kiên Lương","Huyện Phú Quốc","Huyện Tân Hiệp","Huyện U Minh Thượng","Huyện Vĩnh Thuận","TX. Hà Tiên","TP. Rạch Giá"],
    "Kon Tum": ["Huyện Đắk Glei","Huyện Đắk Hà","Huyện Đắk Tô","Huyện Ia H'Drai","Huyện Kon Plông","Huyện Kon Rẫy","Huyện Ngọc Hồi","Huyện Sa Thầy","Huyện Tu Mơ Rông","TP. Kon Tum"],
    "Lai Châu": ["Huyện Mường Tè","Huyện Nậm Nhùn","Huyện Phong Thổ","Huyện Sìn Hồ","Huyện Tam Đường","Huyện Tân Uyên","Huyện Than Uyên","TP. Lai Châu"],
    "Lạng Sơn": ["Huyện Bắc Sơn","Huyện Bình Gia","Huyện Cao Lộc","Huyện Chi Lăng","Huyện Đình Lập","Huyện Hữu Lũng","Huyện Lộc Bình","Huyện Tràng Định","Huyện Văn Lãng","Huyện Văn Quan","TP. Lạng Sơn"],
    "Lào Cai": ["Huyện Bắc Hà","Huyện Bảo Thắng","Huyện Bảo Yên","Huyện Mường Khương","Huyện Sa Pa","Huyện Si Ma Cai","Huyện Văn Bàn","TX. Sa Pa","TP. Lào Cai"],
    "Lâm Đồng": ["Huyện Bảo Lâm","Huyện Cat Tiên","Huyện Đạ Huoai","Huyện Đạ Tẻh","Huyện Đam Rông","Huyện Di Linh","Huyện Đơn Dương","Huyện Đức Trọng","Huyện Lạc Dương","Huyện Lâm Hà","TX. Bảo Lộc","TP. Đà Lạt"],
    "Long An": ["Huyện Bến Lức","Huyện Cần Đước","Huyện Cần Giuộc","Huyện Châu Thành","Huyện Đức Hòa","Huyện Đức Huệ","Huyện Mộc Hóa","Huyện Tân Hưng","Huyện Tân Thạnh","Huyện Tân Trụ","Huyện Thạnh Hóa","Huyện Thủ Thừa","Huyện Vĩnh Hưng","TX. Kiến Tường","TP. Tân An"],
    "Nam Định": ["Huyện Giao Thủy","Huyện Hải Hậu","Huyện Mỹ Lộc","Huyện Nam Trực","Huyện Nghĩa Hưng","Huyện Trực Ninh","Huyện Vụ Bản","Huyện Xuân Trường","Huyện Ý Yên","TP. Nam Định"],
    "Nghệ An": ["Huyện Anh Sơn","Huyện Con Cuông","Huyện Diễn Châu","Huyện Đô Lương","Huyện Hưng Nguyên","Huyện Kỳ Sơn","Huyện Nam Đàn","Huyện Nghi Lộc","Huyện Nghĩa Đàn","Huyện Quế Phong","Huyện Quỳ Châu","Huyện Quỳ Hợp","Huyện Quỳnh Lưu","Huyện Tân Kỳ","Huyện Thanh Chương","Huyện Tương Dương","Huyện Yên Thành","TX. Cửa Lò","TX. Hoàng Mai","TX. Thái Hòa","TP. Vinh"],
    "Ninh Bình": ["Huyện Gia Viễn","Huyện Hoa Lư","Huyện Kim Sơn","Huyện Nho Quan","Huyện Yên Khánh","Huyện Yên Mô","TX. Tam Điệp","TP. Ninh Bình"],
    "Ninh Thuận": ["Huyện Bác Ái","Huyện Ninh Hải","Huyện Ninh Phước","Huyện Ninh Sơn","Huyện Thuận Bắc","Huyện Thuận Nam","TP. Phan Rang - Tháp Chàm"],
    "Phú Thọ": ["Huyện Cẩm Khê","Huyện Đoan Hùng","Huyện Hạ Hòa","Huyện Lâm Thao","Huyện Phù Ninh","Huyện Tam Nông","Huyện Tân Sơn","Huyện Thanh Ba","Huyện Thanh Sơn","Huyện Thanh Thủy","Huyện Yên Lập","TX. Phú Thọ","TP. Việt Trì"],
    "Phú Yên": ["Huyện Đồng Xuân","Huyện Phú Hòa","Huyện Sơn Hòa","Huyện Sông Cầu","Huyện Sông Hinh","Huyện Tây Hòa","Huyện Tuy An","TX. Đông Hòa","TX. Sông Cầu","TP. Tuy Hòa"],
    "Quảng Bình": ["Huyện Bố Trạch","Huyện Lệ Thủy","Huyện Minh Hóa","Huyện Quảng Ninh","Huyện Quảng Trạch","Huyện Tuyên Hóa","TX. Ba Đồn","TP. Đồng Hới"],
    "Quảng Nam": ["Huyện Bắc Trà My","Huyện Duy Xuyên","Huyện Đại Lộc","Huyện Đông Giang","Huyện Hiệp Đức","Huyện Nam Giang","Huyện Nam Trà My","Huyện Nông Sơn","Huyện Núi Thành","Huyện Phú Ninh","Huyện Phước Sơn","Huyện Tây Giang","Huyện Thăng Bình","Huyện Tiên Phước","TX. Điện Bàn","TP. Hội An","TP. Tam Kỳ"],
    "Quảng Ngãi": ["Huyện Ba Tơ","Huyện Bình Sơn","Huyện Đức Phổ","Huyện Lý Sơn","Huyện Minh Long","Huyện Mộ Đức","Huyện Nghĩa Hành","Huyện Sơn Hà","Huyện Sơn Tây","Huyện Sơn Tịnh","Huyện Tây Trà","Huyện Trà Bồng","Huyện Tư Nghĩa","TP. Quảng Ngãi"],
    "Quảng Ninh": ["Huyện Ba Chẽ","Huyện Bình Liêu","Huyện Cô Tô","Huyện Đầm Hà","Huyện Hải Hà","Huyện Hoành Bồ","Huyện Tiên Yên","Huyện Vân Đồn","TX. Đông Triều","TX. Quảng Yên","TP. Cẩm Phả","TP. Hạ Long","TP. Móng Cái","TP. Uông Bí"],
    "Quảng Trị": ["Huyện Cam Lộ","Huyện Cồn Cỏ","Huyện Đa Krông","Huyện Gio Linh","Huyện Hải Lăng","Huyện Hướng Hóa","Huyện Triệu Phong","Huyện Vĩnh Linh","TX. Quảng Trị","TP. Đông Hà"],
    "Sóc Trăng": ["Huyện Châu Thành","Huyện Cù Lao Dung","Huyện Kế Sách","Huyện Long Phú","Huyện Mỹ Tú","Huyện Mỹ Xuyên","Huyện Ngã Năm","Huyện Thạnh Trị","Huyện Trần Đề","TX. Ngã Năm","TP. Sóc Trăng"],
    "Sơn La": ["Huyện Bắc Yên","Huyện Mai Sơn","Huyện Mộc Châu","Huyện Mường La","Huyện Mường Và","Huyện Phù Yên","Huyện Quỳnh Nhai","Huyện Sông Mã","Huyện Sốp Cộp","Huyện Thuận Châu","Huyện Vân Hồ","Huyện Yên Châu","TP. Sơn La"],
    "Tây Ninh": ["Huyện Bến Cầu","Huyện Châu Thành","Huyện Dương Minh Châu","Huyện Gò Dầu","Huyện Hòa Thành","Huyện Tân Biên","Huyện Tân Châu","Huyện Trảng Bàng","TP. Tây Ninh"],
    "Thái Bình": ["Huyện Đông Hưng","Huyện Hưng Hà","Huyện Kiến Xương","Huyện Quỳnh Phụ","Huyện Thái Thụy","Huyện Tiền Hải","Huyện Vũ Thư","TP. Thái Bình"],
    "Thái Nguyên": ["Huyện Định Hóa","Huyện Đại Từ","Huyện Đồng Hỷ","Huyện Phú Bình","Huyện Phú Lương","Huyện Võ Nhai","TX. Phổ Yên","TX. Sông Công","TP. Thái Nguyên"],
    "Thanh Hóa": ["Huyện Bá Thước","Huyện Cẩm Thủy","Huyện Đông Sơn","Huyện Hà Trung","Huyện Hậu Lộc","Huyện Hoằng Hóa","Huyện Lang Chánh","Huyện Mường Lát","Huyện Nga Sơn","Huyện Ngọc Lặc","Huyện Như Xuân","Huyện Như Thanh","Huyện Nông Cống","Huyện Quan Hóa","Huyện Quan Sơn","Huyện Quảng Xương","Huyện Thạch Thành","Huyện Thiệu Hóa","Huyện Thọ Xuân","Huyện Thường Xuân","Huyện Tĩnh Gia","Huyện Triệu Sơn","Huyện Vĩnh Lộc","Huyện Yên Định","TX. Bỉm Sơn","TX. Nghi Sơn","TP. Thanh Hóa","TP. Sầm Sơn"],
    "Thừa Thiên Huế": ["Huyện A Lưới","Huyện Nam Đông","Huyện Phong Điền","Huyện Phú Lộc","Huyện Phú Vang","Huyện Quảng Điền","TX. Hương Thủy","TX. Hương Trà","TP. Huế"],
    "Tiền Giang": ["Huyện Cái Bè","Huyện Cai Lậy","Huyện Châu Thành","Huyện Chợ Gạo","Huyện Gò Công Đông","Huyện Gò Công Tây","Huyện Tân Phú Đông","Huyện Tân Phước","TX. Cai Lậy","TX. Gò Công","TP. Mỹ Tho"],
    "TP. Hồ Chí Minh": ["Huyện Bình Chánh","Huyện Cần Giờ","Huyện Củ Chi","Huyện Hóc Môn","Huyện Nhà Bè","Quận 1","Quận 3","Quận 4","Quận 5","Quận 6","Quận 7","Quận 8","Quận 10","Quận 11","Quận 12","Quận Bình Tân","Quận Bình Thạnh","Quận Gò Vấp","Quận Phú Nhuận","Quận Tân Bình","Quận Tân Phú","TP. Thủ Đức"],
    "Trà Vinh": ["Huyện Càng Long","Huyện Cầu Kè","Huyện Cầu Ngang","Huyện Châu Thành","Huyện Duyên Hải","Huyện Tiểu Cần","Huyện Trà Cú","TX. Duyên Hải","TP. Trà Vinh"],
    "Tuyên Quang": ["Huyện Chiêm Hóa","Huyện Hàm Yên","Huyện Lâm Bình","Huyện Na Hang","Huyện Sơn Dương","Huyện Yên Sơn","TP. Tuyên Quang"],
    "Vĩnh Long": ["Huyện Bình Minh","Huyện Bình Tân","Huyện Long Hồ","Huyện Mang Thít","Huyện Tam Bình","Huyện Trà Ôn","Huyện Vũng Liêm","TX. Bình Minh","TP. Vĩnh Long"],
    "Vĩnh Phúc": ["Huyện Bình Xuyên","Huyện Lập Thạch","Huyện Sông Lô","Huyện Tam Dương","Huyện Tam Đảo","Huyện Vĩnh Tường","Huyện Yên Lạc","TX. Phúc Yên","TP. Vĩnh Yên"],
    "Yên Bái": ["Huyện Lục Yên","Huyện Mù Cang Chải","Huyện Trạm Tấu","Huyện Trấn Yên","Huyện Văn Chấn","Huyện Văn Yên","Huyện Yên Bình","TX. Nghĩa Lộ","TP. Yên Bái"]
};

// ============================================================
// KHỞI TẠO COMBOBOX TỈNH THÀNH
// ============================================================
function initProvinceSelect() {
    const citySelect = document.getElementById('address-city');
    Object.keys(PROVINCE_DATA).sort().forEach(province => {
        const opt = document.createElement('option');
        opt.value = province;
        opt.textContent = province;
        citySelect.appendChild(opt);
    });
}

function onProvinceChange() {
    const citySelect   = document.getElementById('address-city');
    const districtSelect = document.getElementById('address-district');
    const selectedCity = citySelect.value;

    // Reset quận huyện
    districtSelect.innerHTML = '';
    districtSelect.disabled = true;

    if (!selectedCity || !PROVINCE_DATA[selectedCity]) {
        districtSelect.innerHTML = '<option value="">-- Chọn Tỉnh/TP trước --</option>';
        return;
    }

    districtSelect.innerHTML = '<option value="">-- Chọn Quận / Huyện --</option>';
    PROVINCE_DATA[selectedCity].forEach(district => {
        const opt = document.createElement('option');
        opt.value = district;
        opt.textContent = district;
        districtSelect.appendChild(opt);
    });

    districtSelect.disabled = false;
    districtSelect.focus();
}

// ============================================================
// VALIDATE SỐ ĐIỆN THOẠI REALTIME
// ============================================================
const phoneRegex = /^0[0-9]{9}$/;
const phoneInput = document.getElementById('customer-phone');
const phoneError = document.getElementById('phone-error');

phoneInput.addEventListener('input', () => {
    phoneInput.value = phoneInput.value.replace(/[^0-9]/g, '');
    if (phoneInput.value === '') {
        phoneInput.classList.remove('input-error');
        phoneError.style.display = 'none';
    } else if (!phoneRegex.test(phoneInput.value)) {
        phoneInput.classList.add('input-error');
        if (phoneInput.value.length === 10 && !phoneInput.value.startsWith('0')) {
            phoneError.textContent = 'Số điện thoại phải bắt đầu bằng số 0.';
        } else if (phoneInput.value.length < 10) {
            phoneError.textContent = `Cần nhập thêm ${10 - phoneInput.value.length} chữ số nữa.`;
        } else {
            phoneError.textContent = 'Số điện thoại không hợp lệ.';
        }
        phoneError.style.display = 'block';
    } else {
        phoneInput.classList.remove('input-error');
        phoneError.style.display = 'none';
    }
});

// ============================================================
// VALIDATE EMAIL REALTIME (không bắt buộc, chỉ validate khi có nhập)
// Chấp nhận MỌI nhà cung cấp email (Gmail, Yahoo, Hotmail, Outlook,
// domain riêng...), chỉ cần đúng cấu trúc chuẩn: local@domain.tld
// Ví dụ hợp lệ: abc@def.xyz, john.doe@yahoo.com, user@my-company.co.uk
// ============================================================
const emailRegex = /^[a-zA-Z0-9._%+-]+@[a-zA-Z0-9.-]+\.[a-zA-Z]{2,}$/;
const emailInput = document.getElementById('customer-email');
const emailError = document.getElementById('email-error');

emailInput.addEventListener('input', () => {
    const value = emailInput.value.trim();
    if (value === '') {
        // Bỏ trống được phép vì email không bắt buộc
        emailInput.classList.remove('input-error');
        emailError.style.display = 'none';
    } else if (!emailRegex.test(value)) {
        emailInput.classList.add('input-error');
        emailError.textContent = 'Email không đúng định dạng (ví dụ: abc@def.xyz).';
        emailError.style.display = 'block';
    } else {
        emailInput.classList.remove('input-error');
        emailError.style.display = 'none';
    }
});

emailInput.addEventListener('blur', () => {
    // Kiểm tra lại lần nữa khi rời khỏi ô (phòng trường hợp paste nguyên chuỗi)
    const value = emailInput.value.trim();
    if (value !== '' && !emailRegex.test(value)) {
        emailInput.classList.add('input-error');
        emailError.textContent = 'Email không đúng định dạng (ví dụ: abc@def.xyz).';
        emailError.style.display = 'block';
    }
});

// ============================================================
// TẢI GIỎ HÀNG
// ============================================================
let currentCart = null;

async function loadCheckoutSummary() {
    const res = await apiRequest('/cart');
    if (!res.success) {
        showToast(res.message || 'Không thể tải giỏ hàng.', 'error');
        return;
    }
    currentCart = res.data;
    if (currentCart.items.length === 0) {
        showToast('Giỏ hàng của bạn đang trống.', 'error');
        setTimeout(() => window.location.href = '/cart.php', 1000);
        return;
    }
    document.getElementById('checkout-items').innerHTML = currentCart.items.map(item => `
        <div class="flex gap-4">
            <div class="w-16 h-16 bg-surface-container rounded-lg overflow-hidden flex-shrink-0">
                <img alt="${item.name}" class="w-full h-full object-cover" src="${item.imageUrl || 'https://placehold.co/100x100?text=No+Image'}">
            </div>
            <div class="flex-1">
                <h4 class="text-body-md font-medium text-on-surface leading-tight">${item.name}</h4>
                <p class="text-body-sm text-on-surface-variant mt-1">x${item.quantity}</p>
            </div>
            <span class="text-body-md font-bold text-on-surface">${formatCurrency(item.subTotal)}</span>
        </div>
    `).join('');
    document.getElementById('checkout-subtotal').textContent = formatCurrency(currentCart.totalPrice);
    document.getElementById('checkout-total').textContent   = formatCurrency(currentCart.totalPrice);
}

// ============================================================
// VALIDATE TỪNG Ô THÔNG TIN KHÁCH HÀNG (BLUR + INPUT + SUBMIT)
// ============================================================
const checkoutFieldRules = [
    { id: 'recipient-name', errId: 'name-error', check: (v) => v.trim() === '' ? 'Vui lòng nhập họ và tên người nhận.' : '' },
    { id: 'customer-phone', errId: 'phone-error', check: (v) => {
        const t = v.trim();
        if (t === '') return 'Vui lòng nhập số điện thoại.';
        if (!t.startsWith('0')) return 'Số điện thoại phải bắt đầu bằng số 0.';
        if (t.length < 10) return `Cần nhập thêm ${10 - t.length} chữ số nữa.`;
        if (!phoneRegex.test(t)) return 'Số điện thoại phải bắt đầu bằng 0 và đủ 10 chữ số.';
        return '';
    }},
    { id: 'customer-email', errId: 'email-error', check: (v) => {
        const t = v.trim();
        if (t !== '' && !emailRegex.test(t)) return 'Email không đúng định dạng (ví dụ: abc@def.xyz).';
        return '';
    }},
    { id: 'address-detail', errId: 'address-detail-error', check: (v) => v.trim() === '' ? 'Vui lòng nhập địa chỉ cụ thể.' : '' },
    { id: 'address-city', errId: 'city-error', check: (v) => v.trim() === '' ? 'Vui lòng chọn Tỉnh / Thành phố.' : '' },
    { id: 'address-district', errId: 'district-error', check: (v) => v.trim() === '' ? 'Vui lòng chọn Quận / Huyện.' : '' },
];

function validateCheckoutField(rule) {
    const el = document.getElementById(rule.id);
    const err = document.getElementById(rule.errId);
    if (!el || !err) return true;
    const msg = rule.check(el.value);
    if (msg) {
        el.classList.add('input-error');
        err.textContent = msg;
        err.style.display = 'block';
        return false;
    } else {
        el.classList.remove('input-error');
        err.style.display = 'none';
        return true;
    }
}

checkoutFieldRules.forEach((rule) => {
    const el = document.getElementById(rule.id);
    if (!el) return;
    el.addEventListener('blur', () => validateCheckoutField(rule));
    const evt = el.tagName === 'SELECT' ? 'change' : 'input';
    el.addEventListener(evt, () => {
        const err = document.getElementById(rule.errId);
        if (err && err.style.display === 'block') {
            validateCheckoutField(rule);
        }
    });
});

// ============================================================
// ĐẶT HÀNG
// ============================================================
async function submitOrder() {
    const errorEl = document.getElementById('checkout-error');
    errorEl.style.display = 'none';

    let allValid = true;
    let firstInvalid = null;
    for (const rule of checkoutFieldRules) {
        if (!validateCheckoutField(rule)) {
            allValid = false;
            if (!firstInvalid) firstInvalid = document.getElementById(rule.id);
        }
    }
    if (!allValid) {
        if (firstInvalid) firstInvalid.focus();
        return;
    }

    const name       = document.getElementById('recipient-name').value.trim();
    const phone      = document.getElementById('customer-phone').value.trim();
    const addrDetail = document.getElementById('address-detail').value.trim();
    const city       = document.getElementById('address-city').value.trim();
    const district   = document.getElementById('address-district').value.trim();

    const shippingAddress = `${name} - ${addrDetail}, ${district}, ${city}`;

    const btn = document.getElementById('confirm-order-btn');
    btn.disabled = true;
    btn.innerHTML = '<span class="material-symbols-outlined text-[20px]">hourglass_empty</span> Đang xử lý...';

    const res = await apiRequest('/orders', {
        method: 'POST',
        body: JSON.stringify({ shippingAddress, customerPhone: phone }),
    });

    btn.disabled = false;
    btn.innerHTML = '<span class="material-symbols-outlined text-[20px]" style="font-variation-settings: \'FILL\' 1;">lock</span> Xác nhận đặt hàng';

    if (!res.success) {
        errorEl.textContent = res.message || 'Đặt hàng thất bại.';
        errorEl.style.display = 'block';
        return;
    }

    refreshNavbar();
    window.location.href = `/order-success.php?orderId=${res.data.orderId}`;
}

// ============================================================
// TỰ ĐỘNG ĐIỀN THÔNG TIN TỪ TÀI KHOẢN & ĐƠN HÀNG GẦN NHẤT
// ============================================================
async function prefillRecipientInfo() {
    const user = Auth.getUser();
    const nameEl = document.getElementById('recipient-name');
    const emailEl = document.getElementById('customer-email');
    const phoneEl = document.getElementById('customer-phone');
    const detailEl = document.getElementById('address-detail');
    const cityEl = document.getElementById('address-city');
    const districtEl = document.getElementById('address-district');

    if (user) {
        if (nameEl && !nameEl.value.trim() && user.fullName) {
            nameEl.value = user.fullName;
        }
        if (emailEl && !emailEl.value.trim() && user.email) {
            emailEl.value = user.email;
        }
    }

    // Nếu đã từng đặt hàng trước đó, tự điền thêm SĐT và địa chỉ gần nhất
    try {
        const res = await apiRequest('/orders');
        if (res.success && Array.isArray(res.data) && res.data.length > 0) {
            const latest = res.data[0];
            if (phoneEl && !phoneEl.value.trim() && latest.customerPhone) {
                phoneEl.value = latest.customerPhone;
            }
            if (latest.shippingAddress && detailEl && !detailEl.value.trim()) {
                // Định dạng lưu: "Họ tên - Địa chỉ cụ thể, Quận/Huyện, Tỉnh/TP"
                const raw = String(latest.shippingAddress);
                const afterDash = raw.includes(' - ') ? raw.split(' - ').slice(1).join(' - ') : raw;
                const parts = afterDash.split(',').map((s) => s.trim()).filter(Boolean);
                if (parts.length >= 3) {
                    const cityVal = parts[parts.length - 1];
                    const distVal = parts[parts.length - 2];
                    const detailVal = parts.slice(0, parts.length - 2).join(', ');
                    detailEl.value = detailVal;
                    if (cityEl && Array.from(cityEl.options).some((o) => o.value === cityVal)) {
                        cityEl.value = cityVal;
                        onProvinceChange();
                        if (districtEl && Array.from(districtEl.options).some((o) => o.value === distVal)) {
                            districtEl.value = distVal;
                        }
                    }
                }
            }
        }
    } catch (e) {
        // Bỏ qua nếu không lấy được lịch sử đơn hàng
    }
}

// ============================================================
// KHỞI CHẠY
// ============================================================
initProvinceSelect();
prefillRecipientInfo();
loadCheckoutSummary();
</script>
</body>
</html>