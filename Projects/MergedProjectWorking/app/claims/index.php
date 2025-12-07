<?php
/**
 * Claims List Page
 */
require_once __DIR__ . '/../../common/config.php';
require_auth();
?>
<!DOCTYPE html>
<html lang="vi">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Claims - <?php echo escape(APP_NAME); ?></title>
    <link rel="stylesheet" href="<?php echo BASE_URL; ?>common/css/unified.css">
    <link href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.0.0/css/all.min.css" rel="stylesheet">
</head>
<body>
    <?php require_once __DIR__ . '/../../common/header.php'; ?>
    
    <div style="max-width: 1200px; margin: 0 auto; padding: 20px;">
        <div class="page-header">
            <h1><i class="fas fa-exclamation-circle"></i> Quản Lý Yêu Cầu Bồi Thường</h1>
            <a href="<?php echo BASE_URL; ?>app/claims/add.php" class="btn btn-primary">
                <i class="fas fa-plus"></i> Thêm Yêu Cầu
            </a>
        </div>
        
        <table class="data-table">
            <thead>
                <tr>
                    <th>Mã Yêu Cầu</th>
                    <th>Mã Hợp Đồng</th>
                    <th>Ngày Yêu Cầu</th>
                    <th>Ngày Sự Cố</th>
                    <th>Trạng Thái</th>
                    <th>Thao Tác</th>
                </tr>
            </thead>
            <tbody>
                <?php
                try {
                    $sql = "SELECT * FROM claim_requests ORDER BY created_at DESC";
                    $stmt = $pdo->query($sql);
                    $claims = $stmt->fetchAll();
                    
                    if (empty($claims)) {
                        echo '<tr><td colspan="6" style="text-align: center; color: #999;">Không có yêu cầu nào</td></tr>';
                    } else {
                        foreach($claims as $claim) {
                ?>
                <tr>
                    <td><?php echo escape($claim['ma_yc'] ?? $claim['request_code']); ?></td>
                    <td><?php echo escape($claim['ma_hd'] ?? 'N/A'); ?></td>
                    <td><?php echo format_date($claim['ngay_yeu_cau']); ?></td>
                    <td><?php echo format_date($claim['ngay_su_co']); ?></td>
                    <td><span class="badge badge-warning"><?php echo escape($claim['status']); ?></span></td>
                    <td>
                        <a href="<?php echo BASE_URL; ?>app/claims/view.php?id=<?php echo $claim['id']; ?>" class="btn btn-small"><i class="fas fa-eye"></i></a>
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
