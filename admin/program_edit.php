<?php
require dirname(__DIR__) . '/includes/admin_init.php';
$id = (int) ($_GET['id'] ?? 0);
$p = $id ? q_one('SELECT * FROM programs WHERE id = ?', [$id]) : null;
if ($id && !$p) { http_response_code(404); exit('Program not found.'); }
$p = $p ?: ['id' => 0, 'slug' => '', 'name' => '', 'tagline' => '', 'description' => '', 'objectives' => '', 'min_age' => 3, 'max_age' => 12,
    'age_group' => '', 'skill_level' => '', 'session_minutes' => null, 'num_sessions' => 8, 'frequency' => 'Once per week', 'max_capacity' => null,
    'price_cents' => null, 'promo_price_cents' => null, 'price_published' => 0, 'start_date' => null, 'end_date' => null, 'location_text' => '',
    'register_url' => '', 'schedule_text' => '', 'schedule_published' => 0, 'coaches_text' => '',
    'registration_status' => 'interest', 'is_future' => 0, 'is_visible' => 1, 'sort_order' => 0];
$errors = [];

if (admin_post()) {
    require_manager();
    if (($_POST['action'] ?? '') === 'delete' && $id) {
        $n = (int) q_val('SELECT COUNT(*) FROM leads WHERE program_id = ?', [$id]);
        if ($n) {
            flash('warning', "This program has $n linked lead(s). Hide it instead of deleting.");
            redirect('/admin/program_edit?id=' . $id);
        }
        q('DELETE FROM programs WHERE id = ?', [$id]);
        audit('program_deleted', 'program', $id);
        flash('success', 'Program deleted.');
        redirect('/admin/programs');
    }
    $d = [
        'name' => post_str('name', 120),
        'slug' => trim(preg_replace('/[^a-z0-9]+/', '-', mb_strtolower(post_str('slug', 80) ?: post_str('name', 80))), '-'),
        'tagline' => post_str('tagline', 200) ?: null,
        'description' => post_str('description', 5000) ?: null,
        'objectives' => post_str('objectives', 5000) ?: null,
        'min_age' => (int) ($_POST['min_age'] ?? 0),
        'max_age' => (int) ($_POST['max_age'] ?? 0),
        'age_group' => isset(age_groups_all()[$_POST['age_group'] ?? '']) ? $_POST['age_group'] : null,
        'skill_level' => post_str('skill_level', 80) ?: null,
        'session_minutes' => input_int('session_minutes'),
        'num_sessions' => input_int('num_sessions'),
        'frequency' => post_str('frequency', 60) ?: null,
        'max_capacity' => input_int('max_capacity'),
        'price_cents' => input_cents('price'),
        'promo_price_cents' => input_cents('promo_price'),
        'price_published' => !empty($_POST['price_published']) ? 1 : 0,
        'start_date' => input_date('start_date'),
        'end_date' => input_date('end_date'),
        'location_text' => post_str('location_text', 255) ?: null,
        'register_url' => post_str('register_url', 255) ?: null,
        'schedule_text' => post_str('schedule_text', 255) ?: null,
        'schedule_published' => !empty($_POST['schedule_published']) ? 1 : 0,
        'coaches_text' => post_str('coaches_text', 255) ?: null,
        'registration_status' => isset(REGISTRATION_STATUSES[$_POST['registration_status'] ?? '']) ? $_POST['registration_status'] : 'interest',
        'is_future' => !empty($_POST['is_future']) ? 1 : 0,
        'is_visible' => !empty($_POST['is_visible']) ? 1 : 0,
        'sort_order' => (int) ($_POST['sort_order'] ?? 0),
    ];
    if ($d['name'] === '') $errors[] = 'Name is required.';
    if ($d['slug'] === '') $errors[] = 'URL slug is required.';
    if ($d['min_age'] < 2 || $d['max_age'] < $d['min_age'] || $d['max_age'] > 99) $errors[] = 'Check the age range.';
    if ($d['start_date'] && $d['end_date'] && $d['end_date'] < $d['start_date']) $errors[] = 'End date is before start date.';
    if ($d['price_published'] && $d['price_cents'] === null) $errors[] = 'Enter a price before publishing it.';
    if ((int) q_val('SELECT COUNT(*) FROM programs WHERE slug = ? AND id <> ?', [$d['slug'], $id])) $errors[] = 'That URL slug is already used.';
    if ($d['register_url'] !== null && !preg_match('#^https://#', $d['register_url'])) $errors[] = 'The sign-up link must start with https://';
    if (!$errors) {
        $cols = array_keys($d);
        if ($id) {
            q('UPDATE programs SET ' . implode(', ', array_map(fn($c) => "$c = ?", $cols)) . ' WHERE id = ?', [...array_values($d), $id]);
            audit('program_updated', 'program', $id, ['price_published' => $d['price_published']]);
        } else {
            q('INSERT INTO programs (' . implode(',', $cols) . ') VALUES (' . implode(',', array_fill(0, count($cols), '?')) . ')', array_values($d));
            $id = (int) db()->lastInsertId();
            audit('program_created', 'program', $id);
        }
        flash('success', 'Program saved.');
        redirect('/admin/program_edit?id=' . $id);
    }
    $p = array_merge($p, $d);
}
$chk = fn($k) => !empty($p[$k]) ? ' checked' : '';
$ro = can_manage() ? '' : ' disabled';

$admin = ['title' => $p['id'] ? 'Edit program' : 'New program', 'nav' => 'programs'];
require APP_ROOT . '/includes/admin_header.php';
?>
<a class="small d-inline-block mb-3" href="/admin/programs">← Programs</a>
<?php if ($errors): ?><div class="alert alert-danger"><?= implode('<br>', array_map('e', $errors)) ?></div><?php endif; ?>
<form method="post"><?= csrf_field() ?>
<fieldset<?= $ro ?>>
<div class="row g-3">
  <div class="col-lg-8">
    <div class="card mb-3"><div class="card-header">Details</div><div class="card-body row g-3">
      <div class="col-md-8"><label class="form-label" for="name">Program name</label><input class="form-control" id="name" name="name" required value="<?= e($p['name']) ?>"></div>
      <div class="col-md-4"><label class="form-label" for="slug">URL slug</label><input class="form-control" id="slug" name="slug" value="<?= e($p['slug']) ?>"><div class="form-text">Used in /join?program=…</div></div>
      <div class="col-12"><label class="form-label" for="tagline">Tagline</label><input class="form-control" id="tagline" name="tagline" value="<?= e($p['tagline']) ?>"></div>
      <div class="col-12"><label class="form-label" for="description">Description</label><textarea class="form-control" id="description" name="description" rows="3"><?= e($p['description']) ?></textarea></div>
      <div class="col-12"><label class="form-label" for="objectives">What kids do <span class="text-muted fw-normal">(one per line)</span></label><textarea class="form-control" id="objectives" name="objectives" rows="6"><?= e($p['objectives']) ?></textarea></div>
      <div class="col-6 col-md-3"><label class="form-label" for="min_age">Min age</label><input class="form-control" type="number" id="min_age" name="min_age" value="<?= (int) $p['min_age'] ?>"></div>
      <div class="col-6 col-md-3"><label class="form-label" for="max_age">Max age</label><input class="form-control" type="number" id="max_age" name="max_age" value="<?= (int) $p['max_age'] ?>"></div>
      <div class="col-6 col-md-3"><label class="form-label" for="age_group">Form age group</label><select class="form-select" id="age_group" name="age_group"><option value="">—</option><?php foreach (age_groups_all() as $k => $l): ?><option value="<?= $k ?>"<?= $p['age_group'] === $k ? ' selected' : '' ?>><?= e($l) ?></option><?php endforeach; ?></select></div>
      <div class="col-6 col-md-3"><label class="form-label" for="skill_level">Skill level</label><input class="form-control" id="skill_level" name="skill_level" value="<?= e($p['skill_level']) ?>"></div>
      <div class="col-6 col-md-3"><label class="form-label" for="session_minutes">Session (min)</label><input class="form-control" type="number" id="session_minutes" name="session_minutes" value="<?= e($p['session_minutes']) ?>"></div>
      <div class="col-6 col-md-3"><label class="form-label" for="num_sessions">Sessions / weeks</label><input class="form-control" type="number" id="num_sessions" name="num_sessions" value="<?= e($p['num_sessions']) ?>"></div>
      <div class="col-6 col-md-3"><label class="form-label" for="frequency">Frequency</label><input class="form-control" id="frequency" name="frequency" value="<?= e($p['frequency']) ?>"></div>
      <div class="col-6 col-md-3"><label class="form-label" for="max_capacity">Max capacity</label><input class="form-control" type="number" id="max_capacity" name="max_capacity" value="<?= e($p['max_capacity']) ?>"></div>
    </div></div>

    <div class="card mb-3"><div class="card-header">Schedule, location &amp; sign-up</div><div class="card-body row g-3">
      <div class="col-6 col-md-3"><label class="form-label" for="start_date">Start date</label><input class="form-control" type="date" id="start_date" name="start_date" value="<?= e($p['start_date']) ?>"></div>
      <div class="col-6 col-md-3"><label class="form-label" for="end_date">End date</label><input class="form-control" type="date" id="end_date" name="end_date" value="<?= e($p['end_date']) ?>"></div>
      <div class="col-md-6"><label class="form-label" for="schedule_text">Schedule (public text)</label><input class="form-control" id="schedule_text" name="schedule_text" placeholder="e.g. Saturdays, 9:00–10:00 am" value="<?= e($p['schedule_text']) ?>"></div>
      <div class="col-md-6"><label class="form-label" for="location_text">Location (public)</label><input class="form-control" id="location_text" name="location_text" placeholder="e.g. Scarborough Community Centre" value="<?= e($p['location_text']) ?>"><div class="form-text">Leave blank to hide.</div></div>
      <div class="col-md-6"><label class="form-label" for="register_url">Outside sign-up link <span class="text-muted fw-normal">(optional)</span></label><input class="form-control" id="register_url" name="register_url" placeholder="https://…" value="<?= e($p['register_url']) ?>"><div class="form-text">If you take sign-ups somewhere else (e.g. a booking site), the Register button goes there. Blank = this website’s form.</div></div>
      <div class="col-12"><label class="form-label" for="coaches_text">Assigned coaches <span class="text-muted fw-normal">(internal)</span></label><input class="form-control" id="coaches_text" name="coaches_text" value="<?= e($p['coaches_text']) ?>"></div>
      <div class="col-12 d-flex flex-wrap gap-4">
        <div class="form-check"><input class="form-check-input" type="checkbox" id="schedule_published" name="schedule_published" value="1"<?= $chk('schedule_published') ?>><label class="form-check-label" for="schedule_published">Publish schedule &amp; dates</label></div>
      </div>
    </div></div>
  </div>

  <div class="col-lg-4">
    <div class="card mb-3"><div class="card-header">Pricing</div><div class="card-body row g-3">
      <div class="col-6"><label class="form-label" for="price">Price (CAD)</label><input class="form-control" id="price" name="price" inputmode="decimal" value="<?= e(cents_input($p['price_cents'] !== null ? (int) $p['price_cents'] : null)) ?>"></div>
      <div class="col-6"><label class="form-label" for="promo_price">Promo price</label><input class="form-control" id="promo_price" name="promo_price" inputmode="decimal" value="<?= e(cents_input($p['promo_price_cents'] !== null ? (int) $p['promo_price_cents'] : null)) ?>"></div>
      <div class="col-12"><div class="form-check"><input class="form-check-input" type="checkbox" id="price_published" name="price_published" value="1"<?= $chk('price_published') ?>><label class="form-check-label" for="price_published">Publish price on website</label></div><div class="form-text">Unticked = the card shows the “price hidden” text from Website text.</div></div>
    </div></div>
    <div class="card mb-3"><div class="card-header">Visibility</div><div class="card-body">
      <label class="form-label" for="registration_status">Registration status</label>
      <select class="form-select mb-3" id="registration_status" name="registration_status">
        <?php foreach (REGISTRATION_STATUSES as $k => $l): ?><option value="<?= $k ?>"<?= $p['registration_status'] === $k ? ' selected' : '' ?>><?= e($l) ?></option><?php endforeach; ?>
      </select>
      <div class="form-check mb-2"><input class="form-check-input" type="checkbox" id="is_visible" name="is_visible" value="1"<?= $chk('is_visible') ?>><label class="form-check-label" for="is_visible">Show on website</label></div>
      <div class="form-check mb-3"><input class="form-check-input" type="checkbox" id="is_future" name="is_future" value="1"<?= $chk('is_future') ?>><label class="form-check-label" for="is_future">Coming soon (interest only)</label></div>
      <label class="form-label" for="sort_order">Sort order</label><input class="form-control" type="number" id="sort_order" name="sort_order" value="<?= (int) $p['sort_order'] ?>">
    </div></div>
    <?php if (can_manage()): ?><button class="btn btn-brand w-100 mb-3">Save program</button><?php endif; ?>
  </div>
</div>
</fieldset>
</form>
<?php if ($p['id'] && can_manage()): ?>
<form method="post" data-confirm="Delete this program?"><?= csrf_field() ?><input type="hidden" name="action" value="delete"><button class="btn btn-sm btn-outline-danger">Delete program</button></form>
<?php endif; ?>
<?php require APP_ROOT . '/includes/admin_footer.php';
