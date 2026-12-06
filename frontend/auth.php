<?php
require_once __DIR__ . '/config/config.php';
// Nếu đã đăng nhập thì chuyển về trang chủ
?>
<!DOCTYPE html>
<html lang="vi">
<head>
<?php include __DIR__ . '/includes/partials/favicon.php'; ?>
<meta charset="utf-8"/>
<meta content="width=device-width, initial-scale=1.0" name="viewport"/>
<title>Paws &amp; Petals - Đăng nhập / Đăng ký</title>
<script src="https://cdn.tailwindcss.com?plugins=forms,container-queries"></script>
<script src="https://accounts.google.com/gsi/client" async defer></script>
<link href="https://fonts.googleapis.com/css2?family=Be+Vietnam+Pro:wght@400;500;600;700;800&amp;display=swap" rel="stylesheet"/>
<link href="https://fonts.googleapis.com/css2?family=Material+Symbols+Outlined:wght,FILL@100..700,0..1&amp;display=swap" rel="stylesheet"/>
<script id="tailwind-config">
        tailwind.config = {
            darkMode: "class",
            theme: {
                extend: {
                    "colors": {
                        "surface-container-lowest": "#ffffff", "tertiary-container": "#74736e",
                        "on-primary-container": "#fff9f8", "on-primary-fixed": "#360f00",
                        "on-secondary": "#ffffff", "on-error": "#ffffff", "error": "#ba1a1a",
                        "primary-container": "#af5d37", "surface": "#fff8f5", "on-background": "#1e1b18",
                        "primary-fixed": "#ffdbcd", "secondary-container": "#f0e0cc",
                        "inverse-on-surface": "#f8efea", "surface-dim": "#e1d8d4", "surface-variant": "#e9e1dc",
                        "on-primary-fixed-variant": "#77320f", "primary-fixed-dim": "#ffb596",
                        "surface-container-low": "#fbf2ed", "background": "#fff8f5",
                        "surface-container-high": "#efe6e2", "secondary-fixed-dim": "#d3c4b1",
                        "on-secondary-fixed": "#221a0e", "inverse-primary": "#ffb596",
                        "surface-tint": "#954925", "on-surface-variant": "#54433c",
                        "on-error-container": "#93000a", "on-tertiary-fixed-variant": "#474742",
                        "on-secondary-fixed-variant": "#4f4537", "secondary-fixed": "#f0e0cc",
                        "tertiary": "#5c5b56", "tertiary-fixed-dim": "#c9c6c0", "inverse-surface": "#34302c",
                        "on-primary": "#ffffff", "error-container": "#ffdad6", "on-tertiary": "#ffffff",
                        "surface-container": "#f5ece7", "surface-bright": "#fff8f5",
                        "on-tertiary-container": "#fdfaf3", "on-secondary-container": "#6e6353",
                        "primary": "#904521", "outline-variant": "#dac1b8", "secondary": "#675d4d",
                        "on-tertiary-fixed": "#1c1c18", "surface-container-highest": "#e9e1dc",
                        "outline": "#87736b", "tertiary-fixed": "#e5e2db", "on-surface": "#1e1b18"
                    },
                    "borderRadius": {"DEFAULT": "0.25rem","lg": "0.5rem","xl": "0.75rem","full": "9999px"},
                    "fontFamily": {"label-sm": ["Be Vietnam Pro"],"body-lg": ["Be Vietnam Pro"],"headline-lg": ["Be Vietnam Pro"],"label-md": ["Be Vietnam Pro"],"headline-xl": ["Be Vietnam Pro"],"headline-xl-mobile": ["Be Vietnam Pro"],"body-md": ["Be Vietnam Pro"],"body-sm": ["Be Vietnam Pro"],"headline-md": ["Be Vietnam Pro"],"headline-lg-mobile": ["Be Vietnam Pro"]},
                    "fontSize": {
                        "label-sm": ["12px", { "lineHeight": "14px", "letterSpacing": "0.02em", "fontWeight": "500" }],
                        "body-lg": ["18px", { "lineHeight": "28px", "fontWeight": "400" }],
                        "headline-lg": ["32px", { "lineHeight": "40px", "letterSpacing": "-0.01em", "fontWeight": "600" }],
                        "label-md": ["14px", { "lineHeight": "16px", "letterSpacing": "0.01em", "fontWeight": "600" }],
                        "headline-xl": ["48px", { "lineHeight": "56px", "letterSpacing": "-0.02em", "fontWeight": "700" }],
                        "headline-xl-mobile": ["32px", { "lineHeight": "40px", "letterSpacing": "-0.02em", "fontWeight": "700" }],
                        "body-md": ["16px", { "lineHeight": "24px", "fontWeight": "400" }],
                        "body-sm": ["14px", { "lineHeight": "20px", "fontWeight": "400" }],
                        "headline-md": ["24px", { "lineHeight": "32px", "fontWeight": "600" }],
                        "headline-lg-mobile": ["24px", { "lineHeight": "32px", "letterSpacing": "-0.01em", "fontWeight": "600" }]
                    },
                    keyframes: { 'fade-in-up': { '0%': { opacity: '0', transform: 'translateY(20px)' }, '100%': { opacity: '1', transform: 'translateY(0)' } } },
                    animation: {
                        'fade-in-up': 'fade-in-up 0.5s ease-out forwards',
                        'fade-in-up-delay-1': 'fade-in-up 0.5s ease-out 0.1s forwards',
                        'fade-in-up-delay-2': 'fade-in-up 0.5s ease-out 0.2s forwards',
                        'fade-in-up-delay-3': 'fade-in-up 0.5s ease-out 0.3s forwards',
                    }
                }
            }
        }
    </script>
<style>
        body { font-family: 'Be Vietnam Pro', sans-serif; background-color: #ffffff; }
        .soft-shadow { box-shadow: 0 20px 40px -10px rgba(0, 0, 0, 0.05); }
        .premium-shadow { box-shadow: 0 10px 25px -5px rgba(144, 69, 33, 0.2), 0 8px 10px -6px rgba(144, 69, 33, 0.1); }
        .input-focus-ring:focus { outline: none !important; border-color: #904521 !important; box-shadow: 0 0 0 3px rgba(144, 69, 33, 0.12) !important; --tw-ring-color: transparent !important; }
        .input-error-ring, .input-error-ring:focus { outline: none !important; border-color: #dc2626 !important; box-shadow: 0 0 0 3px rgba(220, 38, 38, 0.14) !important; --tw-ring-color: transparent !important; }
        .tab-active { background-color: #ffffff; color: #1e1b18; box-shadow: 0 2px 8px rgba(0,0,0,0.05); }
        .tab-inactive { color: #87736b; background-color: transparent; }
        .glass-panel { background: rgba(255, 255, 255, 0.1); backdrop-filter: blur(12px); -webkit-backdrop-filter: blur(12px); border: 1px solid rgba(255, 255, 255, 0.2); }
        .error-text { color: #ba1a1a; font-size: 13px; margin-top: 4px; display: none; }
        button[disabled] { opacity: 0.6; cursor: not-allowed; }
    </style>
</head>
<body class="min-h-screen bg-surface-container-lowest text-on-background">
<div class="flex min-h-screen">
<div class="hidden lg:flex lg:w-1/2 relative bg-surface-variant overflow-hidden">
<img alt="Paws &amp; Petals boutique" class="absolute inset-0 w-full h-full object-cover" src="/uploads/bgr-auth-2.webp"/>
<div class="absolute inset-0 bg-black/20 mix-blend-multiply"></div>
<div class="relative z-10 p-16 flex flex-col justify-end w-full h-full pb-[15%]">
<div class="glass-panel p-8 rounded-2xl max-w-lg animate-fade-in-up">
<div class="w-12 h-12 bg-white/20 rounded-xl flex items-center justify-center mb-4 backdrop-blur-sm border border-white/30">
<span class="material-symbols-outlined text-white" style="font-variation-settings: 'FILL' 1; font-size: 24px;">pets</span>
</div>
<h2 class="font-headline-xl text-headline-xl text-white mb-4 drop-shadow-md">Nơi thú cưng của bạn được tỏa sáng.</h2>
<p class="font-body-lg text-body-lg text-white/90 font-light">Trải nghiệm dịch vụ chăm sóc thú cưng đẳng cấp, tận tâm và chuyên nghiệp nhất với Paws &amp; Petals.</p>
</div>
</div>
</div>
<div class="w-full lg:w-1/2 flex flex-col p-4 lg:p-16 bg-surface-container-lowest relative min-h-screen">
<div class="flex-1 flex items-center justify-center w-full">
<main class="w-full max-w-[420px]">
<div class="mb-8 text-center flex flex-col items-center animate-fade-in-up">
<div class="w-16 h-16 bg-primary-container/10 rounded-2xl flex items-center justify-center mb-4 border border-primary-container/20">
<span class="material-symbols-outlined text-primary-container" style="font-variation-settings: 'FILL' 1; font-size: 32px;">pets</span>
</div>
<h1 class="font-headline-xl-mobile text-headline-xl-mobile text-on-background">Paws &amp; Petals</h1>
<p class="font-body-md text-body-md text-secondary mt-2">Hệ thống chăm sóc thú cưng cao cấp</p>
</div>
<div class="bg-surface-container p-1 rounded-xl flex mb-8 animate-fade-in-up-delay-1">
<button class="flex-1 py-2.5 px-4 rounded-lg font-label-md text-label-md transition-all duration-200 tab-active" id="tab-login" onclick="switchTab('login')" type="button">Đăng nhập</button>
<button class="flex-1 py-2.5 px-4 rounded-lg font-label-md text-label-md transition-all duration-200 tab-inactive hover:text-on-surface" id="tab-register" onclick="switchTab('register')" type="button">Đăng ký</button>
</div>

<!-- Login Form -->
<form class="space-y-5 animate-fade-in-up-delay-2" id="form-login" autocomplete="off" novalidate>
<div>
<label class="block font-label-md text-label-md text-on-surface-variant mb-2" for="login-username">Tên đăng nhập hoặc Email</label>
<input class="w-full h-12 px-4 rounded-xl border border-outline-variant bg-surface-container-lowest input-focus-ring font-body-md text-body-md text-on-surface transition-all placeholder:text-outline" id="login-username" placeholder="Nhập tên đăng nhập hoặc email" type="text"/>
<p class="text-xs text-red-600 mt-1.5 hidden" id="err-login-username"></p>
</div>
<div>
<div class="flex items-center justify-between mb-2">
<label class="block font-label-md text-label-md text-on-surface-variant" for="login-password">Mật khẩu</label>
<button type="button" onclick="openForgotModal()" class="text-xs font-medium text-primary hover:underline">Quên mật khẩu?</button>
</div>
<div class="relative">
<input class="w-full h-12 pl-4 pr-12 rounded-xl border border-outline-variant bg-surface-container-lowest input-focus-ring font-body-md text-body-md text-on-surface transition-all placeholder:text-outline" id="login-password" placeholder="Nhập mật khẩu" type="password"/>
<button type="button" onclick="togglePassword('login-password', this)" aria-label="Hiện hoặc ẩn mật khẩu" class="absolute inset-y-0 right-0 px-3.5 flex items-center text-outline hover:text-primary transition-colors">
<span class="material-symbols-outlined text-[20px]">visibility</span>
</button>
</div>
<p class="text-xs text-red-600 mt-1.5 hidden" id="err-login-password"></p>
</div>
<p class="error-text" id="login-error"></p>
<div class="pt-2">
<button class="w-full h-14 bg-primary text-on-primary rounded-xl font-label-md text-label-md flex items-center justify-center transition-all duration-300 hover:-translate-y-1 hover:premium-shadow shadow-md" type="submit" id="login-submit-btn">Đăng nhập</button>
</div>
</form>

<!-- Register Form -->
<form class="space-y-5 hidden animate-fade-in-up-delay-2" id="form-register" autocomplete="off" novalidate>
<div>
<label class="block font-label-md text-label-md text-on-surface-variant mb-2" for="reg-name">Họ và tên</label>
<input class="w-full h-12 px-4 rounded-xl border border-outline-variant bg-surface-container-lowest input-focus-ring font-body-md text-body-md text-on-surface transition-all placeholder:text-outline" id="reg-name" placeholder="Nhập họ và tên" type="text"/>
<p class="text-xs text-red-600 mt-1.5 hidden" id="err-reg-name"></p>
</div>
<div>
<label class="block font-label-md text-label-md text-on-surface-variant mb-2" for="reg-username">Tên người dùng</label>
<input class="w-full h-12 px-4 rounded-xl border border-outline-variant bg-surface-container-lowest input-focus-ring font-body-md text-body-md text-on-surface transition-all placeholder:text-outline" id="reg-username" placeholder="Đặt tên đăng nhập" type="text"/>
<p class="text-xs text-red-600 mt-1.5 hidden" id="err-reg-username"></p>
</div>
<div>
<label class="block font-label-md text-label-md text-on-surface-variant mb-2" for="reg-email">Email</label>
<input class="w-full h-12 px-4 rounded-xl border border-outline-variant bg-surface-container-lowest input-focus-ring font-body-md text-body-md text-on-surface transition-all placeholder:text-outline" id="reg-email" placeholder="Nhập email của bạn" type="email"/>
<p class="text-xs text-red-600 mt-1.5 hidden" id="err-reg-email"></p>
</div>
<div>
<label class="block font-label-md text-label-md text-on-surface-variant mb-2" for="reg-password">Mật khẩu</label>
<div class="relative">
<input class="w-full h-12 pl-4 pr-12 rounded-xl border border-outline-variant bg-surface-container-lowest input-focus-ring font-body-md text-body-md text-on-surface transition-all placeholder:text-outline" id="reg-password" placeholder="Tạo mật khẩu (ít nhất 6 ký tự)" type="password"/>
<button type="button" onclick="togglePassword('reg-password', this)" aria-label="Hiện hoặc ẩn mật khẩu" class="absolute inset-y-0 right-0 px-3.5 flex items-center text-outline hover:text-primary transition-colors">
<span class="material-symbols-outlined text-[20px]">visibility</span>
</button>
</div>
<p class="text-xs text-red-600 mt-1.5 hidden" id="err-reg-password"></p>
</div>
<p class="error-text" id="register-error"></p>
<div class="pt-2">
<button class="w-full h-14 bg-primary text-on-primary rounded-xl font-label-md text-label-md flex items-center justify-center transition-all duration-300 hover:-translate-y-1 hover:premium-shadow shadow-md" type="submit" id="register-submit-btn">Tạo tài khoản</button>
</div>
<p class="font-label-sm text-label-sm text-secondary text-center mt-4 leading-relaxed">
Bằng việc đăng ký, bạn đồng ý với <a class="text-primary hover:underline transition-colors" href="/terms.php">Điều khoản dịch vụ</a> và <a class="text-primary hover:underline transition-colors" href="/privacy.php">Chính sách bảo mật</a> của chúng tôi.
</p>
</form>

<!-- Google Sign-In (chỉ hiển thị khi Google GSI render nút thành công) -->
<div id="google-auth-section" class="max-h-0 overflow-hidden opacity-0 pointer-events-none transition-opacity duration-300">
<div class="relative flex items-center justify-center my-5">
<div class="border-t border-outline-variant/50 w-full"></div>
<span class="bg-surface-container-lowest px-3 text-xs uppercase tracking-wider text-secondary whitespace-nowrap">Hoặc</span>
<div class="border-t border-outline-variant/50 w-full"></div>
</div>
<div id="g_id_onload"
     data-client_id="<?= htmlspecialchars(GOOGLE_CLIENT_ID) ?>"
     data-context="signin"
     data-ux_mode="popup"
     data-callback="handleGoogleCredential"
     data-auto_prompt="false">
</div>
<div class="flex justify-center">
<div class="g_id_signin" id="google-signin-slot"
     data-type="standard"
     data-shape="rectangular"
     data-theme="outline"
     data-text="continue_with"
     data-size="large"
     data-logo_alignment="left"
     data-width="360">
</div>
</div>
<p class="error-text text-center mt-2" id="google-error"></p>
<div id="google-pending-box" class="hidden mt-4 p-4 rounded-xl bg-amber-50 border border-amber-300 text-amber-900 text-sm leading-relaxed text-center"></div>
</div>
</main>
</div>
<footer class="w-full mt-8 pt-6 border-t border-outline-variant/30 flex flex-col items-center gap-2">
<div class="flex gap-4 font-label-sm text-label-sm text-secondary">
<a class="hover:text-primary transition-colors" href="/privacy.php">Chính sách bảo mật</a><span>•</span><a class="hover:text-primary transition-colors" href="/terms.php">Điều khoản dịch vụ</a>
</div>
<p class="font-label-sm text-label-sm text-outline">© 2026 Paws &amp; Petals. All rights reserved.</p>
</footer>
</div>
</div>
<!-- Modal Quên mật khẩu (3 bước: Tên tài khoản -> OTP 6 số -> Mật khẩu mới) -->
<div id="forgot-modal" class="fixed inset-0 z-50 hidden flex items-center justify-center p-4 bg-black/50 backdrop-blur-xs">
  <div class="bg-white rounded-2xl shadow-2xl w-full max-w-md p-7 relative border border-outline-variant/40">
    <button type="button" onclick="closeForgotModal()" class="absolute top-4 right-4 text-secondary hover:text-on-surface">
      <span class="material-symbols-outlined">close</span>
    </button>
    <h3 class="text-xl font-bold text-on-background mb-1">Quên mật khẩu</h3>
    <p class="text-sm text-secondary mb-5" id="forgot-subtitle">Nhập tên đăng nhập hoặc email cần khôi phục mật khẩu.</p>

    <!-- Bước 1: Nhập Tên đăng nhập hoặc Email -->
    <form id="form-forgot-step1" class="space-y-4" autocomplete="off" novalidate>
      <div>
        <label class="block text-sm font-semibold text-on-surface-variant mb-1.5" for="forgot-username">Tên đăng nhập hoặc Email</label>
        <input id="forgot-username" type="text" placeholder="Nhập tên đăng nhập hoặc email của bạn" class="w-full h-12 px-4 rounded-xl border border-outline-variant bg-surface-container-lowest input-focus-ring text-sm text-on-surface"/>
        <p class="text-xs text-red-600 mt-1.5 hidden" id="err-forgot-username"></p>
      </div>
      <p class="text-xs text-red-600 hidden" id="forgot-step1-error"></p>
      <button id="forgot-send-btn" type="submit" class="w-full h-12 bg-primary text-on-primary rounded-xl font-semibold text-sm hover:opacity-90 transition-all">Tiếp theo</button>
    </form>

    <!-- Bước 2: Nhập OTP 6 số + Đếm ngược 3 phút gửi lại -->
    <form id="form-forgot-step2" class="space-y-4 hidden" autocomplete="off" novalidate>
      <div class="p-3.5 rounded-xl bg-amber-50 border border-amber-200 text-xs text-amber-900 leading-relaxed" id="forgot-otp-info"></div>
      <div>
        <label class="block text-sm font-semibold text-on-surface-variant mb-1.5" for="forgot-otp">Mã OTP (6 chữ số)</label>
        <input id="forgot-otp" type="text" maxlength="6" inputmode="numeric" placeholder="Nhập 6 số từ email" class="w-full h-12 px-4 rounded-xl border border-outline-variant bg-surface-container-lowest input-focus-ring text-center tracking-[0.4em] font-bold text-base text-on-surface"/>
        <p class="text-xs text-red-600 mt-1.5 hidden" id="err-forgot-otp"></p>
      </div>
      <p class="text-xs text-red-600 hidden" id="forgot-step2-error"></p>
      <div class="flex gap-3 pt-1">
        <button id="forgot-resend-btn" type="button" onclick="resendForgotOtp()" disabled class="px-4 h-12 rounded-xl border border-outline-variant text-xs font-semibold text-secondary hover:bg-surface-container disabled:opacity-50 disabled:cursor-not-allowed whitespace-nowrap">Gửi lại (03:00)</button>
        <button id="forgot-verify-btn" type="submit" class="flex-1 h-12 bg-primary text-on-primary rounded-xl font-semibold text-sm hover:opacity-90 transition-all">Xác nhận OTP</button>
      </div>
    </form>

    <!-- Bước 3: Nhập mật khẩu mới & Xác nhận mật khẩu -->
    <form id="form-forgot-step3" class="space-y-4 hidden" autocomplete="off" novalidate>
      <div class="p-3 rounded-xl bg-emerald-50 border border-emerald-200 text-xs text-emerald-800">
        Xác thực OTP thành công! Vui lòng đặt mật khẩu mới cho tài khoản của bạn.
      </div>
      <div>
        <label class="block text-sm font-semibold text-on-surface-variant mb-1.5" for="forgot-new-password">Mật khẩu mới</label>
        <div class="relative">
          <input id="forgot-new-password" type="password" placeholder="Ít nhất 6 ký tự" class="w-full h-12 pl-4 pr-12 rounded-xl border border-outline-variant bg-surface-container-lowest input-focus-ring text-sm text-on-surface"/>
          <button type="button" onclick="togglePassword('forgot-new-password', this)" aria-label="Hiện hoặc ẩn mật khẩu" class="absolute inset-y-0 right-0 px-3.5 flex items-center text-outline hover:text-primary transition-colors">
            <span class="material-symbols-outlined text-[20px]">visibility</span>
          </button>
        </div>
        <p class="text-xs text-red-600 mt-1.5 hidden" id="err-forgot-new-password"></p>
      </div>
      <div>
        <label class="block text-sm font-semibold text-on-surface-variant mb-1.5" for="forgot-confirm-password">Xác nhận mật khẩu mới</label>
        <div class="relative">
          <input id="forgot-confirm-password" type="password" placeholder="Nhập lại mật khẩu mới" class="w-full h-12 pl-4 pr-12 rounded-xl border border-outline-variant bg-surface-container-lowest input-focus-ring text-sm text-on-surface"/>
          <button type="button" onclick="togglePassword('forgot-confirm-password', this)" aria-label="Hiện hoặc ẩn mật khẩu" class="absolute inset-y-0 right-0 px-3.5 flex items-center text-outline hover:text-primary transition-colors">
            <span class="material-symbols-outlined text-[20px]">visibility</span>
          </button>
        </div>
        <p class="text-xs text-red-600 mt-1.5 hidden" id="err-forgot-confirm-password"></p>
      </div>
      <p class="text-xs text-red-600 hidden" id="forgot-step3-error"></p>
      <button id="forgot-reset-btn" type="submit" class="w-full h-12 bg-primary text-on-primary rounded-xl font-semibold text-sm hover:opacity-90 transition-all">Đặt lại mật khẩu</button>
    </form>
  </div>
</div>

<script src="/assets/js/app.js?v=2"></script>
<script>
    function switchTab(tab) {
        const loginTab = document.getElementById('tab-login');
        const registerTab = document.getElementById('tab-register');
        const loginForm = document.getElementById('form-login');
        const registerForm = document.getElementById('form-register');

        if (tab === 'login') {
            loginTab.classList.add('tab-active'); loginTab.classList.remove('tab-inactive');
            registerTab.classList.remove('tab-active'); registerTab.classList.add('tab-inactive');
            loginForm.classList.remove('hidden'); registerForm.classList.add('hidden');
        } else {
            registerTab.classList.add('tab-active'); registerTab.classList.remove('tab-inactive');
            loginTab.classList.remove('tab-active'); loginTab.classList.add('tab-inactive');
            registerForm.classList.remove('hidden'); loginForm.classList.add('hidden');
        }
    }

    // Nếu URL có ?tab=register thì mở sẵn tab đăng ký
    if (new URLSearchParams(window.location.search).get('tab') === 'register') {
        switchTab('register');
    }

    // Nếu đã đăng nhập rồi -> chuyển thẳng về trang chủ
    if (Auth.isLoggedIn()) {
        window.location.href = Auth.isAdmin() ? '/admin/dashboard.php' : '/products.php';
    }

    // ===================== VALIDATION TỪNG Ô (BLUR + INPUT + SUBMIT) =====================
    const emailRegex = /^[^\s@]+@[^\s@]+\.[^\s@]+$/;

    function setFieldError(inputId, message) {
        const input = document.getElementById(inputId);
        const err = document.getElementById('err-' + inputId);
        if (!input || !err) return;
        if (message) {
            input.classList.add('input-error-ring');
            input.classList.remove('border-outline-variant');
            err.textContent = message;
            err.classList.remove('hidden');
        } else {
            input.classList.remove('input-error-ring');
            input.classList.add('border-outline-variant');
            err.textContent = '';
            err.classList.add('hidden');
        }
    }

    function togglePassword(inputId, btn) {
        const input = document.getElementById(inputId);
        if (!input) return;
        const isHidden = input.type === 'password';
        input.type = isHidden ? 'text' : 'password';
        const icon = btn && btn.querySelector('.material-symbols-outlined');
        if (icon) icon.textContent = isHidden ? 'visibility_off' : 'visibility';
    }

    // Chỉ hiện khối "Hoặc + Google Sign-In" khi nút Google thực sự render được (tránh chữ "Hoặc" đứng một mình nếu script bị chặn)
    (function initGoogleSectionVisibility() {
        const section = document.getElementById('google-auth-section');
        const slot = document.getElementById('google-signin-slot');
        if (!section || !slot) return;

        const revealIfRendered = () => {
            if (slot.querySelector('iframe, div[role="button"]')) {
                section.classList.remove('max-h-0', 'overflow-hidden', 'opacity-0', 'pointer-events-none');
                section.classList.add('mt-6', 'opacity-100');
                return true;
            }
            return false;
        };

        if (revealIfRendered()) return;
        const observer = new MutationObserver(() => {
            if (revealIfRendered()) observer.disconnect();
        });
        observer.observe(slot, { childList: true, subtree: true });
        setTimeout(() => { revealIfRendered(); observer.disconnect(); }, 8000);
    })();

    // Xoá sạch dữ liệu cũ trên form mỗi khi tải lại trang (F5 / back-forward cache)
    function clearAuthForms() {
        const fLogin = document.getElementById('form-login');
        const fReg = document.getElementById('form-register');
        if (fLogin) fLogin.reset();
        if (fReg) fReg.reset();
        ['login-username', 'login-password', 'reg-name', 'reg-username', 'reg-email', 'reg-password'].forEach((id) => {
            const el = document.getElementById(id);
            if (el) el.value = '';
            setFieldError(id, '');
        });
    }
    window.addEventListener('pageshow', clearAuthForms);
    document.addEventListener('DOMContentLoaded', clearAuthForms);

    const fieldValidators = {
        'login-username': (v) => v.trim() === '' ? 'Vui lòng nhập tên đăng nhập hoặc email.' : '',
        'login-password': (v) => v === '' ? 'Vui lòng nhập mật khẩu.' : '',
        'reg-name': (v) => v.trim() === '' ? 'Vui lòng nhập họ và tên.' : '',
        'reg-username': (v) => {
            const t = v.trim();
            if (t === '') return 'Vui lòng nhập tên người dùng.';
            if (t.length < 3) return 'Tên người dùng phải có ít nhất 3 ký tự.';
            return '';
        },
        'reg-email': (v) => {
            const t = v.trim();
            if (t === '') return 'Vui lòng nhập địa chỉ email.';
            if (!emailRegex.test(t)) return 'Địa chỉ email không đúng định dạng.';
            return '';
        },
        'reg-password': (v) => {
            if (v === '') return 'Vui lòng nhập mật khẩu.';
            if (v.length < 6) return 'Mật khẩu phải có ít nhất 6 ký tự.';
            return '';
        },
        'forgot-username': (v) => v.trim() === '' ? 'Vui lòng nhập tên đăng nhập hoặc email.' : '',
        'forgot-otp': (v) => {
            const t = v.trim();
            if (t === '') return 'Vui lòng nhập mã OTP 6 chữ số.';
            if (!/^\d{6}$/.test(t)) return 'Mã OTP phải gồm đúng 6 chữ số.';
            return '';
        },
        'forgot-new-password': (v) => {
            if (v === '') return 'Vui lòng nhập mật khẩu mới.';
            if (v.length < 6) return 'Mật khẩu mới phải có ít nhất 6 ký tự.';
            return '';
        },
        'forgot-confirm-password': (v) => {
            if (v === '') return 'Vui lòng xác nhận mật khẩu mới.';
            if (v !== document.getElementById('forgot-new-password').value) return 'Mật khẩu xác nhận không khớp.';
            return '';
        },
    };

    function validateField(inputId) {
        const input = document.getElementById(inputId);
        if (!input || !fieldValidators[inputId]) return true;
        const msg = fieldValidators[inputId](input.value);
        setFieldError(inputId, msg);
        return msg === '';
    }

    function validateFields(ids) {
        let firstInvalid = null;
        let allValid = true;
        for (const id of ids) {
            if (!validateField(id)) {
                allValid = false;
                if (!firstInvalid) firstInvalid = document.getElementById(id);
            }
        }
        if (firstInvalid) firstInvalid.focus();
        return allValid;
    }

    Object.keys(fieldValidators).forEach((id) => {
        const el = document.getElementById(id);
        if (!el) return;
        el.addEventListener('blur', () => validateField(id));
        el.addEventListener('input', () => {
            if (!document.getElementById('err-' + id).classList.contains('hidden')) {
                validateField(id);
            }
        });
    });

    document.getElementById('form-login').addEventListener('submit', async (e) => {
        e.preventDefault();
        const btn = document.getElementById('login-submit-btn');
        const errorEl = document.getElementById('login-error');
        errorEl.style.display = 'none';

        if (!validateFields(['login-username', 'login-password'])) {
            return;
        }

        const username = document.getElementById('login-username').value.trim();
        const password = document.getElementById('login-password').value;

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
            const pwInput = document.getElementById('login-password');
            if (pwInput) {
                pwInput.value = '';
                pwInput.focus();
            }
            return;
        }

        Auth.setToken(res.data.token);
        Auth.setUser(res.data.user);

        showToast('Đăng nhập thành công!');

        setTimeout(() => {
            window.location.href = res.data.user.role === 'admin' ? '/admin/dashboard.php' : '/products.php';
        }, 600);
    });

    document.getElementById('form-register').addEventListener('submit', async (e) => {
        e.preventDefault();
        const btn = document.getElementById('register-submit-btn');
        const errorEl = document.getElementById('register-error');
        errorEl.style.display = 'none';

        if (!validateFields(['reg-name', 'reg-username', 'reg-email', 'reg-password'])) {
            return;
        }

        const fullName = document.getElementById('reg-name').value.trim();
        const username = document.getElementById('reg-username').value.trim();
        const email = document.getElementById('reg-email').value.trim();
        const password = document.getElementById('reg-password').value;

        btn.disabled = true;
        btn.textContent = 'Đang tạo tài khoản...';

        const res = await apiRequest('/auth/register', {
            method: 'POST',
            body: JSON.stringify({ username, password, email, fullName }),
        });

        btn.disabled = false;
        btn.textContent = 'Tạo tài khoản';

        if (!res.success) {
            errorEl.textContent = res.message || 'Đăng ký thất bại.';
            errorEl.style.display = 'block';
            return;
        }

        showToast('Đăng ký thành công! Vui lòng đăng nhập.');
        switchTab('login');
        document.getElementById('login-username').value = username;
    });

    // ===================== QUÊN MẬT KHẨU (3 BƯỚC + COOLDOWN 3 PHÚT + OTP 5 PHÚT) =====================
    let forgotUsernameValue = '';
    let forgotVerifiedOtp = '';
    let resendTimerId = null;

    function stopResendTimer() {
        if (resendTimerId) {
            clearInterval(resendTimerId);
            resendTimerId = null;
        }
    }

    function startResendCooldown(seconds) {
        stopResendTimer();
        let left = Math.max(0, parseInt(seconds, 10) || 180);
        const btn = document.getElementById('forgot-resend-btn');

        const render = () => {
            if (left <= 0) {
                stopResendTimer();
                btn.disabled = false;
                btn.textContent = 'Gửi lại mã';
                return;
            }
            btn.disabled = true;
            const mm = String(Math.floor(left / 60)).padStart(2, '0');
            const ss = String(left % 60).padStart(2, '0');
            btn.textContent = `Gửi lại (${mm}:${ss})`;
        };

        render();
        if (left > 0) {
            resendTimerId = setInterval(() => {
                left--;
                render();
            }, 1000);
        }
    }

    function openForgotModal() {
        document.getElementById('forgot-modal').classList.remove('hidden');
        backToForgotStep1();
        document.getElementById('forgot-username').value = '';
        document.getElementById('forgot-username').focus();
    }

    function closeForgotModal() {
        stopResendTimer();
        document.getElementById('forgot-modal').classList.add('hidden');
    }

    function backToForgotStep1() {
        stopResendTimer();
        forgotUsernameValue = '';
        forgotVerifiedOtp = '';
        document.getElementById('form-forgot-step1').classList.remove('hidden');
        document.getElementById('form-forgot-step2').classList.add('hidden');
        document.getElementById('form-forgot-step3').classList.add('hidden');
        document.getElementById('forgot-subtitle').textContent = 'Nhập tên đăng nhập hoặc email cần khôi phục mật khẩu.';
        ['forgot-step1-error', 'forgot-step2-error', 'forgot-step3-error'].forEach((id) => document.getElementById(id).classList.add('hidden'));
        ['forgot-username', 'forgot-otp', 'forgot-new-password', 'forgot-confirm-password'].forEach((id) => setFieldError(id, ''));
    }

    async function requestForgotOtp(username) {
        return await apiRequest('/auth/forgot-password', {
            method: 'POST',
            body: JSON.stringify({ username }),
        });
    }

    document.getElementById('form-forgot-step1').addEventListener('submit', async (e) => {
        e.preventDefault();
        const errBox = document.getElementById('forgot-step1-error');
        errBox.classList.add('hidden');

        if (!validateFields(['forgot-username'])) return;

        const username = document.getElementById('forgot-username').value.trim();
        const btn = document.getElementById('forgot-send-btn');
        btn.disabled = true;
        btn.textContent = 'Đang xử lý...';

        const res = await requestForgotOtp(username);

        btn.disabled = false;
        btn.textContent = 'Tiếp theo';

        if (!res.success) {
            errBox.textContent = res.message || 'Không thể gửi mã OTP.';
            errBox.classList.remove('hidden');
            return;
        }

        forgotUsernameValue = username;
        const masked = (res.data && res.data.maskedEmail) ? res.data.maskedEmail : '********@gmail.com';
        const cooldown = (res.data && res.data.cooldownSeconds) ? res.data.cooldownSeconds : 180;

        document.getElementById('forgot-otp-info').innerHTML = `Đã gửi mã OTP 6 số (hiệu lực <strong>5 phút</strong>) tới email <strong>${masked}</strong>. Vui lòng kiểm tra hộp thư để nhập mã.`;
        document.getElementById('forgot-subtitle').textContent = 'Nhập mã OTP 6 số vừa được gửi về email của bạn.';
        document.getElementById('form-forgot-step1').classList.add('hidden');
        document.getElementById('form-forgot-step2').classList.remove('hidden');
        document.getElementById('forgot-otp').value = '';
        setFieldError('forgot-otp', '');
        document.getElementById('forgot-step2-error').classList.add('hidden');
        startResendCooldown(cooldown);
        document.getElementById('forgot-otp').focus();
    });

    async function resendForgotOtp() {
        if (!forgotUsernameValue) return;
        const errBox = document.getElementById('forgot-step2-error');
        errBox.classList.add('hidden');

        const btn = document.getElementById('forgot-resend-btn');
        btn.disabled = true;
        btn.textContent = 'Đang gửi...';

        const res = await requestForgotOtp(forgotUsernameValue);
        if (!res.success) {
            const left = res.data && res.data.cooldownRemaining ? res.data.cooldownRemaining : 0;
            if (left > 0) {
                startResendCooldown(left);
            } else {
                btn.disabled = false;
                btn.textContent = 'Gửi lại mã';
            }
            errBox.textContent = res.message || 'Không thể gửi lại mã OTP.';
            errBox.classList.remove('hidden');
            return;
        }

        startResendCooldown((res.data && res.data.cooldownSeconds) ? res.data.cooldownSeconds : 180);
        showToast('Đã gửi lại mã OTP mới!');
    }

    document.getElementById('form-forgot-step2').addEventListener('submit', async (e) => {
        e.preventDefault();
        const errBox = document.getElementById('forgot-step2-error');
        errBox.classList.add('hidden');

        if (!validateFields(['forgot-otp'])) return;

        const otp = document.getElementById('forgot-otp').value.trim();
        const btn = document.getElementById('forgot-verify-btn');
        btn.disabled = true;
        btn.textContent = 'Đang kiểm tra...';

        const res = await apiRequest('/auth/verify-reset-otp', {
            method: 'POST',
            body: JSON.stringify({ username: forgotUsernameValue, otp }),
        });

        btn.disabled = false;
        btn.textContent = 'Xác nhận OTP';

        if (!res.success) {
            errBox.textContent = res.message || 'Mã OTP không đúng.';
            errBox.classList.remove('hidden');
            return;
        }

        forgotVerifiedOtp = otp;
        stopResendTimer();
        document.getElementById('form-forgot-step2').classList.add('hidden');
        document.getElementById('form-forgot-step3').classList.remove('hidden');
        document.getElementById('forgot-subtitle').textContent = 'Nhập mật khẩu mới cho tài khoản của bạn.';
        document.getElementById('forgot-new-password').value = '';
        document.getElementById('forgot-confirm-password').value = '';
        setFieldError('forgot-new-password', '');
        setFieldError('forgot-confirm-password', '');
        document.getElementById('forgot-step3-error').classList.add('hidden');
        document.getElementById('forgot-new-password').focus();
    });

    document.getElementById('form-forgot-step3').addEventListener('submit', async (e) => {
        e.preventDefault();
        const errBox = document.getElementById('forgot-step3-error');
        errBox.classList.add('hidden');

        if (!validateFields(['forgot-new-password', 'forgot-confirm-password'])) return;

        const newPassword = document.getElementById('forgot-new-password').value;
        const btn = document.getElementById('forgot-reset-btn');
        btn.disabled = true;
        btn.textContent = 'Đang xử lý...';

        const res = await apiRequest('/auth/reset-password', {
            method: 'POST',
            body: JSON.stringify({ username: forgotUsernameValue, otp: forgotVerifiedOtp, newPassword }),
        });

        btn.disabled = false;
        btn.textContent = 'Đặt lại mật khẩu';

        if (!res.success) {
            errBox.textContent = res.message || 'Đặt lại mật khẩu thất bại.';
            errBox.classList.remove('hidden');
            return;
        }

        closeForgotModal();
        showToast('Đặt lại mật khẩu thành công! Hãy đăng nhập lại.');
    });

    async function handleGoogleCredential(response) {
        const errorEl = document.getElementById('google-error');
        const pendingBox = document.getElementById('google-pending-box');
        errorEl.style.display = 'none';
        pendingBox.classList.add('hidden');

        if (!response || !response.credential) {
            errorEl.textContent = 'Không nhận được thông tin xác thực từ Google.';
            errorEl.style.display = 'block';
            return;
        }

        const res = await apiRequest('/auth/google', {
            method: 'POST',
            body: JSON.stringify({ credential: response.credential }),
        });

        if (!res.success) {
            errorEl.textContent = res.message || 'Đăng nhập Google thất bại.';
            errorEl.style.display = 'block';
            return;
        }

        if (res.data && res.data.status === 'pending_verification') {
            pendingBox.innerHTML = `Chúng tôi đã gửi email xác nhận tới <strong>${res.data.email}</strong>.<br>Vui lòng mở Gmail và bấm nút <strong>Xác nhận &amp; Vào Shop</strong> (hiệu lực 15 phút) để hoàn tất đăng ký.`;
            pendingBox.classList.remove('hidden');
            showToast('Đã gửi email xác nhận!');
            return;
        }

        Auth.setToken(res.data.token);
        Auth.setUser(res.data.user);
        showToast('Đăng nhập Google thành công!');

        setTimeout(() => {
            window.location.href = res.data.user.role === 'admin' ? '/admin/dashboard.php' : '/products.php';
        }, 600);
    }
</script>
</body>
</html>
