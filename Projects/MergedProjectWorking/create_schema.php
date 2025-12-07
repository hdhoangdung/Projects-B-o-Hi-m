<?php
/**
 * Create unified_insurance database schema
 */

try {
    $pdo = new PDO('mysql:host=localhost;dbname=unified_insurance;charset=utf8mb4', 'root', '');
    $pdo->setAttribute(PDO::ATTR_ERRMODE, PDO::ERRMODE_EXCEPTION);
    
    echo "=== CREATING DATABASE SCHEMA ===\n\n";
    
    $pdo->exec("SET FOREIGN_KEY_CHECKS=0");
    
    // Customers table
    echo "Creating customers table...\n";
    $pdo->exec("
    CREATE TABLE IF NOT EXISTS customers (
      id INT AUTO_INCREMENT PRIMARY KEY,
      customer_code VARCHAR(50) UNIQUE,
      full_name VARCHAR(255) NOT NULL,
      date_of_birth DATE NULL,
      id_card VARCHAR(50) DEFAULT NULL,
      address TEXT NULL,
      phone VARCHAR(20) NULL,
      email VARCHAR(255) NULL,
      occupation VARCHAR(100) NULL,
      insurance_type VARCHAR(100) NULL,
      history TEXT NULL,
      created_at DATETIME DEFAULT CURRENT_TIMESTAMP
    ) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci
    ");
    echo "  ✓ customers\n";
    
    // Vehicles table
    echo "Creating vehicles table...\n";
    $pdo->exec("
    CREATE TABLE IF NOT EXISTS vehicles (
      id INT AUTO_INCREMENT PRIMARY KEY,
      vehicle_code VARCHAR(50) UNIQUE,
      owner_customer_id INT NULL,
      bien_so VARCHAR(20) DEFAULT NULL,
      hang_xe VARCHAR(100) DEFAULT NULL,
      nam_san_xuat INT NULL,
      mau_sac VARCHAR(50) DEFAULT NULL,
      description TEXT NULL,
      created_at DATETIME DEFAULT CURRENT_TIMESTAMP,
      CONSTRAINT fk_vehicle_customer FOREIGN KEY (owner_customer_id) REFERENCES customers(id) ON DELETE SET NULL
    ) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci
    ");
    echo "  ✓ vehicles\n";
    
    // Packages table
    echo "Creating packages table...\n";
    $pdo->exec("
    CREATE TABLE IF NOT EXISTS packages (
      id INT AUTO_INCREMENT PRIMARY KEY,
      code VARCHAR(50) UNIQUE,
      name VARCHAR(255) NOT NULL,
      description TEXT NULL,
      premium DECIMAL(15,2) NULL,
      coverage_amount DECIMAL(15,2) NULL,
      duration_months INT NULL,
      status TINYINT(1) DEFAULT 1,
      created_at DATETIME DEFAULT CURRENT_TIMESTAMP
    ) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci
    ");
    echo "  ✓ packages\n";
    
    // Contracts table
    echo "Creating contracts table...\n";
    $pdo->exec("
    CREATE TABLE IF NOT EXISTS contracts (
      id INT AUTO_INCREMENT PRIMARY KEY,
      contract_code VARCHAR(50) UNIQUE,
      customer_id INT NOT NULL,
      vehicle_id INT NULL,
      package_id INT NULL,
      sign_date DATE NULL,
      expiry_date DATE NULL,
      insurance_type VARCHAR(100) NULL,
      insurance_value DECIMAL(20,2) NULL,
      premium DECIMAL(20,2) NULL,
      status VARCHAR(50) DEFAULT 'active',
      created_at DATETIME DEFAULT CURRENT_TIMESTAMP,
      CONSTRAINT fk_contract_customer FOREIGN KEY (customer_id) REFERENCES customers(id) ON DELETE CASCADE,
      CONSTRAINT fk_contract_vehicle FOREIGN KEY (vehicle_id) REFERENCES vehicles(id) ON DELETE SET NULL,
      CONSTRAINT fk_contract_package FOREIGN KEY (package_id) REFERENCES packages(id) ON DELETE SET NULL
    ) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci
    ");
    echo "  ✓ contracts\n";
    
    // Payments table
    echo "Creating payments table...\n";
    $pdo->exec("
    CREATE TABLE IF NOT EXISTS payments (
      id INT AUTO_INCREMENT PRIMARY KEY,
      payment_code VARCHAR(50) UNIQUE,
      type ENUM('receipt','disbursement','fee','refund') DEFAULT 'receipt',
      contract_id INT NULL,
      claim_request_id INT NULL,
      amount DECIMAL(20,2) NOT NULL,
      payment_date DATE NULL,
      note TEXT NULL,
      status VARCHAR(50) DEFAULT 'Hoạt động',
      created_at DATETIME DEFAULT CURRENT_TIMESTAMP,
      CONSTRAINT fk_pay_contract FOREIGN KEY (contract_id) REFERENCES contracts(id) ON DELETE SET NULL
    ) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci
    ");
    echo "  ✓ payments\n";
    
    // Transactions table
    echo "Creating transactions table...\n";
    $pdo->exec("
    CREATE TABLE IF NOT EXISTS transactions (
      id INT AUTO_INCREMENT PRIMARY KEY,
      contract_id INT NULL,
      transaction_type VARCHAR(100) NULL,
      amount DECIMAL(20,2) NULL,
      transaction_date DATE NULL,
      description TEXT NULL,
      created_at DATETIME DEFAULT CURRENT_TIMESTAMP,
      CONSTRAINT fk_tx_contract FOREIGN KEY (contract_id) REFERENCES contracts(id) ON DELETE SET NULL
    ) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci
    ");
    echo "  ✓ transactions\n";
    
    // Claim requests table
    echo "Creating claim_requests table...\n";
    $pdo->exec("
    CREATE TABLE IF NOT EXISTS claim_requests (
      id INT AUTO_INCREMENT PRIMARY KEY,
      request_code VARCHAR(50) UNIQUE,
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
    ) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci
    ");
    echo "  ✓ claim_requests\n";
    
    // Claim images table
    echo "Creating claim_images table...\n";
    $pdo->exec("
    CREATE TABLE IF NOT EXISTS claim_images (
      id INT AUTO_INCREMENT PRIMARY KEY,
      image_code VARCHAR(50) UNIQUE,
      claim_request_id INT NULL,
      filename VARCHAR(255) NOT NULL,
      path VARCHAR(500) NOT NULL,
      uploaded_at DATETIME DEFAULT CURRENT_TIMESTAMP,
      description VARCHAR(200) NULL,
      CONSTRAINT fk_img_claim FOREIGN KEY (claim_request_id) REFERENCES claim_requests(id) ON DELETE CASCADE
    ) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci
    ");
    echo "  ✓ claim_images\n";
    
    $pdo->exec("SET FOREIGN_KEY_CHECKS=1");
    
    echo "\n✓ All tables created successfully!\n\n";
    
    // Verify tables
    $result = $pdo->query("SELECT TABLE_NAME FROM INFORMATION_SCHEMA.TABLES WHERE TABLE_SCHEMA='unified_insurance' ORDER BY TABLE_NAME");
    $tables = $result->fetchAll(PDO::FETCH_COLUMN);
    
    echo "Tables in unified_insurance:\n";
    foreach ($tables as $t) {
        echo "  ✓ $t\n";
    }
    
} catch (Exception $e) {
    echo "Error: " . $e->getMessage() . "\n";
    die(1);
}
?>
