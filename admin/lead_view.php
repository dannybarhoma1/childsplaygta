<?php
require dirname(__DIR__) . '/includes/admin_init.php';

$id = (int) ($_GET['id'] ?? 0);
$lead = q_one('SELECT * FROM leads WHERE id = ?', [$id]);
if (!$lead) {
    http_response_code(404);
    exit('Lead not found.');
}

if (admin_post()) {
    $action = $_POST['action'] ?? '';
    if ($action === 'update') {
        $status = (string) ($_POST['status'] ?? '');
        $follow = input_date('follow_up_date');
        if (!isset(LEAD_STATUSES[$status])) {
            flash('danger', 'Invalid status.');
        } else {
            q('UPDATE leads SET status = ?, follow_up_date = ? WHERE id = ?', [$status, $follow, $id]);
            if ($status !== $lead['status']) {
                q('INSERT INTO lead_activities (lead_id, user_id, type, detail) VALUES (?,?,?,?)',
                    [$id, $me['id'], 'status_changed', label(LEAD_STATUSES, $lead['status']) . ' → ' . label(LEAD_STATUSES, $status)]);
            }
            if ($follow !== $lead['follow_up_date']) {
                q('INSERT INTO lead_activities (lead_id, user_id, type, detail) VALUES (?,?,?,?)',
                    [$id, $me['id'], 'follow_up_set', $follow ? 'Follow-up set for ' . fmt_date($follow) : 'Follow-up cleared']);
            }
            audit('lead_updated', 'lead', $id, ['status' => $status, 'follow_up' => $follow]);
            flash('success', 'Lead updated.');
        }
    } elseif ($action === 'note') {
        $note = post_str('note', 5000);
        if ($note !== '') {
            q('INSERT INTO lead_notes (lead_id, user_id, note) VALUES (?,?,?)', [$id, $me['id'], $note]);
            q('INSERT INTO lead_activities (lead_id, user_id, type, detail) VALUES (?,?,?,?)', [$id, $me['id'], 'note_added', 'Note added']);
            flash('success', 'Note added.');
        }
    } elseif ($action === 'not_duplicate') {
        q('UPDATE leads SET duplicate_of = NULL WHERE id = ?', [$id]);
        q('INSERT INTO lead_activities (lead_id, user_id, type, detail) VALUES (?,?,?,?)', [$id, $me['id'], 'edited', 'Marked as not a duplicate']);
        flash('success', 'Duplicate flag cleared.');
    } elseif ($action === 'edit_contact') {
        $email = mb_strtolower(post_str('email', 190));
        if (!filter_var($email, FILTER_VALIDATE_EMAIL) || post_str('first_name', 80) === '') {
            flash('danger', 'Name and a valid email are required.');
        } else {
            q('UPDATE leads SET first_name = ?, last_name = ?, email = ?, phone = ? WHERE id = ?',
                [post_str('first_name', 80), post_str('last_name', 80), $email, post_str('phone', 40) ?: null, $id]);
            q('INSERT INTO lead_activities (lead_id, user_id, type, detail) VALUES (?,?,?,?)', [$id, $me['id'], 'edited', 'Contact details edited']);
            audit('lead_contact_edited', 'lead', $id);
            flash('success', 'Contact details saved.');
        }
    } elseif ($action === 'withdraw_consent') {
        q('UPDATE leads SET marketing_consent = 0, consent_at = NULL WHERE id = ?', [$id]);
        q('INSERT INTO lead_activities (lead_id, user_id, type, detail) VALUES (?,?,?,?)', [$id, $me['id'], 'edited', 'Marketing consent withdrawn']);
        flash('success', 'Marketing consent removed.');
    } elseif ($action === 'delete') {
        require_manager();
        q('UPDATE leads SET duplicate_of = NULL WHERE duplicate_of = ?', [$id]);
        q('DELETE FROM leads WHERE id = ?', [$id]);
        audit('lead_deleted', 'lead', $id);
        flash('success', 'Lead permanently deleted.');
        redirect('/admin/leads');
    }
    redirect('/admin/lead_view?id=' . $id);
}

$notes = q_all('SELECT n.*, u.name AS author FROM lead_notes n LEFT JOIN users u ON u.id = n.user_id WHERE n.lead_id = ? ORDER BY n.id DESC', [$id]);
$acts = q_all('SELECT a.*, u.name AS author FROM lead_activities a LEFT JOIN users u ON u.id = a.user_id WHERE a.lead_id = ? ORDER BY a.id DESC LIMIT 50', [$id]);
$related = q_all('SELECT id, first_name, last_name, email, created_at, status FROM leads
                   WHERE id <> ? AND (email = ? OR duplicate_of = ? OR id = ?) ORDER BY id', [$id, $lead['email'], $id, (int) $lead['duplicate_of']]);
$times = array_map(fn($s) => SCHEDULES[$s] ?? $s, array_filter(explode(',', (string) $lead['preferred_schedules'])));

$admin = ['title' => $lead['first_name'] . ' ' . $lead['last_name'], 'nav' => 'leads'];
require APP_ROOT . '/includes/admin_header.php';
?>
<a class="small d-inline-block mb-3" href="/admin/leads">← All leads</a>
<div class="row g-3">
  <div class="col-lg-8">
    <?php if ($lead['duplicate_of'] || $related): ?>
      <div class="alert alert-warning d-flex flex-wrap gap-2 align-items-center">
        <div><strong>Possible duplicate.</strong>
          <?php foreach ($related as $r): ?>
            <a href="/admin/lead_view?id=<?= (int) $r['id'] ?>">#<?= (int) $r['id'] ?> <?= e($r['first_name'] . ' ' . $r['last_name']) ?></a> (<?= e(fmt_date($r['created_at'], 'M j')) ?>)
          <?php endforeach; ?>
        </div>
        <?php if ($lead['duplicate_of']): ?>
          <form method="post" class="ms-auto"><?= csrf_field() ?><input type="hidden" name="action" value="not_duplicate"><button class="btn btn-sm btn-outline-dark">Not a duplicate</button></form>
        <?php endif; ?>
      </div>
    <?php endif; ?>

    <div class="card mb-3">
      <div class="card-header">Registration #<?= (int) $lead['id'] ?> <span class="status-badge st-<?= e($lead['status']) ?>"><?= e(label(LEAD_STATUSES, $lead['status'])) ?></span></div>
      <div class="card-body">
        <dl class="dl-grid">
          <dt>Email</dt><dd><a href="mailto:<?= e($lead['email']) ?>"><?= e($lead['email']) ?></a></dd>
          <dt>Phone</dt><dd><?= $lead['phone'] ? '<a href="tel:' . e(preg_replace('/[^0-9+]/', '', $lead['phone'])) . '">' . e($lead['phone']) . '</a>' : '—' ?></dd>
          <dt>Child</dt><dd><strong><?= e($lead['child_first_name'] ?: '—') ?></strong><?= $lead['child_birth_year'] ? ' · born ' . (int) $lead['child_birth_year'] : '' ?></dd>
          <dt>Age group</dt><dd><?= e(age_label($lead['age_group'])) ?></dd>
          <dt>Experience</dt><dd><?= e(label(EXPERIENCE_LEVELS, $lead['experience_level'])) ?></dd>
          <dt>Program</dt><dd><?= e($lead['program_interest'] ?: 'Not sure yet') ?></dd>
          <?php if ($times): ?><dt>Preferred times</dt><dd><?= e(implode(', ', $times)) ?></dd><?php endif; ?>
          <dt>Area</dt><dd><?= e($lead['postal_prefix'] ?: $lead['neighbourhood'] ?: '—') ?></dd>
          <dt>Heard via</dt><dd><?= e(label(HEARD_ABOUT, $lead['heard_about'])) ?><?= $lead['heard_about_other'] ? ' — ' . e($lead['heard_about_other']) : '' ?></dd>
          <dt>Marketing consent</dt><dd><?= $lead['marketing_consent'] ? 'Yes, ' . e(fmt_date($lead['consent_at'], 'M j, Y g:i a')) : 'No' ?></dd>
          <dt>Submitted</dt><dd><?= e(fmt_date($lead['created_at'], 'M j, Y g:i a')) ?></dd>
          <?php if ($lead['comments']): ?><dt>Comments</dt><dd><?= nl2br(e($lead['comments'])) ?></dd><?php endif; ?>
        </dl>
      </div>
    </div>

    <div class="card mb-3">
      <div class="card-header">Safety &amp; waiver</div>
      <div class="card-body">
        <dl class="dl-grid">
          <dt>Emergency contact</dt><dd><?= e($lead['emergency_name'] ?: '—') ?><?= $lead['emergency_phone'] ? ' · <a href="tel:' . e(preg_replace('/[^0-9+]/', '', $lead['emergency_phone'])) . '">' . e($lead['emergency_phone']) . '</a>' : '' ?></dd>
          <dt>Health / allergies</dt><dd><?= $lead['medical_notes'] ? '<span class="text-danger fw-semibold">' . nl2br(e($lead['medical_notes'])) . '</span>' : 'None given' ?></dd>
          <dt>Waiver</dt><dd><?php
            if ($lead['waiver_consent'] === 'all') echo '<span class="badge text-bg-success">Accepted</span>';
            elseif ($lead['waiver_consent'] === 'no_social') echo '<span class="badge text-bg-success">Accepted</span> <span class="badge text-bg-danger">No social media</span>';
            else echo '—';
          ?><?= $lead['waiver_at'] ? ' <span class="text-muted small">' . e(fmt_date($lead['waiver_at'], 'M j, Y g:i a')) . '</span>' : '' ?></dd>
        </dl>
        <?php if ($lead['waiver_text']): ?>
          <details class="small mt-2"><summary>Waiver wording they accepted</summary><pre class="waiver-pre mt-2"><?= e($lead['waiver_text']) ?></pre></details>
        <?php endif; ?>
      </div>
    </div>

    <div class="card mb-3">
      <div class="card-header">Attribution</div>
      <div class="card-body">
        <dl class="dl-grid">
          <dt>UTM source / medium</dt><dd><?= e(($lead['utm_source'] ?: '—') . ' / ' . ($lead['utm_medium'] ?: '—')) ?></dd>
          <dt>Campaign</dt><dd><?= e($lead['utm_campaign'] ?: '—') ?><?= $lead['utm_content'] ? ' · ' . e($lead['utm_content']) : '' ?><?= $lead['utm_term'] ? ' · ' . e($lead['utm_term']) : '' ?></dd>
          <dt>Referral code</dt><dd><?= e($lead['referral_code'] ?: '—') ?></dd>
          <dt>Landing page</dt><dd><?= e($lead['landing_page'] ?: '—') ?></dd>
          <dt>Referrer</dt><dd><?= e($lead['referrer'] ?: '—') ?></dd>
        </dl>
      </div>
    </div>

    <div class="card mb-3">
      <div class="card-header">Notes</div>
      <div class="card-body">
        <form method="post" class="mb-3"><?= csrf_field() ?><input type="hidden" name="action" value="note">
          <label class="visually-hidden" for="note">New note</label>
          <textarea class="form-control mb-2" id="note" name="note" rows="3" placeholder="Call summary, questions asked, next steps…" required></textarea>
          <button class="btn btn-dark btn-sm">Add note</button>
        </form>
        <?php foreach ($notes as $n): ?>
          <div class="note"><div class="small text-muted mb-1"><?= e($n['author'] ?? 'Deleted user') ?> · <?= e(fmt_date($n['created_at'], 'M j, Y g:i a')) ?></div><?= nl2br(e($n['note'])) ?></div>
        <?php endforeach; ?>
        <?php if (!$notes): ?><p class="text-muted small mb-0">No notes yet.</p><?php endif; ?>
      </div>
    </div>
  </div>

  <div class="col-lg-4">
    <div class="card mb-3">
      <div class="card-header">Status &amp; follow-up</div>
      <div class="card-body">
        <form method="post"><?= csrf_field() ?><input type="hidden" name="action" value="update">
          <label class="form-label" for="status">Status</label>
          <select class="form-select mb-3" id="status" name="status">
            <?php foreach (LEAD_STATUSES as $k => $l): ?><option value="<?= $k ?>"<?= $lead['status'] === $k ? ' selected' : '' ?>><?= e($l) ?></option><?php endforeach; ?>
          </select>
          <label class="form-label" for="follow_up_date">Follow-up date</label>
          <input class="form-control mb-3" type="date" id="follow_up_date" name="follow_up_date" value="<?= e($lead['follow_up_date']) ?>">
          <button class="btn btn-brand w-100">Save</button>
        </form>
      </div>
    </div>

    <div class="card mb-3">
      <div class="card-header">Activity</div>
      <div class="card-body">
        <ul class="timeline">
          <?php foreach ($acts as $a): ?>
            <li><?= e($a['detail'] ?: $a['type']) ?><div class="small text-muted"><?= e(($a['author'] ? $a['author'] . ' · ' : '') . fmt_date($a['created_at'], 'M j, g:i a')) ?></div></li>
          <?php endforeach; ?>
        </ul>
      </div>
    </div>

    <div class="card mb-3">
      <div class="card-header">Edit contact details</div>
      <div class="card-body">
        <form method="post"><?= csrf_field() ?><input type="hidden" name="action" value="edit_contact">
          <div class="row g-2">
            <div class="col-6"><label class="form-label" for="e_fn">First name</label><input class="form-control form-control-sm" id="e_fn" name="first_name" value="<?= e($lead['first_name']) ?>"></div>
            <div class="col-6"><label class="form-label" for="e_ln">Last name</label><input class="form-control form-control-sm" id="e_ln" name="last_name" value="<?= e($lead['last_name']) ?>"></div>
            <div class="col-12"><label class="form-label" for="e_em">Email</label><input class="form-control form-control-sm" id="e_em" name="email" type="email" value="<?= e($lead['email']) ?>"></div>
            <div class="col-12"><label class="form-label" for="e_ph">Phone</label><input class="form-control form-control-sm" id="e_ph" name="phone" value="<?= e($lead['phone']) ?>"></div>
          </div>
          <button class="btn btn-outline-dark btn-sm mt-3">Save contact</button>
        </form>
      </div>
    </div>

    <div class="card mb-3">
      <div class="card-header">Privacy</div>
      <div class="card-body small">
        <?php if ($lead['marketing_consent']): ?>
          <form method="post" class="mb-2"><?= csrf_field() ?><input type="hidden" name="action" value="withdraw_consent"><button class="btn btn-sm btn-outline-dark w-100">Remove marketing consent</button></form>
        <?php endif; ?>
        <?php if (can_manage()): ?>
          <form method="post" data-confirm="Permanently delete this lead and its notes? This cannot be undone."><?= csrf_field() ?><input type="hidden" name="action" value="delete"><button class="btn btn-sm btn-outline-danger w-100">Delete lead (privacy request)</button></form>
        <?php endif; ?>
      </div>
    </div>
  </div>
</div>
<?php require APP_ROOT . '/includes/admin_footer.php';
