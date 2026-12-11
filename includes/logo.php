<?php defined('CPG') or exit;
/* Logo: assets/images/logo.png (replace the file to update it everywhere). Falls back to a text wordmark if missing. */
$logoFile = is_file(APP_ROOT . '/assets/images/logo.svg') ? 'images/logo.svg' : (is_file(APP_ROOT . '/assets/images/logo.png') ? 'images/logo.png' : null);
if ($logoFile): ?>
<img class="brand-logo" src="<?= asset($logoFile) ?>" alt="" width="52" height="52">
<span class="brand-gta">GTA<small>Intro to Basketball</small></span>
<?php else: ?>
<span class="brand-text">
  <span class="brand-name">CHILD’S PLAY</span>
  <span class="brand-sub">GTA</span>
</span>
<?php endif; ?>
