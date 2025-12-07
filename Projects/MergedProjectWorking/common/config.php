<?php
/**
 * Unified Configuration File
 * Used by all modules and features
 * Database: unified_insurance
 */

// ================================
// ERROR HANDLING
// ================================
error_reporting(E_ALL);
ini_set('display_errors', 1);

// ================================
// DATABASE CONFIGURATION
// ================================
define('DB_HOST', 'localhost');
define('DB_NAME', 'unified_insurance');
define('DB_USER', 'root');
define('DB_PASS', '');
define('DB_CHARSET', 'utf8mb4');

// ================================
// APPLICATION CONFIGURATION
// ================================
define('APP_NAME', 'Unified Insurance & Vehicle Management System');
define('APP_VERSION', '1.0.0');
define('APP_TIMEZONE', 'Asia/Ho_Chi_Minh');
define('BASE_URL', 'http://localhost/Projects/MergedProjectWorking/');
define('PUBLIC_PATH', __DIR__ . '/../public/');
define('APP_PATH', __DIR__ . '/../app/');
define('COMMON_PATH', __DIR__);

// ================================
// SESSION CONFIGURATION
// ================================
define('SESSION_TIMEOUT', 3600); // 1 hour in seconds
define('SESSION_NAME', 'unified_app_session');

// ================================
// ROLE DEFINITIONS
// ================================
define('ROLE_ADMIN', 'admin');
define('ROLE_EMPLOYEE', 'employee');
define('ROLE_MANAGER', 'manager');

// ================================
// DATABASE CONNECTION (PDO)
// ================================
try {
    global $pdo;
    $pdo = new PDO(
        "mysql:host=" . DB_HOST . ";dbname=" . DB_NAME . ";charset=" . DB_CHARSET,
        DB_USER,
        DB_PASS,
        [
            PDO::ATTR_ERRMODE => PDO::ERRMODE_EXCEPTION,
            PDO::ATTR_DEFAULT_FETCH_MODE => PDO::FETCH_ASSOC,
            PDO::ATTR_PERSISTENT => false
        ]
    );
    $pdo->exec("SET NAMES '" . DB_CHARSET . "'");
} catch (PDOException $e) {
    die("Database Connection Error: " . $e->getMessage());
}

// ================================
// SESSION INITIALIZATION
// ================================
session_name(SESSION_NAME);
if (session_status() === PHP_SESSION_NONE) {
    session_start();
}

// ================================
// TIMEZONE
// ================================
date_default_timezone_set(APP_TIMEZONE);

// ================================
// HELPER FUNCTIONS
// ================================

/**
 * Redirect to a URL
 */
function redirect($url) {
    header("Location: $url");
    exit;
}

/**
 * Get a session value
 */
function session_get($key, $default = null) {
    return $_SESSION[$key] ?? $default;
}

/**
 * Set a session value
 */
function session_set($key, $value) {
    $_SESSION[$key] = $value;
}

/**
 * Escape HTML output
 */
function escape($text) {
    return htmlspecialchars($text, ENT_QUOTES, 'UTF-8');
}

/**
 * Format date for display
 */
function format_date($date, $format = 'd/m/Y') {
    if (empty($date)) return '';
    return date($format, strtotime($date));
}

/**
 * Format currency for display
 */
function format_currency($amount) {
    return number_format((float)$amount, 0, ',', '.') . ' ₫';
}

/**
 * Get current user ID from session
 */
function get_current_user_id() {
    return session_get('user_id');
}

/**
 * Get current user info from session
 */
function get_session_user() {
    return session_get('user', []);
}

/**
 * Check if user is authenticated
 */
function is_authenticated() {
    return !empty(session_get('user_id'));
}

/**
 * Check if user has specific role
 */
function has_role($role) {
    $user = get_current_user();
    return isset($user['role']) && $user['role'] === $role;
}

/**
 * Require authentication; redirect to login if not
 */
function require_auth() {
    if (!is_authenticated()) {
        redirect(BASE_URL . 'login.php');
    }
}

/**
 * Require specific role; show error if not
 */
function require_role($required_roles) {
    require_auth();
    
    if (!is_array($required_roles)) {
        $required_roles = [$required_roles];
    }
    
    $user = get_current_user();
    $user_role = $user['role'] ?? null;
    
    if (!in_array($user_role, $required_roles)) {
        die("Access Denied: You do not have permission to view this page.");
    }
}

?>
