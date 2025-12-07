<?php
/**
 * Unified Header with Navigation
 * Displayed on all pages after login
 */
require_once __DIR__ . '/config.php';
?>
<!DOCTYPE html>
<html lang="vi">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title><?php echo escape(APP_NAME); ?></title>
    <link rel="stylesheet" href="<?php echo BASE_URL; ?>common/css/style.css">
    <link rel="stylesheet" href="<?php echo BASE_URL; ?>common/css/unified.css">
    <link href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.0.0/css/all.min.css" rel="stylesheet">
</head>
<body>
    <header class="app-header">
        <div class="header-container">
            <div class="logo-section">
                <h1><?php echo escape(APP_NAME); ?></h1>
            </div>
            
            <nav class="main-nav">
                <ul class="nav-list">
                    <li><a href="<?php echo BASE_URL; ?>public/index.php" class="nav-link"><i class="fas fa-home"></i> Dashboard</a></li>
                    <li><a href="<?php echo BASE_URL; ?>app/customers/index.php" class="nav-link"><i class="fas fa-users"></i> Customers</a></li>
                    <li><a href="<?php echo BASE_URL; ?>app/vehicles/index.php" class="nav-link"><i class="fas fa-car"></i> Vehicles</a></li>
                    <li><a href="<?php echo BASE_URL; ?>app/contracts/index.php" class="nav-link"><i class="fas fa-file-contract"></i> Contracts</a></li>
                    <li><a href="<?php echo BASE_URL; ?>app/claims/index.php" class="nav-link"><i class="fas fa-exclamation-circle"></i> Claims</a></li>
                    <li><a href="<?php echo BASE_URL; ?>app/payments/index.php" class="nav-link"><i class="fas fa-credit-card"></i> Payments</a></li>
                    <?php if (has_role(ROLE_ADMIN) || has_role(ROLE_MANAGER)): ?>
                    <li><a href="<?php echo BASE_URL; ?>app/employees/index.php" class="nav-link"><i class="fas fa-user-tie"></i> Employees</a></li>
                    <li><a href="<?php echo BASE_URL; ?>app/accounting/index.php" class="nav-link"><i class="fas fa-chart-bar"></i> Accounting</a></li>
                    <?php endif; ?>
                </ul>
            </nav>
            
            <div class="user-section">
                <span class="user-greeting">Welcome, <?php echo escape(get_current_user()['full_name'] ?? 'User'); ?></span>
                <a href="<?php echo BASE_URL; ?>public/logout.php" class="logout-btn"><i class="fas fa-sign-out-alt"></i> Logout</a>
            </div>
        </div>
    </header>
    
    <main class="app-main">
