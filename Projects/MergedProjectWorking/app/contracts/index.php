<?php
/**
 * Contracts List Page
 */
require_once __DIR__ . '/../../common/config.php';
require_auth();
?>
<!DOCTYPE html>
<html lang="vi">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Contracts - <?php echo escape(APP_NAME); ?></title>
    <link rel="stylesheet" href="<?php echo BASE_URL; ?>common/css/unified.css">
    <link href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.0.0/css/all.min.css" rel="stylesheet">
</head>
<body>
    <?php require_once __DIR__ . '/../../common/header.php'; ?>
    
    <div style="max-width: 1200px; margin: 0 auto; padding: 20px;">
        <div class="page-header">
            <h1><i class="fas fa-file-contract"></i> Quản Lý Hợp Đồng</h1>
            <a href="<?php echo BASE_URL; ?>app/contracts/add.php" class="btn btn-primary">
                <i class="fas fa-plus"></i> Thêm Hợp Đồng
            </a>
        </div>
        
        <table class="data-table">
            <thead>
                <tr>
                    <th>Mã Hợp Đồng</th>
                    <th>Khách Hàng</th>
                    <th>Ngày Ký</th>
                    <th>Ngày Hết Hạn</th>
                    <th>Phí Bảo Hiểm</th>
                    <th>Trạng Thái</th>
                    <th>Thao Tác</th>
                </tr>
            </thead>
            <tbody>
                <?php
                try {
                    $sql = "SELECT c.*, cust.full_name FROM contracts c 
                            LEFT JOIN customers cust ON c.customer_id = cust.id 
                            ORDER BY c.created_at DESC";
                    $stmt = $pdo->query($sql);
                    $contracts = $stmt->fetchAll();
                    
                    if (empty($contracts)) {
                        echo '<tr><td colspan="7" style="text-align: center; color: #999;">Không có hợp đồng nào</td></tr>';
                    } else {
                        foreach($contracts as $con) {
                ?>
                <tr>
                    <td><?php echo escape($con['contract_code'] ?? $con['ma_hd']); ?></td>
                    <td><?php echo escape($con['full_name'] ?? 'N/A'); ?></td>
                    <td><?php echo format_date($con['sign_date']); ?></td>
                    <td><?php echo format_date($con['expiry_date']); ?></td>
                    <td><?php echo format_currency($con['premium'] ?? $con['insurance_value']); ?></td>
                    <td><span class="badge badge-success"><?php echo escape($con['status']); ?></span></td>
                    <td>
                        <a href="<?php echo BASE_URL; ?>app/contracts/view.php?id=<?php echo $con['id']; ?>" class="btn btn-small"><i class="fas fa-eye"></i></a>
                        <a href="<?php echo BASE_URL; ?>app/contracts/edit.php?id=<?php echo $con['id']; ?>" class="btn btn-small"><i class="fas fa-edit"></i></a>
                    </td>
                </tr>
                <?php
                        }
                    }
                } catch (Exception $e) {
                    echo '<tr><td colspan="7" style="text-align: center; color: red;">Lỗi: ' . escape($e->getMessage()) . '</td></tr>';
                }
                ?>
            </tbody>
        </table>
    </div>
    
    <?php require_once __DIR__ . '/../../common/footer.php'; ?>
</body>
</html>
