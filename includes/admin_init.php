<?php
/** Common start for every admin page except login/setup. */
require __DIR__ . '/bootstrap.php';
if (!db_available()) {
    http_response_code(503);
    exit('Database connection failed. Check the DB_* secrets and that schema.sql has been imported.');
}
$me = require_login();

/** Require a POST with a valid CSRF token. */
function admin_post(): bool
{
    if ($_SERVER['REQUEST_METHOD'] !== 'POST') {
        return false;
    }
    csrf_check();
    return true;
}

function require_manager(): void
{
    if (!can_manage()) {
        http_response_code(403);
        exit('Only owners and administrators can do this.');
    }
}

function input_int(string $k): ?int
{
    $v = trim((string) ($_POST[$k] ?? ''));
    return $v === '' ? null : (int) $v;
}

function input_cents(string $k): ?int
{
    $v = trim(str_replace(['$', ','], '', (string) ($_POST[$k] ?? '')));
    return $v === '' || !is_numeric($v) ? null : (int) round(((float) $v) * 100);
}

function input_date(string $k): ?string
{
    $v = trim((string) ($_POST[$k] ?? ''));
    return preg_match('/^\d{4}-\d{2}-\d{2}$/', $v) ? $v : null;
}

function cents_input(?int $c): string
{
    return $c === null ? '' : number_format($c / 100, 2, '.', '');
}

/** Horizontal bar chart rows. $rows = [label => count] */
function bars(array $rows, ?int $total = null): string
{
    if (!$rows) {
        return '<div class="empty">No data yet</div>';
    }
    $max = max($rows) ?: 1;
    $total = $total ?? array_sum($rows);
    $out = '';
    foreach ($rows as $label => $n) {
        $pct = $total ? round($n / $total * 100) : 0;
        $out .= '<div class="bar-row"><span class="text-truncate" title="' . e($label) . '">' . e($label) . '</span>'
            . '<span class="bar-track"><span class="bar-fill d-block" style="width:' . round($n / $max * 100) . '%"></span></span>'
            . '<span class="bar-num">' . (int) $n . ' <small class="text-muted">' . $pct . '%</small></span></div>';
    }
    return $out;
}

/**
 * Builds WHERE clause for lead lists/exports from query-string filters.
 * @return array{0:string,1:array}
 */
function lead_filters(array $g): array
{
    $where = ['1=1'];
    $p = [];
    $q = trim((string) ($g['q'] ?? ''));
    if ($q !== '') {
        $where[] = '(l.first_name LIKE ? OR l.last_name LIKE ? OR l.email LIKE ? OR l.phone LIKE ? OR CONCAT(l.first_name," ",l.last_name) LIKE ? OR l.child_first_name LIKE ?)';
        $like = '%' . $q . '%';
        array_push($p, $like, $like, $like, $like, $like, $like);
    }
    if (!empty($g['status']) && isset(LEAD_STATUSES[$g['status']])) { $where[] = 'l.status = ?'; $p[] = $g['status']; }
    if (!empty($g['age']) && isset(age_groups_all()[$g['age']])) { $where[] = 'l.age_group = ?'; $p[] = $g['age']; }
    if (!empty($g['heard']) && isset(HEARD_ABOUT[$g['heard']])) { $where[] = 'l.heard_about = ?'; $p[] = $g['heard']; }
    if (!empty($g['schedule']) && isset(SCHEDULES[$g['schedule']])) { $where[] = 'FIND_IN_SET(?, l.preferred_schedules)'; $p[] = $g['schedule']; }
    if (!empty($g['campaign'])) { $where[] = 'l.utm_campaign = ?'; $p[] = (string) $g['campaign']; }
    if (!empty($g['program'])) { $where[] = 'l.program_id = ?'; $p[] = (int) $g['program']; }
    if (!empty($g['from']) && preg_match('/^\d{4}-\d{2}-\d{2}$/', $g['from'])) { $where[] = 'l.created_at >= ?'; $p[] = $g['from']; }
    if (!empty($g['to']) && preg_match('/^\d{4}-\d{2}-\d{2}$/', $g['to'])) { $where[] = 'l.created_at < (? + INTERVAL 1 DAY)'; $p[] = $g['to']; }
    if (!empty($g['dup'])) { $where[] = 'l.duplicate_of IS NOT NULL'; }
    if (!empty($g['consent'])) { $where[] = 'l.marketing_consent = 1'; }
    if (!empty($g['due'])) { $where[] = 'l.follow_up_date IS NOT NULL AND l.follow_up_date <= CURDATE() AND l.status NOT IN ("registered","not_interested")'; }
    return [implode(' AND ', $where), $p];
}
