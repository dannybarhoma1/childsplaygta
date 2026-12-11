<?php
require dirname(__DIR__) . '/includes/admin_init.php';
$rows = q_all('SELECT p.*, (SELECT COUNT(*) FROM leads x WHERE x.program_id = p.id) interest
                 FROM programs p ORDER BY p.is_future, p.sort_order, p.name');
$admin = ['title' => 'Programs', 'nav' => 'programs'];
require APP_ROOT . '/includes/admin_header.php';
?>
<div class="d-flex mb-3"><p class="text-muted mb-0">Click a program to edit it. Prices and schedules only show on the website when you tick “publish”.</p>
  <?php if (can_manage()): ?><a class="btn btn-brand ms-auto" href="/admin/program_edit">+ New program</a><?php endif; ?></div>
<?php foreach ([0 => 'Current programs', 1 => 'Coming soon (interest only)'] as $fut => $title): ?>
<div class="card mb-3">
  <div class="card-header"><?= e($title) ?></div>
  <div class="table-responsive"><table class="table table-hover mb-0 align-middle">
    <thead><tr><th>Program</th><th>Ages</th><th>Price</th><th>Capacity</th><th>Dates</th><th>Location</th><th>Status</th><th>Registrations</th><th>Visible</th></tr></thead>
    <tbody>
    <?php foreach ($rows as $p): if ((int) $p['is_future'] !== $fut) continue; ?>
      <tr data-href="/admin/program_edit?id=<?= (int) $p['id'] ?>">
        <td><a class="fw-semibold" href="/admin/program_edit?id=<?= (int) $p['id'] ?>"><?= e($p['name']) ?></a></td>
        <td><?= (int) $p['min_age'] ?>–<?= (int) $p['max_age'] ?></td>
        <td><?= money($p['price_cents'] !== null ? (int) $p['price_cents'] : null) ?><?= $p['price_cents'] !== null ? ($p['price_published'] ? ' <span class="badge text-bg-success">Public</span>' : ' <span class="badge text-bg-secondary">Hidden</span>') : '' ?></td>
        <td><?= $p['max_capacity'] ? (int) $p['max_capacity'] : '—' ?></td>
        <td class="small"><?= $p['start_date'] ? e(fmt_date($p['start_date'], 'M j') . ' – ' . fmt_date($p['end_date'], 'M j')) : '—' ?></td>
        <td class="small"><?= e($p['location_text'] ?: '—') ?></td>
        <td><span class="status-badge"><?= e(label(REGISTRATION_STATUSES, $p['registration_status'])) ?></span></td>
        <td><?= (int) $p['interest'] ?></td>
        <td><?= $p['is_visible'] ? 'Yes' : 'No' ?></td>
      </tr>
    <?php endforeach; ?>
    </tbody></table></div>
</div>
<?php endforeach; ?>
<?php require APP_ROOT . '/includes/admin_footer.php';
