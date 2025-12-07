<?php
/**
 * Logout Handler
 */
require_once __DIR__ . '/../common/config.php';
require_once __DIR__ . '/../common/auth.php';

logoutUser($pdo);
redirect(BASE_URL . 'public/login.php');
