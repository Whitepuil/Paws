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
     * So sánh bcrypt.compare(password, passwordHash). Nếu đúng -> cấp JWT { userId, role }.
     */
    public function login(string $username, string $password): array
    {
        $stmt = $this->db->prepare("SELECT * FROM User WHERE username = ?");
        $stmt->execute([$username]);
        $user = $stmt->fetch();

        if (!$user) {
            return ['success' => false, 'message' => 'Tên đăng nhập hoặc mật khẩu không đúng.'];
        }

        if (empty($user['passwordHash'])) {
            return ['success' => false, 'message' => 'Tài khoản này sử dụng đăng nhập Google. Vui lòng bấm Đăng nhập bằng Google.'];
        }

        if (!password_verify($password, $user['passwordHash'])) {
            return ['success' => false, 'message' => 'Tên đăng nhập hoặc mật khẩu không đúng.'];
        }

        return $this->issueAuthResult($user);
    }

    /**
     * Đăng nhập / tự động đăng ký bằng Google (1-click, email đã được Google xác thực)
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

            if ($user) {
                $upd = $this->db->prepare("UPDATE User SET googleId = ? WHERE userId = ?");
                $upd->execute([$googleId, $user['userId']]);
                $user['googleId'] = $googleId;
            } else {
                $username = $this->generateUniqueUsername($email);
                $displayName = trim($fullName) !== '' ? trim($fullName) : $username;

                $ins = $this->db->prepare(
                    "INSERT INTO User (username, passwordHash, googleId, email, fullName, role) VALUES (?, NULL, ?, ?, ?, 'user')"
                );
                if (!$ins->execute([$username, $googleId, $email, $displayName])) {
                    return ['success' => false, 'message' => 'Không thể tạo tài khoản Google, vui lòng thử lại.'];
                }

                $userId = (int)$this->db->lastInsertId();
                $stmt = $this->db->prepare("SELECT * FROM User WHERE userId = ?");
                $stmt->execute([$userId]);
                $user = $stmt->fetch();
            }
        }

        return $this->issueAuthResult($user);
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
            $stmtItems->execute([$order['orderId']]);
            $order['items'] = $stmtItems->fetchAll();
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
                'totalSpent'       => (float)$stats['totalSpent'],
                'cancelledOrders'  => (int)$stats['cancelledOrders'],
                'completedOrders'  => (int)$stats['completedOrders'],
                'processingOrders' => (int)$stats['processingOrders'],
                'currentCartItems' => $cart ? (int)$cart['itemCount'] : 0,
                'currentCartValue' => $cart ? (float)$cart['totalPrice'] : 0,
            ],
            'orders' => $orders,
        ];
    }
}
