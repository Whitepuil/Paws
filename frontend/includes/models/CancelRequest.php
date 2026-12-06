<?php
/**
 * Model CancelRequest
 * Luồng: User gửi yêu cầu huỷ → Admin duyệt/từ chối kèm ghi chú → User xem kết quả
 */

class CancelRequest
{
    private PDO $db;

    public function __construct()
    {
        $this->db = getDbConnection();
    }

    /**
     * User gửi yêu cầu huỷ đơn hàng
     * - Chỉ cho phép huỷ đơn đang ở trạng thái 'Processing'
     * - Mỗi đơn chỉ được gửi 1 yêu cầu huỷ
     */
    public function createRequest(int $userId, int $orderId, string $reason): array
    {
        // Kiểm tra đơn hàng tồn tại và thuộc về user này
        $stmt = $this->db->prepare(
            "SELECT orderId, status, cancelStatus FROM `Order` WHERE orderId = ? AND userId = ?"
        );
        $stmt->execute([$orderId, $userId]);
        $order = $stmt->fetch();

        if (!$order) {
            return ['success' => false, 'message' => 'Đơn hàng không tồn tại.'];
        }

        if ($order['status'] === 'Completed') {
            return ['success' => false, 'message' => 'Đơn hàng đã hoàn thành, không thể gửi yêu cầu huỷ.'];
        }

        if ($order['status'] === 'Cancelled') {
            return ['success' => false, 'message' => 'Đơn hàng đã bị huỷ trước đó.'];
        }

        if ($order['cancelStatus'] === 'pending') {
            return ['success' => false, 'message' => 'Bạn đã gửi yêu cầu huỷ cho đơn hàng này, vui lòng chờ Admin xem xét.'];
        }

        if ($order['cancelStatus'] === 'approved') {
            return ['success' => false, 'message' => 'Yêu cầu huỷ đơn hàng này đã được duyệt.'];
        }

        if (trim($reason) === '') {
            return ['success' => false, 'message' => 'Vui lòng nhập lý do huỷ đơn hàng.'];
        }

        try {
            $this->db->beginTransaction();

            // Tạo yêu cầu huỷ
            $stmt = $this->db->prepare(
                "INSERT INTO CancelRequest (orderId, userId, reason, status)
                 VALUES (?, ?, ?, 'pending')
                 ON DUPLICATE KEY UPDATE reason = VALUES(reason), status = 'pending',
                 requestedAt = NOW(), reviewedAt = NULL, adminNote = NULL"
            );
            $stmt->execute([$orderId, $userId, trim($reason)]);

            // Cập nhật cancelStatus của Order thành 'pending'
            $stmt = $this->db->prepare(
                "UPDATE `Order` SET cancelStatus = 'pending' WHERE orderId = ?"
            );
            $stmt->execute([$orderId]);

            $this->db->commit();

            return ['success' => true, 'message' => 'Gửi yêu cầu huỷ thành công. Vui lòng chờ Admin xem xét.'];
        } catch (Exception $e) {
            $this->db->rollBack();
            return ['success' => false, 'message' => 'Lỗi hệ thống: ' . $e->getMessage()];
        }
    }

    /**
     * Admin duyệt yêu cầu huỷ
     * - Nếu duyệt: đổi status đơn hàng thành 'Cancelled', hoàn lại stock
     * - Nếu từ chối: kèm ghi chú gửi lại user
     */
    public function reviewRequest(int $adminId, int $requestId, string $action, string $adminNote = ''): array
    {
        if (!in_array($action, ['approved', 'rejected'])) {
            return ['success' => false, 'message' => 'Hành động không hợp lệ.'];
        }

        if ($action === 'rejected' && trim($adminNote) === '') {
            return ['success' => false, 'message' => 'Vui lòng nhập ghi chú lý do từ chối cho khách hàng.'];
        }

        // Lấy thông tin yêu cầu huỷ
        $stmt = $this->db->prepare(
            "SELECT cr.*, o.status as orderStatus
             FROM CancelRequest cr
             JOIN `Order` o ON cr.orderId = o.orderId
             WHERE cr.requestId = ?"
        );
        $stmt->execute([$requestId]);
        $request = $stmt->fetch();

        if (!$request) {
            return ['success' => false, 'message' => 'Yêu cầu huỷ không tồn tại.'];
        }

        if ($request['status'] !== 'pending') {
            return ['success' => false, 'message' => 'Yêu cầu này đã được xử lý trước đó.'];
        }

        try {
            $this->db->beginTransaction();

            // Cập nhật trạng thái yêu cầu huỷ
            $stmt = $this->db->prepare(
                "UPDATE CancelRequest
                 SET status = ?, reviewedAt = NOW(), reviewedBy = ?, adminNote = ?
                 WHERE requestId = ?"
            );
            $stmt->execute([$action, $adminId, trim($adminNote), $requestId]);

            if ($action === 'approved') {
                // Hoàn lại stockQuantity cho từng sản phẩm trong đơn hàng
                $stmt = $this->db->prepare(
                    "SELECT oi.productId, oi.quantity
                     FROM OrderItem oi WHERE oi.orderId = ?"
                );
                $stmt->execute([$request['orderId']]);
                $items = $stmt->fetchAll();

                $stmtStock = $this->db->prepare(
                    "UPDATE Product SET stockQuantity = stockQuantity + ? WHERE productId = ?"
                );
                foreach ($items as $item) {
                    $stmtStock->execute([$item['quantity'], $item['productId']]);
                }

                // Cập nhật Order: status = Cancelled, cancelStatus = approved
                $stmt = $this->db->prepare(
                    "UPDATE `Order` SET status = 'Cancelled', cancelStatus = 'approved', cancelNote = ?
                     WHERE orderId = ?"
                );
                $stmt->execute([trim($adminNote) ?: null, $request['orderId']]);

                $message = 'Đã duyệt huỷ đơn hàng và hoàn lại tồn kho.';
            } else {
                // Từ chối: cập nhật cancelStatus = rejected, lưu ghi chú
                $stmt = $this->db->prepare(
                    "UPDATE `Order` SET cancelStatus = 'rejected', cancelNote = ?
                     WHERE orderId = ?"
                );
                $stmt->execute([trim($adminNote), $request['orderId']]);

                $message = 'Đã từ chối yêu cầu huỷ và gửi ghi chú đến khách hàng.';
            }

            $this->db->commit();

            return ['success' => true, 'message' => $message];
        } catch (Exception $e) {
            $this->db->rollBack();
            return ['success' => false, 'message' => 'Lỗi hệ thống: ' . $e->getMessage()];
        }
    }

    /**
     * Lấy danh sách tất cả yêu cầu huỷ (cho Admin)
     */
    public function getAllRequests(string $status = ''): array
    {
        $sql = "SELECT cr.*, 
                       u.fullName as userName, u.email as userEmail,
                       o.totalAmount, o.orderDate, o.status as orderStatus,
                       a.fullName as adminName
                FROM CancelRequest cr
                JOIN User u ON cr.userId = u.userId
                JOIN `Order` o ON cr.orderId = o.orderId
                LEFT JOIN User a ON cr.reviewedBy = a.userId";

        $params = [];
        if ($status !== '') {
            $sql .= " WHERE cr.status = ?";
            $params[] = $status;
        }

        $sql .= " ORDER BY 
                  CASE cr.status WHEN 'pending' THEN 0 WHEN 'approved' THEN 1 ELSE 2 END,
                  cr.requestedAt DESC";

        $stmt = $this->db->prepare($sql);
        $stmt->execute($params);
        $rows = $stmt->fetchAll();
        foreach ($rows as &$row) {
            $row['requestId']   = (int)$row['requestId'];
            $row['orderId']     = (int)$row['orderId'];
            $row['userId']      = (int)$row['userId'];
            $row['totalAmount'] = (int)$row['totalAmount'];
        }
        unset($row);
        return $rows;
    }

    /**
     * Lấy yêu cầu huỷ của 1 đơn hàng cụ thể (cho User xem kết quả)
     */
    public function getRequestByOrder(int $orderId): ?array
    {
        $stmt = $this->db->prepare(
            "SELECT * FROM CancelRequest WHERE orderId = ?"
        );
        $stmt->execute([$orderId]);
        $row = $stmt->fetch();
        return $row ?: null;
    }
}
