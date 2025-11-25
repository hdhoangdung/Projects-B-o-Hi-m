<?php
/*
 * File: `phan-he-4/bao-cao.php`
 * Mục đích:
 * - Tạo báo cáo thu/chi tổng hợp: tổng thu, tổng chi, lợi nhuận, biểu đồ theo ngày và top 5.
 * - Sử dụng Chart.js để hiển thị đồ thị; có filter ngày (tu_ngay, den_ngay).
 * Gợi ý:
 * - Truy vấn nên dùng GROUP BY DATE(...) để lấy số liệu theo ngày.
 * - Kiểm tra và sanitize tham số GET trước khi dùng trong truy vấn.
 */
define('APP_ACCESS', true);
require_once '../config.php';

initSession();
requireRole('KeToan');

$user = getCurrentUser();

// Xác thực và sanitize ngày tháng
$tu_ngay = isset($_GET['tu_ngay']) && strtotime($_GET['tu_ngay']) ? $_GET['tu_ngay'] : date('Y-m-01');
$den_ngay = isset($_GET['den_ngay']) && strtotime($_GET['den_ngay']) ? $_GET['den_ngay'] : date('Y-m-d');

try {
    // ===== TỔNG THU =====
    $tong_thu = $conn->query("
        SELECT COALESCE(SUM(SoTien), 0) as total 
        FROM PhieuThu 
        WHERE NgayThu BETWEEN '$tu_ngay' AND '$den_ngay' 
        AND TrangThai = 'Hoạt động'
    ")->fetch_assoc()['total'];

    // ===== TỔNG CHI =====
    $tong_chi = $conn->query("
        SELECT COALESCE(SUM(SoTien), 0) as total 
        FROM PhieuChi 
        WHERE NgayChi BETWEEN '$tu_ngay' AND '$den_ngay'
        AND TrangThai = 'Đã chi trả'
    ")->fetch_assoc()['total'];

    $loi_nhuan = $tong_thu - $tong_chi;
    $ty_le_loi_nhuan = $tong_thu > 0 ? ($loi_nhuan / $tong_thu) * 100 : 0;

    // ===== SỐ PHIẾU =====
    $so_phieu_thu = $conn->query("
        SELECT COUNT(*) as total 
        FROM PhieuThu 
        WHERE NgayThu BETWEEN '$tu_ngay' AND '$den_ngay'
        AND TrangThai = 'Hoạt động'
    ")->fetch_assoc()['total'];

    $so_phieu_chi = $conn->query("
        SELECT COUNT(*) as total 
        FROM PhieuChi 
        WHERE NgayChi BETWEEN '$tu_ngay' AND '$den_ngay'
    ")->fetch_assoc()['total'];

    // ===== CHI TIẾT THEO NGÀY =====
    $chi_tiet_ngay = $conn->query("
        SELECT 
            DATE(ngay_gd) as ngay,
            SUM(CASE WHEN loai = 'Thu' THEN so_tien ELSE 0 END) as thu,
            SUM(CASE WHEN loai = 'Chi' THEN so_tien ELSE 0 END) as chi,
            SUM(CASE WHEN loai = 'Thu' THEN so_tien ELSE -so_tien END) as loi_nhuan_ngay
        FROM (
            SELECT NgayThu as ngay_gd, 'Thu' as loai, SoTien as so_tien
            FROM PhieuThu
            WHERE NgayThu BETWEEN '$tu_ngay' AND '$den_ngay'
            AND TrangThai = 'Hoạt động'
            
            UNION ALL
            
            SELECT NgayChi as ngay_gd, 'Chi' as loai, SoTien as so_tien
            FROM PhieuChi
            WHERE NgayChi BETWEEN '$tu_ngay' AND '$den_ngay'
            AND TrangThai = 'Đã chi trả'
        ) combined
        GROUP BY DATE(ngay_gd)
        ORDER BY ngay ASC
    ");

    $rows_by_day = [];
    $labels = [];
    $data_thu = [];
    $data_chi = [];
    
    while ($r = $chi_tiet_ngay->fetch_assoc()) {
        $rows_by_day[] = $r;
        $labels[] = date('d/m', strtotime($r['ngay']));
        $data_thu[] = (float)$r['thu'];
        $data_chi[] = (float)$r['chi'];
    }

    // ===== TOP 5 KHÁCH HÀNG ĐÓNG PHÍ NHIỀU NHẤT =====
    $top_khach_hang = $conn->query("
        SELECT k.HoTen, k.SoDienThoai AS SDT, SUM(pt.SoTien) as tong_dong
        FROM PhieuThu pt
        JOIN HopDong h ON pt.MaHD = h.MaHD
        JOIN KhachHang k ON h.MaKH = k.MaKH
        WHERE pt.NgayThu BETWEEN '$tu_ngay' AND '$den_ngay'
        AND pt.TrangThai = 'Hoạt động'
        GROUP BY k.MaKH
        ORDER BY tong_dong DESC
        LIMIT 5
    ")->fetch_all(MYSQLI_ASSOC);

    // ===== TOP 5 BỒI THƯỜNG LỚN NHẤT =====
    $top_boi_thuong = $conn->query("
        SELECT k.HoTen, yc.MoTaSuCo, pc.SoTien, pc.NgayChi
        FROM PhieuChi pc
        JOIN YeuCauBoiThuong yc ON pc.MaYC = yc.MaYC
        JOIN HopDong h ON yc.MaHD = h.MaHD
        JOIN KhachHang k ON h.MaKH = k.MaKH
        WHERE pc.NgayChi BETWEEN '$tu_ngay' AND '$den_ngay'
        ORDER BY pc.SoTien DESC
        LIMIT 5
    ")->fetch_all(MYSQLI_ASSOC);

    // ===== SO SÁNH VỚI KỲ TRƯỚC =====
    $period_start = strtotime($tu_ngay);
    $period_end = strtotime($den_ngay);
    $period_days = max(1, floor(($period_end - $period_start) / 86400) + 1);

    $prev_end = date('Y-m-d', $period_start - 86400);
    $prev_start = date('Y-m-d', $period_start - ($period_days * 86400));

    $thu_prev = $conn->query("
        SELECT COALESCE(SUM(SoTien), 0) as total 
        FROM PhieuThu 
        WHERE NgayThu BETWEEN '$prev_start' AND '$prev_end'
        AND TrangThai = 'Hoạt động'
    ")->fetch_assoc()['total'];

    $chi_prev = $conn->query("
        SELECT COALESCE(SUM(SoTien), 0) as total 
        FROM PhieuChi 
        WHERE NgayChi BETWEEN '$prev_start' AND '$prev_end'
        AND TrangThai = 'Đã chi trả'
    ")->fetch_assoc()['total'];

    $tang_giam_thu = $thu_prev > 0 ? (($tong_thu - $thu_prev) / $thu_prev) * 100 : ($tong_thu > 0 ? 100 : 0);
    $tang_giam_chi = $chi_prev > 0 ? (($tong_chi - $chi_prev) / $chi_prev) * 100 : ($tong_chi > 0 ? 100 : 0);

} catch (Exception $e) {
    error_log($e->getMessage());
    die('Đã xảy ra lỗi khi tải báo cáo. Vui lòng thử lại sau.');
}
?>
<!DOCTYPE html>
<html lang="vi">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Báo cáo tổng hợp - QLBH Xe</title>
    <link rel="stylesheet" href="../assets/css/style.css">
    <link rel="stylesheet" href="../assets/css/bao-cao.css">
    <!-- Biểu đồ từ CDN -->
    <script src="https://cdn.jsdelivr.net/npm/chart.js@4.4.0/dist/chart.umd.min.js"></script>
</head>

<body>
    <div class="app-wrapper">
        <!-- Sidebar -->
        <aside class="sidebar">
            <div class="sidebar-header">
                <h2>⚖️ PHÂN HỆ KẾ TOÁN</h2>
                <div class="user-info"><?php echo htmlspecialchars($user['name']); ?></div>
            </div>

            <ul class="nav-menu">
                <li><a href="index.php"><i>🏠</i> Trang chủ</a></li>
                <li><a href="phieu-thu.php"><i>💰</i> Quản lý phiếu thu</a></li>
                <li><a href="phieu-chi.php"><i>💸</i> Quản lý phiếu chi</a></li>
                <li><a href="bao-cao.php" class="active"><i>📊</i> Báo cáo thu chi</a></li>
                <li><a href="../logout.php"><i>🚪</i> Đăng xuất</a></li>
            </ul>
        </aside>

        <!-- Main Content -->
        <main class="main-content">
            <div class="page-header">
                <h1>Báo cáo Thu - Chi</h1>
                <div class="breadcrumb">Kế toán / Báo cáo tổng hợp</div>
            </div>

            <!-- Lọc báo cáo -->
            <div class="content-card">
                <div class="card-header">
                    <h2>🔍 Lọc báo cáo</h2>
                </div>
                <div class="card-body">
                    <form method="GET" action="">
                        <div class="form-grid" style="grid-template-columns: 1fr 1fr auto auto;">
                            <div class="form-group">
                                <label>Từ ngày:</label>
                                <input type="date" name="tu_ngay" value="<?php echo $tu_ngay; ?>" required>
                            </div>
                            <div class="form-group">
                                <label>Đến ngày:</label>
                                <input type="date" name="den_ngay" value="<?php echo $den_ngay; ?>" required>
                            </div>
                            <div class="form-group" style="display: flex; align-items: flex-end;">
                                <button type="submit" class="btn btn-primary">🔍 Xem báo cáo</button>
                            </div>
                            <div class="form-group" style="display: flex; align-items: flex-end;">
                                <button type="button" class="btn btn-success" onclick="window.print()">🖨️ In báo
                                    cáo</button>
                            </div>
                        </div>
                    </form>
                </div>
            </div>

            <!-- Thống kê tổng quan -->
            <div class="card-grid" style="margin-bottom: 30px;">
                <div class="stat-card">
                    <div class="stat-icon">💰</div>
                    <h3>Tổng Thu</h3>
                    <div class="stat-value"><?php echo formatMoney($tong_thu); ?></div>
                    <small><?php echo $so_phieu_thu; ?> phiếu thu</small>
                </div>

                <div class="stat-card">
                    <div class="stat-icon">💸</div>
                    <h3>Tổng Chi</h3>
                    <div class="stat-value"><?php echo formatMoney($tong_chi); ?></div>
                    <small><?php echo $so_phieu_chi; ?> phiếu chi</small>
                </div>

                <div class="stat-card">
                    <div class="stat-icon">📈</div>
                    <h3>Lợi nhuận</h3>
                    <div class="stat-value" style="color: <?php echo $loi_nhuan >= 0 ? '#10b981' : '#ef4444'; ?>">
                        <?php echo formatMoney($loi_nhuan); ?>
                    </div>
                    <small>Tỷ lệ: <?php echo number_format($ty_le_loi_nhuan, 1); ?>%</small>
                </div>

                <div class="stat-card">
                    <div class="stat-icon">📊</div>
                    <h3>Trung bình/ngày (thu)</h3>
                    <div class="stat-value">
                        <?php echo formatMoney($tong_thu / max(1, $period_days)); ?>
                    </div>
                    <small><?php echo $period_days; ?> ngày</small>
                </div>
            </div>

            <!-- So sánh với kỳ trước -->
            <div class="content-card">
                <div class="card-header">
                    <h2>📊 So sánh với kỳ trước</h2>
                </div>
                <div class="card-body">
                    <div class="comparison-box">
                        <div class="stat-card" style="flex: 1;">
                            <h4>Doanh thu</h4>
                            <div class="value"><?php echo formatMoney($tong_thu); ?></div>
                            <div class="<?php echo $tang_giam_thu >= 0 ? 'positive' : 'negative'; ?>">
                                <?php echo $tang_giam_thu >= 0 ? '▲' : '▼'; ?>
                                <?php echo abs(number_format($tang_giam_thu, 1)); ?>% so với
                                <?php echo formatDate($prev_start) . ' - ' . formatDate($prev_end); ?>
                            </div>
                        </div>

                        <div class="stat-card" style="flex: 1;">
                            <h4>Chi phí</h4>
                            <div class="value"><?php echo formatMoney($tong_chi); ?></div>
                            <div class="<?php echo $tang_giam_chi >= 0 ? 'negative' : 'positive'; ?>">
                                <?php echo $tang_giam_chi >= 0 ? '▲' : '▼'; ?>
                                <?php echo abs(number_format($tang_giam_chi, 1)); ?>% so với
                                <?php echo formatDate($prev_start) . ' - ' . formatDate($prev_end); ?>
                            </div>
                        </div>
                    </div>
                </div>
            </div>

            <!-- Biểu đồ thu chi theo ngày -->
            <div class="content-card">
                <div class="card-header">
                    <h2>📈 Biểu đồ thu chi theo ngày</h2>
                </div>
                <div class="card-body">
                    <div class="chart-container">
                        <canvas id="revenueChart"></canvas>
                    </div>
                </div>
            </div>

            <!-- Cơ cấu thu chi -->
            <div class="content-card">
                <div class="card-header">
                    <h2>🥧 Cơ cấu thu chi</h2>
                </div>
                <div class="card-body">
                    <div class="chart-container" style="height: 300px;">
                        <canvas id="pieChart"></canvas>
                    </div>
                </div>
            </div>

            <!-- Báo cáo chi tiết theo ngày -->
            <div class="content-card">
                <div class="card-header">
                    <h2>📋 Báo cáo chi tiết theo ngày</h2>
                </div>
                <div class="card-body">
                    <div class="table-responsive">
                        <table>
                            <thead>
                                <tr>
                                    <th>Ngày</th>
                                    <th>Thu</th>
                                    <th>Chi</th>
                                    <th>Lợi nhuận</th>
                                    <th>Tỷ lệ</th>
                                </tr>
                            </thead>
                            <tbody>
                                <?php if (!empty($rows_by_day)): ?>
                                <?php
                                    $tong_thu_ct = $tong_chi_ct = 0;
                                    foreach ($rows_by_day as $row):
                                        $thu = (float)$row['thu'];
                                        $chi = (float)$row['chi'];
                                        $ln = (float)$row['loi_nhuan_ngay'];
                                        $tong_thu_ct += $thu;
                                        $tong_chi_ct += $chi;
                                        $ty_le_ngay = $thu > 0 ? ($ln / $thu) * 100 : 0;
                                    ?>
                                <tr>
                                    <td><strong><?php echo formatDate($row['ngay']); ?></strong></td>
                                    <td style="color:#27ae60"><strong><?php echo formatMoney($thu); ?></strong></td>
                                    <td style="color:#e74c3c"><strong><?php echo formatMoney($chi); ?></strong></td>
                                    <td style="color:<?php echo $ln >= 0 ? '#3498db' : '#e74c3c'; ?>">
                                        <strong><?php echo formatMoney($ln); ?></strong>
                                    </td>
                                    <td><?php echo number_format($ty_le_ngay, 1); ?>%</td>
                                </tr>
                                <?php endforeach; ?>
                                <tr style="background:#f8f9fa;font-weight:bold">
                                    <td>TỔNG CỘNG</td>
                                    <td style="color:#27ae60"><?php echo formatMoney($tong_thu_ct); ?></td>
                                    <td style="color:#e74c3c"><?php echo formatMoney($tong_chi_ct); ?></td>
                                    <td style="color:#3498db"><?php echo formatMoney($tong_thu_ct - $tong_chi_ct); ?>
                                    </td>
                                    <td>
                                        <?php 
                                            echo $tong_thu_ct > 0 
                                                ? number_format((($tong_thu_ct - $tong_chi_ct)/$tong_thu_ct)*100, 1) . '%' 
                                                : '0%'; 
                                            ?>
                                    </td>
                                </tr>
                                <?php else: ?>
                                <tr>
                                    <td colspan="5" style="text-align:center;color:#999">
                                        Không có dữ liệu trong khoảng thời gian này
                                    </td>
                                </tr>
                                <?php endif; ?>
                            </tbody>
                        </table>
                    </div>
                </div>
            </div>

            <!-- Top 5 khách hàng -->
            <div class="content-card">
                <div class="card-header">
                    <h2>🏆 Top 5 khách hàng đóng phí nhiều nhất</h2>
                </div>
                <div class="card-body">
                    <div class="table-responsive">
                        <table>
                            <thead>
                                <tr>
                                    <th>STT</th>
                                    <th>Khách hàng</th>
                                    <th>SĐT</th>
                                    <th>Tổng đóng</th>
                                </tr>
                            </thead>
                            <tbody>
                                <?php if (!empty($top_khach_hang)): 
                                    $i = 1;
                                    foreach ($top_khach_hang as $r): 
                                ?>
                                <tr>
                                    <td><?php echo $i++; ?></td>
                                    <td><?php echo htmlspecialchars($r['HoTen']); ?></td>
                                    <td><?php echo $r['SDT']; ?></td>
                                    <td style="color:#27ae60">
                                        <strong><?php echo formatMoney($r['tong_dong']); ?></strong></td>
                                </tr>
                                <?php endforeach; else: ?>
                                <tr>
                                    <td colspan="4" style="text-align:center;color:#999">Chưa có dữ liệu</td>
                                </tr>
                                <?php endif; ?>
                            </tbody>
                        </table>
                    </div>
                </div>
            </div>

            <!-- Top 5 bồi thường -->
            <div class="content-card">
                <div class="card-header">
                    <h2>💸 Top 5 yêu cầu bồi thường lớn nhất</h2>
                </div>
                <div class="card-body">
                    <div class="table-responsive">
                        <table>
                            <thead>
                                <tr>
                                    <th>STT</th>
                                    <th>Khách hàng</th>
                                    <th>Nội dung</th>
                                    <th>Số tiền</th>
                                    <th>Ngày chi</th>
                                </tr>
                            </thead>
                            <tbody>
                                <?php if (!empty($top_boi_thuong)): 
                                    $i = 1;
                                    foreach ($top_boi_thuong as $r): 
                                ?>
                                <tr>
                                    <td><?php echo $i++; ?></td>
                                    <td><?php echo htmlspecialchars($r['HoTen']); ?></td>
                                    <td><?php echo htmlspecialchars(mb_substr($r['MoTaSuCo'], 0, 80) . '...'); ?></td>
                                    <td style="color:#e74c3c"><strong><?php echo formatMoney($r['SoTien']); ?></strong>
                                    </td>
                                    <td><?php echo formatDate($r['NgayChi']); ?></td>
                                </tr>
                                <?php endforeach; else: ?>
                                <tr>
                                    <td colspan="5" style="text-align:center;color:#999">Chưa có dữ liệu</td>
                                </tr>
                                <?php endif; ?>
                            </tbody>
                        </table>
                    </div>
                </div>
            </div>
        </main>
    </div>

    <script>
    // Dữ liệu biểu đồ
    const labels = <?php echo json_encode($labels ?? []); ?>;
    const dataThu = <?php echo json_encode($data_thu ?? []); ?>;
    const dataChi = <?php echo json_encode($data_chi ?? []); ?>;

    // Biểu đồ cột
    const ctx = document.getElementById('revenueChart')?.getContext('2d');
    if (ctx) {
        new Chart(ctx, {
            type: 'bar',
            data: {
                labels: labels,
                datasets: [{
                        label: 'Thu',
                        data: dataThu,
                        backgroundColor: 'rgba(46,204,113,0.8)'
                    },
                    {
                        label: 'Chi',
                        data: dataChi,
                        backgroundColor: 'rgba(231,76,60,0.8)'
                    }
                ]
            },
            options: {
                responsive: true,
                maintainAspectRatio: false,
                scales: {
                    y: {
                        beginAtZero: true,
                        ticks: {
                            callback: v => (v / 1000000).toFixed(0) + 'M'
                        }
                    }
                }
            }
        });
    }

    // Biểu đồ hình tròn
    const ctx2 = document.getElementById('pieChart')?.getContext('2d');
    if (ctx2) {
        new Chart(ctx2, {
            type: 'doughnut',
            data: {
                labels: ['Thu', 'Chi', 'Lợi nhuận'],
                datasets: [{
                    data: [<?php echo $tong_thu; ?>, <?php echo $tong_chi; ?>,
                        <?php echo $loi_nhuan; ?>],
                    backgroundColor: ['rgba(46,204,113,0.85)', 'rgba(231,76,60,0.85)',
                        'rgba(52,152,219,0.85)'
                    ]
                }]
            },
            options: {
                responsive: true,
                maintainAspectRatio: false
            }
        });
    }
    </script>
</body>

</html>