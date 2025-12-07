-- Unified database schema: database_final.sql
-- Database: unified_insurance

CREATE DATABASE IF NOT EXISTS `unified_insurance` DEFAULT CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci;
USE `unified_insurance`;

-- DROP tables if exist (safe reset during import)
SET FOREIGN_KEY_CHECKS=0;

DROP TABLE IF EXISTS claim_images;
DROP TABLE IF EXISTS claim_requests;
DROP TABLE IF EXISTS payments;
DROP TABLE IF EXISTS transactions;
DROP TABLE IF EXISTS contracts;
DROP TABLE IF EXISTS vehicles;
DROP TABLE IF EXISTS packages;
DROP TABLE IF EXISTS customers;
DROP TABLE IF EXISTS employees;
DROP TABLE IF EXISTS accounts;
DROP TABLE IF EXISTS change_logs;

-- Customers (merged fields from different modules)
CREATE TABLE customers (
  id INT AUTO_INCREMENT PRIMARY KEY,
  customer_code VARCHAR(50) UNIQUE,
  full_name VARCHAR(255) NOT NULL,
  name VARCHAR(255) GENERATED ALWAYS AS (COALESCE(full_name, '')) VIRTUAL,
  date_of_birth DATE NULL,
  dob DATE NULL,
  id_card VARCHAR(50) DEFAULT NULL,
  cccd VARCHAR(20) DEFAULT NULL,
  address TEXT NULL,
  phone VARCHAR(20) NULL,
  email VARCHAR(255) NULL,
  occupation VARCHAR(100) NULL,
  insurance_type VARCHAR(100) NULL,
  history TEXT NULL,
  created_at DATETIME DEFAULT CURRENT_TIMESTAMP
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- Vehicles (xeoto / vehicles)
CREATE TABLE vehicles (
  id INT AUTO_INCREMENT PRIMARY KEY,
  vehicle_code VARCHAR(50) UNIQUE,
  ma_xe VARCHAR(50),
  owner_customer_id INT NULL,
  bien_so VARCHAR(20) DEFAULT NULL,
  hang_xe VARCHAR(100) DEFAULT NULL,
  dong_xe VARCHAR(100) DEFAULT NULL,
  nam_san_xuat INT NULL,
  mau_sac VARCHAR(50) DEFAULT NULL,
  so_khung VARCHAR(50) DEFAULT NULL,
  so_may VARCHAR(50) DEFAULT NULL,
  description TEXT NULL,
  created_at DATETIME DEFAULT CURRENT_TIMESTAMP,
  CONSTRAINT fk_vehicle_customer FOREIGN KEY (owner_customer_id) REFERENCES customers(id) ON DELETE SET NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- Insurance packages / goi baohiem
CREATE TABLE packages (
  id INT AUTO_INCREMENT PRIMARY KEY,
  code VARCHAR(50) UNIQUE,
  ma_goi VARCHAR(50),
  name VARCHAR(255) NOT NULL,
  description TEXT NULL,
  premium DECIMAL(15,2) NULL,
  coverage_amount DECIMAL(15,2) NULL,
  duration_months INT NULL,
  status TINYINT(1) DEFAULT 1,
  created_at DATETIME DEFAULT CURRENT_TIMESTAMP
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- Contracts / HopDong
CREATE TABLE contracts (
  id INT AUTO_INCREMENT PRIMARY KEY,
  contract_code VARCHAR(50) UNIQUE,
  ma_hd VARCHAR(50),
  customer_id INT NOT NULL,
  vehicle_id INT NULL,
  package_id INT NULL,
  sign_date DATE NULL,
  expiry_date DATE NULL,
  insurance_type VARCHAR(100) NULL,
  insurance_value DECIMAL(20,2) NULL,
  premium DECIMAL(20,2) NULL,
  status ENUM('active','suspended','expired','Chưa thanh toán','Đã thanh toán') DEFAULT 'active',
  created_at DATETIME DEFAULT CURRENT_TIMESTAMP,
  CONSTRAINT fk_contract_customer FOREIGN KEY (customer_id) REFERENCES customers(id) ON DELETE CASCADE,
  CONSTRAINT fk_contract_vehicle FOREIGN KEY (vehicle_id) REFERENCES vehicles(id) ON DELETE SET NULL,
  CONSTRAINT fk_contract_package FOREIGN KEY (package_id) REFERENCES packages(id) ON DELETE SET NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- Payments (phieuthu, phieuchi generalized)
CREATE TABLE payments (
  id INT AUTO_INCREMENT PRIMARY KEY,
  payment_code VARCHAR(50) UNIQUE,
  type ENUM('receipt','disbursement','fee','refund') DEFAULT 'receipt',
  contract_id INT NULL,
  claim_request_id INT NULL,
  amount DECIMAL(20,2) NOT NULL,
  payment_date DATE NULL,
  note TEXT NULL,
  employee_code VARCHAR(50) NULL,
  status VARCHAR(50) DEFAULT 'Hoạt động',
  created_at DATETIME DEFAULT CURRENT_TIMESTAMP,
  CONSTRAINT fk_pay_contract FOREIGN KEY (contract_id) REFERENCES contracts(id) ON DELETE SET NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- Transactions (generic transactions table present in module-1)
CREATE TABLE transactions (
  id INT AUTO_INCREMENT PRIMARY KEY,
  contract_id INT NULL,
  transaction_type VARCHAR(100) NULL,
  amount DECIMAL(20,2) NULL,
  transaction_date DATE NULL,
  description TEXT NULL,
  created_at DATETIME DEFAULT CURRENT_TIMESTAMP,
  CONSTRAINT fk_tx_contract FOREIGN KEY (contract_id) REFERENCES contracts(id) ON DELETE SET NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- Claim requests (yeucauboithuong)
CREATE TABLE claim_requests (
  id INT AUTO_INCREMENT PRIMARY KEY,
  request_code VARCHAR(50) UNIQUE,
  ma_yc VARCHAR(50),
  contract_id INT NULL,
  ngay_yeu_cau DATE NULL,
  ngay_su_co DATE NULL,
  location VARCHAR(255) NULL,
  description TEXT NULL,
  requested_amount DECIMAL(20,2) NULL,
  approved_amount DECIMAL(20,2) NULL,
  status VARCHAR(50) DEFAULT 'Chờ duyệt',
  reviewer_employee_id INT NULL,
  reviewed_date DATE NULL,
  created_at DATETIME DEFAULT CURRENT_TIMESTAMP,
  CONSTRAINT fk_claim_contract FOREIGN KEY (contract_id) REFERENCES contracts(id) ON DELETE SET NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- Claim images
CREATE TABLE claim_images (
  id INT AUTO_INCREMENT PRIMARY KEY,
  image_code VARCHAR(50) UNIQUE,
  claim_request_id INT NULL,
  filename VARCHAR(255) NOT NULL,
  path VARCHAR(500) NOT NULL,
  uploaded_at DATETIME DEFAULT CURRENT_TIMESTAMP,
  description VARCHAR(200) NULL,
  CONSTRAINT fk_img_claim FOREIGN KEY (claim_request_id) REFERENCES claim_requests(id) ON DELETE CASCADE
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- Employees (nhanvien)
CREATE TABLE employees (
  id INT AUTO_INCREMENT PRIMARY KEY,
  employee_code VARCHAR(50) UNIQUE,
  full_name VARCHAR(255) NOT NULL,
  date_of_birth DATE NULL,
  gender TINYINT(1) NULL,
  address VARCHAR(255) NULL,
  phone VARCHAR(20) NULL,
  email VARCHAR(255) NULL,
  department VARCHAR(100) NULL,
  status TINYINT(1) DEFAULT 1,
  created_at DATETIME DEFAULT CURRENT_TIMESTAMP
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- Accounts / users / taikhoan
CREATE TABLE accounts (
  id INT AUTO_INCREMENT PRIMARY KEY,
  account_code VARCHAR(50) UNIQUE,
  employee_id INT NULL,
  username VARCHAR(100) UNIQUE NOT NULL,
  password VARCHAR(255) NOT NULL,
  full_name VARCHAR(255) NULL,
  email VARCHAR(255) NULL,
  role VARCHAR(50) DEFAULT 'staff',
  status TINYINT(1) DEFAULT 1,
  last_login DATETIME NULL,
  created_at DATETIME DEFAULT CURRENT_TIMESTAMP,
  CONSTRAINT fk_account_employee FOREIGN KEY (employee_id) REFERENCES employees(id) ON DELETE SET NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- Change / history logs
CREATE TABLE change_logs (
  id INT AUTO_INCREMENT PRIMARY KEY,
  table_name VARCHAR(100) NOT NULL,
  record_key VARCHAR(100) NOT NULL,
  action VARCHAR(50) NOT NULL,
  old_data TEXT NULL,
  new_data TEXT NULL,
  employee_code VARCHAR(50) NULL,
  created_at DATETIME DEFAULT CURRENT_TIMESTAMP
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

SET FOREIGN_KEY_CHECKS=1;

-- Notes:
-- 1) This unified schema merges fields from the module SQL files. During import you may need to migrate/transform data rows.
-- 2) Keep database_final.sql as authoritative; sample import steps are in the merge_report.md

COMMIT;