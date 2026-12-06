-- =============================================================================
-- Migration 002: Đổi toàn bộ cột tiền tệ từ DOUBLE sang DECIMAL(12,0) (VNĐ)
-- Phạm vi: Product.price, Cart.totalPrice, CartItem.subTotal,
--          `Order`.totalAmount, OrderItem.priceAtPurchase
-- =============================================================================
--
-- [BƯỚC 1 - BACKUP TRƯỚC KHI CHẠY MIGRATION]
-- Khuyến nghị chạy mysqldump trước trên cả local hoặc AWS EC2:
--
--   # Trên AWS EC2:
--   cd ~/Paws && sudo docker compose -f docker-compose.prod.yml exec -T db \
--     mysqldump --default-character-set=utf8mb4 --single-transaction -uroot -p123456 paws_db \
--     > /tmp/paws_db_before_decimal_$(date +%Y%m%d_%H%M%S).sql
--
--   # Hoặc tạo nhanh bảng backup ngay trong MySQL (nếu muốn):
--   CREATE TABLE Product_bak_2026     AS SELECT * FROM Product;
--   CREATE TABLE Cart_bak_2026        AS SELECT * FROM Cart;
--   CREATE TABLE CartItem_bak_2026    AS SELECT * FROM CartItem;
--   CREATE TABLE Order_bak_2026       AS SELECT * FROM `Order`;
--   CREATE TABLE OrderItem_bak_2026   AS SELECT * FROM OrderItem;
-- =============================================================================

-- [BƯỚC 2 - LÀM TRÒN SẠCH (NẾU CÓ LẺ) & ALTER SANG DECIMAL(12,0)]
UPDATE Product   SET price           = ROUND(price);
UPDATE Cart      SET totalPrice      = ROUND(totalPrice);
UPDATE CartItem  SET subTotal        = ROUND(subTotal);
UPDATE `Order`   SET totalAmount     = ROUND(totalAmount);
UPDATE OrderItem SET priceAtPurchase = ROUND(priceAtPurchase);

ALTER TABLE Product
    MODIFY COLUMN price DECIMAL(12,0) NOT NULL DEFAULT 0;

ALTER TABLE Cart
    MODIFY COLUMN totalPrice DECIMAL(12,0) NOT NULL DEFAULT 0;

ALTER TABLE CartItem
    MODIFY COLUMN subTotal DECIMAL(12,0) NOT NULL DEFAULT 0;

ALTER TABLE `Order`
    MODIFY COLUMN totalAmount DECIMAL(12,0) NOT NULL DEFAULT 0;

ALTER TABLE OrderItem
    MODIFY COLUMN priceAtPurchase DECIMAL(12,0) NOT NULL;

-- =============================================================================
-- [BƯỚC 3 - ROLLBACK (NẾU CẦN QUAY LẠI DOUBLE)]
-- ALTER TABLE Product   MODIFY COLUMN price DOUBLE NOT NULL DEFAULT 0;
-- ALTER TABLE Cart      MODIFY COLUMN totalPrice DOUBLE NOT NULL DEFAULT 0;
-- ALTER TABLE CartItem  MODIFY COLUMN subTotal DOUBLE NOT NULL DEFAULT 0;
-- ALTER TABLE `Order`   MODIFY COLUMN totalAmount DOUBLE NOT NULL DEFAULT 0;
-- ALTER TABLE OrderItem MODIFY COLUMN priceAtPurchase DOUBLE NOT NULL;
--
-- Hoặc khôi phục nguyên bản từ file mysqldump:
--   mysql --default-character-set=utf8mb4 -uroot -p123456 paws_db < /tmp/paws_db_before_decimal_YYYYMMDD_HHMMSS.sql
-- =============================================================================
