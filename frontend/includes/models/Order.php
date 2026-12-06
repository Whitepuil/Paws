<?php
/**
 * Model Order
 * Phương thức: createOrder() : int (orderId)
 * Checkout logic theo workflow mục 4.3 (transaction bước 28-32)
 */

class Order
{
    private PDO $db;

    public function __construct()
    {
        $this->db = getDbConnection();
    }

    /**
     * createOrder() : int (orderId)
     * Thực hiện trong 1 DB transaction:
     * 1. Lấy CartItem của user.
     * 2. Kiểm tra stockQuantity >= quantity cho từng item -> nếu thiếu trả lỗi 400.
     * 3. Tạo Order (status=Processing).
     * 4. Tạo OrderItem (lưu priceAtPurchase).
     * 5. Trừ stockQuantity từng Product.
     * 6. Xóa CartItem, reset Cart.totalPrice = 0.
     * 7. Commit -> trả { orderId, message }.
     */
    public function createOrder(int $userId, string $shippingAddress, string $customerPhone): array
    {
        $cartModel = new Cart();
        $cart = $cartModel->getOrCreateCart($userId);

        // 1. Lấy danh sách CartItem của user
        $stmt = $this->db->prepare(
            "SELECT ci.cartItemId, ci.productId, ci.quantity, p.price, p.stockQuantity, p.name
             FROM CartItem ci
             JOIN Product p ON ci.productId = p.productId
             WHERE ci.cartId = ?"
        );
        $stmt->execute([$cart['cartId']]);
        $cartItems = $stmt->fetchAll();

        if (empty($cartItems)) {
            return ['success' => false, 'message' => 'Giỏ hàng đang trống.', 'code' => 400];
        }

        // 2. Kiểm tra tồn kho lần cuối (ngay trước khi tạo Order, tránh race condition)
        foreach ($cartItems as $item) {
            if ($item['stockQuantity'] < $item['quantity']) {
                return [
                    'success' => false,
                    'message' => "Sản phẩm \"{$item['name']}\" không đủ số lượng trong kho (còn {$item['stockQuantity']}).",
                    'code' => 400,
                ];
            }
        }

        $totalAmount = 0;
        foreach ($cartItems as $item) {
            $totalAmount += (int)$item['price'] * (int)$item['quantity'];
        }

        try {
            $this->db->beginTransaction();

            // 3. Tạo bản ghi Order
            $stmt = $this->db->prepare(
                "INSERT INTO `Order` (userId, totalAmount, status, shippingAddress, customerPhone)
                 VALUES (?, ?, 'Processing', ?, ?)"
            );
            $stmt->execute([$userId, $totalAmount, $shippingAddress, $customerPhone]);
            $orderId = (int)$this->db->lastInsertId();

            // 4 & 5. Tạo OrderItem + trừ stockQuantity cho từng Product
            $stmtOrderItem = $this->db->prepare(
                "INSERT INTO OrderItem (orderId, productId, quantity, priceAtPurchase) VALUES (?, ?, ?, ?)"
            );
            $stmtDecreaseStock = $this->db->prepare(
                "UPDATE Product SET stockQuantity = stockQuantity - ? WHERE productId = ? AND stockQuantity >= ?"
            );

            foreach ($cartItems as $item) {
                $qty = (int)$item['quantity'];
                $unitPrice = (int)$item['price'];
                $stmtOrderItem->execute([$orderId, $item['productId'], $qty, $unitPrice]);

                $stmtDecreaseStock->execute([$qty, $item['productId'], $qty]);
                if ($stmtDecreaseStock->rowCount() === 0) {
                    // Tồn kho bị thay đổi đúng lúc race condition -> rollback toàn bộ
                    throw new Exception("Sản phẩm \"{$item['name']}\" vừa hết hàng, vui lòng thử lại.");
                }
            }

            // 6. Xóa toàn bộ CartItem và reset Cart.totalPrice = 0
            $cartModel->clearCart($cart['cartId']);

            // 7. Commit transaction
            $this->db->commit();

            return [
                'success' => true,
                'orderId' => $orderId,
                'totalAmount' => $totalAmount,
                'message' => 'Đặt hàng thành công',
            ];
        } catch (Exception $e) {
            $this->db->rollBack();
            return ['success' => false, 'message' => $e->getMessage(), 'code' => 400];
        }
    }

    /**
     * GET /api/orders - lịch sử đơn hàng của user
     */
    public function getOrdersByUser(int $userId): array
    {
        $stmt = $this->db->prepare(
            "SELECT * FROM `Order` WHERE userId = ? ORDER BY orderDate DESC"
        );
        $stmt->execute([$userId]);
        $orders = $stmt->fetchAll();

        foreach ($orders as &$order) {
            $order['orderId']     = (int)$order['orderId'];
            $order['userId']      = (int)$order['userId'];
            $order['totalAmount'] = (int)$order['totalAmount'];
            $order['items']       = $this->getOrderItems((int)$order['orderId']);
        }
        unset($order);

        return $orders;
    }

    public function getOrderById(int $orderId, int $userId): ?array
    {
        $stmt = $this->db->prepare("SELECT * FROM `Order` WHERE orderId = ? AND userId = ?");
        $stmt->execute([$orderId, $userId]);
        $order = $stmt->fetch();

        if (!$order) return null;

        $order['orderId']     = (int)$order['orderId'];
        $order['userId']      = (int)$order['userId'];
        $order['totalAmount'] = (int)$order['totalAmount'];
        $order['items']       = $this->getOrderItems($orderId);
        return $order;
    }

    private function getOrderItems(int $orderId): array
    {
        $stmt = $this->db->prepare(
            "SELECT oi.*, p.name, p.imageUrl
             FROM OrderItem oi
             JOIN Product p ON oi.productId = p.productId
             WHERE oi.orderId = ?"
        );
        $stmt->execute([$orderId]);
        $items = $stmt->fetchAll();
        foreach ($items as &$it) {
            $it['orderItemId']     = (int)$it['orderItemId'];
            $it['orderId']         = (int)$it['orderId'];
            $it['productId']       = (int)$it['productId'];
            $it['quantity']        = (int)$it['quantity'];
            $it['priceAtPurchase'] = (int)$it['priceAtPurchase'];
        }
        unset($it);
        return $items;
    }
}
