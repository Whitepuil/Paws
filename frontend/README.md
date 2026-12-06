# 🐾 Paws & Petals — Website bán sản phẩm thú cưng

Paws & Petals là website thương mại điện tử dành cho sản phẩm thú cưng, được xây dựng bằng **PHP 8.3 thuần**, **MySQL 8.0**, **PDO** và JavaScript. Dự án gồm giao diện khách hàng, trang quản trị và REST API nội bộ; không sử dụng Composer hoặc framework PHP.

## ✨ Chức năng chính

### Khách hàng

- Đăng ký và đăng nhập bằng tài khoản/mật khẩu hoặc **Google OAuth** (kèm xác nhận email qua Gmail SMTP).
- **Quên mật khẩu OTP 3 bước**: nhập username → nhận và xác thực mã OTP 6 số (hiệu lực 5 phút, cooldown 3 phút, hiển thị email đã che) → đặt mật khẩu mới.
- Xem, tìm kiếm và lọc danh sách sản phẩm; xem chi tiết sản phẩm.
- Thêm sản phẩm vào giỏ hàng (kiểm tra giới hạn tồn kho), thay đổi số lượng hoặc xóa sản phẩm.
- Thanh toán COD với kiểm tra dữ liệu từng trường (địa chỉ nhận hàng, số điện thoại).
- Xem lịch sử, chi tiết đơn hàng (mã đơn `#PAWS-xxxxxx`) và gửi yêu cầu hủy đối với đơn hàng đang xử lý.

### Quản trị viên

- Đăng nhập tại `/admin/login.php` bằng tài khoản có quyền `admin`.
- Trang **Tổng quan**: doanh thu, khách hàng, đơn hàng, trạng thái đơn và sản phẩm sắp hết hàng.
- Quản lý **Sản phẩm**: thêm, sửa, xóa và tải ảnh sản phẩm.
- Quản lý **Đơn hàng**: xem, tìm kiếm, lọc và cập nhật trạng thái (`Processing`, `Completed`, `Cancelled`).
- Quản lý **Khách hàng**: xem danh sách, chi tiết và thống kê đơn hàng.
- Xử lý **Yêu cầu huỷ đơn**: duyệt hoặc từ chối (khi duyệt sẽ tự động hoàn lại tồn kho).

## 🧰 Công nghệ & Hạ tầng

- **Backend**: PHP 8.3 + Apache (`mod_rewrite`), PDO, JWT HS256 thuần, SMTP Gmail thuần (`includes/mailer.php`).
- **Database**: MySQL 8.0 (`paws_db`).
- **Frontend**: HTML, JavaScript, Tailwind CSS, Google Fonts và Material Symbols (CDN).
- **Container & Deploy**: Docker Compose (`name: paws`), AWS EC2 (`3.25.238.126`), HTTPS qua Netlify Reverse Proxy (`https://khuaai.netlify.app`), GitHub Actions CI/CD (`.github/workflows/ci-cd.yml`).

## 📁 Cấu trúc dự án

```text
Paws/
├── .github/workflows/ci-cd.yml   # PHP Lint, Docker smoke test & push GHCR
├── docker-compose.yml            # Môi trường local (web :8000, db :3306, phpMyAdmin :80)
├── docker-compose.prod.yml       # Môi trường production trên AWS EC2 (web :80, db)
├── Dockerfile                    # PHP 8.3 Apache image
├── netlify.toml                  # Reverse proxy HTTPS -> EC2
├── netlify-public/               # _redirects & index.html cho Netlify
├── sync-db-local.ps1             # Đồng bộ paws_db từ EC2 về MySQL local
└── frontend/
    ├── admin/                    # Trang quản trị & partials/sidebar.php
    ├── api/                      # REST API (auth, products, cart, orders, admin) & router index.php
    ├── assets/js/                # app.js (JWT paws_token/paws_user, API helper), admin.js
    ├── config/                   # config.php, database.php
    ├── database/schema.sql       # Schema paws_db đầy đủ & dữ liệu mẫu
    ├── includes/                 # models/, partials/, auth_middleware.php, jwt.php, mailer.php, response.php
    ├── uploads/                  # Ảnh sản phẩm
    ├── auth.php, verify-google.php, products.php, product-detail.php
    ├── cart.php, checkout.php, order-success.php, orders.php, index.php
    └── .htaccess
```

## ⚙️ Chạy dự án trên máy cá nhân (Docker)

```bash
docker compose up -d --build
```

Sau khi khởi động:
- Website: `http://localhost:8000/products.php`
- Trang quản trị: `http://localhost:8000/admin/login.php`
- phpMyAdmin: `http://127.0.0.1`

Đồng bộ dữ liệu từ AWS EC2 về MySQL local (`paws-db-1`):

```powershell
.\sync-db-local.ps1
```

## 🎨 Build Tailwind CSS (không cần Node/npm)

Dự án dùng **Tailwind Standalone CLI** (`tools/tailwindcss.exe`, không commit lên Git) để build sẵn `frontend/assets/css/tailwind.css`. Vì Docker image không tự build CSS, **mỗi khi thêm class Tailwind mới trong `.php` hoặc `.js`, hãy chạy lại lệnh build và commit file `frontend/assets/css/tailwind.css`**:

```powershell
# Tải CLI (chỉ cần 1 lần trên máy mới):
New-Item -ItemType Directory -Path .\tools -Force | Out-Null
Invoke-WebRequest -Uri "https://github.com/tailwindlabs/tailwindcss/releases/download/v3.4.17/tailwindcss-windows-x64.exe" -OutFile .\tools\tailwindcss.exe

# Build production (minify):
.\tools\tailwindcss.exe -c .\tailwind.config.js -i .\frontend\assets\css\input.css -o .\frontend\assets\css\tailwind.css --minify

# Chế độ watch khi đang code:
.\tools\tailwindcss.exe -c .\tailwind.config.js -i .\frontend\assets\css\input.css -o .\frontend\assets\css\tailwind.css --watch
```

## 👤 Tài khoản mẫu trong `database/schema.sql`

- **Admin**: `admin` / `admin123` (`admin@pawspetals.vn`)
- **Khách hàng mẫu**: `user1` (`user1@pawspetals.vn`)

> Không dùng mật khẩu mặc định hoặc `JWT_SECRET` mặc định trên môi trường thật; cấu hình qua biến môi trường / file `.env` (`APP_URL`, `SMTP_HOST`, `SMTP_PORT`, `SMTP_USER`, `SMTP_PASS`, `SMTP_FROM_NAME`, `JWT_SECRET`, `GOOGLE_CLIENT_ID`).

## 🔌 API chính (`/api/*`)

| Nhóm | Endpoints |
|---|---|
| **Auth** | `POST /api/auth/register`, `/login`, `/google`, `/forgot-password`, `/verify-reset-otp`, `/reset-password` |
| **Products** | `GET /api/products`, `GET/PUT/DELETE /api/products/{id}`, `POST /api/products` |
| **Cart** | `GET /api/cart`, `POST /api/cart/items`, `PUT/DELETE /api/cart/items/{cartItemId}` |
| **Orders** | `GET/POST /api/orders`, `GET /api/orders/{id}`, `POST /api/orders/{id}/cancel-request` |
| **Admin** | `GET /api/admin/users`, `GET /api/admin/users/{id}`, `POST /api/admin/upload-image`, `GET /api/admin/orders`, `POST /api/admin/orders/{id}/status`, `GET /api/admin/cancel-requests`, `POST /api/admin/cancel-requests/{id}/review` |
