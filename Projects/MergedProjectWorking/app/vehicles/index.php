<?php
/**
 * Vehicles List Page
 */
require_once __DIR__ . '/../../common/config.php';
require_auth();
?>
<!DOCTYPE html>
<html lang="vi">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Vehicles - <?php echo escape(APP_NAME); ?></title>
    <link rel="stylesheet" href="<?php echo BASE_URL; ?>common/css/unified.css">
    <link href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.0.0/css/all.min.css" rel="stylesheet">
</head>
<body>
    <?php require_once __DIR__ . '/../../common/header.php'; ?>
    
    <div style="max-width: 1200px; margin: 0 auto; padding: 20px;">
        <div class="page-header">
            <h1><i class="fas fa-car"></i> Quản Lý Phương Tiện</h1>
            <a href="<?php echo BASE_URL; ?>app/vehicles/add.php" class="btn btn-primary">
                <i class="fas fa-plus"></i> Thêm Phương Tiện
            </a>
        </div>
        
        <div class="search-section">
            <form method="GET" class="search-form">
                <div class="search-group">
                    <input type="text" name="search" placeholder="Tìm theo mã hoặc biển số...">
                    <button type="submit" class="btn btn-search"><i class="fas fa-search"></i> Tìm</button>
                </div>
            </form>
        </div>
        
        <table class="data-table">
            <thead>
                <tr>
                    <th>Mã Xe</th>
                    <th>Biển Số</th>
                    <th>Hãng Xe</th>
                    <th>Chủ Sở Hữu</th>
                    <th>Năm SX</th>
                    <th>Thao Tác</th>
                </tr>
            </thead>
            <tbody>
                <?php
                try {
                    $sql = "SELECT v.*, c.full_name FROM vehicles v 
                            LEFT JOIN customers c ON v.owner_customer_id = c.id 
                            ORDER BY v.created_at DESC";
                    $stmt = $pdo->query($sql);
                    $vehicles = $stmt->fetchAll();
                    
                    if (empty($vehicles)) {
                        echo '<tr><td colspan="6" style="text-align: center; color: #999;">Không có phương tiện nào</td></tr>';
                    } else {
                        foreach($vehicles as $v) {
                ?>
                <tr>
                    <td><?php echo escape($v['ma_xe'] ?? $v['vehicle_code']); ?></td>
                    <td><?php echo escape($v['bien_so']); ?></td>
                    <td><?php echo escape($v['hang_xe']); ?></td>
                    <td><?php echo escape($v['full_name'] ?? 'N/A'); ?></td>
                    <td><?php echo escape($v['nam_san_xuat']); ?></td>
                    <td>
                        <a href="<?php echo BASE_URL; ?>app/vehicles/view.php?id=<?php echo $v['id']; ?>" class="btn btn-small"><i class="fas fa-eye"></i></a>
                        <a href="<?php echo BASE_URL; ?>app/vehicles/edit.php?id=<?php echo $v['id']; ?>" class="btn btn-small"><i class="fas fa-edit"></i></a>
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
