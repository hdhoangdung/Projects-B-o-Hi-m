<?php
/**
 * Employees List Page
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
    <title>Employees - <?php echo escape(APP_NAME); ?></title>
    <link rel="stylesheet" href="<?php echo BASE_URL; ?>common/css/unified.css">
    <link href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.0.0/css/all.min.css" rel="stylesheet">
</head>
<body>
    <?php require_once __DIR__ . '/../../common/header.php'; ?>
    
    <div style="max-width: 1200px; margin: 0 auto; padding: 20px;">
        <div class="page-header">
            <h1><i class="fas fa-user-tie"></i> Quản Lý Nhân Viên</h1>
            <a href="<?php echo BASE_URL; ?>app/employees/add.php" class="btn btn-primary">
                <i class="fas fa-plus"></i> Thêm Nhân Viên
            </a>
        </div>
        
        <table class="data-table">
            <thead>
                <tr>
                    <th>Mã NV</th>
                    <th>Họ Tên</th>
                    <th>Email</th>
                    <th>Phòng Ban</th>
                    <th>Trạng Thái</th>
                    <th>Thao Tác</th>
                </tr>
            </thead>
            <tbody>
                <?php
                try {
                    $sql = "SELECT * FROM employees ORDER BY created_at DESC";
                    $stmt = $pdo->query($sql);
                    $employees = $stmt->fetchAll();
                    
                    if (empty($employees)) {
                        echo '<tr><td colspan="6" style="text-align: center; color: #999;">Không có nhân viên nào</td></tr>';
                    } else {
                        foreach($employees as $emp) {
                ?>
                <tr>
                    <td><?php echo escape($emp['employee_code'] ?? $emp['id']); ?></td>
                    <td><?php echo escape($emp['full_name']); ?></td>
                    <td><?php echo escape($emp['email']); ?></td>
                    <td><?php echo escape($emp['department'] ?? 'N/A'); ?></td>
                    <td><span class="badge badge-success"><?php echo escape($emp['status']); ?></span></td>
                    <td>
                        <a href="<?php echo BASE_URL; ?>app/employees/edit.php?id=<?php echo $emp['id']; ?>" class="btn btn-small"><i class="fas fa-edit"></i></a>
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
