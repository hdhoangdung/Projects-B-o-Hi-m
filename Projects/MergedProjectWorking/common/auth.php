<?php
/**
 * Unified Authentication Module
 * Handles login, logout, and session management for entire system
 */

/**
 * Authenticate user and create session
 * Returns true if login successful, false otherwise
 */
function loginUser($username, $password, $pdo) {
    try {
        // Query accounts table with employee info
        $sql = "SELECT a.id, a.account_code, a.username, a.password, a.role, 
                       a.status, a.created_at,
                       e.employee_code, e.full_name, e.email
                FROM accounts a
                LEFT JOIN employees e ON a.employee_id = e.id
                WHERE a.username = ?";
        
        $stmt = $pdo->prepare($sql);
        $stmt->execute([$username]);
        $account = $stmt->fetch(PDO::FETCH_ASSOC);
        
        if (!$account) {
            return false; // User not found
        }
        
        // Check password using password_verify for hashed passwords
        // Also support plaintext for legacy accounts
        $passwordValid = false;
        if (password_verify($password, $account['password'])) {
            $passwordValid = true;
        } elseif ($account['password'] === $password) {
            // Fallback for plaintext passwords (legacy)
            $passwordValid = true;
        }
        
        if (!$passwordValid) {
            return false; // Password mismatch
        }
        
        // Check if account is active
        if ($account['status'] !== 'active' && $account['status'] !== '1') {
            return false; // Account inactive
        }
        
        // Set session variables
        $_SESSION['user_id'] = $account['id'];
        $_SESSION['username'] = $account['username'];
        $_SESSION['account_code'] = $account['account_code'];
        $_SESSION['full_name'] = $account['full_name'] ?? $account['username'];
        $_SESSION['email'] = $account['email'];
        $_SESSION['role'] = $account['role'];
        $_SESSION['employee_id'] = $account['employee_code'];
        $_SESSION['login_time'] = time();
        $_SESSION['last_activity'] = time();
        
        // Log login activity
        logActivity('login', 'User logged in', $account['id'], $pdo);
        
        return true;
        
    } catch (Exception $e) {
        error_log("Login Error: " . $e->getMessage());
        return false;
    }
}

/**
 * Logout user and destroy session
 */
function logoutUser($pdo = null) {
    try {
        $user_id = session_get('user_id');
        
        if ($user_id && $pdo) {
            logActivity('logout', 'User logged out', $user_id, $pdo);
        }
        
        // Destroy session
        session_unset();
        session_destroy();
        
        return true;
    } catch (Exception $e) {
        error_log("Logout Error: " . $e->getMessage());
        return false;
    }
}

/**
 * Validate session (check timeout)
 */
function validateSession($pdo) {
    if (!is_authenticated()) {
        return false;
    }
    
    $timeout = SESSION_TIMEOUT ?? 3600;
    $last_activity = session_get('last_activity', time());
    
    // Check if session has expired
    if ((time() - $last_activity) > $timeout) {
        logoutUser($pdo);
        return false;
    }
    
    // Update last activity time
    $_SESSION['last_activity'] = time();
    
    return true;
}

/**
 * Log user activity to change_logs table
 */
function logActivity($action, $description, $user_id, $pdo) {
    try {
        $sql = "INSERT INTO change_logs 
                (table_name, record_id, action_type, old_value, new_value, user_id, created_at)
                VALUES (?, ?, ?, ?, ?, ?, NOW())";
        
        $stmt = $pdo->prepare($sql);
        $stmt->execute([
            'accounts',
            $user_id,
            $action,
            null,
            $description,
            $user_id
        ]);
    } catch (Exception $e) {
        error_log("Activity Log Error: " . $e->getMessage());
    }
}

/**
 * Get user by ID
 */
function getUserById($user_id, $pdo) {
    try {
        $sql = "SELECT a.*, e.full_name, e.email
                FROM accounts a
                LEFT JOIN employees e ON a.employee_id = e.id
                WHERE a.id = ?";
        
        $stmt = $pdo->prepare($sql);
        $stmt->execute([$user_id]);
        
        return $stmt->fetch(PDO::FETCH_ASSOC);
    } catch (Exception $e) {
        error_log("Get User Error: " . $e->getMessage());
        return null;
    }
}

/**
 * Change user password
 */
function changePassword($user_id, $old_password, $new_password, $pdo) {
    try {
        // Verify old password
        $user = getUserById($user_id, $pdo);
        if (!$user || $user['password'] !== $old_password) {
            return false;
        }
        
        // Update password
        $sql = "UPDATE accounts SET password = ? WHERE id = ?";
        $stmt = $pdo->prepare($sql);
        $stmt->execute([$new_password, $user_id]);
        
        logActivity('password_change', 'User changed password', $user_id, $pdo);
        
        return true;
    } catch (Exception $e) {
        error_log("Change Password Error: " . $e->getMessage());
        return false;
    }
}

?>
