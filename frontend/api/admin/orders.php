<?php
/**
 * GET /api/admin/orders?status=...&search=... (Admin only)
 * Admin xem toàn bộ danh sách đơn hàng của tất cả khách hàng
 */

verifyAdminToken();

$status = $_GET['status'] ?? '';
$search = trim($_GET['search'] ?? '');

$db = getDbConnection();

$sql = "SELECT o.orderId, o.userId, o.orderDate, o.totalAmount,
               o.status, o.cancelStatus, o.cancelNote,
               o.shippingAddress, o.customerPhone,
               u.fullName, u.email
        FROM `Order` o
        JOIN User u ON o.userId = u.userId
        WHERE 1=1";

$params = [];

if ($status !== '') {
    $sql .= " AND o.status = ?";
    $params[] = $status;
}

if ($search !== '') {
    $sql .= " AND (u.fullName LIKE ? OR u.email LIKE ? OR CAST(o.orderId AS CHAR) LIKE ? OR o.customerPhone LIKE ?)";
    $like = "%$search%";
    $params = array_merge($params, [$like, $like, $like, $like]);
}

$sql .= " ORDER BY o.orderDate DESC";

$stmt = $db->prepare($sql);
$stmt->execute($params);
$orders = $stmt->fetchAll();

// Lấy số lượng sản phẩm cho từng đơn
$stmtItems = $db->prepare(
    "SELECT COUNT(*) as itemCount, COALESCE(SUM(quantity),0) as totalQty
     FROM OrderItem WHERE orderId = ?"
);

foreach ($orders as &$order) {
    $order['orderId']     = (int)$order['orderId'];
    $order['userId']      = (int)$order['userId'];
    $order['totalAmount'] = (int)$order['totalAmount'];
    $stmtItems->execute([$order['orderId']]);
    $itemInfo = $stmtItems->fetch();
    $order['itemCount'] = (int)$itemInfo['itemCount'];
    $order['totalQty']  = (int)$itemInfo['totalQty'];
}
unset($order);

jsonSuccess($orders);
