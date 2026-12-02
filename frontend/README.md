# 🐾 Paws & Petals — Website bán sản phẩm thú cưng

Paws & Petals là website thương mại điện tử dành cho sản phẩm thú cưng, được xây dựng bằng **PHP thuần**, **MySQL**, **PDO** và JavaScript. Dự án gồm giao diện khách hàng, trang quản trị và REST API nội bộ; không sử dụng Composer hoặc framework PHP.

## ✨ Chức năng chính

### Khách hàng

- Đăng ký và đăng nhập tài khoản.
- Xem, tìm kiếm và lọc danh sách sản phẩm.
- Xem chi tiết sản phẩm.
- Thêm sản phẩm vào giỏ hàng, thay đổi số lượng hoặc xóa sản phẩm.
- Thanh toán theo hình thức COD với địa chỉ nhận hàng và số điện thoại.
- Xem lịch sử và chi tiết đơn hàng.
- Gửi yêu cầu hủy đối với đơn hàng đang xử lý.
- Xem trạng thái xử lý và ghi chú phản hồi của quản trị viên.

### Quản trị viên

- Đăng nhập bằng tài khoản có quyền `admin`.
- Xem dashboard: doanh thu, khách hàng, đơn hàng, trạng thái đơn và sản phẩm sắp hết hàng.
- Thêm, sửa, xóa và tải ảnh sản phẩm.
- Xem danh sách và chi tiết khách hàng, bao gồm thống kê đơn hàng.
- Xem, tìm kiếm và lọc toàn bộ đơn hàng.
- Chuyển trạng thái đơn hàng giữa `Processing`, `Completed` và `Cancelled`.
- Xem, duyệt hoặc từ chối yêu cầu hủy đơn; khi duyệt, tồn kho được hoàn lại.

## 🧰 Công nghệ sử dụng

- PHP 8+ và PDO.
- MySQL hoặc MariaDB.
- Apache và `mod_rewrite`.
- HTML, JavaScript và Tailwind CSS qua CDN.
- JWT HS256 được cài đặt trực tiếp trong dự án.
- Google Fonts và Material Symbols qua CDN.

> Giao diện cần kết nối Internet để tải Tailwind CSS, Google Fonts và Material Symbols từ CDN.

## 📁 Cấu trúc dự án

```text
Paws-Petals-main/
├── admin/
│   ├── partials/sidebar.php
│   ├── cancel_requests.php       # Xử lý yêu cầu hủy đơn
│   ├── dashboard.php             # Trang tổng quan
│   ├── login.php                 # Đăng nhập quản trị
│   ├── orders.php                # Quản lý đơn hàng
│   ├── products.php              # CRUD sản phẩm
│   └── users.php                 # Danh sách và chi tiết khách hàng
├── api/
│   ├── admin/                    # API quản trị
│   ├── auth/                     # API đăng ký, đăng nhập
│   ├── cart/                     # API giỏ hàng
│   ├── orders/                   # API đơn hàng và yêu cầu hủy
│   ├── products/                 # API sản phẩm
│   ├── .htaccess
│   └── index.php                 # Router REST API
├── assets/js/
│   ├── admin.js                  # Kiểm tra quyền quản trị
│   └── app.js                    # JWT, API helper, toast, giỏ hàng
├── config/
│   ├── config.php                # Cấu hình ứng dụng và JWT
│   └── database.php              # Cấu hình kết nối MySQL
├── database/schema.sql           # CSDL cơ bản và dữ liệu mẫu
├── includes/
│   ├── models/
│   │   ├── CancelRequest.php
│   │   ├── Cart.php
│   │   ├── Order.php
│   │   ├── Product.php
│   │   └── User.php
│   ├── partials/                 # Header, footer, favicon
│   ├── auth_middleware.php
│   ├── jwt.php
│   └── response.php
├── uploads/                      # Ảnh sản phẩm
├── auth.php
├── cart.php
├── checkout.php
├── index.php
├── order-success.php
├── orders.php
├── product-detail.php
├── products.php
├── reset_admin_password.php
└── .htaccess
```

## ⚙️ Cài đặt trên máy cá nhân

### 1. Yêu cầu môi trường

- PHP 8.0 trở lên.
- Extension PHP: `pdo`, `pdo_mysql`, `fileinfo`.
- MySQL hoặc MariaDB.
- Apache có bật `mod_rewrite` và cho phép đọc `.htaccess` (`AllowOverride All`).

Có thể chạy dự án bằng XAMPP, Laragon hoặc một máy chủ LAMP tương đương.

### 2. Đưa dự án vào thư mục web server

Ví dụ với XAMPP trên Windows:

```text
C:\xampp\htdocs\Paws-Petals-main
```

Ví dụ với Apache trên Linux:

```text
/var/www/html/Paws-Petals-main
```

Dự án hiện sử dụng đường dẫn tuyệt đối như `/api` và `/uploads`. Cấu hình phù hợp nhất là đặt dự án tại **Document Root** hoặc tạo Virtual Host trỏ trực tiếp đến thư mục dự án.

### 3. Tạo cơ sở dữ liệu

Chạy file:

```bash
mysql -u root -p < database/schema.sql
```

File này tạo database mặc định:

```text
petshop_db
```

### 4. Bổ sung cấu trúc cho chức năng yêu cầu hủy

Mã nguồn hiện có chức năng yêu cầu hủy đơn, nhưng `database/schema.sql` chưa chứa các cột và bảng tương ứng. Sau khi import schema, chạy thêm SQL sau:

```sql
USE petshop_db;

ALTER TABLE `Order`
    ADD COLUMN cancelStatus ENUM('none', 'pending', 'approved', 'rejected')
        NOT NULL DEFAULT 'none' AFTER status,
    ADD COLUMN cancelNote VARCHAR(500) NULL AFTER cancelStatus;

CREATE TABLE IF NOT EXISTS CancelRequest (
    requestId INT AUTO_INCREMENT PRIMARY KEY,
    orderId INT NOT NULL UNIQUE,
    userId INT NOT NULL,
    reason VARCHAR(500) NOT NULL,
    status ENUM('pending', 'approved', 'rejected') NOT NULL DEFAULT 'pending',
    requestedAt DATETIME NOT NULL DEFAULT CURRENT_TIMESTAMP,
    reviewedAt DATETIME NULL,
    reviewedBy INT NULL,
    adminNote VARCHAR(500) NULL,
    CONSTRAINT fk_cancel_order
        FOREIGN KEY (orderId) REFERENCES `Order`(orderId) ON DELETE CASCADE,
    CONSTRAINT fk_cancel_user
        FOREIGN KEY (userId) REFERENCES User(userId) ON DELETE CASCADE,
    CONSTRAINT fk_cancel_admin
        FOREIGN KEY (reviewedBy) REFERENCES User(userId) ON DELETE SET NULL
) ENGINE=InnoDB;
```

Nếu các cột đã tồn tại, không chạy lại hai lệnh `ADD COLUMN`.

### 5. Cấu hình kết nối database

Mở `config/database.php` và chỉnh theo môi trường:

```php
define('DB_HOST', 'localhost');
define('DB_NAME', 'petshop_db');
define('DB_USER', 'root');
define('DB_PASS', '123456');
define('DB_CHARSET', 'utf8mb4');
```

Giá trị `DB_PASS` trong repository hiện là `123456`. Hãy thay bằng mật khẩu MySQL thực tế trên máy triển khai.

### 6. Cấu hình bảo mật

Trong `config/config.php`, thay khóa JWT mặc định:

```php
define('JWT_SECRET', 'petshop_super_secret_key_2026_change_me');
```

Không sử dụng khóa mặc định khi triển khai thật. Đồng thời nên tắt hiển thị lỗi cho người dùng và chỉ ghi lỗi vào log.

### 7. Cấp quyền thư mục upload

Linux:

```bash
chmod -R 755 uploads
```

Tài khoản chạy Apache/PHP cũng phải có quyền ghi vào thư mục này để chức năng tải ảnh hoạt động.

### 8. Truy cập website

Khi Virtual Host hoặc Document Root đã trỏ vào thư mục dự án:

```text
http://localhost/products.php
http://localhost/admin/login.php
```

Trang `index.php` tự chuyển hướng đến `products.php`.

## 👤 Tài khoản quản trị mẫu

Dữ liệu mẫu trong `database/schema.sql` hiện dùng:

```text
Username: admin
Password: password
```

Hash đang lưu trong schema là hash mẫu phổ biến của chuỗi `password`, **không phải** `admin123`.

Có thể đổi mật khẩu bằng cách chỉnh và chạy `reset_admin_password.php`, hoặc tạo hash mới:

```php
<?php
echo password_hash('mat_khau_moi', PASSWORD_BCRYPT);
```

Sau đó cập nhật database:

```sql
UPDATE User
SET passwordHash = '<hash_moi>'
WHERE username = 'admin';
```

Sau khi sử dụng, nên xóa hoặc chặn truy cập công khai vào `reset_admin_password.php`.

## 🔐 Xác thực và phân quyền

Sau khi đăng nhập, API trả về JWT. Frontend lưu token trong `localStorage` và gửi kèm request:

```http
Authorization: Bearer <token>
```

- `verifyToken()` kiểm tra người dùng đã đăng nhập.
- `verifyAdminToken()` yêu cầu token hợp lệ và `role = admin`.
- Token mặc định hết hạn sau 24 giờ, theo `JWT_EXPIRE` trong `config/config.php`.

## 🔌 API chính

Các endpoint được định tuyến qua `api/index.php` và `api/.htaccess`.

### Authentication

| Method | Endpoint | Quyền | Chức năng |
|---|---|---|---|
| POST | `/api/auth/register` | Công khai | Đăng ký người dùng |
| POST | `/api/auth/login` | Công khai | Đăng nhập và nhận JWT |

### Products

| Method | Endpoint | Quyền | Chức năng |
|---|---|---|---|
| GET | `/api/products` | Công khai | Danh sách sản phẩm |
| GET | `/api/products/{id}` | Công khai | Chi tiết sản phẩm |
| POST | `/api/products` | Admin | Tạo sản phẩm |
| PUT | `/api/products/{id}` | Admin | Cập nhật sản phẩm |
| DELETE | `/api/products/{id}` | Admin | Xóa sản phẩm |

### Cart

| Method | Endpoint | Quyền | Chức năng |
|---|---|---|---|
| GET | `/api/cart` | User | Lấy giỏ hàng |
| POST | `/api/cart/items` | User | Thêm sản phẩm |
| PUT | `/api/cart/items/{cartItemId}` | User | Đổi số lượng |
| DELETE | `/api/cart/items/{cartItemId}` | User | Xóa sản phẩm |

### Orders

| Method | Endpoint | Quyền | Chức năng |
|---|---|---|---|
| POST | `/api/orders` | User | Tạo đơn hàng |
| GET | `/api/orders` | User | Lịch sử đơn hàng |
| GET | `/api/orders/{id}` | User/Admin | Chi tiết đơn hàng |
| POST | `/api/orders/{id}/cancel-request` | User | Gửi yêu cầu hủy |

### Admin

| Method | Endpoint | Chức năng |
|---|---|---|
| GET | `/api/admin/users` | Danh sách khách hàng |
| GET | `/api/admin/users/{id}` | Chi tiết và thống kê khách hàng |
| POST | `/api/admin/upload-image` | Upload ảnh sản phẩm |
| GET | `/api/admin/orders` | Danh sách, lọc và tìm đơn hàng |
| POST | `/api/admin/orders/{id}/status` | Cập nhật trạng thái đơn |
| GET | `/api/admin/cancel-requests` | Danh sách yêu cầu hủy |
| POST | `/api/admin/cancel-requests/{id}/review` | Duyệt hoặc từ chối yêu cầu hủy |

## 🔄 Luồng xử lý đơn hàng

1. Người dùng thêm sản phẩm vào giỏ.
2. Khi checkout, hệ thống kiểm tra giỏ hàng và tồn kho mới nhất.
3. Hệ thống tạo `Order` và `OrderItem`, trừ tồn kho rồi xóa giỏ hàng trong một transaction.
4. Đơn mới có trạng thái `Processing`.
5. Admin có thể chuyển đơn sang `Completed` hoặc `Cancelled`.
6. Người dùng có thể gửi yêu cầu hủy khi đơn vẫn đang xử lý.
7. Nếu admin duyệt yêu cầu hủy, đơn chuyển sang `Cancelled` và số lượng sản phẩm được cộng lại vào kho.

`OrderItem.priceAtPurchase` lưu giá tại thời điểm mua nên không bị thay đổi khi giá sản phẩm được cập nhật sau đó.

## ⚠️ Lưu ý trước khi triển khai

- Không commit mật khẩu database hoặc JWT secret thật lên GitHub.
- Không dùng tài khoản admin và mật khẩu mẫu trên môi trường production.
- Nên dùng HTTPS vì JWT được lưu trong trình duyệt.
- Cần kiểm tra kỹ quyền ghi của `uploads/`.
- Các ảnh mẫu trong schema sử dụng URL bên ngoài và có thể ngừng hoạt động.
- File `backup-2026-07-02.tar.gz` không cần thiết cho quá trình chạy ứng dụng; cân nhắc loại khỏi repository công khai nếu chứa dữ liệu hoặc cấu hình nhạy cảm.
- Giá tiền đang dùng kiểu `DOUBLE`; với hệ thống thực tế nên cân nhắc chuyển sang `DECIMAL` để tránh sai số số thực.

## 📄 Giấy phép

Repository hiện chưa khai báo giấy phép sử dụng. Hãy bổ sung file `LICENSE` trước khi phát hành công khai nếu cần.
