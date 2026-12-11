<?php defined('CPG') or exit;
/* Temporary wordmark. To use the real logo, upload it as assets/images/logo.png (or .svg) and it replaces this automatically. */
$logoFile = is_file(APP_ROOT . '/assets/images/logo.svg') ? 'images/logo.svg' : (is_file(APP_ROOT . '/assets/images/logo.png') ? 'images/logo.png' : null);
if ($logoFile): ?>
<img class="brand-logo" src="<?= asset($logoFile) ?>" alt="<?= e(setting('site_name', 'Child’s Play GTA')) ?>" height="44">
<?php else: ?>
<span class="brand-mark" aria-hidden="true">
  <svg viewBox="0 0 40 40" width="36" height="36" focusable="false">
    <circle cx="20" cy="20" r="19" fill="#F37021"/>
    <circle cx="14" cy="16" r="2.6" fill="#fff"/>
    <circle cx="26" cy="16" r="2.6" fill="#fff"/>
    <path d="M11.5 23.5c2 3.6 5 5.4 8.5 5.4s6.5-1.8 8.5-5.4" fill="none" stroke="#fff" stroke-width="3" stroke-linecap="round"/>
  </svg>
</span>
<span class="brand-text">
  <span class="brand-name">CHILD’S PLAY</span>
  <span class="brand-sub">GTA</span>
</span>
<?php endif; ?>
