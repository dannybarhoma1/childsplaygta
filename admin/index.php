<?php
require dirname(__DIR__) . '/includes/admin_init.php';

$total = (int) q_val('SELECT COUNT(*) FROM leads');
$weekStart = (new DateTime('monday this week'))->format('Y-m-d');
$thisWeek = (int) q_val('SELECT COUNT(*) FROM leads WHERE created_at >= ?', [$weekStart]);
$last30 = (int) q_val('SELECT COUNT(*) FROM leads WHERE created_at >= (CURDATE() - INTERVAL 30 DAY)');
$registered = (int) q_val('SELECT COUNT(*) FROM leads WHERE status = "registered"');
$newMsgs = (int) q_val('SELECT COUNT(*) FROM contact_messages WHERE status = "new"');
$followDue = q_all('SELECT id, first_name, last_name, status, follow_up_date FROM leads
                     WHERE follow_up_date IS NOT NULL AND follow_up_date <= (CURDATE() + INTERVAL 2 DAY)
                       AND status NOT IN ("registered","not_interested") ORDER BY follow_up_date LIMIT 8');
$sampleCount = (int) q_val('SELECT COUNT(*) FROM programs WHERE is_future = 0 AND is_visible = 1 AND (price_published = 0 OR schedule_published = 0)');
$textEdited = (int) q_val('SELECT COUNT(*) FROM site_content WHERE content_value IS NOT NULL AND content_value <> ""');

$ageRows = [];
$byAge = [];
foreach (q_all('SELECT age_group, COUNT(*) n FROM leads GROUP BY age_group') as $r) {
    $byAge[$r['age_group']] = (int) $r['n'];
}
foreach (age_groups_all() as $k => $l) {
    if (isset($byAge[$k])) $ageRows[$l] = $byAge[$k];
}
$sourceRows = [];
foreach (q_all('SELECT heard_about, COUNT(*) n FROM leads GROUP BY heard_about ORDER BY n DESC') as $r) {
    $sourceRows[label(HEARD_ABOUT, $r['heard_about'], 'Not given')] = (int) $r['n'];
}
$programs = q_all('SELECT p.*, (SELECT COUNT(*) FROM leads l WHERE l.program_id = p.id) interest
                     FROM programs p WHERE p.is_future = 0 ORDER BY p.sort_order, p.name');
$recent = q_all('SELECT id, first_name, last_name, age_group, status, created_at, utm_source, heard_about, duplicate_of FROM leads ORDER BY id DESC LIMIT 6');

$admin = ['title' => 'Dashboard', 'nav' => 'dashboard'];
require APP_ROOT . '/includes/admin_header.php';
?>
<?php if ($sampleCount || !$textEdited): ?>
  <div class="card mb-3 getting-started"><div class="card-body">
    <h2 class="h5 mb-2">Getting started</h2>
    <ol class="mb-0">
      <?php if ($sampleCount): ?><li><a href="/admin/programs">Add the price, schedule and start date</a> to <?= $sampleCount ?> program<?= $sampleCount === 1 ? '' : 's' ?>, and tick “publish”.</li><?php endif; ?>
      <?php if (!$textEdited): ?><li><a href="/admin/content">Edit the website text</a>: headlines, About page, buttons and more.</li><?php endif; ?>
      <?php if (setting('contact_email') === ''): ?><li><a href="/admin/settings">Add your email, phone and social links</a>.</li><?php endif; ?>
      <li><a href="/admin/faqs">Review the FAQ</a>.</li>
    </ol>
  </div></div>
<?php endif; ?>
<?php if (setting('admin_notify_email') === ''): ?>
  <div class="alert alert-warning">New-registration emails are off. Add your email in <a href="/admin/settings">Settings</a>.</div>
<?php endif; ?>

<div class="row g-3 mb-3">
  <div class="col-6 col-xl-3"><div class="card kpi"><div class="kpi-label">Total registrations</div><div class="kpi-value"><?= $total ?></div><div class="kpi-sub"><?= $last30 ?> in last 30 days</div></div></div>
  <div class="col-6 col-xl-3"><div class="card kpi"><div class="kpi-label">New this week</div><div class="kpi-value"><?= $thisWeek ?></div><div class="kpi-sub">Since Monday</div></div></div>
  <div class="col-6 col-xl-3"><div class="card kpi"><div class="kpi-label">Confirmed</div><div class="kpi-value"><?= $registered ?></div><div class="kpi-sub"><?= $total ? round($registered / $total * 100) . '% of registrations' : 'Marked “Registered”' ?></div></div></div>
  <div class="col-6 col-xl-3"><div class="card kpi"><div class="kpi-label">New messages</div><div class="kpi-value"><?= $newMsgs ?></div><div class="kpi-sub"><a href="/admin/messages">Open inbox</a></div></div></div>
</div>

<div class="row g-3">
  <div class="col-lg-4"><div class="card h-100"><div class="card-header">By age group</div><div class="card-body"><?= bars($ageRows) ?></div></div></div>
  <div class="col-lg-4"><div class="card h-100"><div class="card-header">How they heard about us</div><div class="card-body"><?= bars($sourceRows) ?></div></div></div>
  <div class="col-lg-4"><div class="card h-100"><div class="card-header">Follow-ups due <a class="small fw-normal" href="/admin/leads?due=1">All</a></div>
    <?php if ($followDue): ?>
      <ul class="list-group list-group-flush">
        <?php foreach ($followDue as $f): ?>
          <li class="list-group-item d-flex justify-content-between"><a href="/admin/lead_view?id=<?= (int) $f['id'] ?>"><?= e($f['first_name'] . ' ' . $f['last_name']) ?></a>
            <span class="small <?= $f['follow_up_date'] < date('Y-m-d') ? 'text-danger fw-bold' : 'text-muted' ?>"><?= e(fmt_date($f['follow_up_date'], 'M j')) ?></span></li>
        <?php endforeach; ?>
      </ul>
    <?php else: ?><div class="empty">Nothing due</div><?php endif; ?>
  </div></div>

  <div class="col-lg-7"><div class="card"><div class="card-header">Latest registrations <a class="small fw-normal" href="/admin/leads">View all</a></div>
    <?php if ($recent): ?>
    <div class="table-responsive"><table class="table table-hover mb-0 align-middle">
      <thead><tr><th>Name</th><th>Age</th><th>Source</th><th>Status</th><th>Date</th></tr></thead>
      <tbody>
      <?php foreach ($recent as $l): ?>
        <tr data-href="/admin/lead_view?id=<?= (int) $l['id'] ?>">
          <td><a href="/admin/lead_view?id=<?= (int) $l['id'] ?>"><?= e($l['first_name'] . ' ' . $l['last_name']) ?></a> <?php if ($l['duplicate_of']): ?><span class="dup-flag">Dup?</span><?php endif; ?></td>
          <td><?= e($l['age_group']) ?></td>
          <td><?= e($l['utm_source'] ?: label(HEARD_ABOUT, $l['heard_about'])) ?></td>
          <td><span class="status-badge st-<?= e($l['status']) ?>"><?= e(label(LEAD_STATUSES, $l['status'])) ?></span></td>
          <td class="text-muted"><?= e(fmt_date($l['created_at'], 'M j')) ?></td>
        </tr>
      <?php endforeach; ?>
      </tbody></table></div>
    <?php else: ?><div class="empty">No registrations yet. Share <code>/join</code> (or your Programs page) to start collecting them.</div><?php endif; ?>
  </div></div>

  <div class="col-lg-5"><div class="card"><div class="card-header">Programs <a class="small fw-normal" href="/admin/programs">Manage</a></div>
    <div class="table-responsive"><table class="table mb-0 align-middle">
      <thead><tr><th>Program</th><th>Ages</th><th>Registrations</th></tr></thead>
      <tbody>
        <?php foreach ($programs as $p): ?>
          <tr><td><a href="/admin/program_edit?id=<?= (int) $p['id'] ?>"><?= e($p['name']) ?></a><br><small class="text-muted"><?= e(label(REGISTRATION_STATUSES, $p['registration_status'])) ?></small></td>
            <td><?= (int) $p['min_age'] ?>–<?= (int) $p['max_age'] ?></td><td><?= (int) $p['interest'] ?></td></tr>
        <?php endforeach; ?>
      </tbody></table></div>
  </div></div>
</div>
<?php require APP_ROOT . '/includes/admin_footer.php';
