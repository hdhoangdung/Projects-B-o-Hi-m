<?php
/**
 * Setup Admin Account
 */

try {
    $pdo = new PDO('mysql:host=localhost;dbname=unified_insurance;charset=utf8mb4', 'root', '');
    $pdo->setAttribute(PDO::ATTR_ERRMODE, PDO::ERRMODE_EXCEPTION);
    
    // Check existing accounts
    echo "=== Current Accounts ===\n";
    $stmt = $pdo->query('SELECT id, username, role, status FROM accounts');
    $accounts = $stmt->fetchAll(PDO::FETCH_ASSOC);
    
    if (empty($accounts)) {
        echo "No accounts found.\n";
    } else {
        foreach ($accounts as $acc) {
            echo "ID: {$acc['id']} | Username: {$acc['username']} | Role: {$acc['role']} | Status: {$acc['status']}\n";
        }
    }
    
    // Check if admin exists
    $stmt = $pdo->prepare('SELECT id FROM accounts WHERE username = ?');
    $stmt->execute(['admin']);
    $admin = $stmt->fetch();
    
    if ($admin) {
        echo "\n✓ Admin account exists. Updating password...\n";
        $hashedPassword = password_hash('admin123', PASSWORD_BCRYPT);
        $stmt = $pdo->prepare('UPDATE accounts SET password = ? WHERE username = ?');
        $stmt->execute([$hashedPassword, 'admin']);
        echo "✓ Admin password updated to: admin123\n";
    } else {
        echo "\n✗ Admin account does not exist. Creating...\n";
        
        // Create employee first
        $stmt = $pdo->prepare('INSERT INTO employees (employee_code, full_name, email, phone, department, status) VALUES (?, ?, ?, ?, ?, 1)');
        $stmt->execute(['EMP001', 'Administrator', 'admin@insurance.local', '0000000000', 'Management']);
        $employeeId = $pdo->lastInsertId();
        
        // Create admin account
        $hashedPassword = password_hash('admin123', PASSWORD_BCRYPT);
        $stmt = $pdo->prepare('INSERT INTO accounts (account_code, employee_id, username, password, full_name, email, role, status) VALUES (?, ?, ?, ?, ?, ?, ?, 1)');
        $stmt->execute(['ACC001', $employeeId, 'admin', $hashedPassword, 'Administrator', 'admin@insurance.local', 'admin']);
        
        echo "✓ Admin account created successfully!\n";
        echo "✓ Username: admin\n";
        echo "✓ Password: admin123\n";
        echo "✓ Role: admin\n";
    }
    
    echo "\n=== Setup Complete ===\n";
    echo "You can now login with:\n";
    echo "Username: admin\n";
    echo "Password: admin123\n";
    
} catch (Exception $e) {
    echo "Error: " . $e->getMessage() . "\n";
}
?>
