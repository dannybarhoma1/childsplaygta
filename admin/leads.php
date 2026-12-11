<?php
require dirname(__DIR__) . '/includes/admin_init.php';

[$where, $params] = lead_filters($_GET);
$sorts = [
    'newest' => 'l.id DESC', 'oldest' => 'l.id ASC', 'name' => 'l.last_name, l.first_name',
    'status' => 'l.status, l.id DESC', 'age' => 'l.age_group, l.id DESC', 'followup' => '(l.follow_up_date IS NULL), l.follow_up_date',
];
$sort = isset($sorts[$_GET['sort'] ?? '']) ? $_GET['sort'] : 'newest';
$perPage = 25;
$pageNo = max(1, (int) ($_GET['page'] ?? 1));
$count = (int) q_val("SELECT COUNT(*) FROM leads l WHERE $where", $params);
$pages = max(1, (int) ceil($count / $perPage));
$pageNo = min($pageNo, $pages);
$offset = ($pageNo - 1) * $perPage;
$rows = q_all("SELECT l.*, p.name AS program_name FROM leads l LEFT JOIN programs p ON p.id = l.program_id
               WHERE $where ORDER BY {$sorts[$sort]} LIMIT $perPage OFFSET $offset", $params);
$campaigns = q_all('SELECT DISTINCT utm_campaign FROM leads WHERE utm_campaign IS NOT NULL ORDER BY utm_campaign');
$programs = q_all('SELECT id, name FROM programs ORDER BY is_future, sort_order');

$qs = fn(array $over = []) => '?' . http_build_query(array_filter(array_merge($_GET, $over), fn($v) => $v !== '' && $v !== null));
$sel = fn($k, $v) => (($_GET[$k] ?? '') === (string) $v) ? ' selected' : '';

$admin = ['title' => 'Registrations', 'nav' => 'leads'];
require APP_ROOT . '/includes/admin_header.php';
?>
<form class="card card-body mb-3 auto-filter" method="get">
  <div class="row g-2 align-items-end">
    <div class="col-md-4 col-lg-3"><label class="form-label" for="q">Search</label><input class="form-control" id="q" name="q" placeholder="Name, email or phone" value="<?= e($_GET['q'] ?? '') ?>"></div>
    <div class="col-6 col-md-2"><label class="form-label" for="status">Status</label><select class="form-select" id="status" name="status"><option value="">All</option><?php foreach (LEAD_STATUSES as $k => $l): ?><option value="<?= $k ?>"<?= $sel('status', $k) ?>><?= e($l) ?></option><?php endforeach; ?></select></div>
    <div class="col-6 col-md-2"><label class="form-label" for="age">Age group</label><select class="form-select" id="age" name="age"><option value="">All</option><?php foreach (age_groups_all() as $k => $l): ?><option value="<?= $k ?>"<?= $sel('age', $k) ?>><?= e($l) ?></option><?php endforeach; ?></select></div>
    <div class="col-6 col-md-2"><label class="form-label" for="schedule">Time</label><select class="form-select" id="schedule" name="schedule"><option value="">Any</option><?php foreach (SCHEDULES as $k => $l): ?><option value="<?= $k ?>"<?= $sel('schedule', $k) ?>><?= e($l) ?></option><?php endforeach; ?></select></div>
    <div class="col-6 col-md-2"><label class="form-label" for="heard">Heard via</label><select class="form-select" id="heard" name="heard"><option value="">Any</option><?php foreach (HEARD_ABOUT as $k => $l): ?><option value="<?= $k ?>"<?= $sel('heard', $k) ?>><?= e($l) ?></option><?php endforeach; ?></select></div>
    <div class="col-6 col-md-3 col-lg-2"><label class="form-label" for="program">Program</label><select class="form-select" id="program" name="program"><option value="">Any</option><?php foreach ($programs as $p): ?><option value="<?= (int) $p['id'] ?>"<?= $sel('program', $p['id']) ?>><?= e($p['name']) ?></option><?php endforeach; ?></select></div>
    <div class="col-6 col-md-3 col-lg-2"><label class="form-label" for="campaign">Campaign</label><select class="form-select" id="campaign" name="campaign"><option value="">Any</option><?php foreach ($campaigns as $c): ?><option value="<?= e($c['utm_campaign']) ?>"<?= $sel('campaign', $c['utm_campaign']) ?>><?= e($c['utm_campaign']) ?></option><?php endforeach; ?></select></div>
    <div class="col-6 col-md-3 col-lg-2"><label class="form-label" for="from">From</label><input class="form-control" type="date" id="from" name="from" value="<?= e($_GET['from'] ?? '') ?>"></div>
    <div class="col-6 col-md-3 col-lg-2"><label class="form-label" for="to">To</label><input class="form-control" type="date" id="to" name="to" value="<?= e($_GET['to'] ?? '') ?>"></div>
    <div class="col-6 col-md-3 col-lg-2"><label class="form-label" for="sort">Sort</label><select class="form-select" id="sort" name="sort"><?php foreach (['newest' => 'Newest', 'oldest' => 'Oldest', 'name' => 'Name', 'status' => 'Status', 'age' => 'Age group', 'followup' => 'Follow-up date'] as $k => $l): ?><option value="<?= $k ?>"<?= $sort === $k ? ' selected' : '' ?>><?= $l ?></option><?php endforeach; ?></select></div>
    <div class="col-12 d-flex flex-wrap gap-3 align-items-center mt-2">
      <div class="form-check"><input class="form-check-input" type="checkbox" id="dup" name="dup" value="1"<?= !empty($_GET['dup']) ? ' checked' : '' ?> onchange="this.form.submit()"><label class="form-check-label" for="dup">Possible duplicates</label></div>
      <div class="form-check"><input class="form-check-input" type="checkbox" id="due" name="due" value="1"<?= !empty($_GET['due']) ? ' checked' : '' ?> onchange="this.form.submit()"><label class="form-check-label" for="due">Follow-up due</label></div>
      <div class="form-check"><input class="form-check-input" type="checkbox" id="consent" name="consent" value="1"<?= !empty($_GET['consent']) ? ' checked' : '' ?> onchange="this.form.submit()"><label class="form-check-label" for="consent">Marketing consent</label></div>
      <div class="ms-auto d-flex gap-2">
        <a class="btn btn-light" href="/admin/leads">Reset</a>
        <button class="btn btn-dark" type="submit">Apply</button>
        <a class="btn btn-brand" href="/admin/leads_export<?= e($qs(['page' => null, 'sort' => null])) ?>">Export CSV</a>
      </div>
    </div>
  </div>
</form>

<div class="card">
  <div class="card-header"><span><?= $count ?> lead<?= $count === 1 ? '' : 's' ?></span></div>
  <?php if ($rows): ?>
  <div class="table-responsive"><table class="table table-hover mb-0 align-middle">
    <thead><tr><th>Parent</th><th>Child</th><th>Contact</th><th>Age</th><th>Program</th><th>Area</th><th>Source</th><th>Status</th><th>Follow-up</th><th>Date</th></tr></thead>
    <tbody>
    <?php foreach ($rows as $l): ?>
      <tr data-href="/admin/lead_view?id=<?= (int) $l['id'] ?>">
        <td><a class="fw-semibold" href="/admin/lead_view?id=<?= (int) $l['id'] ?>"><?= e($l['first_name'] . ' ' . $l['last_name']) ?></a><?php if ($l['duplicate_of']): ?> <span class="dup-flag">Dup?</span><?php endif; ?></td>
        <td><?= e($l['child_first_name'] ?: '—') ?><?php if ($l['medical_notes']): ?> <span class="badge text-bg-danger" title="Health notes">Health</span><?php endif; ?><?php if ($l['waiver_consent'] === 'no_social'): ?> <span class="badge text-bg-dark" title="Do not post on social media">No social</span><?php endif; ?></td>
        <td class="small"><?= e($l['email']) ?><?php if ($l['phone']): ?><br><span class="text-muted"><?= e($l['phone']) ?></span><?php endif; ?></td>
        <td><?= e($l['age_group']) ?></td>
        <td class="small"><?= e($l['program_interest'] ?: '—') ?></td>
        <td><?= e($l['postal_prefix'] ?: $l['neighbourhood'] ?: '—') ?></td>
        <td class="small"><?= e($l['utm_source'] ?: label(HEARD_ABOUT, $l['heard_about'])) ?></td>
        <td><span class="status-badge st-<?= e($l['status']) ?>"><?= e(label(LEAD_STATUSES, $l['status'])) ?></span></td>
        <td class="small <?= $l['follow_up_date'] && $l['follow_up_date'] <= date('Y-m-d') ? 'text-danger fw-bold' : '' ?>"><?= e(fmt_date($l['follow_up_date'], 'M j')) ?></td>
        <td class="small text-muted text-nowrap"><?= e(fmt_date($l['created_at'], 'M j, Y')) ?></td>
      </tr>
    <?php endforeach; ?>
    </tbody></table></div>
  <?php else: ?><div class="empty">No leads match these filters.</div><?php endif; ?>
</div>

<?php if ($pages > 1): ?>
<nav class="mt-3" aria-label="Lead pages"><ul class="pagination">
  <?php for ($i = 1; $i <= $pages; $i++): ?>
    <li class="page-item<?= $i === $pageNo ? ' active' : '' ?>"><a class="page-link" href="<?= e($qs(['page' => $i])) ?>"><?= $i ?></a></li>
  <?php endfor; ?>
</ul></nav>
<?php endif; ?>
<?php require APP_ROOT . '/includes/admin_footer.php';
