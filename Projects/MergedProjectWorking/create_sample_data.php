<?php
/**
 * Create sample data for unified_insurance database
 */

try {
    $pdo = new PDO('mysql:host=localhost;dbname=unified_insurance;charset=utf8mb4', 'root', '');
    $pdo->setAttribute(PDO::ATTR_ERRMODE, PDO::ERRMODE_EXCEPTION);
    
    echo "=== DATABASE STRUCTURE VERIFICATION ===\n\n";
    
    // List all tables
    $result = $pdo->query("SELECT TABLE_NAME FROM INFORMATION_SCHEMA.TABLES WHERE TABLE_SCHEMA='unified_insurance'");
    $tables = $result->fetchAll(PDO::FETCH_COLUMN);
    sort($tables);
    
    echo "Tables found:\n";
    foreach ($tables as $t) {
        echo "  ✓ $t\n";
    }
    
    echo "\n=== CURRENT DATA ===\n\n";
    
    foreach ($tables as $table) {
        $result = $pdo->query("SELECT COUNT(*) as cnt FROM `$table`");
        $row = $result->fetch(PDO::FETCH_ASSOC);
        $count = $row['cnt'];
        echo str_pad($table, 20) . ": " . str_pad($count, 5) . " rows\n";
    }
    
    echo "\n=== INSERTING SAMPLE DATA ===\n\n";
    
    // Insert sample customers
    echo "Inserting customers...\n";
    $pdo->exec("
    INSERT INTO customers (customer_code, full_name, phone, email, insurance_type, address) VALUES
    ('KH001', 'Nguyễn Văn A', '0901234567', 'nguyenvana@email.com', 'Bảo hiểm xe cơ bản', '123 Đường Lê Lợi, TP.HCM'),
    ('KH002', 'Trần Thị B', '0912345678', 'tranthib@email.com', 'Bảo hiểm xe toàn diện', '456 Đường Nguyễn Huệ, Hà Nội'),
    ('KH003', 'Lê Văn C', '0923456789', 'levanc@email.com', 'Bảo hiểm xe cơ bản', '789 Đường Trần Hưng Đạo, Đà Nẵng'),
    ('KH004', 'Phạm Thị D', '0934567890', 'phamthid@email.com', 'Bảo hiểm xe toàn diện', '321 Đường Hai Bà Trưng, TP.HCM')
    ON DUPLICATE KEY UPDATE full_name=VALUES(full_name);
    ");
    echo "  ✓ 4 customers inserted\n";
    
    // Insert sample vehicles
    echo "Inserting vehicles...\n";
    $pdo->exec("
    INSERT INTO vehicles (vehicle_code, owner_customer_id, bien_so, hang_xe, nam_san_xuat) VALUES
    ('XE001', 1, '51A-12345', 'Toyota', 2020),
    ('XE002', 2, '29C-67890', 'Honda', 2021),
    ('XE003', 3, '92Z-24680', 'Ford', 2019),
    ('XE004', 4, '50B-13579', 'Mazda', 2022)
    ON DUPLICATE KEY UPDATE bien_so=VALUES(bien_so);
    ");
    echo "  ✓ 4 vehicles inserted\n";
    
    // Insert sample packages
    echo "Inserting insurance packages...\n";
    $pdo->exec("
    INSERT INTO packages (code, name, premium, coverage_amount, duration_months) VALUES
    ('PKG001', 'Bảo hiểm Cơ bản', 500000, 50000000, 12),
    ('PKG002', 'Bảo hiểm Toàn diện', 1000000, 100000000, 12),
    ('PKG003', 'Bảo hiểm Cao cấp', 1500000, 150000000, 12)
    ON DUPLICATE KEY UPDATE premium=VALUES(premium);
    ");
    echo "  ✓ 3 packages inserted\n";
    
    // Insert sample contracts
    echo "Inserting contracts...\n";
    $pdo->exec("
    INSERT INTO contracts (contract_code, customer_id, vehicle_id, package_id, sign_date, expiry_date, premium, status) VALUES
    ('HD001', 1, 1, 1, '2024-01-01', '2025-01-01', 500000, 'active'),
    ('HD002', 2, 2, 2, '2024-02-15', '2025-02-15', 1000000, 'active'),
    ('HD003', 3, 3, 1, '2024-03-20', '2025-03-20', 500000, 'active'),
    ('HD004', 4, 4, 2, '2024-04-10', '2025-04-10', 1000000, 'active')
    ON DUPLICATE KEY UPDATE status=VALUES(status);
    ");
    echo "  ✓ 4 contracts inserted\n";
    
    // Insert sample claim requests
    echo "Inserting claim requests...\n";
    $pdo->exec("
    INSERT INTO claim_requests (request_code, contract_id, ngay_yeu_cau, ngay_su_co, requested_amount, status) VALUES
    ('YC001', 1, '2024-06-01', '2024-05-28', 10000000, 'Chờ duyệt'),
    ('YC002', 2, '2024-06-10', '2024-06-05', 15000000, 'Đã phê duyệt'),
    ('YC003', 3, '2024-06-15', '2024-06-12', 8000000, 'Chờ duyệt')
    ON DUPLICATE KEY UPDATE requested_amount=VALUES(requested_amount);
    ");
    echo "  ✓ 3 claim requests inserted\n";
    
    // Insert sample claim images
    echo "Inserting claim images...\n";
    $pdo->exec("
    INSERT INTO claim_images (image_code, claim_request_id, filename, path, description) VALUES
    ('IMG001', 1, 'photo1.jpg', '/uploads/claims/YC001/photo1.jpg', 'Ảnh hiện trường sự cố'),
    ('IMG002', 1, 'photo2.jpg', '/uploads/claims/YC001/photo2.jpg', 'Ảnh xe hư hỏng'),
    ('IMG003', 2, 'photo1.jpg', '/uploads/claims/YC002/photo1.jpg', 'Ảnh hiện trường'),
    ('IMG004', 3, 'photo1.jpg', '/uploads/claims/YC003/photo1.jpg', 'Ảnh thiệt hại')
    ON DUPLICATE KEY UPDATE path=VALUES(path);
    ");
    echo "  ✓ 4 claim images inserted\n";
    
    // Insert sample payments
    echo "Inserting payments...\n";
    $pdo->exec("
    INSERT INTO payments (payment_code, type, contract_id, amount, payment_date, status) VALUES
    ('PT001', 'receipt', 1, 500000, '2024-01-05', 'Hoạt động'),
    ('PT002', 'receipt', 2, 1000000, '2024-02-20', 'Hoạt động'),
    ('PT003', 'disbursement', 1, 10000000, '2024-06-15', 'Hoạt động'),
    ('PT004', 'disbursement', 2, 15000000, '2024-06-25', 'Hoạt động'),
    ('PT005', 'receipt', 3, 500000, '2024-03-25', 'Hoạt động'),
    ('PT006', 'receipt', 4, 1000000, '2024-04-15', 'Hoạt động')
    ON DUPLICATE KEY UPDATE amount=VALUES(amount);
    ");
    echo "  ✓ 6 payments inserted\n";
    
    // Insert sample transactions
    echo "Inserting transactions...\n";
    $pdo->exec("
    INSERT INTO transactions (contract_id, transaction_type, amount, transaction_date, description) VALUES
    (1, 'Premium Payment', 500000, '2024-01-05', 'Thanh toán phí bảo hiểm'),
    (2, 'Claim Payment', 1000000, '2024-06-25', 'Thanh toán bồi thường'),
    (3, 'Premium Payment', 500000, '2024-03-25', 'Thanh toán phí bảo hiểm'),
    (4, 'Refund', 50000, '2024-05-10', 'Hoàn tiền điều chỉnh'),
    (1, 'Claim Payment', 10000000, '2024-06-15', 'Thanh toán bồi thường yêu cầu YC001')
    ");
    echo "  ✓ 5 transactions inserted\n";
    
    echo "\n=== DATA VERIFICATION ===\n\n";
    
    foreach ($tables as $table) {
        $result = $pdo->query("SELECT COUNT(*) as cnt FROM `$table`");
        $row = $result->fetch(PDO::FETCH_ASSOC);
        $count = $row['cnt'];
        echo str_pad($table, 20) . ": " . str_pad($count, 5) . " rows\n";
    }
    
    echo "\n✓ Sample data created successfully!\n";
    
} catch (Exception $e) {
    echo "Error: " . $e->getMessage() . "\n";
    die(1);
}
?>
