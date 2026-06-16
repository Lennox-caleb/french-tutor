<?php
require_once __DIR__ . '/../../includes/config.php';

function adminSessionStart(): void {
    if (session_status() === PHP_SESSION_NONE) {
        session_name('ft_admin_sess');
        session_start();
    }
}

function isAdminLoggedIn(): bool {
    adminSessionStart();
    return !empty($_SESSION['admin_id']) && !empty($_SESSION['admin_user']);
}

function requireAdmin(): void {
    if (!isAdminLoggedIn()) {
        header('Location: ' . SITE_URL . '/admin/index.php?alert=login');
        exit;
    }
}

function adminLogin(string $username, string $password): bool {
    $db = getDB();
    $stmt = $db->prepare('SELECT id, username, password_hash FROM admin_users WHERE username = ? LIMIT 1');
    $stmt->execute([$username]);
    $user = $stmt->fetch();
    if ($user && password_verify($password, $user['password_hash'])) {
        adminSessionStart();
        session_regenerate_id(true);
        $_SESSION['admin_id']   = $user['id'];
        $_SESSION['admin_user'] = $user['username'];
        return true;
    }
    return false;
}

function adminLogout(): void {
    adminSessionStart();
    $_SESSION = [];
    session_destroy();
}
