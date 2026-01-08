<?php
/**
 * Admin Logout
 * SIG Desa Pengkol
 */

require_once __DIR__ . '/../config/config.php';

if (isLoggedIn()) {
    logActivity('logout', 'users', $_SESSION['user_id']);
}

session_destroy();

header('Location: login.php');
exit;
