<?php
// Admin authentication helpers
function adminLogin(string $email, string $password): bool {
    $admin = dbRow("SELECT * FROM admins WHERE email = ? AND is_active = 1", [$email]);
    if (!$admin || !password_verify($password, $admin['password'])) return false;
    $_SESSION[ADMIN_SESSION_KEY] = [
        'id'    => $admin['id'],
        'name'  => $admin['name'],
        'email' => $admin['email'],
        'role'  => $admin['role'],
    ];
    dbExec("UPDATE admins SET last_login = ? WHERE id = ?", [date('Y-m-d H:i:s'), $admin['id']]);
    logActivity('login', 'auth', null, 'Admin logged in');
    return true;
}

function adminLogout(): void {
    logActivity('logout', 'auth', null, 'Admin logged out');
    unset($_SESSION[ADMIN_SESSION_KEY]);
    session_destroy();
}

function isAdminLoggedIn(): bool {
    return !empty($_SESSION[ADMIN_SESSION_KEY]['id']);
}

function requireAdmin(): void {
    if (!isAdminLoggedIn()) {
        redirect(SITE_URL . '/admin/login.php');
    }
}

function currentAdmin(): array {
    return $_SESSION[ADMIN_SESSION_KEY] ?? [];
}

function logActivity(string $action, string $module = '', ?int $targetId = null, string $details = ''): void {
    if (!isAdminLoggedIn()) return;
    $admin = currentAdmin();
    dbInsert("INSERT INTO activity_logs (admin_id, action, module, target_id, details, ip_address) VALUES (?,?,?,?,?,?)", [
        $admin['id'] ?? null, $action, $module, $targetId, $details, $_SERVER['REMOTE_ADDR'] ?? ''
    ]);
}
