<?php
/**
 * Unified Dashboard / Home Page
 * Main entry point for authenticated users
 */
require_once __DIR__ . '/../common/config.php';
require_auth();
?>
<!DOCTYPE html>
<html lang="vi">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Dashboard - <?php echo escape(APP_NAME); ?></title>
    <link rel="stylesheet" href="<?php echo BASE_URL; ?>common/css/style.css">
    <link rel="stylesheet" href="<?php echo BASE_URL; ?>common/css/unified.css">
    <link href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.0.0/css/all.min.css" rel="stylesheet">
    <style>
        .dashboard-container {
            max-width: 1200px;
            margin: 0 auto;
            padding: 20px;
        }
        .dashboard-header {
            text-align: center;
            margin-bottom: 40px;
        }
        .dashboard-header h1 {
            font-size: 32px;
            color: #333;
            margin: 0 0 10px 0;
        }
        .dashboard-header p {
            color: #666;
            font-size: 16px;
        }
        .features-grid {
            display: grid;
            grid-template-columns: repeat(auto-fit, minmax(280px, 1fr));
            gap: 20px;
            margin-bottom: 40px;
        }
        .feature-card {
            background: white;
            border: 1px solid #eee;
            border-radius: 8px;
            padding: 25px;
            text-align: center;
            transition: all 0.3s ease;
            box-shadow: 0 2px 8px rgba(0, 0, 0, 0.05);
            text-decoration: none;
            color: inherit;
            display: block;
        }
        .feature-card:hover {
            box-shadow: 0 8px 20px rgba(0, 0, 0, 0.12);
            transform: translateY(-5px);
        }
        .feature-icon {
            font-size: 48px;
            color: #667eea;
            margin-bottom: 15px;
        }
        .feature-card h2 {
            font-size: 20px;
            color: #333;
            margin: 0 0 10px 0;
        }
        .feature-card p {
            color: #666;
            font-size: 14px;
            margin: 0;
        }
        .stats-section {
            background: white;
            border: 1px solid #eee;
            border-radius: 8px;
            padding: 25px;
            margin-bottom: 40px;
        }
        .stats-grid {
            display: grid;
            grid-template-columns: repeat(auto-fit, minmax(150px, 1fr));
            gap: 20px;
        }
        .stat-item {
            text-align: center;
        }
        .stat-number {
            font-size: 32px;
            font-weight: bold;
            color: #667eea;
        }
        .stat-label {
            color: #666;
            font-size: 14px;
            margin-top: 5px;
        }
    </style>
</head>
<body>
    <?php require_once __DIR__ . '/../common/header.php'; ?>
    
    <div class="dashboard-container">
        <div class="dashboard-header">
            <h1>Welcome to Your Dashboard</h1>
            <p>Unified Insurance & Vehicle Management System</p>
        </div>
        
        <div class="stats-section">
            <h3>System Statistics</h3>
            <div class="stats-grid">
                <?php
                try {
                    $stats = [
                        'customers' => $pdo->query("SELECT COUNT(*) FROM customers")->fetch()[0],
                        'vehicles' => $pdo->query("SELECT COUNT(*) FROM vehicles")->fetch()[0],
                        'contracts' => $pdo->query("SELECT COUNT(*) FROM contracts")->fetch()[0],
                        'claims' => $pdo->query("SELECT COUNT(*) FROM claim_requests")->fetch()[0],
                        'payments' => $pdo->query("SELECT COUNT(*) FROM payments")->fetch()[0],
                        'employees' => $pdo->query("SELECT COUNT(*) FROM employees")->fetch()[0],
                    ];
                    
                    foreach ($stats as $label => $count):
                ?>
                <div class="stat-item">
                    <div class="stat-number"><?php echo $count; ?></div>
                    <div class="stat-label"><?php echo ucfirst($label); ?></div>
                </div>
                <?php 
                    endforeach;
                } catch (Exception $e) {
                    echo '<p>Unable to load statistics</p>';
                }
                ?>
            </div>
        </div>
        
        <h2>Quick Access to Features</h2>
        <div class="features-grid">
            <a href="<?php echo BASE_URL; ?>app/customers/index.php" class="feature-card">
                <div class="feature-icon"><i class="fas fa-users"></i></div>
                <h2>Customers</h2>
                <p>Manage customer information and profiles</p>
            </a>
            
            <a href="<?php echo BASE_URL; ?>app/vehicles/index.php" class="feature-card">
                <div class="feature-icon"><i class="fas fa-car"></i></div>
                <h2>Vehicles</h2>
                <p>Track and manage registered vehicles</p>
            </a>
            
            <a href="<?php echo BASE_URL; ?>app/contracts/index.php" class="feature-card">
                <div class="feature-icon"><i class="fas fa-file-contract"></i></div>
                <h2>Contracts</h2>
                <p>View and manage insurance contracts</p>
            </a>
            
            <a href="<?php echo BASE_URL; ?>app/claims/index.php" class="feature-card">
                <div class="feature-icon"><i class="fas fa-exclamation-circle"></i></div>
                <h2>Claims</h2>
                <p>Process and track claim requests</p>
            </a>
            
            <a href="<?php echo BASE_URL; ?>app/payments/index.php" class="feature-card">
                <div class="feature-icon"><i class="fas fa-credit-card"></i></div>
                <h2>Payments</h2>
                <p>Record and manage payments</p>
            </a>
            
            <?php if (has_role(ROLE_ADMIN) || has_role(ROLE_MANAGER)): ?>
            <a href="<?php echo BASE_URL; ?>app/employees/index.php" class="feature-card">
                <div class="feature-icon"><i class="fas fa-user-tie"></i></div>
                <h2>Employees</h2>
                <p>Manage employee accounts and information</p>
            </a>
            
            <a href="<?php echo BASE_URL; ?>app/accounting/index.php" class="feature-card">
                <div class="feature-icon"><i class="fas fa-chart-bar"></i></div>
                <h2>Accounting</h2>
                <p>View financial reports and statements</p>
            </a>
            <?php endif; ?>
        </div>
    </div>
    
    <?php require_once __DIR__ . '/../common/footer.php'; ?>
</body>
</html>
