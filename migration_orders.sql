-- Migration script để cập nhật bảng orders cho phù hợp với Node.js model
-- Chạy script này trong MySQL để cập nhật database

USE bingx;

-- Thêm các cột còn thiếu vào bảng orders
ALTER TABLE `orders` 
ADD COLUMN `quantity` DECIMAL(20, 8) NOT NULL DEFAULT 0 AFTER `amount`,
ADD COLUMN `price` DECIMAL(20, 2) NOT NULL DEFAULT 0 AFTER `quantity`,
ADD COLUMN `status` INT(1) NOT NULL DEFAULT 1 AFTER `price`,
ADD COLUMN `payment_info` JSON DEFAULT NULL AFTER `status`,
ADD COLUMN `seller_info` JSON DEFAULT NULL AFTER `payment_info`,
ADD COLUMN `remaining_time` INT NOT NULL DEFAULT 0 AFTER `seller_info`;

-- Thêm indexes cho performance
ALTER TABLE `orders` 
ADD INDEX `idx_user_status` (`user_id`, `status`),
ADD INDEX `idx_order_id` (`order_id`);

-- Cập nhật comment cho bảng
ALTER TABLE `orders` COMMENT = 'Bảng đơn hàng P2P - đã cập nhật cho Node.js model';

-- Kiểm tra kết quả
DESCRIBE `orders`;
