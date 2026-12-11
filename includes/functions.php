<?php
defined('CPG') or exit;

/* =====================================================================
   Option lists (single source of truth for forms, validation, reports)
   ===================================================================== */
/** Starting age groups. The live list is edited in Admin → Settings (setting: age_groups). */
const DEFAULT_AGE_GROUPS = [
    '3-5'   => 'Ages 3–5',
    '6-8'   => 'Ages 6–8',
];

const EXPERIENCE_LEVELS = [
    'never'        => 'First time',
    'beginner'     => 'Some experience',
    'recreational' => 'Done programs before',
    'intermediate' => 'Experienced',
];

const SCHEDULES = [
    'weekday_day' => 'Weekdays (daytime)',
    'weekday_eve' => 'Weekday evenings',
    'sat_am'      => 'Saturday mornings',
    'sat_pm'      => 'Saturday afternoons',
    'sun_am'      => 'Sunday mornings',
    'sun_pm'      => 'Sunday afternoons',
];

/** Willingness to pay for an 8-week program. Midpoints are estimates used only for an averaged indicator. */
const WTP_BANDS = [
    'under150' => ['label' => 'Under $150',  'mid' => 135],
    '150-179'  => ['label' => '$150–$179',   'mid' => 165],
    '180-199'  => ['label' => '$180–$199',   'mid' => 190],
    '200-249'  => ['label' => '$200–$249',   'mid' => 225],
    '250plus'  => ['label' => '$250+',       'mid' => 260],
];

const HEARD_ABOUT = [
    'facebook'        => 'Facebook',
    'instagram'       => 'Instagram',
    'tiktok'          => 'TikTok',
    'facebook_group'  => 'A parent Facebook group',
    'google'          => 'Google search',
    'friend'          => 'Friend or family',
    'flyer'           => 'Flyer or poster',
    'community_event' => 'School or community event',
    'other'           => 'Other',
];

const LEAD_STATUSES = [
    'new'                  => 'New',
    'contacted'            => 'Contacted',
    'interested'           => 'Interested',
    'trial_invited'        => 'Trial Invited',
    'trial_booked'         => 'Trial Booked',
    'trial_attended'       => 'Trial Attended',
    'registration_pending' => 'Registration Pending',
    'registered'           => 'Registered',
    'not_interested'       => 'Not Interested',
    'future_program'       => 'Future Program',
];

const REGISTRATION_STATUSES = [
    'interest'    => 'Taking names',
    'coming_soon' => 'Coming soon',
    'open'        => 'Registration open',
    'waitlist'    => 'Waitlist',
    'full'        => 'Full',
    'closed'      => 'Closed',
];

/* =====================================================================
   Output & formatting
   ===================================================================== */
function e($value): string
{
    return htmlspecialchars((string) ($value ?? ''), ENT_QUOTES | ENT_SUBSTITUTE, 'UTF-8');
}

function money(?int $cents, bool $showCents = false): string
{
    if ($cents === null) {
        return '—';
    }
    return '$' . number_format($cents / 100, $showCents ? 2 : 0);
}

function label(array $map, ?string $key, string $fallback = '—'): string
{
    if ($key === null || $key === '') {
        return $fallback;
    }
    $v = $map[$key] ?? $key;
    return is_array($v) ? ($v['label'] ?? $key) : $v;
}

function fmt_date(?string $date, string $format = 'M j, Y'): string
{
    if (!$date) {
        return '—';
    }
    try {
        return (new DateTime($date))->format($format);
    } catch (Throwable $e) {
        return '—';
    }
}

function lines(?string $text): array
{
    return array_values(array_filter(array_map('trim', preg_split('/\R/', (string) $text))));
}

/* =====================================================================
   URLs & assets
   ===================================================================== */
function base_url(): string
{
    return rtrim((string) config('base_url'), '/');
}

function url(string $path = ''): string
{
    return '/' . ltrim($path, '/');
}

function abs_url(string $path = ''): string
{
    return base_url() . url($path);
}

function asset(string $path): string
{
    $file = APP_ROOT . '/assets/' . ltrim($path, '/');
    $v = is_file($file) ? filemtime($file) : APP_VERSION;
    return '/assets/' . ltrim($path, '/') . '?v=' . $v;
}

function redirect(string $to): void
{
    header('Location: ' . $to);
    exit;
}

function current_path(): string
{
    return parse_url($_SERVER['REQUEST_URI'] ?? '/', PHP_URL_PATH) ?: '/';
}

/* =====================================================================
   Settings (cached per request)
   ===================================================================== */
function settings_all(): array
{
    static $cache = null;
    if ($cache !== null) {
        return $cache;
    }
    $cache = [];
    if (db_available()) {
        try {
            foreach (q_all('SELECT setting_key, setting_value FROM settings') as $row) {
                $cache[$row['setting_key']] = $row['setting_value'];
            }
        } catch (Throwable $e) {
            error_log('[cpg] settings: ' . $e->getMessage());
        }
    }
    return $cache;
}

function setting(string $key, string $default = ''): string
{
    $all = settings_all();
    $v = $all[$key] ?? null;
    return ($v === null || $v === '') ? $default : (string) $v;
}

function save_setting(string $key, string $value): void
{
    q('INSERT INTO settings (setting_key, setting_value) VALUES (?, ?)
       ON DUPLICATE KEY UPDATE setting_value = VALUES(setting_value)', [$key, $value]);
}

/** Kept for compatibility: this site has no pre-launch mode. */
function is_prelaunch(): bool
{
    return false;
}

/* =====================================================================
   CSRF
   ===================================================================== */
function csrf_token(): string
{
    if (empty($_SESSION['csrf'])) {
        $_SESSION['csrf'] = bin2hex(random_bytes(32));
    }
    return $_SESSION['csrf'];
}

function csrf_field(): string
{
    return '<input type="hidden" name="csrf" value="' . e(csrf_token()) . '">';
}

function csrf_valid(): bool
{
    $sent = $_POST['csrf'] ?? ($_SERVER['HTTP_X_CSRF_TOKEN'] ?? '');
    return is_string($sent) && !empty($_SESSION['csrf']) && hash_equals($_SESSION['csrf'], $sent);
}

function csrf_check(): void
{
    if (!csrf_valid()) {
        http_response_code(419);
        exit('Your session expired. Please go back, refresh the page and try again.');
    }
}

/* =====================================================================
   Request helpers, rate limiting, privacy-preserving IP
   ===================================================================== */
function post_str(string $key, int $max = 255): string
{
    $v = $_POST[$key] ?? '';
    if (!is_string($v)) {
        return '';
    }
    $v = trim(str_replace("\0", '', $v));
    return mb_substr($v, 0, $max);
}

function get_str(string $key, int $max = 100): string
{
    $v = $_GET[$key] ?? '';
    return is_string($v) ? mb_substr(trim($v), 0, $max) : '';
}

function client_ip(): string
{
    return $_SERVER['REMOTE_ADDR'] ?? '0.0.0.0';
}

/** IPs are never stored raw — only a salted hash for rate limiting and spam review. */
function ip_hash(): string
{
    return hash('sha256', client_ip() . '|' . config('setup_key', 'cpg'));
}

/**
 * Returns true if the action is allowed, false if the limit is hit.
 * Records the attempt when allowed.
 */
function rate_limit(string $bucket, int $max, int $windowSeconds): bool
{
    $key = $bucket . ':' . substr(ip_hash(), 0, 32);
    try {
        if (random_int(1, 50) === 1) {
            q('DELETE FROM rate_limits WHERE created_at < (NOW() - INTERVAL 1 DAY)');
        }
        $count = (int) q_val(
            'SELECT COUNT(*) FROM rate_limits WHERE bucket = ? AND created_at > (NOW() - INTERVAL ? SECOND)',
            [$key, $windowSeconds]
        );
        if ($count >= $max) {
            return false;
        }
        q('INSERT INTO rate_limits (bucket) VALUES (?)', [$key]);
    } catch (Throwable $e) {
        error_log('[cpg] rate_limit: ' . $e->getMessage());
    }
    return true;
}

function is_ajax(): bool
{
    return strtolower($_SERVER['HTTP_X_REQUESTED_WITH'] ?? '') === 'xmlhttprequest';
}

function json_out(array $data, int $code = 200): void
{
    http_response_code($code);
    header('Content-Type: application/json; charset=utf-8');
    echo json_encode($data);
    exit;
}

/* =====================================================================
   Flash messages
   ===================================================================== */
function flash(string $type, string $message): void
{
    $_SESSION['flash'][] = ['type' => $type, 'message' => $message];
}

function flashes(): array
{
    $f = $_SESSION['flash'] ?? [];
    unset($_SESSION['flash']);
    return $f;
}

/* =====================================================================
   Audit log
   ===================================================================== */
function audit(string $action, ?string $entity = null, ?int $entityId = null, $details = null): void
{
    try {
        q('INSERT INTO audit_logs (user_id, action, entity, entity_id, details, ip_hash) VALUES (?, ?, ?, ?, ?, ?)', [
            current_user()['id'] ?? null,
            $action,
            $entity,
            $entityId,
            $details === null ? null : (is_string($details) ? $details : json_encode($details)),
            ip_hash(),
        ]);
    } catch (Throwable $e) {
        error_log('[cpg] audit: ' . $e->getMessage());
    }
}

/* =====================================================================
   Email (transactional). Uses PHP mail(), which Netfirms supports.
   ===================================================================== */
function send_mail(string $to, string $subject, string $body, ?string $replyTo = null): bool
{
    if (!filter_var($to, FILTER_VALIDATE_EMAIL)) {
        return false;
    }
    $host = preg_replace('/^www\./', '', parse_url(base_url(), PHP_URL_HOST) ?: 'localhost');
    $fromEmail = setting('mail_from_email', 'no-reply@' . $host);
    $fromName = setting('mail_from_name', setting('site_name', 'Child’s Play GTA'));

    $headers = [
        'From: ' . mb_encode_mimeheader($fromName) . ' <' . $fromEmail . '>',
        'MIME-Version: 1.0',
        'Content-Type: text/plain; charset=UTF-8',
        'Content-Transfer-Encoding: 8bit',
        'X-Mailer: CPG',
    ];
    if ($replyTo && filter_var($replyTo, FILTER_VALIDATE_EMAIL)) {
        $headers[] = 'Reply-To: ' . $replyTo;
    }
    // Strip header-injection characters from subject.
    $subject = mb_encode_mimeheader(str_replace(["\r", "\n"], ' ', $subject));
    try {
        return @mail($to, $subject, $body, implode("\r\n", $headers), '-f' . $fromEmail);
    } catch (Throwable $e) {
        error_log('[cpg] mail: ' . $e->getMessage());
        return false;
    }
}

/* =====================================================================
   Content helpers
   ===================================================================== */
function programs_public(bool $future = false): array
{
    if (!db_available()) {
        return [];
    }
    try {
        return q_all(
            'SELECT * FROM programs WHERE is_visible = 1 AND is_future = ? ORDER BY sort_order, min_age',
            [$future ? 1 : 0]
        );
    } catch (Throwable $e) {
        error_log('[cpg] programs: ' . $e->getMessage());
        return [];
    }
}

function faqs_public(?int $limit = null): array
{
    if (!db_available()) {
        return [];
    }
    $sql = 'SELECT * FROM faqs WHERE is_published = 1 ORDER BY sort_order, id';
    if ($limit) {
        $sql .= ' LIMIT ' . (int) $limit;
    }
    try {
        return q_all($sql);
    } catch (Throwable $e) {
        return [];
    }
}

function primary_cta(): array
{
    return ['label' => t_raw('cta.primary'), 'href' => url('join')];
}

function secondary_cta(): array
{
    return ['label' => t_raw('cta.secondary'), 'href' => url('programs')];
}

function program_price_label(array $p): ?string
{
    if (empty($p['price_published']) || $p['price_cents'] === null) {
        return null;
    }
    $price = money((int) $p['price_cents']);
    if ($p['promo_price_cents'] !== null && (int) $p['promo_price_cents'] < (int) $p['price_cents']) {
        return money((int) $p['promo_price_cents']) . ' <s class="text-muted-2">' . $price . '</s>';
    }
    return $price;
}

/* =====================================================================
   Age groups (configurable in Admin → Settings)
   ===================================================================== */
/** "5-7" → "Ages 5–7", "17+" → "Ages 17+". */
function age_label(?string $key, string $fallback = '—'): string
{
    if ($key === null || $key === '') {
        return $fallback;
    }
    return 'Ages ' . str_replace('-', '–', $key);
}

function age_key_valid(string $key): bool
{
    if (!preg_match('/^(\d{1,2})(?:-(\d{1,2})|\+)$/', $key, $m)) {
        return false;
    }
    return !isset($m[2]) || (int) $m[2] >= (int) $m[1];
}

function age_sort(array $groups): array
{
    uksort($groups, fn($a, $b) => ((int) $a <=> (int) $b) ?: strcmp($a, $b));
    return $groups;
}

/** Active age groups shown on the priority list form: [key => label]. */
function age_groups(): array
{
    static $cache = null;
    if ($cache !== null) {
        return $cache;
    }
    $cache = [];
    foreach (preg_split('/[\s,]+/', setting('age_groups')) as $k) {
        $k = str_replace(['–', '—'], '-', trim($k));
        if ($k !== '' && age_key_valid($k)) {
            $cache[$k] = age_label($k);
        }
    }
    if (!$cache) {
        $cache = DEFAULT_AGE_GROUPS;
    }
    return $cache = age_sort($cache);
}

/** Active groups plus any older groups still present on leads/programs (for admin filters and reports). */
function age_groups_all(): array
{
    $all = age_groups();
    try {
        foreach (q_all('SELECT DISTINCT age_group g FROM leads UNION SELECT DISTINCT age_group FROM programs WHERE age_group IS NOT NULL') as $r) {
            if ($r['g'] !== null && $r['g'] !== '' && !isset($all[$r['g']])) {
                $all[$r['g']] = age_label($r['g']) . ' (old)';
            }
        }
    } catch (Throwable $e) {
    }
    return age_sort($all);
}

/* Age text for page copy, derived from current programs so it follows admin edits. */
function current_programs(): array
{
    static $c = null;
    return $c ??= programs_public(false);
}

/** e.g. "6–10" (overall range of current programs). */
function ages_range_text(string $fallback = '6–10'): string
{
    $p = current_programs();
    if (!$p) {
        return $fallback;
    }
    return min(array_column($p, 'min_age')) . '–' . max(array_column($p, 'max_age'));
}

/** e.g. "6–7 and 8–10". */
function program_age_ranges_text(string $fallback = '6–7 and 8–10'): string
{
    $r = array_values(array_unique(array_map(fn($p) => $p['min_age'] . '–' . $p['max_age'], current_programs())));
    if (!$r) {
        return $fallback;
    }
    $last = array_pop($r);
    return $r ? implode(', ', $r) . ' and ' . $last : $last;
}
