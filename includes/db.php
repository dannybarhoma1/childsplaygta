<?php
defined('CPG') or exit;

/**
 * Shared PDO connection (lazy). Prepared statements only — never
 * interpolate user input into SQL.
 */
function db(): PDO
{
    static $pdo = null;
    if ($pdo instanceof PDO) {
        return $pdo;
    }
    if (config('db_name') === '') {
        throw new RuntimeException('Database is not configured (includes/config.local.php missing).');
    }
    $dsn = sprintf(
        'mysql:host=%s;port=%d;dbname=%s;charset=utf8mb4',
        config('db_host'),
        (int) config('db_port', 3306),
        config('db_name')
    );
    $pdo = new PDO($dsn, config('db_user'), config('db_pass'), [
        PDO::ATTR_ERRMODE            => PDO::ERRMODE_EXCEPTION,
        PDO::ATTR_DEFAULT_FETCH_MODE => PDO::FETCH_ASSOC,
        PDO::ATTR_EMULATE_PREPARES   => false,
    ]);
    $pdo->exec("SET time_zone = '" . (new DateTime())->format('P') . "'");
    return $pdo;
}

/** Run a prepared query and return the statement. */
function q(string $sql, array $params = []): PDOStatement
{
    $stmt = db()->prepare($sql);
    $stmt->execute($params);
    return $stmt;
}

function q_all(string $sql, array $params = []): array
{
    return array_map('fix_utf8_row', q($sql, $params)->fetchAll());
}

function q_one(string $sql, array $params = []): ?array
{
    $row = q($sql, $params)->fetch();
    return $row === false ? null : fix_utf8_row($row);
}

function q_val(string $sql, array $params = [])
{
    $val = q($sql, $params)->fetchColumn();
    return $val === false ? null : (is_string($val) ? fix_utf8($val) : $val);
}

/** True when the DB is reachable; lets public pages degrade gracefully. */
function db_available(): bool
{
    static $ok = null;
    if ($ok !== null) {
        return $ok;
    }
    try {
        db();
        $ok = true;
    } catch (Throwable $e) {
        error_log('[cpg] DB unavailable: ' . $e->getMessage());
        $ok = false;
    }
    return $ok;
}

/**
 * Repair text that isn't valid UTF-8 (e.g. a Windows "smart quote" byte left by a
 * phpMyAdmin import). Valid characters are kept; each stray byte is read as
 * Windows-1252 and converted, so "Child\x92s" becomes "Child’s" instead of "Child�s".
 */
function fix_utf8(string $s): string
{
    if ($s === '' || mb_check_encoding($s, 'UTF-8')) {
        return $s;
    }
    return preg_replace_callback(
        '/[\x00-\x7F]|[\xC2-\xDF][\x80-\xBF]|\xE0[\xA0-\xBF][\x80-\xBF]|[\xE1-\xEC\xEE\xEF][\x80-\xBF]{2}'
        . '|\xED[\x80-\x9F][\x80-\xBF]|\xF0[\x90-\xBF][\x80-\xBF]{2}|[\xF1-\xF3][\x80-\xBF]{3}|\xF4[\x80-\x8F][\x80-\xBF]{2}|(.)/s',
        static function (array $m): string {
            if (!isset($m[1])) {
                return $m[0];                       // valid UTF-8 sequence
            }
            $u = @mb_convert_encoding($m[1], 'UTF-8', 'Windows-1252');
            return ($u !== false && $u !== '' && mb_check_encoding($u, 'UTF-8')) ? $u : '';
        },
        $s
    ) ?? '';
}

function fix_utf8_row($row)
{
    if (!is_array($row)) {
        return $row;
    }
    foreach ($row as $k => $v) {
        if (is_string($v)) {
            $row[$k] = fix_utf8($v);
        }
    }
    return $row;
}
