<?php
/**
 * Model Product
 * Phương thức: getDetails(), createProduct(), updateProduct(), deleteProduct() (Admin only)
 */

class Product
{
    private PDO $db;

    public function __construct()
    {
        $this->db = getDbConnection();
    }

    /**
     * GET /api/products - lọc inStock=true -> stockQuantity > 0
     */
    public function getAll(bool $onlyInStock = false, ?string $search = null): array
    {
        $sql = "SELECT * FROM Product WHERE 1=1";
        $params = [];

        if ($onlyInStock) {
            $sql .= " AND stockQuantity > 0";
        }

        if ($search) {
            $sql .= " AND name LIKE ?";
            $params[] = "%$search%";
        }

        $sql .= " ORDER BY createdAt DESC";

        $stmt = $this->db->prepare($sql);
        $stmt->execute($params);
        $rows = $stmt->fetchAll();
        foreach ($rows as &$row) {
            $row['productId']     = (int)$row['productId'];
            $row['price']         = (int)$row['price'];
            $row['stockQuantity'] = (int)$row['stockQuantity'];
        }
        unset($row);
        return $rows;
    }

    /**
     * getDetails()
     */
    public function getDetails(int $productId): ?array
    {
        $stmt = $this->db->prepare("SELECT * FROM Product WHERE productId = ?");
        $stmt->execute([$productId]);
        $row = $stmt->fetch();
        if (!$row) return null;
        $row['productId']     = (int)$row['productId'];
        $row['price']         = (int)$row['price'];
        $row['stockQuantity'] = (int)$row['stockQuantity'];
        return $row;
    }

    /**
     * createProduct() (Admin only)
     */
    public function createProduct(array $data): int
    {
        $stmt = $this->db->prepare(
            "INSERT INTO Product (name, description, price, stockQuantity, category, imageUrl)
             VALUES (?, ?, ?, ?, ?, ?)"
        );
        $stmt->execute([
            $data['name'],
            $data['description'] ?? '',
            $data['price'],
            $data['stockQuantity'],
            $data['category'] ?? '',
            $data['imageUrl'] ?? null,
        ]);

        return (int)$this->db->lastInsertId();
    }

    /**
     * updateProduct() (Admin only)
     */
    public function updateProduct(int $productId, array $data): bool
    {
        $fields = [];
        $params = [];

        foreach (['name', 'description', 'price', 'stockQuantity', 'category', 'imageUrl'] as $field) {
            if (array_key_exists($field, $data)) {
                $fields[] = "$field = ?";
                $params[] = $data[$field];
            }
        }

        if (empty($fields)) return false;

        $params[] = $productId;
        $sql = "UPDATE Product SET " . implode(', ', $fields) . " WHERE productId = ?";
        $stmt = $this->db->prepare($sql);
        return $stmt->execute($params);
    }

    /**
     * deleteProduct() (Admin only)
     */
    public function deleteProduct(int $productId): bool
    {
        $stmt = $this->db->prepare("DELETE FROM Product WHERE productId = ?");
        return $stmt->execute([$productId]);
    }

    /**
     * Kiểm tra tồn kho trước khi tạo Order (bước 26 trong workflow)
     */
    public function checkStock(int $productId, int $quantity): bool
    {
        $product = $this->getDetails($productId);
        return $product && $product['stockQuantity'] >= $quantity;
    }

    /**
     * Trừ stockQuantity (bước 29 trong workflow)
     */
    public function decreaseStock(int $productId, int $quantity): bool
    {
        $stmt = $this->db->prepare(
            "UPDATE Product SET stockQuantity = stockQuantity - ? WHERE productId = ? AND stockQuantity >= ?"
        );
        $stmt->execute([$quantity, $productId, $quantity]);
        return $stmt->rowCount() > 0;
    }
}
