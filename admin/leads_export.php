<?php
require dirname(__DIR__) . '/includes/admin_init.php';
[$where, $params] = lead_filters($_GET);
$rows = q_all("SELECT l.*, p.name AS program_name FROM leads l LEFT JOIN programs p ON p.id = l.program_id WHERE $where ORDER BY l.id", $params);
audit('leads_exported', 'lead', null, ['count' => count($rows), 'filters' => array_filter($_GET)]);

/** Neutralise spreadsheet formula injection. */
$cell = function ($v) {
    $v = (string) ($v ?? '');
    return preg_match('/^[=+\-@\t\r]/', $v) ? "'" . $v : $v;
};

header('Content-Type: text/csv; charset=utf-8');
header('Content-Disposition: attachment; filename="childsplay-registrations-' . date('Y-m-d') . '.csv"');
header('Cache-Control: no-store');
$out = fopen('php://output', 'w');
fwrite($out, "\xEF\xBB\xBF"); // UTF-8 BOM for Excel
fputcsv($out, ['ID', 'Submitted', 'Parent first name', 'Parent last name', 'Email', 'Phone', 'Child first name', 'Birth year',
    'Emergency contact', 'Emergency phone', 'Health / allergies', 'Waiver', 'Waiver date', 'Age group', 'Experience', 'Program', 'Preferred times',
    'Postal prefix', 'Neighbourhood', 'Heard via', 'Heard via (other)', 'Marketing consent', 'Consent date',
    'Status', 'Follow-up', 'Possible duplicate of', 'UTM source', 'UTM medium', 'UTM campaign', 'UTM term', 'UTM content',
    'Referral code', 'Landing page', 'Comments']);
foreach ($rows as $l) {
    $times = implode('; ', array_map(fn($s) => SCHEDULES[$s] ?? $s, array_filter(explode(',', (string) $l['preferred_schedules']))));
    fputcsv($out, array_map($cell, [
        $l['id'], $l['created_at'], $l['first_name'], $l['last_name'], $l['email'], $l['phone'], $l['child_first_name'], $l['child_birth_year'],
        $l['emergency_name'], $l['emergency_phone'], $l['medical_notes'],
        $l['waiver_consent'] === 'all' ? 'Accepted' : ($l['waiver_consent'] === 'no_social' ? 'Accepted - NO social media' : ''), $l['waiver_at'],
        age_label($l['age_group'], ''), label(EXPERIENCE_LEVELS, $l['experience_level'], ''), $l['program_interest'], $times,
        $l['postal_prefix'], $l['neighbourhood'], label(HEARD_ABOUT, $l['heard_about'], ''),
        $l['heard_about_other'], $l['marketing_consent'] ? 'Yes' : 'No', $l['consent_at'], label(LEAD_STATUSES, $l['status'], ''),
        $l['follow_up_date'], $l['duplicate_of'], $l['utm_source'], $l['utm_medium'], $l['utm_campaign'], $l['utm_term'],
        $l['utm_content'], $l['referral_code'], $l['landing_page'], $l['comments'],
    ]));
}
fclose($out);
