<?php
/**
 * Model User
 * Phương thức: register() : bool, login() : string (token)
 */

class User
{
    private PDO $db;

    public function __construct()
    {
        $this->db = getDbConnection();
    }

    /**
     * register() : bool
     * Hash password bằng bcrypt trước khi lưu. Mặc định role = "user".
     */
    public function register(string $username, string $password, string $email, string $fullName): array
    {
        // Kiểm tra username / email đã tồn tại chưa
        $stmt = $this->db->prepare("SELECT userId FROM User WHERE username = ? OR email = ?");
        $stmt->execute([$username, $email]);
        if ($stmt->fetch()) {
            return ['success' => false, 'message' => 'Username hoặc Email đã được sử dụng.'];
        }

        $passwordHash = password_hash($password, PASSWORD_BCRYPT);

        $stmt = $this->db->prepare(
            "INSERT INTO User (username, passwordHash, email, fullName, role) VALUES (?, ?, ?, ?, 'user')"
        );
        $ok = $stmt->execute([$username, $passwordHash, $email, $fullName]);

        if (!$ok) {
            return ['success' => false, 'message' => 'Đăng ký thất bại, vui lòng thử lại.'];
        }

        return ['success' => true, 'userId' => (int)$this->db->lastInsertId()];
    }

    /**
     * login() : string (token)
     * Hỗ trợ đăng nhập bằng username hoặc email.
     * So sánh bcrypt.compare(password, passwordHash). Nếu đúng -> cấp JWT { userId, role }.
     */
    public function login(string $identifier, string $password): array
    {
        $stmt = $this->db->prepare("SELECT * FROM User WHERE username = ? OR email = ? LIMIT 1");
        $stmt->execute([$identifier, $identifier]);
        $user = $stmt->fetch();

        if (!$user) {
            return ['success' => false, 'message' => 'Tên đăng nhập/email hoặc mật khẩu không đúng.'];
        }

        if (empty($user['passwordHash'])) {
            return ['success' => false, 'message' => 'Tài khoản này sử dụng đăng nhập Google. Vui lòng bấm Đăng nhập bằng Google.'];
        }

        if (!password_verify($password, $user['passwordHash'])) {
            return ['success' => false, 'message' => 'Tên đăng nhập/email hoặc mật khẩu không đúng.'];
        }

        return $this->issueAuthResult($user);
    }

    /**
     * Đăng nhập / đăng ký bằng Google:
     * - Tài khoản đã xác nhận (isVerified = 1): đăng nhập thẳng.
     * - Tài khoản mới hoặc chưa xác nhận: tạo token xác nhận gửi email, chỉ cho vào shop khi bấm xác nhận.
     */
    public function loginWithGoogle(string $googleId, string $email, string $fullName): array
    {
        $stmt = $this->db->prepare("SELECT * FROM User WHERE googleId = ?");
        $stmt->execute([$googleId]);
        $user = $stmt->fetch();

        if (!$user) {
            $stmt = $this->db->prepare("SELECT * FROM User WHERE email = ?");
            $stmt->execute([$email]);
            $user = $stmt->fetch();
        }

        if ($user && (int)($user['isVerified'] ?? 1) === 1) {
            if (empty($user['googleId'])) {
                $upd = $this->db->prepare("UPDATE User SET googleId = ? WHERE userId = ?");
                $upd->execute([$googleId, $user['userId']]);
                $user['googleId'] = $googleId;
            }
            $auth = $this->issueAuthResult($user);
            $auth['status'] = 'logged_in';
            return $auth;
        }

        $verifyToken = bin2hex(random_bytes(32));
        $verifyExpiresAt = date('Y-m-d H:i:s', time() + 900); // 15 phút
        $displayName = trim($fullName) !== '' ? trim($fullName) : explode('@', $email)[0];

        if ($user) {
            $upd = $this->db->prepare(
                "UPDATE User SET googleId = ?, verifyToken = ?, verifyExpiresAt = ? WHERE userId = ?"
            );
            $upd->execute([$googleId, $verifyToken, $verifyExpiresAt, $user['userId']]);
        } else {
            $username = $this->generateUniqueUsername($email);
            $ins = $this->db->prepare(
                "INSERT INTO User (username, passwordHash, googleId, email, fullName, role, isVerified, verifyToken, verifyExpiresAt)
                 VALUES (?, NULL, ?, ?, ?, 'user', 0, ?, ?)"
            );
            if (!$ins->execute([$username, $googleId, $email, $displayName, $verifyToken, $verifyExpiresAt])) {
                return ['success' => false, 'message' => 'Không thể tạo tài khoản Google, vui lòng thử lại.'];
            }
        }

        return [
            'success' => true,
            'status' => 'pending_verification',
            'email' => $email,
            'fullName' => $displayName,
            'verifyToken' => $verifyToken,
        ];
    }

    /**
     * Xác nhận link từ email khi đăng ký bằng Google -> kích hoạt & cấp JWT đăng nhập
     */
    public function verifyGoogleToken(string $token): array
    {
        if (trim($token) === '') {
            return ['success' => false, 'message' => 'Thiếu mã xác nhận.'];
        }

        $stmt = $this->db->prepare("SELECT * FROM User WHERE verifyToken = ?");
        $stmt->execute([$token]);
        $user = $stmt->fetch();

        if (!$user) {
            return ['success' => false, 'message' => 'Liên kết xác nhận không hợp lệ hoặc đã được sử dụng.'];
        }

        if (empty($user['verifyExpiresAt']) || strtotime($user['verifyExpiresAt']) < time()) {
            return ['success' => false, 'message' => 'Liên kết xác nhận đã hết hạn. Vui lòng quay lại trang đăng nhập và bấm Google lại.'];
        }

        $upd = $this->db->prepare(
            "UPDATE User SET isVerified = 1, verifyToken = NULL, verifyExpiresAt = NULL WHERE userId = ?"
        );
        $upd->execute([$user['userId']]);
        $user['isVerified'] = 1;

        return $this->issueAuthResult($user);
    }

    /**
     * Che email: hiện tối đa 5 ký tự cuối trước @, che phần đầu bằng dấu *
     * Ví dụ: khang0911181204@gmail.com -> **********181204@gmail.com
     */
    public static function maskEmail(string $email): string
    {
        $parts = explode('@', $email, 2);
        if (count($parts) !== 2) return '*****@***.***';
        [$local, $domain] = $parts;
        $len = strlen($local);
        if ($len <= 2) {
            return str_repeat('*', $len) . '@' . $domain;
        }
        $visible = $len > 5 ? 5 : max(2, $len - 2);
        $maskedLen = max(5, $len - $visible);
        return str_repeat('*', $maskedLen) . substr($local, -$visible) . '@' . $domain;
    }

    /**
     * Tạo mã OTP 6 số theo username hoặc email (hiệu lực 5 phút, cooldown gửi lại 3 phút, tối đa 5 lần nhập sai)
     */
    public function createPasswordResetOtpByUsername(string $identifier): array
    {
        $stmt = $this->db->prepare("SELECT userId, username, email, fullName, role, resetOtpExpiresAt FROM User WHERE username = ? OR email = ? LIMIT 1");
        $stmt->execute([$identifier, $identifier]);
        $user = $stmt->fetch();

        // Không tiết lộ tài khoản có tồn tại hay không (chống dò tài khoản/email)
        if (!$user || $user['role'] === 'admin') {
            return [
                'success' => true,
                'shouldSend' => false,
                'maskedEmail' => '********@gmail.com',
                'cooldownSeconds' => 180,
            ];
        }

        // Kiểm tra cooldown 3 phút (180 giây) dựa trên thời điểm gửi trước đó (expiresAt - 300s)
        if (!empty($user['resetOtpExpiresAt'])) {
            $sentAt = strtotime($user['resetOtpExpiresAt']) - 300;
            $elapsed = time() - $sentAt;
            if ($elapsed >= 0 && $elapsed < 180) {
                $remaining = 180 - $elapsed;
                return [
                    'success' => false,
                    'cooldown' => true,
                    'cooldownRemaining' => $remaining,
                    'message' => "Vui lòng đợi {$remaining} giây nữa mới có thể yêu cầu gửi lại mã OTP.",
                ];
            }
        }

        $otp = str_pad((string)random_int(0, 999999), 6, '0', STR_PAD_LEFT);
        $otpHash = password_hash($otp, PASSWORD_BCRYPT);
        $expiresAt = date('Y-m-d H:i:s', time() + 300); // 5 phút

        $upd = $this->db->prepare(
            "UPDATE User SET resetOtpHash = ?, resetOtpExpiresAt = ?, resetOtpAttempts = 0 WHERE userId = ?"
        );
        $upd->execute([$otpHash, $expiresAt, $user['userId']]);

        return [
            'success' => true,
            'shouldSend' => true,
            'username' => $user['username'],
            'email' => $user['email'],
            'fullName' => $user['fullName'],
            'maskedEmail' => self::maskEmail($user['email']),
            'otp' => $otp,
            'cooldownSeconds' => 180,
        ];
    }

    /**
     * Kiểm tra mã OTP 6 số theo username hoặc email (Bước 2 trước khi sang bước nhập mật khẩu mới)
     */
    public function verifyPasswordResetOtp(string $identifier, string $otp): array
    {
        $stmt = $this->db->prepare(
            "SELECT userId, resetOtpHash, resetOtpExpiresAt, resetOtpAttempts FROM User WHERE username = ? OR email = ? LIMIT 1"
        );
        $stmt->execute([$identifier, $identifier]);
        $user = $stmt->fetch();

        if (!$user || empty($user['resetOtpHash'])) {
            return ['success' => false, 'message' => 'Mã OTP không đúng hoặc đã hết hiệu lực.'];
        }

        if (empty($user['resetOtpExpiresAt']) || strtotime($user['resetOtpExpiresAt']) < time()) {
            $this->db->prepare("UPDATE User SET resetOtpHash = NULL, resetOtpExpiresAt = NULL, resetOtpAttempts = 0 WHERE userId = ?")
                     ->execute([$user['userId']]);
            return ['success' => false, 'message' => 'Mã OTP đã hết hạn (quá 5 phút). Vui lòng gửi lại mã mới.'];
        }

        $attempts = (int)($user['resetOtpAttempts'] ?? 0);
        if ($attempts >= 5) {
            $this->db->prepare("UPDATE User SET resetOtpHash = NULL, resetOtpExpiresAt = NULL, resetOtpAttempts = 0 WHERE userId = ?")
                     ->execute([$user['userId']]);
            return ['success' => false, 'message' => 'Bạn đã nhập sai quá 5 lần. Vui lòng yêu cầu mã OTP mới.'];
        }

        if (!password_verify($otp, $user['resetOtpHash'])) {
            $attempts++;
            if ($attempts >= 5) {
                $this->db->prepare("UPDATE User SET resetOtpHash = NULL, resetOtpExpiresAt = NULL, resetOtpAttempts = 0 WHERE userId = ?")
                         ->execute([$user['userId']]);
                return ['success' => false, 'message' => 'Mã OTP không đúng. Bạn đã nhập sai quá 5 lần, vui lòng gửi lại mã mới.'];
            }
            $this->db->prepare("UPDATE User SET resetOtpAttempts = ? WHERE userId = ?")
                     ->execute([$attempts, $user['userId']]);
            $left = 5 - $attempts;
            return ['success' => false, 'message' => "Mã OTP không đúng. Bạn còn {$left} lần thử."];
        }

        return ['success' => true, 'userId' => (int)$user['userId']];
    }

    /**
     * Xác thực lại OTP theo username và cập nhật mật khẩu mới (Bước 3)
     */
    public function resetPasswordWithOtp(string $username, string $otp, string $newPassword): array
    {
        if (strlen($newPassword) < 6) {
            return ['success' => false, 'message' => 'Mật khẩu mới phải có ít nhất 6 ký tự.'];
        }

        $check = $this->verifyPasswordResetOtp($username, $otp);
        if (!$check['success']) {
            return $check;
        }

        $newHash = password_hash($newPassword, PASSWORD_BCRYPT);
        $this->db->prepare(
            "UPDATE User SET passwordHash = ?, resetOtpHash = NULL, resetOtpExpiresAt = NULL, resetOtpAttempts = 0 WHERE userId = ?"
        )->execute([$newHash, $check['userId']]);

        return ['success' => true, 'message' => 'Đặt lại mật khẩu thành công! Bạn có thể đăng nhập bằng mật khẩu mới.'];
    }

    private function issueAuthResult(array $user): array
    {
        $token = JWT::encode([
            'userId' => (int)$user['userId'],
            'role' => $user['role'],
        ]);

        unset($user['passwordHash']);

        return [
            'success' => true,
            'token' => $token,
            'user' => $user,
        ];
    }

    private function generateUniqueUsername(string $email): string
    {
        $base = preg_replace('/[^a-zA-Z0-9_]/', '', explode('@', $email)[0] ?? '');
        if ($base === '') {
            $base = 'user';
        }
        $base = substr($base, 0, 35);
        $candidate = $base;
        $suffix = 1;

        $stmt = $this->db->prepare("SELECT userId FROM User WHERE username = ?");
        while (true) {
            $stmt->execute([$candidate]);
            if (!$stmt->fetch()) {
                return $candidate;
            }
            $candidate = $base . '_' . $suffix;
            $suffix++;
        }
    }

    public function findById(int $userId): ?array
    {
        $stmt = $this->db->prepare("SELECT userId, username, email, fullName, role, createdAt FROM User WHERE userId = ?");
        $stmt->execute([$userId]);
        $row = $stmt->fetch();
        return $row ?: null;
    }

    /**
     * SELECT * FROM Users WHERE role = 'user' (cho Admin xem danh sách user, chỉ VIEW)
     */
    public function getAllCustomers(): array
    {
        $stmt = $this->db->query(
            "SELECT userId, username, email, fullName, role, createdAt FROM User WHERE role = 'user' ORDER BY createdAt DESC"
        );
        return $stmt->fetchAll();
    }

    /**
     * Lấy chi tiết 1 khách hàng (Admin xem) kèm:
     * - Thông tin cá nhân
     * - Thống kê: tổng đơn hàng, tổng chi tiêu, số đơn đã huỷ
     * - Lịch sử đơn hàng đầy đủ (kèm danh sách sản phẩm từng đơn)
     */
    public function getCustomerDetail(int $userId): ?array
    {
        // Thông tin cá nhân - chỉ lấy role = 'user' để đảm bảo không xem được thông tin admin khác
        $stmt = $this->db->prepare(
            "SELECT userId, username, email, fullName, role, createdAt 
             FROM User WHERE userId = ? AND role = 'user'"
        );
        $stmt->execute([$userId]);
        $user = $stmt->fetch();

        if (!$user) {
            return null;
        }

        // Thống kê tổng quan
        $stmt = $this->db->prepare(
            "SELECT 
                COUNT(*) as totalOrders,
                COALESCE(SUM(CASE WHEN status != 'Cancelled' THEN totalAmount ELSE 0 END), 0) as totalSpent,
                SUM(CASE WHEN status = 'Cancelled' THEN 1 ELSE 0 END) as cancelledOrders,
                SUM(CASE WHEN status = 'Completed' THEN 1 ELSE 0 END) as completedOrders,
                SUM(CASE WHEN status = 'Processing' THEN 1 ELSE 0 END) as processingOrders
             FROM `Order` WHERE userId = ?"
        );
        $stmt->execute([$userId]);
        $stats = $stmt->fetch();

        // Lịch sử đơn hàng (mới nhất trước)
        $stmt = $this->db->prepare(
            "SELECT orderId, orderDate, totalAmount, status, cancelStatus, cancelNote, shippingAddress, customerPhone
             FROM `Order` WHERE userId = ? ORDER BY orderDate DESC"
        );
        $stmt->execute([$userId]);
        $orders = $stmt->fetchAll();

        // Lấy danh sách sản phẩm cho từng đơn hàng
        $stmtItems = $this->db->prepare(
            "SELECT oi.productId, oi.quantity, oi.priceAtPurchase, p.name, p.imageUrl
             FROM OrderItem oi JOIN Product p ON oi.productId = p.productId
             WHERE oi.orderId = ?"
        );
        foreach ($orders as &$order) {
            $order['orderId']     = (int)$order['orderId'];
            $order['totalAmount'] = (int)$order['totalAmount'];
            $stmtItems->execute([$order['orderId']]);
            $orderItems = $stmtItems->fetchAll();
            foreach ($orderItems as &$oi) {
                $oi['productId']       = (int)$oi['productId'];
                $oi['quantity']        = (int)$oi['quantity'];
                $oi['priceAtPurchase'] = (int)$oi['priceAtPurchase'];
            }
            unset($oi);
            $order['items'] = $orderItems;
        }
        unset($order);

        // Giỏ hàng hiện tại (để Admin biết khách đang để gì trong giỏ)
        $stmt = $this->db->prepare(
            "SELECT c.totalPrice,
                    (SELECT COUNT(*) FROM CartItem ci WHERE ci.cartId = c.cartId) as itemCount
             FROM Cart c WHERE c.userId = ?"
        );
        $stmt->execute([$userId]);
        $cart = $stmt->fetch();

        return [
            'user'  => $user,
            'stats' => [
                'totalOrders'      => (int)$stats['totalOrders'],
                'totalSpent'       => (int)$stats['totalSpent'],
                'cancelledOrders'  => (int)$stats['cancelledOrders'],
                'completedOrders'  => (int)$stats['completedOrders'],
                'processingOrders' => (int)$stats['processingOrders'],
                'currentCartItems' => $cart ? (int)$cart['itemCount'] : 0,
                'currentCartValue' => $cart ? (int)$cart['totalPrice'] : 0,
            ],
            'orders' => $orders,
        ];
    }
}
