CREATE TABLE `orders` (
  `order_id` INT(11) NOT NULL AUTO_INCREMENT,
  `user_id` INT(11) NOT NULL,
  `order_date` TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
  `order_status` ENUM('pending','confirmed','shipped','delivered', 'cancelled', 'returned') NOT NULL DEFAULT 'pending',
  `total_amount` DECIMAL(10, 2) NOT NULL,
  `payment_method` VARCHAR(50),
  `shipping_address` TEXT,
  `shipping_city` VARCHAR(50),
  `shipping_postal_code` VARCHAR(20),
  `shipping_phone` VARCHAR(20),
  `delivery_date` DATE,
  `tracking_number` VARCHAR(100),
  `notes` TEXT,
  PRIMARY KEY (`order_id`),
  FOREIGN KEY (`user_id`) REFERENCES `users`(`id`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;