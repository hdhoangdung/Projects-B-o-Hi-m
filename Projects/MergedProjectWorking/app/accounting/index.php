<?php
/**
 * Accounting Reports Page
 */
require_once __DIR__ . '/../../common/config.php';
require_auth();
require_role([ROLE_ADMIN, ROLE_MANAGER]);
?>
<!DOCTYPE html>
<html lang="vi">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Accounting - <?php echo escape(APP_NAME); ?></title>
    <link rel="stylesheet" href="<?php echo BASE_URL; ?>common/css/unified.css">
    <link href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.0.0/css/all.min.css" rel="stylesheet">
</head>
<body>
    <?php require_once __DIR__ . '/../../common/header.php'; ?>
    
    <div style="max-width: 1200px; margin: 0 auto; padding: 20px;">
        <div class="page-header">
            <h1><i class="fas fa-chart-bar"></i> Báo Cáo Tài Chính</h1>
        </div>
        
        <div class="search-section">
            <form method="GET" class="search-form">
                <div class="search-group">
                    <label>Từ Ngày:</label>
                    <input type="date" name="from_date" value="<?php echo $_GET['from_date'] ?? ''; ?>">
                    <label>Đến Ngày:</label>
                    <input type="date" name="to_date" value="<?php echo $_GET['to_date'] ?? ''; ?>">
                    <button type="submit" class="btn btn-search"><i class="fas fa-filter"></i> Lọc</button>
                </div>
            </form>
        </div>
        
        <div style="background: white; padding: 20px; border-radius: 8px; margin-bottom: 20px;">
            <h3>Tóm Tắt Tài Chính</h3>
            <?php
            try {
                $receipts = $pdo->query("SELECT COALESCE(SUM(amount), 0) FROM payments WHERE type = 'receipt'")->fetch()[0];
                $disbursements = $pdo->query("SELECT COALESCE(SUM(amount), 0) FROM payments WHERE type = 'disbursement'")->fetch()[0];
                $net = $receipts - $disbursements;
            ?>
            <table class="data-table" style="margin-top: 15px;">
                <tr>
                    <td><strong>Tổng Thu:</strong></td>
                    <td><?php echo format_currency($receipts); ?></td>
                </tr>
                <tr>
                    <td><strong>Tổng Chi:</strong></td>
                    <td><?php echo format_currency($disbursements); ?></td>
                </tr>
                <tr style="background: #f0f0f0;">
                    <td><strong>Lợi Nhuận Ròng:</strong></td>
                    <td><strong><?php echo format_currency($net); ?></strong></td>
                </tr>
            </table>
            <?php } catch (Exception $e) { echo '<p>Error loading statistics</p>'; } ?>
        </div>
        
        <div style="background: white; padding: 20px; border-radius: 8px;">
            <h3>Chi Tiết Giao Dịch</h3>
            <table class="data-table">
                <thead>
                    <tr>
                        <th>Ngày</th>
                        <th>Loại</th>
                        <th>Số Tiền</th>
                        <th>Mô Tả</th>
                    </tr>
                </thead>
                <tbody>
                    <?php
                    try {
                        $sql = "SELECT * FROM payments ORDER BY payment_date DESC LIMIT 100";
                        $stmt = $pdo->query($sql);
                        $transactions = $stmt->fetchAll();
                        
                        foreach($transactions as $t):
                    ?>
                    <tr>
                        <td><?php echo format_date($t['payment_date']); ?></td>
                        <td><?php echo escape($t['type']); ?></td>
                        <td><?php echo format_currency($t['amount']); ?></td>
                        <td><?php echo escape($t['note'] ?? 'N/A'); ?></td>
                    </tr>
                    <?php endforeach; 
                    } catch (Exception $e) { echo '<tr><td colspan="4" style="text-align: center; color: #999;">No data</td></tr>'; }
                    ?>
                </tbody>
            </table>
        </div>
    </div>
    
    <?php require_once __DIR__ . '/../../common/footer.php'; ?>
</body>
</html>
