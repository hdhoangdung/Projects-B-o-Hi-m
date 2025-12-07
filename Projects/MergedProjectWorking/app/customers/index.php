<?php
/**
 * Customers List Page
 * Refactored for unified application
 */
require_once __DIR__ . '/../../common/config.php';
require_auth();
?>
<!DOCTYPE html>
<html lang="vi">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Customers - <?php echo escape(APP_NAME); ?></title>
    <link rel="stylesheet" href="<?php echo BASE_URL; ?>common/css/style.css">
    <link rel="stylesheet" href="<?php echo BASE_URL; ?>common/css/unified.css">
    <link href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.0.0/css/all.min.css" rel="stylesheet">
</head>
<body>
    <?php require_once __DIR__ . '/../../common/header.php'; ?>
    
    <div style="max-width: 1200px; margin: 0 auto; padding: 20px;">
        <div class="page-header">
            <h1><i class="fas fa-users"></i> Quản Lý Khách Hàng</h1>
            <a href="<?php echo BASE_URL; ?>app/customers/add.php" class="btn btn-primary">
                <i class="fas fa-user-plus"></i> Thêm Khách Hàng
            </a>
        </div>
        
        <div class="search-section">
            <form method="GET" class="search-form">
                <div class="search-group">
                    <input type="text" name="search" placeholder="Tìm theo tên hoặc mã khách hàng..." 
                           value="<?php echo isset($_GET['search']) ? htmlspecialchars($_GET['search']) : ''; ?>">
                    <button type="submit" class="btn btn-search">
                        <i class="fas fa-search"></i> Tìm Kiếm
                    </button>
                </div>
            </form>
        </div>
        
        <div class="table-section">
            <table class="data-table">
                <thead>
                    <tr>
                        <th>Mã KH</th>
                        <th>Họ Tên</th>
                        <th>Số Điện Thoại</th>
                        <th>Email</th>
                        <th>Loại Bảo Hiểm</th>
                        <th>Trạng Thái</th>
                        <th>Thao Tác</th>
                    </tr>
                </thead>
                <tbody>
                    <?php
                    $search = isset($_GET['search']) ? $_GET['search'] : '';
                    $sql = "SELECT c.*, 
                           (SELECT COUNT(*) FROM contracts WHERE customer_id = c.id) as total_contracts
                           FROM customers c 
                           WHERE c.full_name LIKE ? OR c.customer_code LIKE ?
                           ORDER BY c.created_at DESC";
                    $stmt = $pdo->prepare($sql);
                    $stmt->execute(["%$search%", "%$search%"]);
                    $customers = $stmt->fetchAll();
                    
                    if (empty($customers)):
                    ?>
                    <tr>
                        <td colspan="7" style="text-align: center; color: #999;">Không tìm thấy khách hàng</td>
                    </tr>
                    <?php
                    else:
                        foreach($customers as $customer):
                    ?>
                    <tr>
                        <td><?php echo escape($customer['customer_code']); ?></td>
                        <td><?php echo escape($customer['full_name']); ?></td>
                        <td><?php echo escape($customer['phone']); ?></td>
                        <td><?php echo escape($customer['email']); ?></td>
                        <td><?php echo escape($customer['insurance_type'] ?? 'N/A'); ?></td>
                        <td>
                            <span class="badge badge-success">Hoạt động</span>
                        </td>
                        <td>
                            <a href="<?php echo BASE_URL; ?>app/customers/view.php?id=<?php echo $customer['id']; ?>" class="btn btn-small" title="Xem chi tiết">
                                <i class="fas fa-eye"></i>
                            </a>
                            <a href="<?php echo BASE_URL; ?>app/customers/edit.php?id=<?php echo $customer['id']; ?>" class="btn btn-small" title="Sửa">
                                <i class="fas fa-edit"></i>
                            </a>
                            <a href="<?php echo BASE_URL; ?>app/customers/delete.php?id=<?php echo $customer['id']; ?>" class="btn btn-small btn-danger" title="Xóa" onclick="return confirm('Bạn có chắc chắn muốn xóa?');">
                                <i class="fas fa-trash"></i>
                            </a>
                        </td>
                    </tr>
                    <?php 
                        endforeach;
                    endif;
                    ?>
                </tbody>
            </table>
        </div>
    </div>
    
    <?php require_once __DIR__ . '/../../common/footer.php'; ?>
    <script src="<?php echo BASE_URL; ?>common/js/unified.js"></script>
</body>
</html>
