<?php
/**
 * Model Cart
 * Phương thức: addItem(product, quantity), removeItem(productId), clearCart()
 */

class Cart
{
    private PDO $db;

    public function __construct()
    {
        $this->db = getDbConnection();
    }

    /**
     * Kiểm tra Cart của userId đã tồn tại chưa -> nếu chưa thì tạo mới.
     */
    public function getOrCreateCart(int $userId): array
    {
        $stmt = $this->db->prepare("SELECT * FROM Cart WHERE userId = ?");
        $stmt->execute([$userId]);
        $cart = $stmt->fetch();

        if (!$cart) {
            $stmt = $this->db->prepare("INSERT INTO Cart (userId, totalPrice) VALUES (?, 0)");
            $stmt->execute([$userId]);
            $cartId = (int)$this->db->lastInsertId();
            return ['cartId' => $cartId, 'userId' => $userId, 'totalPrice' => 0.0];
        }

        return $cart;
    }

    /**
     * addItem(product, quantity)
     * - Nếu CartItem với productId đã có -> cộng thêm quantity.
     * - Nếu chưa có -> tạo CartItem mới.
     * - Tính lại subTotal = price * quantity.
     * - Tính lại totalPrice = Σ subTotal cho Cart.
     */
    public function addItem(int $userId, int $productId, int $quantity): array
    {
        $productModel = new Product();
        $product = $productModel->getDetails($productId);

        if (!$product) {
            return ['success' => false, 'message' => 'Sản phẩm không tồn tại.'];
        }

        $stock = (int)$product['stockQuantity'];
        if ($stock <= 0) {
            return ['success' => false, 'message' => 'Sản phẩm này hiện đã hết hàng.'];
        }

        $cart = $this->getOrCreateCart($userId);
        $cartId = $cart['cartId'];

        $stmt = $this->db->prepare("SELECT * FROM CartItem WHERE cartId = ? AND productId = ?");
        $stmt->execute([$cartId, $productId]);
        $existingItem = $stmt->fetch();

        $currentQty = $existingItem ? (int)$existingItem['quantity'] : 0;
        $newQuantity = $currentQty + $quantity;

        if ($newQuantity > $stock) {
            $canAdd = max(0, $stock - $currentQty);
            $msg = $currentQty > 0
                ? "Số lượng vượt quá tồn kho (kho còn {$stock}, giỏ hàng đã có {$currentQty}, chỉ có thể thêm tối đa {$canAdd})."
                : "Số lượng vượt quá tồn kho (chỉ còn {$stock} sản phẩm).";
            return ['success' => false, 'message' => $msg];
        }

        if ($existingItem) {
            $newSubTotal = $product['price'] * $newQuantity;

            $stmt = $this->db->prepare("UPDATE CartItem SET quantity = ?, subTotal = ? WHERE cartItemId = ?");
            $stmt->execute([$newQuantity, $newSubTotal, $existingItem['cartItemId']]);
        } else {
            $subTotal = $product['price'] * $quantity;
            $stmt = $this->db->prepare(
                "INSERT INTO CartItem (cartId, productId, quantity, subTotal) VALUES (?, ?, ?, ?)"
            );
            $stmt->execute([$cartId, $productId, $quantity, $subTotal]);
        }

        $this->recalculateTotalPrice($cartId);

        return ['success' => true, 'cart' => $this->getCartWithItems($userId)];
    }

    /**
     * Cập nhật số lượng trực tiếp cho 1 cartItem (dùng cho nút +/- ở trang cart)
     */
    public function updateItemQuantity(int $userId, int $cartItemId, int $quantity): array
    {
        $cart = $this->getOrCreateCart($userId);

        $stmt = $this->db->prepare(
            "SELECT ci.*, p.price, p.stockQuantity FROM CartItem ci 
             JOIN Product p ON ci.productId = p.productId 
             WHERE ci.cartItemId = ? AND ci.cartId = ?"
        );
        $stmt->execute([$cartItemId, $cart['cartId']]);
        $item = $stmt->fetch();

        if (!$item) {
            return ['success' => false, 'message' => 'Sản phẩm không có trong giỏ hàng.'];
        }

        if ($quantity <= 0) {
            return $this->removeItem($userId, $cartItemId);
        }

        $stock = (int)$item['stockQuantity'];
        if ($quantity > $stock) {
            return ['success' => false, 'message' => "Chỉ còn tối đa {$stock} sản phẩm trong kho."];
        }

        $newSubTotal = $item['price'] * $quantity;
        $stmt = $this->db->prepare("UPDATE CartItem SET quantity = ?, subTotal = ? WHERE cartItemId = ?");
        $stmt->execute([$quantity, $newSubTotal, $cartItemId]);

        $this->recalculateTotalPrice($cart['cartId']);

        return ['success' => true, 'cart' => $this->getCartWithItems($userId)];
    }

    /**
     * removeItem(productId) -> xóa 1 sản phẩm khỏi giỏ theo cartItemId
     */
    public function removeItem(int $userId, int $cartItemId): array
    {
        $cart = $this->getOrCreateCart($userId);

        $stmt = $this->db->prepare("DELETE FROM CartItem WHERE cartItemId = ? AND cartId = ?");
        $stmt->execute([$cartItemId, $cart['cartId']]);

        $this->recalculateTotalPrice($cart['cartId']);

        return ['success' => true, 'cart' => $this->getCartWithItems($userId)];
    }

    /**
     * clearCart() - xóa toàn bộ CartItem và reset Cart.totalPrice = 0 (dùng sau khi checkout)
     */
    public function clearCart(int $cartId): bool
    {
        $stmt = $this->db->prepare("DELETE FROM CartItem WHERE cartId = ?");
        $stmt->execute([$cartId]);

        $stmt = $this->db->prepare("UPDATE Cart SET totalPrice = 0 WHERE cartId = ?");
        return $stmt->execute([$cartId]);
    }

    /**
     * Tính lại totalPrice = Σ subTotal cho Cart
     */
    private function recalculateTotalPrice(int $cartId): void
    {
        $stmt = $this->db->prepare("SELECT COALESCE(SUM(subTotal), 0) as total FROM CartItem WHERE cartId = ?");
        $stmt->execute([$cartId]);
        $total = (int)$stmt->fetch()['total'];

        $stmt = $this->db->prepare("UPDATE Cart SET totalPrice = ? WHERE cartId = ?");
        $stmt->execute([$total, $cartId]);
    }

    /**
     * GET /api/cart - lấy toàn bộ giỏ hàng của user kèm thông tin sản phẩm
     */
    public function getCartWithItems(int $userId): array
    {
        $cart = $this->getOrCreateCart($userId);

        $stmt = $this->db->prepare(
            "SELECT ci.cartItemId, ci.productId, ci.quantity, ci.subTotal,
                    p.name, p.imageUrl, p.price, p.stockQuantity
             FROM CartItem ci
             JOIN Product p ON ci.productId = p.productId
             WHERE ci.cartId = ?
             ORDER BY ci.cartItemId ASC"
        );
        $stmt->execute([$cart['cartId']]);
        $items = $stmt->fetchAll();
        foreach ($items as &$item) {
            $item['cartItemId']    = (int)$item['cartItemId'];
            $item['productId']     = (int)$item['productId'];
            $item['quantity']      = (int)$item['quantity'];
            $item['subTotal']      = (int)$item['subTotal'];
            $item['price']         = (int)$item['price'];
            $item['stockQuantity'] = (int)$item['stockQuantity'];
        }
        unset($item);

        return [
            'cartId' => (int)$cart['cartId'],
            'totalPrice' => (int)$cart['totalPrice'],
            'items' => $items,
            'itemCount' => count($items),
        ];
    }
}
