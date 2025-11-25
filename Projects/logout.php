<?php
/*
 * File: `logout.php`
 * Mục đích:
 * - Hủy session người dùng, xóa cookie session, ghi log đăng xuất và chuyển hướng về trang đăng nhập.
 * Hướng dẫn:
 * - Gọi `initSession()` trước khi thao tác session.
 */
define('APP_ACCESS', true);
require_once 'config.php';

initSession();

// Ghi log đăng xuất nếu đang đăng nhập
if (isLoggedIn()) {
    $user = getCurrentUser();
    
    try {
        // getCurrentUser() trả về khóa 'id' cho session user id
        logActivity('LOGOUT', 'TaiKhoan', $user['id'] ?? $user['ma_nv'] ?? null, null, [
            'ip' => $_SERVER['REMOTE_ADDR'],
            'time' => date('Y-m-d H:i:s')
        ]);
    } catch (Exception $e) {
        // Ghi lỗi nhưng vẫn tiếp tục đăng xuất
        error_log('Đăng xuất lỗi: ' . $e->getMessage());
    }
}

// Xóa tất cả biến session
$_SESSION = array();

// Xóa cookie session
if (isset($_COOKIE[session_name()])) {
    setcookie(session_name(), '', time() - 3600, '/');
}

// Hủy session
session_destroy();

// Chuyển về trang đăng nhập với thông báo
header("Location: login.php?logout=1");
exit();