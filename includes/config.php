<?php
/**
 * Configuration loader.
 *
 * Secrets live in includes/config.local.php, which is NOT in Git.
 * On the server it is written by the GitHub deploy workflow from
 * repository secrets (DB_HOST, DB_NAME, DB_USER, DB_PASS, SETUP_KEY).
 * For local development copy config.local.example.php.
 */
defined('CPG') or exit;

$GLOBALS['__config'] = [
    'db_host'   => 'localhost',
    'db_name'   => '',
    'db_user'   => '',
    'db_pass'   => '',
    'db_port'   => 3306,
    'setup_key' => '',
    'base_url'  => 'https://childsplaysports.com',
    'debug'     => false,
];

$localConfig = APP_ROOT . '/includes/config.local.php';
if (is_file($localConfig)) {
    $local = require $localConfig;
    if (is_array($local)) {
        $GLOBALS['__config'] = array_merge($GLOBALS['__config'], array_filter($local, fn($v) => $v !== null && $v !== ''));
    }
}

function config(string $key, $default = null)
{
    return $GLOBALS['__config'][$key] ?? $default;
}
