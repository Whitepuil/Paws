<?php
/**
 * POST /api/admin/orders/:id/status (Admin only)
 * Admin duyệt đơn hàng: Processing → Completed hoặc Cancelled
 * Body: { status: 'Completed'|'Cancelled' }
 */

$payload = verifyAdminToken();
$orderId = (int)($_GET['id'] ?? 0);

if ($orderId <= 0) {
    jsonError('orderId không hợp lệ.', 400);
}

$input  = getJsonInput();
$status = trim($input['status'] ?? '');

if (!in_array($status, ['Processing', 'Completed', 'Cancelled'])) {
    jsonError('Trạng thái không hợp lệ. Chỉ chấp nhận: Processing, Completed, Cancelled.', 400);
}

$db = getDbConnection();

// Kiểm tra đơn hàng tồn tại
$stmt = $db->prepare("SELECT orderId, status FROM `Order` WHERE orderId = ?");
$stmt->execute([$orderId]);
$order = $stmt->fetch();

if (!$order) {
    jsonError('Đơn hàng không tồn tại.', 404);
}

if ($order['status'] === $status) {
    jsonError("Đơn hàng đã ở trạng thái \"$status\" rồi.", 400);
}

try {
    $db->beginTransaction();

    // Nếu Admin huỷ đơn Processing → hoàn lại stock
    if ($status === 'Cancelled' && $order['status'] === 'Processing') {
        $stmtItems = $db->prepare("SELECT productId, quantity FROM OrderItem WHERE orderId = ?");
        $stmtItems->execute([$orderId]);
        $items = $stmtItems->fetchAll();

        $stmtStock = $db->prepare(
            "UPDATE Product SET stockQuantity = stockQuantity + ? WHERE productId = ?"
        );
        foreach ($items as $item) {
            $stmtStock->execute([$item['quantity'], $item['productId']]);
        }
    }

    // Cập nhật trạng thái
    $stmt = $db->prepare("UPDATE `Order` SET status = ? WHERE orderId = ?");
    $stmt->execute([$status, $orderId]);

    $db->commit();

    $labels = [
        'Completed'  => 'Hoàn thành',
        'Cancelled'  => 'Đã huỷ',
        'Processing' => 'Đang xử lý',
    ];

    jsonSuccess(
        ['orderId' => $orderId, 'newStatus' => $status],
        'Đã cập nhật đơn hàng #' . str_pad($orderId, 6, '0', STR_PAD_LEFT) . ' → ' . $labels[$status]
    );

} catch (Exception $e) {
    $db->rollBack();
    jsonError('Lỗi hệ thống: ' . $e->getMessage(), 500);
}
