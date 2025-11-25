<?php
/*
 * File: `phan-he-4/index.php`
 * Mục đích:
 * - Dashboard phân hệ Kế toán: hiển thị tổng quan (Tổng thu, Tổng chi, Lợi nhuận, giao dịch gần đây).
 * - Trang yêu cầu role `KeToan` (sử dụng `requireRole('KeToan')`).
 * Gợi ý:
 * - Truy vấn tổng hợp nên sử dụng COALESCE/SUM/COUNT để tránh NULL.
 */
session_start();
require_once '../config.php';

// Bắt buộc phải đăng nhập và có vai trò Kế toán (mã vai trò dùng trong DB/login.php là 'KeToan')
// Trường hợp hệ thống lưu vai trò bằng chuỗi khác (ví dụ có dấu) thì nên chuẩn hoá giá trị trong DB
requireRole('KeToan');

$user = getCurrentUser();

// Truy vấn thống kê tổng quan — sử dụng các bảng hiện có PhieuThu / PhieuChi
$stats = [];

// Tổng thu (PhieuThu)
try {
    $row = $conn->query("SELECT COALESCE(SUM(SoTien), 0) as total FROM PhieuThu WHERE TrangThai = 'Hoạt động'")->fetch_assoc();
    $stats['thu'] = $row['total'] ?? 0;
} catch (Exception $e) {
    error_log($e->getMessage());
    $stats['thu'] = 0;
}

// Tổng chi (PhieuChi)
try {
    $row = $conn->query("SELECT COALESCE(SUM(SoTien), 0) as total FROM PhieuChi WHERE TrangThai = 'Đã chi trả'")->fetch_assoc();
    $stats['chi'] = $row['total'] ?? 0;
} catch (Exception $e) {
    error_log($e->getMessage());
    $stats['chi'] = 0;
}

// Lợi nhuận
$stats['loi_nhuan'] = $stats['thu'] - $stats['chi'];

// Số giao dịch tháng này (PhieuThu + PhieuChi)
try {
    $row = $conn->query(
        "SELECT
            (SELECT COUNT(*) FROM PhieuThu WHERE MONTH(NgayThu)=MONTH(CURRENT_DATE()) AND YEAR(NgayThu)=YEAR(CURRENT_DATE()) AND TrangThai='Hoạt động') +
            (SELECT COUNT(*) FROM PhieuChi WHERE MONTH(NgayChi)=MONTH(CURRENT_DATE()) AND YEAR(NgayChi)=YEAR(CURRENT_DATE()) AND TrangThai='Đã chi trả')
            AS total"
    )->fetch_assoc();
    $stats['gd_thang'] = $row['total'] ?? 0;
} catch (Exception $e) {
    error_log($e->getMessage());
    $stats['gd_thang'] = 0;
}

// Lấy danh sách giao dịch gần đây (kết hợp PhieuThu + PhieuChi)
$sql_recent = "SELECT t.*, h.MaHD, k.HoTen as ten_khach, k.SoDienThoai AS SDT
FROM (
    SELECT p.MaPT AS MaGD, 'Thu' AS LoaiGD, p.SoTien, p.NgayThu AS NgayGD, p.MaHD, p.GhiChu
    FROM PhieuThu p WHERE p.TrangThai = 'Hoạt động'
    UNION ALL
    SELECT pc.MaPC AS MaGD, 'Chi' AS LoaiGD, pc.SoTien, pc.NgayChi AS NgayGD, yc.MaHD, pc.GhiChu
    FROM PhieuChi pc
    LEFT JOIN YeuCauBoiThuong yc ON pc.MaYC = yc.MaYC
    WHERE pc.TrangThai IS NOT NULL
) t
LEFT JOIN hopdong h ON t.MaHD = h.MaHD
LEFT JOIN khachhang k ON h.MaKH = k.MaKH
ORDER BY t.NgayGD DESC, t.MaGD DESC
LIMIT 10";

try {
    $recent_transactions = $conn->query($sql_recent);
} catch (Exception $e) {
    error_log($e->getMessage());
    $recent_transactions = false;
}
?>
<!DOCTYPE html>
<html lang="vi">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Dashboard - Phân hệ Kế toán</title>
    <link rel="stylesheet" href="../assets/css/style.css">
</head>

<body>
    <div class="app-wrapper">
        <!-- Sidebar Navigation -->
        <aside class="sidebar">
            <div class="sidebar-header">
                <h2>⚖️ PHÂN HỆ KẾ TOÁN</h2>
                <div class="user-info"><?php echo htmlspecialchars($user['name'] ?? 'User'); ?></div>
            </div>

            <ul class="nav-menu">
                <li><a href="index.php" class="active"><i>🏠</i> Trang chủ</a></li>
                <li><a href="phieu-thu.php"><i>💰</i> Quản lý phiếu thu</a></li>
                <li><a href="phieu-chi.php"><i>💸</i> Quản lý phiếu chi</a></li>
                <li><a href="bao-cao.php"><i>📊</i> Báo cáo thu chi</a></li>
                <li><a href="../logout.php"><i>🚪</i> Đăng xuất</a></li>
            </ul>
        </aside>

        <!-- Main Content Area -->
        <main class="main-content">
            <!-- Page Header -->
            <div class="page-header">
                <h1>Dashboard Kế toán</h1>
                <div class="breadcrumb">Trang chủ / Tổng quan</div>
            </div>

            <!-- Statistics Cards -->
            <div class="stats-grid">
                <div class="stat-card green">
                    <span class="icon">💰</span>
                    <h3>Tổng Thu</h3>
                    <div class="value"><?php echo vnd($stats['thu']); ?></div>
                    <div class="subtitle">Phí bảo hiểm đã thu</div>
                </div>

                <div class="stat-card red">
                    <span class="icon">💸</span>
                    <h3>Tổng Chi</h3>
                    <div class="value"><?php echo vnd($stats['chi']); ?></div>
                    <div class="subtitle">Bồi thường đã chi trả</div>
                </div>

                <div class="stat-card blue">
                    <span class="icon">📈</span>
                    <h3>Lợi nhuận</h3>
                    <div class="value"><?php echo vnd($stats['loi_nhuan']); ?></div>
                    <div class="subtitle">
                        <?php 
                        $ty_le = $stats['thu'] > 0 ? ($stats['loi_nhuan'] / $stats['thu']) * 100 : 0;
                        echo number_format($ty_le, 1) . '%'; 
                        ?> tỷ suất
                    </div>
                </div>

                <div class="stat-card orange">
                    <span class="icon">📝</span>
                    <h3>Giao dịch tháng này</h3>
                    <div class="value"><?php echo $stats['gd_thang']; ?></div>
                    <div class="subtitle">Phiếu thu & chi</div>
                </div>
            </div>

            <!-- Recent Transactions Table -->
            <div class="content-card">
                <div class="card-header">
                    <h2>Giao dịch gần đây</h2>
                </div>
                <div class="card-body">
                    <div class="table-wrapper">
                        <table>
                            <thead>
                                <tr>
                                    <th>Mã GD</th>
                                    <th>Loại GD</th>
                                    <th>Khách hàng</th>
                                    <th>SĐT</th>
                                    <th>Số tiền</th>
                                    <th>Ngày GD</th>
                                    <th>Ghi chú</th>
                                </tr>
                            </thead>
                            <tbody>
                                <!-- Dữ liệu giao dịch -->
                                <?php if ($recent_transactions && mysqli_num_rows($recent_transactions) > 0): ?>
                                <?php while ($row = mysqli_fetch_assoc($recent_transactions)): ?>
                                <tr>
                                    <td><strong>GD-<?php echo str_pad($row['MaGD'], 4, '0', STR_PAD_LEFT); ?></strong>
                                    </td>
                                    <td>
                                        <?php if ($row['LoaiGD'] == 'Thu'): ?>
                                        <span class="badge badge-success">Thu</span>
                                        <?php else: ?>
                                        <span class="badge badge-danger">Chi</span>
                                        <?php endif; ?>
                                    </td>
                                    <td><?php echo htmlspecialchars($row['ten_khach'] ?? 'N/A'); ?></td>
                                    <td><?php echo htmlspecialchars($row['SDT'] ?? '---'); ?></td>
                                    <td>
                                        <strong
                                            style="color: <?php echo $row['LoaiGD'] == 'Thu' ? '#10b981' : '#ef4444'; ?>">
                                            <?php echo vnd($row['SoTien']); ?>
                                        </strong>
                                    </td>
                                    <td><?php echo dateVN($row['NgayGD'] ?? ''); ?></td>
                                    <td><?php echo htmlspecialchars(substr($row['GhiChu'] ?? '', 0, 40) . (strlen($row['GhiChu'] ?? '') > 40 ? '...' : '')); ?>
                                    </td>
                                </tr>
                                <?php endwhile; ?>
                                <?php else: ?>
                                <tr>
                                    <td colspan="7" style="text-align: center; padding: 40px; color: #9ca3af;">
                                        Chưa có giao dịch nào trong hệ thống
                                    </td>
                                </tr>
                                <?php endif; ?>
                            </tbody>
                        </table>
                    </div>
                </div>
            </div>
        </main>
    </div>
</body>

</html>