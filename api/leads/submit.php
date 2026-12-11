<?php
/**
 * POST /api/leads/submit.php — Registration / interest form submission.
 * Responds with JSON for AJAX, or redirects (no-JS fallback).
 */
require dirname(__DIR__, 2) . '/includes/bootstrap.php';

if ($_SERVER['REQUEST_METHOD'] !== 'POST') {
    http_response_code(405);
    exit;
}

$fail = function (array $errors, string $message, int $code = 422) {
    if (is_ajax()) {
        json_out(['ok' => false, 'errors' => $errors, 'message' => $message], $code);
    }
    $_SESSION['join_errors'] = $errors ?: ['_' => $message];
    $_SESSION['join_old'] = $_POST;
    redirect('/join');
};

if (!csrf_valid()) {
    $fail([], 'Your session expired. Please refresh the page and try again.', 419);
}

// ---- Spam protection: honeypot + time trap (silently accept bots) ----
$ts = (int) ($_POST['ts'] ?? 0);
if (post_str('website') !== '' || ($ts > 0 && time() - $ts < 3)) {
    if (is_ajax()) {
        json_out(['ok' => true, 'first_name' => '']);
    }
    redirect('/join?submitted=1');
}

if (!db_available()) {
    $fail([], 'We couldn’t save your details right now. Please try again shortly.', 503);
}

if (!rate_limit('lead', 5, 3600)) {
    $fail([], 'Too many submissions from this connection. Please try again later.', 429);
}

// ---- Validate ----
$errors = [];
$first = post_str('first_name', 80);
$last = post_str('last_name', 80);
$email = mb_strtolower(post_str('email', 190));
$phone = post_str('phone', 40);
$area = strtoupper(post_str('area', 60));
$age = post_str('age_group', 10);
$exp = post_str('experience_level', 20);
$programSlug = post_str('program', 80);
$wtp = post_str('wtp_band', 20); // no longer asked on the form; kept for older leads
$heard = post_str('heard_about', 40);
$heardOther = post_str('heard_about_other', 120);
$comments = post_str('comments', 1000);
$consent = !empty($_POST['marketing_consent']) ? 1 : 0;
$childName = post_str('child_first_name', 80);
$childYear = (int) post_str('child_birth_year', 4);
$emName = post_str('emergency_name', 120);
$emPhone = post_str('emergency_phone', 40);
$medical = post_str('medical_notes', 1000);
$waiver = post_str('waiver_consent', 20);
$schedules = array_values(array_intersect(
    array_keys(SCHEDULES),
    array_map('strval', (array) ($_POST['schedules'] ?? []))
));

if ($first === '') $errors['first_name'] = 'Please enter your first name.';
if ($last === '') $errors['last_name'] = 'Please enter your last name.';
if (!filter_var($email, FILTER_VALIDATE_EMAIL)) $errors['email'] = 'Please enter a valid email address.';
if ($phone !== '' && !preg_match('/^[0-9+().\-\s]{7,40}$/', $phone)) $errors['phone'] = 'Please enter a valid phone number, or leave it blank.';
if (!isset(age_groups()[$age])) $errors['age_group'] = 'Please choose an age group.';
if (!isset(EXPERIENCE_LEVELS[$exp])) $errors['experience_level'] = 'Please choose an experience level.';
if (!isset(WTP_BANDS[$wtp])) $wtp = null;
if (!isset(HEARD_ABOUT[$heard])) $heard = null; // optional
if ($childName === '') $errors['child_first_name'] = 'Please enter your child’s first name.';
if ($childYear < (int) date('Y') - 18 || $childYear > (int) date('Y')) $errors['child_birth_year'] = 'Please choose your child’s year of birth.';
if ($emName === '') $errors['emergency_name'] = 'Please enter an emergency contact.';
if (!preg_match('/^[0-9+().\-\s]{7,40}$/', $emPhone)) $errors['emergency_phone'] = 'Please enter a valid emergency phone number.';
if (!in_array($waiver, ['all', 'no_social'], true)) $errors['waiver_consent'] = 'Please read the waiver and choose one of the options.';

$program = null;
if ($programSlug !== '') {
    $program = q_one('SELECT id, name, is_future FROM programs WHERE slug = ? AND is_visible = 1', [$programSlug]);
    if (!$program) $errors['program'] = 'Please choose a program from the list.';
}

if ($errors) {
    $fail($errors, 'Please check the highlighted fields.');
}

// Postal prefix (FSA) vs neighbourhood name
$postal = null;
$neigh = null;
if ($area !== '') {
    $compact = preg_replace('/\s+/', '', $area);
    if (preg_match('/^([ABCEGHJ-NPRSTVXY]\d[ABCEGHJ-NPRSTV-Z])/', $compact, $m)) {
        $postal = $m[1]; // keep only the first 3 characters
    } else {
        $neigh = mb_convert_case(mb_strtolower(post_str('area', 60)), MB_CASE_TITLE);
    }
}

$attr = [];
foreach (['utm_source', 'utm_medium', 'utm_campaign', 'utm_term', 'utm_content'] as $k) {
    $attr[$k] = post_str($k, 100) ?: null;
}
$referral = preg_replace('/[^A-Za-z0-9_\-]/', '', post_str('referral_code', 50)) ?: null;
$landing = post_str('landing_page', 255) ?: null;
$referrer = post_str('referrer', 255) ?: null;

// ---- Duplicate detection (same email, or same phone digits) ----
// Same parent + same child = likely duplicate (a parent may register several children).
$dupOf = q_val('SELECT id FROM leads WHERE email = ? AND (child_first_name = ? OR child_first_name IS NULL) ORDER BY id LIMIT 1', [$email, $childName]);
$phoneDigits = preg_replace('/\D/', '', $phone);
if (!$dupOf && strlen($phoneDigits) >= 10 && !q_val('SELECT 1 FROM leads WHERE email = ? LIMIT 1', [$email])) {
    $dupOf = q_val(
        "SELECT id FROM leads WHERE phone IS NOT NULL AND
           REPLACE(REPLACE(REPLACE(REPLACE(REPLACE(REPLACE(phone,' ',''),'-',''),'(',''),')',''),'.',''),'+','') LIKE ?
         ORDER BY id LIMIT 1",
        ['%' . substr($phoneDigits, -10)]
    );
}

// ---- Save ----
db()->beginTransaction();
try {
    q('INSERT INTO leads
        (first_name, last_name, email, phone, age_group, experience_level, preferred_schedules, postal_prefix, neighbourhood,
         program_id, program_interest, wtp_band, heard_about, heard_about_other, marketing_consent, consent_at, comments,
         status, duplicate_of, utm_source, utm_medium, utm_campaign, utm_term, utm_content, referral_code, landing_page,
         referrer, ip_hash, user_agent,
         child_first_name, child_birth_year, emergency_name, emergency_phone, medical_notes,
         waiver_consent, waiver_at, waiver_text)
       VALUES (?,?,?,?,?,?,?,?,?,?,?,?,?,?,?,?,?,?,?,?,?,?,?,?,?,?,?,?,?,?,?,?,?,?,?,?,?)', [
        $first, $last, $email, $phone ?: null, $age, $exp, implode(',', $schedules), $postal, $neigh,
        $program['id'] ?? null, $program['name'] ?? null, $wtp, $heard, $heard === 'other' ? ($heardOther ?: null) : null,
        $consent, $consent ? date('Y-m-d H:i:s') : null, $comments ?: null,
        ($program && (int) $program['is_future'] === 1) ? 'future_program' : 'new',
        $dupOf ?: null,
        $attr['utm_source'], $attr['utm_medium'], $attr['utm_campaign'], $attr['utm_term'], $attr['utm_content'],
        $referral, $landing, $referrer, ip_hash(), mb_substr($_SERVER['HTTP_USER_AGENT'] ?? '', 0, 255),
        $childName, $childYear, $emName, $emPhone, $medical ?: null,
        $waiver, date('Y-m-d H:i:s'), waiver_snapshot($waiver),
    ]);
    $leadId = (int) db()->lastInsertId();
    q('INSERT INTO lead_activities (lead_id, type, detail) VALUES (?, "created", ?)', [
        $leadId,
        'Submitted registration form' . ($attr['utm_source'] ? ' via ' . $attr['utm_source'] : '') . ($dupOf ? ' — possible duplicate of #' . $dupOf : ''),
    ]);
    db()->commit();
} catch (Throwable $e) {
    db()->rollBack();
    error_log('[cpg] lead save: ' . $e->getMessage());
    $fail([], 'We couldn’t save your details right now. Please try again shortly.', 500);
}

// ---- Emails (failures never block the submission) ----
$site = setting('site_name', 'Child’s Play GTA');
$body = "Hi {$first},\n\n"
    . t_raw('email.body') . "\n\n"
    . "What you told us:\n"
    . ($program ? "- Program: {$program['name']}\n" : '')
    . "- Child: {$childName} (born {$childYear})\n"
    . "- Age group: " . age_label($age) . "\n"
    . "- Waiver: " . ($waiver === 'all' ? 'Accepted' : 'Accepted, except social media') . "\n"
    . "\n{$site}\n" . base_url() . "\n\n"
    . "You're receiving this because you submitted the registration form at " . base_url() . "/join.";
send_mail($email, t_raw('email.subject'), $body, setting('contact_email') ?: null);

$admin = setting('admin_notify_email');
if ($admin !== '') {
    $adminBody = "New registration #{$leadId}" . ($dupOf ? " (possible duplicate of #{$dupOf})" : '') . "\n\n"
        . "Name: {$first} {$last}\nEmail: {$email}\nPhone: " . ($phone ?: '—') . "\n"
        . "Child: {$childName} (born {$childYear})\n"
        . "Emergency contact: {$emName}, {$emPhone}\n"
        . "Health notes: " . ($medical ?: '—') . "\n"
        . "Waiver: " . ($waiver === 'all' ? 'Consented to everything' : 'Consented, but NO social media') . "\n"
        . "Age group: " . age_label($age) . "\nExperience: " . label(EXPERIENCE_LEVELS, $exp) . "\n"
        . "Program: " . ($program['name'] ?? 'Not sure yet') . "\n"
        . "Area: " . ($postal ?: $neigh ?: '—') . "\n"
        . "Heard via: " . label(HEARD_ABOUT, $heard) . ($heardOther ? " ({$heardOther})" : '') . "\n"
        . "Source: " . ($attr['utm_source'] ?: 'direct') . ($attr['utm_campaign'] ? " / {$attr['utm_campaign']}" : '') . "\n"
        . "Marketing consent: " . ($consent ? 'Yes' : 'No') . "\n"
        . ($comments ? "\nComments:\n{$comments}\n" : '')
        . "\nView: " . base_url() . "/admin/lead_view?id={$leadId}";
    send_mail($admin, "New lead: {$first} {$last} (" . age_label($age) . ")", $adminBody, $email);
}

if (is_ajax()) {
    json_out(['ok' => true, 'first_name' => $first, 'track' => ['age_group' => $age]]);
}
redirect('/join?submitted=1');
