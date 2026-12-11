<?php
defined('CPG') or exit;

const SESSION_IDLE_SECONDS = 7200; // 2 hours
const MAX_FAILED_LOGINS = 5;
const LOCKOUT_MINUTES = 15;

function current_user(): ?array
{
    static $user = false;
    if ($user !== false) {
        return $user;
    }
    $user = null;
    $id = $_SESSION['uid'] ?? null;
    if (!$id) {
        return null;
    }
    if (time() - ($_SESSION['last_seen'] ?? 0) > SESSION_IDLE_SECONDS) {
        logout();
        return null;
    }
    $_SESSION['last_seen'] = time();
    try {
        $row = q_one(
            'SELECT u.id, u.name, u.email, u.is_active, r.slug AS role
               FROM users u JOIN roles r ON r.id = u.role_id WHERE u.id = ?',
            [$id]
        );
        if ($row && (int) $row['is_active'] === 1) {
            $user = $row;
        }
    } catch (Throwable $e) {
        error_log('[cpg] current_user: ' . $e->getMessage());
    }
    return $user;
}

function require_login(): array
{
    $u = current_user();
    if (!$u) {
        $_SESSION['after_login'] = $_SERVER['REQUEST_URI'] ?? '/admin/';
        redirect('/admin/login');
    }
    return $u;
}

function require_role(array $roles): array
{
    $u = require_login();
    if (!in_array($u['role'], $roles, true)) {
        http_response_code(403);
        exit('You do not have permission to view this page.');
    }
    return $u;
}

function can_manage(): bool
{
    $u = current_user();
    return $u && in_array($u['role'], ['owner', 'admin'], true);
}

/** @return string|null error message, or null on success */
function attempt_login(string $email, string $password): ?string
{
    $generic = 'Incorrect email or password.';
    if (!rate_limit('login', 10, 900)) {
        return 'Too many login attempts. Please wait 15 minutes and try again.';
    }
    $u = q_one('SELECT * FROM users WHERE email = ?', [mb_strtolower($email)]);
    if (!$u || (int) $u['is_active'] !== 1) {
        password_verify($password, '$2y$10$usesomesillystringforsalt$'); // even out timing
        return $generic;
    }
    if ($u['locked_until'] && strtotime($u['locked_until']) > time()) {
        return 'This account is temporarily locked. Please try again later.';
    }
    if (!password_verify($password, $u['password_hash'])) {
        $fails = (int) $u['failed_logins'] + 1;
        $lock = $fails >= MAX_FAILED_LOGINS ? date('Y-m-d H:i:s', time() + LOCKOUT_MINUTES * 60) : null;
        q('UPDATE users SET failed_logins = ?, locked_until = ? WHERE id = ?', [$lock ? 0 : $fails, $lock, $u['id']]);
        audit('login_failed', 'user', (int) $u['id']);
        return $generic;
    }
    if (password_needs_rehash($u['password_hash'], PASSWORD_DEFAULT)) {
        q('UPDATE users SET password_hash = ? WHERE id = ?', [password_hash($password, PASSWORD_DEFAULT), $u['id']]);
    }
    session_regenerate_id(true);
    $_SESSION['uid'] = (int) $u['id'];
    $_SESSION['last_seen'] = time();
    q('UPDATE users SET failed_logins = 0, locked_until = NULL, last_login_at = NOW() WHERE id = ?', [$u['id']]);
    audit('login', 'user', (int) $u['id']);
    return null;
}

function logout(): void
{
    $_SESSION = [];
    if (ini_get('session.use_cookies')) {
        $p = session_get_cookie_params();
        setcookie(session_name(), '', time() - 42000, $p['path'], $p['domain'], $p['secure'], $p['httponly']);
    }
    session_destroy();
}

function password_problem(string $password): ?string
{
    if (mb_strlen($password) < 12) {
        return 'Use at least 12 characters.';
    }
    return null;
}
