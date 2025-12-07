<?php
/**
 * Payments List Page
 */
require_once __DIR__ . '/../../common/config.php';
require_auth();
?>
<!DOCTYPE html>
<html lang="vi">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Payments - <?php echo escape(APP_NAME); ?></title>
    <link rel="stylesheet" href="<?php echo BASE_URL; ?>common/css/unified.css">
    <link href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.0.0/css/all.min.css" rel="stylesheet">
</head>
<body>
    <?php require_once __DIR__ . '/../../common/header.php'; ?>
    
    <div style="max-width: 1200px; margin: 0 auto; padding: 20px;">
        <div class="page-header">
            <h1><i class="fas fa-credit-card"></i> Quản Lý Thanh Toán</h1>
            <a href="<?php echo BASE_URL; ?>app/payments/add.php" class="btn btn-primary">
                <i class="fas fa-plus"></i> Thêm Thanh Toán
            </a>
        </div>
        
        <table class="data-table">
            <thead>
                <tr>
                    <th>Mã Thanh Toán</th>
                    <th>Loại</th>
                    <th>Số Tiền</th>
                    <th>Ngày Thanh Toán</th>
                    <th>Trạng Thái</th>
                    <th>Thao Tác</th>
                </tr>
            </thead>
            <tbody>
                <?php
                try {
                    $sql = "SELECT * FROM payments ORDER BY created_at DESC LIMIT 50";
                    $stmt = $pdo->query($sql);
                    $payments = $stmt->fetchAll();
                    
                    if (empty($payments)) {
                        echo '<tr><td colspan="6" style="text-align: center; color: #999;">Không có thanh toán nào</td></tr>';
                    } else {
                        foreach($payments as $payment) {
                ?>
                <tr>
                    <td><?php echo escape($payment['payment_code']); ?></td>
                    <td><?php echo escape($payment['type']); ?></td>
                    <td><?php echo format_currency($payment['amount']); ?></td>
                    <td><?php echo format_date($payment['payment_date']); ?></td>
                    <td><span class="badge badge-success"><?php echo escape($payment['status']); ?></span></td>
                    <td>
                        <a href="<?php echo BASE_URL; ?>app/payments/view.php?id=<?php echo $payment['id']; ?>" class="btn btn-small"><i class="fas fa-eye"></i></a>
                    </td>
                </tr>
                <?php
                        }
                    }
                } catch (Exception $e) {
                    echo '<tr><td colspan="6" style="text-align: center; color: red;">Lỗi: ' . escape($e->getMessage()) . '</td></tr>';
                }
                ?>
            </tbody>
        </table>
    </div>
    
    <?php require_once __DIR__ . '/../../common/footer.php'; ?>
</body>
</html>
