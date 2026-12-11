<?php
require dirname(__DIR__) . '/includes/admin_init.php';

$registry = content_registry();
$section = get_str('section', 30);
if (!isset($registry[$section])) {
    $section = array_key_first($registry);
}
$fields = $registry[$section]['fields'];
$pageLinks = ['global' => '/', 'home' => '/', 'programs' => '/programs', 'about' => '/about', 'faq' => '/faq',
              'contact' => '/contact', 'join' => '/join', 'legal' => '/terms', 'waiver' => '/join'];

if (admin_post()) {
    require_manager();
    $resets = array_keys(array_filter((array) ($_POST['reset'] ?? [])));
    $changed = 0;
    foreach ($fields as $key => [$label, $type, $default]) {
        $postKey = str_replace('.', '__', $key);
        if (in_array($postKey, $resets, true)) {
            q('DELETE FROM site_content WHERE content_key = ?', [$key]);
            $changed++;
            continue;
        }
        if (!isset($_POST['c'][$postKey]) || !is_string($_POST['c'][$postKey])) {
            continue;
        }
        $val = str_replace(["\r\n", "\r", "\0"], ["\n", "\n", ''], $_POST['c'][$postKey]);
        $val = $type === 'text' ? trim(preg_replace('/\s+/', ' ', $val)) : trim($val);
        $val = mb_substr($val, 0, $type === 'text' ? 300 : 8000);
        $current = t_raw($key);
        if ($val === $current) {
            continue;
        }
        if ($val === $default) {
            q('DELETE FROM site_content WHERE content_key = ?', [$key]);
        } else {
            q('INSERT INTO site_content (content_key, content_value, updated_by) VALUES (?, ?, ?)
               ON DUPLICATE KEY UPDATE content_value = VALUES(content_value), updated_by = VALUES(updated_by)', [$key, $val, $me['id']]);
        }
        $changed++;
    }
    if ($changed) {
        audit('content_updated', 'site_content', null, ['section' => $section, 'fields' => $changed]);
        flash('success', $changed . ' change' . ($changed === 1 ? '' : 's') . ' saved. They’re live on the website now.');
    } else {
        flash('info', 'No changes to save.');
    }
    redirect('/admin/content?section=' . rawurlencode($section));
}

$overrides = content_overrides();
$editedCounts = [];
foreach (content_fields() as $k => $f) {
    if (array_key_exists($k, $overrides)) {
        $editedCounts[$f[3]] = ($editedCounts[$f[3]] ?? 0) + 1;
    }
}
$ro = can_manage() ? '' : ' disabled';

$admin = ['title' => 'Website text', 'nav' => 'content'];
require APP_ROOT . '/includes/admin_header.php';
?>
<p class="text-muted">Every word on the website can be changed here. Pick a section, edit the text, and press <strong>Save</strong>. Changes go live straight away. Blank out an optional box (like a stat or a “why us” item) to hide it, or press <em>Reset</em> to bring back the original text.</p>
<div class="row g-3">
  <div class="col-lg-3">
    <div class="list-group content-sections">
      <?php foreach ($registry as $key => $g): ?>
        <a class="list-group-item list-group-item-action d-flex justify-content-between align-items-center<?= $key === $section ? ' active' : '' ?>" href="/admin/content?section=<?= e($key) ?>">
          <?= e($g['label']) ?>
          <?php if (!empty($editedCounts[$key])): ?><span class="badge rounded-pill <?= $key === $section ? 'text-bg-light' : 'text-bg-secondary' ?>" title="Fields you’ve changed"><?= (int) $editedCounts[$key] ?></span><?php endif; ?>
        </a>
      <?php endforeach; ?>
    </div>
    <p class="small text-muted mt-3">Programs and FAQ questions are edited on their own pages: <a href="/admin/programs">Programs</a> · <a href="/admin/faqs">FAQ</a>.</p>
  </div>
  <div class="col-lg-9">
    <form method="post" class="card"><?= csrf_field() ?>
      <div class="card-header d-flex align-items-center">
        <span><?= e($registry[$section]['label']) ?></span>
        <?php if (isset($pageLinks[$section])): ?><a class="small fw-normal ms-auto" href="<?= e($pageLinks[$section]) ?>" target="_blank" rel="noopener">View page ↗</a><?php endif; ?>
      </div>
      <fieldset class="card-body"<?= $ro ?>>
        <?php foreach ($fields as $key => [$label, $type, $default]):
          $postKey = str_replace('.', '__', $key);
          $value = t_raw($key);
          $edited = array_key_exists($key, $overrides); ?>
          <div class="content-field mb-4<?= $edited ? ' is-edited' : '' ?>">
            <div class="d-flex align-items-baseline gap-2">
              <label class="form-label mb-1" for="f_<?= e($postKey) ?>"><?= e($label) ?></label>
              <?php if ($edited): ?>
                <span class="badge text-bg-warning">Changed</span>
                <label class="small ms-auto text-nowrap"><input type="checkbox" name="reset[<?= e($postKey) ?>]" value="1"> Reset to original</label>
              <?php endif; ?>
            </div>
            <?php if ($type === 'textarea'): ?>
              <textarea class="form-control" id="f_<?= e($postKey) ?>" name="c[<?= e($postKey) ?>]" rows="<?= max(2, min(10, substr_count($value, "\n") + 2, (int) ceil(mb_strlen($value) / 90) + 1)) ?>"><?= e($value) ?></textarea>
            <?php else: ?>
              <input class="form-control" id="f_<?= e($postKey) ?>" name="c[<?= e($postKey) ?>]" value="<?= e($value) ?>">
            <?php endif; ?>
            <?php if ($edited && $default !== ''): ?><div class="form-text">Original: <?= e(mb_strimwidth($default, 0, 160, '…')) ?></div><?php endif; ?>
          </div>
        <?php endforeach; ?>
      </fieldset>
      <?php if (can_manage()): ?>
        <div class="card-footer content-save"><button class="btn btn-brand">Save changes</button></div>
      <?php endif; ?>
    </form>
  </div>
</div>
<?php require APP_ROOT . '/includes/admin_footer.php';
