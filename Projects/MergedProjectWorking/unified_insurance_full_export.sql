-- ============================================================================
-- UNIFIED INSURANCE MANAGEMENT SYSTEM - DATABASE EXPORT
-- Database: unified_insurance
-- Generated: 2025-12-07 11:10:15
-- ============================================================================

-- Drop and create database
DROP DATABASE IF EXISTS `unified_insurance`;
CREATE DATABASE `unified_insurance` DEFAULT CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci;
USE `unified_insurance`;

-- ============================================================================
-- TABLE SCHEMAS
-- ============================================================================

SET FOREIGN_KEY_CHECKS=0;

-- Table: ACCOUNTS
DROP TABLE IF EXISTS `accounts`;
CREATE TABLE `accounts` (
  `id` int(11) NOT NULL AUTO_INCREMENT,
  `account_code` varchar(50) DEFAULT NULL,
  `employee_id` int(11) DEFAULT NULL,
  `username` varchar(100) NOT NULL,
  `password` varchar(255) NOT NULL,
  `full_name` varchar(255) DEFAULT NULL,
  `email` varchar(255) DEFAULT NULL,
  `role` varchar(50) DEFAULT 'staff',
  `status` tinyint(1) DEFAULT 1,
  `last_login` datetime DEFAULT NULL,
  `created_at` datetime DEFAULT current_timestamp(),
  PRIMARY KEY (`id`),
  UNIQUE KEY `username` (`username`),
  UNIQUE KEY `account_code` (`account_code`),
  KEY `fk_account_employee` (`employee_id`),
  CONSTRAINT `fk_account_employee` FOREIGN KEY (`employee_id`) REFERENCES `employees` (`id`) ON DELETE SET NULL
) ENGINE=InnoDB AUTO_INCREMENT=6 DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- Table: CHANGE_LOGS
DROP TABLE IF EXISTS `change_logs`;
CREATE TABLE `change_logs` (
  `id` int(11) NOT NULL AUTO_INCREMENT,
  `table_name` varchar(100) NOT NULL,
  `record_key` varchar(100) NOT NULL,
  `action` varchar(50) NOT NULL,
  `old_data` text DEFAULT NULL,
  `new_data` text DEFAULT NULL,
  `employee_code` varchar(50) DEFAULT NULL,
  `created_at` datetime DEFAULT current_timestamp(),
  PRIMARY KEY (`id`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- Table: CLAIM_IMAGES
DROP TABLE IF EXISTS `claim_images`;
CREATE TABLE `claim_images` (
  `id` int(11) NOT NULL AUTO_INCREMENT,
  `image_code` varchar(50) DEFAULT NULL,
  `claim_request_id` int(11) DEFAULT NULL,
  `filename` varchar(255) NOT NULL,
  `path` varchar(500) NOT NULL,
  `uploaded_at` datetime DEFAULT current_timestamp(),
  `description` varchar(200) DEFAULT NULL,
  PRIMARY KEY (`id`),
  UNIQUE KEY `image_code` (`image_code`),
  KEY `fk_img_claim` (`claim_request_id`),
  CONSTRAINT `fk_img_claim` FOREIGN KEY (`claim_request_id`) REFERENCES `claim_requests` (`id`) ON DELETE CASCADE
) ENGINE=InnoDB AUTO_INCREMENT=5 DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- Table: CLAIM_REQUESTS
DROP TABLE IF EXISTS `claim_requests`;
CREATE TABLE `claim_requests` (
  `id` int(11) NOT NULL AUTO_INCREMENT,
  `request_code` varchar(50) DEFAULT NULL,
  `contract_id` int(11) DEFAULT NULL,
  `ngay_yeu_cau` date DEFAULT NULL,
  `ngay_su_co` date DEFAULT NULL,
  `location` varchar(255) DEFAULT NULL,
  `description` text DEFAULT NULL,
  `requested_amount` decimal(20,2) DEFAULT NULL,
  `approved_amount` decimal(20,2) DEFAULT NULL,
  `status` varchar(50) DEFAULT 'Chờ duyệt',
  `reviewer_employee_id` int(11) DEFAULT NULL,
  `reviewed_date` date DEFAULT NULL,
  `created_at` datetime DEFAULT current_timestamp(),
  PRIMARY KEY (`id`),
  UNIQUE KEY `request_code` (`request_code`),
  KEY `fk_claim_contract` (`contract_id`),
  CONSTRAINT `fk_claim_contract` FOREIGN KEY (`contract_id`) REFERENCES `contracts` (`id`) ON DELETE SET NULL
) ENGINE=InnoDB AUTO_INCREMENT=4 DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- Table: CONTRACTS
DROP TABLE IF EXISTS `contracts`;
CREATE TABLE `contracts` (
  `id` int(11) NOT NULL AUTO_INCREMENT,
  `contract_code` varchar(50) DEFAULT NULL,
  `customer_id` int(11) NOT NULL,
  `vehicle_id` int(11) DEFAULT NULL,
  `package_id` int(11) DEFAULT NULL,
  `sign_date` date DEFAULT NULL,
  `expiry_date` date DEFAULT NULL,
  `insurance_type` varchar(100) DEFAULT NULL,
  `insurance_value` decimal(20,2) DEFAULT NULL,
  `premium` decimal(20,2) DEFAULT NULL,
  `status` varchar(50) DEFAULT 'active',
  `created_at` datetime DEFAULT current_timestamp(),
  PRIMARY KEY (`id`),
  UNIQUE KEY `contract_code` (`contract_code`),
  KEY `fk_contract_customer` (`customer_id`),
  KEY `fk_contract_vehicle` (`vehicle_id`),
  KEY `fk_contract_package` (`package_id`),
  CONSTRAINT `fk_contract_customer` FOREIGN KEY (`customer_id`) REFERENCES `customers` (`id`) ON DELETE CASCADE,
  CONSTRAINT `fk_contract_package` FOREIGN KEY (`package_id`) REFERENCES `packages` (`id`) ON DELETE SET NULL,
  CONSTRAINT `fk_contract_vehicle` FOREIGN KEY (`vehicle_id`) REFERENCES `vehicles` (`id`) ON DELETE SET NULL
) ENGINE=InnoDB AUTO_INCREMENT=5 DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- Table: CUSTOMERS
DROP TABLE IF EXISTS `customers`;
CREATE TABLE `customers` (
  `id` int(11) NOT NULL AUTO_INCREMENT,
  `customer_code` varchar(50) DEFAULT NULL,
  `full_name` varchar(255) NOT NULL,
  `date_of_birth` date DEFAULT NULL,
  `id_card` varchar(50) DEFAULT NULL,
  `address` text DEFAULT NULL,
  `phone` varchar(20) DEFAULT NULL,
  `email` varchar(255) DEFAULT NULL,
  `occupation` varchar(100) DEFAULT NULL,
  `insurance_type` varchar(100) DEFAULT NULL,
  `history` text DEFAULT NULL,
  `created_at` datetime DEFAULT current_timestamp(),
  PRIMARY KEY (`id`),
  UNIQUE KEY `customer_code` (`customer_code`)
) ENGINE=InnoDB AUTO_INCREMENT=9 DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- Table: EMPLOYEES
DROP TABLE IF EXISTS `employees`;
CREATE TABLE `employees` (
  `id` int(11) NOT NULL AUTO_INCREMENT,
  `employee_code` varchar(50) DEFAULT NULL,
  `full_name` varchar(255) NOT NULL,
  `date_of_birth` date DEFAULT NULL,
  `gender` tinyint(1) DEFAULT NULL,
  `address` varchar(255) DEFAULT NULL,
  `phone` varchar(20) DEFAULT NULL,
  `email` varchar(255) DEFAULT NULL,
  `department` varchar(100) DEFAULT NULL,
  `status` tinyint(1) DEFAULT 1,
  `created_at` datetime DEFAULT current_timestamp(),
  PRIMARY KEY (`id`),
  UNIQUE KEY `employee_code` (`employee_code`)
) ENGINE=InnoDB AUTO_INCREMENT=6 DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- Table: PACKAGES
DROP TABLE IF EXISTS `packages`;
CREATE TABLE `packages` (
  `id` int(11) NOT NULL AUTO_INCREMENT,
  `code` varchar(50) DEFAULT NULL,
  `name` varchar(255) NOT NULL,
  `description` text DEFAULT NULL,
  `premium` decimal(15,2) DEFAULT NULL,
  `coverage_amount` decimal(15,2) DEFAULT NULL,
  `duration_months` int(11) DEFAULT NULL,
  `status` tinyint(1) DEFAULT 1,
  `created_at` datetime DEFAULT current_timestamp(),
  PRIMARY KEY (`id`),
  UNIQUE KEY `code` (`code`)
) ENGINE=InnoDB AUTO_INCREMENT=4 DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- Table: PAYMENTS
DROP TABLE IF EXISTS `payments`;
CREATE TABLE `payments` (
  `id` int(11) NOT NULL AUTO_INCREMENT,
  `payment_code` varchar(50) DEFAULT NULL,
  `type` enum('receipt','disbursement','fee','refund') DEFAULT 'receipt',
  `contract_id` int(11) DEFAULT NULL,
  `claim_request_id` int(11) DEFAULT NULL,
  `amount` decimal(20,2) NOT NULL,
  `payment_date` date DEFAULT NULL,
  `note` text DEFAULT NULL,
  `status` varchar(50) DEFAULT 'Hoạt động',
  `created_at` datetime DEFAULT current_timestamp(),
  PRIMARY KEY (`id`),
  UNIQUE KEY `payment_code` (`payment_code`),
  KEY `fk_pay_contract` (`contract_id`),
  CONSTRAINT `fk_pay_contract` FOREIGN KEY (`contract_id`) REFERENCES `contracts` (`id`) ON DELETE SET NULL
) ENGINE=InnoDB AUTO_INCREMENT=7 DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- Table: TRANSACTIONS
DROP TABLE IF EXISTS `transactions`;
CREATE TABLE `transactions` (
  `id` int(11) NOT NULL AUTO_INCREMENT,
  `contract_id` int(11) DEFAULT NULL,
  `transaction_type` varchar(100) DEFAULT NULL,
  `amount` decimal(20,2) DEFAULT NULL,
  `transaction_date` date DEFAULT NULL,
  `description` text DEFAULT NULL,
  `created_at` datetime DEFAULT current_timestamp(),
  PRIMARY KEY (`id`),
  KEY `fk_tx_contract` (`contract_id`),
  CONSTRAINT `fk_tx_contract` FOREIGN KEY (`contract_id`) REFERENCES `contracts` (`id`) ON DELETE SET NULL
) ENGINE=InnoDB AUTO_INCREMENT=6 DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- Table: VEHICLES
DROP TABLE IF EXISTS `vehicles`;
CREATE TABLE `vehicles` (
  `id` int(11) NOT NULL AUTO_INCREMENT,
  `vehicle_code` varchar(50) DEFAULT NULL,
  `owner_customer_id` int(11) DEFAULT NULL,
  `bien_so` varchar(20) DEFAULT NULL,
  `hang_xe` varchar(100) DEFAULT NULL,
  `nam_san_xuat` int(11) DEFAULT NULL,
  `mau_sac` varchar(50) DEFAULT NULL,
  `description` text DEFAULT NULL,
  `created_at` datetime DEFAULT current_timestamp(),
  PRIMARY KEY (`id`),
  UNIQUE KEY `vehicle_code` (`vehicle_code`),
  KEY `fk_vehicle_customer` (`owner_customer_id`),
  CONSTRAINT `fk_vehicle_customer` FOREIGN KEY (`owner_customer_id`) REFERENCES `customers` (`id`) ON DELETE SET NULL
) ENGINE=InnoDB AUTO_INCREMENT=5 DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

SET FOREIGN_KEY_CHECKS=1;

-- ============================================================================
-- TABLE DATA
-- ============================================================================

-- Data for table: ACCOUNTS (4 rows)
INSERT INTO `accounts` (`id`, `account_code`, `employee_id`, `username`, `password`, `full_name`, `email`, `role`, `status`, `last_login`, `created_at`) VALUES ('1', 'TK001', '1', 'ketoan', '$2y$10$92IXUNpkjO0rOQ5byMi.Ye4oKoEa3Ro9llC/.og/at2.uheWG/igi', NULL, NULL, 'KeToan', '1', NULL, '2025-11-14 18:25:03');
INSERT INTO `accounts` (`id`, `account_code`, `employee_id`, `username`, `password`, `full_name`, `email`, `role`, `status`, `last_login`, `created_at`) VALUES ('2', 'TK002', '2', 'quanly', '$2y$10$92IXUNpkjO0rOQ5byMi.Ye4oKoEa3Ro9llC/.og/at2.uheWG/igi', NULL, NULL, 'QuanLy', '1', NULL, '2025-11-14 18:25:03');
INSERT INTO `accounts` (`id`, `account_code`, `employee_id`, `username`, `password`, `full_name`, `email`, `role`, `status`, `last_login`, `created_at`) VALUES ('3', 'TK003', '3', 'giamdinh', '$2y$10$92IXUNpkjO0rOQ5byMi.Ye4oKoEa3Ro9llC/.og/at2.uheWG/igi', NULL, NULL, 'GiamDinh', '1', NULL, '2025-11-14 18:25:03');
INSERT INTO `accounts` (`id`, `account_code`, `employee_id`, `username`, `password`, `full_name`, `email`, `role`, `status`, `last_login`, `created_at`) VALUES ('5', 'ACC001', '5', 'admin', '$2y$10$LOrzoeiWyh2MOIoobC1bT.vadlrzIKpVbogLL1pz6D6D90KRI7jNK', 'Administrator', 'admin@insurance.local', 'admin', '1', NULL, '2025-12-07 17:03:22');

-- Table: CHANGE_LOGS (empty)

-- Data for table: CLAIM_IMAGES (4 rows)
INSERT INTO `claim_images` (`id`, `image_code`, `claim_request_id`, `filename`, `path`, `uploaded_at`, `description`) VALUES ('1', 'IMG001', '1', 'photo1.jpg', '/uploads/claims/YC001/photo1.jpg', '2025-12-07 17:10:05', 'Ảnh hiện trường sự cố');
INSERT INTO `claim_images` (`id`, `image_code`, `claim_request_id`, `filename`, `path`, `uploaded_at`, `description`) VALUES ('2', 'IMG002', '1', 'photo2.jpg', '/uploads/claims/YC001/photo2.jpg', '2025-12-07 17:10:05', 'Ảnh xe hư hỏng');
INSERT INTO `claim_images` (`id`, `image_code`, `claim_request_id`, `filename`, `path`, `uploaded_at`, `description`) VALUES ('3', 'IMG003', '2', 'photo1.jpg', '/uploads/claims/YC002/photo1.jpg', '2025-12-07 17:10:05', 'Ảnh hiện trường');
INSERT INTO `claim_images` (`id`, `image_code`, `claim_request_id`, `filename`, `path`, `uploaded_at`, `description`) VALUES ('4', 'IMG004', '3', 'photo1.jpg', '/uploads/claims/YC003/photo1.jpg', '2025-12-07 17:10:05', 'Ảnh thiệt hại');

-- Data for table: CLAIM_REQUESTS (3 rows)
INSERT INTO `claim_requests` (`id`, `request_code`, `contract_id`, `ngay_yeu_cau`, `ngay_su_co`, `location`, `description`, `requested_amount`, `approved_amount`, `status`, `reviewer_employee_id`, `reviewed_date`, `created_at`) VALUES ('1', 'YC001', '1', '2024-06-01', '2024-05-28', NULL, NULL, '10000000.00', NULL, 'Chờ duyệt', NULL, NULL, '2025-12-07 17:10:05');
INSERT INTO `claim_requests` (`id`, `request_code`, `contract_id`, `ngay_yeu_cau`, `ngay_su_co`, `location`, `description`, `requested_amount`, `approved_amount`, `status`, `reviewer_employee_id`, `reviewed_date`, `created_at`) VALUES ('2', 'YC002', '2', '2024-06-10', '2024-06-05', NULL, NULL, '15000000.00', NULL, 'Đã phê duyệt', NULL, NULL, '2025-12-07 17:10:05');
INSERT INTO `claim_requests` (`id`, `request_code`, `contract_id`, `ngay_yeu_cau`, `ngay_su_co`, `location`, `description`, `requested_amount`, `approved_amount`, `status`, `reviewer_employee_id`, `reviewed_date`, `created_at`) VALUES ('3', 'YC003', '3', '2024-06-15', '2024-06-12', NULL, NULL, '8000000.00', NULL, 'Chờ duyệt', NULL, NULL, '2025-12-07 17:10:05');

-- Data for table: CONTRACTS (4 rows)
INSERT INTO `contracts` (`id`, `contract_code`, `customer_id`, `vehicle_id`, `package_id`, `sign_date`, `expiry_date`, `insurance_type`, `insurance_value`, `premium`, `status`, `created_at`) VALUES ('1', 'HD001', '1', '1', '1', '2024-01-01', '2025-01-01', NULL, NULL, '500000.00', 'active', '2025-12-07 17:10:05');
INSERT INTO `contracts` (`id`, `contract_code`, `customer_id`, `vehicle_id`, `package_id`, `sign_date`, `expiry_date`, `insurance_type`, `insurance_value`, `premium`, `status`, `created_at`) VALUES ('2', 'HD002', '2', '2', '2', '2024-02-15', '2025-02-15', NULL, NULL, '1000000.00', 'active', '2025-12-07 17:10:05');
INSERT INTO `contracts` (`id`, `contract_code`, `customer_id`, `vehicle_id`, `package_id`, `sign_date`, `expiry_date`, `insurance_type`, `insurance_value`, `premium`, `status`, `created_at`) VALUES ('3', 'HD003', '3', '3', '1', '2024-03-20', '2025-03-20', NULL, NULL, '500000.00', 'active', '2025-12-07 17:10:05');
INSERT INTO `contracts` (`id`, `contract_code`, `customer_id`, `vehicle_id`, `package_id`, `sign_date`, `expiry_date`, `insurance_type`, `insurance_value`, `premium`, `status`, `created_at`) VALUES ('4', 'HD004', '4', '4', '2', '2024-04-10', '2025-04-10', NULL, NULL, '1000000.00', 'active', '2025-12-07 17:10:05');

-- Data for table: CUSTOMERS (4 rows)
INSERT INTO `customers` (`id`, `customer_code`, `full_name`, `date_of_birth`, `id_card`, `address`, `phone`, `email`, `occupation`, `insurance_type`, `history`, `created_at`) VALUES ('1', 'KH001', 'Nguyễn Văn A', NULL, NULL, '123 Đường Lê Lợi, TP.HCM', '0901234567', 'nguyenvana@email.com', NULL, 'Bảo hiểm xe cơ bản', NULL, '2025-12-07 17:09:18');
INSERT INTO `customers` (`id`, `customer_code`, `full_name`, `date_of_birth`, `id_card`, `address`, `phone`, `email`, `occupation`, `insurance_type`, `history`, `created_at`) VALUES ('2', 'KH002', 'Trần Thị B', NULL, NULL, '456 Đường Nguyễn Huệ, Hà Nội', '0912345678', 'tranthib@email.com', NULL, 'Bảo hiểm xe toàn diện', NULL, '2025-12-07 17:09:18');
INSERT INTO `customers` (`id`, `customer_code`, `full_name`, `date_of_birth`, `id_card`, `address`, `phone`, `email`, `occupation`, `insurance_type`, `history`, `created_at`) VALUES ('3', 'KH003', 'Lê Văn C', NULL, NULL, '789 Đường Trần Hưng Đạo, Đà Nẵng', '0923456789', 'levanc@email.com', NULL, 'Bảo hiểm xe cơ bản', NULL, '2025-12-07 17:09:18');
INSERT INTO `customers` (`id`, `customer_code`, `full_name`, `date_of_birth`, `id_card`, `address`, `phone`, `email`, `occupation`, `insurance_type`, `history`, `created_at`) VALUES ('4', 'KH004', 'Phạm Thị D', NULL, NULL, '321 Đường Hai Bà Trưng, TP.HCM', '0934567890', 'phamthid@email.com', NULL, 'Bảo hiểm xe toàn diện', NULL, '2025-12-07 17:09:18');

-- Data for table: EMPLOYEES (4 rows)
INSERT INTO `employees` (`id`, `employee_code`, `full_name`, `date_of_birth`, `gender`, `address`, `phone`, `email`, `department`, `status`, `created_at`) VALUES ('1', 'NV001', 'K??? To??n', '1990-05-15', '1', 'H?? N???i', '0912345678', 'ketoan@company.com', 'K??? to??n', '1', '2025-11-14 18:25:03');
INSERT INTO `employees` (`id`, `employee_code`, `full_name`, `date_of_birth`, `gender`, `address`, `phone`, `email`, `department`, `status`, `created_at`) VALUES ('2', 'NV002', 'Qu???n L??', '1985-03-20', '0', 'H?? N???i', '0923456789', 'quanly@company.com', 'Qu???n l??', '1', '2025-11-14 18:25:03');
INSERT INTO `employees` (`id`, `employee_code`, `full_name`, `date_of_birth`, `gender`, `address`, `phone`, `email`, `department`, `status`, `created_at`) VALUES ('3', 'NV003', 'Gi??m ?????nh', '1992-07-10', '1', 'H?? N???i', '0934567890', 'giamdinh@company.com', 'Gi??m ?????nh', '1', '2025-11-14 18:25:03');
INSERT INTO `employees` (`id`, `employee_code`, `full_name`, `date_of_birth`, `gender`, `address`, `phone`, `email`, `department`, `status`, `created_at`) VALUES ('5', 'EMP001', 'Administrator', NULL, NULL, NULL, '0000000000', 'admin@insurance.local', 'Management', '1', '2025-12-07 17:03:22');

-- Data for table: PACKAGES (3 rows)
INSERT INTO `packages` (`id`, `code`, `name`, `description`, `premium`, `coverage_amount`, `duration_months`, `status`, `created_at`) VALUES ('1', 'PKG001', 'Bảo hiểm Cơ bản', NULL, '500000.00', '50000000.00', '12', '1', '2025-12-07 17:10:05');
INSERT INTO `packages` (`id`, `code`, `name`, `description`, `premium`, `coverage_amount`, `duration_months`, `status`, `created_at`) VALUES ('2', 'PKG002', 'Bảo hiểm Toàn diện', NULL, '1000000.00', '100000000.00', '12', '1', '2025-12-07 17:10:05');
INSERT INTO `packages` (`id`, `code`, `name`, `description`, `premium`, `coverage_amount`, `duration_months`, `status`, `created_at`) VALUES ('3', 'PKG003', 'Bảo hiểm Cao cấp', NULL, '1500000.00', '150000000.00', '12', '1', '2025-12-07 17:10:05');

-- Data for table: PAYMENTS (6 rows)
INSERT INTO `payments` (`id`, `payment_code`, `type`, `contract_id`, `claim_request_id`, `amount`, `payment_date`, `note`, `status`, `created_at`) VALUES ('1', 'PT001', 'receipt', '1', NULL, '500000.00', '2024-01-05', NULL, 'Hoạt động', '2025-12-07 17:10:05');
INSERT INTO `payments` (`id`, `payment_code`, `type`, `contract_id`, `claim_request_id`, `amount`, `payment_date`, `note`, `status`, `created_at`) VALUES ('2', 'PT002', 'receipt', '2', NULL, '1000000.00', '2024-02-20', NULL, 'Hoạt động', '2025-12-07 17:10:05');
INSERT INTO `payments` (`id`, `payment_code`, `type`, `contract_id`, `claim_request_id`, `amount`, `payment_date`, `note`, `status`, `created_at`) VALUES ('3', 'PT003', 'disbursement', '1', NULL, '10000000.00', '2024-06-15', NULL, 'Hoạt động', '2025-12-07 17:10:05');
INSERT INTO `payments` (`id`, `payment_code`, `type`, `contract_id`, `claim_request_id`, `amount`, `payment_date`, `note`, `status`, `created_at`) VALUES ('4', 'PT004', 'disbursement', '2', NULL, '15000000.00', '2024-06-25', NULL, 'Hoạt động', '2025-12-07 17:10:05');
INSERT INTO `payments` (`id`, `payment_code`, `type`, `contract_id`, `claim_request_id`, `amount`, `payment_date`, `note`, `status`, `created_at`) VALUES ('5', 'PT005', 'receipt', '3', NULL, '500000.00', '2024-03-25', NULL, 'Hoạt động', '2025-12-07 17:10:05');
INSERT INTO `payments` (`id`, `payment_code`, `type`, `contract_id`, `claim_request_id`, `amount`, `payment_date`, `note`, `status`, `created_at`) VALUES ('6', 'PT006', 'receipt', '4', NULL, '1000000.00', '2024-04-15', NULL, 'Hoạt động', '2025-12-07 17:10:05');

-- Data for table: TRANSACTIONS (5 rows)
INSERT INTO `transactions` (`id`, `contract_id`, `transaction_type`, `amount`, `transaction_date`, `description`, `created_at`) VALUES ('1', '1', 'Premium Payment', '500000.00', '2024-01-05', 'Thanh toán phí bảo hiểm', '2025-12-07 17:10:05');
INSERT INTO `transactions` (`id`, `contract_id`, `transaction_type`, `amount`, `transaction_date`, `description`, `created_at`) VALUES ('2', '2', 'Claim Payment', '1000000.00', '2024-06-25', 'Thanh toán bồi thường', '2025-12-07 17:10:05');
INSERT INTO `transactions` (`id`, `contract_id`, `transaction_type`, `amount`, `transaction_date`, `description`, `created_at`) VALUES ('3', '3', 'Premium Payment', '500000.00', '2024-03-25', 'Thanh toán phí bảo hiểm', '2025-12-07 17:10:05');
INSERT INTO `transactions` (`id`, `contract_id`, `transaction_type`, `amount`, `transaction_date`, `description`, `created_at`) VALUES ('4', '4', 'Refund', '50000.00', '2024-05-10', 'Hoàn tiền điều chỉnh', '2025-12-07 17:10:05');
INSERT INTO `transactions` (`id`, `contract_id`, `transaction_type`, `amount`, `transaction_date`, `description`, `created_at`) VALUES ('5', '1', 'Claim Payment', '10000000.00', '2024-06-15', 'Thanh toán bồi thường yêu cầu YC001', '2025-12-07 17:10:05');

-- Data for table: VEHICLES (4 rows)
INSERT INTO `vehicles` (`id`, `vehicle_code`, `owner_customer_id`, `bien_so`, `hang_xe`, `nam_san_xuat`, `mau_sac`, `description`, `created_at`) VALUES ('1', 'XE001', '1', '51A-12345', 'Toyota', '2020', NULL, NULL, '2025-12-07 17:10:05');
INSERT INTO `vehicles` (`id`, `vehicle_code`, `owner_customer_id`, `bien_so`, `hang_xe`, `nam_san_xuat`, `mau_sac`, `description`, `created_at`) VALUES ('2', 'XE002', '2', '29C-67890', 'Honda', '2021', NULL, NULL, '2025-12-07 17:10:05');
INSERT INTO `vehicles` (`id`, `vehicle_code`, `owner_customer_id`, `bien_so`, `hang_xe`, `nam_san_xuat`, `mau_sac`, `description`, `created_at`) VALUES ('3', 'XE003', '3', '92Z-24680', 'Ford', '2019', NULL, NULL, '2025-12-07 17:10:05');
INSERT INTO `vehicles` (`id`, `vehicle_code`, `owner_customer_id`, `bien_so`, `hang_xe`, `nam_san_xuat`, `mau_sac`, `description`, `created_at`) VALUES ('4', 'XE004', '4', '50B-13579', 'Mazda', '2022', NULL, NULL, '2025-12-07 17:10:05');


-- ============================================================================
-- EXPORT SUMMARY
-- ============================================================================
-- Export completed: 2025-12-07 11:10:15
-- Total tables: 11
-- Total rows: 41
-- Database: unified_insurance
-- Charset: utf8mb4

-- TABLE ROW BREAKDOWN:
--   accounts            : 4     rows
--   change_logs         : 0     rows
--   claim_images        : 4     rows
--   claim_requests      : 3     rows
--   contracts           : 4     rows
--   customers           : 4     rows
--   employees           : 4     rows
--   packages            : 3     rows
--   payments            : 6     rows
--   transactions        : 5     rows
--   vehicles            : 4     rows

-- ============================================================================
