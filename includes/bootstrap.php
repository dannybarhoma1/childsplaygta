<?php
/**
 * Child's Play GTA — application bootstrap.
 * Every entry point (page, API endpoint, admin screen) starts with:
 *     require __DIR__ . '/includes/bootstrap.php';   (adjust path)
 */
declare(strict_types=1);

define('CPG', true);
define('APP_ROOT', dirname(__DIR__));
define('APP_VERSION', '1.0.0');

date_default_timezone_set('America/Toronto');

require APP_ROOT . '/includes/config.php';

// ---- Error handling: never show errors to visitors in production ----
error_reporting(E_ALL);
ini_set('display_errors', config('debug') ? '1' : '0');
ini_set('log_errors', '1');
$logDir = APP_ROOT . '/storage/logs';
if (is_dir($logDir) && is_writable($logDir)) {
    ini_set('error_log', $logDir . '/php-error.log');
}

// ---- Secure session ----
if (session_status() === PHP_SESSION_NONE) {
    $secure = (!empty($_SERVER['HTTPS']) && $_SERVER['HTTPS'] !== 'off')
        || (($_SERVER['HTTP_X_FORWARDED_PROTO'] ?? '') === 'https');
    session_name('cpg_sid');
    session_set_cookie_params([
        'lifetime' => 0,
        'path'     => '/',
        'secure'   => $secure,
        'httponly' => true,
        'samesite' => 'Lax',
    ]);
    ini_set('session.use_strict_mode', '1');
    session_start();
}

require APP_ROOT . '/includes/db.php';
require APP_ROOT . '/includes/functions.php';
require APP_ROOT . '/includes/content.php';
require APP_ROOT . '/includes/auth.php';

// ---- Security headers ----
if (!headers_sent()) {
    header('X-Content-Type-Options: nosniff');
    header('X-Frame-Options: SAMEORIGIN');
    header('Referrer-Policy: strict-origin-when-cross-origin');
    header('Permissions-Policy: camera=(), microphone=(), geolocation=()');
}
