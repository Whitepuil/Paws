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
<title>Paws &amp; Parlor - Đăng nhập / Đăng ký</title>
<script src="https://cdn.tailwindcss.com?plugins=forms,container-queries"></script>
<script src="https://accounts.google.com/gsi/client" async defer></script>
<link href="https://fonts.googleapis.com/css2?family=Inter:wght@300;400;500;600;700&amp;display=swap" rel="stylesheet"/>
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
                    "fontFamily": {"label-sm": ["Inter"],"body-lg": ["Inter"],"headline-lg": ["Inter"],"label-md": ["Inter"],"headline-xl": ["Inter"],"headline-xl-mobile": ["Inter"],"body-md": ["Inter"],"body-sm": ["Inter"],"headline-md": ["Inter"],"headline-lg-mobile": ["Inter"]},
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
        body { font-family: 'Inter', sans-serif; background-color: #ffffff; }
        .soft-shadow { box-shadow: 0 20px 40px -10px rgba(0, 0, 0, 0.05); }
        .premium-shadow { box-shadow: 0 10px 25px -5px rgba(144, 69, 33, 0.2), 0 8px 10px -6px rgba(144, 69, 33, 0.1); }
        .input-focus-ring:focus { outline: none; border-color: #904521; box-shadow: 0 0 0 3px rgba(144, 69, 33, 0.1); }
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
<img alt="High-end pet boutique" class="absolute inset-0 w-full h-full object-cover" src="/uploads/bgr auth 2.jpg"/>
<div class="absolute inset-0 bg-black/20 mix-blend-multiply"></div>
<div class="relative z-10 p-16 flex flex-col justify-end w-full h-full pb-[15%]">
<div class="glass-panel p-8 rounded-2xl max-w-lg animate-fade-in-up">
<div class="w-12 h-12 bg-white/20 rounded-xl flex items-center justify-center mb-4 backdrop-blur-sm border border-white/30">
<span class="material-symbols-outlined text-white" style="font-variation-settings: 'FILL' 1; font-size: 24px;">pets</span>
</div>
<h2 class="font-headline-xl text-headline-xl text-white mb-4 drop-shadow-md">Nơi thú cưng của bạn được tỏa sáng.</h2>
<p class="font-body-lg text-body-lg text-white/90 font-light">Trải nghiệm dịch vụ chăm sóc thú cưng đẳng cấp, tận tâm và chuyên nghiệp nhất với Paws &amp; Parlor.</p>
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
<h1 class="font-headline-xl-mobile text-headline-xl-mobile text-on-background">Paws &amp; Parlor</h1>
<p class="font-body-md text-body-md text-secondary mt-2">Hệ thống chăm sóc thú cưng cao cấp</p>
</div>
<div class="bg-surface-container p-1 rounded-xl flex mb-8 animate-fade-in-up-delay-1">
<button class="flex-1 py-2.5 px-4 rounded-lg font-label-md text-label-md transition-all duration-200 tab-active" id="tab-login" onclick="switchTab('login')" type="button">Đăng nhập</button>
<button class="flex-1 py-2.5 px-4 rounded-lg font-label-md text-label-md transition-all duration-200 tab-inactive hover:text-on-surface" id="tab-register" onclick="switchTab('register')" type="button">Đăng ký</button>
</div>

<!-- Login Form -->
<form class="space-y-6 animate-fade-in-up-delay-2" id="form-login">
<div>
<label class="block font-label-md text-label-md text-on-surface-variant mb-2" for="login-username">Tên người dùng</label>
<input class="w-full h-12 px-4 rounded-xl border border-outline-variant bg-surface-container-lowest input-focus-ring font-body-md text-body-md text-on-surface transition-all placeholder:text-outline" id="login-username" placeholder="Nhập tên đăng nhập" type="text" required/>
</div>
<div>
<label class="block font-label-md text-label-md text-on-surface-variant mb-2" for="login-password">Mật khẩu</label>
<input class="w-full h-12 px-4 rounded-xl border border-outline-variant bg-surface-container-lowest input-focus-ring font-body-md text-body-md text-on-surface transition-all placeholder:text-outline" id="login-password" placeholder="Nhập mật khẩu" type="password" required/>
</div>
<p class="error-text" id="login-error"></p>
<div class="pt-2">
<button class="w-full h-14 bg-primary text-on-primary rounded-xl font-label-md text-label-md flex items-center justify-center transition-all duration-300 hover:-translate-y-1 hover:premium-shadow shadow-md" type="submit" id="login-submit-btn">Đăng nhập</button>
</div>
</form>

<!-- Register Form -->
<form class="space-y-6 hidden animate-fade-in-up-delay-2" id="form-register">
<div>
<label class="block font-label-md text-label-md text-on-surface-variant mb-2" for="reg-name">Họ và tên</label>
<input class="w-full h-12 px-4 rounded-xl border border-outline-variant bg-surface-container-lowest input-focus-ring font-body-md text-body-md text-on-surface transition-all placeholder:text-outline" id="reg-name" placeholder="Nhập họ và tên" type="text" required/>
</div>
<div>
<label class="block font-label-md text-label-md text-on-surface-variant mb-2" for="reg-username">Tên người dùng</label>
<input class="w-full h-12 px-4 rounded-xl border border-outline-variant bg-surface-container-lowest input-focus-ring font-body-md text-body-md text-on-surface transition-all placeholder:text-outline" id="reg-username" placeholder="Đặt tên đăng nhập" type="text" required/>
</div>
<div>
<label class="block font-label-md text-label-md text-on-surface-variant mb-2" for="reg-email">Email</label>
<input class="w-full h-12 px-4 rounded-xl border border-outline-variant bg-surface-container-lowest input-focus-ring font-body-md text-body-md text-on-surface transition-all placeholder:text-outline" id="reg-email" placeholder="Nhập email của bạn" type="email" required/>
</div>
<div>
<label class="block font-label-md text-label-md text-on-surface-variant mb-2" for="reg-password">Mật khẩu</label>
<input class="w-full h-12 px-4 rounded-xl border border-outline-variant bg-surface-container-lowest input-focus-ring font-body-md text-body-md text-on-surface transition-all placeholder:text-outline" id="reg-password" placeholder="Tạo mật khẩu (ít nhất 6 ký tự)" type="password" required/>
</div>
<div>
<label class="block font-label-md text-label-md text-on-surface-variant mb-2" for="reg-password-confirm">Xác nhận mật khẩu</label>
<input class="w-full h-12 px-4 rounded-xl border border-outline-variant bg-surface-container-lowest input-focus-ring font-body-md text-body-md text-on-surface transition-all placeholder:text-outline" id="reg-password-confirm" placeholder="Nhập lại mật khẩu" type="password" required/>
</div>
<p class="error-text" id="register-error"></p>
<div class="pt-2">
<button class="w-full h-14 bg-primary text-on-primary rounded-xl font-label-md text-label-md flex items-center justify-center transition-all duration-300 hover:-translate-y-1 hover:premium-shadow shadow-md" type="submit" id="register-submit-btn">Tạo tài khoản</button>
</div>
<p class="font-label-sm text-label-sm text-secondary text-center mt-4 leading-relaxed">
Bằng việc đăng ký, bạn đồng ý với <a class="text-primary hover:underline transition-colors" href="#">Điều khoản dịch vụ</a> và <a class="text-primary hover:underline transition-colors" href="#">Chính sách bảo mật</a> của chúng tôi.
</p>
</form>

<!-- Google Sign-In -->
<div class="mt-6">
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
<div class="g_id_signin"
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
<a class="hover:text-primary transition-colors" href="#">Chính sách bảo mật</a><span>•</span><a class="hover:text-primary transition-colors" href="#">Điều khoản dịch vụ</a>
</div>
<p class="font-label-sm text-label-sm text-outline">© 2024 Paws &amp; Parlor. All rights reserved.</p>
</footer>
</div>
</div>
<script src="/assets/js/app.js"></script>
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

    document.getElementById('form-login').addEventListener('submit', async (e) => {
        e.preventDefault();
        const btn = document.getElementById('login-submit-btn');
        const errorEl = document.getElementById('login-error');
        errorEl.style.display = 'none';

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

        const fullName = document.getElementById('reg-name').value.trim();
        const username = document.getElementById('reg-username').value.trim();
        const email = document.getElementById('reg-email').value.trim();
        const password = document.getElementById('reg-password').value;
        const passwordConfirm = document.getElementById('reg-password-confirm').value;

        if (password !== passwordConfirm) {
            errorEl.textContent = 'Mật khẩu xác nhận không khớp.';
            errorEl.style.display = 'block';
            return;
        }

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
