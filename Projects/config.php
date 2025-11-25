<?php
/*
 * File: `config.php`
 * Mục đích:
 * - Cấu hình hệ thống và cung cấp các hàm dùng chung: kết nối DB, session, validate, format, log, upload.
 * Hướng dẫn sử dụng:
 * - Gọi `require_once 'config.php'; initSession();` ở đầu mọi trang cần sử dụng DB/session.
 * Bảo mật:
 * - Luôn sanitize input trước khi dùng trong SQL; tránh in thông tin nhạy cảm trong production.
 */
/**
 * File cấu hình hệ thống - Phân hệ Kế toán
 * Theo tiêu chuẩn DTYC4
 */

// Ngăn chặn truy cập trực tiếp
defined('APP_ACCESS') or define('APP_ACCESS', true);

// ===== CẤU HÌNH DATABASE =====
define('DB_HOST', 'localhost');
define('DB_USER', 'root');
define('DB_PASS', '');
define('DB_NAME', 'qlbh_xe');
define('DB_CHARSET', 'utf8mb4');

// ===== CẤU HÌNH BẢO MẬT =====
define('SESSION_TIMEOUT', 1800); // 30 phút
define('MAX_LOGIN_ATTEMPTS', 5);
define('LOCKOUT_TIME', 900); // 15 phút
define('PASSWORD_MIN_LENGTH', 6);

// ===== CẤU HÌNH HỆ THỐNG =====
define('APP_NAME', 'Hệ thống Quản lý Bảo hiểm Xe');
define('APP_VERSION', '2.0');
define('TIMEZONE', 'Asia/Ho_Chi_Minh');

// Thiết lập timezone
date_default_timezone_set(TIMEZONE);

// ===== KẾT NỐI DATABASE =====
class Database {
    private static $instance = null;
    private $conn;
    
    private function __construct() {
        try {
            $this->conn = new mysqli(DB_HOST, DB_USER, DB_PASS, DB_NAME);
            
            if ($this->conn->connect_error) {
                throw new Exception("Kết nối database thất bại: " . $this->conn->connect_error);
            }
            
            $this->conn->set_charset(DB_CHARSET);
            
            // Bật chế độ exception cho mysqli
            mysqli_report(MYSQLI_REPORT_ERROR | MYSQLI_REPORT_STRICT);
            
        } catch (Exception $e) {
            die("Lỗi hệ thống: " . $e->getMessage());
        }
    }
    
    public static function getInstance() {
        if (self::$instance === null) {
            self::$instance = new self();
        }
        return self::$instance;
    }
    
    public function getConnection() {
        return $this->conn;
    }
    
    // Prevent cloning
    private function __clone() {}
}

// Lấy kết nối global
$conn = Database::getInstance()->getConnection();

// ===== HÀM XỬ LÝ SESSION =====
function initSession() {
    if (session_status() === PHP_SESSION_NONE) {
        ini_set('session.cookie_httponly', 1);
        ini_set('session.use_only_cookies', 1);
        ini_set('session.cookie_secure', 0); // Đặt 1 nếu dùng HTTPS
        session_start();
        
        // Kiểm tra timeout
        if (isset($_SESSION['LAST_ACTIVITY']) && 
            (time() - $_SESSION['LAST_ACTIVITY'] > SESSION_TIMEOUT)) {
            session_unset();
            session_destroy();
            header("Location: ../login.php?timeout=1");
            exit();
        }
        $_SESSION['LAST_ACTIVITY'] = time();
    }
}

// ===== HÀM KIỂM TRA ĐĂNG NHẬP =====
function isLoggedIn() {
    initSession();
    return isset($_SESSION['user_id']) && 
           isset($_SESSION['ma_nv']) && 
           isset($_SESSION['vai_tro']);
}

// ===== HÀM KIỂM TRA VAI TRÒ =====
function requireRole($role) {
    initSession();
    
    if (!isLoggedIn()) {
        header("Location: ../login.php");
        exit();
    }
    
    if ($_SESSION['vai_tro'] !== $role) {
        header("Location: ../index.php");
        exit();
    }
}

// ===== HÀM LẤY THÔNG TIN USER =====
function getCurrentUser() {
    if (!isLoggedIn()) {
        return null;
    }
    
    return [
        'id' => $_SESSION['user_id'] ?? null,
        'ma_nv' => $_SESSION['ma_nv'] ?? null,
        'username' => $_SESSION['username'] ?? null,
        'name' => $_SESSION['name'] ?? null,
        'role' => $_SESSION['vai_tro'] ?? null,
        'phong_ban' => $_SESSION['phong_ban'] ?? null
    ];
}

// ===== HÀM BẢO MẬT DỮ LIỆU =====
function sanitize($data, $conn) {
    if (is_array($data)) {
        return array_map(function($item) use ($conn) {
            return sanitize($item, $conn);
        }, $data);
    }
    
    $data = trim($data);
    $data = stripslashes($data);
    $data = $conn->real_escape_string($data);
    
    return $data;
}

// Hàm alias tương thích được sử dụng trên các trang
function safe($data) {
    global $conn;
    return sanitize($data, $conn);
}

// ===== HÀM KIỂM CHỨNG DỮ LIỆU =====
class Validator {
    
    public static function required($value, $field_name = 'Trường này') {
        if (empty(trim($value))) {
            return "$field_name không được để trống";
        }
        return true;
    }
    
    public static function email($email) {
        if (!filter_var($email, FILTER_VALIDATE_EMAIL)) {
            return "Email không hợp lệ";
        }
        return true;
    }
    
    public static function phone($phone) {
        if (!preg_match('/^0[0-9]{9}$/', $phone)) {
            return "Số điện thoại phải có 10 chữ số và bắt đầu bằng 0";
        }
        return true;
    }
    
    public static function number($value, $min = null, $max = null) {
        if (!is_numeric($value)) {
            return "Giá trị phải là số";
        }
        
        if ($min !== null && $value < $min) {
            return "Giá trị phải lớn hơn hoặc bằng $min";
        }
        
        if ($max !== null && $value > $max) {
            return "Giá trị phải nhỏ hơn hoặc bằng $max";
        }
        
        return true;
    }
    
    public static function date($date, $format = 'Y-m-d') {
        $d = DateTime::createFromFormat($format, $date);
        if (!$d || $d->format($format) !== $date) {
            return "Ngày không hợp lệ";
        }
        return true;
    }
    
    public static function money($amount) {
        return self::number($amount, 0);
    }
}

// ===== HÀM ĐỊNH DẠNG DỮ LIỆU =====
function formatMoney($amount) {
    return number_format((float)$amount, 0, ',', '.') . ' đ';
}

function formatDate($date, $format = 'd/m/Y') {
    if (empty($date) || $date === '0000-00-00') {
        return '';
    }
    return date($format, strtotime($date));
}

function formatDateTime($datetime, $format = 'd/m/Y H:i') {
    if (empty($datetime)) {
        return '';
    }
    return date($format, strtotime($datetime));
}

// ===== HÀM HELPER BỔ SUNG - XỬ LÝ CHO INDEX.PHP =====
function vnd($amount) {
    return formatMoney($amount);
}

function dateVN($date) {
    return formatDate($date, 'd/m/Y');
}

// ===== HÀM XỬ LÝ THÔNG BÁO =====
function setAlert($message, $type = 'success') {
    $_SESSION['alert'] = [
        'message' => $message,
        'type' => $type
    ];
}

function getAlert() {
    if (isset($_SESSION['alert'])) {
        $alert = $_SESSION['alert'];
        unset($_SESSION['alert']);
        return $alert;
    }
    return null;
}

function showAlert() {
    $alert = getAlert();
    if ($alert) {
        $icons = [
            'success' => '✓',
            'error' => '✗',
            'warning' => '⚠',
            'info' => 'ℹ'
        ];
        
        $icon = $icons[$alert['type']] ?? 'ℹ';
        
        echo "<div class='alert alert-{$alert['type']}' role='alert'>
                <span class='alert-icon'>{$icon}</span>
                <span class='alert-message'>{$alert['message']}</span>
              </div>";
    }
}

// ===== HÀM XỬ LÝ PHÂN TRANG =====
class Pagination {
    public $total_records;
    public $records_per_page;
    public $current_page;
    public $total_pages;
    
    public function __construct($total_records, $records_per_page = 10, $current_page = 1) {
        $this->total_records = $total_records;
        $this->records_per_page = $records_per_page;
        $this->current_page = max(1, intval($current_page));
        $this->total_pages = ceil($total_records / $records_per_page);
    }
    
    public function getOffset() {
        return ($this->current_page - 1) * $this->records_per_page;
    }
    
    public function render($url = '') {
        if ($this->total_pages <= 1) {
            return '';
        }
        
        $html = '<div class="pagination">';
        
        // Previous
        if ($this->current_page > 1) {
            $prev = $this->current_page - 1;
            $html .= "<a href='{$url}?page={$prev}' class='page-link'>&laquo; Trước</a>";
        }
        
        // Pages
        $start = max(1, $this->current_page - 2);
        $end = min($this->total_pages, $this->current_page + 2);
        
        for ($i = $start; $i <= $end; $i++) {
            $active = $i === $this->current_page ? 'active' : '';
            $html .= "<a href='{$url}?page={$i}' class='page-link {$active}'>{$i}</a>";
        }
        
        // Next
        if ($this->current_page < $this->total_pages) {
            $next = $this->current_page + 1;
            $html .= "<a href='{$url}?page={$next}' class='page-link'>Sau &raquo;</a>";
        }
        
        $html .= '</div>';
        
        return $html;
    }
}

// ===== HÀM GHI NHẬT KÝ =====
function logActivity($action, $table, $record_id, $old_data = null, $new_data = null) {
    global $conn;
    $user = getCurrentUser();
    
    if (!$user) return;
    
    $ma_nv = $user['ma_nv'];
    $old_json = $old_data ? json_encode($old_data, JSON_UNESCAPED_UNICODE) : null;
    $new_json = $new_data ? json_encode($new_data, JSON_UNESCAPED_UNICODE) : null;
    
    $stmt = $conn->prepare("
        INSERT INTO lichsuthaydoi (BangDuLieu, MaBanGhi, HanhDong, DuLieuCu, DuLieuMoi, MaNV)
        VALUES (?, ?, ?, ?, ?, ?)
    ");
    
    $stmt->bind_param('ssssss', $table, $record_id, $action, $old_json, $new_json, $ma_nv);
    $stmt->execute();
    $stmt->close();
}

// ===== HÀM XỬ LÝ TẢI TẬP TIN =====
function uploadFile($file, $allowed_types = ['jpg', 'jpeg', 'png', 'pdf'], $max_size = 5242880) {
    if ($file['error'] !== UPLOAD_ERR_OK) {
        return ['success' => false, 'message' => 'Lỗi upload file'];
    }
    
    if ($file['size'] > $max_size) {
        return ['success' => false, 'message' => 'File quá lớn (tối đa 5MB)'];
    }
    
    $ext = strtolower(pathinfo($file['name'], PATHINFO_EXTENSION));
    if (!in_array($ext, $allowed_types)) {
        return ['success' => false, 'message' => 'Định dạng file không được phép'];
    }
    
    $upload_dir = '../uploads/' . date('Y/m/');
    if (!file_exists($upload_dir)) {
        mkdir($upload_dir, 0755, true);
    }
    
    $filename = uniqid() . '.' . $ext;
    $filepath = $upload_dir . $filename;
    
    if (move_uploaded_file($file['tmp_name'], $filepath)) {
        return [
            'success' => true, 
            'filename' => $filename,
            'filepath' => $filepath
        ];
    }
    
    return ['success' => false, 'message' => 'Không thể lưu file'];
}

// ===== HÀM DEBUG (CHỈ DÙNG KHI DEVELOPMENT) =====
function debug($data, $die = false) {
    echo '<pre>';
    print_r($data);
    echo '</pre>';
    
    if ($die) {
        die();
    }
}

// ===== XỬ LÝ LỖI =====
function handleError($error) {
    error_log($error);
    
    if (defined('DEBUG_MODE') && DEBUG_MODE) {
        echo "<div class='alert alert-error'>Lỗi: " . htmlspecialchars($error) . "</div>";
    }
}

// Đặt xử lý lỗi
set_error_handler(function($errno, $errstr, $errfile, $errline) {
    $error = "[$errno] $errstr in $errfile on line $errline";
    handleError($error);
});

// ===== HÀM XUẤT EXCEL =====
function exportToExcel($data, $filename, $headers = []) {
    header('Content-Type: application/vnd.ms-excel');
    header('Content-Disposition: attachment;filename="' . $filename . '.xls"');
    header('Cache-Control: max-age=0');
    
    echo '<html xmlns:o="urn:schemas-microsoft-com:office:office" xmlns:x="urn:schemas-microsoft-com:office:excel" xmlns="http://www.w3.org/TR/REC-html40">';
    echo '<head><meta http-equiv="Content-Type" content="text/html; charset=utf-8"></head>';
    echo '<body><table border="1">';
    
    // Headers
    if (!empty($headers)) {
        echo '<tr>';
        foreach ($headers as $header) {
            echo '<th>' . htmlspecialchars($header) . '</th>';
        }
        echo '</tr>';
    }
    
    // Data
    foreach ($data as $row) {
        echo '<tr>';
        foreach ($row as $cell) {
            echo '<td>' . htmlspecialchars($cell) . '</td>';
        }
        echo '</tr>';
    }
    
    echo '</table></body></html>';
    exit();
}